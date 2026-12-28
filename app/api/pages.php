<?php
// Pagina's via de API. Wijzigen gaat naar het concept, publiceren is een aparte stap.
declare(strict_types=1);

require_once APP_DIR . '/admin/pages.php';
require_once APP_DIR . '/admin/editor.php';

function api_pages(array $user, string $method, string $name, string $action, ?int $index): void
{
    if ($name === '') {
        if ($method !== 'GET') {
            api_method_not_allowed();
        }
        json_response(['pages' => array_map(fn ($page) => [
            'name' => $page['name'], 'title' => $page['draft']['title'], 'paths' => api_page_paths($page['name']),
            'version' => (int) $page['version'], 'unpublished_changes' => $page['changed'],
        ], list_pages())]);
        return;
    }
    $page = find_page($name) ?? throw new ApiError(404, "Pagina '$name' bestaat niet.");
    if ($index !== null && $action !== 'blocks') {
        throw new ApiError(404, 'Dit adres bestaat niet. Zie GET /api.');
    }

    match (true) {
        $action === '' && $method === 'GET' => api_page_response($page),
        $action === '' && $method === 'PUT' => api_page_replace($user, $page, api_body()),
        $action === 'blocks' && $method === 'POST' && $index === null => api_block_add($user, $page, api_body()),
        $action === 'blocks' && $method === 'PUT' && $index !== null => api_block_replace($user, $page, $index, api_body()),
        $action === 'blocks' && $method === 'DELETE' && $index !== null => api_block_delete($user, $page, $index),
        $action === 'publish' && $method === 'POST' => api_page_publish($user, $page, api_body()),
        $action === 'preview' && $method === 'GET' => json_response(['html' => page_content([
            'page' => $page['name'], 'data' => $page['draft'], 'path' => api_page_paths($page['name'])[0] ?? '/',
            'article' => null, 'articleMissing' => false,
        ])]),
        $action === 'revisions' && $method === 'GET' => json_response(['revisions' => page_revisions($page['name'])]),
        $action === 'restore' && $method === 'POST' => api_page_restore($user, $page, api_body()),
        default => api_method_not_allowed(),
    };
}

/** @return list<string> */
function api_page_paths(string $name): array
{
    $routes = require APP_DIR . '/data/routes.php';
    $paths = array_keys($routes['exact'], $name, true);
    foreach ($routes['prefix'] as [$prefix, $page]) {
        if ($page === $name && !isset($routes['exact'][$prefix])) {
            $paths[] = $prefix;
        }
    }
    return $paths;
}

function api_page_response(array $page, int $status = 200): void
{
    json_response([
        'name' => $page['name'], 'version' => (int) $page['version'], 'unpublished_changes' => $page['changed'],
        'fixed_blocks' => in_array($page['name'], TEXT_PAGES, true),
    ] + $page['draft'], $status);
}

/** De versie die de aanroeper gelezen heeft; zonder die versie zou hij ongemerkt werk van een ander overschrijven. */
function api_version(mixed $given, array $page): int
{
    if (!is_int($given) && !(is_string($given) && ctype_digit($given))) {
        throw new ApiError(400, 'Geef "version" mee: het versienummer van de pagina zoals je die gelezen hebt.');
    }
    if ((int) $given !== (int) $page['version']) {
        throw new ApiError(409, 'De pagina is intussen gewijzigd. Lees haar opnieuw.', ['version' => (int) $page['version']]);
    }
    return (int) $given;
}

/** @return list<string> */
function api_block_errors(mixed $block, string $where): array
{
    $type = is_array($block) && is_string($block['type'] ?? null) ? $block['type'] : '';
    if (!isset(block_types()[$type])) {
        return ["$where: onbekende soort blok '$type' (zie /api/schema)."];
    }
    return input_errors(block_types()[$type]['fields'], $block, $where);
}

