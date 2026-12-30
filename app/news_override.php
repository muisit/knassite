<?php
// Lokale versies van berichten van knas.nl: een eigen bericht met het kenmerk van zo'n bericht gaat voor.
declare(strict_types=1);

/** @return array<string,array<string,mixed>> De opgehaalde berichten op id. */
function knas_news(): array
{
    return array_column(synced_data('news')['items'] ?? [], null, 'id');
}

/**
 * De berichten waarvan de lokale versie niet zichtbaar is. Die toont de site helemaal niet, ook niet in de
 * versie van knas.nl. Zonder database is de lijst leeg.
 *
 * @return array<string,true> Op id van het bericht.
 */
function hidden_news(): array
{
    require_once APP_DIR . '/lists.php';
    try {
        $hidden = [];
        foreach (db()->query("SELECT data FROM list_items WHERE list = 'news' AND visible = 0")->fetchAll() as $row) {
            if (($ref = decode_item('news', $row['data'])['ref']) !== '') {
                $hidden[$ref] = true;
            }
        }
        return $hidden;
    } catch (Throwable $error) {
        error_log("Verborgen nieuws: $error");
        return [];
    }
}

/**
 * Het bericht van knas.nl met de lokale wijzigingen erover. Wat lokaal leeg is, blijft zoals op knas.nl;
 * bijlagen en trefwoorden komen altijd van daar.
 */
function merge_news(array $knas, array $own): array
{
    foreach (['title', 'category', 'summary', 'author', 'sourceUrl', 'dateISO'] as $key) {
        if (($own[$key] ?? '') !== '') {
            $knas[$key] = $own[$key];
        }
    }
    if (!empty($own['contentHtml'])) {
        $knas['contentHtml'] = $own['contentHtml'];
    } elseif ($own['text'] !== '') {
        unset($knas['contentHtml']);
        $knas['fullContent'] = $own['text'];
        $knas['markup'] = true;
    }
    if ($own['image'] !== '') {
        $knas['image'] = $own['image'];
        $knas['hasOwnImage'] = true;
    }
    return $knas;
}

/**
 * Verwijdert de lokale versies van berichten die uit de synchronisatie zijn verdwenen.
 *
 * @param list<string> $ids
 * @return int Aantal verwijderde versies.
 */
function drop_local_versions(array $ids): int
{
    if (!$ids) {
        return 0;
    }
    require_once APP_DIR . '/lists.php';
    $gone = array_flip($ids);
    $delete = db()->prepare('DELETE FROM list_items WHERE id = ?');
    $count = 0;
    foreach (db()->query("SELECT id, data FROM list_items WHERE list = 'news'")->fetchAll() as $row) {
        if (isset($gone[decode_item('news', $row['data'])['ref']])) {
            $delete->execute([$row['id']]);
            $count++;
        }
    }
    return $count;
}

/** Is bij een bericht een andere foto ingevuld, dan vervalt de eerder gekoppelde foto. */
function local_image_chosen(?array $old, array $new): void
{
    if (($new['ref'] ?? '') !== '' && $new['image'] !== '' && $new['image'] !== ($old['image'] ?? '')) {
        db()->prepare('DELETE FROM news_photo_links WHERE news_id = ?')->execute([$new['ref']]);
    }
}

/**
 * Bouwt HTML uit de tekstverwerker opnieuw op uit een lijst van toegestane elementen en eigenschappen.
 * Foto's en bestanden van de site worden weer relatief opgeslagen.
 */
function sanitize_article(string $html): string
{
    if (trim($html) === '') {
        return '';
    }
    $document = new DOMDocument();
    $previous = libxml_use_internal_errors(true);
    $document->loadHTML('<?xml encoding="utf-8"?><body>' . $html . '</body>');
    libxml_clear_errors();
    libxml_use_internal_errors($previous);
    $body = $document->getElementsByTagName('body')->item(0);
    $result = $body ? article_nodes($body) : '';
    // Lege alinea's, koppen en regels die bij het bewerken overblijven.
    do {
        $before = $result;
        $result = (string) preg_replace('~<(p|h3|h4|li|ul|ol|strong|em|blockquote)>(?:\s|\x{00a0}|<br>)*</\1>~u', '', $result);
    } while ($result !== $before);
    $result = (string) preg_replace('~(?:\s|<br>)+(</(?:p|h3|h4|li|td|th|blockquote)>)~', '$1', $result);
    $result = (string) preg_replace('~\s*(</?(?:p|h3|h4|ul|ol|li|table|thead|tbody|tr|blockquote|hr)\b[^>]*>)\s*~', '$1', $result);
    return trim($result);
}

