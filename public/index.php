<?php
declare(strict_types=1);

// Ingebouwde testserver (php -S): bestaande bestanden direct serveren.
if (PHP_SAPI === 'cli-server') {
    $file = __DIR__ . rawurldecode((string) parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
    if ($file !== __FILE__ && is_file($file)) {
        return false;
    }
}

require dirname(__DIR__) . '/app/bootstrap.php';
require APP_DIR . '/router.php';

dispatch((string) ($_SERVER['REQUEST_URI'] ?? '/'));