/** Controleert de nieuwe blokken en bewaart het concept. */
function api_save(array $user, array $page, array $input, int $version, int $status = 200): void
{
    $errors = [];
    foreach ($input['blocks'] as $i => $block) {
        $errors = [...$errors, ...api_block_errors($block, "blocks.$i")];
    }
    if ($errors) {
        throw new ApiError(422, 'De pagina is niet opgeslagen.', ['details' => $errors]);
    }
    $data = page_from_input($page, $input, false)
        ?? throw new ApiError(422, in_array($page['name'], TEXT_PAGES, true)
            ? 'Deze pagina heeft een vaste opbouw: blokken kunnen niet worden toegevoegd, verwijderd of verplaatst.'
            : 'Deze opbouw kan niet: de paginakop (header) blijft op zijn plek en kan niet worden toegevoegd of verwijderd, en de vaste blokken van andere pagina’s kunnen hier niet staan.');
    // Adressen op de site verwijzen naar ankers, dus die verzin je niet zelf.
    $anchors = fn (array $blocks) => array_filter(array_column($blocks, 'anchor'), fn ($anchor) => $anchor !== '');
    $invented = array_diff_assoc(array_count_values($anchors($data['blocks'])), array_count_values($anchors($page['draft']['blocks'])));
    if ($invented) {
        throw new ApiError(422, 'Een anker (anchor) is niet te wijzigen. Laat het bij een bestaand blok staan en leeg bij een nieuw blok: ' . implode(', ', array_keys($invented)) . '.');
    }
    foreach ($data['blocks'] as $i => $block) {
        $errors = [...$errors, ...field_errors(block_types()[$block['type']]['fields'], $block, false, "blocks.$i, ")];
    }
    if ($errors) {
        throw new ApiError(422, 'De pagina is niet opgeslagen.', ['details' => $errors]);
    }
    if (!save_draft($page['name'], $data, $version, $user['id'])) {
        throw new ApiError(409, 'De pagina is intussen gewijzigd. Lees haar opnieuw.');
    }
    api_page_response(find_page($page['name']), $status);
}

function api_page_replace(array $user, array $page, array $body): void
{
    $version = api_version($body['version'] ?? null, $page);
    foreach (['title', 'description'] as $key) {
        if (array_key_exists($key, $body) && !is_string($body[$key])) {
            throw new ApiError(422, "$key: verwacht een tekst.");
        }
    }
    $input = $body + $page['draft'];
    if (!is_array($input['blocks']) || !array_is_list($input['blocks'])) {
        throw new ApiError(422, 'blocks: verwacht een lijst.');
    }
    api_save($user, $page, $input, $version);
}

function api_block_add(array $user, array $page, array $body): void
{
    $version = api_version($body['version'] ?? null, $page);
    $blocks = $page['draft']['blocks'];
    $position = $body['position'] ?? count($blocks);
    if (!is_int($position) || $position < 0 || $position > count($blocks)) {
        throw new ApiError(422, 'position: een getal van 0 tot en met ' . count($blocks) . '.');
    }
    array_splice($blocks, $position, 0, [$body['block'] ?? null]);
    api_save($user, $page, ['blocks' => $blocks] + $page['draft'], $version, 201);
}

function api_block_replace(array $user, array $page, int $index, array $body): void
{
    $version = api_version($body['version'] ?? null, $page);
    $blocks = $page['draft']['blocks'];
    $old = $blocks[$index] ?? throw new ApiError(404, "Blok $index bestaat niet.");
    $block = $body['block'] ?? null;
    // Zonder anker in de aanvraag blijft het bestaande staan.
    if (is_array($block) && !array_key_exists('anchor', $block) && isset($old['anchor']) && ($block['type'] ?? '') === $old['type']) {
        $block['anchor'] = $old['anchor'];
    }
    $blocks[$index] = $block;
    api_save($user, $page, ['blocks' => $blocks] + $page['draft'], $version);
}

function api_block_delete(array $user, array $page, int $index): void
{
    $version = api_version($_GET['version'] ?? null, $page);
    $blocks = $page['draft']['blocks'];
    isset($blocks[$index]) || throw new ApiError(404, "Blok $index bestaat niet.");
    array_splice($blocks, $index, 1);
    api_save($user, $page, ['blocks' => $blocks] + $page['draft'], $version);
}

function api_page_publish(array $user, array $page, array $body): void
{
    $version = api_version($body['version'] ?? null, $page);
    $errors = page_errors($page['draft']);
    if ($errors) {
        throw new ApiError(422, 'De pagina is niet gepubliceerd.', ['details' => $errors]);
    }
    if (!publish_page($page['name'], $version, $user['id'])) {
        throw new ApiError(409, 'De pagina is intussen gewijzigd. Lees haar opnieuw.');
    }
    api_page_response(find_page($page['name']));
}

function api_page_restore(array $user, array $page, array $body): void
{
    $version = api_version($body['version'] ?? null, $page);
    $data = find_revision($page['name'], (int) ($body['revision'] ?? 0))
        ?? throw new ApiError(404, 'Deze eerdere versie bestaat niet.');
    if (!save_draft($page['name'], $data, $version, $user['id'])) {
        throw new ApiError(409, 'De pagina is intussen gewijzigd. Lees haar opnieuw.');
    }
    api_page_response(find_page($page['name']));
}
