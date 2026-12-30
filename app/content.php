<?php
// Alle inhoud van de site: nieuws, wedstrijdkalender, clubs en menu.
declare(strict_types=1);

require_once APP_DIR . '/lists.php';

const MONTHS_LONG = [1 => 'januari', 'februari', 'maart', 'april', 'mei', 'juni', 'juli', 'augustus', 'september', 'oktober', 'november', 'december'];
const MONTHS_SHORT = [1 => 'jan', 'feb', 'mrt', 'apr', 'mei', 'jun', 'jul', 'aug', 'sep', 'okt', 'nov', 'dec'];

/** "5 januari 2027"; accepteert ISO-datums met of zonder tijd. */
function nl_date(?string $iso, bool $short = false, bool $withYear = true): string
{
    if (!$iso) {
        return '';
    }
    try {
        $date = (new DateTimeImmutable($iso))->setTimezone(new DateTimeZone(date_default_timezone_get()));
    } catch (Exception) {
        return '';
    }
    $month = ($short ? MONTHS_SHORT : MONTHS_LONG)[(int) $date->format('n')];
    return $date->format('j') . " $month" . ($withYear ? $date->format(' Y') : '');
}

/** Gesynchroniseerde data uit var/data, met de meegeleverde versie in app/seed als terugval. */
function synced_data(string $name): array
{
    foreach ([DATA_DIR, SEED_DIR] as $dir) {
        $json = @file_get_contents("$dir/$name.json");
        $data = $json === false ? null : json_decode($json, true);
        if (is_array($data)) {
            return $data;
        }
    }
    return [];
}

function international_synced_at(): ?string
{
    return synced_data('international')['syncedAt'] ?? null;
}

// --- Nieuws -----------------------------------------------------------------

/** Onderwerpen en doelgroepen van knas.nl gegroepeerd tot zeven nieuwscategorieën. */
const NEWS_GROUPS = [
    'topsport' => 'Topsport en internationaal',
    'wedstrijden' => 'Wedstrijden en NK',
    'jeugd' => 'Jeugd',
    'opleidingen' => 'Opleidingen en scheidsrechters',
    'bond' => 'Bond en verenigingen',
    'hulde' => 'Hulde en in memoriam',
    'media' => 'Media',
];

const NEWS_CATEGORY_GROUPS = [
    'uitslagen internationaal' => 'topsport', 'titeltoernooien' => 'topsport', 'olympische spelen' => 'topsport',
    'topsport' => 'topsport', 'atleten' => 'topsport', 'nationale training' => 'topsport',
    'wedstrijden' => 'wedstrijden', 'ranglijsten' => 'wedstrijden', 'nahouw' => 'wedstrijden',
    'wedstrijdorganisatie' => 'wedstrijden', 'regelementen' => 'wedstrijden', 'reglementen' => 'wedstrijden',
    'jeugd' => 'jeugd', 'jeugdschermen' => 'jeugd',
    'opleiding' => 'opleidingen', 'opleidingen' => 'opleidingen', 'opleidingen en cursussen' => 'opleidingen',
    'leraar' => 'opleidingen', 'scheidsrechter' => 'opleidingen',
    'hulde' => 'hulde', 'in memoriam' => 'hulde', 'hulde en in memoriam' => 'hulde',
    'media' => 'media', 'pers' => 'media',
];

/** Bredere filters voor de footer, plus oude adressen die nog moeten werken. */
const NEWS_COMBINED_FILTERS = [
    'alle-uitslagen' => ['topsport', 'wedstrijden'],
    'uitslagen' => ['topsport'],
    'ek-wk' => ['topsport'],
    'nk' => ['wedstrijden'],
];

function news_group(string $category): string
{
    $key = lower(trim($category));
    if (isset(NEWS_CATEGORY_GROUPS[$key])) {
        return NEWS_CATEGORY_GROUPS[$key];
    }
    return preg_match('/^(ek|wk)\b/', $key) ? 'topsport' : (preg_match('/^(nk|njk)\b/', $key) ? 'wedstrijden' : 'bond');
}

/** Vervangt de generieke broncategorie voor berichten waarvoor KNAS geen onderwerp aanlevert. */
function news_category(array $item): string
{
    $category = trim($item['category'] ?? '');
    $key = lower($category);
    if (in_array($key, ['hulde', 'in memoriam', 'hulde en in memoriam'], true)) {
        return 'Hulde en in memoriam';
    }
    if ($category !== '' && $key !== 'nieuws') {
        return $category;
    }
    $text = lower(implode(' ', [$item['title'], ...($item['tags'] ?? [])]));
    foreach ([
        'Wedstrijden' => '/\b(?:nk|njk|nke|nkv)\b|nederlandse (?:jeugd )?kampioenschappen/',
        'Media' => '/world fencing day|\bmedia\b|\bpers\b/',
        'Hulde en in memoriam' => '/in memoriam|lid van verdienste|onderscheid(?:en|ing)?|overleden/',
        'Opleidingen en cursussen' => '/opleiding|trainer.?coach|scheidsrechter|licentie|schermleraren/',
        'Topsport' => '/\b(?:wk|ek|fie|efc|iwas)\b|wereldkampioenschap|europese kampioenschappen/',
        'Jeugd' => '/\bjeugd\b|jeugdkampioenschap/',
        'Veteranen' => '/\bveteranen\b/',
    ] as $label => $pattern) {
        if (preg_match($pattern, $text)) {
            return $label;
        }
    }
    return 'Bond';
}

