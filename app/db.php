<?php
// Databaseverbinding voor het beheer. De publieke site gebruikt geen database.
declare(strict_types=1);

require_once APP_DIR . '/config.php';

function db(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        $pdo = new PDO(
            'mysql:host=' . config('db_host') . ';dbname=' . config('db_name') . ';charset=utf8mb4',
            config('db_user'),
            config('db_password'),
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]
        );
        // Alle tijden in de database zijn UTC.
        $pdo->exec("SET time_zone = '+00:00'");
    }
    return $pdo;
}
