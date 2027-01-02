<?php
// Bloktypes van de inhoudspagina's. Uit deze beschrijving volgen de invulformulieren en de controles;
// de opmaak staat in templates/blocks/<type>.php.
declare(strict_types=1);

require_once __DIR__ . '/edit.php';

/*
 * Soorten velden: text, textarea (zie markup()), select, checkbox, icon, image, link, lines (één item
 * per regel), hidden (vaste waarde, niet te bewerken), list (herhaalbare groep velden) en parts
 * (herhaalbare onderdelen van verschillende soorten).
 */

function text_field(string $label, bool $required = false): array
{
    return ['type' => 'text', 'label' => $label, 'required' => $required];
}

function area_field(string $label, bool $required = false): array
{
    return ['type' => 'textarea', 'label' => $label, 'required' => $required];
}

function select_field(string $label, array $options): array
{
    return ['type' => 'select', 'label' => $label, 'options' => $options];
}

function check_field(string $label): array
{
    return ['type' => 'checkbox', 'label' => $label];
}

function link_field(string $label = 'Adres (/pagina, docs/…, uploads/…, https:// of mailto:)', bool $required = true): array
{
    return ['type' => 'link', 'label' => $label, 'required' => $required];
}

function list_field(string $label, string $item, array $fields): array
{
    return ['type' => 'list', 'label' => $label, 'item' => $item, 'fields' => $fields];
}

function icon_field(string $label = 'Pictogram'): array
{
    return ['type' => 'icon', 'label' => $label];
}

function image_field(string $label, bool $required = false): array
{
    return ['type' => 'image', 'label' => $label, 'required' => $required];
}

function button_list(string $label = 'Knoppen'): array
{
    return list_field($label, 'Knop', [
        'label' => text_field('Tekst', true),
        'href' => link_field(),
        'style' => select_field('Uiterlijk', ['primary' => 'Opvallend', 'secondary' => 'Gewoon', 'text' => 'Alleen tekst', 'link' => 'Gewone link']),
        'icon' => icon_field(),
    ]);
}

