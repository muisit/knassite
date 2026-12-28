<?php
// Clubs, eigen nieuws en wedstrijden beheren (admin en editor). Opslaan staat direct op de site.
declare(strict_types=1);

require_once APP_DIR . '/lists.php';

/** @return bool False als de lijst of regel niet bestaat. */
function lists_route(array $user, string $list, string $target, bool $post): bool
{
    if ($target === '') {
        lists_overview($user, $list);
        return true;
    }
    $item = $target === 'new' ? null : find_list_item($list, (int) $target);
    if ($target !== 'new' && !$item) {
        return false;
    }
    list_item_page($user, $list, $item, $post);
    return true;
}

function lists_overview(array $user, string $list): void
{
    $items = admin_list_items($list);
    // Clubs op naam; berichten nieuwste eerst; wedstrijden op datum.
    usort($items, match ($list) {
        'clubs' => fn ($a, $b) => strcasecmp($a['data']['name'], $b['data']['name']),
        'news' => fn ($a, $b) => strcmp($b['data']['date'], $a['data']['date']),
        'tournaments' => fn ($a, $b) => strcmp($a['data']['date'], $b['data']['date']),
    });
    admin_render('list', ['title' => list_types()[$list]['label'], 'user' => $user, 'list' => $list, 'items' => $items, 'wide' => true]);
}

/** Vult de coördinaten van een club aan als die ontbreken of het adres is gewijzigd. */
function locate_club(array $data, ?array $old): array
{
    $moved = $old && $data['address'] !== $old['address'] && $data['lat'] === $old['lat'] && $data['lng'] === $old['lng'];
    if ($data['address'] === '' || (!$moved && $data['lat'] !== '' && $data['lng'] !== '')) {
        return [$data, null];
    }
    $found = geocode($data['address']);
    if ($found) {
        [$data['lat'], $data['lng']] = $found;
        return [$data, null];
    }
    if ($moved) {
        [$data['lat'], $data['lng']] = ['', ''];
    }
    return [$data, 'Het adres is niet gevonden. Controleer de straat, het huisnummer en de postcode, of vul zelf de breedte- en lengtegraad in.'];
}

function list_item_page(array $user, string $list, ?array $item, bool $post): void
{
    $type = list_types()[$list];
    $data = $item['data'] ?? clean_fields($type['fields'], []);
    $visible = (bool) ($item['visible'] ?? true);
    $version = (int) ($item['version'] ?? 0);
    $errors = [];
    if ($post && $item && post_param('op') === 'delete') {
        delete_list_item($item['id']);
        flash("{$data[$type['title']]} is verwijderd.");
        admin_redirect("/admin/lists/$list");
        return;
    }
    if ($post) {
        $data = clean_fields($type['fields'], $_POST['f'] ?? []);
        $visible = post_param('visible') === '1';
        $version = (int) post_param('version');
        $errors = field_errors($type['fields'], $data, true);
        if ($list === 'clubs' && !$errors) {
            [$data, $problem] = locate_club($data, $item['data'] ?? null);
            if ($problem !== null || $data['lat'] === '' || $data['lng'] === '') {
                $errors[] = $problem ?? 'Vul beide coördinaten in.';
            }
        }
        if (!$errors) {
            if (!$item) {
                create_list_item($list, $data, $visible, $user['id']);
                flash('Toegevoegd.' . ($visible ? ' Het staat direct op de site.' : ''));
                admin_redirect("/admin/lists/$list");
                return;
            }
            if (update_list_item($item['id'], $data, $visible, $version, $user['id'])) {
                flash('Opgeslagen.');
                admin_redirect("/admin/lists/$list/{$item['id']}");
                return;
            }
            $errors[] = 'Niet opgeslagen: iemand anders heeft deze regel intussen gewijzigd. Open haar opnieuw.';
        }
    }
    admin_render('list-item', [
        'title' => $item ? $item['data'][$type['title']] : "{$type['item']} toevoegen", 'user' => $user, 'list' => $list,
        'item' => $item, 'data' => $data, 'visible' => $visible, 'version' => $version, 'errors' => $errors,
    ]);
}
