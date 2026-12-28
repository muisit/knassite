<?php
// Lijsten die in het beheer worden bijgehouden: clubs, eigen nieuws en handmatige wedstrijden.
declare(strict_types=1);

require_once APP_DIR . '/db.php';
require_once APP_DIR . '/blocks.php';

const LIST_NAMES = ['clubs', 'news', 'tournaments'];
const WEAPON_CODES = ['SaFlEp' => 'Sabel, floret en degen', 'SaFl' => 'Sabel en floret', 'FlEp' => 'Floret en degen', 'Fl' => 'Floret', 'Ep' => 'Degen', 'Sa' => 'Sabel'];
const TOURNAMENT_TYPES = ['Nat.' => 'Nationaal', 'Int.' => 'Internationaal', 'Rec.' => 'Recreatief', 'Rec.Int.' => 'Recreatief, internationaal', 'FIE' => 'FIE'];

/** Per lijst: de namen voor het beheer en de velden van één regel. */
function list_types(): array
{
    static $types = null;
    if ($types !== null) {
        return $types;
    }
    $hidden = fn (string $label) => ['type' => 'hidden', 'label' => $label];
    $date = fn (string $label, bool $required = false) => ['type' => 'date', 'label' => $label, 'required' => $required];
    $url = fn (string $label, bool $required = false) => text_field($label, $required) + ['pattern' => '~^(https?://\S+)?$~D'];
    $coordinate = fn (string $label) => text_field($label) + ['pattern' => '~^(-?\d{1,3}(\.\d+)?)?$~D'];
    return $types = [
        'clubs' => ['label' => 'Clubs', 'item' => 'Club', 'title' => 'name', 'fields' => [
            'name' => text_field('Naam', true),
            'address' => text_field('Adres van de trainingslocatie (straat, nummer, postcode, plaats)', true),
            'phone' => text_field('Telefoon'),
            'email' => text_field('E-mailadres') + ['pattern' => '~^([^\s@]+@[^\s@]+\.[^\s@]+)?$~D'],
            'website' => $url('Website (http:// of https://)'),
            'wheelchair' => check_field('Biedt rolstoelschermen aan'),
            'lat' => $coordinate('Breedtegraad (leeg: opzoeken bij het adres)'),
            'lng' => $coordinate('Lengtegraad (leeg: opzoeken bij het adres)'),
        ]],
        'news' => ['label' => 'Eigen nieuws', 'item' => 'Bericht', 'title' => 'title', 'fields' => [
            'ref' => $hidden('Kenmerk'),
            'title' => text_field('Titel', true),
            'date' => $date('Datum', true),
            'time' => $hidden('Tijd'),
            'category' => text_field('Onderwerp', true),
            'summary' => area_field('Samenvatting', true),
            'text' => area_field('Tekst (leeg: alleen de samenvatting)'),
            'image' => image_field('Foto'),
            'author' => text_field('Auteur'),
            'source_url' => $url('Adres van de bron'),
        ]],
        'tournaments' => ['label' => 'Wedstrijden', 'item' => 'Wedstrijd', 'title' => 'title', 'fields' => [
            'title' => text_field('Naam', true),
            'date' => $date('Datum', true),
            'closing_date' => $date('Inschrijven tot en met'),
            'city' => text_field('Plaats', true),
            'weapon' => select_field('Wapen', WEAPON_CODES),
            'type' => select_field('Soort', TOURNAMENT_TYPES),
            'url' => $url('Adres van de wedstrijd (op Nahouw)', true),
        ]],
    ];
}

/**
 * De zichtbare regels van een lijst. Valt de database uit, dan is de lijst leeg en werkt de rest van de
 * pagina door.
 * @return list<array<string,mixed>>
 */
function list_entries(string $list): array
{
    static $cache = [];
    if (!isset($cache[$list])) {
        try {
            $query = db()->prepare('SELECT id, data FROM list_items WHERE list = ? AND visible = 1 ORDER BY id');
            $query->execute([$list]);
            $cache[$list] = array_map(fn ($row) => ['id' => $row['id']] + decode_item($list, $row['data']), $query->fetchAll());
        } catch (Throwable $error) {
            error_log("Lijst $list: $error");
            $cache[$list] = [];
        }
    }
    return $cache[$list];
}

function decode_item(string $list, string $json): array
{
    return complete_fields(list_types()[$list]['fields'], json_decode($json, true, 8, JSON_THROW_ON_ERROR));
}

function encode_item(array $data): string
{
    return json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
}

