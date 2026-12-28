<?php
// Inhoud van pagina's bewerken, bekijken en publiceren (admin en editor).
declare(strict_types=1);

require_once APP_DIR . '/pages.php';
require_once APP_DIR . '/page_texts.php';
require_once APP_DIR . '/media.php';

/** @return bool False als de pagina niet bestaat. */
function pages_route(array $user, string $name, string $action, ?int $index, bool $post): bool
{
    if ($name === '') {
        admin_render('pages', ['title' => 'Pagina’s', 'user' => $user, 'pages' => list_pages(), 'wide' => true]);
        return true;
    }
    $page = find_page($name);
    if (!$page) {
        return false;
    }
    if ($index !== null) {
        if ($action !== 'blocks' || !isset($page['draft']['blocks'][$index])) {
            return false;
        }
        block_page($user, $page, $index, $post);
        return true;
    }
    if ($action === 'preview') {
        preview_page($page);
        return true;
    }
    if ($action === '') {
        page_overview($user, $page, $post);
        return true;
    }
    if (!$post || !in_array($action, ['blocks', 'publish', 'restore'], true)) {
        return false;
    }
    match ($action) {
        'blocks' => block_action($user, $page),
        'publish' => publish_action($user, $page),
        'restore' => restore_action($user, $page),
    };
    return true;
}

function posted_version(): int
{
    return (int) post_param('version');
}

function store_draft(array $page, array $data, array $user): bool
{
    if (save_draft($page['name'], $data, posted_version(), $user['id'])) {
        return true;
    }
    flash('Niet opgeslagen: iemand anders heeft deze pagina intussen gewijzigd. Maak je wijziging opnieuw.', 'error');
    return false;
}

/** Vaste blokken horen bij een pagina; de paginakop staat er altijd al. */
function addable_block(string $type): bool
{
    return $type !== 'header' && empty(block_types()[$type]['fixed']);
}

/** @return list<string> */
function page_errors(array $data): array
{
    $errors = [];
    foreach (['title' => 'titel', 'description' => 'omschrijving'] as $key => $label) {
        if ($data[$key] === '') {
            $errors[] = "Vul de $label van de pagina in.";
        }
    }
    foreach ($data['blocks'] as $i => $block) {
        $type = block_types()[$block['type']];
        $errors = [...$errors, ...field_errors($type['fields'], $block, true, 'Blok ' . ($i + 1) . " ({$type['label']}), ")];
    }
    return $errors;
}

function page_overview(array $user, array $page, bool $post, array $errors = []): void
{
    $data = $page['draft'];
    if ($post) {
        $data['title'] = trim(post_param('title'));
        $data['description'] = trim(post_param('description'));
        if (store_draft($page, $data, $user)) {
            flash('Het concept is opgeslagen.');
        }
        admin_redirect("/admin/pages/{$page['name']}");
        return;
    }
    admin_render('page', [
        'title' => $data['title'] ?: $page['name'], 'user' => $user, 'page' => $page, 'errors' => $errors,
        'revisions' => page_revisions($page['name']), 'wide' => true,
    ]);
}

/** Blok toevoegen, verplaatsen of verwijderen. De paginakop blijft altijd bovenaan. */
function block_action(array $user, array $page): void
{
    if (in_array($page['name'], TEXT_PAGES, true)) {
        admin_redirect("/admin/pages/{$page['name']}");
        return;
    }
    $data = $page['draft'];
    [$op, $argument] = explode(':', post_param('op'), 2) + ['', ''];
    $target = "/admin/pages/{$page['name']}";
    $i = (int) $argument;
    $count = count($data['blocks']);
    $changed = false;

    if ($op === 'add') {
        $type = post_param('type');
        if (isset(block_types()[$type]) && addable_block($type)) {
            $data['blocks'][] = ['type' => $type] + clean_fields(block_types()[$type]['fields'], []);
            $target .= "/blocks/$count";
            $changed = true;
        }
    } elseif ($op === 'remove' && $i > 0 && $i < $count) {
        array_splice($data['blocks'], $i, 1);
        $changed = true;
    } elseif (($op === 'up' && $i > 1 && $i < $count) || ($op === 'down' && $i > 0 && $i < $count - 1)) {
        $other = $op === 'up' ? $i - 1 : $i + 1;
        [$data['blocks'][$i], $data['blocks'][$other]] = [$data['blocks'][$other], $data['blocks'][$i]];
        $changed = true;
    }

    if (!$changed || !store_draft($page, $data, $user)) {
        $target = "/admin/pages/{$page['name']}";
    }
    admin_redirect($target);
}

