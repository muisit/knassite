<?php
// Lijsten (clubs, nieuws, wedstrijden), bestanden en de beschrijving van de velden.
declare(strict_types=1);

require_once APP_DIR . '/admin/lists.php';
require_once APP_DIR . '/admin/media.php';
require_once APP_DIR . '/news_photos.php';

function api_schema(): void
{
    json_response([
        'blocks' => block_types(),
        'parts' => part_types(),
        'lists' => array_map(fn ($type) => ['label' => $type['label'], 'fields' => $type['fields']], list_types()),
        'icons' => array_keys(icon_options()),
        'text_styles' => TEXT_STYLES,
        'images' => available_images(),
    ]);
}

function api_list_row(array $item): array
{
    return [
        'id' => (int) $item['id'], 'version' => (int) $item['version'], 'visible' => (bool) $item['visible'],
        'data' => $item['data'],
    ];
}

function api_lists(array $user, string $method, string $list, ?int $id): void
{
    if ($id === null && $method === 'GET') {
        json_response(['items' => array_map(api_list_row(...), admin_list_items($list))]);
        return;
    }
    if ($id === null) {
        $method === 'POST' || api_method_not_allowed();
        api_list_save($user, $list, null, api_body());
        return;
    }
    $item = find_list_item($list, $id) ?? throw new ApiError(404, "Regel $id bestaat niet in $list.");
    match ($method) {
        'GET' => json_response(api_list_row($item)),
        'PATCH' => api_list_save($user, $list, $item, api_body()),
        'DELETE' => api_list_delete($id),
        default => api_method_not_allowed(),
    };
}

function api_list_delete(int $id): void
{
    delete_list_item($id);
    json_response(['deleted' => $id]);
}

/** Maakt een regel ($item is null) of werkt de genoemde velden ervan bij. */
function api_list_save(array $user, string $list, ?array $item, array $body): void
{
    $fields = list_types()[$list]['fields'];
    $given = $body['data'] ?? [];
    $errors = input_errors($fields, $given, 'data');
    foreach (array_diff(array_keys($body), ['data', 'visible', 'version']) as $key) {
        $errors[] = "$key: onbekend veld. Velden van de regel horen onder \"data\".";
    }
    if (array_key_exists('visible', $body) && !is_bool($body['visible'])) {
        $errors[] = 'visible: verwacht true of false.';
    }
    if ($errors) {
        throw new ApiError(422, 'Niet opgeslagen.', ['details' => $errors]);
    }
    if ($item && !is_int($body['version'] ?? null)) {
        throw new ApiError(400, 'Geef "version" mee: het versienummer van de regel zoals je die gelezen hebt.');
    }

    $old = $item['data'] ?? null;
    $merged = $given + ($old ?? []);
    // De opschoonfunctie van de formulieren verwacht '1' voor een vinkje.
    $data = clean_fields($fields, array_map(fn ($value) => is_bool($value) ? ($value ? '1' : '') : $value, $merged));
    foreach ($fields as $name => $field) {
        if ($field['type'] === 'hidden') {
            $data[$name] = $old[$name] ?? '';
        }
    }
    // Nieuwe tekst vervangt de opgemaakte tekst uit het beheer, anders zou zij niet te zien zijn.
    if ($list === 'news' && array_key_exists('text', $given)) {
        $data['html'] = '';
    }
    $errors = field_errors($fields, $data, true);
    if ($list === 'clubs' && !$errors) {
        [$data, $problem] = locate_club($data, $old);
        if ($problem !== null || $data['lat'] === '' || $data['lng'] === '') {
            $errors[] = $problem ?? 'Vul beide coördinaten in.';
        }
    }
    if ($errors) {
        throw new ApiError(422, 'Niet opgeslagen.', ['details' => $errors]);
    }

    $visible = $body['visible'] ?? (bool) ($item['visible'] ?? true);
    if (!$item) {
        $id = create_list_item($list, $data, $visible, $user['id']);
        if ($list === 'news') {
            local_image_chosen(null, $data);
        }
        json_response(api_list_row(find_list_item($list, $id)), 201);
        return;
    }
    if (!update_list_item((int) $item['id'], $data, $visible, $body['version'], $user['id'])) {
        throw new ApiError(409, 'Deze regel is intussen gewijzigd. Lees haar opnieuw.', ['version' => (int) $item['version']]);
    }
    if ($list === 'news') {
        local_image_chosen($old, $data);
    }
    json_response(api_list_row(find_list_item($list, (int) $item['id'])));
}

function api_media_row(array $media): array
{
    static $usage = null;
    $usage ??= news_photo_usage();
    return [
        'news' => array_column($usage[$media['path']] ?? [], 'id'),
        'id' => (int) $media['id'], 'path' => $media['path'], 'kind' => $media['kind'], 'title' => $media['title'],
        'alt' => $media['alt'], 'credit' => $media['credit'], 'size' => (int) $media['size'],
        'category_id' => $media['category_id'] === null ? null : (int) $media['category_id'],
    ];
}

