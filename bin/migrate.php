#!/usr/bin/env php
<?php
/**
 * Voert de nog niet uitgevoerde bestanden uit app/migrations/ uit, op naamvolgorde.
 * Een .sql-bestand bevat precies één SQL-opdracht: MariaDB kan wijzigingen aan tabellen niet terugdraaien.
 * Een .php-bestand wijzigt alleen gegevens; het geeft een functie terug die in één transactie draait.
 */
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit;
}

require __DIR__ . '/../app/bootstrap.php';
require_once APP_DIR . '/db.php';

try {
    $db = db();
    if (!$db->query("SELECT GET_LOCK('knas_migrate', 0)")->fetchColumn()) {
        throw new RuntimeException('Er draait al een migratie.');
    }
    $db->exec('CREATE TABLE IF NOT EXISTS schema_migrations (
        name       VARCHAR(100) NOT NULL PRIMARY KEY,
        applied_at DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4');
    $done = $db->query('SELECT name FROM schema_migrations')->fetchAll(PDO::FETCH_COLUMN);
    $record = $db->prepare('INSERT INTO schema_migrations (name) VALUES (?)');

    $count = 0;
    $files = [...glob(APP_DIR . '/migrations/*.sql'), ...glob(APP_DIR . '/migrations/*.php')];
    sort($files);
    foreach ($files as $file) {
        $name = basename($file);
        if (in_array($name, $done, true)) {
            continue;
        }
        if (str_ends_with($name, '.php')) {
            $db->beginTransaction();
            (require $file)();
            $record->execute([$name]);
            $db->commit();
        } else {
            $db->exec((string) file_get_contents($file));
            $record->execute([$name]);
        }
        echo "Uitgevoerd: $name\n";
        $count++;
    }
    echo $count ? "Klaar.\n" : "Niets te doen.\n";
} catch (Throwable $error) {
    fwrite(STDERR, 'Migratie mislukt: ' . $error->getMessage() . "\n");
    exit(1);
}
