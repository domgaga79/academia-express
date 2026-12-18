<?php
require_once __DIR__ . '/../app/bootstrap.php';
require_once __DIR__ . '/../app/layout.php';
require_auth();
$empresaId=current_empresa_id();
$alunoId=(int)getv('aluno_id');
$aluno=one('SELECT * FROM alunos WHERE id=? AND empresa_id=?',[$alunoId,$empresaId]);
if(!$aluno){flash('danger','Aluno não encontrado.');redirect('alunos.php');}
$planos=all_rows('SELECT * FROM planos_academia WHERE empresa_id=? AND ativo=1 ORDER BY nome',[$empresaId]);
if(is_post()){
    csrf_validate();
    $planoId=(int)post('plano_id');
    $inicio=post('data_inicio')?:date('Y-m-d');
    $plano=one('SELECT * FROM planos_academia WHERE id=? AND empresa_id=? AND ativo=1',[$planoId,$empresaId]);
    if(!$plano){flash('danger','Plano inválido.');}
    else{
        $fim=date('Y-m-d',strtotime($inicio.' + '.(int)$plano['duracao_dias'].' days'));
        db()->beginTransaction();
        try{
            exec_sql('UPDATE matriculas SET status="encerrada" WHERE empresa_id=? AND aluno_id=? AND status="ativa"',[$empresaId,$alunoId]);
            exec_sql('INSERT INTO matriculas (empresa_id,aluno_id,plano_id,data_inicio,data_fim,status,valor,criado_em) VALUES (?,?,?,?,?,?,?,NOW())',[$empresaId,$alunoId,$planoId,$inicio,$fim,'ativa',$plano['valor']]);
            $matriculaId=(int)last_id();
            exec_sql('INSERT INTO mensalidades (empresa_id,aluno_id,matricula_id,descricao,competencia,vencimento,valor,status,criado_em) VALUES (?,?,?,?,?,?,?,"pendente",NOW())',[$empresaId,$alunoId,$matriculaId,'Mensalidade - '.$plano['nome'],date('Y-m',strtotime($inicio)),$fim,$plano['valor']]);
            exec_sql('UPDATE alunos SET status="ativo", atualizado_em=NOW() WHERE id=? AND empresa_id=?',[$alunoId,$empresaId]);
            db()->commit();
            log_action('Matrícula criada','matriculas',$matriculaId);
            flash('success','Matrícula criada e mensalidade gerada.');
            redirect('aluno_view.php?id='.$alunoId);
        }catch(Throwable $e){db()->rollBack();error_log($e->getMessage());flash('danger','Erro ao criar matrícula.');}
    }
}
render_header('Nova matrícula','alunos');
?>
<form method="post" class="card-soft"><div class="card-body"><?= csrf_field() ?><h2 class="h5 mb-3"><?= e($aluno['nome']) ?></h2><div class="row g-3"><div class="col-md-6"><label class="form-label">Plano</label><select name="plano_id" class="form-select" required><option value="">Selecione</option><?php foreach($planos as $p): ?><option value="<?= (int)$p['id'] ?>"><?= e($p['nome']) ?> - <?= money($p['valor']) ?> / <?= (int)$p['duracao_dias'] ?> dias</option><?php endforeach; ?></select></div><div class="col-md-3"><label class="form-label">Data de início</label><input type="date" name="data_inicio" class="form-control" value="<?= e(date('Y-m-d')) ?>"></div></div><div class="d-flex gap-2 mt-4"><button class="btn btn-primary">Criar matrícula</button><a class="btn btn-outline-secondary" href="aluno_view.php?id=<?= $alunoId ?>">Cancelar</a></div></div></form>
<?php render_footer(); ?>
