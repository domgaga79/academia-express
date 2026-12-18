<?php
require_once __DIR__ . '/../app/bootstrap.php';
require_once __DIR__ . '/../app/layout.php';
require_auth();
$empresaId=current_empresa_id();
if(is_post()&&post('action')==='toggle'){csrf_validate();$id=(int)post('id');$ativo=(int)post('ativo');exec_sql('UPDATE aulas SET ativo=? WHERE id=? AND empresa_id=?',[$ativo,$id,$empresaId]);flash('success','Aula atualizada.');redirect('aulas.php');}
$rows=all_rows('SELECT au.*, p.nome professor_nome FROM aulas au LEFT JOIN professores p ON p.id=au.professor_id WHERE au.empresa_id=? ORDER BY au.dia_semana, au.horario_inicio',[$empresaId]);
$dias=['Domingo','Segunda','Terça','Quarta','Quinta','Sexta','Sábado'];
render_header('Aulas coletivas','aulas');
?>
<div class="d-flex justify-content-end mb-3"><a class="btn btn-primary" href="aula_form.php">Nova aula</a></div><div class="card-soft"><div class="card-body table-responsive"><table class="table"><thead><tr><th>Aula</th><th>Dia/Horário</th><th>Professor</th><th>Vagas</th><th>Status</th><th>Ações</th></tr></thead><tbody><?php foreach($rows as $r): ?><tr><td><strong><?= e($r['nome']) ?></strong><br><small><?= e($r['descricao']) ?></small></td><td><?= e($dias[(int)$r['dia_semana']] ?? '-') ?> · <?= e(substr($r['horario_inicio'],0,5)) ?> às <?= e(substr($r['horario_fim'],0,5)) ?></td><td><?= e($r['professor_nome']?:'-') ?></td><td><?= (int)$r['vagas'] ?></td><td><?= $r['ativo']?status_badge('ativo'):status_badge('inativo') ?></td><td><div class="actions"><a class="btn btn-sm btn-outline-secondary" href="aula_form.php?id=<?= (int)$r['id'] ?>">Editar</a><a class="btn btn-sm btn-outline-primary" href="aula_inscricoes.php?aula_id=<?= (int)$r['id'] ?>">Inscrições</a><form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="toggle"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><input type="hidden" name="ativo" value="<?= $r['ativo']?'0':'1' ?>"><button class="btn btn-sm btn-outline-warning">Ativar/Inativar</button></form></div></td></tr><?php endforeach; if(!$rows): ?><tr><td colspan="6" class="text-muted">Nenhuma aula cadastrada.</td></tr><?php endif; ?></tbody></table></div></div>
<?php render_footer(); ?>
