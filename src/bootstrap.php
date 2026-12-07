<?php
declare(strict_types=1);
require __DIR__ . '/database.php';
date_default_timezone_set('UTC');
ini_set('session.use_strict_mode', '1');
ini_set('session.use_only_cookies', '1');
session_name('chamados_session');
session_set_cookie_params([
    'httponly' => true,
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'samesite' => 'Lax', 'path' => '/',
]);
session_start();
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header("Content-Security-Policy: default-src 'self'; style-src 'self'; script-src 'self'; img-src 'self'; base-uri 'none'; form-action 'self'; frame-ancestors 'none'");
header('Referrer-Policy: same-origin');

set_exception_handler(function (Throwable $e): void {
    error_log(get_class($e) . ': erro interno no sistema de chamados.');
    http_response_code(500);
    echo '<!doctype html><html lang="pt-BR"><meta charset="utf-8"><title>Falha temporária</title><h1>Não foi possível concluir</h1><p>Tente novamente. Se o problema continuar, avise o responsável pelo sistema.</p></html>';
});

function e(mixed $value): string { return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function input(string $key): string { return is_string($_POST[$key] ?? null) ? $_POST[$key] : ''; }
function is_post(): bool { return $_SERVER['REQUEST_METHOD'] === 'POST'; }
function redirect(string $path): never { header('Location: ' . $path, true, 303); exit; }
function flash(string $message): void { $_SESSION['flash'] = $message; }
function csrf_token(): string { return $_SESSION['csrf'] ??= bin2hex(random_bytes(32)); }
function csrf_field(): string { return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">'; }
function require_csrf(): void {
    if (!is_post()) fail(405, 'Esta ação precisa ser enviada pelo formulário.');
    if (input('csrf') === '' || !hash_equals(csrf_token(), input('csrf'))) fail(403, 'Formulário expirado ou inválido. Volte à página e tente novamente.');
}
function current_user(): ?array {
    static $loaded = false, $user = null;
    if (!$loaded) {
        $loaded = true;
        if (isset($_SESSION['user_id'])) {
            $q = db()->prepare('SELECT id,nome,email,perfil FROM users WHERE id = ?');
            $q->execute([$_SESSION['user_id']]); $user = $q->fetch() ?: null;
        }
    }
    return $user;
}
function require_login(): array {
    $user = current_user();
    if (!$user) { flash('Entre para continuar.'); redirect('login.php'); }
    return $user;
}
function is_admin(array $user): bool { return $user['perfil'] === 'administrador'; }
function require_admin(): array {
    $user = require_login();
    if (!is_admin($user)) fail(403, 'Esta área é exclusiva da administração.');
    return $user;
}
function page_header(string $title): void { require dirname(__DIR__) . '/templates/header.php'; }
function page_footer(): void { require dirname(__DIR__) . '/templates/footer.php'; }
function fail(int $status, string $message): never {
    http_response_code($status); page_header('Não foi possível continuar');
    echo '<section class="panel"><h1>Não foi possível continuar</h1><p>' . e($message) . '</p><a href="index.php">Voltar ao painel</a></section>';
    page_footer(); exit;
}
function request_id(): int {
    $id = $_GET['id'] ?? '';
    if (!is_string($id) || !ctype_digit($id) || (int)$id < 1 || (int)$id > 4294967295) fail(404, 'Chamado não encontrado.');
    return (int)$id;
}
function ticket_for_user(int $id, array $user): array {
    $sql = 'SELECT t.*,u.nome AS autor FROM tickets t JOIN users u ON u.id=t.user_id WHERE t.id=?';
    $params = [$id];
    if (!is_admin($user)) { $sql .= ' AND t.user_id=?'; $params[] = $user['id']; }
    $q = db()->prepare($sql); $q->execute($params); $ticket = $q->fetch();
    if (!$ticket) fail(404, 'Chamado não encontrado.');
    return $ticket;
}
function require_editable(array $ticket, array $user): void {
    if (is_admin($user) || (int)$ticket['user_id'] !== (int)$user['id'] || $ticket['status'] !== 'pendente') fail(403, 'Somente o autor pode editar um chamado pendente.');
}
const CATEGORIES = ['hardware'=>'Hardware','software'=>'Software','rede'=>'Rede','outros'=>'Outros'];
const PRIORITIES = ['baixa'=>'Baixa','media'=>'Média','alta'=>'Alta'];
const STATUSES = ['pendente'=>'Pendente','em_atendimento'=>'Em atendimento','resolvido'=>'Resolvido'];
function ticket_fields(): array {
    return ['titulo'=>trim(input('titulo')),'descricao'=>trim(input('descricao')),'categoria'=>input('categoria'),'prioridade'=>input('prioridade')];
}
function validate_ticket(array $data): array {
    $errors = [];
    if (mb_strlen($data['titulo']) < 3 || mb_strlen($data['titulo']) > 120) $errors[] = 'Informe um título de 3 a 120 caracteres.';
    if (mb_strlen($data['descricao']) < 5 || mb_strlen($data['descricao']) > 5000) $errors[] = 'Descreva o problema em 5 a 5.000 caracteres.';
    if (!isset(CATEGORIES[$data['categoria']])) $errors[] = 'Escolha uma categoria válida.';
    if (!isset(PRIORITIES[$data['prioridade']])) $errors[] = 'Escolha uma prioridade válida.';
    return $errors;
}
function errors_box(array $errors): void {
    if (!$errors) return;
    echo '<div class="alert error" role="alert"><strong>Confira os dados:</strong><ul>';
    foreach ($errors as $error) echo '<li>'.e($error).'</li>';
    echo '</ul></div>';
}
function date_br(string $date): string { return (new DateTimeImmutable($date,new DateTimeZone('UTC')))->setTimezone(new DateTimeZone('America/Sao_Paulo'))->format('d/m/Y H:i'); }
