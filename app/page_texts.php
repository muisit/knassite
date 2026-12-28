<?php
// Pagina's met een eigen sjabloon (filters, kaart, automatische inhoud) die hun vaste teksten uit de
// database halen. Valt de database uit, dan blijft de pagina werken met alleen korte koppen.
declare(strict_types=1);

require_once APP_DIR . '/pages.php';

const TEXT_PAGES = ['home', 'nieuws', 'wedstrijden', 'verenigingen'];

/** Het hoognodige voor als de database niet bereikbaar is; bewust geen kopie van de inhoud. */
function fallback_page(string $page): array
{
    $header = fn (string $title) => [['type' => 'header', 'style' => 'plain', 'crumb' => $title, 'title' => $title]];
    $home = [['label' => 'Home', 'href' => '/']];
    [$crumbs, $blocks] = match ($page) {
        'home' => [[], [
            ['type' => 'hero', 'title' => 'KNAS'],
            ['type' => 'home_news', 'title' => 'Nieuws', 'button' => 'Alle nieuws'],
            ['type' => 'home_events', 'title' => 'Wedstrijden', 'button' => 'Kalender'],
        ]],
        'nieuws' => [$home, $header('Nieuws')],
        'verenigingen' => [$home, $header('Vind een club')],
        'wedstrijden' => [$home, [['type' => 'calendar_header', 'title' => 'Wedstrijdkalender', 'nk_title' => 'Nederlandse kampioenschappen']]],
    };
    return complete_page(['crumbs' => $crumbs, 'blocks' => $blocks]);
}

/** @return array<string,array<string,mixed>> De blokken van de pagina op soort. */
function blocks_by_type(array $data): array
{
    $blocks = [];
    foreach (complete_page($data)['blocks'] as $i => $block) {
        $blocks[$block['type']] = $block + ['_at' => "blocks.$i", '_position' => $i];
    }
    return $blocks;
}
