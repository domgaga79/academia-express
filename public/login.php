<?php
require_once __DIR__ . '/../app/bootstrap.php';
if (current_user()) {
    redirect('dashboard.php');
}
$erro = '';
$email = '';
if (is_post()) {
    csrf_validate();

    if (isset($_POST['demo'])) {
        if (academia_demo_login()) {
            redirect('dashboard.php');
        }
        http_response_code(503);
        exit('Demonstracao temporariamente indisponivel.');
    }
    $email = trim((string)post('email'));
    $senha = (string)post('senha');
    if (login_user($email, $senha)) {
        redirect('dashboard.php');
    }
    $erro = 'Não foi possível entrar. Confira o e-mail e a senha e tente novamente.';
}
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Entrar · Academia Express</title>
    <?= icon_head_tags('#16a34a') ?>
    <meta name="description" content="Sistema de controle de academia, alunos, mensalidades, treinos, avaliações e check-in.">
    <meta property="og:title" content="Academia Express">
    <meta property="og:description" content="Gestão inteligente para academias, estúdios e personal trainers.">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?= e(public_url('login.php')) ?>">
    <meta property="og:image" content="<?= e(public_url('assets/img/og-academia-express.png')) ?>">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta name="twitter:card" content="summary_large_image">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= e(url('assets/css/app.css')) ?>?v=<?= e(APP_VERSION) ?>-visual3">
    <style>.login-wrap{min-height:100vh;min-height:100dvh;display:grid;place-items:center;padding:16px 0;background:radial-gradient(circle at 12% 10%,#22c55e33,transparent 32%),radial-gradient(circle at 88% 18%,#38bdf82b,transparent 30%),linear-gradient(180deg,#07111f,#0f172a)}.login-card{width:min(440px,calc(100% - 24px));background:#fff;border-radius:28px;padding:28px;box-shadow:0 24px 80px rgba(0,0,0,.30)}@media(max-width:480px){.login-card{padding:22px 18px;border-radius:20px}}.login-logo{width:76px;height:76px;border-radius:24px;display:block;margin-bottom:14px;box-shadow:0 14px 35px rgba(13,110,253,.28)}.login-card h1{font-weight:800;font-size:26px;margin:0}.login-card p{color:#607086}</style>
</head>
<body>
<div class="login-wrap">
    <form class="login-card" method="post" autocomplete="on">
        <?= csrf_field() ?>
        <img class="brand-symbol login-brand" src="<?= e(url('assets/img/logo-academia-express.svg')) ?>?v=marca1" alt="Academia Express" style="object-fit:contain;background:none">
        <h1>Academia Express</h1>
        <p>Controle alunos, mensalidades, treinos, avaliações e check-in.</p>
        <?php if ($erro): ?><div class="alert alert-danger" role="alert" id="login-error"><?= e($erro) ?></div><?php endif; ?>
        <div class="mb-3">
            <label class="form-label" for="login-email">E-mail</label>
            <input id="login-email" type="email" name="email" class="form-control<?= $erro ? ' is-invalid' : '' ?>" required autofocus autocomplete="username" value="<?= e($email) ?>" aria-describedby="<?= $erro ? 'login-error' : '' ?>">
        </div>
        <div class="mb-3">
            <label class="form-label" for="login-senha">Senha</label>
            <input id="login-senha" type="password" name="senha" class="form-control<?= $erro ? ' is-invalid' : '' ?>" required autocomplete="current-password" placeholder="Sua senha" aria-describedby="<?= $erro ? 'login-error' : '' ?>">
        </div>
        <button class="btn btn-primary w-100 py-2" type="submit"><i class="bi bi-box-arrow-in-right"></i> Entrar</button>
        
    <div class="border-top mt-3 pt-3">
    <button type="submit" name="demo" value="1" formnovalidate id="btn-demo"
        class="btn btn-outline-primary w-100 py-2">
        <i class="bi bi-play-circle"></i>
        Experimentar demonstração
    </button>
    <div class="small text-muted text-center mt-2">
        Explore o sistema com dados fictícios.
    </div>
</div>
</form>
</div>

<?php if (($_GET['demo'] ?? '') === '1' &&
    in_array($_SERVER['HTTP_SEC_FETCH_SITE'] ?? '', ['same-origin','same-site','none'], true)): ?>
<script>
const demoButton = document.getElementById('btn-demo');
if (demoButton) demoButton.click();
</script>
<?php endif; ?>
</body>
</html>