/** De eigen berichten uit het beheer, in dezelfde vorm als die van knas.nl. */
function editorial_news(): array
{
    return array_map(fn ($item) => [
        'id' => $item['ref'] !== '' ? $item['ref'] : "eigen-{$item['id']}",
        'title' => $item['title'],
        'dateISO' => $item['date'] . 'T' . ($item['time'] ?: '12:00:00') . '.000Z',
        'category' => $item['category'],
        'summary' => $item['summary'],
        'fullContent' => $item['text'] !== '' ? $item['text'] : $item['summary'],
        'image' => $item['image'],
        'author' => $item['author'],
        'sourceUrl' => $item['source_url'],
        'markup' => true,
        'text' => $item['text'],
    ] + ($item['html'] !== '' ? ['contentHtml' => $item['html']] : []), list_entries('news'));
}

/** Alle berichten, nieuwste eerst: van knas.nl, met de lokale versies en redactionele berichten. */
function all_news(): array
{
    static $news = null;
    if ($news !== null) {
        return $news;
    }
    require_once APP_DIR . '/news_override.php';
    $news = synced_data('news')['items'] ?? [];
    $ids = array_flip(array_column($news, 'id'));
    foreach (editorial_news() as $item) {
        // Een eigen bericht met het kenmerk van een bericht van knas.nl is de lokale versie ervan.
        if (isset($ids[$item['id']])) {
            $news[$ids[$item['id']]] = merge_news($news[$ids[$item['id']]], $item);
        } else {
            $news[] = $item;
        }
    }
    $hidden = hidden_news();
    $news = array_values(array_filter($news, fn ($item) => !isset($hidden[$item['id']])));
    foreach ($news as &$item) {
        $item['category'] = news_category($item);
    }
    unset($item);
    require_once APP_DIR . '/news_photos.php';
    $news = with_collection_photos($news);
    usort($news, fn ($a, $b) => strcmp($b['dateISO'] ?? '', $a['dateISO'] ?? ''));
    return $news;
}

function news_item(string $id): ?array
{
    foreach (all_news() as $item) {
        if ($item['id'] === $id) {
            return $item;
        }
    }
    return null;
}

function topsport_news(int $limit): array
{
    return array_slice(array_values(array_filter(all_news(), fn ($item) => news_group($item['category']) === 'topsport')), 0, $limit);
}

/** Alleen onderwerpen waar nu berichten in staan. */
function active_news_groups(): array
{
    $used = array_flip(array_map(fn ($item) => news_group($item['category']), all_news()));
    return array_intersect_key(NEWS_GROUPS, $used);
}

function reading_minutes(array $item): int
{
    $text = preg_replace('/<[^>]+>/', ' ', $item['contentHtml'] ?? $item['fullContent'] ?? $item['summary']);
    return max(1, (int) round(count(preg_split('/\s+/', (string) $text, -1, PREG_SPLIT_NO_EMPTY)) / 200));
}

function article_path(string $id): string
{
    return '/nieuws/' . rawurlencode($id);
}

/** De naam onder een foto: bij uploads en nieuwsfoto's de fotograaf uit Bestanden. */
function photo_credit(?string $src): ?string
{
    if (!$src) {
        return null;
    }
    // Ook bij nieuwsfoto's kan in Bestanden een fotograaf ingevuld zijn; die bij app/seed/ staan in images/news/.
    if (str_starts_with($src, 'uploads/') || str_starts_with($src, 'images/news/')) {
        static $credits = null;
        if ($credits === null) {
            try {
                $credits = db()->query("SELECT path, credit FROM media WHERE credit <> ''")->fetchAll(PDO::FETCH_KEY_PAIR);
            } catch (Throwable $error) {
                error_log("Fotografen: $error");
                $credits = [];
            }
        }
        return isset($credits[$src]) ? "Foto: {$credits[$src]}" : null;
    }
    // De foto's die bij de code horen; logo's krijgen geen naam.
    return str_starts_with($src, 'images/') && !str_starts_with($src, 'images/brand/')
        ? 'Foto: Emmie' : null;
}

// --- Wedstrijdkalender -------------------------------------------------------

