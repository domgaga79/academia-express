<?php
function start_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
    session_name(SESSION_NAME);
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'domain' => '',
        'secure' => $secure,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

start_session();

function e($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function app_base_path(): string
{
    $configured = trim((string) APP_BASE_PATH);
    return $configured === '' ? '' : '/' . trim($configured, '/');
}

function url(string $path = ''): string
{
    $base = app_base_path();
    $path = ltrim($path, '/');

    if ($path === '') {
        return $base !== '' ? $base . '/' : '/';
    }

    return ($base !== '' ? $base : '') . '/' . $path;
}

function public_url(string $path = ''): string
{
    $base = rtrim((string) APP_PUBLIC_URL, '/');
    if ($base === '') {
        $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
        $base = $scheme . '://' . $host . app_base_path();
    }

    $path = ltrim($path, '/');
    return $path === '' ? $base . '/' : $base . '/' . $path;
}

function icon_head_tags(string $themeColor = '#0d6efd'): string
{
    return '
        <meta name="theme-color" content="' . e($themeColor) . '">' .
        '
        <link rel="manifest" href="' . e(url('manifest.json')) . '?v=' . e(APP_VERSION) . '">' .
        '
        <link rel="icon" href="' . e(url('favicon.ico')) . '?v=' . e(APP_VERSION) . '" sizes="any">' .
        '
        <link rel="icon" type="image/svg+xml" href="' . e(url('favicon.svg')) . '?v=' . e(APP_VERSION) . '">' .
        '
        <link rel="shortcut icon" href="' . e(url('favicon.ico')) . '?v=' . e(APP_VERSION) . '">' .
        '
        <link rel="apple-touch-icon" sizes="180x180" href="' . e(url('apple-touch-icon.png')) . '?v=' . e(APP_VERSION) . '">' .
        '
        <meta name="msapplication-TileImage" content="' . e(url('icon-192.png')) . '?v=' . e(APP_VERSION) . '">' .
        '
        <meta name="msapplication-TileColor" content="' . e($themeColor) . '">';
}

function redirect(string $path): void
{
    header('Location: ' . url($path));
    exit;
}

function is_post(): bool
{
    return strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

function post(string $key, $default = '')
{
    return $_POST[$key] ?? $default;
}

function getv(string $key, $default = '')
{
    return $_GET[$key] ?? $default;
}

function money($value): string
{
    return 'R$ ' . number_format((float)$value, 2, ',', '.');
}

function date_br($value): string
{
    if (!$value) {
        return '-';
    }
    return date('d/m/Y', strtotime((string)$value));
}

function datetime_br($value): string
{
    if (!$value) {
        return '-';
    }
    return date('d/m/Y H:i', strtotime((string)$value));
}

function status_badge(string $status): string
{
    $map = [
        'ativo' => 'success',
        'inativo' => 'secondary',
        'bloqueado' => 'danger',
        'inadimplente' => 'warning',
        'aberto' => 'success',
        'fechado' => 'secondary',
        'pendente' => 'warning',
        'pago' => 'success',
        'cancelado' => 'danger',
        'vencido' => 'danger',
        'concluido' => 'success',
    ];
    $class = $map[$status] ?? 'secondary';
    return '<span class="badge text-bg-' . $class . '">' . e(ucfirst($status)) . '</span>';
}

function flash(string $type, string $message): void
{
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

function flash_out(): string
{
    $items = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);

    $html = '';
    foreach ($items as $item) {
        $type = $item['type'] ?? 'info';
        $message = $item['message'] ?? '';
        $html .= '<div class="alert alert-' . e($type) . ' alert-dismissible fade show" role="alert">' . e($message) . '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button></div>';
    }
    return $html;
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function csrf_validate(): void
{
    $sent = $_POST['csrf_token'] ?? '';
    $valid = !empty($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], (string)$sent);
    if (!$valid) {
        http_response_code(419);
        echo 'Sessão expirada ou formulário inválido.';
        exit;
    }
}

function generate_token(int $length = 32): string
{
    return bin2hex(random_bytes(max(8, (int)($length / 2))));
}

function only_digits(string $value): string
{
    return preg_replace('/\D+/', '', $value) ?: '';
}

function log_action(string $acao, string $tabela = '', $alvo = null): void
{
    if (!function_exists('current_user')) {
        return;
    }
    $user = current_user();
    if (!$user) {
        return;
    }
    try {
        exec_sql('INSERT INTO logs (empresa_id, usuario_id, acao, tabela, alvo_id, ip, criado_em) VALUES (?, ?, ?, ?, ?, ?, NOW())', [
            $user['empresa_id'],
            $user['id'],
            $acao,
            $tabela,
            $alvo,
            $_SERVER['REMOTE_ADDR'] ?? null,
        ]);
    } catch (Throwable $e) {
        error_log('[Academia Express][LOG] ' . $e->getMessage());
    }
}

function input_value($row, string $field, $default = ''): string
{
    return e($row[$field] ?? $default);
}

function selected($a, $b): string
{
    return ((string)$a === (string)$b) ? 'selected' : '';
}

function checked($a, $b = '1'): string
{
    return ((string)$a === (string)$b) ? 'checked' : '';
}
