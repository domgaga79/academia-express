<?php
function render_header(string $title = APP_NAME, string $active = ''): void
{
    $user = current_user();
    $empresaNome = $user['empresa_nome'] ?? APP_NAME;
    $logo = $user['logo_url'] ?? '';
    $cor = '#16a34a';
    ?>
    <!doctype html>
    <html lang="pt-BR">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title><?= e($title) ?> · <?= e(APP_NAME) ?></title>
        <meta name="description" content="Sistema de controle de academia, alunos, mensalidades, treinos, avaliações e check-in.">
        <meta property="og:title" content="<?= e(APP_NAME) ?>">
        <meta property="og:description" content="Gestão inteligente para academias e centros de treinamento.">
        <meta property="og:type" content="website">
        <meta property="og:url" content="<?= e(public_url('dashboard.php')) ?>">
        <meta property="og:image" content="<?= e(public_url('assets/img/og-academia-express.png')) ?>">
        <meta property="og:image:width" content="1200">
        <meta property="og:image:height" content="630">
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" content="<?= e(APP_NAME) ?>">
        <meta name="twitter:description" content="Gestão inteligente para academias e centros de treinamento.">
        <meta name="twitter:image" content="<?= e(public_url('assets/img/og-academia-express.png')) ?>">
        <?= icon_head_tags($cor) ?>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
        <link rel="stylesheet" href="<?= e(url('assets/css/app.css')) ?>?v=<?= e(APP_VERSION) ?>-visual3">
        <style>:root{--brand:<?= e($cor) ?>;}</style>
    <link rel="stylesheet" href="<?= e(url('assets/css/theme-v3.css')) ?>?v=3">
<script src="<?= e(url('assets/js/theme-v3.js')) ?>?v=3"></script>
</head>
    <body>
    <div class="app-shell">
        <aside class="sidebar" id="sidebar">
            <div class="brand-box">
                <?php if ($logo): ?>
                    <img src="<?= e($logo) ?>" class="brand-logo" alt="Logo">
                <?php else: ?>
                    <img class="brand-symbol" src="<?= e(url('assets/img/logo-academia-express.svg')) ?>?v=marca1" alt="Academia Express" style="object-fit:contain;background:none">
                <?php endif; ?>
                <div>
                    <div class="brand-title"><?= e($empresaNome) ?></div>
                    <div class="brand-subtitle">Academia Express</div>
                </div>
            </div>
            <nav class="nav-menu">
                <?= nav_item('dashboard.php', 'bi-speedometer2', 'Dashboard', $active, 'dashboard') ?>
                <?= nav_item('alunos.php', 'bi-people', 'Alunos', $active, 'alunos') ?>
                <?= nav_item('planos.php', 'bi-tags', 'Planos', $active, 'planos') ?>
                <?= nav_item('mensalidades.php', 'bi-cash-coin', 'Mensalidades', $active, 'mensalidades') ?>
                <?= nav_item('checkin.php', 'bi-qr-code-scan', 'Check-in', $active, 'checkin') ?>
                <?= nav_item('treinos.php', 'bi-clipboard2-pulse', 'Treinos', $active, 'treinos') ?>
                <?= nav_item('avaliacoes.php', 'bi-graph-up-arrow', 'Avaliações', $active, 'avaliacoes') ?>
                <?= nav_item('aulas.php', 'bi-calendar2-week', 'Aulas', $active, 'aulas') ?>
                <?= nav_item('professores.php', 'bi-person-workspace', 'Equipe', $active, 'professores') ?>
                <?= nav_item('produtos.php', 'bi-box-seam', 'Produtos', $active, 'produtos') ?>
                <?= nav_item('vendas.php', 'bi-cart-check', 'Vendas', $active, 'vendas') ?>
                <?= nav_item('caixa.php', 'bi-wallet2', 'Caixa', $active, 'caixa') ?>
                <?= nav_item('relatorios.php', 'bi-bar-chart-line', 'Relatórios', $active, 'relatorios') ?>
                <?php if (can_manage()): ?>
                    <?= nav_item('usuarios.php', 'bi-shield-lock', 'Usuários', $active, 'usuarios') ?>
                    <?= nav_item('configuracoes.php', 'bi-gear', 'Configurações', $active, 'configuracoes') ?>
                <?php endif; ?>
            </nav>
        </aside>
        <script>
        // Restore the sidebar scroll before the page content renders.
        try {
            const savedSidebarPosition = sessionStorage.getItem('academia-sidebar-scroll');
            if (savedSidebarPosition !== null) {
                document.getElementById('sidebar').scrollTop = Number(savedSidebarPosition) || 0;
            }
        } catch (e) { /* Storage may be disabled by the browser. */ }
        </script>
        <main class="content">
            <header class="topbar">
                <button class="btn btn-light d-lg-none" id="sidebarToggle" type="button"><i class="bi bi-list"></i></button>
                <div>
                    <h1><?= e($title) ?></h1>
                    <small><?= e(date('d/m/Y H:i')) ?></small>
                </div>
                <div class="topbar-actions"><button type="button" class="bacuri-theme-toggle"
id="bacuri-theme-toggle" aria-pressed="false"
aria-label="Alternar tema claro e escuro">☾ Escuro</button>
                    <span class="user-chip"><i class="bi bi-person-circle"></i> <?= e($user['nome'] ?? '') ?></span>
                    <a class="btn btn-outline-danger btn-sm" href="<?= e(url('logout.php')) ?>"><i class="bi bi-box-arrow-right"></i> Sair</a>
                </div>
            </header><?php if (academia_is_demo()): ?>
<div class="bacuri-demo-notice" role="status">Ambiente demonstrativo · Dados fictícios · Somente consulta</div>
<?php endif; ?>
            <div class="page-body">
                <?= flash_out() ?>
    <?php
}

function render_footer(): void
{
    ?>
            </div>
        </main>
    </div>
    <nav class="bottom-nav d-lg-none">
        <a href="<?= e(url('dashboard.php')) ?>"><i class="bi bi-speedometer2"></i><span>Início</span></a>
        <a href="<?= e(url('alunos.php')) ?>"><i class="bi bi-people"></i><span>Alunos</span></a>
        <a href="<?= e(url('checkin.php')) ?>"><i class="bi bi-qr-code-scan"></i><span>Check-in</span></a>
        <a href="<?= e(url('mensalidades.php')) ?>"><i class="bi bi-cash-coin"></i><span>Finanças</span></a>
    </nav>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= e(url('assets/js/app.js')) ?>?v=<?= e(APP_VERSION) ?>-visual3"></script>
    </body>
    </html>
    <?php
}

function nav_item(string $href, string $icon, string $label, string $active, string $key): string
{
    $class = $active === $key ? 'active' : '';
    return '<a class="nav-link ' . $class . '" href="' . e(url($href)) . '"><i class="bi ' . e($icon) . '"></i><span>' . e($label) . '</span></a>';
}

function card_metric(string $title, string $value, string $icon, string $class = ''): string
{
    return '<div class="metric-card ' . e($class) . '"><div><span>' . e($title) . '</span><strong>' . e($value) . '</strong></div><i class="bi ' . e($icon) . '"></i></div>';
}
