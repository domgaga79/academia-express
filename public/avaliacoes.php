<?php
require_once __DIR__ . '/../app/bootstrap.php';
require_once __DIR__ . '/../app/layout.php';
require_auth();
$empresaId=current_empresa_id();
$q=trim((string)getv('q'));$params=[$empresaId];$where='av.empresa_id=?';if($q!==''){$where.=' AND a.nome LIKE ?';$params[]='%'.$q.'%';}
$rows=all_rows('SELECT av.*, a.nome aluno_nome, p.nome professor_nome FROM avaliacoes_fisicas av INNER JOIN alunos a ON a.id=av.aluno_id LEFT JOIN professores p ON p.id=av.professor_id WHERE '.$where.' ORDER BY av.criado_em DESC LIMIT 200',$params);
render_header('Avaliações físicas','avaliacoes');
?>
<div class="card-soft mb-3"><div class="card-body"><form class="searchbar"><input name="q" class="form-control" value="<?= e($q) ?>" placeholder="Buscar aluno"><button class="btn btn-outline-primary">Buscar</button><a class="btn btn-primary ms-auto" href="avaliacao_form.php">Nova avaliação</a></form></div></div>
<div class="card-soft"><div class="card-body table-responsive"><table class="table"><thead><tr><th>Data</th><th>Aluno</th><th>Professor</th><th>Peso</th><th>Altura</th><th>IMC</th><th>Gordura</th><th>Ações</th></tr></thead><tbody><?php foreach($rows as $r): ?><tr><td><?= datetime_br($r['criado_em']) ?></td><td><strong><?= e($r['aluno_nome']) ?></strong></td><td><?= e($r['professor_nome']?:'-') ?></td><td><?= e($r['peso']) ?> kg</td><td><?= e($r['altura']) ?> m</td><td><?= e($r['imc']) ?></td><td><?= e($r['gordura_percentual']) ?>%</td><td><a class="btn btn-sm btn-outline-primary" href="avaliacao_form.php?id=<?= (int)$r['id'] ?>">Editar</a></td></tr><?php endforeach; if(!$rows): ?><tr><td colspan="8" class="text-muted">Nenhuma avaliação cadastrada.</td></tr><?php endif; ?></tbody></table></div></div>
<?php render_footer(); ?>
