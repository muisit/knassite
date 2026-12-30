<?php
/**
 * Eigen berichten met het kenmerk van een bericht van knas.nl gaan voortaan voor. Is daarin een foto ingevuld,
 * dan vervalt een foto die automatisch aan het bericht van knas.nl was gekoppeld.
 */
declare(strict_types=1);

return function (): void {
    require_once APP_DIR . '/lists.php';
    $delete = db()->prepare('DELETE FROM news_photo_links WHERE news_id = ? AND manual = 0');
    foreach (db()->query("SELECT data FROM list_items WHERE list = 'news'")->fetchAll() as $row) {
        $data = decode_item('news', $row['data']);
        if ($data['ref'] !== '' && $data['image'] !== '') {
            $delete->execute([$data['ref']]);
        }
    }
};