/** Voert 'add', 'up', 'down' of 'remove' uit op een lijst binnen een blok, bijvoorbeeld parts.0.items.2. */
function apply_list_op(array $fields, array &$data, string $op, array $path, array $newTypes, string $at = ''): void
{
    $name = array_shift($path);
    $field = $fields[$name] ?? null;
    if (!$field || !in_array($field['type'], ['list', 'parts'], true)) {
        return;
    }
    $at .= $name;
    $list = &$data[$name];
    if (!$path) {
        if ($op !== 'add' || count($list) >= ($field['max'] ?? PHP_INT_MAX)) {
            return;
        }
        if ($field['type'] === 'list') {
            $list[] = clean_fields($field['fields'], []);
            return;
        }
        $type = $newTypes[$at] ?? '';
        if (is_string($type) && isset(allowed_parts($field)[$type])) {
            $list[] = ['type' => $type] + clean_fields(allowed_parts($field)[$type]['fields'], []);
        }
        return;
    }
    $i = (int) array_shift($path);
    if (!isset($list[$i])) {
        return;
    }
    if ($path) {
        $inner = $field['type'] === 'list' ? $field['fields'] : allowed_parts($field)[$list[$i]['type']]['fields'];
        apply_list_op($inner, $list[$i], $op, $path, $newTypes, "$at.$i.");
    } elseif ($op === 'remove') {
        array_splice($list, $i, 1);
    } else {
        $other = $op === 'up' ? $i - 1 : $i + 1;
        if (isset($list[$other])) {
            [$list[$i], $list[$other]] = [$list[$other], $list[$i]];
        }
    }
}

function block_page(array $user, array $page, int $index, bool $post): void
{
    $block = $page['draft']['blocks'][$index];
    $type = block_types()[$block['type']];
    $errors = [];
    $version = $page['version'];
    if ($post) {
        $version = posted_version();
        // Ontbreekt het laatste veld, dan heeft PHP een deel van het formulier weggelaten (max_input_vars).
        if (post_param('complete') !== '1') {
            $errors[] = 'Het formulier is te groot om op te slaan.';
        } else {
            $block = ['type' => $block['type']] + clean_fields($type['fields'], $_POST['f'] ?? []);
            [$op, $path] = explode(':', post_param('op'), 2) + ['', ''];
            if ($path !== '') {
                $newTypes = $_POST['newtype'] ?? [];
                apply_list_op($type['fields'], $block, $op, explode('.', $path), is_array($newTypes) ? $newTypes : []);
            }
            if (($block['image'] ?? '') !== '' && ($block['image_alt'] ?? null) === '') {
                $block['image_alt'] = uploads_by_path()[$block['image']]['alt'] ?? '';
            }
            $errors = field_errors($type['fields'], $block, false);
        }
        // Het item waar net iets mee gebeurde, blijft opengeklapt.
        $open = match ($op ?? '') {
            'add' => preg_match('~\.~', $path ?? '') ? substr($path, 0, strrpos($path, '.')) : ($path ?? ''),
            'up' => preg_replace_callback('~\d+$~', fn ($m) => (string) ($m[0] - 1), $path),
            'down' => preg_replace_callback('~\d+$~', fn ($m) => (string) ($m[0] + 1), $path),
            default => '',
        };
        if (($op ?? '') === 'add') {
            $added = array_reduce(explode('.', $path), fn ($node, $key) => $node[$key] ?? [], $block);
            $open = $path . '.' . (count($added) - 1);
        }
        if (!$errors) {
            $data = $page['draft'];
            $data['blocks'][$index] = $block;
            if (store_draft($page, $data, $user)) {
                flash('Het concept is opgeslagen. Het staat pas op de site na publiceren.');
                $_SESSION['open'] = $open;
            }
            admin_redirect("/admin/pages/{$page['name']}/blocks/$index");
            return;
        }
    }
    admin_render('block', [
        'title' => $type['label'] . ' – ' . $page['draft']['title'], 'user' => $user, 'page' => $page, 'index' => $index,
        'block' => $block, 'fields' => $type['fields'], 'errors' => $errors, 'version' => $version, 'open' => $_SESSION['open'] ?? '',
    ]);
    unset($_SESSION['open']);
}

