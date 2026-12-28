<?php
// Instellingen uit config/config.php, of anders uit de omgevingsvariabelen.
declare(strict_types=1);

function config(string $key): string
{
    static $config = null;
    if ($config === null) {
        $file = ROOT_DIR . '/config/config.php';
        if (is_file($file)) {
            $config = require $file;
        } else {
            $config = [];
            foreach (['db_host', 'db_name', 'db_user', 'db_password', 'base_url', 'mail_from'] as $name) {
                $value = getenv(strtoupper($name));
                if ($value !== false) {
                    $config[$name] = $value;
                }
            }
        }
    }
    if (!isset($config[$key])) {
        throw new RuntimeException("Instelling '$key' ontbreekt (zie config/config.example.php).");
    }
    return $config[$key];
}
