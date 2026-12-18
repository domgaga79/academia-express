<?php
require_once __DIR__ . '/../app/bootstrap.php';
require_once __DIR__ . '/../app/layout.php';
require_auth();
$empresaId=current_empresa_id();
if(is_post()){
    csrf_validate();
    $action=post('action');$id=(int)post('id');
    $mens=one('SELECT * FROM mensalidades WHERE id=? AND empresa_id=?',[$id,$empresaId]);
    if($mens){
        if($action==='pagar'){
            $metodo=post('metodo_pagamento','Pix');
            exec_sql('UPDATE mensalidades SET status="pago", metodo_pagamento=?, data_pagamento=?, atualizado_em=NOW() WHERE id=? AND empresa_id=?',[$metodo,date('Y-m-d'),$id,$empresaId]);
            log_action('Mensalidade paga','mensalidades',$id);
            flash('success','Mensalidade marcada como paga.');
        } elseif($action==='cancelar'){
            exec_sql('UPDATE mensalidades SET status="cancelado", atualizado_em=NOW() WHERE id=? AND empresa_id=?',[$id,$empresaId]);
            flash('success','Mensalidade cancelada.');
        } elseif($action==='estornar'){
            exec_sql('UPDATE mensalidades SET status="pendente", metodo_pagamento=NULL, data_pagamento=NULL, atualizado_em=NOW() WHERE id=? AND empresa_id=?',[$id,$empresaId]);
            flash('success','Pagamento estornado.');
        }
    }
    redirect('mensalidades.php');
}
$status=(string)getv('status','pendente');$q=trim((string)getv('q'));
$params=[$empresaId];$where='m.empresa_id=?';
if($status!==''){ $where.=' AND m.status=?'; $params[]=$status; }
if($q!==''){ $where.=' AND (a.nome LIKE ? OR m.descricao LIKE ?)'; $params[]='%'.$q.'%'; $params[]='%'.$q.'%'; }
$rows=all_rows('SELECT m.*, a.nome aluno_nome, a.whatsapp FROM mensalidades m INNER JOIN alunos a ON a.id=m.aluno_id WHERE '.$where.' ORDER BY CASE WHEN m.status="pendente" THEN m.vencimento ELSE m.data_pagamento END DESC, m.id DESC LIMIT 250',$params);
render_header('Mensalidades','mensalidades');
?>
<div class="card-soft mb-3"><div class="card-body"><form method="get" class="searchbar"><input class="form-control" name="q" value="<?= e($q) ?>" placeholder="Buscar aluno ou descrição"><select class="form-select" name="status"><option value="">Todos</option><?php foreach(['pendente','pago','cancelado'] as $s): ?><option value="<?= $s ?>" <?= selected($status,$s) ?>><?= ucfirst($s) ?></option><?php endforeach; ?></select><button class="btn btn-outline-primary">Buscar</button><a class="btn btn-primary ms-auto" href="mensalidade_form.php"><i class="bi bi-plus-circle"></i> Nova mensalidade</a></form></div></div>
<div class="card-soft"><div class="card-body table-responsive"><table class="table"><thead><tr><th>Aluno</th><th>Descrição</th><th>Vencimento</th><th>Valor</th><th>Status</th><th>Ações</th></tr></thead><tbody>
<?php foreach($rows as $r): $vencida=$r['status']==='pendente' && $r['vencimento']<date('Y-m-d'); ?>
<tr class="<?= $vencida?'table-warning':'' ?>"><td><strong><?= e($r['aluno_nome']) ?></strong></td><td><?= e($r['descricao']) ?><br><small class="text-muted">Competência: <?= e($r['competencia']) ?></small></td><td><?= date_br($r['vencimento']) ?></td><td><?= money(((float)$r['valor']-(float)$r['desconto']+(float)$r['acrescimo'])) ?></td><td><?= $vencida?status_badge('vencido'):status_badge($r['status']) ?></td><td><div class="actions"><a class="btn btn-sm btn-outline-secondary" href="mensalidade_form.php?id=<?= (int)$r['id'] ?>"><i class="bi bi-pencil"></i></a><?php if($r['status']==='pendente'): ?><form method="post" class="d-inline"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><input type="hidden" name="action" value="pagar"><select name="metodo_pagamento" class="form-select form-select-sm d-inline-block" style="width:auto"><option>Pix</option><option>Dinheiro</option><option>Cartão</option><option>Boleto</option></select><button class="btn btn-sm btn-success" data-confirm="Confirmar pagamento de <?= e($r['aluno_nome']) ?>?">Pagar</button></form><?php else: ?><form method="post"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><input type="hidden" name="action" value="estornar"><button class="btn btn-sm btn-outline-warning" data-confirm="Estornar este pagamento?">Estornar</button></form><?php endif; ?></div></td></tr>
<?php endforeach; if(!$rows): ?><tr><td colspan="6" class="text-muted">Nenhuma mensalidade encontrada.</td></tr><?php endif; ?>
</tbody></table></div></div>
<?php render_footer(); ?>
