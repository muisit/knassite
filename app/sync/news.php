<?php
// Synchroniseert nieuws van knas.nl (RSS en tracker) en downloadt de afbeeldingen.
declare(strict_types=1);

const KNAS_URL = 'https://www.knas.nl';
const FEED_URL = KNAS_URL . '/taxonomy/term/16/feed';
const TRACKER_URL = KNAS_URL . '/tracker';
const TRACKER_AGENT = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 Chrome/131.0.0.0 Safari/537.36';
const FEED_AGENT = 'KNAS-website-news-sync/1.0 (+https://www.knas.nl)';
const MAX_ITEMS = 60;
const IMAGE_DIR = PUBLIC_DIR . '/uploads/news';
const MAX_IMAGE_WIDTH = 1600;
const NEWS_IMAGE_TYPES = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/gif' => 'gif', 'image/webp' => 'webp'];
const TAG_MAP = [
    'p' => 'p', 'br' => 'br', 'strong' => 'strong', 'b' => 'strong', 'em' => 'em', 'i' => 'em',
    'ul' => 'ul', 'ol' => 'ol', 'li' => 'li', 'blockquote' => 'blockquote', 'a' => 'a', 'img' => 'img', 'hr' => 'hr',
    'h1' => 'h3', 'h2' => 'h3', 'h3' => 'h3', 'h4' => 'h4', 'h5' => 'h4', 'h6' => 'h4',
    'table' => 'table', 'thead' => 'thead', 'tbody' => 'tbody', 'tr' => 'tr', 'th' => 'th', 'td' => 'td',
];
const VOID_TAGS = ['br', 'img', 'hr'];

// --- Tekst -------------------------------------------------------------------

/** preg_replace die bij ongeldige invoer een fout geeft in plaats van stilzwijgend null. */
function rx(string $pattern, string|callable $replace, string $subject): string
{
    $result = is_string($replace)
        ? preg_replace($pattern, $replace, $subject)
        : preg_replace_callback($pattern, $replace, $subject);
    if ($result === null) {
        throw new RuntimeException('Tekst kon niet verwerkt worden: ' . preg_last_error_msg());
    }
    return $result;
}

function decode_entities(string $text): string
{
    // Zachte afbreekstreepjes weglaten.
    return html_entity_decode(str_replace('&shy;', '', $text), ENT_QUOTES | ENT_HTML5, 'UTF-8');
}

function escape_html(string $text): string
{
    return htmlspecialchars($text, ENT_COMPAT | ENT_SUBSTITUTE, 'UTF-8');
}

function text_length(string $text): int
{
    return (int) preg_match_all('/./us', $text);
}

function text_slice(string $text, int $length): string
{
    return preg_match('/^.{0,' . $length . '}/us', $text, $m) ? $m[0] : '';
}

function plain_text(string $html): string
{
    $html = rx('~</?(?:br|p|div|h\d|li|ul|ol|tr|td|th|table|blockquote)\b[^>]*>~i', ' ', $html);
    return trim(rx('/[\s\x{00a0}]+/u', ' ', decode_entities(rx('~<[^>]+>~', '', $html))));
}

function get_attr(string $attrs, string $name): ?string
{
    if (!preg_match('~(?:^|\s)' . $name . '\s*=\s*(?|"([^"]*)"|\'([^\']*)\'|([^\s>]+))~i', $attrs, $m)) {
        return null;
    }
    return trim(decode_entities($m[1]));
}

/** Alleen http(s)- en mailto-adressen; relatieve adressen worden op knas.nl opgelost. */
function resolve_url(?string $raw): ?string
{
    if ($raw === null || $raw === '') {
        return null;
    }
    $raw = str_replace(' ', '%20', trim((string) preg_replace('/[\x00-\x1f]+/', '', $raw)));
    if (preg_match('~^([a-z][a-z0-9+.-]*):~i', $raw, $m)) {
        return in_array(strtolower($m[1]), ['http', 'https', 'mailto'], true) ? $raw : null;
    }
    if (str_starts_with($raw, '//')) {
        return "https:$raw";
    }
    return KNAS_URL . '/' . ltrim($raw, '/');
}

