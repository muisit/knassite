<?php
// Clubs, eigen nieuws en wedstrijden beheren (admin en editor). Opslaan staat direct op de site.
declare(strict_types=1);

require_once APP_DIR . '/lists.php';
require_once APP_DIR . '/media.php';
require_once APP_DIR . '/news_override.php';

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
    // Per bericht van knas.nl de regel met de lokale versie. Die staat bij het bericht, niet bij de eigen berichten.
    $knas = $list === 'news' ? knas_news() : [];
    $versions = [];
    foreach ($knas ? $items : [] as $key => $item) {
        if (isset($knas[$item['data']['ref']])) {
            $versions[$item['data']['ref']] = $item;
            unset($items[$key]);
        }
    }
    admin_render('list', [
        'title' => $list === 'news' ? 'Nieuws' : list_types()[$list]['label'], 'user' => $user, 'list' => $list, 'items' => $items, 'wide' => true,
        'knas' => $knas, 'versions' => $versions,
    ]);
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
    // Een lokale versie van een bericht van knas.nl: een bestaande, of een nieuwe via ?ref=.
    $knas = $list === 'news' ? knas_news()[$item ? $data['ref'] : ($post ? (string) ($_POST['f']['ref'] ?? '') : query_param('ref'))] ?? null : null;
    if ($knas && !$item) {
        foreach (admin_list_items($list) as $existing) {
            if ($existing['data']['ref'] === $knas['id']) {
                admin_redirect("/admin/lists/$list/{$existing['id']}");
                return;
            }
        }
        $data = [
            'ref' => $knas['id'], 'title' => $knas['title'], 'date' => substr($knas['dateISO'], 0, 10), 'time' => substr($knas['dateISO'], 11, 8),
            'category' => news_category($knas), 'summary' => $knas['summary'], 'author' => $knas['author'] ?? '',
            'source_url' => $knas['sourceUrl'] ?? '',
        ] + $data;
    }
    if ($post && $item && post_param('op') === 'delete') {
        delete_list_item($item['id']);
        flash($knas ? 'De lokale versie is verwijderd. De site toont weer die van knas.nl.' : "{$data[$type['title']]} is verwijderd.");
        admin_redirect("/admin/lists/$list");
        return;
    }
    if ($post) {
        $data = clean_fields($type['fields'], $_POST['f'] ?? []);
        $visible = post_param('visible') === '1';
        $version = (int) post_param('version');
        if ($knas) {
            // Ongewijzigde tekst niet vastleggen: dan komen verbeteringen op knas.nl nog door.
            $html = sanitize_article($data['html']);
            $data['html'] = $html === sanitize_article($knas['contentHtml'] ?? '') ? '' : $html;
            $data['text'] = '';
        }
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
                if ($list === 'news') {
                    local_image_chosen(null, $data);
                }
                flash('Toegevoegd.' . ($visible ? ' Het staat direct op de site.' : ''));
                admin_redirect("/admin/lists/$list");
                return;
            }
            if (update_list_item($item['id'], $data, $visible, $version, $user['id'])) {
                if ($list === 'news') {
                    local_image_chosen($item['data'], $data);
                }
                flash('Opgeslagen.');
                admin_redirect("/admin/lists/$list/{$item['id']}");
                return;
            }
            $errors[] = 'Niet opgeslagen: iemand anders heeft deze regel intussen gewijzigd. Open haar opnieuw.';
        }
    }
    // Wat de tekstverwerker toont: de lokale tekst, en zolang die er niet is die van knas.nl.
    $article = !$knas ? '' : ($data['html'] !== '' ? $data['html'] : ($data['text'] !== '' ? markup_blocks($data['text']) : ($knas['contentHtml'] ?? '')));
    admin_render('list-item', [
        'knas' => $knas, 'article' => sanitize_article($article),
        'title' => $item ? $item['data'][$type['title']] : ($knas ? 'Bericht van knas.nl aanpassen' : "{$type['item']} toevoegen"), 'user' => $user, 'list' => $list,
        'item' => $item, 'data' => $data, 'visible' => $visible, 'version' => $version, 'errors' => $errors,
    ]);
}

/** Invulvelden voor een regel van een lijst. */
function form_fields(array $fields, array $values): void
{
    $uploads = array_column(list_media(), 'title', 'path');
    foreach ($fields as $key => $field) {
        $input = "f[$key]";
        $value = $values[$key] ?? default_value($field);
        if ($field['type'] === 'hidden') {
            echo '<input type="hidden" name="' . e($input) . '" value="' . e($value) . '">';
            continue;
        }
        if ($field['type'] === 'checkbox') {
            echo '<label><input type="checkbox" name="' . e($input) . '" value="1"' . ($value ? ' checked' : '') . '>' . e($field['label']) . '</label>';
            continue;
        }
        echo '<label for="f-' . e($key) . '">' . e($field['label']) . '</label>';
        $attributes = ' id="f-' . e($key) . '" name="' . e($input) . '"';
        if ($field['type'] === 'textarea') {
            $rows = max(3, min(20, substr_count($value, "\n") + 2 + intdiv(strlen($value), 45)));
            // De extra regelovergang voorkomt dat de browser een eerste lege regel van de tekst afhaalt.
            echo "<textarea$attributes rows=\"$rows\">\n" . e($value) . '</textarea>';
        } elseif ($field['type'] === 'select' || $field['type'] === 'image') {
            $options = $field['options'] ?? ['' => '(geen)'];
            if ($field['type'] === 'image') {
                foreach (available_images() as $image) {
                    $options[$image] = $uploads[$image] ?? $image;
                }
            }
            echo "<select$attributes>";
            foreach ($options as $option => $label) {
                echo '<option value="' . e((string) $option) . '"' . ((string) $option === $value ? ' selected' : '') . '>' . e($label) . '</option>';
            }
            echo '</select>';
            if ($field['type'] === 'image' && $value !== '') {
                echo '<img class="thumb" src="' . asset(thumb_path($value)) . '" alt="">';
            }
        } else {
            echo "<input$attributes value=\"" . e($value) . '"' . ($field['type'] === 'date' ? ' type="date"' : '') . '>';
        }
    }
}
