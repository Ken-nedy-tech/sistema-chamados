<?php
require dirname(__DIR__) . '/src/bootstrap.php';
$user=require_login(); $id=request_id(); $ticket=ticket_for_user($id,$user);
if (!is_admin($user)) require_editable($ticket,$user);
if (is_post()) {
    require_csrf();
    if (input('confirm')!=='yes') fail(400,'Confirme a exclusão pelo botão do formulário.');
    $sql='DELETE FROM tickets WHERE id=?'; $params=[$id];
    if (!is_admin($user)) { $sql.=" AND user_id=? AND status='pendente'"; $params[]=$user['id']; }
    $q=db()->prepare($sql); $q->execute($params);
    if ($q->rowCount()!==1) fail(409,'O chamado mudou durante a operação. Atualize a página.');
    flash('Chamado excluído.'); redirect('index.php');
}
page_header('Confirmar exclusão');
?>
<section class="panel narrow"><h1>Excluir este chamado?</h1><p><strong><?= e($ticket['titulo']) ?></strong></p><p>O pedido e a resposta serão removidos. Esta ação não pode ser desfeita.</p>
<form method="post"><?= csrf_field() ?><input type="hidden" name="confirm" value="yes"><div class="actions"><button class="danger" type="submit">Excluir chamado</button><a href="ticket.php?id=<?= $id ?>">Cancelar</a></div></form></section>
<?php page_footer(); ?>