/** YouTube-embed wordt een gewone kijklink. */
function watch_url(string $src): string
{
    $parts = parse_url($src);
    if (preg_match('/youtube/i', $parts['host'] ?? '') && preg_match('~^/embed/([^/?#]+)~', $parts['path'] ?? '', $m)) {
        return 'https://www.youtube.com/watch?v=' . rawurlencode($m[1]);
    }
    return $src;
}

// --- Afbeeldingen ------------------------------------------------------------

/** Verkleint en draait een foto recht, als de gd-extensie aanwezig is. */
function optimize_image(string $data, string $ext): array
{
    if (!function_exists('imagecreatefromstring') || $ext === 'gif') {
        return [$data, $ext];
    }
    $size = @getimagesizefromstring($data);
    if (!$size || $size[0] * $size[1] > 40_000_000) {
        return [$data, $ext];
    }
    $image = @imagecreatefromstring($data);
    if (!$image) {
        return [$data, $ext];
    }
    if ($ext === 'jpg' && function_exists('exif_read_data')) {
        $orientation = @exif_read_data('data://image/jpeg;base64,' . base64_encode($data))['Orientation'] ?? 1;
        $angle = [3 => 180, 6 => -90, 8 => 90][$orientation] ?? 0;
        if ($angle) {
            $image = imagerotate($image, $angle, 0);
        }
    }
    if (imagesx($image) > MAX_IMAGE_WIDTH) {
        $image = imagescale($image, MAX_IMAGE_WIDTH);
    }
    ob_start();
    if ($ext === 'png') {
        imagesavealpha($image, true);
        imagepng($image, null, 9);
    } else {
        imagejpeg($image, null, 80);
        $ext = 'jpg';
    }
    return [(string) ob_get_clean(), $ext];
}

/** Geeft het pad relatief aan public/ terug. */
function download_image(string $url, int $nodeId): string
{
    $base = pathinfo(rawurldecode((string) parse_url($url, PHP_URL_PATH)), PATHINFO_FILENAME);
    $safe = substr(trim((string) preg_replace('/[^a-z0-9]+/', '-', strtolower($base)), '-'), 0, 60) ?: 'afbeelding';

    foreach (glob(IMAGE_DIR . "/$nodeId-$safe.*") ?: [] as $existing) {
        if (!str_ends_with($existing, '.tmp')) {
            return 'uploads/news/' . basename($existing);
        }
    }

    $response = http_get_ok($url, FEED_AGENT);
    $type = strtolower(trim(explode(';', $response['type'])[0]));
    $ext = NEWS_IMAGE_TYPES[$type] ?? null;
    if (!$ext) {
        throw new RuntimeException('geen ondersteund afbeeldingstype (' . ($type ?: 'onbekend') . ')');
    }
    [$data, $ext] = optimize_image($response['body'], $ext);
    write_atomic(IMAGE_DIR . "/$nodeId-$safe.$ext", $data);
    return "uploads/news/$nodeId-$safe.$ext";
}

/**
 * Berichten waarvoor in het beheer of automatisch een andere foto is vastgelegd. Hun eigen voorste foto
 * hoeft dan niet meer opgehaald te worden.
 *
 * @return array<string,true> Op id van het bericht.
 */
function linked_news(): array
{
    static $ids = null;
    if ($ids === null) {
        try {
            require_once APP_DIR . '/news_photos.php';
            $ids = array_fill_keys(array_keys(news_photo_links()), true);
        } catch (Throwable $error) {
            sync_warn("[knas-nieuws] Vastgelegde foto's niet gelezen ({$error->getMessage()}).");
            $ids = [];
        }
    }
    return $ids;
}

/** @return array<string,string> Per bericht het adres van de voorste foto zoals die eerder is gezien. */
function known_covers(): array
{
    static $covers = null;
    return $covers ??= array_column(synced_data('news')['items'] ?? [], 'coverSource', 'id');
}

// --- HTML opschonen ----------------------------------------------------------

