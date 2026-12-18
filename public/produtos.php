<?php
require_once __DIR__ . '/../app/bootstrap.php';
require_once __DIR__ . '/../app/layout.php';
require_auth();
$empresaId=current_empresa_id();
if(is_post()&&post('action')==='toggle'){csrf_validate();$id=(int)post('id');$ativo=(int)post('ativo');exec_sql('UPDATE produtos SET ativo=? WHERE id=? AND empresa_id=?',[$ativo,$id,$empresaId]);flash('success','Produto atualizado.');redirect('produtos.php');}
$q=trim((string)getv('q'));$params=[$empresaId];$where='empresa_id=?';if($q!==''){$where.=' AND (nome LIKE ? OR categoria LIKE ?)';$params[]='%'.$q.'%';$params[]='%'.$q.'%';}
$rows=all_rows('SELECT * FROM produtos WHERE '.$where.' ORDER BY ativo DESC,nome LIMIT 300',$params);
render_header('Produtos','produtos');
?>
<div class="card-soft mb-3"><div class="card-body"><form class="searchbar"><input class="form-control" name="q" value="<?= e($q) ?>" placeholder="Buscar produto"><button class="btn btn-outline-primary">Buscar</button><a class="btn btn-primary ms-auto" href="produto_form.php">Novo produto</a></form></div></div>
<div class="card-soft"><div class="card-body table-responsive"><table class="table"><thead><tr><th>Produto</th><th>Categoria</th><th>Preço</th><th>Custo</th><th>Estoque</th><th>Status</th><th>Ações</th></tr></thead><tbody><?php foreach($rows as $r): ?><tr class="<?= ((float)$r['estoque'] <= (float)$r['estoque_minimo'])?'table-warning':'' ?>"><td><strong><?= e($r['nome']) ?></strong></td><td><?= e($r['categoria']) ?></td><td><?= money($r['preco']) ?></td><td><?= money($r['custo']) ?></td><td><?= e($r['estoque']) ?> <small class="text-muted">min. <?= e($r['estoque_minimo']) ?></small></td><td><?= $r['ativo']?status_badge('ativo'):status_badge('inativo') ?></td><td><div class="actions"><a class="btn btn-sm btn-outline-secondary" href="produto_form.php?id=<?= (int)$r['id'] ?>">Editar</a><form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="toggle"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><input type="hidden" name="ativo" value="<?= $r['ativo']?'0':'1' ?>"><button class="btn btn-sm btn-outline-warning">Ativar/Inativar</button></form></div></td></tr><?php endforeach; if(!$rows): ?><tr><td colspan="7" class="text-muted">Nenhum produto cadastrado.</td></tr><?php endif; ?></tbody></table></div></div>
<?php render_footer(); ?>
