<?php
require_once __DIR__ . '/../app/bootstrap.php';
require_once __DIR__ . '/../app/layout.php';
require_auth();
$empresaId=current_empresa_id();$id=(int)getv('id');$treino=one('SELECT t.*, a.nome aluno_nome, p.nome professor_nome FROM treinos t INNER JOIN alunos a ON a.id=t.aluno_id LEFT JOIN professores p ON p.id=t.professor_id WHERE t.id=? AND t.empresa_id=?',[$id,$empresaId]);if(!$treino){flash('danger','Treino não encontrado.');redirect('treinos.php');}
$itens=all_rows('SELECT ti.*, e.nome exercicio_nome, e.grupo_muscular FROM treino_itens ti INNER JOIN exercicios e ON e.id=ti.exercicio_id WHERE ti.treino_id=? AND ti.empresa_id=? ORDER BY ti.ordem',[$id,$empresaId]);
render_header('Ficha de treino','treinos');
?>
<div class="card-soft mb-3"><div class="card-body d-flex justify-content-between flex-wrap gap-2"><div><h2 class="h4 mb-1"><?= e($treino['titulo']) ?> <?= status_badge($treino['status']) ?></h2><div class="text-muted">Aluno: <?= e($treino['aluno_nome']) ?> · Professor: <?= e($treino['professor_nome']?:'-') ?></div><div>Objetivo: <?= e($treino['objetivo']) ?> · Validade: <?= date_br($treino['validade']) ?></div></div><div class="actions no-print"><a class="btn btn-outline-secondary" href="treino_form.php?id=<?= $id ?>">Editar</a><button class="btn btn-primary" onclick="window.print()">Imprimir</button></div></div></div>
<div class="card-soft"><div class="card-body table-responsive"><table class="table"><thead><tr><th>#</th><th>Grupo</th><th>Exercício</th><th>Séries</th><th>Repetições</th><th>Carga</th><th>Descanso</th><th>Obs.</th></tr></thead><tbody><?php foreach($itens as $it): ?><tr><td><?= (int)$it['ordem'] ?></td><td><?= e($it['grupo_muscular']) ?></td><td><strong><?= e($it['exercicio_nome']) ?></strong></td><td><?= e($it['series']) ?></td><td><?= e($it['repeticoes']) ?></td><td><?= e($it['carga']) ?></td><td><?= e($it['descanso']) ?></td><td><?= e($it['observacoes']) ?></td></tr><?php endforeach; if(!$itens): ?><tr><td colspan="8" class="text-muted">Nenhum exercício vinculado.</td></tr><?php endif; ?></tbody></table></div></div>
<?php render_footer(); ?>
