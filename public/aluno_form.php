<?php
require_once __DIR__ . '/../app/bootstrap.php';
require_once __DIR__ . '/../app/layout.php';
require_auth();
$empresaId = current_empresa_id();
$id = (int)getv('id');
$aluno = $id ? one('SELECT * FROM alunos WHERE id=? AND empresa_id=?', [$id, $empresaId]) : null;
if ($id && !$aluno) { flash('danger','Aluno não encontrado.'); redirect('alunos.php'); }

if (is_post()) {
    csrf_validate();
    $data = [
        trim((string)post('nome')),
        only_digits((string)post('cpf')),
        post('nascimento') ?: null,
        only_digits((string)post('whatsapp')),
        trim((string)post('email')),
        trim((string)post('endereco')),
        trim((string)post('emergencia_nome')),
        only_digits((string)post('emergencia_whatsapp')),
        trim((string)post('observacoes_medicas')),
        (string)post('status','ativo'),
    ];
    if ($data[0] === '') {
        flash('danger','Informe o nome do aluno.');
    } else {
        if ($id) {
            exec_sql('UPDATE alunos SET nome=?, cpf=?, nascimento=?, whatsapp=?, email=?, endereco=?, emergencia_nome=?, emergencia_whatsapp=?, observacoes_medicas=?, status=?, atualizado_em=NOW() WHERE id=? AND empresa_id=?', array_merge($data, [$id, $empresaId]));
            log_action('Aluno atualizado', 'alunos', $id);
            flash('success','Aluno atualizado com sucesso.');
            redirect('aluno_view.php?id=' . $id);
        } else {
            $token = generate_token(40);
            exec_sql('INSERT INTO alunos (empresa_id,nome,cpf,nascimento,whatsapp,email,endereco,emergencia_nome,emergencia_whatsapp,observacoes_medicas,status,token_publico,criado_em,atualizado_em) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,NOW(),NOW())', array_merge([$empresaId], $data, [$token]));
            $newId = (int)last_id();
            log_action('Aluno criado', 'alunos', $newId);
            flash('success','Aluno cadastrado com sucesso.');
            redirect('aluno_view.php?id=' . $newId);
        }
    }
}
render_header($id ? 'Editar aluno' : 'Novo aluno', 'alunos');
?>
<form method="post" class="card-soft">
    <div class="card-body">
        <?= csrf_field() ?>
        <div class="row g-3">
            <div class="col-md-8"><label class="form-label">Nome *</label><input class="form-control" name="nome" required value="<?= input_value($aluno,'nome') ?>"></div>
            <div class="col-md-4"><label class="form-label">CPF</label><input class="form-control" name="cpf" value="<?= input_value($aluno,'cpf') ?>"></div>
            <div class="col-md-4"><label class="form-label">Nascimento</label><input type="date" class="form-control" name="nascimento" value="<?= input_value($aluno,'nascimento') ?>"></div>
            <div class="col-md-4"><label class="form-label">WhatsApp</label><input class="form-control" name="whatsapp" value="<?= input_value($aluno,'whatsapp') ?>"></div>
            <div class="col-md-4"><label class="form-label">E-mail</label><input type="email" class="form-control" name="email" value="<?= input_value($aluno,'email') ?>"></div>
            <div class="col-12"><label class="form-label">Endereço</label><input class="form-control" name="endereco" value="<?= input_value($aluno,'endereco') ?>"></div>
            <div class="col-md-6"><label class="form-label">Contato de emergência</label><input class="form-control" name="emergencia_nome" value="<?= input_value($aluno,'emergencia_nome') ?>"></div>
            <div class="col-md-6"><label class="form-label">WhatsApp emergência</label><input class="form-control" name="emergencia_whatsapp" value="<?= input_value($aluno,'emergencia_whatsapp') ?>"></div>
            <div class="col-md-4"><label class="form-label">Status</label><select class="form-select" name="status"><?php foreach(['ativo','inadimplente','bloqueado','inativo'] as $s): ?><option value="<?= e($s) ?>" <?= selected($aluno['status'] ?? 'ativo',$s) ?>><?= e(ucfirst($s)) ?></option><?php endforeach; ?></select></div>
            <div class="col-12"><label class="form-label">Observações médicas / restrições</label><textarea class="form-control" name="observacoes_medicas" rows="4"><?= input_value($aluno,'observacoes_medicas') ?></textarea></div>
        </div>
        <div class="d-flex gap-2 mt-4">
            <button class="btn btn-primary"><i class="bi bi-check2-circle"></i> Salvar</button>
            <a class="btn btn-outline-secondary" href="alunos.php">Cancelar</a>
        </div>
    </div>
</form>
<?php render_footer(); ?>
