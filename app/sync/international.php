<?php
// Haalt de actuele PDF met internationale aanmeldingen van knas.nl.
declare(strict_types=1);

const ENTRIES_PAGE = 'https://www.knas.nl/wereldbekerinschrijvingen';
const ENTRIES_FILE = PUBLIC_DIR . '/docs/topsport/internationale-aanmeldingen-actueel.pdf';

function sync_international(): void
{
    $agent = 'KNAS-website-international-entries-sync/1.0 (+https://www.knas.nl)';
    sync_log('[aanmeldingen] Pagina ophalen: ' . ENTRIES_PAGE);
    $html = http_get_ok(ENTRIES_PAGE, $agent)['body'];
    if (!preg_match('~href=["\']([^"\']*Aanmeldingen[^"\']+\.pdf(?:\?[^"\']*)?)["\']~i', $html, $m)) {
        throw new RuntimeException('Geen actuele Aanmeldingen-PDF gevonden op de KNAS-pagina.');
    }
    $url = str_replace(' ', '%20', html_entity_decode($m[1], ENT_QUOTES | ENT_HTML5, 'UTF-8'));
    if (!preg_match('~^https?://~i', $url)) {
        $url = 'https://www.knas.nl/' . ltrim($url, '/');
    }

    $pdf = http_get_ok($url, $agent)['body'];
    if (!str_starts_with($pdf, '%PDF')) {
        throw new RuntimeException('Download is geen PDF.');
    }
    // Alleen als het bestand echt verandert, telt het als bijgewerkt.
    $previous = synced_data('international');
    $unchanged = is_file(ENTRIES_FILE) && hash_file('sha256', ENTRIES_FILE) === hash('sha256', $pdf);
    if (!$unchanged) {
        write_atomic(ENTRIES_FILE, $pdf);
    }
    write_data('international', ['sourceUrl' => $url, 'syncedAt' => $unchanged ? ($previous['syncedAt'] ?? sync_now()) : sync_now()]);
    sync_log('[aanmeldingen] ' . ($unchanged ? 'PDF ongewijzigd.' : "Nieuwe PDF opgeslagen van $url"));
}
