<?php
// Databaseverbinding voor het beheer en de pagina's met inhoud uit de database.
declare(strict_types=1);

require_once APP_DIR . '/config.php';

function db(): PDO
{
    static $pdo = null;
    static $failed = null;
    // Niet bij elke vraag opnieuw op een onbereikbare database wachten.
    if ($failed !== null) {
        throw $failed;
    }
    if ($pdo === null) {
        try {
            $pdo = new PDO(
                'mysql:host=' . config('db_host') . ';dbname=' . config('db_name') . ';charset=utf8mb4',
                config('db_user'),
                config('db_password'),
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                    // Een onbereikbare database mag bezoekers niet lang laten wachten.
                    PDO::ATTR_TIMEOUT => 3,
                ]
            );
        } catch (Throwable $error) {
            $pdo = null;
            throw $failed = $error;
        }
        // Alle tijden in de database zijn UTC.
        $pdo->exec("SET time_zone = '+00:00'");
    }
    return $pdo;
}
