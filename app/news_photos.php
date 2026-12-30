<?php
// Kiest voor nieuwsberichten zonder eigen foto een foto uit de categorie 'Collectie', op trefwoord.
declare(strict_types=1);

require_once APP_DIR . '/media.php';

/** @return list<string> De trefwoorden van een categorie, in kleine letters. */
function split_keywords(string $keywords): array
{
    return array_values(array_unique(array_filter(array_map(fn ($word) => lower(trim($word)), explode(',', $keywords)), 'strlen')));
}

/**
 * Hoe vaak de trefwoorden in de tekst staan. Een trefwoord telt ook binnen een langer woord, zodat 'coach'
 * ook 'bondscoachopleiding' vindt. Tot en met drie tekens ('wk') telt alleen het hele woord.
 */
function keyword_hits(array $keywords, string $text): int
{
    $hits = 0;
    foreach ($keywords as $word) {
        $quoted = preg_quote($word, '~');
        $pattern = mb_strlen($word) <= 3 ? "(?<![\p{L}\p{N}])$quoted(?![\p{L}\p{N}])" : $quoted;
        $hits += (int) preg_match_all("~$pattern~u", $text);
    }
    return $hits;
}

/**
 * De foto's per categorie onder 'Collectie'.
 *
 * @return array{matching: list<array{keywords: list<string>, photos: list<string>}>, reserve: list<string>}
 *     'reserve' zijn de foto's uit categorieën zonder trefwoorden; hebben ze allemaal trefwoorden, dan alle foto's.
 */
function collection_photos(): array
{
    $pool = ['matching' => [], 'reserve' => []];
    $root = marked_category('collection');
    if ($root === null) {
        return $pool;
    }
    $tree = category_tree();
    $photos = [];
    foreach (db()->query("SELECT category_id, path FROM media WHERE kind = 'image' AND category_id IS NOT NULL ORDER BY id") as $row) {
        $photos[(int) $row['category_id']][] = $row['path'];
    }
    $all = [];
    foreach (category_branch($tree, $root) as $id) {
        $own = $photos[$id] ?? [];
        if (!$own) {
            continue;
        }
        array_push($all, ...$own);
        $keywords = split_keywords($tree[$id]['keywords']);
        if ($keywords) {
            $pool['matching'][] = ['keywords' => $keywords, 'photos' => $own];
        } else {
            array_push($pool['reserve'], ...$own);
        }
    }
    $pool['reserve'] = $pool['reserve'] ?: $all;
    return $pool;
}

/**
 * De foto's die bij een bericht passen: uit de categorie waarvan de trefwoorden het vaakst voorkomen. Komt er
 * niets voor, of staan er categorieën gelijk, dan uit de reserve.
 *
 * @return list<string> In een vaste volgorde per bericht. Die verandert niet als er foto's bijkomen of weggaan.
 */
function matching_photos(array $item, array $pool): array
{
    $body = $item['contentHtml'] ?? $item['fullContent'] ?? '';
    // Tags worden spaties, anders plakken woorden aan weerszijden van een <br> aan elkaar.
    $text = lower(html_entity_decode(
        ($item['title'] ?? '') . ' ' . preg_replace('~<[^>]*>~', ' ', $body),
        ENT_QUOTES | ENT_HTML5,
        'UTF-8'
    ));
    $best = 0;
    $photos = [];
    foreach ($pool['matching'] as $category) {
        $hits = keyword_hits($category['keywords'], $text);
        if ($hits > $best) {
            [$best, $photos] = [$hits, $category['photos']];
        } elseif ($hits === $best) {
            $photos = [];
        }
    }
    $photos = $photos ?: $pool['reserve'];
    usort($photos, fn ($a, $b) => crc32("{$item['id']}|$b") <=> crc32("{$item['id']}|$a"));
    return $photos;
}

/** De foto voor een bericht, of null als er niets te kiezen is. */
function collection_photo(array $item, array $pool): ?string
{
    return matching_photos($item, $pool)[0] ?? null;
}

/** @return array<string,array{media_id:int,manual:int,path:string}> De vastgelegde foto per bericht. */
function news_photo_links(): array
{
    return db()->query('SELECT l.news_id, l.media_id, l.manual, m.path FROM news_photo_links l JOIN media m ON m.id = l.media_id')
        ->fetchAll(PDO::FETCH_UNIQUE);
}

/** @return array<string,array<string,mixed>> Alle berichten op id, nieuwste eerst. */
function news_by_id(): array
{
    return array_column(all_news(), null, 'id');
}