function publish_action(array $user, array $page): void
{
    $errors = page_errors($page['draft']);
    if ($errors) {
        page_overview($user, $page, false, $errors);
        return;
    }
    publish_page($page['name'], posted_version(), $user['id'])
        ? flash('De pagina is gepubliceerd.')
        : flash('Niet gepubliceerd: de pagina is intussen gewijzigd. Controleer haar en probeer het opnieuw.', 'error');
    admin_redirect("/admin/pages/{$page['name']}");
}

/** Zet een gepubliceerde versie terug als concept. */
function restore_action(array $user, array $page): void
{
    $data = find_revision($page['name'], (int) post_param('revision'));
    if ($data && store_draft($page, $data, $user)) {
        flash('De versie staat klaar als concept. Publiceer om haar op de site te zetten.');
    }
    admin_redirect("/admin/pages/{$page['name']}");
}

/** Het concept in de opmaak van de site. */
function preview_page(array $page): void
{
    // De site gebruikt een style-attribuut voor de uitsnede van foto's; scripts blijven beperkt tot eigen bestanden.
    header("Content-Security-Policy: default-src 'self'; img-src 'self' data:; style-src 'self' 'unsafe-inline'; form-action 'self'; base-uri 'none'; frame-ancestors 'none'");
    $data = $page['draft'];
    render([
        'data' => $data, 'page' => $page['name'], 'path' => '/admin', 'preview' => true, 'article' => null, 'articleMissing' => false, 'scrollTo' => null,
        'title' => 'Voorbeeld: ' . $data['title'], 'description' => $data['description'],
    ]);
}

/** @return array<string,array<string,mixed>> Geüploade bestanden op adres. */
function uploads_by_path(): array
{
    static $uploads = null;
    return $uploads ??= array_column(list_media(), null, 'path');
}

/** Knoppen om een item in een lijst te verplaatsen of te verwijderen. */
function item_tools(string $itemPath, int $i, int $count): void
{
    echo '<p class="tools">';
    foreach (['up' => 'Omhoog', 'down' => 'Omlaag', 'remove' => 'Verwijderen'] as $op => $label) {
        if (($op === 'up' && $i === 0) || ($op === 'down' && $i === $count - 1)) {
            continue;
        }
        echo '<button class="small" name="op" value="' . e("$op:$itemPath") . '">' . $label . '</button>';
    }
    echo '</p>';
}

/** Een herkenbare naam voor een ingeklapt item. */
function item_summary(array $item): string
{
    foreach (['title', 'name', 'question', 'label', 'term', 'category', 'code', 'text', 'moment'] as $key) {
        if (is_string($item[$key] ?? null) && $item[$key] !== '') {
            return mb_strimwidth($item[$key], 0, 60, '…');
        }
    }
    return isset($item['items'][0]) && is_array($item['items'][0]) ? item_summary($item['items'][0]) : '';
}

/**
 * Invulvelden voor een blok; $name is de naam in het formulier, $path het pad voor de lijstknoppen.
 * Lijstitems zijn ingeklapt, behalve die op het pad $open.
 */