/**
 * Bouwt de HTML opnieuw op uit een whitelist van tags en attributen; alle tekst wordt ge-escaped,
 * zodat er geen onveilige markup van de bron in de site terechtkomt.
 *
 * Met $skipCover wordt de voorste foto niet opgehaald: die met adres $cover, of anders de eerste.
 */
function sanitize_body(string $raw, int $nodeId, bool $skipCover = false, ?string $cover = null): array
{
    $html = rx('~<!--.*?-->~s', '', $raw);
    $html = rx('~<(script|style|noscript|object|embed|form|svg)\b.*?</\1\s*>~is', '', $html);

    $videos = [];
    $html = rx('~<iframe\b([^>]*)>.*?</iframe\s*>~is', function ($m) use (&$videos) {
        $src = resolve_url(get_attr($m[1], 'src'));
        if ($src && preg_match('~youtube\.com|youtu\.be|vimeo\.com~i', $src)) {
            $videos[] = watch_url($src);
        }
        return '';
    }, $html);

    $out = [];
    $stack = [];
    $images = [];
    $attachments = [];
    $skipped = null;
    $coverSource = null;
    $pushText = function (string $text) use (&$out): void {
        $clean = rx('/[\s\x{00a0}]+/u', ' ', decode_entities($text));
        if ($clean !== '') {
            $out[] = escape_html($clean);
        }
    };

    preg_match_all('~<(/?)([a-zA-Z][a-zA-Z0-9]*)\b([^>]*)>~', $html, $tokens, PREG_SET_ORDER | PREG_OFFSET_CAPTURE);
    $last = 0;
    foreach ($tokens as $token) {
        $pushText(substr($html, $last, $token[0][1] - $last));
        $last = $token[0][1] + strlen($token[0][0]);

        $closing = $token[1][0] === '/';
        $tag = TAG_MAP[strtolower($token[2][0])] ?? null;
        $attrs = $token[3][0];
        if ($tag === null) {
            continue;
        }

        if ($closing) {
            $open = array_keys($stack, $tag, true);
            if (!$open) {
                continue;
            }
            $index = end($open);
            while (count($stack) > $index) {
                $out[] = '</' . array_pop($stack) . '>';
            }
            continue;
        }

        if ($tag === 'img') {
            $src = resolve_url(get_attr($attrs, 'src'));
            if (!$src || str_starts_with($src, 'mailto:')) {
                continue;
            }
            if ($skipCover && ($cover === null ? $skipped === null : $src === $cover)) {
                $skipped = $src;
                continue;
            }
            try {
                $local = download_image($src, $nodeId);
                $coverSource ??= $src;
                $images[] = $local;
                $out[] = '<img src="' . escape_html($local) . '" alt="' . escape_html(get_attr($attrs, 'alt') ?? '') . '" loading="lazy">';
            } catch (Throwable $error) {
                sync_warn("  ! afbeelding overgeslagen ($src): {$error->getMessage()}");
            }
            continue;
        }

        if (in_array($tag, VOID_TAGS, true)) {
            $out[] = "<$tag>";
            continue;
        }

        if ($tag === 'a') {
            $href = resolve_url(get_attr($attrs, 'href'));
            if (!$href) {
                continue;
            }
            if (preg_match('~\.(pdf|docx?|xlsx?|pptx?|zip|csv)$~i', (string) parse_url($href, PHP_URL_PATH))) {
                $attachments[] = $href;
            }
            $stack[] = 'a';
            $out[] = '<a href="' . escape_html($href) . '" target="_blank" rel="noopener noreferrer">';
            continue;
        }

        if ($tag === 'td' || $tag === 'th') {
            $colspan = (int) get_attr($attrs, 'colspan');
            $stack[] = $tag;
            $out[] = "<$tag" . ($colspan > 1 && $colspan < 20 ? " colspan=\"$colspan\"" : '') . '>';
            continue;
        }

        // Een nieuwe <p> sluit een nog openstaande <p>.
        if ($tag === 'p' && in_array('p', $stack, true)) {
            while ($stack && end($stack) !== 'p') {
                $out[] = '</' . array_pop($stack) . '>';
            }
            $out[] = '</' . array_pop($stack) . '>';
        }
        $stack[] = $tag;
        $out[] = "<$tag>";
    }
    $pushText(substr($html, $last));
    while ($stack) {
        $out[] = '</' . array_pop($stack) . '>';
    }

    $result = implode('', $out);
    foreach ($videos as $video) {
        $result .= '<p><a href="' . escape_html($video) . '" target="_blank" rel="noopener noreferrer">Bekijk de video</a></p>';
    }
    return [
        'html' => $result, 'images' => $images, 'attachments' => array_values(array_unique($attachments)),
        'skipped' => $skipped, 'coverSource' => $coverSource,
    ];
}