/**
 * Legt voor berichten zonder eigen foto een foto uit de collectie vast. Wat al vastligt, blijft; met
 * $again worden ook de automatische keuzes opnieuw berekend, ook die bij berichten met een eigen foto.
 * Eigen keuzes blijven altijd staan.
 *
 * @return int Aantal berichten dat een andere foto kreeg.
 */
function assign_news_photos(bool $again = false): int
{
    $pool = collection_photos();
    $links = news_photo_links();
    $ids = db()->query('SELECT path, id FROM media')->fetchAll(PDO::FETCH_KEY_PAIR);
    $save = db()->prepare('INSERT INTO news_photo_links (news_id, media_id) VALUES (?, ?) ON DUPLICATE KEY UPDATE media_id = VALUES(media_id)');
    $count = 0;
    foreach (news_by_id() as $item) {
        $link = $links[$item['id']] ?? null;
        if ($link ? ($link['manual'] || !$again) : $item['ownPhoto']) {
            continue;
        }
        $path = collection_photo($item, $pool);
        if ($path !== null && $path !== ($link['path'] ?? null)) {
            $save->execute([$item['id'], $ids[$path]]);
            $count++;
        }
    }
    return $count;
}

/**
 * Keuzes uit het beheer. Alleen wat de gebruiker in de lijst heeft veranderd, telt als eigen keuze.
 *
 * @param array<string,string> $choices Per bericht het id van de gekozen foto, of '' voor de eigen foto van
 *     het bericht.
 * @param array<string,string> $shown   Per bericht het id dat in de lijst stond toen die werd geopend.
 * @return int Aantal gewijzigde keuzes.
 */
