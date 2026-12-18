<?php
require_once __DIR__ . '/../app/bootstrap.php';
require_once __DIR__ . '/../app/layout.php';
require_auth();
$empresaId=current_empresa_id();$user=current_user();
$produtos=all_rows('SELECT * FROM produtos WHERE empresa_id=? AND ativo=1 ORDER BY nome',[$empresaId]);$alunos=all_rows('SELECT id,nome FROM alunos WHERE empresa_id=? ORDER BY nome',[$empresaId]);
$caixa=one('SELECT * FROM caixas WHERE empresa_id=? AND status="aberto" ORDER BY aberto_em DESC LIMIT 1',[$empresaId]);
if(is_post()){
    csrf_validate();
    if(!$caixa){flash('danger','Abra o caixa antes de registrar vendas.');redirect('caixa.php');}
    $alunoId=post('aluno_id')!==''?(int)post('aluno_id'):null;$forma=post('forma_pagamento','Pix');$prodIds=$_POST['produto_id']??[];$qtds=$_POST['quantidade']??[];$total=0;$items=[];
    foreach($prodIds as $i=>$pid){$pid=(int)$pid;$qtd=(float)str_replace(',','.',($qtds[$i]??'0'));if($pid<=0||$qtd<=0)continue;$p=one('SELECT * FROM produtos WHERE id=? AND empresa_id=? AND ativo=1',[$pid,$empresaId]);if(!$p)continue;$subtotal=$qtd*(float)$p['preco'];$total+=$subtotal;$items[]=[$p,$qtd,$subtotal];}
    if(!$items){flash('danger','Adicione pelo menos um produto.');}
    else{db()->beginTransaction();try{exec_sql('INSERT INTO vendas (empresa_id,aluno_id,usuario_id,caixa_id,total,forma_pagamento,status,criado_em) VALUES (?,?,?,?,?,?,"pago",NOW())',[$empresaId,$alunoId,$user['id'],$caixa['id'],$total,$forma]);$vendaId=(int)last_id();foreach($items as $it){[$p,$qtd,$subtotal]=$it;exec_sql('INSERT INTO venda_itens (empresa_id,venda_id,produto_id,quantidade,preco,total) VALUES (?,?,?,?,?,?)',[$empresaId,$vendaId,$p['id'],$qtd,$p['preco'],$subtotal]);exec_sql('UPDATE produtos SET estoque=estoque-? WHERE id=? AND empresa_id=?',[$qtd,$p['id'],$empresaId]);exec_sql('INSERT INTO estoque_movimentos (empresa_id,produto_id,tipo,quantidade,observacao,criado_em) VALUES (?,?,"saida",?, ?, NOW())',[$empresaId,$p['id'],$qtd,'Venda #'.$vendaId]);}db()->commit();flash('success','Venda registrada.');redirect('venda_recibo.php?id='.$vendaId);}catch(Throwable $e){db()->rollBack();error_log($e->getMessage());flash('danger','Erro ao registrar venda.');}}
}
render_header('Nova venda','vendas');
?>
<?php if(!$caixa): ?><div class="alert alert-warning">Não há caixa aberto. <a href="caixa.php">Abrir caixa</a></div><?php endif; ?>
<form method="post" class="card-soft"><div class="card-body"><?= csrf_field() ?><div class="row g-3 mb-3"><div class="col-md-6"><label class="form-label">Aluno/Cliente</label><select name="aluno_id" class="form-select"><option value="">Venda avulsa</option><?php foreach($alunos as $a): ?><option value="<?= (int)$a['id'] ?>"><?= e($a['nome']) ?></option><?php endforeach; ?></select></div><div class="col-md-3"><label class="form-label">Forma</label><select name="forma_pagamento" class="form-select"><option>Pix</option><option>Dinheiro</option><option>Cartão</option></select></div></div><div class="table-responsive"><table class="table"><thead><tr><th>Produto</th><th style="width:160px">Qtd</th></tr></thead><tbody><?php for($i=0;$i<8;$i++): ?><tr><td><select name="produto_id[]" class="form-select"><option value="">Selecione</option><?php foreach($produtos as $p): ?><option value="<?= (int)$p['id'] ?>"><?= e($p['nome']) ?> - <?= money($p['preco']) ?> - Est. <?= e($p['estoque']) ?></option><?php endforeach; ?></select></td><td><input name="quantidade[]" class="form-control" placeholder="0"></td></tr><?php endfor; ?></tbody></table></div><div class="d-flex gap-2 mt-4"><button class="btn btn-primary" <?= !$caixa?'disabled':'' ?>>Registrar venda</button><a class="btn btn-outline-secondary" href="vendas.php">Cancelar</a></div></div></form>
<?php render_footer(); ?>
