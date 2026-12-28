<?php
// Kopieer naar config/config.php en vul in. Dat bestand staat niet in git.
// Ontbreekt het, dan gelden de omgevingsvariabelen (zo werkt de Docker-omgeving).
declare(strict_types=1);

return [
    'db_host' => 'localhost',
    'db_name' => 'knas_site',
    'db_user' => 'knas_site',
    'db_password' => '',
    // Adres van de site, zonder schuine streep aan het eind. Gebruikt voor links in mail.
    'base_url' => 'https://schermen.org',
    'mail_from' => 'noreply@schermen.org',
];
