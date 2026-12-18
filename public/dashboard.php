<?php
require_once __DIR__ . '/../app/bootstrap.php';
require_once __DIR__ . '/../app/layout.php';
require_auth();
$empresaId = current_empresa_id();
$hoje = date('Y-m-d');
$mesInicio = date('Y-m-01');
$mesFim = date('Y-m-t');

$stats = [
    'alunos_ativos' => one('SELECT COUNT(*) total FROM alunos WHERE empresa_id=? AND status="ativo"', [$empresaId])['total'] ?? 0,
    'vencidos' => one('SELECT COUNT(*) total FROM mensalidades WHERE empresa_id=? AND status="pendente" AND vencimento < ?', [$empresaId, $hoje])['total'] ?? 0,
    'receita_mes' => one('SELECT COALESCE(SUM(valor - desconto + acrescimo),0) total FROM mensalidades WHERE empresa_id=? AND status="pago" AND data_pagamento BETWEEN ? AND ?', [$empresaId, $mesInicio, $mesFim])['total'] ?? 0,
    'checkins_hoje' => one('SELECT COUNT(*) total FROM checkins WHERE empresa_id=? AND DATE(criado_em)=?', [$empresaId, $hoje])['total'] ?? 0,
];
$proximos = all_rows('SELECT m.*, a.nome FROM mensalidades m INNER JOIN alunos a ON a.id=m.aluno_id WHERE m.empresa_id=? AND m.status="pendente" AND m.vencimento BETWEEN ? AND DATE_ADD(?, INTERVAL 7 DAY) ORDER BY m.vencimento ASC LIMIT 8', [$empresaId, $hoje, $hoje]);
$atrasados = all_rows('SELECT m.*, a.nome, a.whatsapp FROM mensalidades m INNER JOIN alunos a ON a.id=m.aluno_id WHERE m.empresa_id=? AND m.status="pendente" AND m.vencimento < ? ORDER BY m.vencimento ASC LIMIT 8', [$empresaId, $hoje]);
$ultimosCheckins = all_rows('SELECT c.criado_em, a.nome FROM checkins c INNER JOIN alunos a ON a.id=c.aluno_id WHERE c.empresa_id=? ORDER BY c.criado_em DESC LIMIT 8', [$empresaId]);
render_header('Dashboard', 'dashboard');
?>
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3"><?= card_metric('Alunos ativos', (string)$stats['alunos_ativos'], 'bi-people') ?></div>
    <div class="col-6 col-xl-3"><?= card_metric('Mensalidades vencidas', (string)$stats['vencidos'], 'bi-exclamation-triangle') ?></div>
    <div class="col-6 col-xl-3"><?= card_metric('Receita do mês', money($stats['receita_mes']), 'bi-cash-coin') ?></div>
    <div class="col-6 col-xl-3"><?= card_metric('Check-ins hoje', (string)$stats['checkins_hoje'], 'bi-qr-code-scan') ?></div>
</div>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="card-soft h-100">
            <div class="card-header d-flex justify-content-between align-items-center"><span>Vencimentos próximos</span><a href="mensalidades.php" class="btn btn-sm btn-outline-primary">Ver tudo</a></div>
            <div class="card-body table-responsive">
                <table class="table table-sm">
                    <thead><tr><th>Aluno</th><th>Vencimento</th><th>Valor</th></tr></thead>
                    <tbody>
                    <?php foreach ($proximos as $p): ?>
                        <tr><td><?= e($p['nome']) ?></td><td><?= date_br($p['vencimento']) ?></td><td><?= money($p['valor']) ?></td></tr>
                    <?php endforeach; if (!$proximos): ?>
                        <tr><td colspan="3" class="text-muted">Nenhum vencimento nos próximos 7 dias.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card-soft h-100">
            <div class="card-header">Alunos em atraso</div>
            <div class="card-body table-responsive">
                <table class="table table-sm">
                    <thead><tr><th>Aluno</th><th>Vencimento</th><th>Valor</th><th></th></tr></thead>
                    <tbody>
                    <?php foreach ($atrasados as $a):
                        $msg = rawurlencode('Olá, ' . $a['nome'] . '! Sua mensalidade da academia está em aberto com vencimento em ' . date_br($a['vencimento']) . ' no valor de ' . money($a['valor']) . '.');
                        $whats = only_digits($a['whatsapp'] ?? '');
                    ?>
                        <tr><td><?= e($a['nome']) ?></td><td><?= date_br($a['vencimento']) ?></td><td><?= money($a['valor']) ?></td><td><?php if ($whats): ?><a target="_blank" class="btn btn-sm btn-success" href="https://wa.me/55<?= e($whats) ?>?text=<?= $msg ?>"><i class="bi bi-whatsapp"></i></a><?php endif; ?></td></tr>
                    <?php endforeach; if (!$atrasados): ?>
                        <tr><td colspan="4" class="text-muted">Nenhuma mensalidade atrasada.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card-soft h-100">
            <div class="card-header">Últimos check-ins</div>
            <div class="card-body">
                <?php foreach ($ultimosCheckins as $c): ?>
                    <div class="d-flex justify-content-between border-bottom py-2"><span><?= e($c['nome']) ?></span><small><?= datetime_br($c['criado_em']) ?></small></div>
                <?php endforeach; if (!$ultimosCheckins): ?>
                    <div class="text-muted">Nenhum check-in registrado ainda.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card-soft h-100">
            <div class="card-header">Atalhos rápidos</div>
            <div class="card-body d-grid gap-2">
                <a class="btn btn-primary" href="aluno_form.php"><i class="bi bi-person-plus"></i> Novo aluno</a>
                <a class="btn btn-outline-primary" href="checkin.php"><i class="bi bi-qr-code-scan"></i> Registrar check-in</a>
                <a class="btn btn-outline-primary" href="mensalidade_form.php"><i class="bi bi-receipt"></i> Nova mensalidade</a>
                <a class="btn btn-outline-primary" href="venda_form.php"><i class="bi bi-cart-plus"></i> Nova venda</a>
            </div>
        </div>
    </div>
</div>
<?php render_footer(); ?>
