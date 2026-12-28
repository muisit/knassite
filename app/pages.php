<?php
// Inhoudspagina's in de database: een concept per pagina en de gepubliceerde versies.
declare(strict_types=1);

require_once APP_DIR . '/db.php';
require_once APP_DIR . '/blocks.php';

function encode_page(array $data): string
{
    return json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
}

function decode_page(string $json): array
{
    return json_decode($json, true, 64, JSON_THROW_ON_ERROR);
}

function published_page(string $name): ?array
{
    $query = db()->prepare('SELECT r.data FROM pages p JOIN page_revisions r ON r.id = p.published_revision WHERE p.name = ?');
    $query->execute([$name]);
    $data = $query->fetchColumn();
    return $data === false ? null : decode_page($data);
}

/** Voor migraties: zet de begininhoud in de database. Een bestaande pagina blijft zoals zij is. */
function import_page(string $name): void
{
    if (find_page($name)) {
        return;
    }
    $page = decode_page((string) file_get_contents(APP_DIR . "/migrations/content/$name.json"));
    // Vul niet genoemde velden aan, zodat opslaan zonder wijziging geen verschil geeft.
    $data = encode_page(complete_page($page));
    db()->prepare('INSERT INTO pages (name, draft) VALUES (?, ?)')->execute([$name, $data]);
    add_revision($name, $data, null);
}

function add_revision(string $name, string $data, ?int $by): void
{
    db()->prepare('INSERT INTO page_revisions (page, data, created_by) VALUES (?, ?, ?)')->execute([$name, $data, $by]);
    db()->prepare('UPDATE pages SET published_revision = ? WHERE name = ?')->execute([db()->lastInsertId(), $name]);
}

/** @return ?array Met 'draft' en 'published' als array, en 'changed' als die verschillen. */
function find_page(string $name): ?array
{
    $query = db()->prepare('SELECT p.*, r.data AS published, r.created_at AS published_at FROM pages p
        LEFT JOIN page_revisions r ON r.id = p.published_revision WHERE p.name = ?');
    $query->execute([$name]);
    $page = $query->fetch();
    if (!$page) {
        return null;
    }
    $page['draft'] = decode_page($page['draft']);
    $page['published'] = $page['published'] === null ? null : decode_page($page['published']);
    $page['draft'] = complete_page($page['draft']);
    $page['changed'] = $page['published'] === null || $page['draft'] != complete_page($page['published']);
    return $page;
}

/** @return list<array<string,mixed>> */
function list_pages(): array
{
    $pages = array_map(find_page(...), db()->query('SELECT name FROM pages')->fetchAll(PDO::FETCH_COLUMN));
    usort($pages, fn ($a, $b) => strcasecmp($a['draft']['title'], $b['draft']['title']));
    return $pages;
}

/** @return bool False als iemand anders de pagina intussen wijzigde. */
function save_draft(string $name, array $data, int $version, int $by): bool
{
    $update = db()->prepare('UPDATE pages SET draft = ?, version = version + 1, updated_at = UTC_TIMESTAMP(), updated_by = ?
        WHERE name = ? AND version = ?');
    $update->execute([encode_page($data), $by, $name, $version]);
    return $update->rowCount() === 1;
}

/** Publiceert het concept, mits het nog de versie is die de gebruiker zag. */
function publish_page(string $name, int $version, int $by): bool
{
    $db = db();
    $db->beginTransaction();
    try {
        $query = $db->prepare('SELECT draft FROM pages WHERE name = ? AND version = ? FOR UPDATE');
        $query->execute([$name, $version]);
        $draft = $query->fetchColumn();
        if ($draft !== false) {
            add_revision($name, $draft, $by);
        }
        $db->commit();
        return $draft !== false;
    } catch (Throwable $error) {
        $db->rollBack();
        throw $error;
    }
}

/** @return list<array<string,mixed>> Nieuwste eerst. */
function page_revisions(string $name): array
{
    $query = db()->prepare('SELECT r.id, r.created_at, u.display_name FROM page_revisions r
        LEFT JOIN users u ON u.id = r.created_by WHERE r.page = ? ORDER BY r.id DESC LIMIT 20');
    $query->execute([$name]);
    return $query->fetchAll();
}

function find_revision(string $name, int $id): ?array
{
    $query = db()->prepare('SELECT data FROM page_revisions WHERE page = ? AND id = ?');
    $query->execute([$name, $id]);
    $data = $query->fetchColumn();
    return $data === false ? null : decode_page($data);
}