/** Onderdelen die binnen een sectie (of een kolom daarvan) kunnen staan. */
function part_types(bool $columns = true): array
{
    static $cache = [];
    if (isset($cache[(int) $columns])) {
        return $cache[(int) $columns];
    }
    $titled = fn (string $item = 'Regel') => list_field('Regels', $item, ['title' => text_field('Kop'), 'text' => area_field('Tekst', true)]);
    $types = [
        'text' => ['label' => 'Tekst', 'fields' => [
            'style' => select_field('Uiterlijk', ['prose' => 'Lopende tekst', 'plain' => 'Gewoon', 'lead' => 'Grote inleiding', 'note' => 'Kleine toelichting', 'muted' => 'Grijze toelichting', 'spaced' => 'Inleiding met ruimte eronder']),
            'text' => area_field('Tekst', true),
        ]],
        'image' => ['label' => 'Afbeelding', 'fields' => [
            'image' => image_field('Foto', true), 'alt' => text_field('Beschrijving van de foto'), 'caption' => text_field('Onderschrift'),
            'size' => select_field('Breedte', ['full' => 'Volle breedte', 'medium' => 'Half', 'small' => 'Klein']),
        ]],
        'subheading' => ['label' => 'Tussenkop', 'fields' => ['title' => text_field('Kop', true), 'spaced' => check_field('Extra ruimte erboven')]],
        'buttons' => ['label' => 'Knoppen', 'fields' => ['items' => button_list()]],
        'link' => ['label' => 'Losse link', 'fields' => ['label' => text_field('Tekst', true), 'href' => link_field(), 'icon' => icon_field()]],
        'cards' => ['label' => 'Kaarten', 'fields' => [
            'columns' => select_field('Naast elkaar', ['3' => 'Drie', '2' => 'Twee']),
            'items' => list_field('Kaarten', 'Kaart', [
                'icon' => icon_field(), 'eyebrow' => text_field('Klein opschrift'), 'title' => text_field('Kop', true),
                'figure' => text_field('Groot getal'), 'text' => area_field('Tekst'),
                'checks' => ['type' => 'lines', 'label' => 'Vinklijst, één punt per regel'],
                'links' => list_field('Links', 'Link', ['label' => text_field('Tekst', true), 'href' => link_field()]),
            ]),
        ]],
        'tiles' => ['label' => 'Tegels', 'fields' => [
            'layout' => select_field('Indeling', ['grid' => 'Naast elkaar', 'stack' => 'Onder elkaar']),
            'items' => list_field('Tegels', 'Tegel', ['icon' => icon_field(), 'title' => text_field('Kop', true), 'text' => text_field('Omschrijving'), 'href' => link_field()]),
        ]],
        'features' => ['label' => 'Fototegels', 'fields' => [
            'items' => list_field('Tegels', 'Tegel', ['image' => image_field('Foto', true), 'title' => text_field('Kop', true), 'text' => text_field('Omschrijving'), 'href' => link_field()]),
        ]],
        'checks' => ['label' => 'Vinklijst', 'fields' => [
            'icon' => icon_field(), 'split' => check_field('Over twee kolommen verdelen'),
            'items' => ['type' => 'lines', 'label' => 'Punten, één per regel', 'required' => true],
        ]],
        'iconlist' => ['label' => 'Lijst met eigen pictogrammen', 'fields' => [
            'items' => list_field('Regels', 'Regel', ['icon' => icon_field(), 'text' => area_field('Tekst', true)]),
        ]],
        'facts' => ['label' => 'Opsomming met kopjes', 'fields' => ['stacked' => check_field('Kopje boven de tekst'), 'items' => $titled()]],
        'steps' => ['label' => 'Stappen of tijdlijn', 'fields' => [
            'style' => select_field('Uiterlijk', ['steps' => 'Genummerde stappen', 'timeline' => 'Tijdlijn', 'sequence' => 'Korte reeks']),
            'pad' => check_field('Nummers met voorloopnul (01)'),
            'items' => list_field('Stappen', 'Stap', ['eyebrow' => text_field('Klein opschrift'), 'title' => text_field('Kop', true), 'text' => area_field('Tekst')]),
        ]],
        'table' => ['label' => 'Tabel', 'fields' => [
            'caption' => text_field('Omschrijving voor schermlezers', true),
            'head' => text_field('Kolomkoppen, gescheiden door |', true),
            'rows' => ['type' => 'lines', 'label' => 'Rijen, één per regel, cellen gescheiden door |', 'required' => true],
        ]],
        'accordion' => ['label' => 'Uitklaplijst', 'fields' => [
            'title' => text_field('Kop boven de groep'),
            'exclusive' => check_field('Hooguit één vraag tegelijk open'),
            'items' => list_field('Vragen', 'Vraag', [
                'question' => text_field('Vraag', true), 'answer' => area_field('Antwoord', true), 'source' => area_field('Bronvermelding'),
            ]),
        ]],
        'persons' => ['label' => 'Personen', 'fields' => [
            'items' => list_field('Personen', 'Persoon', ['image' => image_field('Foto'), 'name' => text_field('Naam', true), 'role' => text_field('Functie'), 'email' => text_field('E-mailadres')]),
        ]],
        'contacts' => ['label' => 'Contactlijst', 'fields' => [
            'items' => list_field('Contacten', 'Contact', ['label' => text_field('Onderwerp', true), 'email' => text_field('E-mailadres', true)]),
        ]],
        'documents' => ['label' => 'Documentenlijst', 'fields' => [
            'items' => list_field('Documenten en links', 'Regel', ['label' => text_field('Titel', true), 'href' => link_field(), 'type' => text_field('Soort (leeg: automatisch)')]),
        ]],
        'metrics' => ['label' => 'Grote cijfers', 'fields' => [
            'items' => list_field('Cijfers', 'Cijfer', ['term' => text_field('Opschrift', true), 'value' => text_field('Cijfer', true), 'unit' => text_field('Eenheid'), 'note' => text_field('Toelichting')]),
        ]],
        'kinds' => ['label' => 'Begrippenlijst', 'fields' => ['items' => $titled('Begrip')]],
        'note' => ['label' => 'Kader', 'fields' => [
            'icon' => icon_field(), 'title' => text_field('Kop', true), 'text' => area_field('Tekst'),
            'items' => ['type' => 'lines', 'label' => 'Punten, één per regel'], 'items_icon' => icon_field('Pictogram voor de punten'), 'buttons' => button_list(),
        ]],
        'source' => ['label' => 'Bronvermelding', 'fields' => ['text' => area_field('Tekst', true)]],
        'weapon_facts' => ['label' => 'Regels per wapen (tabbladen)', 'fields' => [
            'items' => list_field('Wapens', 'Wapen', ['name' => text_field('Wapen', true), 'facts' => list_field('Regels', 'Regel', ['term' => text_field('Kop', true), 'value' => text_field('Tekst', true)])]),
        ]],
        'penalties' => ['label' => 'Kaarten (straffen)', 'fields' => [
            'items' => list_field('Kaarten', 'Kaart', ['color' => select_field('Kleur', ['yellow' => 'Geel', 'red' => 'Rood', 'black' => 'Zwart']), 'title' => text_field('Kop', true), 'text' => area_field('Tekst', true)]),
        ]],
        'clock' => ['label' => 'Klok', 'fields' => ['value' => text_field('Getal', true), 'unit' => text_field('Eenheid', true), 'text' => text_field('Toelichting', true), 'bold' => text_field('Vette regel')]],
        'passivity' => ['label' => 'Gevolgen per keer', 'fields' => [
            'items' => list_field('Regels', 'Regel', ['color' => select_field('Kleur', ['red' => 'Rood', 'black' => 'Zwart', 'yellow' => 'Geel']), 'moment' => text_field('Moment', true), 'title' => text_field('Kop', true), 'text' => area_field('Tekst', true)]),
        ]],
        'score' => ['label' => 'Scorevoorbeeld', 'fields' => ['label' => text_field('Opschrift', true), 'before' => text_field('Stand ervoor', true), 'after' => text_field('Stand erna', true), 'note' => text_field('Toelichting')]],
        'ages' => ['label' => 'Leeftijdscategorieën', 'fields' => [
            'items' => list_field('Categorieën', 'Categorie', ['code' => text_field('Code', true), 'title' => text_field('Naam', true), 'text' => text_field('Leeftijd')]),
        ]],
        'topsport_news' => ['label' => 'Laatste topsportnieuws (automatisch)', 'fields' => []],
    ];
    if ($columns) {
        $types['columns'] = ['label' => 'Twee kolommen', 'fields' => [
            'style' => select_field('Verdeling', ['grid' => 'Gelijk', 'split' => 'Eerste kolom breder']),
            'items' => ['type' => 'list', 'label' => 'Kolommen', 'item' => 'Kolom', 'max' => 2, 'fields' => [
                'title' => text_field('Kop'), 'subtitle' => check_field('Kleine kop'),
                'parts' => ['type' => 'parts', 'label' => 'Onderdelen', 'columns' => false],
            ]],
        ]];
    }
    return $cache[(int) $columns] = $types;
}

