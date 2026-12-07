<?php
require dirname(__DIR__) . '/src/bootstrap.php';
if (current_user()) redirect('index.php');
$name = $email = ''; $errors = [];
if (is_post()) {
    require_csrf(); $name=trim(input('nome')); $email=mb_strtolower(trim(input('email'))); $password=input('password');
    if ($name==='' || mb_strlen($name)>120) $errors[]='Informe um nome de até 120 caracteres.';
    if (strlen($email)>254 || !filter_var($email,FILTER_VALIDATE_EMAIL)) $errors[]='Informe um e-mail válido.';
    if (strlen($password)<8 || strlen($password)>72 || str_contains($password,"\0")) $errors[]='A senha deve ter de 8 a 72 bytes, sem caractere nulo.';
    if ($password!==input('confirmation')) $errors[]='A confirmação precisa ser igual à senha.';
    if (!$errors) {
        try {
            // O perfil nunca é copiado da requisição.
            $q=db()->prepare("INSERT INTO users (nome,email,password_hash,perfil) VALUES (?,?,?,'funcionario')");
            $q->execute([$name,$email,password_hash($password,PASSWORD_DEFAULT)]);
            flash('Conta criada. Entre com seu e-mail e senha.'); redirect('login.php');
        } catch (PDOException $ex) {
            if (($ex->errorInfo[1] ?? null)!==1062) throw $ex;
            $errors[]='Este e-mail já está cadastrado. Use a página de entrada.';
        }
    }
}
page_header('Criar conta');
?>
<section class="panel auth"><p class="eyebrow">NOVO ACESSO</p><h1>Crie sua conta</h1><p>O cadastro dá acesso ao perfil de funcionário.</p><?php errors_box($errors); ?>
<form method="post"><?= csrf_field() ?>
<label for="nome">Nome</label><input id="nome" name="nome" autocomplete="name" maxlength="120" value="<?= e($name) ?>" required>
<label for="email">E-mail</label><input id="email" name="email" type="email" autocomplete="username" maxlength="254" value="<?= e($email) ?>" required>
<label for="password">Senha</label><input id="password" name="password" type="password" autocomplete="new-password" minlength="8" aria-describedby="senha-ajuda" required><small id="senha-ajuda">Use pelo menos 8 caracteres. O limite é de 72 bytes.</small>
<label for="confirmation">Confirme a senha</label><input id="confirmation" name="confirmation" type="password" autocomplete="new-password" required>
<button type="submit">Criar conta</button></form><p><a href="login.php">Já tenho uma conta</a></p></section>
<?php page_footer(); ?>