function choose_news_photos(array $choices, array $shown): int
{
    $known = news_by_id();
    $images = array_flip(db()->query("SELECT id FROM media WHERE kind = 'image'")->fetchAll(PDO::FETCH_COLUMN));
    $choose = db()->prepare('INSERT INTO news_photo_links (news_id, media_id, manual) VALUES (?, ?, 1)
        ON DUPLICATE KEY UPDATE media_id = VALUES(media_id), manual = 1');
    $release = db()->prepare('DELETE FROM news_photo_links WHERE news_id = ?');
    $count = 0;
    foreach ($choices as $news => $choice) {
        if (!isset($known[$news]) || $choice === ($shown[$news] ?? '')) {
            continue;
        }
        if ($choice === '' && $known[$news]['ownPhoto']) {
            $release->execute([(string) $news]);
            $count++;
        } elseif (isset($images[(int) $choice])) {
            $choose->execute([(string) $news, (int) $choice]);
            $count++;
        }
    }
    return $count;
}

/**
 * Haalt de eigen keuze van een bericht weg en legt meteen de automatische foto vast.
 *
 * @return ?string Het pad van die foto, of null als er niets te kiezen is.
 */
function release_news_photo(string $news): ?string
{
    $item = news_by_id()[$news] ?? null;
    if (!$item) {
        return null;
    }
    $path = collection_photo($item, collection_photos());
    db()->prepare('DELETE FROM news_photo_links WHERE news_id = ?')->execute([$news]);
    if ($path !== null) {
        db()->prepare('INSERT INTO news_photo_links (news_id, media_id) SELECT ?, id FROM media WHERE path = ?')->execute([$news, $path]);
    }
    return $path;
}

/**
 * Matcht de foto van één bericht opnieuw. Geeft dat de foto die er al stond, dan de volgende die past.
 *
 * @return ?string Het pad van de nieuwe foto, of null als er niets anders te kiezen is.
 */
function rematch_news_photo(string $news): ?string
{
    $item = news_by_id()[$news] ?? null;
    if (!$item) {
        return null;
    }
    // Wat de gebruiker nu ziet: de vastgelegde foto, of de foto die ter plekke gekozen is.
    $current = news_photo_links()[$news]['path'] ?? $item['image'];
    $photos = matching_photos($item, collection_photos());
    if (!$photos) {
        return null;
    }
    $next = $photos[0];
    if ($next === $current) {
        $next = $photos[1] ?? null;
    } elseif (($at = array_search($current, $photos, true)) !== false) {
        // Na meer keren klikken komen alle passende foto's voorbij.
        $next = $photos[($at + 1) % count($photos)];
    }
    if ($next === null) {
        return null;
    }
    db()->prepare('INSERT INTO news_photo_links (news_id, media_id) SELECT ?, id FROM media WHERE path = ?
        ON DUPLICATE KEY UPDATE media_id = VALUES(media_id), manual = 0')->execute([$news, $next]);
    return $next;
}

/**
 * Berichten zonder eigen foto krijgen er een uit de collectie. 'hasOwnImage' blijft false, zodat het
 * geopende artikel er niet door verandert. Zonder database blijven de berichten zoals ze zijn.
 */
function with_collection_photos(array $news): array
{
    try {
        $pool = collection_photos();
        $links = news_photo_links();
    } catch (Throwable $error) {
        error_log("Foto's uit de collectie: $error");
        return $news;
    }
    foreach ($news as &$item) {
        $own = ($item['hasOwnImage'] ?? true) !== false && !empty($item['image']) && is_file(PUBLIC_DIR . '/' . $item['image']);
        // 'ownPhoto': het bericht kwam met een eigen foto; 'originalImage' is die foto, als ze hier nog staat.
        $item['ownPhoto'] = $own || !empty($item['replacedImage']);
        $item['originalImage'] = $own ? $item['image'] : null;
        $link = $links[$item['id']]['path'] ?? null;
        if ($link !== null) {
            // Een vervanging komt op dezelfde plekken als de eigen foto, ook boven het artikel.
            $item['image'] = $link;
            $item['hasOwnImage'] = $item['ownPhoto'];
        } elseif (!$own) {
            // Wat nog niet is vastgelegd, bijvoorbeeld een nieuw eigen bericht, wordt ter plekke gekozen.
            $item['hasOwnImage'] = false;
            $item['image'] = collection_photo($item, $pool) ?? $item['image'] ?? '';
        }
    }
    unset($item);
    return $news;
}

/**
 * Berichten die uit de synchronisatie zijn verdwenen, verliezen hun automatische foto. Die hoorde bij de
 * versie van knas.nl; neemt een eigen bericht met hetzelfde kenmerk het over, dan geldt weer de foto daarvan.
 * Zelf gekozen foto's blijven.
 *
 * @param list<string> $ids
 */
function drop_automatic_links(array $ids): void
{
    if (!$ids) {
        return;
    }
    $places = implode(',', array_fill(0, count($ids), '?'));
    db()->prepare("DELETE FROM news_photo_links WHERE manual = 0 AND news_id IN ($places)")->execute($ids);
}

/**
 * Welke berichten elke foto gebruiken: als voorste foto of in de tekst. Van een vervangen foto telt alleen
 * de vervanging. Leest de bronnen opnieuw, zodat het ook direct na een synchronisatie of keuze klopt.
 *
 * @return array<string,list<array{id:string,title:string}>> Op pad.
 */
function news_photo_usage(): array
{
    $links = news_photo_links();
    $usage = [];
    // Van een aangepast bericht tellen beide versies: zonder de lokale geldt die van knas.nl weer.
    foreach ([...synced_data('news')['items'] ?? [], ...editorial_news()] as $item) {
        $id = $item['id'];
        $paths = [$links[$id]['path'] ?? $item['image'] ?? ''];
        preg_match_all('~<img src="([^"]*)"~', $item['contentHtml'] ?? '', $images);
        foreach ($images[1] as $src) {
            $paths[] = html_entity_decode($src, ENT_QUOTES | ENT_HTML5);
        }
        foreach (array_filter($paths) as $path) {
            $usage[$path][$id] = ['id' => (string) $id, 'title' => $item['title']];
        }
    }
    return array_map(array_values(...), $usage);
}

/**
 * Ruimt op wat niet meer nodig is: vastgelegde foto's van verdwenen berichten, en daarna de foto's in de
 * categorie 'Nieuws' (met subcategorieën) die bij geen bericht, pagina of lijst meer horen. Ook foto's die
 * iemand daar zelf in heeft gezet.
 *
 * @return int Aantal verwijderde foto's.
 */
function delete_unused_news_photos(): int
{
    require_once APP_DIR . '/lists.php';
    require_once APP_DIR . '/pages.php';
    // Zonder deze gegevens zou alles ongebruikt lijken.
    if (!(synced_data('news')['items'] ?? null) && !is_file(DATA_DIR . '/news.json')) {
        return 0;
    }
    $current = array_column([...synced_data('news')['items'] ?? [], ...editorial_news()], 'id', 'id');
    $remove = db()->prepare('DELETE FROM news_photo_links WHERE news_id = ?');
    foreach (array_keys(news_photo_links()) as $id) {
        if (!isset($current[$id])) {
            $remove->execute([$id]);
        }
    }

    $root = marked_category('news');
    if ($root === null) {
        return 0;
    }
    $branch = category_branch(category_tree(), $root);
    $usage = news_photo_usage();
    $count = 0;
    foreach (list_media() as $media) {
        if ($media['kind'] !== 'image' || $media['category_id'] === null || !in_array((int) $media['category_id'], $branch, true)
            || isset($usage[$media['path']]) || media_usage($media['path']) || list_usage($media['path'])) {
            continue;
        }
        delete_media($media);
        $count++;
    }
    return $count;
}
