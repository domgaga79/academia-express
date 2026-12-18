<?php
require_once __DIR__ . '/../app/bootstrap.php';
require_once __DIR__ . '/../app/layout.php';
require_auth();
$empresaId=current_empresa_id();$user=current_user();
if(is_post()){
    csrf_validate();$action=post('action');
    if($action==='abrir'){
        $aberto=one('SELECT id FROM caixas WHERE empresa_id=? AND status="aberto" LIMIT 1',[$empresaId]);
        if($aberto){flash('warning','Já existe um caixa aberto.');}
        else{$saldo=(float)str_replace(',','.',str_replace('.','',post('saldo_inicial','0')));exec_sql('INSERT INTO caixas (empresa_id,usuario_abertura_id,saldo_inicial,status,aberto_em) VALUES (?,?,?,"aberto",NOW())',[$empresaId,$user['id'],$saldo]);flash('success','Caixa aberto.');}
    } elseif($action==='fechar'){
        $id=(int)post('id');$caixa=one('SELECT * FROM caixas WHERE id=? AND empresa_id=? AND status="aberto"',[$id,$empresaId]);
        if($caixa){$vendas=one('SELECT COALESCE(SUM(total),0) total FROM vendas WHERE empresa_id=? AND caixa_id=? AND status="pago"',[$empresaId,$id])['total']??0;$obs=trim((string)post('observacao'));$final=(float)$caixa['saldo_inicial']+(float)$vendas;exec_sql('UPDATE caixas SET usuario_fechamento_id=?, fechado_em=NOW(), total_vendas=?, total_entradas=0, total_saidas=0, saldo_final=?, status="fechado", observacao=? WHERE id=? AND empresa_id=?',[$user['id'],$vendas,$final,$obs,$id,$empresaId]);flash('success','Caixa fechado.');redirect('imprimir_caixa.php?id='.$id);} }
    redirect('caixa.php');
}
$aberto=one('SELECT c.*, u.nome usuario_nome FROM caixas c INNER JOIN usuarios u ON u.id=c.usuario_abertura_id WHERE c.empresa_id=? AND c.status="aberto" ORDER BY c.aberto_em DESC LIMIT 1',[$empresaId]);
$vendasAbertas=$aberto?all_rows('SELECT * FROM vendas WHERE empresa_id=? AND caixa_id=? ORDER BY criado_em DESC',[$empresaId,$aberto['id']]):[];
$totalAberto=0;foreach($vendasAbertas as $v){$totalAberto+=(float)$v['total'];}
$fechados=all_rows('SELECT c.*, ua.nome abriu, uf.nome fechou FROM caixas c INNER JOIN usuarios ua ON ua.id=c.usuario_abertura_id LEFT JOIN usuarios uf ON uf.id=c.usuario_fechamento_id WHERE c.empresa_id=? AND c.status="fechado" ORDER BY c.fechado_em DESC LIMIT 30',[$empresaId]);
render_header('Caixa','caixa');
?>
<div class="row g-3">
    <div class="col-lg-5"><div class="card-soft h-100"><div class="card-header"><?= $aberto?'Caixa aberto':'Abrir caixa' ?></div><div class="card-body"><?php if($aberto): ?><p><strong>Aberto por:</strong> <?= e($aberto['usuario_nome']) ?><br><strong>Desde:</strong> <?= datetime_br($aberto['aberto_em']) ?><br><strong>Saldo inicial:</strong> <?= money($aberto['saldo_inicial']) ?><br><strong>Vendas:</strong> <?= money($totalAberto) ?><br><strong>Previsão final:</strong> <?= money((float)$aberto['saldo_inicial']+$totalAberto) ?></p><form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="fechar"><input type="hidden" name="id" value="<?= (int)$aberto['id'] ?>"><label class="form-label">Observação de fechamento</label><textarea name="observacao" class="form-control" rows="3"></textarea><button class="btn btn-danger mt-3" data-confirm="Fechar o caixa atual?">Fechar caixa</button></form><?php else: ?><form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="abrir"><label class="form-label">Saldo inicial</label><input name="saldo_inicial" class="form-control" value="0,00"><button class="btn btn-primary mt-3">Abrir caixa</button></form><?php endif; ?></div></div></div>
    <div class="col-lg-7"><div class="card-soft h-100"><div class="card-header">Vendas no caixa aberto</div><div class="card-body table-responsive"><table class="table table-sm"><thead><tr><th>Data</th><th>Forma</th><th>Total</th></tr></thead><tbody><?php foreach($vendasAbertas as $v): ?><tr><td><?= datetime_br($v['criado_em']) ?></td><td><?= e($v['forma_pagamento']) ?></td><td><?= money($v['total']) ?></td></tr><?php endforeach; if(!$vendasAbertas): ?><tr><td colspan="3" class="text-muted">Nenhuma venda no caixa aberto.</td></tr><?php endif; ?></tbody></table></div></div></div>
    <div class="col-12"><div class="card-soft"><div class="card-header">Últimos fechamentos</div><div class="card-body table-responsive"><table class="table"><thead><tr><th>Aberto</th><th>Fechado</th><th>Vendas</th><th>Saldo final</th><th>Operadores</th><th></th></tr></thead><tbody><?php foreach($fechados as $c): ?><tr><td><?= datetime_br($c['aberto_em']) ?></td><td><?= datetime_br($c['fechado_em']) ?></td><td><?= money($c['total_vendas']) ?></td><td><?= money($c['saldo_final']) ?></td><td><?= e($c['abriu']) ?> / <?= e($c['fechou']?:'-') ?></td><td><a target="_blank" class="btn btn-sm btn-outline-primary" href="imprimir_caixa.php?id=<?= (int)$c['id'] ?>">Imprimir</a></td></tr><?php endforeach; if(!$fechados): ?><tr><td colspan="6" class="text-muted">Nenhum fechamento.</td></tr><?php endif; ?></tbody></table></div></div></div>
</div>
<?php render_footer(); ?>
