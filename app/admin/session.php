<?php
// Sessie en CSRF-token van het beheer. Alleen paden onder /admin krijgen een cookie.
declare(strict_types=1);

const SESSION_IDLE = 2 * 3600;
const SESSION_MAX = 12 * 3600;

function start_admin_session(): void
{
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    ini_set('session.gc_maxlifetime', (string) SESSION_MAX);
    session_name('knas_admin');
    session_set_cookie_params([
        'path' => base_path() . '/admin',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();

    $now = time();
    if (isset($_SESSION['user_id'])
        && ($now - $_SESSION['seen_at'] > SESSION_IDLE || $now - $_SESSION['login_at'] > SESSION_MAX)) {
        reset_session();
    }
    $_SESSION['seen_at'] = $now;
}

/** Leegt de sessie en geeft haar een nieuw id. */
function reset_session(): void
{
    $_SESSION = ['seen_at' => time()];
    session_regenerate_id(true);
}

function csrf_token(): string
{
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

function csrf_valid(): bool
{
    return isset($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], post_param('csrf'));
}

/** Formulierveld als tekst; arrays en dergelijke worden genegeerd. */
function post_param(string $key): string
{
    $value = $_POST[$key] ?? '';
    return is_string($value) ? $value : '';
}
