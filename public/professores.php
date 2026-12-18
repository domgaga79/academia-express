<?php
require_once __DIR__ . '/../app/bootstrap.php';
require_once __DIR__ . '/../app/layout.php';
require_auth();
$empresaId=current_empresa_id();
if(is_post()&&post('action')==='toggle'){csrf_validate();$id=(int)post('id');$status=post('status');exec_sql('UPDATE professores SET status=? WHERE id=? AND empresa_id=?',[$status,$id,$empresaId]);flash('success','Profissional atualizado.');redirect('professores.php');}
$rows=all_rows('SELECT * FROM professores WHERE empresa_id=? ORDER BY status ASC,nome ASC',[$empresaId]);
render_header('Equipe','professores');
?>
<div class="d-flex justify-content-end mb-3"><a class="btn btn-primary" href="professor_form.php">Novo profissional</a></div><div class="card-soft"><div class="card-body table-responsive"><table class="table"><thead><tr><th>Nome</th><th>Contato</th><th>Especialidade</th><th>Status</th><th>Ações</th></tr></thead><tbody><?php foreach($rows as $r): ?><tr><td><strong><?= e($r['nome']) ?></strong></td><td><?= e($r['whatsapp']) ?><br><small><?= e($r['email']) ?></small></td><td><?= e($r['especialidade']) ?></td><td><?= status_badge($r['status']) ?></td><td><div class="actions"><a class="btn btn-sm btn-outline-secondary" href="professor_form.php?id=<?= (int)$r['id'] ?>">Editar</a><form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="toggle"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><input type="hidden" name="status" value="<?= $r['status']==='ativo'?'inativo':'ativo' ?>"><button class="btn btn-sm btn-outline-warning">Ativar/Inativar</button></form></div></td></tr><?php endforeach; if(!$rows): ?><tr><td colspan="5" class="text-muted">Nenhum profissional cadastrado.</td></tr><?php endif; ?></tbody></table></div></div>
<?php render_footer(); ?>
