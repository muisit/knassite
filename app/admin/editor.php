<?php
// De visuele editor: het scherm zelf, de pagina in het iframe en de verzoeken die de editor doet.
declare(strict_types=1);

require_once APP_DIR . '/pages.php';
require_once APP_DIR . '/page_texts.php';
require_once APP_DIR . '/media.php';
require_once APP_DIR . '/router.php';

/** Het adres op de site van de pagina's met een eigen sjabloon. */
const TEXT_PAGE_PATHS = ['home' => '/', 'nieuws' => '/nieuws', 'wedstrijden' => '/wedstrijden/kalender', 'verenigingen' => '/clubs'];

/** @return bool False als de actie niet bestaat. */
function editor_route(array $user, array $page, string $action, bool $post): bool
{
    if (!$post && $action === 'edit') {
        editor_screen($page);
        return true;
    }
    if (!$post && $action === 'canvas') {
        editor_canvas($page);
        return true;
    }
    if (!$post) {
        return false;
    }
    match ($action) {
        'render' => editor_render($page),
        'save' => editor_save($user, $page),
        'go-live' => editor_publish($user, $page),
        'upload' => editor_upload($user),
    };
    return true;
}

function json_response(array $data, int $status = 200): void
{
    http_response_code($status);
    header('Content-Type: application/json');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
}

/**
 * Zet de waarden uit de JSON van de editor om naar de vorm van de velden. Tijdens het bewerken blijven lege regels
 * staan ($keepEmpty), anders verdwijnt een regel die nog ingevuld moet worden.
 */
function clean_value_fields(array $fields, mixed $input, bool $keepEmpty): array
{
    $input = is_array($input) ? $input : [];
    $string = fn (mixed $value): string => is_string($value) ? trim(str_replace(["\r\n", "\x02", "\x03"], ["\n", '', ''], $value)) : '';
    $result = [];
    foreach ($fields as $name => $field) {
        $value = $input[$name] ?? null;
        $result[$name] = match ($field['type']) {
            'list' => array_map(fn ($item) => clean_value_fields($field['fields'], $item, $keepEmpty), is_array($value) ? array_values($value) : []),
            'parts' => clean_value_parts($field, is_array($value) ? $value : [], $keepEmpty),
            'lines' => array_values(array_filter(
                array_map(fn ($line) => str_replace("\n", ' ', $string($line)), is_array($value) ? $value : []),
                fn ($line) => $keepEmpty || $line !== ''
            )),
            'checkbox' => $value === true,
            'select' => isset($field['options'][$string($value)]) ? $string($value) : (string) array_key_first($field['options']),
            'icon' => isset(icon_options()[$string($value)]) ? $string($value) : '',
            'hidden' => (string) preg_replace('~[^\w-]~', '', $string($value)),
            default => $string($value),
        };
    }
    return $result;
}

function clean_value_parts(array $field, array $input, bool $keepEmpty): array
{
    $types = allowed_parts($field);
    $parts = [];
    foreach ($input as $part) {
        $type = is_array($part) && is_string($part['type'] ?? null) ? $part['type'] : '';
        if (isset($types[$type])) {
            $parts[] = ['type' => $type] + clean_value_fields($types[$type]['fields'], $part, $keepEmpty);
        }
    }
    return $parts;
}

/**
 * De ingestuurde pagina in de vorm van de bloktypes. Wat de editor niet bewerkt, zoals het
 * kruimelpad, komt uit het concept.
 *
 * @return ?array Null als de blokken niet bij deze pagina passen.
 */
function page_from_input(array $page, mixed $input, bool $keepEmpty): ?array
{
    if (!is_array($input) || !is_array($input['blocks'] ?? null)) {
        return null;
    }
    $data = $page['draft'];
    foreach (['title', 'description'] as $key) {
        $data[$key] = is_string($input[$key] ?? null) ? trim($input[$key]) : '';
    }
    $blocks = [];
    foreach ($input['blocks'] as $block) {
        $type = is_array($block) && is_string($block['type'] ?? null) ? $block['type'] : '';
        if (!isset(block_types()[$type])) {
            return null;
        }
        $blocks[] = ['type' => $type] + clean_value_fields(block_types()[$type]['fields'], $block, $keepEmpty);
    }
    $types = fn (array $list) => array_column($list, 'type');
    if (in_array($page['name'], TEXT_PAGES, true)) {
        // Een pagina met eigen opbouw: de blokken liggen vast.
        if ($types($blocks) !== $types($data['blocks'])) {
            return null;
        }
    } elseif (array_filter($types($blocks), fn ($type) => !empty(block_types()[$type]['fixed']))
        || array_keys($types($blocks), 'header') !== array_keys($types($data['blocks']), 'header')) {
        return null;
    }
    $data['blocks'] = $blocks;
    return $data;
}

/** De pagina die de editor meestuurt. */
function editor_data(array $page, bool $keepEmpty): ?array
{
    return page_from_input($page, json_decode(post_param('data'), true, 64), $keepEmpty);
}

/** De inhoud van de pagina met de kenmerken voor de editor. */
function editor_content(array $page, array $data): string
{
    editing(true);
    $html = page_content([
        'page' => $page['name'], 'data' => $data, 'path' => TEXT_PAGE_PATHS[$page['name']] ?? '/' . $page['name'],
        'article' => null, 'articleMissing' => false,
    ]);
    editing(false);
    return $html;
}

