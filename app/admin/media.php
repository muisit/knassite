<?php
// Foto's en bestanden uploaden, indelen in categorieën en beheren (admin en editor).
declare(strict_types=1);

require_once APP_DIR . '/media.php';
require_once APP_DIR . '/news_photos.php';
require_once APP_DIR . '/pages.php';
require_once APP_DIR . '/lists.php';

/** @return bool False als het bestand niet bestaat. */
function media_route(array $user, ?int $id, bool $post): bool
{
    if ($id === null) {
        media_overview($user, $post);
        return true;
    }
    $media = find_media($id);
    if (!$media) {
        return false;
    }
    media_edit($user, $media, $post);
    return true;
}

/** Keuzelijst met alle categorieën. $none is de tekst van de lege keuze. */
function category_select(string $name, array $tree, ?int $selected, string $none = '(geen categorie)'): void
{
    echo '<select id="' . e($name) . '" name="' . e($name) . '"><option value="">' . e($none) . '</option>';
    foreach ($tree as $category) {
        echo '<option value="' . $category['id'] . '"' . ($category['id'] === $selected ? ' selected' : '') . '>' . e($category['path']) . '</option>';
    }
    echo '</select>';
}

/** Eén regel van de mappenboom. $toggle is de knop om de subcategorieën in of uit te klappen. */
function folder_row(string $filter, string $label, int $count, bool $current, string $toggle = '<span class="toggle-space"></span>'): void
{
    // data-drop: hierheen kunnen bestanden gesleept worden.
    echo '<div class="folder">' . $toggle . '<a data-drop="' . e($filter) . '" draggable="false" href="' . url('/admin/media' . ($filter === '' ? '' : "?category=$filter")) . '"'
        . ($current ? ' aria-current="page"' : '') . '>'
        . '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 20a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2h-7.9a2 2 0 0 1-1.69-.9L9.6 3.9A2 2 0 0 0 7.93 3H4a2 2 0 0 0-2 2v13a2 2 0 0 0 2 2Z"/></svg>'
        . '<span class="name">' . e($label) . '</span><span class="count">' . $count . '</span></a></div>';
}

/** De categorieën onder $parent als geneste lijst. */
function folder_tree(array $tree, ?int $parent, string $filter): void
{
    $children = array_filter($tree, fn ($category) => $category['parent_id'] === $parent);
    if (!$children) {
        return;
    }
    echo '<ul' . ($parent === null ? '' : ' id="folder-' . $parent . '"') . '>';
    foreach ($children as $category) {
        $id = $category['id'];
        $toggle = count(category_branch($tree, $id)) > 1
            ? '<button type="button" class="toggle" data-folder="' . $id . '" aria-controls="folder-' . $id . '" aria-expanded="true" aria-label="' . e($category['name']) . ' in- of uitklappen"></button>'
            : '<span class="toggle-space"></span>';
        echo '<li>';
        folder_row((string) $id, $category['name'], $category['files'], $filter === (string) $id, $toggle);
        folder_tree($tree, $id, $filter);
        echo '</li>';
    }
    echo '</ul>';
}

/** Een gekozen categorie uit een formulier; leeg is 'zonder categorie'. */
function posted_category(string $key): ?int
{
    $value = post_param($key);
    if ($value === '') {
        return null;
    }
    // Onzin wordt een nummer dat niet bestaat, zodat de controle het afwijst.
    return ctype_digit($value) && strlen($value) <= 9 ? (int) $value : 0;
}

/** @return list<int> De aangevinkte bestanden. */
function posted_ids(): array
{
    $ids = is_array($_POST['ids'] ?? null) ? $_POST['ids'] : [];
    return array_values(array_map(intval(...), array_filter($ids, fn ($id) => is_string($id) && ctype_digit($id))));
}

