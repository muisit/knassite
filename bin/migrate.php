#!/usr/bin/env php
<?php
/**
 * Voert de nog niet uitgevoerde bestanden uit app/migrations/ uit, op naamvolgorde.
 * Elk bestand bevat precies één SQL-opdracht: MariaDB kan wijzigingen aan tabellen niet terugdraaien.
 */
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit;
}

require __DIR__ . '/../app/bootstrap.php';
require APP_DIR . '/db.php';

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
    foreach (glob(APP_DIR . '/migrations/*.sql') as $file) {
        $name = basename($file);
        if (in_array($name, $done, true)) {
            continue;
        }
        $db->exec((string) file_get_contents($file));
        $record->execute([$name]);
        echo "Uitgevoerd: $name\n";
        $count++;
    }
    echo $count ? "Klaar.\n" : "Niets te doen.\n";
} catch (Throwable $error) {
    fwrite(STDERR, 'Migratie mislukt: ' . $error->getMessage() . "\n");
    exit(1);
}