function block_types(): array
{
    static $types = null;
    if ($types !== null) {
        return $types;
    }
    $anchor = ['type' => 'hidden', 'label' => 'Anker'];
    $menu = text_field('Naam in "Snel naar" (leeg: niet opnemen)');
    $background = select_field('Achtergrond', ['none' => 'Wit', 'subtle' => 'Lichtgrijs', 'inverse' => 'Donker']);
    return $types = [
        // 'fixed': hoort bij een pagina met eigen opbouw; niet toe te voegen, te verplaatsen of te verwijderen.
        'hero' => ['label' => 'Openingsbeeld', 'fixed' => true, 'fields' => [
            'title' => text_field('Titel', true), 'accent' => text_field('Uitgelicht laatste woord'), 'intro' => area_field('Inleiding'),
            'image' => image_field('Achtergrondfoto', true), 'actions' => button_list(),
        ]],
        'stats' => ['label' => 'Cijfers', 'fixed' => true, 'fields' => [
            'title' => text_field('Omschrijving voor schermlezers', true),
            'items' => list_field('Cijfers', 'Cijfer', ['term' => text_field('Opschrift', true), 'value' => text_field('Cijfer', true), 'note' => text_field('Toelichting')]),
        ]],
        'home_news' => ['label' => 'Kop boven het nieuws', 'fixed' => true, 'fields' => ['title' => text_field('Kop', true), 'button' => text_field('Tekst van de link', true)]],
        'home_events' => ['label' => 'Kop boven de wedstrijden', 'fixed' => true, 'fields' => ['title' => text_field('Kop', true), 'button' => text_field('Tekst van de link', true)]],
        'calendar_header' => ['label' => 'Paginakop van de kalender', 'fixed' => true, 'fields' => [
            'image' => image_field('Grote foto', true), 'image_alt' => text_field('Beschrijving van de foto'),
            'title' => text_field('Titel', true), 'intro' => area_field('Inleiding', true),
            'nk_title' => text_field('Titel bij kampioenschappen', true), 'nk_intro' => area_field('Inleiding bij kampioenschappen', true),
            'nk_description' => area_field('Omschrijving voor zoekmachines bij kampioenschappen', true),
        ]],
        'calendar_help' => ['label' => 'Hulp onder de kalender', 'fixed' => true, 'fields' => [
            'title' => text_field('Kop', true), 'text' => area_field('Tekst'), 'label' => text_field('Tekst van de knop', true), 'href' => link_field(),
        ]],
        'header' => ['label' => 'Paginakop', 'fields' => [
            'anchor' => $anchor, 'menu' => $menu,
            'style' => select_field('Soort kop', ['media' => 'Grote foto', 'layout' => 'Foto naast de tekst', 'mosaic' => 'Drie kleine foto’s', 'plain' => 'Zonder foto']),
            'crumb' => text_field('Naam in het kruimelpad', true),
            'eyebrow' => text_field('Klein opschrift boven de titel'),
            'title' => text_field('Titel', true),
            'intro' => area_field('Inleiding'),
            'actions' => button_list(),
            'image' => image_field('Grote foto'),
            'image_alt' => text_field('Beschrijving van de grote foto'),
            'image_position' => text_field('Uitsnede van de grote foto, bijvoorbeeld 50% 15%') + ['pattern' => '~^(\d{1,3}% \d{1,3}%)?$~D'],
            'mosaic' => ['type' => 'list', 'label' => 'Kleine foto’s', 'item' => 'Foto', 'max' => 3, 'fields' => ['image' => image_field('Foto', true)]],
        ]],
        'section' => ['label' => 'Sectie', 'fields' => [
            'anchor' => $anchor, 'menu' => $menu,
            'layout' => select_field('Indeling', ['normal' => 'Gewoon', 'grid' => 'Kop naast de kaarten', 'rules' => 'Kop links, inhoud rechts', 'faq' => 'Vragen met kader erboven']),
            'background' => $background,
            'tight' => check_field('Dicht onder het vorige blok'),
            'width' => select_field('Breedte', ['normal' => 'Breed', 'narrow' => 'Smal', 'reading' => 'Leesbreedte']),
            'heading' => select_field('Soort kop', ['block' => 'Gewoon', 'plain' => 'Groot', 'head' => 'Groot met opschrift']),
            'eyebrow' => text_field('Klein opschrift boven de kop'),
            'title' => text_field('Kop'),
            'intro' => area_field('Inleiding'),
            'intro_spaced' => check_field('Extra ruimte onder de inleiding'),
            'button_label' => text_field('Link naast de kop: tekst'),
            'button_href' => link_field('Link naast de kop: adres', false),
            'parts' => ['type' => 'parts', 'label' => 'Onderdelen', 'columns' => true],
            'split' => select_field('Zijkader', ['split' => 'Naast de tekst', 'content' => 'Naast de tekst, smal', 'reverse' => 'Naast de tekst, op mobiel erboven']),
            'aside' => ['type' => 'parts', 'label' => 'Zijkader (leeg: geen)', 'only' => ['note', 'tiles']],
        ]],
        'cta' => ['label' => 'Oproep', 'fields' => [
            'anchor' => $anchor, 'menu' => $menu,
            'style' => select_field('Uiterlijk', ['closing' => 'Tekst met knoppen', 'next' => 'Volgende stap']),
            'background' => $background,
            'eyebrow' => text_field('Klein opschrift'),
            'title' => text_field('Kop', true),
            'text' => area_field('Tekst'),
            'auto' => select_field('Automatische regel', ['' => 'Geen', 'international' => 'Bijgewerkt op (internationale aanmeldingen)']),
            'buttons' => button_list(),
        ]],
        'weapons' => ['label' => 'Wapens (tabbladen)', 'fields' => [
            'anchor' => $anchor, 'menu' => $menu,
            'eyebrow' => text_field('Klein opschrift'), 'title' => text_field('Kop', true),
            'items' => list_field('Wapens', 'Wapen', [
                'name' => text_field('Naam', true), 'kind' => text_field('Soort wapen', true), 'image' => image_field('Foto', true), 'image_alt' => text_field('Beschrijving van de foto'),
                'lead' => area_field('Uitleg', true), 'highlight_title' => text_field('Uitgelicht: kop'), 'highlight_text' => area_field('Uitgelicht: tekst'),
                'columns' => list_field('Kolommen', 'Kolom', ['icon' => icon_field(), 'title' => text_field('Kop', true), 'text' => area_field('Tekst', true)]),
                'facts' => list_field('Kenmerken', 'Kenmerk', ['term' => text_field('Kop', true), 'value' => text_field('Tekst', true)]),
            ]),
        ]],
        'rankings' => ['label' => 'Ranglijsten', 'fields' => [
            'anchor' => $anchor, 'menu' => $menu,
            'title' => text_field('Kop', true),
            'items' => list_field('Wapens', 'Wapen', ['name' => text_field('Wapen', true), 'rows' => list_field('Categorieën', 'Categorie', [
                'category' => text_field('Categorie', true), 'men' => link_field('Adres heren', false), 'women' => link_field('Adres dames', false),
            ])]),
            'note' => area_field('Toelichting'),
            'help_title' => text_field('Onderaan: kop'), 'help_text' => area_field('Onderaan: tekst'), 'help_buttons' => button_list('Onderaan: knoppen'),
        ]],
        'checklist' => ['label' => 'Vinklijst in kolommen', 'fields' => [
            'label' => text_field('Omschrijving voor schermlezers', true),
            'icon' => icon_field(),
            'columns' => ['type' => 'list', 'label' => 'Kolommen', 'item' => 'Kolom', 'max' => 2, 'fields' => [
                'title' => text_field('Kop', true), 'text' => area_field('Tekst'),
                'items' => ['type' => 'lines', 'label' => 'Punten, één per regel'],
                'split' => check_field('Lijst over twee kolommen verdelen'),
            ]],
        ]],
        'documents' => ['label' => 'Documenten in groepen', 'fields' => [
            'style' => select_field('Uiterlijk', ['documents' => 'Documenten', 'links' => 'Lijst met pijlen']),
            'groups' => list_field('Groepen', 'Groep', [
                'title' => text_field('Kop', true),
                'items' => list_field('Documenten en links', 'Regel', ['label' => text_field('Titel', true), 'href' => link_field('Bestand (uploads/… of docs/…), pagina (/…) of https-adres')]),
            ]),
        ]],
    ];
}

