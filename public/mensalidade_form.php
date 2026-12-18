<?php
require_once __DIR__ . '/../app/bootstrap.php';
require_once __DIR__ . '/../app/layout.php';
require_auth();
$empresaId=current_empresa_id();
$id=(int)getv('id');$alunoId=(int)getv('aluno_id');
$mens=$id?one('SELECT * FROM mensalidades WHERE id=? AND empresa_id=?',[$id,$empresaId]):null;
if($id&&!$mens){flash('danger','Mensalidade não encontrada.');redirect('mensalidades.php');}
$alunos=all_rows('SELECT id,nome FROM alunos WHERE empresa_id=? ORDER BY nome',[$empresaId]);
if(is_post()){
    csrf_validate();
    $aluno=(int)post('aluno_id');$desc=trim((string)post('descricao')) ?: 'Mensalidade';$comp=trim((string)post('competencia')) ?: date('Y-m');$venc=post('vencimento') ?: date('Y-m-d');
    $valor=(float)str_replace(',','.',str_replace('.','',(string)post('valor')));
    $desconto=(float)str_replace(',','.',str_replace('.','',(string)post('desconto','0')));
    $acrescimo=(float)str_replace(',','.',str_replace('.','',(string)post('acrescimo','0')));
    $obs=trim((string)post('observacao'));
    if(!$aluno || $valor<=0){flash('danger','Informe aluno e valor.');}
    else{
        if($id){exec_sql('UPDATE mensalidades SET aluno_id=?,descricao=?,competencia=?,vencimento=?,valor=?,desconto=?,acrescimo=?,observacao=?,atualizado_em=NOW() WHERE id=? AND empresa_id=?',[$aluno,$desc,$comp,$venc,$valor,$desconto,$acrescimo,$obs,$id,$empresaId]);flash('success','Mensalidade atualizada.');}
        else{exec_sql('INSERT INTO mensalidades (empresa_id,aluno_id,descricao,competencia,vencimento,valor,desconto,acrescimo,observacao,status,criado_em) VALUES (?,?,?,?,?,?,?,?,?,"pendente",NOW())',[$empresaId,$aluno,$desc,$comp,$venc,$valor,$desconto,$acrescimo,$obs]);flash('success','Mensalidade criada.');}
        redirect('mensalidades.php');
    }
}
render_header($id?'Editar mensalidade':'Nova mensalidade','mensalidades');
?>
<form method="post" class="card-soft"><div class="card-body"><?= csrf_field() ?><div class="row g-3"><div class="col-md-6"><label class="form-label">Aluno</label><select name="aluno_id" class="form-select" required><option value="">Selecione</option><?php foreach($alunos as $a): ?><option value="<?= (int)$a['id'] ?>" <?= selected($mens['aluno_id']??$alunoId,$a['id']) ?>><?= e($a['nome']) ?></option><?php endforeach; ?></select></div><div class="col-md-6"><label class="form-label">Descrição</label><input name="descricao" class="form-control" value="<?= input_value($mens,'descricao','Mensalidade') ?>"></div><div class="col-md-3"><label class="form-label">Competência</label><input name="competencia" class="form-control" value="<?= input_value($mens,'competencia',date('Y-m')) ?>"></div><div class="col-md-3"><label class="form-label">Vencimento</label><input type="date" name="vencimento" class="form-control" value="<?= input_value($mens,'vencimento',date('Y-m-d')) ?>"></div><div class="col-md-2"><label class="form-label">Valor</label><input name="valor" class="form-control" value="<?= $mens?number_format((float)$mens['valor'],2,',','.'):'' ?>"></div><div class="col-md-2"><label class="form-label">Desconto</label><input name="desconto" class="form-control" value="<?= $mens?number_format((float)$mens['desconto'],2,',','.'):'' ?>"></div><div class="col-md-2"><label class="form-label">Acréscimo</label><input name="acrescimo" class="form-control" value="<?= $mens?number_format((float)$mens['acrescimo'],2,',','.'):'' ?>"></div><div class="col-12"><label class="form-label">Observação</label><textarea name="observacao" class="form-control" rows="3"><?= input_value($mens,'observacao') ?></textarea></div></div><div class="d-flex gap-2 mt-4"><button class="btn btn-primary">Salvar</button><a class="btn btn-outline-secondary" href="mensalidades.php">Cancelar</a></div></div></form>
<?php render_footer(); ?>
