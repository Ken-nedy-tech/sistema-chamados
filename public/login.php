<?php
require dirname(__DIR__) . '/src/bootstrap.php';
if (current_user()) redirect('index.php');
$email = ''; $errors = [];
if (is_post()) {
    require_csrf(); $email = mb_strtolower(trim(input('email')));
    $q = db()->prepare('SELECT id,password_hash FROM users WHERE email=?'); $q->execute([$email]); $user = $q->fetch();
    if (!$user || !password_verify(input('password'),$user['password_hash'])) $errors[] = 'E-mail ou senha incorretos.';
    else {
        session_regenerate_id(true); $_SESSION = ['user_id'=>(int)$user['id'],'csrf'=>bin2hex(random_bytes(32))];
        flash('Você entrou no sistema.'); redirect('index.php');
    }
}
page_header('Entrar');
?>
<section class="panel auth"><p class="eyebrow">SUPORTE INTERNO</p><h1>Entre para acompanhar</h1><p>Consulte seus pedidos e mantenha o atendimento em um só lugar.</p>
<?php errors_box($errors); ?>
<form method="post"><?= csrf_field() ?>
<label for="email">E-mail</label><input id="email" name="email" type="email" autocomplete="username" maxlength="254" value="<?= e($email) ?>" required>
<label for="password">Senha</label><input id="password" name="password" type="password" autocomplete="current-password" required>
<button type="submit">Entrar</button></form><p>Ainda não tem acesso? <a href="register.php">Crie sua conta de funcionário</a>.</p></section>
<?php page_footer(); ?>
