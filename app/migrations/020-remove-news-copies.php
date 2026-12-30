<?php
/**
 * Verwijdert uit 'Eigen nieuws' de kopieën van berichten van knas.nl die migratie 011 daar heeft neergezet.
 * Ze zouden weer tevoorschijn komen zodra het origineel niet meer bij de 60 nieuwste hoort.
 *
 * Alleen regels die niemand heeft bewerkt en die nog het kenmerk en de titel uit de startinhoud hebben.
 */
declare(strict_types=1);

return function (): void {
    require_once APP_DIR . '/lists.php';

    $copies = json_decode((string) file_get_contents(APP_DIR . '/migrations/content/lists/news.json'), true, 8, JSON_THROW_ON_ERROR);
    $titles = array_column(array_filter($copies, fn ($item) => str_starts_with($item['ref'] ?? '', 'news-')), 'title', 'ref');

    $delete = db()->prepare('DELETE FROM list_items WHERE id = ?');
    $count = 0;
    foreach (db()->query("SELECT id, data FROM list_items WHERE list = 'news' AND updated_by IS NULL")->fetchAll() as $row) {
        $data = decode_item('news', $row['data']);
        if (($titles[$data['ref']] ?? null) === $data['title']) {
            $delete->execute([$row['id']]);
            $count++;
        }
    }
    echo "Kopieën van knas.nl-berichten verwijderd: $count\n";
};
