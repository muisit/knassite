<?php
// Overzicht, voorbeeld, publiceren en historie van pagina's (admin en editor). Bewerken: editor.php.
declare(strict_types=1);

require_once APP_DIR . '/pages.php';
require_once APP_DIR . '/page_texts.php';

/** @return bool False als de pagina niet bestaat. */
function pages_route(array $user, string $name, string $action, bool $post): bool
{
    if ($name === '') {
        admin_render('pages', ['title' => 'Pagina’s', 'user' => $user, 'pages' => list_pages(), 'wide' => true]);
        return true;
    }
    $page = find_page($name);
    if (!$page) {
        return false;
    }
    if (in_array($action, ['edit', 'canvas', 'render', 'save', 'go-live', 'upload'], true)) {
        return editor_route($user, $page, $action, $post);
    }
    if ($action === 'preview') {
        preview_page($page);
        return true;
    }
    if ($action === '' && !$post) {
        page_overview($user, $page);
        return true;
    }
    if (!$post || !in_array($action, ['publish', 'restore'], true)) {
        return false;
    }
    match ($action) {
        'publish' => publish_action($user, $page),
        'restore' => restore_action($user, $page),
    };
    return true;
}

function posted_version(): int
{
    return (int) post_param('version');
}

/** @return list<string> */
function page_errors(array $data): array
{
    $errors = [];
    foreach (['title' => 'titel', 'description' => 'omschrijving'] as $key => $label) {
        if ($data[$key] === '') {
            $errors[] = "Vul de $label van de pagina in.";
        }
    }
    foreach ($data['blocks'] as $i => $block) {
        $type = block_types()[$block['type']];
        $errors = [...$errors, ...field_errors($type['fields'], $block, true, 'Blok ' . ($i + 1) . " ({$type['label']}), ")];
    }
    return $errors;
}

function page_overview(array $user, array $page, array $errors = []): void
{
    admin_render('page', [
        'title' => $page['draft']['title'] ?: $page['name'], 'user' => $user, 'page' => $page, 'errors' => $errors,
        'revisions' => page_revisions($page['name']), 'wide' => true,
    ]);
}

function publish_action(array $user, array $page): void
{
    $errors = page_errors($page['draft']);
    if ($errors) {
        page_overview($user, $page, $errors);
        return;
    }
    publish_page($page['name'], posted_version(), $user['id'])
        ? flash('De pagina is gepubliceerd.')
        : flash('Niet gepubliceerd: de pagina is intussen gewijzigd. Controleer haar en probeer het opnieuw.', 'error');
    admin_redirect("/admin/pages/{$page['name']}");
}

/** Zet een gepubliceerde versie terug als concept. */
function restore_action(array $user, array $page): void
{
    $data = find_revision($page['name'], (int) post_param('revision'));
    if ($data) {
        save_draft($page['name'], $data, posted_version(), $user['id'])
            ? flash('De versie staat klaar als concept. Publiceer om haar op de site te zetten.')
            : flash('Niet teruggezet: iemand anders heeft deze pagina intussen gewijzigd. Probeer het opnieuw.', 'error');
    }
    admin_redirect("/admin/pages/{$page['name']}");
}

/** Het concept in de opmaak van de site. */
function preview_page(array $page): void
{
    // De site gebruikt een style-attribuut voor de uitsnede van foto's; scripts blijven beperkt tot eigen bestanden.
    header("Content-Security-Policy: default-src 'self'; img-src 'self' data:; style-src 'self' 'unsafe-inline'; form-action 'self'; base-uri 'none'; frame-ancestors 'none'");
    $data = $page['draft'];
    render([
        'data' => $data, 'page' => $page['name'], 'path' => '/admin', 'preview' => true, 'article' => null, 'articleMissing' => false, 'scrollTo' => null,
        'title' => 'Voorbeeld: ' . $data['title'], 'description' => $data['description'],
    ]);
}