/** Intern pad, anker, bestand in public/docs of public/uploads, https, mailto of tel. */
function valid_link(string $href): bool
{
    return (bool) preg_match('~^(/(?!/)[^\s\\\\]*|#[\w-]+|(docs|uploads)/(?!.*\.\.)[^\s\\\\]+|https://\S+|mailto:\S+@\S+|tel:\+?[\d-]+)$~D', $href);
}

/** @return array{string,bool} Ge-escaped adres, en of het in een nieuw venster opent (bestanden en andere sites). */
function link_target(string $href): array
{
    if (!valid_link($href)) {
        return ['#', false];
    }
    if (str_starts_with($href, '/')) {
        return [url($href), false];
    }
    return [asset($href), str_starts_with($href, 'https:') || str_starts_with($href, 'docs/') || str_starts_with($href, 'uploads/')];
}

/** Een link; $body is al veilige HTML. Met $announce krijgen schermlezers te horen dat er een venster opent. */
function link_html(string $href, string $body, string $class = '', bool $announce = false): string
{
    [$target, $new] = link_target($href);
    return '<a' . ($class === '' ? '' : " class=\"$class\"") . " href=\"$target\"" . ($new ? ' target="_blank" rel="noopener noreferrer"' : '')
        . (editing() ? ' data-href="' . e($href) . '"' : '') . '>'
        . $body . ($new && $announce ? '<span class="k-visually-hidden"> (opent in nieuw venster)</span>' : '') . '</a>';
}

