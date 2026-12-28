<?php
// Lijsten (clubs, nieuws, wedstrijden), bestanden en de beschrijving van de velden.
declare(strict_types=1);

require_once APP_DIR . '/admin/lists.php';
require_once APP_DIR . '/admin/media.php';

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
        json_response(api_list_row(find_list_item($list, $id)), 201);
        return;
    }
    if (!update_list_item((int) $item['id'], $data, $visible, $body['version'], $user['id'])) {
        throw new ApiError(409, 'Deze regel is intussen gewijzigd. Lees haar opnieuw.', ['version' => (int) $item['version']]);
    }
    json_response(api_list_row(find_list_item($list, (int) $item['id'])));
}

function api_media_row(array $media): array
{
    return [
        'id' => (int) $media['id'], 'path' => $media['path'], 'kind' => $media['kind'], 'title' => $media['title'],
        'alt' => $media['alt'], 'credit' => $media['credit'], 'size' => (int) $media['size'],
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
    $id = store_upload($_FILES['file'] ?? [], $text('title'), $text('alt'), $text('credit'), $user['id']);
    json_response(api_media_row(find_media($id)), 201);
}

function api_media_update(array $media, array $body): void
{
    foreach ($body as $key => $value) {
        if (!in_array($key, ['title', 'alt', 'credit'], true) || !is_string($value)) {
            throw new ApiError(422, 'Alleen title, alt en credit zijn te wijzigen, als tekst.');
        }
    }
    $new = array_map(trim(...), $body) + $media;
    if ($new['title'] === '') {
        throw new ApiError(422, 'Vul een titel in.');
    }
    update_media((int) $media['id'], $new['title'], $new['alt'], $new['credit']);
    json_response(api_media_row(find_media((int) $media['id'])));
}

function api_media_delete(array $media): void
{
    if (media_usage($media['path']) || list_usage($media['path'])) {
        throw new ApiError(409, 'Dit bestand wordt nog gebruikt en kan niet worden verwijderd.');
    }
    delete_media($media);
    json_response(['deleted' => (int) $media['id']]);
}