/** Het concept in de opmaak van de site, om in het iframe te bewerken. */
function editor_canvas(array $page): void
{
    header("Content-Security-Policy: default-src 'self'; img-src 'self' data:; style-src 'self' 'unsafe-inline'; form-action 'none'; base-uri 'none'; frame-ancestors 'self'");
    $data = $page['draft'];
    $content = editor_content($page, $data);
    editing(true);
    $vars = [
        'page' => $page['name'], 'path' => TEXT_PAGE_PATHS[$page['name']] ?? '/' . $page['name'], 'title' => $data['title'],
        'description' => $data['description'], 'article' => null, 'scrollTo' => null,
    ];
    (static function (array $vars, string $content): void {
        extract($vars);
        require TEMPLATE_DIR . '/layout.php';
    })($vars, '<div id="ed-content">' . $content . '</div>');
    editing(false);
}

/** Beschrijving van de blokken en onderdelen voor het eigenschappenvenster en de zijbalk. */
function editor_schema(): array
{
    return ['blocks' => block_types(), 'parts' => part_types()];
}

/** @return list<array{path:string,title:string,alt:string}> */
function editor_images(): array
{
    $uploads = array_column(list_media(), null, 'path');
    $images = array_map(fn ($path) => [
        'path' => $path, 'thumb' => thumb_path($path), 'title' => $uploads[$path]['title'] ?? basename($path), 'alt' => $uploads[$path]['alt'] ?? '',
    ], available_images());
    // Nieuwste uploads eerst, daarna de rest.
    usort($images, fn ($a, $b) => ($uploads[$b['path']]['id'] ?? 0) <=> ($uploads[$a['path']]['id'] ?? 0) ?: strcmp($a['path'], $b['path']));
    return $images;
}

/** @return list<array{href:string,title:string}> Pagina's en bestanden om naar te linken. */
function editor_links(): array
{
    $titles = array_map(fn ($page) => $page['draft']['title'], array_column(list_pages(), null, 'name'));
    $links = [];
    $routes = require APP_DIR . '/data/routes.php';
    foreach ($routes['exact'] as $path => $name) {
        $links[] = ['href' => $path, 'title' => ($titles[$name] ?? $name) . " ($path)"];
    }
    foreach (list_media() as $media) {
        if (is_news_photo($media['path'])) {
            continue;
        }
        $links[] = ['href' => $media['path'], 'title' => 'Upload: ' . $media['title']];
    }
    foreach (glob(PUBLIC_DIR . '/docs/{,*/}*.{pdf,doc,docx}', GLOB_BRACE) ?: [] as $file) {
        $links[] = ['href' => substr($file, strlen(PUBLIC_DIR) + 1), 'title' => 'Document: ' . basename($file)];
    }
    return $links;
}

function editor_screen(array $page): void
{
    $config = [
        'base' => base_path(),
        'url' => base_path() . '/admin/pages/' . $page['name'],
        'csrf' => csrf_token(),
        'version' => (int) $page['version'],
        'changed' => $page['changed'],
        'fixed' => in_array($page['name'], TEXT_PAGES, true),
        'data' => $page['draft'],
        'schema' => editor_schema(),
        'icons' => icon_options(),
        'images' => editor_images(),
        'links' => editor_links(),
    ];
    require TEMPLATE_DIR . '/admin/editor.php';
}

function editor_render(array $page): void
{
    $data = editor_data($page, true);
    if (!$data) {
        json_response(['error' => 'Deze wijziging kan niet worden weergegeven.'], 422);
        return;
    }
    json_response(['html' => editor_content($page, $data)]);
}

/** Bewaart het concept; bij een verouderde versie verandert er niets. */
function editor_save(array $user, array $page): void
{
    $data = editor_data($page, false);
    if (!$data) {
        json_response(['error' => 'De pagina heeft niet de juiste vorm en is niet opgeslagen.'], 422);
        return;
    }
    $errors = [];
    foreach ($data['blocks'] as $i => $block) {
        $type = block_types()[$block['type']];
        $errors = [...$errors, ...field_errors($type['fields'], $block, false, 'Blok ' . ($i + 1) . " ({$type['label']}), ")];
    }
    if ($errors) {
        json_response(['error' => implode("\n", $errors)], 422);
        return;
    }
    if (!save_draft($page['name'], $data, posted_version(), $user['id'])) {
        json_response(['error' => 'Niet opgeslagen: iemand anders heeft deze pagina intussen gewijzigd. Herlaad de editor; je eigen wijzigingen gaan dan verloren.'], 409);
        return;
    }
    $saved = find_page($page['name']);
    json_response(['version' => (int) $saved['version'], 'changed' => $saved['changed'], 'data' => $saved['draft']]);
}

/** Publiceert het opgeslagen concept. */
function editor_publish(array $user, array $page): void
{
    $errors = page_errors($page['draft']);
    if ($errors) {
        json_response(['error' => implode("\n", $errors)], 422);
        return;
    }
    if (!publish_page($page['name'], posted_version(), $user['id'])) {
        json_response(['error' => 'Niet gepubliceerd: de pagina is intussen gewijzigd. Herlaad de editor en controleer haar.'], 409);
        return;
    }
    json_response(['changed' => false]);
}

/** Een foto uploaden vanuit het kiesvenster. */
function editor_upload(array $user): void
{
    try {
        $id = store_upload($_FILES['file'] ?? [], trim(post_param('title')), trim(post_param('alt')), trim(post_param('credit')), $user['id']);
    } catch (UploadException $error) {
        json_response(['error' => $error->getMessage()], 422);
        return;
    }
    $media = find_media($id);
    json_response(['path' => $media['path'], 'title' => $media['title'], 'alt' => $media['alt'], 'kind' => $media['kind']]);
}
