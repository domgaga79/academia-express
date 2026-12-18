<?php
require_once __DIR__ . '/../app/bootstrap.php';
require_once __DIR__ . '/../app/layout.php';
require_auth();
$empresaId=current_empresa_id();
$id=(int)getv('id');
$plano=$id?one('SELECT * FROM planos_academia WHERE id=? AND empresa_id=?',[$id,$empresaId]):null;
if($id&&!$plano){flash('danger','Plano não encontrado.');redirect('planos.php');}
if(is_post()){
    csrf_validate();
    $nome=trim((string)post('nome'));
    $descricao=trim((string)post('descricao'));
    $valor=(float)str_replace(',','.',str_replace('.','',(string)post('valor')));
    $duracao=(int)post('duracao_dias',30);
    $limite=post('limite_acessos')!==''?(int)post('limite_acessos'):null;
    $ativo=(int)post('ativo',1);
    if($nome===''){flash('danger','Informe o nome do plano.');}
    else{
        if($id){exec_sql('UPDATE planos_academia SET nome=?,descricao=?,valor=?,duracao_dias=?,limite_acessos=?,ativo=? WHERE id=? AND empresa_id=?',[$nome,$descricao,$valor,$duracao,$limite,$ativo,$id,$empresaId]);flash('success','Plano atualizado.');}
        else{exec_sql('INSERT INTO planos_academia (empresa_id,nome,descricao,valor,duracao_dias,limite_acessos,ativo,criado_em) VALUES (?,?,?,?,?,?,?,NOW())',[$empresaId,$nome,$descricao,$valor,$duracao,$limite,$ativo]);flash('success','Plano criado.');}
        redirect('planos.php');
    }
}
render_header($id?'Editar plano':'Novo plano','planos');
?>
<form method="post" class="card-soft"><div class="card-body"><?= csrf_field() ?><div class="row g-3"><div class="col-md-6"><label class="form-label">Nome *</label><input class="form-control" name="nome" required value="<?= input_value($plano,'nome') ?>"></div><div class="col-md-3"><label class="form-label">Valor</label><input class="form-control" name="valor" value="<?= $plano?number_format((float)$plano['valor'],2,',','.'):'' ?>"></div><div class="col-md-3"><label class="form-label">Duração em dias</label><input type="number" class="form-control" name="duracao_dias" value="<?= input_value($plano,'duracao_dias',30) ?>"></div><div class="col-md-4"><label class="form-label">Limite de acessos</label><input type="number" class="form-control" name="limite_acessos" value="<?= input_value($plano,'limite_acessos') ?>" placeholder="Em branco = ilimitado"></div><div class="col-md-4"><label class="form-label">Status</label><select name="ativo" class="form-select"><option value="1" <?= selected($plano['ativo']??1,1) ?>>Ativo</option><option value="0" <?= selected($plano['ativo']??1,0) ?>>Inativo</option></select></div><div class="col-12"><label class="form-label">Descrição</label><textarea class="form-control" name="descricao" rows="3"><?= input_value($plano,'descricao') ?></textarea></div></div><div class="d-flex gap-2 mt-4"><button class="btn btn-primary">Salvar</button><a class="btn btn-outline-secondary" href="planos.php">Cancelar</a></div></div></form>
<?php render_footer(); ?>