/** Zet regels met "•" om naar echte lijsten; de regel ervoor wordt een tussenkop. */
function structure_bullets(string $html): string
{
    return rx('~<p>(.*?)</p>~s', function ($m) {
        $lines = array_values(array_filter(array_map('trim', explode('<br>', $m[1])), fn ($line) => $line !== ''));
        if (!array_filter($lines, fn ($line) => str_starts_with($line, '•'))) {
            return $m[0];
        }
        $parts = '';
        $list = '';
        foreach ($lines as $i => $line) {
            if (str_starts_with($line, '•')) {
                $list .= '<li>' . rx('/^•\s*/u', '', $line) . '</li>';
                continue;
            }
            if ($list !== '') {
                $parts .= "<ul>$list</ul>";
                $list = '';
            }
            $tag = str_starts_with($lines[$i + 1] ?? '', '•') ? 'h4' : 'p';
            $parts .= "<$tag>$line</$tag>";
        }
        return $parts . ($list !== '' ? "<ul>$list</ul>" : '');
    }, $html);
}

function tidy_html(string $html, string $title): string
{
    $result = structure_bullets($html);
    foreach ([
        '~<p>\s*(?:<br>\s*)*</p>~u' => '',
        '~(?:<br>\s*){3,}~u' => '<br><br>',
        '~<p>\s*<br>~u' => '<p>',
        '~<br>\s*</p>~u' => '</p>',
        '~<(strong|em)>\s*</\1>~u' => '',
        '~<(p|h3|h4|li|td|th|blockquote)>\s+~u' => '<$1>',
        '~\s+</(p|h3|h4|li|td|th|blockquote)>~u' => '</$1>',
        '~>\s+<(/?)(p|h3|h4|ul|ol|li|table|thead|tbody|tr|blockquote|hr)\b~u' => '><$1$2',
    ] as $pattern => $replace) {
        $result = rx($pattern, $replace, $result);
    }
    // Veel berichten herhalen de titel als eerste alinea.
    if (preg_match('~^<p>(.*?)</p>~s', $result, $first) && lower(plain_text($first[1])) === lower($title)) {
        $result = substr($result, strlen($first[0]));
    }
    return trim($result);
}

function make_summary(string $html, string $title): string
{
    $prose = plain_text(rx('~<(ul|ol|table)>.*?</\1>~s', ' ', rx('~<h4>.*?</h4>~s', ' ', $html)));
    $headings = substr_count($html, '<h4>');
    $text = $prose !== '' ? $prose : ($headings
        ? "Resultaten van Nederlandse schermers op $headings " . ($headings === 1 ? 'wedstrijd' : 'wedstrijden') . '.'
        : '');
    $base = $text !== '' && lower($text) !== lower($title) ? $text : $title;
    if (text_length($base) <= 200) {
        return $base;
    }
    $cut = text_slice($base, 200);
    $space = strrpos($cut, ' ');
    if ($space !== false && text_length(substr($cut, 0, $space)) > 120) {
        $cut = substr($cut, 0, $space);
    }
    return rx('/[\s,.;:–-]+$/u', '', $cut) . '…';
}

// --- Bronnen -----------------------------------------------------------------

function iso_date(?int $timestamp): string
{
    return gmdate('Y-m-d\TH:i:s.000\Z', $timestamp ?: time());
}

