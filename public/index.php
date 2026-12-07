<?php
require dirname(__DIR__) . '/src/bootstrap.php';
$user=require_login();
$where=is_admin($user) ? '' : ' WHERE t.user_id=?';
$params=is_admin($user) ? [] : [$user['id']];
$q=db()->prepare('SELECT t.status,COUNT(*) AS total FROM tickets t'.$where.' GROUP BY t.status');
$q->execute($params); $counts=array_fill_keys(array_keys(STATUSES),0);
foreach ($q as $row) $counts[$row['status']]=(int)$row['total'];
$q=db()->prepare('SELECT t.*,u.nome AS autor FROM tickets t JOIN users u ON u.id=t.user_id'.$where.' ORDER BY t.created_at DESC,t.id DESC');
$q->execute($params); $tickets=$q->fetchAll();
page_header('Painel');
?>
<div class="page-title"><div><p class="eyebrow"><?= is_admin($user)?'VISÃO DA EQUIPE':'SEU ATENDIMENTO' ?></p><h1><?= is_admin($user)?'Painel de chamados':'Meus chamados' ?></h1><p><?= is_admin($user)?'Acompanhe a fila e dê um retorno aos funcionários.':'Abra um pedido e acompanhe cada etapa do suporte.' ?></p></div>
<?php if (!is_admin($user)): ?><a class="button" href="ticket-form.php">Abrir chamado</a><?php endif; ?></div>
<section class="stats" aria-label="Resumo dos chamados">
<?php foreach (STATUSES as $key=>$label): ?><article class="stat"><span><?= e($label) ?></span><strong><?= $counts[$key] ?></strong></article><?php endforeach; ?>
</section>
<section class="panel"><h2><?= is_admin($user)?'Todos os chamados':'Histórico de pedidos' ?></h2>
<?php if (!$tickets): ?><p class="empty">Nenhum chamado por aqui. Seus pedidos aparecerão nesta lista.</p><?php else: ?>
<div class="table-scroll"><table><thead><tr><th>Chamado</th><?php if (is_admin($user)): ?><th>Autor</th><?php endif; ?><th>Prioridade</th><th>Status</th><th>Abertura</th></tr></thead><tbody>
<?php foreach ($tickets as $ticket): ?><tr><td><a href="ticket.php?id=<?= (int)$ticket['id'] ?>"><?= e($ticket['titulo']) ?></a><small>#<?= (int)$ticket['id'] ?> · <?= e(CATEGORIES[$ticket['categoria']]) ?></small></td><?php if (is_admin($user)): ?><td><?= e($ticket['autor']) ?></td><?php endif; ?><td><?= e(PRIORITIES[$ticket['prioridade']]) ?></td><td><span class="badge <?= e($ticket['status']) ?>"><?= e(STATUSES[$ticket['status']]) ?></span></td><td><?= e(date_br($ticket['created_at'])) ?></td></tr><?php endforeach; ?>
</tbody></table></div><?php endif; ?></section>
<?php page_footer(); ?>
