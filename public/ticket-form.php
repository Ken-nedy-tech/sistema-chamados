<?php
require dirname(__DIR__) . '/src/bootstrap.php';
$user=require_login();
if (is_admin($user)) fail(403,'Administradores atendem os pedidos na área de atendimento.');
$id=isset($_GET['id']) ? request_id() : null;
$ticket=$id ? ticket_for_user($id,$user) : null;
if ($ticket) require_editable($ticket,$user);
$data=$ticket ?: ['titulo'=>'','descricao'=>'','categoria'=>'outros','prioridade'=>'media']; $errors=[];
if (is_post()) {
    require_csrf(); $data=ticket_fields(); $errors=validate_ticket($data);
    if (array_key_exists('status',$_POST) || array_key_exists('resposta',$_POST) || array_key_exists('user_id',$_POST)) fail(403,'Autoria, status e resposta não podem ser alterados neste formulário.');
    if (!$errors) {
        $values=[$data['titulo'],$data['descricao'],$data['categoria'],$data['prioridade']];
        if ($id) {
            // O bloqueio evita editar um chamado que começou a ser atendido em outra requisição.
            $pdo=db(); $pdo->beginTransaction();
            $lock=$pdo->prepare('SELECT user_id,status FROM tickets WHERE id=? FOR UPDATE'); $lock->execute([$id]); $current=$lock->fetch();
            if (!$current || (int)$current['user_id']!==(int)$user['id'] || $current['status']!=='pendente') { $pdo->rollBack(); fail(403,'Este chamado não está mais disponível para edição.'); }
            $q=$pdo->prepare('UPDATE tickets SET titulo=?,descricao=?,categoria=?,prioridade=? WHERE id=? AND user_id=?');
            $q->execute([...$values,$id,$user['id']]); $pdo->commit();
            flash('Alterações salvas.');
        } else {
            $q=db()->prepare("INSERT INTO tickets (titulo,descricao,categoria,prioridade,user_id,status) VALUES (?,?,?,?,?,'pendente')");
            $q->execute([...$values,$user['id']]); $id=(int)db()->lastInsertId(); flash('Chamado aberto. O suporte poderá acompanhar seu pedido.');
        }
        redirect('ticket.php?id='.$id);
    }
}
page_header($ticket?'Editar chamado':'Abrir chamado');
?>
<section class="panel narrow"><p class="eyebrow">PEDIDO DE SUPORTE</p><h1><?= $ticket?'Editar chamado':'Abrir chamado' ?></h1><p>Conte o que aconteceu e o que você estava tentando fazer.</p><?php errors_box($errors); ?>
<form method="post"><?= csrf_field() ?>
<label for="titulo">Título</label><input id="titulo" name="titulo" minlength="3" maxlength="120" value="<?= e($data['titulo']) ?>" required>
<label for="descricao">Descrição do problema</label><textarea id="descricao" name="descricao" rows="6" minlength="5" maxlength="5000" required><?= e($data['descricao']) ?></textarea>
<p class="hint">Não inclua senhas ou informações pessoais desnecessárias.</p>
<div class="form-grid"><div><label for="categoria">Categoria</label><select id="categoria" name="categoria"><?php foreach (CATEGORIES as $key=>$label): ?><option value="<?= e($key) ?>" <?= $data['categoria']===$key?'selected':'' ?>><?= e($label) ?></option><?php endforeach; ?></select></div>
<div><label for="prioridade">Prioridade</label><select id="prioridade" name="prioridade"><?php foreach (PRIORITIES as $key=>$label): ?><option value="<?= e($key) ?>" <?= $data['prioridade']===$key?'selected':'' ?>><?= e($label) ?></option><?php endforeach; ?></select></div></div>
<div class="actions"><button type="submit"><?= $ticket?'Salvar alterações':'Abrir chamado' ?></button><a href="<?= $ticket?'ticket.php?id='.(int)$ticket['id']:'index.php' ?>">Cancelar</a></div>
</form></section>
<?php page_footer(); ?>