/** Datum van een berichtpagina, bijvoorbeeld "Monday, June 15, 2026". */
function tracker_date(string $html): ?int
{
    if (!preg_match('~views-field-created.*?<span class="field-content">([^<]+)</span>~is', $html, $value)
        || !preg_match('~(?:[A-Za-z]+,\s+)?([A-Za-z]+)\s+(\d{1,2}),\s+(\d{4})~', $value[1], $m)) {
        return null;
    }
    return strtotime("{$m[2]} {$m[1]} {$m[3]} 12:00 UTC") ?: null;
}

function tag_content(string $xml, string $tag): string
{
    if (!preg_match("~<$tag\b[^>]*>(.*?)</$tag>~is", $xml, $m)) {
        return '';
    }
    return preg_replace('~^<!\[CDATA\[(.*)\]\]>$~s', '$1', $m[1]) ?? $m[1];
}

/** Scheidt de tekst van de taxonomievelden (rubriek, doelgroep). */
function split_fields(string $html): array
{
    preg_match_all('~<div class="field field-name-([\w-]+)[^"]*"~', $html, $starts, PREG_SET_ORDER | PREG_OFFSET_CAPTURE);
    if (!$starts) {
        return [$html, []];
    }
    $body = '';
    $terms = [];
    foreach ($starts as $i => $start) {
        $end = $starts[$i + 1][0][1] ?? strlen($html);
        $field = substr($html, $start[0][1], $end - $start[0][1]);
        $name = $start[1][0];
        if (!str_starts_with($name, 'taxonomy')) {
            $body .= $field;
            continue;
        }
        preg_match_all('~<a [^>]*>([^<]+)</a>~', $field, $links);
        $terms[$name] = array_map(fn ($t) => trim(decode_entities($t)), $links[1]);
    }
    return [$body, $terms];
}

function parse_article(string $title, int $nodeId, ?int $published, string $author, string $description): ?array
{
    [$body, $terms] = split_fields(decode_entities($description));
    if (trim($body) === '') {
        return null;
    }
    $id = "news-$nodeId";
    $linked = isset(linked_news()[$id]);
    $clean = sanitize_body($body, $nodeId, $linked, known_covers()[$id] ?? null);
    $content = tidy_html($clean['html'], $title);

    // Is de voorste foto overgeslagen, dan is de eerstvolgende een gewone foto in de tekst.
    $cover = $clean['skipped'] === null ? ($clean['images'][0] ?? null) : null;
    if ($cover) {
        // De eerste afbeelding wordt de coverfoto en hoeft niet nogmaals in de tekst.
        $content = preg_replace('~<img src="' . preg_quote($cover, '~') . '"[^>]*>~', '', $content, 1);
        $content = trim(rx('~<p>\s*</p>~u', '', $content));
    }

    $rubriek = $terms['taxonomy-vocabulary-6'] ?? [];
    $doelgroep = $terms['taxonomy-vocabulary-1'] ?? [];
    $category = $rubriek[0] ?? (preg_match('/^NKE\b/i', $title) ? 'NK Equipe' : ($doelgroep[0] ?? 'Nieuws'));

    return array_filter([
        'id' => $id,
        'nodeId' => $nodeId,
        'title' => $title,
        'dateISO' => iso_date($published),
        'category' => $category,
        'tags' => array_values(array_diff(array_unique([...$rubriek, ...$doelgroep]), [$category])),
        'author' => $author !== '' ? $author : null,
        'summary' => make_summary($content, $title),
        'contentHtml' => $content,
        'image' => $cover,
        'hasOwnImage' => $cover !== null,
        // Heeft het bericht op knas.nl een eigen foto, ook als die hier vervangen is?
        'replacedImage' => $clean['skipped'] !== null ? true : null,
        'coverSource' => $clean['skipped'] ?? ($cover ? $clean['coverSource'] : null),
        'attachments' => array_map(fn ($url) => [
            'title' => rawurldecode(basename((string) parse_url($url, PHP_URL_PATH))),
            'url' => $url,
        ], $clean['attachments']),
        'sourceUrl' => KNAS_URL . "/node/$nodeId",
    ], fn ($value) => $value !== null);
}

