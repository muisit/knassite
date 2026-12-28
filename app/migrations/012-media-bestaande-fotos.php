<?php
/**
 * Neemt de foto's van de inhoud op in Bestanden: ze verhuizen van public/images/ naar public/uploads/,
 * en de verwijzingen in pagina's en lijsten gaan mee, ook in eerdere versies.
 *
 * Logo's (brand/) en de opgehaalde nieuwsfoto's (news/) blijven staan. fencing-01 t/m -10 worden
 * gekopieerd: de nieuwssynchronisatie gebruikt ze als reservefoto.
 *
 * De foto's staan niet meer in git. Ontbreekt er een, dan blijft de verwijzing zoals ze was. Opnieuw
 * uitvoeren na een mislukte poging kan: wat al in uploads/ staat, wordt daar gebruikt.
 */
declare(strict_types=1);

return function (): void {
    $db = db();
    $tables = ['pages' => ['name', 'draft', true], 'page_revisions' => ['id', 'data', false], 'list_items' => ['id', 'data', true]];
    $rows = [];
    foreach ($tables as $table => [$key, $column]) {
        $rows[$table] = $db->query("SELECT $key AS k, $column AS json FROM $table")->fetchAll();
    }

    // Welke foto's worden gebruikt, en met welke beschrijving?
    $alts = [];
    $collect = function (mixed $node) use (&$collect, &$alts): void {
        if (is_array($node)) {
            foreach ($node as $key => $value) {
                if (is_string($value) && preg_match('~^images/(?!brand/|news/)[a-z0-9_-]+/[a-z0-9_.-]+\.(jpe?g|png|webp)$~iD', $value)) {
                    $alts[$value] = ($alts[$value] ?? '') ?: (string) ($node["{$key}_alt"] ?? $node['alt'] ?? '');
                } else {
                    $collect($value);
                }
            }
        }
    };
    foreach ($rows as $list) {
        foreach ($list as $row) {
            $collect(json_decode($row['json'], true, 64, JSON_THROW_ON_ERROR));
        }
    }
    // Ook foto's die nergens gebruikt worden: in het beheer zijn ze dan te kiezen.
    foreach (glob(PUBLIC_DIR . '/images/*/*.{jpg,jpeg,png,webp}', GLOB_BRACE) ?: [] as $file) {
        $path = substr($file, strlen(PUBLIC_DIR) + 1);
        if (!preg_match('~^images/(brand|news)/~', $path)) {
            $alts[$path] ??= '';
        }
    }
    ksort($alts, SORT_NATURAL);

    if ($alts && !is_dir(PUBLIC_DIR . '/uploads') && !mkdir(PUBLIC_DIR . '/uploads', 0755, true)) {
        throw new RuntimeException('public/uploads kan niet worden aangemaakt.');
    }
    $folders = ['board' => 'Bestuur', 'coach' => 'Trainer', 'epee' => 'Degen', 'fencing' => 'Schermen',
        'foil' => 'Floret', 'referees' => 'Scheidsrechter', 'sabre' => 'Sabel', 'youth' => 'Jeugd'];
    $exists = $db->prepare('SELECT 1 FROM media WHERE path = ?');
    $insert = $db->prepare("INSERT INTO media (path, kind, title, alt, credit, size) VALUES (?, 'image', ?, ?, ?, ?)");
    $replace = [];
    $remove = [];
    foreach ($alts as $old => $alt) {
        $new = 'uploads/' . basename($old);
        $source = PUBLIC_DIR . "/$old";
        $target = PUBLIC_DIR . "/$new";
        if (!is_file($target)) {
            if (!is_file($source)) {
                echo "Ontbreekt, overgeslagen: $old\n";
                continue;
            }
            if (!copy($source, $target)) {
                throw new RuntimeException("Kopiëren naar $target mislukt.");
            }
            chmod($target, 0644);
        }
        [, $folder, $file] = explode('/', $old);
        $name = pathinfo($file, PATHINFO_FILENAME);
        // Portretten van het bestuur heten naar de persoon; de rest is een genummerde reeks.
        $title = $folder === 'board'
            ? ucwords(str_replace('-', ' ', $name))
            : ($folders[$folder] ?? ucfirst($folder)) . ' ' . (int) preg_replace('~\D~', '', $name);
        $exists->execute([$new]);
        if (!$exists->fetchColumn()) {
            // Tot nu toe noemde de site bij al deze foto's Emmie; van de portretten is dat niet bekend.
            $insert->execute([$new, $title, mb_substr($alt, 0, 250), $folder === 'board' ? '' : 'Emmie', filesize($target)]);
        }
        $replace[$old] = $new;
        $replace[str_replace('/', '\/', $old)] = str_replace('/', '\/', $new);
        if (!preg_match('~^images/fencing/fencing-(0[1-9]|10)\.jpg$~D', $old) && is_file($source)) {
            $remove[] = $source;
        }
    }

    foreach ($tables as $table => [$key, $column, $versioned]) {
        // Het versienummer gaat omhoog, zodat een openstaand formulier de oude paden niet terugzet.
        $update = $db->prepare("UPDATE $table SET $column = ?" . ($versioned ? ', version = version + 1' : '') . " WHERE $key = ?");
        foreach ($rows[$table] as $row) {
            $json = strtr($row['json'], $replace);
            if ($json !== $row['json']) {
                $update->execute([$json, $row['k']]);
            }
        }
    }
    array_map('unlink', $remove);
};
