<?php
require_once __DIR__ . '/../app/bootstrap.php';
require_once __DIR__ . '/../app/layout.php';
require_role(['admin','gerente']);
$empresaId=current_empresa_id();
if(is_post()&&post('action')==='toggle'){csrf_validate();$id=(int)post('id');$status=post('status');if($id!==current_user()['id']){exec_sql('UPDATE usuarios SET status=? WHERE id=? AND empresa_id=?',[$status,$id,$empresaId]);flash('success','Usuário atualizado.');}redirect('usuarios.php');}
$rows=all_rows('SELECT * FROM usuarios WHERE empresa_id=? ORDER BY nome',[$empresaId]);
render_header('Usuários','usuarios');
?>
<div class="d-flex justify-content-end mb-3"><a class="btn btn-primary" href="usuario_form.php">Novo usuário</a></div><div class="card-soft"><div class="card-body table-responsive"><table class="table"><thead><tr><th>Nome</th><th>E-mail</th><th>Perfil</th><th>Status</th><th>Ações</th></tr></thead><tbody><?php foreach($rows as $r): ?><tr><td><strong><?= e($r['nome']) ?></strong></td><td><?= e($r['email']) ?></td><td><?= e($r['role']) ?></td><td><?= status_badge($r['status']) ?></td><td><div class="actions"><a class="btn btn-sm btn-outline-secondary" href="usuario_form.php?id=<?= (int)$r['id'] ?>">Editar</a><?php if((int)$r['id']!==current_user()['id']): ?><form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="toggle"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><input type="hidden" name="status" value="<?= $r['status']==='ativo'?'inativo':'ativo' ?>"><button class="btn btn-sm btn-outline-warning">Ativar/Inativar</button></form><?php endif; ?></div></td></tr><?php endforeach; ?></tbody></table></div></div>
<?php render_footer(); ?>