function media_overview(array $user, bool $post): void
{
    $tree = category_tree();
    // De geopende map: '' is het bovenste niveau (bestanden zonder categorie), anders een categorie.
    $filter = query_param('category');
    if (!isset($tree[(int) $filter])) {
        $filter = '';
    }
    $here = '/admin/media' . ($filter === '' ? '' : "?category=$filter");

    $form = ['title' => '', 'alt' => '', 'credit' => ''];
    $category = $post ? posted_category('category') : (isset($tree[(int) $filter]) ? (int) $filter : null);
    $errors = [];
    if ($post) {
        try {
            if (post_param('op') === 'move') {
                $ids = posted_ids();
                if (!$ids) {
                    flash('Vink eerst een of meer bestanden aan.', 'error');
                } else {
                    $count = move_media($ids, posted_category('target'));
                    flash($count === 1 ? '1 bestand verplaatst.' : "$count bestanden verplaatst.");
                }
                admin_redirect($here);
                return;
            }
            foreach ($form as $key => $_) {
                $form[$key] = trim(post_param($key));
            }
            $id = store_upload($_FILES['file'] ?? [], $form['title'], $form['alt'], $form['credit'], $user['id'], $category);
            flash('Het bestand is geüpload: ' . find_media($id)['path']);
            admin_redirect($here);
            return;
        } catch (UploadException | CategoryException $error) {
            $errors = [$error->getMessage()];
        }
    }

    // Zoals in een verkenner: een map toont alleen haar eigen bestanden, niet die van de mappen eronder.
    $all = list_media();
    $open = $filter === '' ? null : (int) $filter;
    $items = array_values(array_filter($all, fn ($item) => ($item['category_id'] === null ? null : (int) $item['category_id']) === $open));
    $rootCount = count(array_filter($all, fn ($item) => $item['category_id'] === null));
    admin_render('media', [
        'title' => 'Foto’s en bestanden', 'user' => $user, 'items' => $items, 'form' => $form, 'errors' => $errors, 'wide' => true,
        'uploadFailed' => $errors !== [] && post_param('op') !== 'move', 'tree' => $tree, 'filter' => $filter, 'rootCount' => $rootCount, 'here' => $here, 'category' => $category,
    ]);
}

function media_edit(array $user, array $media, bool $post): void
{
    $error = null;
    $newsPhoto = is_news_photo($media['path']);
    $usage = [
        ...array_map(fn ($name) => ['path' => "/admin/pages/$name", 'title' => find_page($name)['draft']['title']], media_usage($media['path'])),
        ...list_usage($media['path']),
        // Een nieuwsfoto blijft zolang een bericht haar toont; andere foto's vallen dan terug op een vervanger.
        ...$newsPhoto ? array_map(fn ($news) => ['path' => article_path($news['id']), 'title' => "Nieuws: {$news['title']}"], news_photo_usage()[$media['path']] ?? []) : [],
    ];
    if ($post && post_param('op') === 'delete') {
        if ($usage) {
            $error = 'Dit bestand wordt nog gebruikt en kan niet worden verwijderd.';
        } else {
            try {
                delete_media($media);
                flash("{$media['title']} is verwijderd.");
                admin_redirect('/admin/media');
                return;
            } catch (UploadException $exception) {
                $error = $exception->getMessage();
            }
        }
    } elseif ($post) {
        $title = trim(post_param('title'));
        if ($title === '') {
            $error = 'Vul een titel in.';
        } else {
            try {
                move_media([(int) $media['id']], posted_category('category'));
                update_media($media['id'], $title, trim(post_param('alt')), trim(post_param('credit')));
                flash('Opgeslagen.');
                admin_redirect("/admin/media/{$media['id']}");
                return;
            } catch (CategoryException $exception) {
                $error = $exception->getMessage();
            }
        }
    }
    admin_render('media-edit', [
        'title' => $media['title'], 'user' => $user, 'media' => $media, 'error' => $error,
        'usage' => $usage,
        'inHistory' => media_in_history($media['path']),
        'tree' => category_tree(),
    ]);
}

/** @return bool False als de categorie niet bestaat. */
function categories_route(array $user, ?int $id, bool $post): bool
{
    $tree = category_tree();
    if ($id !== null && !isset($tree[$id])) {
        return false;
    }
    $form = $id === null ? ['name' => '', 'parent_id' => null, 'mark' => null, 'keywords' => ''] : $tree[$id];
    $error = null;
    if ($post) {
        try {
            if ($id !== null && post_param('op') === 'delete') {
                delete_category($id);
                flash("{$tree[$id]['name']} is verwijderd.");
            } else {
                $form = ['name' => trim(post_param('name')), 'parent_id' => posted_category('parent'), 'mark' => post_param('mark') ?: null, 'keywords' => post_param('keywords')] + $form;
                save_category($id, $form['name'], $form['parent_id'], $form['mark'], $form['keywords']);
                flash('Opgeslagen.');
            }
            admin_redirect('/admin/media/categories');
            return true;
        } catch (CategoryException $exception) {
            $error = $exception->getMessage();
        }
    }
    admin_render($id === null ? 'categories' : 'category-edit', [
        'title' => $id === null ? 'Categorieën' : $tree[$id]['path'], 'user' => $user,
        'tree' => $tree, 'id' => $id, 'form' => $form, 'error' => $error,
    ]);
    return true;
}
