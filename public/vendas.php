<?php
require_once __DIR__ . '/../app/bootstrap.php';
require_once __DIR__ . '/../app/layout.php';
require_auth();
$empresaId=current_empresa_id();
$rows=all_rows('SELECT v.*, a.nome aluno_nome, u.nome usuario_nome FROM vendas v LEFT JOIN alunos a ON a.id=v.aluno_id INNER JOIN usuarios u ON u.id=v.usuario_id WHERE v.empresa_id=? ORDER BY v.criado_em DESC LIMIT 200',[$empresaId]);
render_header('Vendas','vendas');
?>
<div class="d-flex justify-content-end mb-3"><a class="btn btn-primary" href="venda_form.php">Nova venda</a></div><div class="card-soft"><div class="card-body table-responsive"><table class="table"><thead><tr><th>Data</th><th>Aluno/Cliente</th><th>Operador</th><th>Forma</th><th>Total</th><th>Status</th><th></th></tr></thead><tbody><?php foreach($rows as $r): ?><tr><td><?= datetime_br($r['criado_em']) ?></td><td><?= e($r['aluno_nome']?:'Venda avulsa') ?></td><td><?= e($r['usuario_nome']) ?></td><td><?= e($r['forma_pagamento']) ?></td><td><?= money($r['total']) ?></td><td><?= status_badge($r['status']) ?></td><td><a class="btn btn-sm btn-outline-primary" href="venda_recibo.php?id=<?= (int)$r['id'] ?>" target="_blank">Recibo</a></td></tr><?php endforeach; if(!$rows): ?><tr><td colspan="7" class="text-muted">Nenhuma venda cadastrada.</td></tr><?php endif; ?></tbody></table></div></div>
<?php render_footer(); ?>