function button_html(array $button, string $path = ''): string
{
    $icon = $button['icon'] === '' ? '' : icon($button['icon']);
    $label = $path === '' ? e($button['label']) : t("$path.label", $button['label']);
    $html = $button['style'] === 'link'
        ? link_html($button['href'], $icon . $label, 'k-inline-link', true)
        : link_html($button['href'], $icon . '<span>' . $label . '</span>', 'k-btn k-btn--' . $button['style'], true);
    return $path === '' ? $html : substr_replace($html, ed_node($path), 2, 0);
}

/** De knoppen van een lijst, elk op een eigen regel. */
function buttons_html(array $buttons, string $path): string
{
    return implode("\n", array_map(fn ($i, $button) => button_html($button, "$path.$i"), array_keys($buttons), $buttons));
}

/** @return array<string,string> Keuzes voor een pictogramveld. */
function icon_options(): array
{
    static $options = null;
    if ($options !== null) {
        return $options;
    }
    $names = array_keys(require APP_DIR . '/data/icons.php');
    sort($names);
    return $options = ['' => '(geen)'] + array_combine($names, $names);
}

/** @return list<string> Afbeeldingen die gekozen kunnen worden. */
function available_images(): array
{
    static $images = null;
    if ($images === null) {
        // Alleen de uploads: images/ hoort bij de vormgeving van de site.
        $files = array_filter(glob(PUBLIC_DIR . '/uploads/*.{jpg,png,webp}', GLOB_BRACE) ?: [], fn ($file) => !is_variant($file));
        $images = array_map(fn ($file) => substr($file, strlen(PUBLIC_DIR) + 1), $files);
    }
    return $images;
}

/** De soorten onderdelen die in een parts-veld mogen. */
function allowed_parts(array $field): array
{
    $types = part_types($field['columns'] ?? false);
    return isset($field['only']) ? array_intersect_key($types, array_flip($field['only'])) : $types;
}

function default_value(array $field): mixed
{
    return match ($field['type']) {
        'list', 'parts', 'lines' => [],
        'checkbox' => false,
        'select' => (string) array_key_first($field['options']),
        default => '',
    };
}

