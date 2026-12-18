<?php
require_once __DIR__ . '/../app/bootstrap.php';
require_once __DIR__ . '/../app/layout.php';
require_auth();
$empresaId=current_empresa_id();
if(is_post()&&post('action')==='toggle'){csrf_validate();$id=(int)post('id');$ativo=(int)post('ativo');exec_sql('UPDATE exercicios SET ativo=? WHERE id=? AND empresa_id=?',[$ativo,$id,$empresaId]);flash('success','Exercício atualizado.');redirect('exercicios.php');}
$q=trim((string)getv('q'));$params=[$empresaId];$where='empresa_id=?';if($q!==''){$where.=' AND (nome LIKE ? OR grupo_muscular LIKE ? OR equipamento LIKE ?)';$params[]='%'.$q.'%';$params[]='%'.$q.'%';$params[]='%'.$q.'%';}
$rows=all_rows('SELECT * FROM exercicios WHERE '.$where.' ORDER BY grupo_muscular,nome LIMIT 300',$params);
render_header('Exercícios','treinos');
?>
<div class="card-soft mb-3"><div class="card-body"><form class="searchbar"><input name="q" class="form-control" value="<?= e($q) ?>" placeholder="Buscar exercício"><button class="btn btn-outline-primary">Buscar</button><a class="btn btn-primary ms-auto" href="exercicio_form.php">Novo exercício</a><a class="btn btn-outline-secondary" href="treinos.php">Voltar aos treinos</a></form></div></div>
<div class="card-soft"><div class="card-body table-responsive"><table class="table"><thead><tr><th>Nome</th><th>Grupo</th><th>Equipamento</th><th>Nível</th><th>Status</th><th>Ações</th></tr></thead><tbody><?php foreach($rows as $r): ?><tr><td><strong><?= e($r['nome']) ?></strong><br><small><?= e($r['descricao']) ?></small></td><td><?= e($r['grupo_muscular']) ?></td><td><?= e($r['equipamento']) ?></td><td><?= e($r['nivel']) ?></td><td><?= $r['ativo']?status_badge('ativo'):status_badge('inativo') ?></td><td><div class="actions"><a class="btn btn-sm btn-outline-secondary" href="exercicio_form.php?id=<?= (int)$r['id'] ?>">Editar</a><form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="toggle"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><input type="hidden" name="ativo" value="<?= $r['ativo']?'0':'1' ?>"><button class="btn btn-sm btn-outline-warning">Ativar/Inativar</button></form></div></td></tr><?php endforeach; if(!$rows): ?><tr><td colspan="6" class="text-muted">Nenhum exercício cadastrado.</td></tr><?php endif; ?></tbody></table></div></div>
<?php render_footer(); ?>
