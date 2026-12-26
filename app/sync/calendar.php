<?php
// Haalt Nederlandse wedstrijden op van nahouw.net.
declare(strict_types=1);

const NAHOUW_URL = 'https://www.nahouw.net/tournaments';

function nahouw_text(string $html): string
{
    $text = html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    return trim((string) preg_replace('/[\s\x{00a0}]+/u', ' ', $text));
}

function nahouw_row(string $row): ?array
{
    preg_match_all('~<td([^>]*)>(.*?)</td>~s', $row, $cells, PREG_SET_ORDER);
    if (count($cells) < 7) {
        return null;
    }
    [$name, $weapon, $type, $date, $city, $country, $closing] = $cells;
    if (!preg_match('~href="([^"]+)"~', $name[2], $link)
        || !preg_match('~<span>(.*?)</span>~s', $name[2], $title)
        || !preg_match('~data-value="(\d{4}-\d{2}-\d{2})"~', $date[1], $day)
        || !preg_match('~title="([^"]+)"~', $country[1], $land)
        || !in_array($land[1], ['NED', 'Netherlands'], true)) {
        return null;
    }
    $url = html_entity_decode($link[1], ENT_QUOTES | ENT_HTML5, 'UTF-8');
    if (!preg_match('~^https?://~i', $url)) {
        $url = 'https://www.nahouw.net/' . ltrim($url, '/');
    }
    return array_filter([
        'title' => nahouw_text($title[1]),
        'date' => $day[1],
        'closingDate' => preg_match('~data-value="(\d{4}-\d{2}-\d{2})"~', $closing[1], $c) ? $c[1] : null,
        'city' => nahouw_text($city[2]),
        'weapon' => nahouw_text($weapon[2]),
        'type' => nahouw_text($type[2]),
        'typeLabel' => preg_match('~title="([^"]+)"~', $type[1], $t) ? nahouw_text($t[1]) : null,
        'url' => $url,
    ], fn ($value) => $value !== null);
}

function sync_calendar(): void
{
    $existing = synced_data('calendar')['items'] ?? [];
    sync_log('[nahouw] Kalender ophalen: ' . NAHOUW_URL);
    $html = http_get_ok(NAHOUW_URL, 'KNAS-website-calendar-sync/1.0')['body'];

    preg_match_all('~<tr class="is-(?:even|odd) ot-row">(.*?)</tr>~s', $html, $rows);
    $items = array_values(array_filter(array_map('nahouw_row', $rows[1])));
    usort($items, fn ($a, $b) => strcmp($a['date'], $b['date']));

    // Een lege of veel kortere lijst wijst eerder op een gewijzigde Nahouw-pagina dan op minder wedstrijden.
    if (!$items) {
        throw new RuntimeException('Geen Nederlandse wedstrijden gevonden; bestaande kalender blijft staan.');
    }
    $today = date('Y-m-d');
    $before = count(array_filter($existing, fn ($item) => $item['date'] >= $today));
    $after = count(array_filter($items, fn ($item) => $item['date'] >= $today));
    if ($before >= 8 && $after < $before * 0.75) {
        throw new RuntimeException("Slechts $after toekomstige wedstrijden ontvangen tegenover $before in de bestaande kalender; bestaande kalender blijft staan.");
    }

    write_data('calendar', ['source' => NAHOUW_URL, 'syncedAt' => sync_now(), 'items' => $items]);
    sync_log('[nahouw] ' . count($items) . ' Nederlandse wedstrijden opgeslagen.');
}