const CALENDAR_WEAPONS = ['Alle', 'Floret', 'Degen', 'Sabel'];
const CALENDAR_KINDS = [
    'alle' => 'Alle soorten',
    'nk' => 'Nederlandse kampioenschappen',
    'jeugd' => 'Jeugdpuntentoernooien',
    'recreatief' => 'Recreatief',
    'open' => 'Nationaal en internationaal',
];

/** De wedstrijden van vandaag tot twaalf maanden vooruit. */
function tournaments(): array
{
    static $result = null;
    if ($result !== null) {
        return $result;
    }
    $synced = synced_data('calendar')['items'] ?? [];
    $syncedUrls = array_flip(array_column($synced, 'url'));
    $manual = array_map(fn ($t) => [
        'title' => $t['title'], 'date' => $t['date'], 'closingDate' => $t['closing_date'] ?: null, 'city' => $t['city'],
        'weapon' => $t['weapon'], 'type' => $t['type'], 'url' => $t['url'],
    ], list_entries('tournaments'));
    $extra = array_filter($manual, fn ($t) => !isset($syncedUrls[$t['url']]));
    $merged = [];
    foreach ([...$extra, ...$synced] as $item) {
        $merged[$item['title'] . '|' . $item['date']] = $item;
    }
    $from = date('Y-m-d');
    $until = date('Y-m-d', strtotime('+1 year'));
    $items = array_values(array_filter($merged, fn ($t) => $t['date'] >= $from && $t['date'] <= $until));
    usort($items, fn ($a, $b) => strcmp($a['date'], $b['date']));

    $weapons = ['SaFlEp' => 'Sabel, Floret, Degen', 'SaFl' => 'Sabel, Floret', 'FlEp' => 'Floret, Degen', 'Sa' => 'Sabel', 'Fl' => 'Floret', 'Ep' => 'Degen'];
    $types = ['Nat.' => 'Nationaal', 'Int.' => 'Internationaal', 'Rec.' => 'Recreatief', 'Rec.Int.' => 'Recreatief, internationaal'];

    return $result = array_map(fn ($t) => [
        'title' => $t['title'],
        'dateISO' => $t['date'],
        'closingDateISO' => $t['closingDate'] ?? null,
        'day' => substr($t['date'], 8, 2),
        'month' => MONTHS_SHORT[(int) substr($t['date'], 5, 2)],
        'type' => $types[$t['type']] ?? (str_starts_with($t['type'], 'FIE') ? 'FIE' : $t['type']),
        'typeCode' => $t['type'],
        'category' => $weapons[$t['weapon']] ?? $t['weapon'],
        'city' => $t['city'],
        'url' => $t['url'],
    ], $items);
}

/** Onder welke soorten (filter "soort") een wedstrijd valt. */
function tournament_kinds(array $t): array
{
    return array_keys(array_filter([
        'alle' => true,
        'nk' => (bool) preg_match('/^(NK|NJK)\b/i', $t['title']),
        'jeugd' => (bool) preg_match('/jeugdpunten/i', $t['title']),
        'recreatief' => str_starts_with($t['typeCode'], 'Rec'),
        'open' => $t['typeCode'] === 'Nat.' || $t['typeCode'] === 'Int.',
    ]));
}

/** Moment waarop de kalender voor het laatst van Nahouw is opgehaald. */
function calendar_synced_at(): ?string
{
    $data = synced_data('calendar');
    return empty($data['items']) ? null : ($data['syncedAt'] ?? null);
}

// --- Clubs -------------------------------------------------------------------

function clubs_by(callable $key): array
{
    $result = [];
    foreach (list_entries('clubs') as $club) {
        $club['id'] = "club-{$club['id']}";
        $result[$key($club)] = $club;
    }
    return array_values($result);
}

/** Eén record per vereniging (voor tellingen). */
function unique_clubs(): array
{
    return clubs_by(fn ($c) => lower(trim($c['name'])));
}

/** Eén record per trainingslocatie, op naam gesorteerd. */
function club_locations(): array
{
    $clubs = clubs_by(fn ($c) => lower(trim($c['name'])) . '|' . lower(trim($c['address'])));
    usort($clubs, fn ($a, $b) => strcoll(lower($a['name']), lower($b['name'])));
    return $clubs;
}

// --- Menu --------------------------------------------------------------------

function navigation(): array
{
    static $nav = null;
    if ($nav !== null) {
        return $nav;
    }
    $nav = require APP_DIR . '/data/navigation.php';
    foreach ($nav['main'] as &$item) {
        if ($item['id'] === 'nieuws') {
            foreach (active_news_groups() as $slug => $label) {
                $item['groups'][0]['links'][] = ['label' => $label, 'href' => "/nieuws?onderwerp=$slug"];
            }
        }
    }
    return $nav;
}
