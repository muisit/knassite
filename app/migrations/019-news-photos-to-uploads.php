<?php
/**
 * Verhuist de nieuwsfoto's van public/images/news/ naar public/uploads/news/, en de verwijzingen mee: in
 * Bestanden, in pagina's en lijsten en in het opgehaalde nieuws.
 *
 * De foto's bij app/seed/news.json blijven ook op de oude plek staan: die horen bij de code en zijn nodig
 * zolang er nog niet gesynchroniseerd is. Opnieuw uitvoeren na een mislukte poging kan.
 */
declare(strict_types=1);

return function (): void {
    require_once APP_DIR . '/media.php';
    require_once APP_DIR . '/sync/common.php';

    // Een synchronisatie die tegelijk loopt, zou de oude verwijzingen terugschrijven.
    $lock = is_dir(DATA_DIR) ? fopen(DATA_DIR . '/sync.lock', 'c') : null;
    if ($lock === false || ($lock && !flock($lock, LOCK_EX | LOCK_NB))) {
        throw new RuntimeException('De synchronisatie draait nu. Probeer het zo opnieuw.');
    }

    $old = PUBLIC_DIR . '/images/news';
    $new = PUBLIC_DIR . '/uploads/news';
    $files = glob("$old/*.{jpg,png,gif,webp}", GLOB_BRACE) ?: [];
    if ($files && !is_dir($new) && !mkdir($new, 0775, true)) {
        throw new RuntimeException("$new kan niet worden aangemaakt.");
    }
    // Eerst alles kopiëren; de originelen gaan pas weg als alle verwijzingen om zijn.
    foreach ($files as $file) {
        $target = "$new/" . basename($file);
        if (!is_file($target) && (!copy($file, $target) || !chmod($target, 0644))) {
            throw new RuntimeException("Kopiëren naar $target mislukt.");
        }
    }

    // Ook wat al verhuisd is telt mee, en zo nodig de schrijfwijze met \/ uit JSON.
    $replace = [];
    foreach (glob("$new/*") ?: [] as $file) {
        $name = basename($file);
        $replace["images/news/$name"] = "uploads/news/$name";
        $replace["images\\/news\\/$name"] = "uploads\\/news\\/$name";
    }

    if ($replace) {
        $db = db();
        // Had de synchronisatie een foto al op de nieuwe plek aangemeld, dan wint de oude regel: daar
        // kan iemand de categorie, titel of fotograaf van hebben aangepast.
        $known = $db->query('SELECT path FROM media')->fetchAll(PDO::FETCH_COLUMN);
        $remove = $db->prepare('DELETE FROM media WHERE path = ?');
        $move = $db->prepare('UPDATE media SET path = ? WHERE path = ?');
        foreach ($known as $path) {
            if (isset($replace[$path])) {
                $remove->execute([$replace[$path]]);
                $move->execute([$replace[$path], $path]);
            }
        }

        foreach (['pages' => ['name', 'draft', true], 'page_revisions' => ['id', 'data', false], 'list_items' => ['id', 'data', true]] as $table => [$key, $column, $versioned]) {
            $update = $db->prepare("UPDATE $table SET $column = ?" . ($versioned ? ', version = version + 1' : '') . " WHERE $key = ?");
            foreach ($db->query("SELECT $key AS k, $column AS json FROM $table")->fetchAll() as $row) {
                $json = strtr($row['json'], $replace);
                if ($json !== $row['json']) {
                    $update->execute([$json, $row['k']]);
                }
            }
        }

        $news = DATA_DIR . '/news.json';
        if (is_file($news)) {
            $json = (string) file_get_contents($news);
            if (strtr($json, $replace) !== $json) {
                write_atomic($news, strtr($json, $replace));
            }
        }
    }

    // Draait de migratie als een andere gebruiker dan de synchronisatie (root, in Docker), dan houdt die de
    // eigenaar van de oude map. Anders kan zij hier geen nieuwe foto's meer neerzetten.
    if (is_dir($new) && function_exists('posix_geteuid') && posix_geteuid() === 0) {
        $owned = [$new, ...glob("$new/*") ?: []];
        foreach (array_filter([...$owned, DATA_DIR . '/news.json', DATA_DIR . '/sync.lock'], 'file_exists') as $file) {
            chown($file, fileowner($old));
            chgrp($file, filegroup($old));
        }
    }

    $count = register_news_photos(synced_data('news')['items'] ?? []);

    $seed = (string) @file_get_contents(SEED_DIR . '/news.json');
    $moved = 0;
    foreach ($files as $file) {
        if (!str_contains($seed, 'images/news/' . basename($file)) && unlink($file)) {
            $moved++;
        }
    }
    echo count($files) . " nieuwsfoto's in uploads/news/, waarvan $moved niet meer in images/news/ staan; $count nieuw aangemeld.\n";
};
