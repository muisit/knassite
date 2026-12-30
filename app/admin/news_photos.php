<?php
// Per nieuwsbericht de foto bekijken en kiezen (admin en editor).
declare(strict_types=1);

require_once APP_DIR . '/media.php';
require_once APP_DIR . '/news_photos.php';

function news_photos_page(array $user, bool $post): void
{
    if ($post) {
        if (post_param('op') === 'reassign') {
            $count = assign_news_photos(true);
            flash($count === 1 ? '1 bericht kreeg een andere foto.' : "$count berichten kregen een andere foto.");
        } else {
            $posted = fn (string $key) => array_filter(is_array($_POST[$key] ?? null) ? $_POST[$key] : [], 'is_string');
            // Wat in de lijst al veranderd was, gaat bij opnieuw matchen van één bericht niet verloren.
            $count = choose_news_photos($posted('photo'), $posted('shown'));
            // Eén keuze, direct opgeslagen vanuit de lijst (admin.js).
            if (post_param('op') === 'choose') {
                json_response($count === 1 ? ['saved' => true] : ['error' => 'Niet opgeslagen.'], $count === 1 ? 200 : 422);
                return;
            }
            if (($news = post_param('release')) !== '') {
                $path = release_news_photo($news);
                $title = array_column(list_media(), 'title', 'path')[$path ?? ''] ?? null;
                flash($title === null ? 'De eigen keuze is verwijderd.' : "De eigen keuze is verwijderd. Automatisch gekozen: $title.");
            } elseif (($news = post_param('reset')) === '') {
                flash($count === 1 ? '1 keuze opgeslagen.' : "$count keuzes opgeslagen.");
            } elseif ($path = rematch_news_photo($news)) {
                $title = array_column(list_media(), 'title', 'path')[$path];
                flash("Opnieuw gematcht: $title.");
            } else {
                flash('Er is geen andere foto die bij dit bericht past.', 'error');
            }
        }
        // Na opnieuw matchen van één bericht terug naar die regel, niet naar de bovenkant van de lijst.
        $news = post_param('release') ?: post_param('reset');
        admin_redirect('/admin/news-photos' . ($news === '' ? '' : '#bericht-' . rawurlencode($news)));
        return;
    }

    // Alle foto's uit Bestanden, per categorie; die uit de collectie eerst.
    $tree = category_tree();
    $root = marked_category('collection');
    $collection = $root === null ? [] : category_branch($tree, $root);
    $groups = [];
    foreach ([...$collection, ...array_diff(array_keys($tree), $collection), 0] as $id) {
        $groups[$id] = ['label' => $tree[$id]['path'] ?? 'Zonder categorie', 'photos' => []];
    }
    $photos = [];
    foreach (array_reverse(list_media()) as $media) {
        // Nieuwsfoto's alleen als iemand ze in de collectie heeft gezet: dan kunnen ze ook gekozen worden.
        if ($media['kind'] === 'image' && (!is_news_photo($media['path']) || in_array((int) $media['category_id'], $collection, true))) {
            $groups[(int) $media['category_id']]['photos'][] = $media;
            $photos[(int) $media['id']] = $media;
        }
    }
    admin_render('news-photos', [
        'title' => 'Foto’s bij het nieuws', 'user' => $user, 'wide' => true,
        'items' => news_by_id(), 'links' => news_photo_links(), 'groups' => $groups, 'ids' => array_column($photos, 'id', 'path'),
    ]);
}
