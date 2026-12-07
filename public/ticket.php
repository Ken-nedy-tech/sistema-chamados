<?php
require dirname(__DIR__) . '/src/bootstrap.php';
$user=require_login(); $ticket=ticket_for_user(request_id(),$user);
page_header($ticket['titulo']);
?>
<p><a href="index.php">← Voltar aos chamados</a></p>
<section class="panel"><p class="eyebrow">CHAMADO #<?= (int)$ticket['id'] ?></p><h1><?= e($ticket['titulo']) ?></h1>
<div class="meta"><span class="badge <?= e($ticket['status']) ?>"><?= e(STATUSES[$ticket['status']]) ?></span><span><?= e(CATEGORIES[$ticket['categoria']]) ?></span><span>Prioridade <?= e(PRIORITIES[$ticket['prioridade']]) ?></span></div>
<p class="muted">Aberto por <?= e($ticket['autor']) ?> em <?= e(date_br($ticket['created_at'])) ?> · Atualizado em <?= e(date_br($ticket['updated_at'])) ?></p>
<h2>Descrição do problema</h2><p class="prewrap"><?= e($ticket['descricao']) ?></p>
<h2>Resposta do suporte</h2><p class="prewrap"><?= e($ticket['resposta'] ?: 'Ainda não há uma resposta. Acompanhe o status por aqui.') ?></p>
<div class="actions">
<?php if (is_admin($user)): ?><a class="button" href="admin.php?id=<?= (int)$ticket['id'] ?>">Atender chamado</a><?php elseif ($ticket['status']==='pendente'): ?><a class="button" href="ticket-form.php?id=<?= (int)$ticket['id'] ?>">Editar</a><?php endif; ?>
<?php if (is_admin($user) || $ticket['status']==='pendente'): ?><a class="button danger-outline" href="ticket-delete.php?id=<?= (int)$ticket['id'] ?>">Excluir</a><?php endif; ?>
</div></section>
<?php page_footer(); ?>