function parse_feed_item(string $xml): ?array
{
    $title = trim(rx('/\s+/u', ' ', decode_entities(tag_content($xml, 'title'))));
    $link = trim(decode_entities(tag_content($xml, 'link')));
    $guid = decode_entities(tag_content($xml, 'guid'));
    $nodeId = preg_match('~/node/(\d+)~', $link, $m) || preg_match('~^(\d+)~', $guid, $m) ? (int) $m[1] : 0;
    if ($title === '' || !$nodeId) {
        return null;
    }
    return parse_article(
        $title,
        $nodeId,
        strtotime(tag_content($xml, 'pubDate')) ?: null,
        trim(decode_entities(tag_content($xml, 'dc:creator'))),
        decode_entities(tag_content($xml, 'description')),
    );
}

/** De nieuwste berichten volgens de tracker: nodeId => titel. */
function tracker_entries(): array
{
    $entries = [];
    for ($page = 0; count($entries) < MAX_ITEMS; $page++) {
        $html = http_get_ok(TRACKER_URL . ($page ? "?page=$page" : ''), TRACKER_AGENT)['body'];
        if (!preg_match('~<table\b(?=[^>]*\bclass\s*=\s*["\'][^"\']*\bviews-table\b[^"\']*["\'])[^>]*>.*?</table>~is', $html, $table)) {
            throw new RuntimeException('Tabel met recente KNAS-berichten niet gevonden.');
        }
        $before = count($entries);
        preg_match_all('~<a\b([^>]*)>(.*?)</a>~is', $table[0], $links, PREG_SET_ORDER);
        foreach ($links as [, $attrs, $title]) {
            $url = resolve_url(get_attr($attrs, 'href'));
            if ($url && preg_match('~^https://www\.knas\.nl/node/(\d+)/?(?:[?#].*)?$~', $url, $m) && count($entries) < MAX_ITEMS) {
                $entries[(int) $m[1]] ??= plain_text($title);
            }
        }
        if (count($entries) === $before) {
            break;
        }
    }
    if (!$entries) {
        throw new RuntimeException('Geen recente KNAS-berichten gevonden in de tracker.');
    }
    return $entries;
}

function parse_tracker_entry(int $nodeId, string $fallbackTitle): ?array
{
    $response = http_get(KNAS_URL . "/node/$nodeId", TRACKER_AGENT);
    if ($response['status'] === 404) {
        return null;
    }
    if ($response['status'] !== 200) {
        throw new RuntimeException("HTTP {$response['status']}");
    }
    $html = $response['body'];
    if (!preg_match('~<article\b(?=[^>]*\bid="node-' . $nodeId . '")[^>]*>.*?</article>~is', $html, $article)) {
        throw new RuntimeException('artikelmarkup ontbreekt');
    }
    $title = preg_match('~<title[^>]*>(.*?)</title>~is', $html, $m) ? $m[1] : $fallbackTitle;
    $title = trim((string) preg_replace('~\s*\|\s*KNAS\s*$~i', '', decode_entities($title)));
    $author = preg_match('~views-field-name.*?<span class="username">([^<]+)</span>~is', $html, $m) ? trim(decode_entities($m[1])) : '';

    $content = preg_split('~<div id="book-navigation-~i', $article[0])[0];
    $content = preg_split('~<footer\b(?=[^>]*\bclass\s*=\s*["\'][^"\']*\blink-wrapper\b)[^>]*>~i', $content)[0];

    return parse_article($title, $nodeId, tracker_date($html), $author, $content);
}

// --- Synchronisatie ----------------------------------------------------------

