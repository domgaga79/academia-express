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
        exit('Demonstracao: somente consulta.');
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
