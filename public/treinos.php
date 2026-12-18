<?php
require_once __DIR__ . '/../app/bootstrap.php';
require_once __DIR__ . '/../app/layout.php';
require_auth();
$empresaId=current_empresa_id();
$q=trim((string)getv('q'));$params=[$empresaId];$where='t.empresa_id=?';if($q!==''){$where.=' AND (a.nome LIKE ? OR t.titulo LIKE ? OR t.objetivo LIKE ?)';$params[]='%'.$q.'%';$params[]='%'.$q.'%';$params[]='%'.$q.'%';}
$rows=all_rows('SELECT t.*, a.nome aluno_nome, p.nome professor_nome FROM treinos t INNER JOIN alunos a ON a.id=t.aluno_id LEFT JOIN professores p ON p.id=t.professor_id WHERE '.$where.' ORDER BY t.criado_em DESC LIMIT 200',$params);
render_header('Treinos','treinos');
?>
<div class="card-soft mb-3"><div class="card-body"><form class="searchbar"><input class="form-control" name="q" value="<?= e($q) ?>" placeholder="Buscar aluno, treino ou objetivo"><button class="btn btn-outline-primary">Buscar</button><a class="btn btn-primary ms-auto" href="treino_form.php">Novo treino</a><a class="btn btn-outline-secondary" href="exercicios.php">Biblioteca de exercícios</a></form></div></div>
<div class="card-soft"><div class="card-body table-responsive"><table class="table"><thead><tr><th>Treino</th><th>Aluno</th><th>Professor</th><th>Validade</th><th>Status</th><th>Ações</th></tr></thead><tbody><?php foreach($rows as $r): ?><tr><td><strong><?= e($r['titulo']) ?></strong><br><small><?= e($r['objetivo']) ?></small></td><td><?= e($r['aluno_nome']) ?></td><td><?= e($r['professor_nome']?:'-') ?></td><td><?= date_br($r['validade']) ?></td><td><?= status_badge($r['status']) ?></td><td><div class="actions"><a class="btn btn-sm btn-outline-primary" href="treino_view.php?id=<?= (int)$r['id'] ?>">Ver</a><a class="btn btn-sm btn-outline-secondary" href="treino_form.php?id=<?= (int)$r['id'] ?>">Editar</a></div></td></tr><?php endforeach; if(!$rows): ?><tr><td colspan="6" class="text-muted">Nenhum treino cadastrado.</td></tr><?php endif; ?></tbody></table></div></div>
<?php render_footer(); ?>