function sync_news(): void
{
    $data = synced_data('news');
    $existing = array_column($data['items'] ?? [], null, 'id');

    sync_log('[knas-nieuws] Feed ophalen: ' . FEED_URL);
    $xml = null;
    try {
        $xml = http_get_ok(FEED_URL, FEED_AGENT)['body'];
    } catch (Throwable $error) {
        sync_warn("[knas-nieuws] Feed niet bereikbaar ({$error->getMessage()}).");
    }

    $fresh = [];
    preg_match_all('~<item>(.*?)</item>~s', (string) $xml, $items);
    foreach ($items[1] as $itemXml) {
        try {
            if ($item = parse_feed_item($itemXml)) {
                $fresh[$item['id']] = $item;
            }
        } catch (Throwable $error) {
            sync_warn("[knas-nieuws] Bericht overgeslagen: {$error->getMessage()}");
        }
    }

    $entries = null;
    try {
        $entries = tracker_entries();
    } catch (Throwable $error) {
        sync_warn("[knas-nieuws] KNAS-tracker niet volledig bereikbaar ({$error->getMessage()}).");
    }

    if ($entries === null && $xml === null) {
        throw new RuntimeException('Geen enkele bron bereikbaar; bestaande berichten blijven staan.');
    }

    if ($entries !== null) {
        $result = [];
        foreach ($entries as $nodeId => $title) {
            $id = "news-$nodeId";
            try {
                $item = parse_tracker_entry($nodeId, $title);
            } catch (Throwable $error) {
                sync_warn("[knas-nieuws] Bericht $nodeId niet bijgewerkt ({$error->getMessage()}).");
                $item = $fresh[$id] ?? $existing[$id] ?? null;
            }
            if ($item) {
                $result[$id] = $item;
            }
        }
    } else {
        // Zonder tracker niets verwijderen: alleen bekende berichten bijwerken.
        $result = $existing ? array_replace($existing, array_intersect_key($fresh, $existing)) : $fresh;
    }

    if (!$result) {
        throw new RuntimeException('Geen berichten gevonden; bestaande berichten blijven staan.');
    }
    $new = array_diff_key($result, $existing);
    $result = array_values($result);
    usort($result, fn ($a, $b) => strcmp($b['dateISO'], $a['dateISO']));
    $result = array_slice($result, 0, MAX_ITEMS);
    // Pas na het afkappen: ook wat niet meer bij de nieuwste hoort, is verdwenen.
    $gone = array_keys(array_diff_key($existing, array_column($result, null, 'id')));
    $removed = count($gone);

    write_data('news', ['source' => FEED_URL, 'syncedAt' => sync_now(), 'items' => $result]);

    sync_log(sprintf('[knas-nieuws] %d nieuw, %d verwijderd, %d totaal opgeslagen.', count($new), $removed, count($result)));
    foreach ($new as $item) {
        sync_log("  + {$item['title']}");
    }

    // Het nieuws zelf werkt zonder database; lukt het aanmelden niet, dan volgt het een volgende keer.
    try {
        require_once APP_DIR . '/media.php';
        if ($count = register_news_photos($result)) {
            sync_log("[knas-nieuws] $count foto's toegevoegd aan Bestanden.");
        }
    } catch (Throwable $error) {
        sync_warn("[knas-nieuws] Foto's niet toegevoegd aan Bestanden ({$error->getMessage()}).");
    }
    try {
        require_once APP_DIR . '/news_photos.php';
        require_once APP_DIR . '/news_override.php';
        if ($count = drop_local_versions($gone)) {
            sync_log("[knas-nieuws] $count lokale versies van verdwenen berichten verwijderd.");
        }
        drop_automatic_links($gone);
        if ($count = assign_news_photos()) {
            sync_log("[knas-nieuws] $count berichten zonder foto kregen er een uit de collectie.");
        }
    } catch (Throwable $error) {
        sync_warn("[knas-nieuws] Geen foto's uit de collectie vastgelegd ({$error->getMessage()}).");
    }
    try {
        if ($count = delete_unused_news_photos()) {
            sync_log("[knas-nieuws] $count foto's uit 'Nieuws' verwijderd die bij geen bericht meer horen.");
        }
    } catch (Throwable $error) {
        sync_warn("[knas-nieuws] Foto's niet opgeruimd ({$error->getMessage()}).");
    }
}
