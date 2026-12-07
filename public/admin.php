<?php
require dirname(__DIR__) . '/src/bootstrap.php';
$user=require_admin();
if (!isset($_GET['id'])) redirect('index.php');
$id=request_id(); $ticket=ticket_for_user($id,$user); $errors=[];
$status=$ticket['status']; $response=$ticket['resposta'] ?? '';
if (is_post()) {
    require_csrf(); $status=input('status'); $response=trim(input('resposta'));
    $next=['pendente'=>'em_atendimento','em_atendimento'=>'resolvido','resolvido'=>null];
    if (!isset(STATUSES[$status])) $errors[]='Escolha um status válido.';
    if (mb_strlen($response)>5000) $errors[]='A resposta deve ter até 5.000 caracteres.';
    if ($status==='resolvido' && $response==='') $errors[]='Registre uma resposta antes de resolver o chamado.';
    if (!$errors) {
        $pdo=db(); $pdo->beginTransaction();
        $q=$pdo->prepare('SELECT status FROM tickets WHERE id=? FOR UPDATE'); $q->execute([$id]); $current=$q->fetchColumn();
        if ($current===false) { $pdo->rollBack(); fail(404,'Chamado não encontrado.'); }
        if ($status!==$current && $status!==$next[$current]) { $pdo->rollBack(); $errors[]='Avance apenas uma etapa: pendente → em atendimento → resolvido.'; }
        else {
            $q=$pdo->prepare('UPDATE tickets SET status=?,resposta=? WHERE id=?'); $q->execute([$status,$response===''?null:$response,$id]);
            $pdo->commit(); flash('Atendimento atualizado.'); redirect('ticket.php?id='.$id);
        }
    }
}
page_header('Atender chamado');
?>
<p><a href="ticket.php?id=<?= $id ?>">← Ver chamado</a></p><section class="panel narrow"><p class="eyebrow">ATENDIMENTO #<?= $id ?></p><h1><?= e($ticket['titulo']) ?></h1><p>Solicitado por <?= e($ticket['autor']) ?>.</p><p class="prewrap"><?= e($ticket['descricao']) ?></p><?php errors_box($errors); ?>
<form method="post"><?= csrf_field() ?><label for="status">Status</label><select id="status" name="status"><?php foreach (STATUSES as $key=>$label): ?><option value="<?= e($key) ?>" <?= $status===$key?'selected':'' ?>><?= e($label) ?></option><?php endforeach; ?></select><p class="hint">Avance uma etapa por vez. Chamados resolvidos não podem ser reabertos.</p>
<label for="resposta">Resposta ao funcionário</label><textarea id="resposta" name="resposta" rows="6" maxlength="5000"><?= e($response) ?></textarea><button type="submit">Salvar atendimento</button></form></section>
<?php page_footer(); ?>