/** Vult ontbrekende velden aan, zodat sjablonen en vergelijkingen op alle velden kunnen rekenen. */
function complete_fields(array $fields, array $data): array
{
    foreach ($fields as $name => $field) {
        $data[$name] ??= default_value($field);
        if ($field['type'] === 'list') {
            $data[$name] = array_map(fn ($item) => complete_fields($field['fields'], $item), $data[$name]);
        } elseif ($field['type'] === 'parts') {
            $types = allowed_parts($field);
            $data[$name] = array_values(array_map(
                fn ($part) => complete_fields($types[$part['type']]['fields'], $part),
                array_filter($data[$name], fn ($part) => isset($types[$part['type'] ?? '']))
            ));
        }
    }
    return $data;
}

function complete_page(array $data): array
{
    foreach ($data['blocks'] as &$block) {
        if (isset(block_types()[$block['type']])) {
            $block = complete_fields(block_types()[$block['type']]['fields'], $block);
        }
    }
    return $data;
}

/** Zet de waarden uit een formulier van een lijst om naar de vorm van de velden; onbekende velden vervallen. */
function clean_fields(array $fields, mixed $input): array
{
    $input = is_array($input) ? $input : [];
    $result = [];
    foreach ($fields as $name => $field) {
        $value = $input[$name] ?? null;
        $text = is_string($value) ? trim(str_replace("\r\n", "\n", $value)) : '';
        $result[$name] = match ($field['type']) {
            'checkbox' => $value === '1',
            'select' => isset($field['options'][$text]) ? $text : (string) array_key_first($field['options']),
            default => $text,
        };
    }
    return $result;
}

/**
 * @param bool $complete Ook verplichte velden controleren; dat gebeurt pas bij publiceren.
 * @return list<string>
 */
function field_errors(array $fields, array $data, bool $complete, string $where = ''): array
{
    $errors = [];
    foreach ($fields as $name => $field) {
        $value = $data[$name] ?? default_value($field);
        $label = $where . $field['label'];
        if ($field['type'] === 'list') {
            if (isset($field['max']) && count($value) > $field['max']) {
                $errors[] = "$label: hooguit {$field['max']}.";
            }
            foreach ($value as $i => $item) {
                $errors = [...$errors, ...field_errors($field['fields'], $item, $complete, "$where{$field['item']} " . ($i + 1) . ', ')];
            }
        } elseif ($field['type'] === 'parts') {
            $types = allowed_parts($field);
            foreach ($value as $i => $part) {
                $errors = [...$errors, ...field_errors($types[$part['type']]['fields'], $part, $complete, $where . $types[$part['type']]['label'] . ' ' . ($i + 1) . ', ')];
            }
        } elseif ($value === '' || $value === []) {
            if ($complete && !empty($field['required'])) {
                $errors[] = "$label: vul dit veld in.";
            }
        } elseif ($field['type'] === 'link' && !valid_link($value)) {
            $errors[] = "$label: gebruik een adres dat begint met /, docs/, uploads/, https://, mailto: of tel:.";
        } elseif ($field['type'] === 'image' && !in_array($value, available_images(), true)) {
            $errors[] = "$label: deze afbeelding bestaat niet.";
        } elseif ($field['type'] === 'date' && !(preg_match('~^(\d{4})-(\d\d)-(\d\d)$~D', $value, $m) && checkdate((int) $m[2], (int) $m[3], (int) $m[1]))) {
            $errors[] = "$label: geen geldige datum.";
        } elseif (isset($field['pattern']) && !preg_match($field['pattern'], $value)) {
            $errors[] = "$label: de waarde heeft niet de juiste vorm.";
        }
    }
    return $errors;
}

/** Opmaak die de editor kan toekennen: [tekst]{serif large orange mark-yellow}. */
const TEXT_STYLES = [
    'serif', 'sans', 'small', 'large', 'xlarge', 'italic', 'navy', 'blue', 'orange', 'gray', 'red', 'green',
    'mark-yellow', 'mark-orange', 'mark-blue', 'mark-green',
];

/** Een stuk dat de editor als één geheel behandelt en letterlijk terugschrijft. */
function ed_token(string $source, string $html): string
{
    return editing() ? '<ed-token contenteditable="false" data-src="' . e($source) . '">' . $html . '</ed-token>' : $html;
}

/** ![beschrijving](uploads/foto.jpg){right small}; niet na een \, dan is het gewone tekst. */
const INLINE_IMAGE = '~(?<!\\\\)!\[((?:\\\\.|[^\[\]\\\\\n])*)\]\(((?:uploads|images)/(?![^)]*\.\.)[\w./-]+\.(?:jpe?g|png|webp))\)(?:\{([a-z ]*)\})?~';