/** Voor de migratie. Staat er al iets in de lijst, dan gebeurt er niets. */
function import_list(string $list): void
{
    $query = db()->prepare('SELECT 1 FROM list_items WHERE list = ? LIMIT 1');
    $query->execute([$list]);
    if ($query->fetchColumn()) {
        return;
    }
    $insert = db()->prepare('INSERT INTO list_items (list, data) VALUES (?, ?)');
    foreach (json_decode((string) file_get_contents(APP_DIR . "/migrations/content/lists/$list.json"), true, 8, JSON_THROW_ON_ERROR) as $item) {
        $insert->execute([$list, encode_item(complete_fields(list_types()[$list]['fields'], $item))]);
    }
}

/** @return list<array<string,mixed>> Alle regels, ook de verborgen, voor het beheer. */
function admin_list_items(string $list): array
{
    $query = db()->prepare('SELECT * FROM list_items WHERE list = ?');
    $query->execute([$list]);
    return array_map(fn ($row) => ['data' => decode_item($list, $row['data'])] + $row, $query->fetchAll());
}

function find_list_item(string $list, int $id): ?array
{
    $query = db()->prepare('SELECT * FROM list_items WHERE list = ? AND id = ?');
    $query->execute([$list, $id]);
    $row = $query->fetch();
    return $row ? ['data' => decode_item($list, $row['data'])] + $row : null;
}

function create_list_item(string $list, array $data, bool $visible, int $by): int
{
    db()->prepare('INSERT INTO list_items (list, data, visible, updated_by) VALUES (?, ?, ?, ?)')
        ->execute([$list, encode_item($data), (int) $visible, $by]);
    return (int) db()->lastInsertId();
}

/** @return bool False als iemand anders de regel intussen wijzigde. */
function update_list_item(int $id, array $data, bool $visible, int $version, int $by): bool
{
    $update = db()->prepare('UPDATE list_items SET data = ?, visible = ?, version = version + 1, updated_at = UTC_TIMESTAMP(), updated_by = ?
        WHERE id = ? AND version = ?');
    $update->execute([encode_item($data), (int) $visible, $by, $id, $version]);
    return $update->rowCount() === 1;
}

function delete_list_item(int $id): void
{
    db()->prepare('DELETE FROM list_items WHERE id = ?')->execute([$id]);
}

/**
 * Zoekt de coördinaten van een adres op bij PDOK. PDOK zoekt ruim en geeft bijna altijd iets terug,
 * dus alleen een treffer met dezelfde postcode en hetzelfde huisnummer telt.
 * @return ?array{string,string} Breedte- en lengtegraad.
 */
function geocode(string $address): ?array
{
    if (!preg_match('~(\d+)(?:\s*-?\s*[a-z]{1,2})?[\s,]+(\d{4})\s?([a-z]{2})\b~i', $address, $m)) {
        return null;
    }
    [, $number, $digits, $letters] = $m;
    $postcode = $digits . strtoupper($letters);
    $url = 'https://api.pdok.nl/bzk/locatieserver/search/v3_1/free?' . http_build_query(['q' => "$postcode $number", 'fq' => 'type:adres', 'rows' => 1, 'fl' => 'centroide_ll,postcode,huisnummer']);
    $json = @file_get_contents($url, false, stream_context_create(['http' => ['timeout' => 4]]));
    $found = $json === false ? null : json_decode($json, true)['response']['docs'][0] ?? null;
    if (($found['postcode'] ?? '') !== $postcode || (string) ($found['huisnummer'] ?? '') !== $number) {
        return null;
    }
    return preg_match('~^POINT\((-?[\d.]+) (-?[\d.]+)\)$~', $found['centroide_ll'] ?? '', $point) ? [$point[2], $point[1]] : null;
}

/** Staat dit eigen bericht nu ook in het nieuws van knas.nl? Dan toont de site die versie. */
function replaced_by_synced(string $list, array $data): bool
{
    static $ids = null;
    if ($list !== 'news' || $data['ref'] === '') {
        return false;
    }
    $ids ??= array_flip(array_column(synced_data('news')['items'] ?? [], 'id'));
    return isset($ids[$data['ref']]);
}

/** @return list<array{path:string,title:string}> Regels die een geüpload bestand gebruiken. */
function list_usage(string $file): array
{
    $query = db()->prepare('SELECT id, list, data FROM list_items WHERE INSTR(data, ?) > 0');
    $query->execute([$file]);
    return array_map(function ($row) {
        $type = list_types()[$row['list']];
        $data = decode_item($row['list'], $row['data']);
        return ['path' => "/admin/lists/{$row['list']}/{$row['id']}", 'title' => "{$type['item']}: {$data[$type['title']]}"];
    }, $query->fetchAll());
}
