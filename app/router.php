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

    if ($path === '/api' || str_starts_with($path, '/api/')) {
        // De API leest velden en antwoordt met dezelfde functies als het beheer, zonder sessie.
        require_once APP_DIR . '/admin/session.php';
        require APP_DIR . '/api/router.php';
        api_dispatch($path);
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

    require_once APP_DIR . '/page_texts.php';
    // Een pagina zonder eigen sjabloon staat in de database.
    if (!is_file(TEMPLATE_DIR . "/pages/$page.php")) {
        render_content_page($vars + ['page' => $page, 'scrollTo' => $routes['sections'][$path] ?? null]);
        return;
    }

    $meta = $routes['meta'][$path === '/wedstrijden/nk' ? 'wedstrijden-nk' : $page] ?? $routes['meta']['home'];
    if (in_array($page, TEXT_PAGES, true)) {
        try {
            $data = published_page($page) ?? throw new RuntimeException("Pagina '$page' is niet gepubliceerd.");
            $vars['data'] = $data;
            $meta = $path === '/wedstrijden/nk'
                ? ['title' => blocks_by_type($data)['calendar_header']['nk_title'], 'description' => blocks_by_type($data)['calendar_header']['nk_description']]
                : $data;
        } catch (Throwable $error) {
            error_log('Pagina: ' . $error);
            $vars['data'] = fallback_page($page);
        }
    }
    $vars['title'] = $page === 'home'
        ? 'KNAS | ' . $meta['title']
        : ($vars['article']['title'] ?? $meta['title']) . ' | KNAS';
    $vars['description'] = $vars['article']['summary'] ?? $meta['description'];
    $vars['page'] = $page;
    $vars['scrollTo'] = $routes['sections'][$path] ?? null;

    if ($page === 'not-found' || $vars['articleMissing']) {
        http_response_code(404);
    }
    render($vars);
}

/** Toont de gepubliceerde versie uit de database. Er is bewust geen terugval op schijf. */
function render_content_page(array $vars): void
{
    require_once APP_DIR . '/pages.php';
    try {
        $data = published_page($vars['page']) ?? throw new RuntimeException("Pagina '{$vars['page']}' is niet gepubliceerd.");
    } catch (Throwable $error) {
        error_log('Pagina: ' . $error);
        http_response_code(503);
        header('Retry-After: 300');
        render(['page' => 'unavailable', 'title' => 'Tijdelijk niet beschikbaar | KNAS', 'description' => ''] + $vars);
        return;
    }
    render(['data' => $data, 'title' => $data['title'] . ' | KNAS', 'description' => $data['description']] + $vars);
}

/** @param array<string,mixed> $vars */
function render(array $vars): void
{
    $content = page_content($vars);
    extract($vars);
    require TEMPLATE_DIR . '/layout.php';
}

/** De inhoud tussen de kop en de voet van de site. @param array<string,mixed> $vars */
function page_content(array $vars): string
{
    extract($vars);
    ob_start();
    if (!empty($preview)) {
        echo '<p role="status" style="margin:0;padding:.75rem;text-align:center;background:#ffe08a">Voorbeeld van het concept. Dit staat nog niet op de site.</p>';
    }
    if (is_file(TEMPLATE_DIR . "/pages/$page.php")) {
        require TEMPLATE_DIR . "/pages/$page.php";
    } else {
        render_blocks($data);
    }
    return (string) ob_get_clean();
}