/** Een afbeelding in de tekst. Zonder opgegeven plek staat zij rechts. */
function inline_image(string $path, string $alt, string $options): string
{
    $options = explode(' ', $options);
    $class = 'k-img';
    $class .= ' k-img--' . (array_values(array_intersect(['left', 'center'], $options))[0] ?? 'right');
    foreach (array_intersect(['small', 'large'], $options) as $size) {
        $class .= " k-img--$size";
    }
    $credit = photo_credit($path);
    $width = in_array('large', $options, true) ? '448px' : (in_array('small', $options, true) ? '160px' : '288px');
    // Op een telefoon wordt de foto zo breed als het scherm.
    $sizes = in_array('small', $options, true) ? $width : "(min-width: 40rem) $width, 100vw";
    // Een eigen element, zodat de opmaak voor span-elementen in de blokken er niet op van toepassing is.
    return "<k-img class=\"$class\"><img " . image_src($path, $sizes) . ' alt="' . e($alt) . '" loading="lazy">'
        . ($credit ? '<small>' . e($credit) . '</small>' : '') . '</k-img>';
}

/**
 * Ge-escapede tekst met **vet**, _cursief_, [tekst](link), [tekst]{opmaak}, ![beschrijving](foto) en :pictogram: in de linktekst.
 * Met een \ ervoor is een teken gewoon tekst. Een link die op zijn eigen staat, wordt als losse link
 * opgemaakt. {aantal-verenigingen} en {aantal-locaties} tellen de clubs.
 */
function markup(string $text, bool $standalone = true): string
{
    // Alles wat niet meer bewerkt mag worden, staat tijdelijk opzij.
    $kept = [];
    $keep = function (string $html) use (&$kept): string {
        $kept[] = $html;
        return "\x02" . (count($kept) - 1) . "\x02";
    };
    $text = str_replace("\x02", '', $text);
    $alone = $standalone && preg_match('~^\s*\[[^\]\n]+\]\([^)\s]+\)\s*$~D', $text);
    $text = (string) preg_replace_callback(INLINE_IMAGE, function ($m) use ($keep) {
        $alt = (string) preg_replace('~\\\\(.)~', '$1', $m[1]);
        return $keep(ed_token($m[0], inline_image($m[2], $alt, $m[3] ?? '')));
    }, $text);
    $text = (string) preg_replace_callback('~\\\\([\\\\*_\[\]{}#!-])~', fn ($m) => $keep($m[1]), $text);

    $html = e($text);
    foreach (['{aantal-verenigingen}' => fn () => count(unique_clubs()), '{aantal-locaties}' => fn () => count(club_locations())] as $token => $count) {
        if (str_contains($html, $token)) {
            $html = str_replace($token, $keep(ed_token($token, (string) $count())), $html);
        }
    }

    do {
        $before = $html;
        $html = (string) preg_replace_callback('~\[([^\[\]]*)\]\{([a-z -]+)\}~', function ($m) use ($keep) {
            $classes = array_map(
                fn ($style) => str_starts_with($style, 'mark-') ? 'k-m-' . substr($style, 5) : "k-t-$style",
                array_intersect(explode(' ', $m[2]), TEXT_STYLES)
            );
            return $classes ? $keep('<span class="' . implode(' ', $classes) . '">') . $m[1] . $keep('</span>') : $m[1];
        }, $html);
        $html = (string) preg_replace_callback('~\[([^\[\]\n]+)\]\(([^)\s]+)\)~', function ($m) use ($alone, $keep) {
            $href = htmlspecialchars_decode($m[2], ENT_QUOTES);
            if (!valid_link($href)) {
                return $m[0];
            }
            $label = preg_replace_callback(
                '~:([a-z0-9-]+):~',
                fn ($i) => isset(icon_options()[$i[1]]) ? $keep(ed_token($i[0], icon($i[1]))) : $i[0],
                $m[1]
            );
            [$open, $close] = explode("\x03", link_html($href, "\x03", $alone ? 'k-inline-link' : '', $alone), 2);
            return $keep($open) . $label . $keep($close);
        }, $html);
    } while ($html !== $before);

    $html = (string) preg_replace('~\*\*(.+?)\*\*~', '<strong>$1</strong>', $html);
    $html = (string) preg_replace('~(?<![\p{L}\p{N}_])_(?![\s_])(.+?)(?<![\s_])_(?![\p{L}\p{N}_])~u', '<em>$1</em>', $html);

    // Een bewaard stuk kan zelf naar een eerder bewaard stuk verwijzen.
    while (str_contains($html, "\x02")) {
        $html = (string) preg_replace_callback('~\x02(\d+)\x02~', fn ($m) => $kept[(int) $m[1]], $html);
    }
    return $html;
}

