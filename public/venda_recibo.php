<?php
require_once __DIR__ . '/../app/bootstrap.php';
require_auth();
$empresaId=current_empresa_id();$id=(int)getv('id');
$venda=one('SELECT v.*, e.nome empresa_nome, a.nome aluno_nome, u.nome usuario_nome FROM vendas v INNER JOIN empresas e ON e.id=v.empresa_id LEFT JOIN alunos a ON a.id=v.aluno_id INNER JOIN usuarios u ON u.id=v.usuario_id WHERE v.id=? AND v.empresa_id=?',[$id,$empresaId]);
if(!$venda){echo 'Venda não encontrada.';exit;}
$itens=all_rows('SELECT vi.*, p.nome produto_nome FROM venda_itens vi INNER JOIN produtos p ON p.id=vi.produto_id WHERE vi.venda_id=? AND vi.empresa_id=?',[$id,$empresaId]);
?>
<!doctype html><html lang="pt-BR"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Recibo #<?= $id ?></title><?= icon_head_tags('#0d6efd') ?><link rel="stylesheet" href="<?= e(url('assets/css/app.css')) ?>?v=<?= e(APP_VERSION) ?>"></head><body><div class="receipt"><h2><?= e($venda['empresa_nome']) ?></h2><div>Recibo de venda #<?= $id ?></div><div><?= datetime_br($venda['criado_em']) ?></div><div>Cliente: <?= e($venda['aluno_nome']?:'Venda avulsa') ?></div><div>Operador: <?= e($venda['usuario_nome']) ?></div><div class="line"></div><table><?php foreach($itens as $it): ?><tr><td><?= e($it['produto_nome']) ?><br><?= e($it['quantidade']) ?> x <?= money($it['preco']) ?></td><td style="text-align:right"><?= money($it['total']) ?></td></tr><?php endforeach; ?></table><div class="line"></div><p><strong>Total: <?= money($venda['total']) ?></strong></p><p>Forma: <?= e($venda['forma_pagamento']) ?></p><button class="no-print" onclick="window.print()">Imprimir</button></div></body></html>
