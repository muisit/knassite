<?php
declare(strict_types=1);

function dispatch(string $requestUri): void
{
    $routes = require APP_DIR . '/data/routes.php';
    $path = rawurldecode((string) parse_url($requestUri, PHP_URL_PATH));
    if (base_path() !== '' && str_starts_with($path, base_path())) {
        $path = substr($path, strlen(base_path()));
    }
    $path = '/' . trim($path, '/');
    if ($path === '/index.php') {
        $path = '/';
    }

    if ($path === '/admin' || str_starts_with($path, '/admin/')) {
        require APP_DIR . '/admin/router.php';
        admin_dispatch($path);
        return;
    }

    if (isset($routes['redirects'][$path])) {
        header('Location: ' . base_path() . $routes['redirects'][$path], true, 301);
        return;
    }

    $page = $routes['exact'][$path] ?? null;
    if ($page === null) {
        foreach ($routes['prefix'] as [$prefix, $name]) {
            if ($path === $prefix || str_starts_with($path, "$prefix/")) {
                $page = $name;
                break;
            }
        }
    }
    $page ??= 'not-found';

    $vars = ['path' => $path, 'article' => null, 'articleMissing' => false];
    if ($page === 'nieuws' && preg_match('~^/nieuws/(.+)$~', $path, $m)) {
        $vars['article'] = news_item($m[1]);
        $vars['articleMissing'] = $vars['article'] === null;
    }

    $meta = $routes['meta'][$path === '/wedstrijden/nk' ? 'wedstrijden-nk' : $page] ?? $routes['meta']['home'];
    $vars['title'] = $page === 'home'
        ? 'KNAS | Koninklijke Nederlandse Algemene Schermbond'
        : ($vars['article']['title'] ?? $meta['title']) . ' | KNAS';
    $vars['description'] = $vars['article']['summary'] ?? $meta['description'];
    $vars['page'] = $page;
    $vars['scrollTo'] = $routes['sections'][$path] ?? null;

    if ($page === 'not-found' || $vars['articleMissing']) {
        http_response_code(404);
    }
    render($vars);
}

/** @param array<string,mixed> $vars */
function render(array $vars): void
{
    extract($vars);
    ob_start();
    require TEMPLATE_DIR . "/pages/$page.php";
    $content = (string) ob_get_clean();
    require TEMPLATE_DIR . '/layout.php';
}