/**
 * Meerdere alinea's: een lege regel scheidt ze, regels met "- " vormen een opsomming en "## " is een
 * tussenkop. $class komt op elke alinea. Met $bareLinks krijgt een link op zijn eigen geen alinea om zich heen.
 */
function markup_blocks(string $text, string $class = '', bool $bareLinks = false): string
{
    $attribute = $class === '' ? '' : " class=\"$class\"";
    $html = '';
    foreach (preg_split('~\n\s*\n~', trim($text), -1, PREG_SPLIT_NO_EMPTY) ?: [] as $chunk) {
        $chunk = trim($chunk);
        if (str_starts_with($chunk, '## ')) {
            $html .= '<h2>' . e(substr($chunk, 3)) . "</h2>\n";
        } elseif (str_starts_with($chunk, '- ')) {
            $items = preg_split('~^- ~m', $chunk, -1, PREG_SPLIT_NO_EMPTY) ?: [];
            $html .= "<ul>\n" . implode('', array_map(fn ($item) => '<li>' . markup(trim($item)) . "</li>\n", $items)) . "</ul>\n";
        } else {
            $body = nl2br(markup($chunk), false);
            $html .= $bareLinks && str_starts_with($body, '<a class="k-inline-link"') ? "$body\n" : "<p$attribute>$body</p>\n";
        }
    }
    return $html;
}

/**
 * @param array<string,mixed> $context Waar het onderdeel staat; zie templates/blocks/section.php.
 * @param string $at Pad van de lijst met onderdelen.
 */
function render_parts(array $parts, array $context = [], string $at = ''): void
{
    foreach ($parts as $index => $part) {
        $path = "$at.$index";
        // display: contents in de editor, zodat de opmaak gelijk blijft aan die van de site.
        echo editing() ? '<ed-part data-node="' . e($path) . '" data-type="' . e($part['type']) . "\">\n" : '';
        require TEMPLATE_DIR . "/parts/{$part['type']}.php";
        echo editing() ? "</ed-part>\n" : '';
    }
    if (!$parts && editing()) {
        echo '<ed-empty data-list="' . e($at) . '">Sleep hier een onderdeel naartoe</ed-empty>';
    }
}

/** @param string $after Extra HTML van een pagina onder de tekst van de paginakop. */
function render_block(array $block, array $data, int $position, string $after = ''): void
{
    $path = "blocks.$position";
    require TEMPLATE_DIR . "/blocks/{$block['type']}.php";
}

/** "Snel naar", opgebouwd uit de blokken met een naam daarvoor. */
function section_menu(array $blocks): void
{
    $items = array_filter($blocks, fn ($block) => ($block['menu'] ?? '') !== '' && $block['anchor'] !== '');
    if (!$items) {
        return;
    }
    require TEMPLATE_DIR . '/blocks/menu.php';
}

function render_blocks(array $data): void
{
    $blocks = array_values(array_filter(complete_page($data)['blocks'], fn ($block) => isset(block_types()[$block['type']])));
    // Een nieuw blok heeft nog geen anker.
    foreach ($blocks as $i => &$block) {
        if (isset($block['anchor']) && $block['anchor'] === '') {
            $block['anchor'] = 'blok-' . ($i + 1);
        }
    }
    unset($block);
    echo '<div class="k-ds' . (empty($data['class']) ? '' : ' ' . e($data['class'])) . "\">\n";
    foreach ($blocks as $position => $block) {
        render_block($block, $data, $position);
        if ($position === 0) {
            section_menu($blocks);
        }
    }
    echo "</div>\n";
}

/** Eén regel in een documentenlijst. Zonder opgegeven soort volgt die uit het adres. */
function render_document(array $item, string $path = ''): void
{
    if (!valid_link($item['href'])) {
        return;
    }
    $internal = str_starts_with($item['href'], '/');
    $type = $item['type'] ?? '';
    if ($type === '') {
        $type = $internal ? 'Pagina' : (strtoupper(pathinfo((string) parse_url($item['href'], PHP_URL_PATH), PATHINFO_EXTENSION)) ?: 'Link');
        if (!$internal && !preg_match('~^(docs|uploads)/~', $item['href']) && $type !== 'PDF') {
            $type = 'Link';
        }
    }
    $body = icon($internal ? 'arrow-right' : 'file-text') . '<span>' . ($path === '' ? e($item['label']) : t("$path.label", $item['label'])) . '</span><span class="k-rule-documents__type">' . e($type) . '</span>';
    echo '<li' . ($path === '' ? '' : ed_node($path)) . '>' . link_html($item['href'], $body) . "</li>\n";
}