function form_fields(array $fields, array $values, string $open = '', string $name = 'f', string $path = ''): void
{
    foreach ($fields as $key => $field) {
        $input = "{$name}[$key]";
        $id = trim((string) preg_replace('~\W+~', '-', $input), '-');
        $value = $values[$key] ?? default_value($field);
        if ($field['type'] === 'list' || $field['type'] === 'parts') {
            $types = $field['type'] === 'parts' ? allowed_parts($field) : [];
            echo '<fieldset><legend>' . e($field['label']) . '</legend>';
            foreach ($value as $i => $item) {
                $itemPath = "$path$key.$i";
                $title = ($types ? $types[$item['type']]['label'] : $field['item'] . ' ' . ($i + 1));
                $expanded = $open !== '' && ($open === $itemPath || str_starts_with($open, "$itemPath."));
                echo '<details class="item"' . ($expanded ? ' open' : '') . '><summary>' . e($title) . ' <span class="muted">' . e(item_summary($item)) . '</span></summary>';
                if ($types) {
                    echo '<input type="hidden" name="' . e("{$input}[$i][type]") . '" value="' . e($item['type']) . '">';
                }
                form_fields($types ? $types[$item['type']]['fields'] : $field['fields'], $item, $open, "{$input}[$i]", "$itemPath.");
                item_tools($itemPath, $i, count($value));
                echo '</details>';
            }
            if (count($value) < ($field['max'] ?? PHP_INT_MAX)) {
                echo '<p class="tools">';
                if ($types) {
                    echo '<select name="' . e("newtype[$path$key]") . '" aria-label="Soort onderdeel">';
                    foreach ($types as $type => $definition) {
                        echo '<option value="' . e($type) . '">' . e($definition['label']) . '</option>';
                    }
                    echo '</select>';
                }
                echo '<button class="small" name="op" value="' . e("add:$path$key") . '">' . e($types ? 'Onderdeel' : $field['item']) . ' toevoegen</button></p>';
            }
            echo '</fieldset>';
            continue;
        }
        if ($field['type'] === 'hidden') {
            echo '<input type="hidden" name="' . e($input) . '" value="' . e($value) . '">';
            continue;
        }
        if ($field['type'] === 'checkbox') {
            echo '<label><input type="checkbox" name="' . e($input) . '" value="1"' . ($value ? ' checked' : '') . '>' . e($field['label']) . '</label>';
            continue;
        }
        echo '<label for="' . e($id) . '">' . e($field['label']) . '</label>';
        $attributes = ' id="' . e($id) . '" name="' . e($input) . '"';
        if ($field['type'] === 'textarea' || $field['type'] === 'lines') {
            $text = is_array($value) ? implode("\n", $value) : $value;
            $rows = max(3, min(20, substr_count($text, "\n") + 2 + intdiv(strlen($text), 45)));
            // De extra regelovergang voorkomt dat de browser een eerste lege regel van de tekst afhaalt.
            echo "<textarea$attributes rows=\"$rows\">\n" . e($text) . '</textarea>';
        } elseif (in_array($field['type'], ['select', 'image', 'icon'], true)) {
            $options = $field['options'] ?? ($field['type'] === 'icon' ? icon_options() : ['' => '(geen)']);
            if ($field['type'] === 'image') {
                foreach (available_images() as $image) {
                    $options[$image] = isset(uploads_by_path()[$image]) ? 'Upload: ' . uploads_by_path()[$image]['title'] : $image;
                }
            }
            echo "<select$attributes>";
            foreach ($options as $option => $label) {
                echo '<option value="' . e((string) $option) . '"' . ((string) $option === $value ? ' selected' : '') . '>' . e($label) . '</option>';
            }
            echo '</select>';
            if ($field['type'] === 'image' && $value !== '') {
                echo '<img class="thumb" src="' . asset($value) . '" alt="">';
            }
        } else {
            $extra = match ($field['type']) {
                'link' => ' list="links"',
                'date' => ' type="date"',
                default => '',
            };
            echo "<input$attributes value=\"" . e($value) . "\"$extra>";
        }
    }
}

/** Voorstellen voor linkvelden: uploads, documenten en de pagina's van de site. */
function link_suggestions(): array
{
    $files = glob(PUBLIC_DIR . '/docs/{,*/}*.{pdf,doc,docx}', GLOB_BRACE) ?: [];
    $routes = require APP_DIR . '/data/routes.php';
    return [...array_keys(uploads_by_path()), ...array_map(fn ($file) => substr($file, strlen(PUBLIC_DIR) + 1), $files), ...array_keys($routes['exact'])];
}
