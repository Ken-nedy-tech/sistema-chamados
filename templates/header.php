<!doctype html>
<html lang="pt-BR">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?= e($title) ?> · Chamados</title><link rel="stylesheet" href="assets/style.css"></head>
<body>
<a class="skip" href="#conteudo">Ir para o conteúdo</a>
<header class="top"><div class="wrap nav"><a class="brand" href="index.php">Chamados<span>Suporte interno</span></a><nav aria-label="Navegação principal">
<?php $navUser = current_user(); if ($navUser): ?>
<a href="index.php">Painel</a>
<?php if (is_admin($navUser)): ?><a href="admin.php">Atendimento</a><?php else: ?><a href="ticket-form.php">Abrir chamado</a><?php endif; ?>
<span class="identity"><?= e($navUser['nome']) ?> · <?= is_admin($navUser) ? 'Administrador' : 'Funcionário' ?></span>
<form method="post" action="logout.php"><?= csrf_field() ?><button class="button quiet" type="submit">Sair</button></form>
<?php else: ?><a href="login.php">Entrar</a><a href="register.php">Criar conta</a><?php endif; ?>
</nav></div></header>
<main id="conteudo" class="wrap">
<?php if (isset($_SESSION['flash'])): ?><div class="alert" role="status"><?= e($_SESSION['flash']) ?></div><?php unset($_SESSION['flash']); endif; ?>
