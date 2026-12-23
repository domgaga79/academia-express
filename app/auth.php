<?php
function current_user(): ?array
{
    if (empty($_SESSION['user_id'])) {
        return null;
    }

    static $user = null;
    if ($user !== null) {
        return $user;
    }

    $user = one('SELECT u.*, e.nome AS empresa_nome, e.logo_url, e.cor_primaria FROM usuarios u INNER JOIN empresas e ON e.id = u.empresa_id WHERE u.id = ? AND u.status = "ativo" LIMIT 1', [$_SESSION['user_id']]);
    if (!$user) {
        logout_user();
        return null;
    }
    return $user;
}

function current_empresa_id(): int
{
    $user = current_user();
    return (int)($user['empresa_id'] ?? 0);
}

function login_user(string $email, string $senha): bool
{
    $user = one('SELECT * FROM usuarios WHERE email = ? AND status = "ativo" LIMIT 1', [trim($email)]);
    if (!$user || !password_verify($senha, $user['senha_hash'])) {
        return false;
    }

    session_regenerate_id(true);
    $_SESSION['user_id'] = (int)$user['id'];
    $_SESSION['empresa_id'] = (int)$user['empresa_id'];
    log_action('Login realizado', 'usuarios', $user['id']);
    return true;
}

function logout_user(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }
    session_destroy();
}

function require_auth(): void
{
    academia_demo_guard();
    if (!current_user()) {
        redirect('login.php');
    }
}

function require_role(array $roles): void
{
    require_auth();
    $user = current_user();
    if (!$user || !in_array($user['role'], $roles, true)) {
        http_response_code(403);
        echo '<h1>Acesso negado</h1><p>Seu usuário não tem permissão para acessar esta página.</p><p><a href="' . e(url('dashboard.php')) . '">Voltar ao painel</a></p>';
        exit;
    }
}

function can_manage(): bool
{
    $user = current_user();
    return $user && in_array($user['role'], ['admin', 'gerente'], true);
}


// DEMO_READONLY_V1
function academia_is_demo(): bool
{
    $u = current_user();
    return $u &&
        (
            (int)$u['id'] === 2 ||
            strtolower((string)$u['email']) === 'demo@academiaexpress.com'
        );
}

function academia_demo_guard(): void
{
    if (!academia_is_demo()) return;

    $u = current_user();

    $allowed = [
        'dashboard.php','alunos.php','aluno_view.php',
        'aulas.php','avaliacoes.php','exercicios.php',
        'mensalidades.php','planos.php','produtos.php',
        'professores.php','treinos.php','treino_view.php',
        'vendas.php','relatorios.php','caixa.php',
        'imprimir_caixa.php','venda_recibo.php'
    ];

    if ((int)$u['id'] !== 2 ||
        (int)$u['empresa_id'] !== 1 ||
        strtolower((string)$u['email']) !== 'demo@academiaexpress.com' ||
        !in_array($_SERVER['REQUEST_METHOD'] ?? '', ['GET','HEAD'], true) ||
        !in_array(basename($_SERVER['SCRIPT_FILENAME'] ?? ''), $allowed, true)) {
        http_response_code(403);
        // ACADEMIA_DEMO_POPUP_V3
        header('Content-Type: text/html; charset=UTF-8');
        header('Cache-Control: no-store');
        $back = htmlspecialchars(
            url('dashboard.php'),
            ENT_QUOTES,
            'UTF-8'
        );
        echo <<<HTML
<!doctype html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Academia Express</title>
<style>
*{box-sizing:border-box}
body{
    margin:0;
    min-height:100vh;
    display:grid;
    place-items:center;
    padding:20px;
    background:#17251f;
    font-family:system-ui,sans-serif;
}
.demo-box{
    width:min(100%,400px);
    background:#fff;
    border-radius:20px;
    padding:32px 24px;
    text-align:center;
    box-shadow:0 20px 60px #0004;
}
.demo-icon{
    display:grid;
    place-items:center;
    margin:0 auto 20px;
    width:64px;
    height:64px;
    border-radius:50%;
    background:#dcfce7;
    color:#16a34a;
    font-size:32px;
}
h2{
    font-size:19px;
    color:#17251f;
    margin:0 0 24px;
    font-weight:600;
}
.demo-button{
    display:block;
    background:#16a34a;
    color:#fff;
    text-decoration:none;
    padding:12px;
    border-radius:10px;
    font-weight:600;
}
</style>
</head>
<body>
<section class="demo-box" role="alertdialog"
aria-modal="true" aria-labelledby="demo-title">
<div class="demo-icon" aria-hidden="true">ⓘ</div>
<h2 id="demo-title">Demonstração: somente consulta.</h2>
<a class="demo-button" href="$back">Entendi</a>
</section>
</body>
</html>
HTML;
        exit;
    }

    try {
        if (db()->exec('SET SESSION TRANSACTION READ ONLY') === false) {
            throw new RuntimeException('Readonly indisponivel');
        }
    } catch (Throwable $e) {
        http_response_code(503);
        exit('Demonstracao temporariamente indisponivel.');
    }
}


// ACADEMIA_DEMO_LOGIN_V2
function academia_demo_login(): bool
{
    $u = one(
        "SELECT id,empresa_id FROM usuarios
         WHERE id=2 AND empresa_id=1
         AND email=? AND status='ativo' LIMIT 1",
        ['demo@academiaexpress.com']
    );

    if (!$u || !empty($_SESSION['user_id'])) return false;

    session_regenerate_id(true);

    $_SESSION = [
        'user_id'=>(int)$u['id'],
        'empresa_id'=>(int)$u['empresa_id']
    ];

    return true;
}
