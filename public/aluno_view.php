<?php
require_once __DIR__ . '/../app/bootstrap.php';
require_once __DIR__ . '/../app/layout.php';
require_auth();
$empresaId = current_empresa_id();
$id = (int)getv('id');
$aluno = one('SELECT * FROM alunos WHERE id=? AND empresa_id=?', [$id, $empresaId]);
if (!$aluno) { flash('danger','Aluno não encontrado.'); redirect('alunos.php'); }
$matricula = one('SELECT m.*, p.nome plano_nome FROM matriculas m INNER JOIN planos_academia p ON p.id=m.plano_id WHERE m.aluno_id=? AND m.empresa_id=? AND m.status="ativa" ORDER BY m.data_fim DESC LIMIT 1', [$id,$empresaId]);
$mensalidades = all_rows('SELECT * FROM mensalidades WHERE aluno_id=? AND empresa_id=? ORDER BY vencimento DESC LIMIT 12', [$id,$empresaId]);
$checkins = all_rows('SELECT * FROM checkins WHERE aluno_id=? AND empresa_id=? ORDER BY criado_em DESC LIMIT 10', [$id,$empresaId]);
$treinos = all_rows('SELECT t.*, p.nome professor_nome FROM treinos t LEFT JOIN professores p ON p.id=t.professor_id WHERE t.aluno_id=? AND t.empresa_id=? ORDER BY t.criado_em DESC LIMIT 6', [$id,$empresaId]);
$avaliacoes = all_rows('SELECT * FROM avaliacoes_fisicas WHERE aluno_id=? AND empresa_id=? ORDER BY criado_em DESC LIMIT 6', [$id,$empresaId]);
$linkPublico = public_url('area_aluno.php?token=' . $aluno['token_publico']);
render_header('Perfil do aluno', 'alunos');
?>
<div class="card-soft mb-3"><div class="card-body">
    <div class="profile-head flex-wrap">
        <div class="avatar"><?= e(strtoupper(substr($aluno['nome'],0,1))) ?></div>
        <div class="me-auto">
            <h2 class="h4 mb-1"><?= e($aluno['nome']) ?> <?= status_badge($aluno['status']) ?></h2>
            <div class="text-muted"><?= e($aluno['whatsapp'] ?: '-') ?> · <?= e($aluno['email'] ?: '-') ?></div>
            <div class="small">Plano atual: <strong><?= e($matricula['plano_nome'] ?? 'Sem matrícula ativa') ?></strong> <?php if($matricula): ?>até <?= date_br($matricula['data_fim']) ?><?php endif; ?></div>
        </div>
        <div class="actions no-print">
            <a class="btn btn-outline-primary" href="aluno_form.php?id=<?= $id ?>"><i class="bi bi-pencil"></i> Editar</a>
            <a class="btn btn-primary" href="matricula_form.php?aluno_id=<?= $id ?>"><i class="bi bi-tags"></i> Nova matrícula</a>
            <a class="btn btn-outline-success" href="<?= e($linkPublico) ?>" target="_blank"><i class="bi bi-phone"></i> Área do aluno</a>
        </div>
    </div>
</div></div>
<div class="row g-3">
    <div class="col-lg-6"><div class="card-soft h-100"><div class="card-header d-flex justify-content-between"><span>Mensalidades</span><a href="mensalidade_form.php?aluno_id=<?= $id ?>" class="btn btn-sm btn-outline-primary">Nova</a></div><div class="card-body table-responsive"><table class="table table-sm"><thead><tr><th>Venc.</th><th>Valor</th><th>Status</th></tr></thead><tbody><?php foreach($mensalidades as $m): ?><tr><td><?= date_br($m['vencimento']) ?></td><td><?= money($m['valor']) ?></td><td><?= status_badge($m['status']) ?></td></tr><?php endforeach; if(!$mensalidades): ?><tr><td colspan="3" class="text-muted">Sem mensalidades.</td></tr><?php endif; ?></tbody></table></div></div></div>
    <div class="col-lg-6"><div class="card-soft h-100"><div class="card-header">Últimos check-ins</div><div class="card-body"><?php foreach($checkins as $c): ?><div class="d-flex justify-content-between border-bottom py-2"><span><?= e($c['origem']) ?></span><small><?= datetime_br($c['criado_em']) ?></small></div><?php endforeach; if(!$checkins): ?><div class="text-muted">Nenhum check-in.</div><?php endif; ?></div></div></div>
    <div class="col-lg-6"><div class="card-soft h-100"><div class="card-header d-flex justify-content-between"><span>Treinos</span><a href="treino_form.php?aluno_id=<?= $id ?>" class="btn btn-sm btn-outline-primary">Novo</a></div><div class="card-body"><?php foreach($treinos as $t): ?><div class="border-bottom py-2"><strong><?= e($t['titulo']) ?></strong><br><small><?= e($t['objetivo']) ?> · Validade: <?= date_br($t['validade']) ?></small></div><?php endforeach; if(!$treinos): ?><div class="text-muted">Nenhum treino.</div><?php endif; ?></div></div></div>
    <div class="col-lg-6"><div class="card-soft h-100"><div class="card-header d-flex justify-content-between"><span>Avaliações físicas</span><a href="avaliacao_form.php?aluno_id=<?= $id ?>" class="btn btn-sm btn-outline-primary">Nova</a></div><div class="card-body table-responsive"><table class="table table-sm"><thead><tr><th>Data</th><th>Peso</th><th>IMC</th></tr></thead><tbody><?php foreach($avaliacoes as $av): ?><tr><td><?= datetime_br($av['criado_em']) ?></td><td><?= e($av['peso']) ?> kg</td><td><?= e($av['imc']) ?></td></tr><?php endforeach; if(!$avaliacoes): ?><tr><td colspan="3" class="text-muted">Sem avaliações.</td></tr><?php endif; ?></tbody></table></div></div></div>
    <div class="col-12"><div class="card-soft"><div class="card-header">Link público do aluno</div><div class="card-body"><input class="form-control" readonly value="<?= e($linkPublico) ?>"><small class="text-muted">Use esse link para o aluno consultar ficha, pagamentos, avaliações e check-ins pelo celular.</small></div></div></div>
</div>
<?php render_footer(); ?>
