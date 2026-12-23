<?php
declare(strict_types=1);

/**
 * Landing Page - Academia Express
 * Arquivo standalone em PHP + HTML + CSS + JS.
 */

$nomeSistema = 'Academia Express';
$empresa = 'Bacuri Digital';
$telefoneWhatsapp = '5571993143374';

$mensagemWhatsapp = rawurlencode(
    'Olá, Bacuri Digital! Quero conhecer o sistema Academia Express.'
);

$urlWhatsapp = "https://wa.me/{$telefoneWhatsapp}?text={$mensagemWhatsapp}";
$urlLogin = 'login.php';

// Favicon oficial da Academia Express.

$pageTitle = "{$nomeSistema} — Controle completo para academias";
$pageDescription = 'Sistema web para academias com alunos, planos, mensalidades, check-in, treinos, financeiro e painel administrativo.';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($pageTitle) ?></title>

    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="<?= htmlspecialchars($pageDescription) ?>">
    <meta name="theme-color" content="#101827">

    <meta property="og:title" content="<?= htmlspecialchars($pageTitle) ?>">
    <meta property="og:description" content="<?= htmlspecialchars($pageDescription) ?>">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="pt_BR">

    <link rel="icon" type="image/svg+xml" href="favicon.svg?v=emoji2">

    <style>
        :root {
            --bg: #07111f;
            --bg-2: #0f172a;
            --card: rgba(255, 255, 255, .08);
            --card-strong: rgba(255, 255, 255, .12);
            --text: #f8fafc;
            --muted: #cbd5e1;
            --soft: #94a3b8;
            --line: rgba(255, 255, 255, .14);
            --green: #22c55e;
            --green-2: #16a34a;
            --blue: #38bdf8;
            --orange: #f97316;
            --shadow: 0 24px 70px rgba(0, 0, 0, .38);
            --radius: 26px;
            --max: 1180px;
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            min-height: 100vh;
            color: var(--text);
            background:
                radial-gradient(circle at 12% 10%, rgba(34, 197, 94, .20), transparent 32%),
                radial-gradient(circle at 88% 18%, rgba(56, 189, 248, .17), transparent 30%),
                radial-gradient(circle at 50% 92%, rgba(249, 115, 22, .10), transparent 32%),
                linear-gradient(180deg, #07111f 0%, #0f172a 52%, #07111f 100%);
            font-family: Arial, Helvetica, sans-serif;
            overflow-x: hidden;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        img {
            max-width: 100%;
            display: block;
        }

        .page {
            width: min(100% - 32px, var(--max));
            margin: 0 auto;
        }

        .topbar {
            position: sticky;
            top: 0;
            z-index: 20;
            backdrop-filter: blur(18px);
            background: rgba(7, 17, 31, .76);
            border-bottom: 1px solid var(--line);
        }

        .nav {
            height: 76px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
        }

        .brand-icon {
            width: 46px;
            height: 46px;
            border-radius: 16px;
            display: grid;
            place-items: center;
            background:
                linear-gradient(135deg, rgba(34, 197, 94, .95), rgba(56, 189, 248, .72));
            box-shadow: 0 12px 30px rgba(34, 197, 94, .22);
            font-size: 24px;
            flex: 0 0 auto;
        }

        .brand-text {
            display: flex;
            flex-direction: column;
            line-height: 1.06;
        }

        .brand-text strong {
            font-size: 1.08rem;
            letter-spacing: -.02em;
        }

        .brand-text span {
            color: var(--soft);
            font-size: .78rem;
            margin-top: 4px;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .nav-links a {
            color: var(--muted);
            font-size: .92rem;
            padding: 10px 12px;
            border-radius: 999px;
            transition: .2s ease;
        }

        .nav-links a:hover {
            color: #fff;
            background: rgba(255,255,255,.08);
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            border: 0;
            border-radius: 999px;
            padding: 12px 18px;
            font-size: .95rem;
            font-weight: 700;
            cursor: pointer;
            transition: transform .18s ease, box-shadow .18s ease, background .18s ease;
            white-space: nowrap;
        }

        .btn:hover {
            transform: translateY(-1px);
        }

        .btn-primary {
            color: #04111d;
            background: linear-gradient(135deg, #86efac, #22c55e);
            box-shadow: 0 16px 34px rgba(34, 197, 94, .26);
        }

        .btn-primary:hover {
            box-shadow: 0 20px 44px rgba(34, 197, 94, .34);
        }

        .btn-ghost {
            color: #fff;
            background: rgba(255,255,255,.08);
            border: 1px solid var(--line);
        }

        .btn-ghost:hover {
            background: rgba(255,255,255,.13);
        }

        .mobile-menu-btn {
            display: none;
        }

        .hero {
            padding: 76px 0 46px;
            display: grid;
            grid-template-columns: 1.05fr .95fr;
            gap: 42px;
            align-items: center;
        }

        .badge {
            width: fit-content;
            display: inline-flex;
            align-items: center;
            gap: 9px;
            color: #dcfce7;
            background: rgba(34, 197, 94, .12);
            border: 1px solid rgba(34, 197, 94, .22);
            padding: 9px 13px;
            border-radius: 999px;
            font-size: .9rem;
            margin-bottom: 18px;
        }

        .hero h1 {
            font-size: clamp(2.28rem, 5vw, 4.8rem);
            line-height: .96;
            letter-spacing: -.06em;
            margin: 0 0 20px;
        }

        .hero h1 span {
            color: #86efac;
        }

        .hero p {
            color: var(--muted);
            font-size: clamp(1.02rem, 2vw, 1.24rem);
            line-height: 1.68;
            max-width: 650px;
            margin: 0 0 28px;
        }

        .hero-actions {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .trust-row {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 24px;
        }

        .trust-item {
            color: var(--muted);
            border: 1px solid var(--line);
            background: rgba(255, 255, 255, .06);
            border-radius: 999px;
            padding: 9px 12px;
            font-size: .88rem;
        }

        .hero-panel {
            position: relative;
            border: 1px solid var(--line);
            border-radius: 32px;
            background:
                linear-gradient(180deg, rgba(255,255,255,.13), rgba(255,255,255,.06));
            box-shadow: var(--shadow);
            padding: 18px;
            overflow: hidden;
        }

        .hero-panel::before {
            content: "";
            position: absolute;
            inset: -80px -80px auto auto;
            width: 210px;
            height: 210px;
            background: rgba(34, 197, 94, .24);
            filter: blur(30px);
            border-radius: 999px;
        }

        .dashboard-card {
            position: relative;
            z-index: 1;
            border-radius: 26px;
            background: rgba(7, 17, 31, .72);
            border: 1px solid rgba(255,255,255,.12);
            padding: 18px;
        }

        .dash-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 18px;
            gap: 14px;
        }

        .dash-head strong {
            font-size: 1.05rem;
        }

        .status-dot {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            color: #bbf7d0;
            background: rgba(34, 197, 94, .13);
            border: 1px solid rgba(34, 197, 94, .22);
            padding: 8px 10px;
            border-radius: 999px;
            font-size: .78rem;
            white-space: nowrap;
        }

        .status-dot::before {
            content: "";
            width: 8px;
            height: 8px;
            border-radius: 999px;
            background: var(--green);
            box-shadow: 0 0 0 5px rgba(34, 197, 94, .14);
        }

        .metric-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
        }

        .metric {
            border: 1px solid rgba(255,255,255,.10);
            background: rgba(255,255,255,.07);
            border-radius: 20px;
            padding: 16px;
        }

        .metric span {
            color: var(--soft);
            font-size: .82rem;
        }

        .metric strong {
            display: block;
            margin-top: 8px;
            font-size: 1.7rem;
            letter-spacing: -.04em;
        }

        .progress-card {
            margin-top: 12px;
            border: 1px solid rgba(255,255,255,.10);
            background: rgba(255,255,255,.07);
            border-radius: 20px;
            padding: 16px;
        }

        .progress-top {
            display: flex;
            justify-content: space-between;
            color: var(--muted);
            font-size: .9rem;
            margin-bottom: 10px;
        }

        .progress-bar {
            height: 12px;
            border-radius: 999px;
            background: rgba(255,255,255,.10);
            overflow: hidden;
        }

        .progress-bar span {
            display: block;
            width: 74%;
            height: 100%;
            border-radius: inherit;
            background: linear-gradient(90deg, #22c55e, #38bdf8);
        }

        .student-list {
            margin-top: 12px;
            display: grid;
            gap: 10px;
        }

        .student {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            border: 1px solid rgba(255,255,255,.10);
            background: rgba(255,255,255,.055);
            border-radius: 18px;
            padding: 12px;
        }

        .student-info {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 0;
        }

        .avatar {
            width: 38px;
            height: 38px;
            flex: 0 0 auto;
            display: grid;
            place-items: center;
            border-radius: 14px;
            background: rgba(34, 197, 94, .15);
        }

        .student-info div {
            min-width: 0;
        }

        .student-info strong {
            display: block;
            font-size: .92rem;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .student-info small {
            color: var(--soft);
            font-size: .78rem;
        }

        .tag {
            color: #bbf7d0;
            background: rgba(34, 197, 94, .13);
            border: 1px solid rgba(34, 197, 94, .22);
            padding: 7px 9px;
            border-radius: 999px;
            font-size: .76rem;
            white-space: nowrap;
        }

        section {
            scroll-margin-top: 98px;
        }

        .section {
            padding: 58px 0;
        }

        .section-head {
            max-width: 760px;
            margin-bottom: 28px;
        }

        .section-kicker {
            color: #86efac;
            font-weight: 800;
            letter-spacing: .08em;
            text-transform: uppercase;
            font-size: .78rem;
            margin-bottom: 10px;
        }

        .section h2 {
            margin: 0;
            font-size: clamp(1.9rem, 3.3vw, 3.25rem);
            line-height: 1.02;
            letter-spacing: -.05em;
        }

        .section-head p {
            margin: 16px 0 0;
            color: var(--muted);
            line-height: 1.65;
            font-size: 1.05rem;
        }

        .features {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
        }

        .feature-card,
        .module-card,
        .price-card,
        .step-card,
        .faq-card {
            border: 1px solid var(--line);
            background: var(--card);
            border-radius: var(--radius);
            padding: 22px;
            box-shadow: 0 18px 50px rgba(0,0,0,.16);
        }

        .feature-icon {
            width: 48px;
            height: 48px;
            display: grid;
            place-items: center;
            border-radius: 17px;
            background: rgba(34, 197, 94, .14);
            border: 1px solid rgba(34, 197, 94, .24);
            font-size: 24px;
            margin-bottom: 16px;
        }

        .feature-card h3,
        .module-card h3,
        .price-card h3,
        .step-card h3,
        .faq-card h3 {
            margin: 0 0 10px;
            font-size: 1.14rem;
            letter-spacing: -.02em;
        }

        .feature-card p,
        .module-card p,
        .step-card p,
        .faq-card p {
            margin: 0;
            color: var(--muted);
            line-height: 1.58;
            font-size: .95rem;
        }

        .modules {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        .module-card {
            display: flex;
            gap: 16px;
            align-items: flex-start;
        }

        .module-card .feature-icon {
            margin: 0;
            flex: 0 0 auto;
        }

        .steps {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            counter-reset: step;
        }

        .step-card {
            position: relative;
            min-height: 178px;
        }

        .step-card::before {
            counter-increment: step;
            content: "0" counter(step);
            display: inline-flex;
            width: 42px;
            height: 42px;
            align-items: center;
            justify-content: center;
            border-radius: 14px;
            background: rgba(56, 189, 248, .14);
            border: 1px solid rgba(56, 189, 248, .24);
            color: #bae6fd;
            font-weight: 800;
            margin-bottom: 16px;
        }

        .pricing-wrap {
            display: grid;
            grid-template-columns: .9fr 1.1fr;
            gap: 18px;
            align-items: stretch;
        }

        .price-card {
            position: relative;
            overflow: hidden;
        }

        .price-card.featured {
            background:
                radial-gradient(circle at 90% 0%, rgba(34, 197, 94, .20), transparent 38%),
                rgba(255,255,255,.10);
            border-color: rgba(34, 197, 94, .34);
        }

        .price {
            display: flex;
            align-items: flex-end;
            gap: 8px;
            margin: 18px 0;
        }

        .price strong {
            font-size: 2.8rem;
            letter-spacing: -.06em;
        }

        .price span {
            color: var(--soft);
            margin-bottom: 9px;
        }

        .benefits {
            list-style: none;
            padding: 0;
            margin: 18px 0 0;
            display: grid;
            gap: 11px;
        }

        .benefits li {
            display: flex;
            gap: 10px;
            color: var(--muted);
            line-height: 1.35;
        }

        .benefits li::before {
            content: "✓";
            color: #86efac;
            font-weight: 900;
        }

        .cta {
            margin: 54px 0 20px;
            border: 1px solid rgba(34, 197, 94, .25);
            background:
                radial-gradient(circle at 20% 0%, rgba(34,197,94,.23), transparent 35%),
                radial-gradient(circle at 80% 100%, rgba(56,189,248,.16), transparent 35%),
                rgba(255,255,255,.08);
            border-radius: 34px;
            padding: 34px;
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 20px;
            align-items: center;
            box-shadow: var(--shadow);
        }

        .cta h2 {
            margin: 0 0 10px;
            font-size: clamp(1.7rem, 3vw, 2.7rem);
            letter-spacing: -.05em;
        }

        .cta p {
            margin: 0;
            color: var(--muted);
            line-height: 1.6;
            max-width: 720px;
        }

        .faq {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 16px;
        }

        .footer {
            border-top: 1px solid var(--line);
            padding: 30px 0;
            color: var(--soft);
            font-size: .92rem;
        }

        .footer-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            flex-wrap: wrap;
        }

        .footer-links {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .footer-links a {
            color: var(--muted);
        }

        .floating-whatsapp {
            position: fixed;
            right: 18px;
            bottom: 18px;
            z-index: 30;
            width: 58px;
            height: 58px;
            display: grid;
            place-items: center;
            border-radius: 999px;
            background: #22c55e;
            color: #052e16;
            font-size: 28px;
            box-shadow: 0 18px 42px rgba(34, 197, 94, .38);
            border: 1px solid rgba(255,255,255,.28);
        }

        @media (max-width: 980px) {
            .nav-links {
                position: fixed;
                left: 16px;
                right: 16px;
                top: 86px;
                display: none;
                flex-direction: column;
                align-items: stretch;
                padding: 14px;
                border: 1px solid var(--line);
                border-radius: 22px;
                background: rgba(15, 23, 42, .96);
                box-shadow: var(--shadow);
            }

            .nav-links.open {
                display: flex;
            }

            .nav-links a {
                padding: 13px 14px;
            }

            .mobile-menu-btn {
                display: inline-flex;
            }

            .nav-actions .btn-primary {
                display: none;
            }

            .hero {
                grid-template-columns: 1fr;
                padding-top: 48px;
            }

            .features {
                grid-template-columns: repeat(2, 1fr);
            }

            .steps {
                grid-template-columns: repeat(2, 1fr);
            }

            .pricing-wrap,
            .cta {
                grid-template-columns: 1fr;
            }

            .cta .hero-actions {
                justify-content: flex-start;
            }
        }

        @media (max-width: 640px) {
            .page {
                width: min(100% - 22px, var(--max));
            }

            .nav {
                height: 70px;
            }

            .brand-icon {
                width: 42px;
                height: 42px;
                border-radius: 14px;
            }

            .brand-text strong {
                font-size: .98rem;
            }

            .brand-text span {
                display: none;
            }

            .btn {
                width: 100%;
                padding: 13px 16px;
            }

            .nav-actions .btn {
                width: auto;
            }

            .hero {
                padding: 38px 0 34px;
            }

            .hero h1 {
                font-size: 2.45rem;
            }

            .hero p {
                font-size: 1rem;
            }

            .hero-actions {
                width: 100%;
            }

            .hero-actions .btn {
                width: 100%;
            }

            .metric-grid,
            .features,
            .modules,
            .steps,
            .faq {
                grid-template-columns: 1fr;
            }

            .module-card {
                flex-direction: column;
            }

            .section {
                padding: 42px 0;
            }

            .feature-card,
            .module-card,
            .price-card,
            .step-card,
            .faq-card {
                padding: 18px;
                border-radius: 22px;
            }

            .dashboard-card {
                padding: 14px;
            }

            .dash-head {
                align-items: flex-start;
                flex-direction: column;
            }

            .student {
                align-items: flex-start;
                flex-direction: column;
            }

            .tag {
                align-self: flex-start;
            }

            .cta {
                padding: 24px;
                border-radius: 26px;
            }

            .floating-whatsapp {
                width: 54px;
                height: 54px;
                right: 14px;
                bottom: 14px;
            }
        }
    </style>
    <meta property="og:image" content="https://academia.bacuridigital.com/assets/img/og-academia-express.png">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:type" content="image/png">
    <meta property="og:image:alt" content="Academia Express - Gestão inteligente para academias">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:image" content="https://academia.bacuridigital.com/assets/img/og-academia-express.png">
</head>
<body>

<header class="topbar">
    <div class="page nav">
        <a href="#inicio" class="brand" aria-label="<?= htmlspecialchars($nomeSistema) ?>">
            <span class="brand-icon" role="img" aria-label="Musculação">🏋️</span>
            <span class="brand-text">
                <strong><?= htmlspecialchars($nomeSistema) ?></strong>
                <span>Gestão inteligente para academias</span>
            </span>
        </a>

        <nav class="nav-links" id="navLinks" aria-label="Menu principal">
            <a href="#funcionalidades">Funcionalidades</a>
            <a href="#modulos">Módulos</a>
            <a href="#implantacao">Implantação</a>
            <a href="#planos">Planos</a>
            <a href="#duvidas">Dúvidas</a>
        </nav>

        <div class="nav-actions">
            <a class="btn btn-ghost" href="<?= htmlspecialchars($urlLogin) ?>">Entrar</a>
            <a class="btn btn-primary" href="<?= htmlspecialchars($urlWhatsapp) ?>" target="_blank" rel="noopener">
                Fale conosco
            </a>
            <button class="btn btn-ghost mobile-menu-btn" type="button" id="menuBtn" aria-label="Abrir menu">
                ☰
            </button>
        </div>
    </div>
</header>

<main id="inicio">
    <section class="page hero">
        <div>
            <div class="badge">⚡ Sistema web completo para academias</div>

            <h1>
                Controle sua academia com mais <span>organização</span>, velocidade e presença digital.
            </h1>

            <p>
                O <?= htmlspecialchars($nomeSistema) ?> centraliza alunos, planos, mensalidades,
                check-ins, treinos, pagamentos e indicadores em uma plataforma simples, moderna
                e pronta para uso no computador ou celular.
            </p>

            <div class="hero-actions">
                <a class="btn btn-primary" href="<?= htmlspecialchars($urlWhatsapp) ?>" target="_blank" rel="noopener">
                    Quero conhecer o sistema
                </a>
                <a class="btn btn-ghost" href="<?= htmlspecialchars($urlLogin) ?>">
                    Acessar painel
                </a>
            </div>

            <div class="trust-row">
                <span class="trust-item">✅ Mobile-first</span>
                <span class="trust-item">✅ Controle financeiro</span>
                <span class="trust-item">✅ Alunos e planos</span>
                <span class="trust-item">✅ Desenvolvido pela <?= htmlspecialchars($empresa) ?></span>
            </div>
        </div>

        <aside class="hero-panel" aria-label="Prévia do painel">
            <div class="dashboard-card">
                <div class="dash-head">
                    <strong>Painel da Academia</strong>
                    <span class="status-dot">Operação ativa</span>
                </div>

                <div class="metric-grid">
                    <div class="metric">
                        <span>Alunos ativos</span>
                        <strong>248</strong>
                    </div>
                    <div class="metric">
                        <span>Check-ins hoje</span>
                        <strong>73</strong>
                    </div>
                    <div class="metric">
                        <span>Mensalidades</span>
                        <strong>92%</strong>
                    </div>
                    <div class="metric">
                        <span>Receita mensal</span>
                        <strong>R$ 18k</strong>
                    </div>
                </div>

                <div class="progress-card">
                    <div class="progress-top">
                        <span>Meta de renovação</span>
                        <strong>74%</strong>
                    </div>
                    <div class="progress-bar"><span></span></div>
                </div>

                <div class="student-list">
                    <div class="student">
                        <div class="student-info">
                            <span class="avatar">💪</span>
                            <div>
                                <strong>Lucas Almeida</strong>
                                <small>Plano Mensal • Check-in liberado</small>
                            </div>
                        </div>
                        <span class="tag">Ativo</span>
                    </div>

                    <div class="student">
                        <div class="student-info">
                            <span class="avatar">🏃</span>
                            <div>
                                <strong>Mariana Costa</strong>
                                <small>Plano Trimestral • Pagamento ok</small>
                            </div>
                        </div>
                        <span class="tag">Em dia</span>
                    </div>
                </div>
            </div>
        </aside>
    </section>

    <section class="page section" id="funcionalidades">
        <div class="section-head">
            <div class="section-kicker">Funcionalidades</div>
            <h2>Tudo que a academia precisa para operar melhor.</h2>
            <p>
                Gestão prática para reduzir controles manuais, evitar esquecimentos e melhorar
                a experiência dos alunos desde o cadastro até a renovação do plano.
            </p>
        </div>

        <div class="features">
            <article class="feature-card">
                <div class="feature-icon">👥</div>
                <h3>Cadastro de alunos</h3>
                <p>Organize dados pessoais, contato, status, plano atual e histórico de movimentações.</p>
            </article>

            <article class="feature-card">
                <div class="feature-icon">🎫</div>
                <h3>Planos e matrículas</h3>
                <p>Controle planos mensais, trimestrais, semestrais, anuais e vencimentos de cada aluno.</p>
            </article>

            <article class="feature-card">
                <div class="feature-icon">✅</div>
                <h3>Check-in de acesso</h3>
                <p>Verifique rapidamente se o aluno está ativo, em dia ou com mensalidade vencida.</p>
            </article>

            <article class="feature-card">
                <div class="feature-icon">💰</div>
                <h3>Financeiro</h3>
                <p>Acompanhe mensalidades, recebimentos, pendências, caixa e relatórios de receita.</p>
            </article>

            <article class="feature-card">
                <div class="feature-icon">🏋️</div>
                <h3>Treinos e avaliações</h3>
                <p>Registre fichas de treino, observações, evolução e acompanhamento básico dos alunos.</p>
            </article>

            <article class="feature-card">
                <div class="feature-icon">📊</div>
                <h3>Indicadores</h3>
                <p>Veja alunos ativos, inadimplência, renovações, pagamentos e desempenho da academia.</p>
            </article>
        </div>
    </section>

    <section class="page section" id="modulos">
        <div class="section-head">
            <div class="section-kicker">Módulos</div>
            <h2>Um painel simples para cada rotina da operação.</h2>
            <p>
                O sistema foi pensado para uso diário, com telas diretas, botões claros
                e funcionamento responsivo para celular, tablet e computador.
            </p>
        </div>

        <div class="modules">
            <article class="module-card">
                <div class="feature-icon">📌</div>
                <div>
                    <h3>Dashboard administrativo</h3>
                    <p>Visão geral da academia, alunos ativos, pagamentos, vencimentos e atalhos principais.</p>
                </div>
            </article>

            <article class="module-card">
                <div class="feature-icon">🧾</div>
                <div>
                    <h3>Mensalidades</h3>
                    <p>Controle de valores, datas de vencimento, status de pagamento e histórico financeiro.</p>
                </div>
            </article>

            <article class="module-card">
                <div class="feature-icon">🔎</div>
                <div>
                    <h3>Busca rápida</h3>
                    <p>Localize alunos por nome, telefone, status, plano ou vencimento em poucos segundos.</p>
                </div>
            </article>

            <article class="module-card">
                <div class="feature-icon">📱</div>
                <div>
                    <h3>Uso no celular</h3>
                    <p>Interface adaptada para telas pequenas, ideal para recepção, instrutores e gestores.</p>
                </div>
            </article>
        </div>
    </section>

    <section class="page section" id="implantacao">
        <div class="section-head">
            <div class="section-kicker">Implantação</div>
            <h2>Comece de forma organizada e sem complicação.</h2>
            <p>
                A implantação pode ser feita em etapas para a academia começar usando
                os módulos principais rapidamente.
            </p>
        </div>

        <div class="steps">
            <article class="step-card">
                <h3>Configuração</h3>
                <p>Preparamos o ambiente, dados da academia, identidade visual e acesso inicial.</p>
            </article>

            <article class="step-card">
                <h3>Cadastros</h3>
                <p>Incluímos planos, usuários e estrutura básica para operação do sistema.</p>
            </article>

            <article class="step-card">
                <h3>Operação</h3>
                <p>A equipe passa a controlar alunos, mensalidades, check-ins e vencimentos.</p>
            </article>

            <article class="step-card">
                <h3>Evolução</h3>
                <p>Novos módulos e melhorias podem ser adicionados conforme a necessidade da academia.</p>
            </article>
        </div>
    </section>

    <section class="page section" id="planos">
        <div class="section-head">
            <div class="section-kicker">Planos</div>
            <h2>Escolha o melhor formato para sua academia.</h2>
            <p>
                O sistema pode ser implantado como solução personalizada ou operação mensal
                com manutenção e evolução contínua.
            </p>
        </div>

        <div class="pricing-wrap">
            <article class="price-card">
                <h3>Implantação inicial</h3>
                <p style="color: var(--muted); line-height: 1.6; margin: 0;">
                    Ideal para academias que desejam organizar a operação com uma base profissional.
                </p>

                <div class="price">
                    <strong>sob consulta</strong>
                </div>

                <a class="btn btn-ghost" href="<?= htmlspecialchars($urlWhatsapp) ?>" target="_blank" rel="noopener">
                    Solicitar proposta
                </a>

                <ul class="benefits">
                    <li>Instalação e configuração inicial</li>
                    <li>Personalização com nome da academia</li>
                    <li>Painel de alunos, planos e mensalidades</li>
                    <li>Layout responsivo para celular</li>
                </ul>
            </article>

            <article class="price-card featured">
                <h3>Manutenção e evolução</h3>
                <p style="color: var(--muted); line-height: 1.6; margin: 0;">
                    Para manter o sistema online, atualizado e com melhorias contínuas.
                </p>

                <div class="price">
                    <strong>mensal</strong>
                    <span>com suporte</span>
                </div>

                <a class="btn btn-primary" href="<?= htmlspecialchars($urlWhatsapp) ?>" target="_blank" rel="noopener">
                    Falar com a Bacuri Digital
                </a>

                <ul class="benefits">
                    <li>Suporte técnico</li>
                    <li>Correções e ajustes evolutivos</li>
                    <li>Melhorias de layout e usabilidade</li>
                    <li>Acompanhamento para novas funcionalidades</li>
                    <li>Possibilidade de domínio personalizado</li>
                </ul>
            </article>
        </div>
    </section>

    <section class="page section" id="duvidas">
        <div class="section-head">
            <div class="section-kicker">Dúvidas frequentes</div>
            <h2>Perguntas comuns sobre o Academia Express.</h2>
        </div>

        <div class="faq">
            <article class="faq-card">
                <h3>Funciona no celular?</h3>
                <p>Sim. A interface foi criada com foco em uso mobile, mantendo boa experiência também no computador.</p>
            </article>

            <article class="faq-card">
                <h3>Precisa instalar aplicativo?</h3>
                <p>Não. O sistema funciona pelo navegador, com acesso por link, login e senha.</p>
            </article>

            <article class="faq-card">
                <h3>Posso controlar mensalidades?</h3>
                <p>Sim. O painel permite acompanhar pagamentos, vencimentos e situação financeira dos alunos.</p>
            </article>

            <article class="faq-card">
                <h3>É possível personalizar?</h3>
                <p>Sim. Cores, nome da academia, módulos e relatórios podem ser ajustados conforme a necessidade.</p>
            </article>
        </div>
    </section>

    <section class="page cta">
        <div>
            <h2>Quer organizar sua academia com um sistema próprio?</h2>
            <p>
                Fale com a <?= htmlspecialchars($empresa) ?> e veja como o
                <?= htmlspecialchars($nomeSistema) ?> pode ser adaptado para sua operação.
            </p>
        </div>

        <div class="hero-actions">
            <a class="btn btn-primary" href="<?= htmlspecialchars($urlWhatsapp) ?>" target="_blank" rel="noopener">
                Chamar no WhatsApp
            </a>
            <a class="btn btn-ghost" href="<?= htmlspecialchars($urlLogin) ?>">
                Entrar no sistema
            </a>
        </div>
    </section>
</main>

<footer class="footer">
    <div class="page footer-row">
        <div>
            © <?= date('Y') ?> <?= htmlspecialchars($nomeSistema) ?> · Desenvolvido por <?= htmlspecialchars($empresa) ?>
        </div>

        <div class="footer-links">
            <a href="#inicio">Início</a>
            <a href="#funcionalidades">Funcionalidades</a>
            <a href="<?= htmlspecialchars($urlWhatsapp) ?>" target="_blank" rel="noopener">Contato</a>
        </div>
    </div>
</footer>

<a class="floating-whatsapp" href="<?= htmlspecialchars($urlWhatsapp) ?>" target="_blank" rel="noopener" aria-label="Falar no WhatsApp">
    💬
</a>

<script>
    const menuBtn = document.getElementById('menuBtn');
    const navLinks = document.getElementById('navLinks');

    if (menuBtn && navLinks) {
        menuBtn.addEventListener('click', () => {
            navLinks.classList.toggle('open');
        });

        navLinks.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => {
                navLinks.classList.remove('open');
            });
        });
    }
</script>

</body>
</html>