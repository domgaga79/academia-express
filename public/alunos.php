<?php
require_once __DIR__ . '/../app/bootstrap.php';
require_once __DIR__ . '/../app/layout.php';
require_auth();
$empresaId = current_empresa_id();

if (is_post() && post('action') === 'status') {
    csrf_validate();
    $id = (int)post('id');
    $status = (string)post('status');
    if (in_array($status, ['ativo','inativo','bloqueado','inadimplente'], true)) {
        exec_sql('UPDATE alunos SET status=?, atualizado_em=NOW() WHERE id=? AND empresa_id=?', [$status, $id, $empresaId]);
        log_action('Status do aluno alterado para ' . $status, 'alunos', $id);
        flash('success', 'Status do aluno atualizado.');
    }
    redirect('alunos.php');
}

$q = trim((string)getv('q'));
$status = (string)getv('status');
$params = [$empresaId];
$where = 'a.empresa_id=?';
if ($q !== '') {
    $where .= ' AND (a.nome LIKE ? OR a.cpf LIKE ? OR a.whatsapp LIKE ? OR a.email LIKE ?)';
    $like = '%' . $q . '%';
    array_push($params, $like, $like, $like, $like);
}
if ($status !== '') {
    $where .= ' AND a.status=?';
    $params[] = $status;
}
$alunos = all_rows('SELECT a.*, p.nome AS plano_nome, m.data_fim FROM alunos a LEFT JOIN matriculas m ON m.id=(SELECT mm.id FROM matriculas mm WHERE mm.aluno_id=a.id AND mm.empresa_id=a.empresa_id AND mm.status="ativa" ORDER BY mm.data_fim DESC LIMIT 1) LEFT JOIN planos_academia p ON p.id=m.plano_id WHERE ' . $where . ' ORDER BY a.nome ASC LIMIT 200', $params);
render_header('Alunos', 'alunos');
?>
<div class="card-soft mb-3">
    <div class="card-body">
        <form class="searchbar" method="get">
            <input class="form-control" name="q" value="<?= e($q) ?>" placeholder="Buscar por nome, CPF, WhatsApp ou e-mail">
            <select name="status" class="form-select">
                <option value="">Todos os status</option>
                <?php foreach (['ativo','inadimplente','bloqueado','inativo'] as $s): ?><option value="<?= e($s) ?>" <?= selected($status,$s) ?>><?= e(ucfirst($s)) ?></option><?php endforeach; ?>
            </select>
            <button class="btn btn-outline-primary"><i class="bi bi-search"></i> Buscar</button>
            <a class="btn btn-primary ms-auto" href="aluno_form.php"><i class="bi bi-person-plus"></i> Novo aluno</a>
        </form>
    </div>
</div>
<div class="card-soft">
    <div class="card-body table-responsive">
        <table class="table align-middle">
            <thead><tr><th>Aluno</th><th>Contato</th><th>Plano</th><th>Vencimento</th><th>Status</th><th>Ações</th></tr></thead>
            <tbody>
            <?php foreach ($alunos as $a): ?>
                <tr>
                    <td><strong><?= e($a['nome']) ?></strong><br><small class="text-muted">CPF: <?= e($a['cpf'] ?: '-') ?></small></td>
                    <td><?= e($a['whatsapp'] ?: '-') ?><br><small class="text-muted"><?= e($a['email'] ?: '') ?></small></td>
                    <td><?= e($a['plano_nome'] ?: '-') ?></td>
                    <td><?= date_br($a['data_fim'] ?? null) ?></td>
                    <td><?= status_badge($a['status']) ?></td>
                    <td>
                        <div class="actions">
                            <a class="btn btn-sm btn-outline-primary" href="aluno_view.php?id=<?= (int)$a['id'] ?>"><i class="bi bi-eye"></i></a>
                            <a class="btn btn-sm btn-outline-secondary" href="aluno_form.php?id=<?= (int)$a['id'] ?>"><i class="bi bi-pencil"></i></a>
                            <form method="post" class="d-inline">
                                <?= csrf_field() ?><input type="hidden" name="action" value="status"><input type="hidden" name="id" value="<?= (int)$a['id'] ?>"><input type="hidden" name="status" value="<?= $a['status']==='ativo'?'inativo':'ativo' ?>">
                                <button class="btn btn-sm btn-outline-warning" data-confirm="Alterar status deste aluno?" type="submit"><i class="bi bi-power"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; if (!$alunos): ?>
                <tr><td colspan="6" class="text-muted">Nenhum aluno encontrado.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php render_footer(); ?>
