#!/usr/bin/env php
<?php
/**
 * Haalt nieuws (knas.nl), wedstrijdkalender (nahouw.net) en internationale aanmeldingen (knas.nl) op.
 * Bedoeld voor cron. Gebruik: php bin/sync.php [news|calendar|international ...] [--quiet]
 * Meldingen over problemen gaan naar stderr; met --quiet blijft het verder stil.
 */
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit;
}

require __DIR__ . '/../app/bootstrap.php';
require APP_DIR . '/sync/common.php';

$args = array_slice($argv, 1);
define('SYNC_QUIET', in_array('--quiet', $args, true));
$all = ['news', 'calendar', 'international'];
$tasks = array_values(array_diff($args, ['--quiet'])) ?: $all;
if ($unknown = array_diff($tasks, $all)) {
    fwrite(STDERR, 'Onbekende taak: ' . implode(', ', $unknown) . "\n");
    exit(2);
}

if (!is_dir(DATA_DIR) && !mkdir(DATA_DIR, 0775, true) && !is_dir(DATA_DIR)) {
    fwrite(STDERR, 'Kan map niet aanmaken: ' . DATA_DIR . "\n");
    exit(1);
}
$lock = fopen(DATA_DIR . '/sync.lock', 'c');
if (!$lock || !flock($lock, LOCK_EX | LOCK_NB)) {
    fwrite(STDERR, "Er draait al een synchronisatie.\n");
    exit(1);
}

// Een mislukte taak houdt de andere niet tegen; bestaande gegevens blijven dan staan.
$failed = false;
foreach ($tasks as $task) {
    require APP_DIR . "/sync/$task.php";
    try {
        ("sync_$task")();
    } catch (Throwable $error) {
        sync_warn("$task mislukt: {$error->getMessage()}");
        $failed = true;
    }
}
exit($failed ? 1 : 0);