function api_media(array $user, string $method, ?int $id): void
{
    if ($id === null && $method === 'GET') {
        json_response(['items' => array_map(api_media_row(...), list_media())]);
        return;
    }
    if ($id === null) {
        $method === 'POST' || api_method_not_allowed();
        api_media_upload($user);
        return;
    }
    $media = find_media($id) ?? throw new ApiError(404, "Bestand $id bestaat niet.");
    match ($method) {
        'GET' => json_response(api_media_row($media)),
        'PATCH' => api_media_update($media, api_body()),
        'DELETE' => api_media_delete($media),
        default => api_method_not_allowed(),
    };
}

function api_media_upload(array $user): void
{
    // Is het verzoek groter dan post_max_size, dan gooit PHP alles weg.
    if (!$_FILES && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > upload_limit()) {
        throw new ApiError(413, 'Het bestand is groter dan ' . format_size(upload_limit()) . '.');
    }
    $text = fn (string $key) => trim(post_param($key));
    $category = $text('category_id');
    if ($category !== '' && !preg_match('~^\d{1,9}$~D', $category)) {
        throw new ApiError(422, 'category_id is het nummer van een categorie.');
    }
    $id = store_upload($_FILES['file'] ?? [], $text('title'), $text('alt'), $text('credit'), $user['id'], $category === '' ? null : (int) $category);
    json_response(api_media_row(find_media($id)), 201);
}

function api_media_update(array $media, array $body): void
{
    $move = array_key_exists('category_id', $body);
    $category = $body['category_id'] ?? null;
    if ($category !== null && !is_int($category)) {
        throw new ApiError(422, 'category_id is het nummer van een categorie, of null.');
    }
    unset($body['category_id']);
    foreach ($body as $key => $value) {
        if (!in_array($key, ['title', 'alt', 'credit'], true) || !is_string($value)) {
            throw new ApiError(422, 'Alleen title, alt, credit (als tekst) en category_id zijn te wijzigen.');
        }
    }
    $new = array_map(trim(...), $body) + $media;
    if ($new['title'] === '') {
        throw new ApiError(422, 'Vul een titel in.');
    }
    if ($move) {
        move_media([(int) $media['id']], $category);
    }
    update_media((int) $media['id'], $new['title'], $new['alt'], $new['credit']);
    json_response(api_media_row(find_media((int) $media['id'])));
}

function api_media_delete(array $media): void
{
    if (is_news_photo($media['path']) && ($news = news_photo_usage()[$media['path']] ?? [])) {
        throw new ApiError(409, 'Deze foto hoort nog bij een nieuwsbericht en kan niet worden verwijderd.', ['news' => $news]);
    }
    if (media_usage($media['path']) || list_usage($media['path'])) {
        throw new ApiError(409, 'Dit bestand wordt nog gebruikt en kan niet worden verwijderd.');
    }
    delete_media($media);
    json_response(['deleted' => (int) $media['id']]);
}

function api_category_row(array $category): array
{
    return array_intersect_key($category, array_flip(['id', 'parent_id', 'name', 'mark', 'keywords', 'path', 'files']));
}

function api_categories(string $method, ?int $id): void
{
    $tree = category_tree();
    if ($id === null && $method === 'GET') {
        json_response(['items' => array_values(array_map(api_category_row(...), $tree))]);
        return;
    }
    if ($id === null) {
        $method === 'POST' || api_method_not_allowed();
        api_category_save(null, ['name' => '', 'parent_id' => null, 'mark' => null, 'keywords' => ''], api_body());
        return;
    }
    $category = $tree[$id] ?? throw new ApiError(404, "Categorie $id bestaat niet.");
    switch ($method) {
        case 'GET':
            json_response(api_category_row($category));
            return;
        case 'PATCH':
            api_category_save($id, $category, api_body());
            return;
        case 'DELETE':
            delete_category($id);
            json_response(['deleted' => $id]);
            return;
        default:
            api_method_not_allowed();
    }
}

function api_category_save(?int $id, array $old, array $body): void
{
    $new = $body + $old;
    if (array_diff(array_keys($body), ['name', 'parent_id', 'mark', 'keywords'])
        || !is_string($new['keywords'])
        || !is_string($new['name'])
        || ($new['parent_id'] !== null && !is_int($new['parent_id']))
        || ($new['mark'] !== null && !is_string($new['mark']))) {
        throw new ApiError(422, 'Geef name (tekst), parent_id (nummer of null), mark ("news", "collection" of null) en keywords (tekst).');
    }
    $saved = save_category($id, $new['name'], $new['parent_id'], $new['mark'], $new['keywords']);
    json_response(api_category_row(category_tree()[$saved]), $id === null ? 201 : 200);
}
