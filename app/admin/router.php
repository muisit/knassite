<?php
// Alles onder /admin. Elke pagina behalve inloggen en wachtwoordherstel vraagt een ingelogde gebruiker.
declare(strict_types=1);

require_once APP_DIR . '/admin/session.php';
require_once APP_DIR . '/admin/auth.php';
require_once APP_DIR . '/admin/password.php';
require_once APP_DIR . '/admin/manage.php';
require_once APP_DIR . '/admin/pages.php';
require_once APP_DIR . '/admin/editor.php';
require_once APP_DIR . '/admin/media.php';
require_once APP_DIR . '/admin/lists.php';
require_once APP_DIR . '/admin/news_photos.php';

function admin_dispatch(string $path): void
{
    header('Cache-Control: no-store');
    header('X-Robots-Tag: noindex, nofollow');
    header('Referrer-Policy: no-referrer');
    header("Content-Security-Policy: default-src 'self'; form-action 'self'; base-uri 'none'; frame-ancestors 'none'");

    try {
        start_admin_session();
        admin_route($path);
    } catch (Throwable $error) {
        error_log('Beheer: ' . $error);
        http_response_code(503);
        admin_render('message', ['title' => 'Niet beschikbaar', 'message' => 'Het beheer is tijdelijk niet beschikbaar.']);
    }
}

function admin_route(string $path): void
{
    $post = ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
    // Is het verzoek groter dan post_max_size, dan gooit PHP alles weg, ook het CSRF-token.
    if ($post && !$_POST && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > ini_parse_quantity((string) ini_get('post_max_size'))) {
        http_response_code(413);
        admin_render('message', ['title' => 'Te groot', 'message' => 'Het bestand is te groot om te uploaden.']);
        return;
    }
    if ($post && !csrf_valid()) {
        http_response_code(400);
        admin_render('message', ['title' => 'Formulier verlopen', 'message' => 'Ga terug, ververs de pagina en probeer het opnieuw.']);
        return;
    }
    $user = current_user();

    if ($path === '/admin/forgot-password') {
        forgot_password_page($post);
        return;
    }
    if ($path === '/admin/reset-password') {
        reset_password_page($post);
        return;
    }

    if ($path === '/admin/login') {
        if ($user) {
            admin_redirect('/admin');
            return;
        }
        $login = post_param('login');
        $error = null;
        if ($post) {
            $target = $_SESSION['target'] ?? '/admin';
            $error = attempt_login($login, post_param('password'));
            if ($error === null) {
                unset($_SESSION['target']);
                admin_redirect($target);
                return;
            }
        }
        admin_render('login', ['title' => 'Inloggen', 'login' => $login, 'error' => $error]);
        return;
    }

    if (!$user) {
        if (!$post) {
            $_SESSION['target'] = $path;
        }
        admin_redirect('/admin/login');
        return;
    }

    if ($path === '/admin/logout' && $post) {
        reset_session();
        admin_redirect('/admin/login');
        return;
    }
    if ($path === '/admin') {
        admin_render('home', ['title' => 'Beheer', 'user' => $user]);
        return;
    }
    if ($path === '/admin/profile') {
        profile_page($user, $post);
        return;
    }
    if (preg_match('~^/admin/users(?:/(new|\d{1,9})(?:/(delete|send-link))?)?$~D', $path, $m)) {
        if ($user['role'] !== 'admin') {
            http_response_code(403);
            admin_render('message', ['title' => 'Geen toegang', 'message' => 'Alleen een admin kan gebruikers beheren.', 'user' => $user]);
            return;
        }
        if (users_route($user, $m[1] ?? '', $m[2] ?? '', $post)) {
            return;
        }
    }

    if (preg_match('~^/admin/pages(?:/([a-z0-9-]{1,64})(?:/(preview|publish|restore|edit|canvas|render|save|go-live|upload))?)?$~D', $path, $m)
        && pages_route($user, $m[1] ?? '', $m[2] ?? '', $post)) {
        return;
    }

    if (preg_match('~^/admin/media/categories(?:/(\d{1,9}))?$~D', $path, $m)
        && categories_route($user, isset($m[1]) ? (int) $m[1] : null, $post)) {
        return;
    }

    if (preg_match('~^/admin/media(?:/(\d{1,9}))?$~D', $path, $m)
        && media_route($user, isset($m[1]) ? (int) $m[1] : null, $post)) {
        return;
    }

    if ($path === '/admin/news-photos') {
        news_photos_page($user, $post);
        return;
    }

    if (preg_match('~^/admin/lists/(clubs|news|tournaments)(?:/(new|\d{1,9}))?$~D', $path, $m)
        && lists_route($user, $m[1], $m[2] ?? '', $post)) {
        return;
    }

    http_response_code(404);
    admin_render('message', ['title' => 'Niet gevonden', 'message' => 'Deze beheerpagina bestaat niet.', 'user' => $user]);
}

function admin_redirect(string $path): void
{
    header('Location: ' . base_path() . $path, true, 303);
}

/** Melding die op de eerstvolgende pagina verschijnt. */
function flash(string $message, string $type = 'notice'): void
{
    $_SESSION['flash'] = [$type, $message];
}

/** @param array<string,mixed> $vars */
function admin_render(string $template, array $vars): void
{
    $vars += ['user' => null, 'flash' => $_SESSION['flash'] ?? null];
    unset($_SESSION['flash']);
    extract($vars);
    ob_start();
    require TEMPLATE_DIR . "/admin/$template.php";
    $content = (string) ob_get_clean();
    require TEMPLATE_DIR . '/admin/layout.php';
}
