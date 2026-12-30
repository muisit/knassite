<?php
/**
 * Maakt de categorieën 'Nieuws' en 'Collectie' en meldt de al opgehaalde nieuwsfoto's aan in Bestanden.
 */
declare(strict_types=1);

return function (): void {
    require_once APP_DIR . '/media.php';
    $insert = db()->prepare('INSERT INTO media_categories (name, mark) VALUES (?, ?)');
    $insert->execute(['Nieuws', 'news']);
    $insert->execute(['Collectie', 'collection']);
    $count = register_news_photos(synced_data('news')['items'] ?? []);
    echo "Nieuwsfoto's aangemeld: $count\n";
};
