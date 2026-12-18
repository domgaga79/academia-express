<?php
require_once __DIR__ . '/../app/bootstrap.php';
require_once __DIR__ . '/../app/layout.php';
require_auth();
$empresaId=current_empresa_id();
$selecionado=null;$alerta='';
if(is_post() && post('action')==='registrar'){
    csrf_validate();
    $alunoId=(int)post('aluno_id');
    $aluno=one('SELECT * FROM alunos WHERE id=? AND empresa_id=?',[$alunoId,$empresaId]);
    if(!$aluno){flash('danger','Aluno não encontrado.');}
    else{
        $bloqueio=one('SELECT * FROM mensalidades WHERE empresa_id=? AND aluno_id=? AND status="pendente" AND vencimento < CURDATE() ORDER BY vencimento ASC LIMIT 1',[$empresaId,$alunoId]);
        if(($aluno['status']==='ativo' || post('forcar')==='1') && (!$bloqueio || post('forcar')==='1')){
            exec_sql('INSERT INTO checkins (empresa_id,aluno_id,usuario_id,origem,criado_em) VALUES (?,?,?,?,NOW())',[$empresaId,$alunoId,current_user()['id'],'Recepção']);
            log_action('Check-in registrado','checkins',$alunoId);
            flash('success','Check-in registrado para '.$aluno['nome'].'.');
            redirect('checkin.php');
        } else {
            $selecionado=$aluno;
            $alerta=$bloqueio?'Aluno possui mensalidade vencida em '.date_br($bloqueio['vencimento']).'.':'Aluno não está ativo.';
        }
    }
}
$q=trim((string)getv('q'));
$resultados=[];
if($q!==''){
    $like='%'.$q.'%';
    $resultados=all_rows('SELECT * FROM alunos WHERE empresa_id=? AND (nome LIKE ? OR cpf LIKE ? OR whatsapp LIKE ?) ORDER BY nome LIMIT 25',[$empresaId,$like,$like,$like]);
}
$hoje=all_rows('SELECT c.criado_em,a.nome FROM checkins c INNER JOIN alunos a ON a.id=c.aluno_id WHERE c.empresa_id=? AND DATE(c.criado_em)=CURDATE() ORDER BY c.criado_em DESC LIMIT 20',[$empresaId]);
render_header('Check-in','checkin');
?>
<div class="row g-3">
    <div class="col-lg-7">
        <div class="card-soft mb-3"><div class="card-header">Buscar aluno</div><div class="card-body"><form method="get" class="searchbar"><input class="form-control" name="q" value="<?= e($q) ?>" autofocus placeholder="Nome, CPF ou WhatsApp"><button class="btn btn-primary"><i class="bi bi-search"></i> Buscar</button></form></div></div>
        <?php if($alerta && $selecionado): ?><div class="alert alert-warning"><strong>Atenção:</strong> <?= e($alerta) ?><form method="post" class="mt-2"><?= csrf_field() ?><input type="hidden" name="action" value="registrar"><input type="hidden" name="forcar" value="1"><input type="hidden" name="aluno_id" value="<?= (int)$selecionado['id'] ?>"><button class="btn btn-warning" data-confirm="Registrar mesmo com alerta?">Registrar mesmo assim</button></form></div><?php endif; ?>
        <div class="card-soft"><div class="card-body table-responsive"><table class="table"><thead><tr><th>Aluno</th><th>Status</th><th>Contato</th><th></th></tr></thead><tbody><?php foreach($resultados as $r): ?><tr><td><strong><?= e($r['nome']) ?></strong><br><small>CPF: <?= e($r['cpf']?:'-') ?></small></td><td><?= status_badge($r['status']) ?></td><td><?= e($r['whatsapp']?:'-') ?></td><td><form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="registrar"><input type="hidden" name="aluno_id" value="<?= (int)$r['id'] ?>"><button class="btn btn-success"><i class="bi bi-check2-circle"></i> Check-in</button></form></td></tr><?php endforeach; if($q!==''&&!$resultados): ?><tr><td colspan="4" class="text-muted">Nenhum aluno encontrado.</td></tr><?php endif; if($q===''): ?><tr><td colspan="4" class="text-muted">Digite para buscar e registrar entrada.</td></tr><?php endif; ?></tbody></table></div></div>
    </div>
    <div class="col-lg-5"><div class="card-soft"><div class="card-header">Entradas de hoje</div><div class="card-body"><?php foreach($hoje as $h): ?><div class="d-flex justify-content-between border-bottom py-2"><strong><?= e($h['nome']) ?></strong><span><?= e(date('H:i',strtotime($h['criado_em']))) ?></span></div><?php endforeach; if(!$hoje): ?><div class="text-muted">Nenhum check-in hoje.</div><?php endif; ?></div></div></div>
</div>
<?php render_footer(); ?>
