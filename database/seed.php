<?php
declare(strict_types=1);
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
require dirname(__DIR__) . '/src/database.php';

// Exclusivamente para demonstração local. Não inicializa um banco já utilizado.
$pdo = db();
if ((int)$pdo->query('SELECT COUNT(*) FROM users')->fetchColumn() !== 0) {
    fwrite(STDERR, "O banco já contém usuários. Inicialização cancelada.\n"); exit(1);
}
$password = getenv('DEMO_PASSWORD');
if ($password === false || strlen($password) < 8 || strlen($password) > 72) {
    fwrite(STDERR, "Defina DEMO_PASSWORD com 8 a 72 bytes para as contas fictícias.\n"); exit(1);
}
$pdo->beginTransaction();
try {
    $insert = $pdo->prepare('INSERT INTO users (nome,email,password_hash,perfil) VALUES (?,?,?,?)');
    $ids = [];
    foreach ([['Roberto','roberto@example.test','administrador'],['Carlos','carlos@example.test','funcionario'],['Mariana','mariana@example.test','funcionario']] as [$name,$email,$role]) {
        $insert->execute([$name,$email,password_hash($password,PASSWORD_DEFAULT),$role]);
        $ids[$name] = (int)$pdo->lastInsertId();
    }
    $ticket = $pdo->prepare('INSERT INTO tickets (user_id,titulo,descricao,categoria,prioridade,status,resposta) VALUES (?,?,?,?,?,?,?)');
    $ticket->execute([$ids['Carlos'],'Impressora indisponível','A impressora do setor não aparece no computador.','hardware','alta','pendente',null]);
    $ticket->execute([$ids['Mariana'],'Falha de conexão','O computador perde a conexão durante o atendimento.','rede','media','pendente',null]);
    $ticket->execute([$ids['Carlos'],'Instalação de software','Preciso de um leitor de PDF no computador.','software','baixa','em_atendimento','Estou verificando a instalação.']);
    $ticket->execute([$ids['Mariana'],'Computador lento','A abertura dos programas estava demorando.','outros','baixa','resolvido','Atualizações concluídas.']);
    $pdo->commit();
    echo "Criadas três contas fictícias e quatro chamados.\n";
} catch (Throwable $e) {
    $pdo->rollBack(); throw $e;
}
