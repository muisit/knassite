<?php
// Foto's en bestanden uploaden en beheren (admin en editor).
declare(strict_types=1);

require_once APP_DIR . '/media.php';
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

function media_overview(array $user, bool $post): void
{
    $form = ['title' => '', 'alt' => '', 'credit' => ''];
    $errors = [];
    if ($post) {
        foreach ($form as $key => $_) {
            $form[$key] = trim(post_param($key));
        }
        try {
            $id = store_upload($_FILES['file'] ?? [], $form['title'], $form['alt'], $form['credit'], $user['id']);
            flash('Het bestand is geüpload: ' . find_media($id)['path']);
            admin_redirect('/admin/media');
            return;
        } catch (UploadException $error) {
            $errors = [$error->getMessage()];
        }
    }
    admin_render('media', [
        'title' => 'Foto’s en bestanden', 'user' => $user, 'items' => list_media(), 'form' => $form, 'errors' => $errors, 'wide' => true,
    ]);
}

function media_edit(array $user, array $media, bool $post): void
{
    $error = null;
    $usage = [
        ...array_map(fn ($name) => ['path' => "/admin/pages/$name", 'title' => find_page($name)['draft']['title']], media_usage($media['path'])),
        ...list_usage($media['path']),
    ];
    if ($post && post_param('op') === 'delete') {
        if ($usage) {
            $error = 'Dit bestand wordt nog gebruikt en kan niet worden verwijderd.';
        } else {
            delete_media($media);
            flash("{$media['title']} is verwijderd.");
            admin_redirect('/admin/media');
            return;
        }
    } elseif ($post) {
        $title = trim(post_param('title'));
        if ($title === '') {
            $error = 'Vul een titel in.';
        } else {
            update_media($media['id'], $title, trim(post_param('alt')), trim(post_param('credit')));
            flash('Opgeslagen.');
            admin_redirect("/admin/media/{$media['id']}");
            return;
        }
    }
    admin_render('media-edit', [
        'title' => $media['title'], 'user' => $user, 'media' => $media, 'error' => $error,
        'usage' => $usage,
        'inHistory' => media_in_history($media['path']),
    ]);
}
