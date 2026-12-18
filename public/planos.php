<?php
require_once __DIR__ . '/../app/bootstrap.php';
require_once __DIR__ . '/../app/layout.php';
require_auth();
$empresaId = current_empresa_id();
if (is_post() && post('action') === 'toggle') {
    csrf_validate();
    $id=(int)post('id');
    $ativo=(int)post('ativo');
    exec_sql('UPDATE planos_academia SET ativo=? WHERE id=? AND empresa_id=?', [$ativo, $id, $empresaId]);
    flash('success','Plano atualizado.');
    redirect('planos.php');
}
$planos = all_rows('SELECT * FROM planos_academia WHERE empresa_id=? ORDER BY ativo DESC, nome ASC', [$empresaId]);
render_header('Planos', 'planos');
?>
<div class="d-flex justify-content-end mb-3"><a class="btn btn-primary" href="plano_form.php"><i class="bi bi-plus-circle"></i> Novo plano</a></div>
<div class="card-soft"><div class="card-body table-responsive"><table class="table"><thead><tr><th>Plano</th><th>Valor</th><th>Duração</th><th>Limite de acessos</th><th>Status</th><th>Ações</th></tr></thead><tbody>
<?php foreach($planos as $p): ?><tr><td><strong><?= e($p['nome']) ?></strong><br><small class="text-muted"><?= e($p['descricao']) ?></small></td><td><?= money($p['valor']) ?></td><td><?= (int)$p['duracao_dias'] ?> dias</td><td><?= $p['limite_acessos'] ? (int)$p['limite_acessos'] : 'Ilimitado' ?></td><td><?= $p['ativo'] ? status_badge('ativo') : status_badge('inativo') ?></td><td><div class="actions"><a class="btn btn-sm btn-outline-secondary" href="plano_form.php?id=<?= (int)$p['id'] ?>"><i class="bi bi-pencil"></i></a><form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="toggle"><input type="hidden" name="id" value="<?= (int)$p['id'] ?>"><input type="hidden" name="ativo" value="<?= $p['ativo']?'0':'1' ?>"><button class="btn btn-sm btn-outline-warning" type="submit"><i class="bi bi-power"></i></button></form></div></td></tr><?php endforeach; if(!$planos): ?><tr><td colspan="6" class="text-muted">Nenhum plano cadastrado.</td></tr><?php endif; ?>
</tbody></table></div></div>
<?php render_footer(); ?>