function article_nodes(DOMNode $parent): string
{
    $allowed = ['p' => 'p', 'br' => 'br', 'strong' => 'strong', 'b' => 'strong', 'em' => 'em', 'i' => 'em', 'ul' => 'ul', 'ol' => 'ol',
        'li' => 'li', 'blockquote' => 'blockquote', 'a' => 'a', 'img' => 'img', 'hr' => 'hr', 'h1' => 'h3', 'h2' => 'h3', 'h3' => 'h3',
        'h4' => 'h4', 'h5' => 'h4', 'h6' => 'h4', 'table' => 'table', 'thead' => 'thead', 'tbody' => 'tbody', 'tr' => 'tr',
        'th' => 'th', 'td' => 'td', 'div' => 'p'];
    $result = '';
    foreach ($parent->childNodes as $node) {
        if ($node instanceof DOMText) {
            $result .= htmlspecialchars((string) preg_replace('~[ \t\r\n]+~', ' ', $node->textContent), ENT_COMPAT | ENT_SUBSTITUTE, 'UTF-8');
            continue;
        }
        if (!$node instanceof DOMElement || in_array($node->tagName, ['script', 'style', 'noscript', 'object', 'embed', 'form', 'svg', 'iframe', 'template'], true)) {
            continue;
        }
        $inner = article_nodes($node);
        $tag = $allowed[$node->tagName] ?? null;
        // Een div om andere blokken heen is zelf geen alinea.
        if ($node->tagName === 'div' && preg_match('~<(p|h3|h4|ul|ol|table|blockquote)\b~', $inner)) {
            $tag = null;
        }
        $attributes = '';
        if ($tag === 'a') {
            $href = local_path($node->getAttribute('href'));
            if (preg_match('~^(https?://|mailto:)\S+$~i', $href)) {
                $attributes = ' href="' . e($href) . '" target="_blank" rel="noopener noreferrer"';
            } elseif (valid_link($href)) {
                $attributes = ' href="' . e($href) . '"';
            } else {
                $tag = null;
            }
        } elseif ($tag === 'img') {
            $src = local_path($node->getAttribute('src'));
            if (!preg_match('~^(images|uploads)/(?!.*\.\.)[^\s"\\\\]+$~D', $src)) {
                continue;
            }
            $attributes = ' src="' . e($src) . '" alt="' . e($node->getAttribute('alt')) . '" loading="lazy"';
        } elseif (($tag === 'td' || $tag === 'th') && ($span = (int) $node->getAttribute('colspan')) > 1 && $span < 20) {
            $attributes = " colspan=\"$span\"";
        }
        if ($tag === null) {
            $result .= $inner;
        } elseif (in_array($tag, ['br', 'img', 'hr'], true)) {
            $result .= "<$tag$attributes>";
        } else {
            $result .= "<$tag$attributes>$inner</$tag>";
        }
    }
    return $result;
}

/** Een adres binnen de site zonder het pad waaronder zij draait, zoals het wordt opgeslagen. */
function local_path(string $url): string
{
    $url = trim($url);
    $base = base_path() . '/';
    return preg_match('~^' . preg_quote($base, '~') . '((images|uploads|docs)/.*)$~s', $url, $m) ? $m[1] : $url;
}

/** Voor de tekstverwerker: relatieve adressen van foto's en bestanden werken niet onder /admin. */
function editor_article(string $html): string
{
    return (string) preg_replace_callback('~(src|href)="((?:images|uploads|docs)/[^"]*)"~', fn ($m) => $m[1] . '="' . asset(html_entity_decode($m[2])) . '"', $html);
}
