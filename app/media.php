<?php
// Geüploade foto's en bestanden in public/uploads, met hun gegevens in de database.
declare(strict_types=1);

require_once APP_DIR . '/db.php';
require_once APP_DIR . '/media_categories.php';

const UPLOAD_DIR = PUBLIC_DIR . '/uploads';
/** Foto's van knas.nl: de synchronisatie beheert de bestanden, hier staan alleen hun gegevens. */
const NEWS_PHOTO_PREFIX = 'uploads/news/';
const UPLOAD_MAX = 20 * 1024 * 1024;
const IMAGE_MAX_SIDE = 2000;
const IMAGE_MAX_PIXELS = 30_000_000;

const IMAGE_TYPES = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];

/** Per extensie de soorten die finfo aan de inhoud mag toekennen. */
const FILE_TYPES = [
    'pdf' => ['application/pdf'],
    'doc' => ['application/msword', 'application/CDFV2', 'application/x-ole-storage'],
    'xls' => ['application/vnd.ms-excel', 'application/CDFV2', 'application/x-ole-storage'],
    'ppt' => ['application/vnd.ms-powerpoint', 'application/CDFV2', 'application/x-ole-storage'],
    'docx' => ['application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'application/zip', 'application/octet-stream'],
    'xlsx' => ['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'application/zip', 'application/octet-stream'],
    'pptx' => ['application/vnd.openxmlformats-officedocument.presentationml.presentation', 'application/zip', 'application/octet-stream'],
];

/** Een bestand dat niet geaccepteerd wordt; de melding is voor de gebruiker. */
final class UploadException extends RuntimeException
{
}

/** Grootste bestand dat hier geüpload kan worden, rekening houdend met de instellingen van PHP. */
function upload_limit(): int
{
    $limits = [UPLOAD_MAX];
    foreach (['upload_max_filesize', 'post_max_size'] as $setting) {
        $bytes = ini_parse_quantity((string) ini_get($setting));
        if ($bytes > 0) {
            $limits[] = $bytes;
        }
    }
    return min($limits);
}

function format_size(int $bytes): string
{
    return $bytes < 1024 * 1024
        ? max(1, (int) round($bytes / 1024)) . ' kB'
        : number_format($bytes / 1024 / 1024, 1, ',', '') . ' MB';
}

/** Leesbare, unieke bestandsnaam. De extensie volgt uit de controle, niet uit de ingestuurde naam. */
function upload_name(string $original, string $extension): string
{
    $name = pathinfo($original, PATHINFO_FILENAME);
    $name = strtolower((string) (function_exists('iconv') ? @iconv('UTF-8', 'ASCII//TRANSLIT', $name) : $name));
    $name = trim(substr(trim((string) preg_replace('~[^a-z0-9]+~', '-', $name), '-'), 0, 60), '-');
    return ($name ?: 'bestand') . '-' . bin2hex(random_bytes(4)) . ".$extension";
}

/**
 * Slaat een foto opnieuw op, verkleind tot hooguit IMAGE_MAX_SIDE. Gegevens in het bestand, zoals de
 * locatie waar de foto is gemaakt, gaan daarbij verloren. Maakt ook de kleinere versies.
 *
 * Een PNG zonder doorzichtigheid wordt een JPEG als dat kleiner is.
 *
 * @return string Het geschreven bestand; dat kan een andere extensie hebben dan $target.
 */
function save_image(string $source, string $target, string $type): string
{
    if (!function_exists('imagecreatefromstring')) {
        throw new UploadException('Foto’s uploaden kan niet: de server mist de gd-uitbreiding.');
    }
    $size = getimagesize($source);
    if (!$size || $size[0] * $size[1] > IMAGE_MAX_PIXELS) {
        throw new UploadException('Deze foto is niet te lezen of groter dan ' . IMAGE_MAX_PIXELS / 1_000_000 . ' megapixel.');
    }
    ini_set('memory_limit', '384M');
    $image = @imagecreatefromstring((string) file_get_contents($source));
    if (!$image) {
        throw new UploadException('Deze foto is beschadigd.');
    }
    // Bij een PNG met een kleurenpalet gaat anders de doorzichtigheid verloren.
    imagepalettetotruecolor($image);
    $scale = min(1, IMAGE_MAX_SIDE / max(imagesx($image), imagesy($image)));
    $width = max(1, (int) round(imagesx($image) * $scale));
    $height = max(1, (int) round(imagesy($image) * $scale));
    $result = imagecreatetruecolor($width, $height);
    imagealphablending($result, false);
    imagesavealpha($result, true);
    imagecopyresampled($result, $image, 0, 0, 0, 0, $width, $height, imagesx($image), imagesy($image));

    // Telefoons bewaren de stand van de foto apart; zonder dit komt een staande foto op zijn kant.
    if ($type === 'image/jpeg' && function_exists('exif_read_data')) {
        $orientation = (int) (@exif_read_data($source)['Orientation'] ?? 1);
        if (in_array($orientation, [2, 4, 5, 7], true)) {
            imageflip($result, $orientation === 4 ? IMG_FLIP_VERTICAL : IMG_FLIP_HORIZONTAL);
        }
        $angle = [3 => 180, 5 => 90, 6 => -90, 7 => -90, 8 => 90][$orientation] ?? 0;
        if ($angle) {
            $result = imagerotate($result, $angle, 0);
        }
    }

    write_image($result, $target, $type);
    if ($type === 'image/png' && !has_transparency($result)) {
        $jpeg = (string) preg_replace('~\.png$~', '.jpg', $target);
        write_image($result, $jpeg, 'image/jpeg');
        if (filesize($jpeg) < filesize($target)) {
            unlink($target);
            [$target, $type] = [$jpeg, 'image/jpeg'];
        } else {
            unlink($jpeg);
        }
    }
    write_variants($result, $target, $type);
    return $target;
}

/**
 * @param array<string,mixed> $file Eén onderdeel van $_FILES.
 * @return int Id van het nieuwe bestand.
 */
function store_upload(array $file, string $title, string $alt, string $credit, int $by, ?int $category = null): int
{
    check_category($category);
    $error = $file['error'] ?? UPLOAD_ERR_NO_FILE;
    if ($error === UPLOAD_ERR_INI_SIZE || $error === UPLOAD_ERR_FORM_SIZE || ($error === UPLOAD_ERR_OK && $file['size'] > upload_limit())) {
        throw new UploadException('Het bestand is groter dan ' . format_size(upload_limit()) . '.');
    }
    if ($error === UPLOAD_ERR_NO_FILE) {
        throw new UploadException('Kies eerst een bestand.');
    }
    if ($error !== UPLOAD_ERR_OK || !is_string($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
        throw new UploadException('Het uploaden is niet gelukt. Probeer het opnieuw.');
    }
    if (!is_dir(UPLOAD_DIR) || !is_writable(UPLOAD_DIR)) {
        throw new RuntimeException(UPLOAD_DIR . ' is niet beschrijfbaar.');
    }

    $original = is_string($file['name']) ? $file['name'] : '';
    $type = (string) (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    if (isset(IMAGE_TYPES[$type])) {
        $kind = 'image';
        $name = upload_name($original, IMAGE_TYPES[$type]);
    } else {
        $extension = strtolower(pathinfo($original, PATHINFO_EXTENSION));
        if (!in_array($type, FILE_TYPES[$extension] ?? [], true)) {
            throw new UploadException('Dit soort bestand is niet toegestaan. Wel: JPG, PNG, WebP, PDF, Word, Excel en PowerPoint.');
        }
        $kind = 'file';
        $name = upload_name($original, $extension);
    }

    $target = UPLOAD_DIR . "/$name";
    try {
        if ($kind === 'image') {
            $target = save_image($file['tmp_name'], $target, $type);
            $name = basename($target);
        } elseif (!move_uploaded_file($file['tmp_name'], $target)) {
            throw new RuntimeException("Schrijven naar $target mislukt.");
        }
        chmod($target, 0644);
        $title = mb_substr($title !== '' ? $title : pathinfo($original, PATHINFO_FILENAME), 0, 150);
        db()->prepare('INSERT INTO media (path, kind, title, alt, credit, size, created_by, category_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?)')
            ->execute(["uploads/$name", $kind, $title, mb_substr($alt, 0, 250), mb_substr($credit, 0, 100), filesize($target), $by, $category]);
    } catch (Throwable $error) {
        if (is_file($target)) {
            unlink($target);
        }
        delete_variants($target);
        throw $error;
    }
    return (int) db()->lastInsertId();
}

/** @return list<array<string,mixed>> Nieuwste eerst. */
function list_media(): array
{
    return db()->query('SELECT * FROM media ORDER BY id DESC')->fetchAll();
}

/** @param list<int> $ids Bestanden die naar een categorie gaan; null is 'zonder categorie'. */
function move_media(array $ids, ?int $category): int
{
    check_category($category);
    if (!$ids) {
        return 0;
    }
    $places = implode(',', array_fill(0, count($ids), '?'));
    db()->prepare("UPDATE media SET category_id = ? WHERE id IN ($places)")->execute([$category, ...$ids]);
    return count($ids);
}

function is_news_photo(string $path): bool
{
    return str_starts_with($path, NEWS_PHOTO_PREFIX);
}

/**
 * Meldt nieuwsfoto's die nog niet in Bestanden staan aan, in de categorie met de markering 'Nieuws'.
 * De titel komt van het bericht, de beschrijving van de foto in de tekst.
 *
 * @param list<array<string,mixed>> $items De berichten van knas.nl.
 * @return int Aantal nieuw aangemelde foto's.
 */
function register_news_photos(array $items): int
{
    $titles = array_column($items, 'title', 'nodeId');
    $alts = [];
    foreach ($items as $item) {
        preg_match_all('~<img src="([^"]*)" alt="([^"]*)"~', $item['contentHtml'] ?? '', $images, PREG_SET_ORDER);
        foreach ($images as [, $src, $alt]) {
            $alts[html_entity_decode($src, ENT_QUOTES | ENT_HTML5)] = html_entity_decode($alt, ENT_QUOTES | ENT_HTML5);
        }
    }
    $known = array_flip(db()->query("SELECT path FROM media WHERE path LIKE 'uploads/news/%'")->fetchAll(PDO::FETCH_COLUMN));
    $category = marked_category('news');
    $insert = db()->prepare("INSERT IGNORE INTO media (path, kind, title, alt, size, category_id) VALUES (?, 'image', ?, ?, ?, ?)");
    $count = 0;
    foreach (glob(PUBLIC_DIR . '/' . NEWS_PHOTO_PREFIX . '*.{jpg,png,gif,webp}', GLOB_BRACE) ?: [] as $file) {
        $path = NEWS_PHOTO_PREFIX . basename($file);
        if (isset($known[$path])) {
            continue;
        }
        // De bestandsnaam begint met het nummer van het bericht.
        $title = $titles[(int) basename($file)] ?? pathinfo($file, PATHINFO_FILENAME);
        $insert->execute([$path, mb_substr($title, 0, 150), mb_substr($alts[$path] ?? '', 0, 250), filesize($file), $category]);
        $count += $insert->rowCount();
    }
    return $count;
}

function find_media(int $id): ?array
{
    $query = db()->prepare('SELECT * FROM media WHERE id = ?');
    $query->execute([$id]);
    return $query->fetch() ?: null;
}

function update_media(int $id, string $title, string $alt, string $credit): void
{
    db()->prepare('UPDATE media SET title = ?, alt = ?, credit = ? WHERE id = ?')
        ->execute([mb_substr($title, 0, 150), mb_substr($alt, 0, 250), mb_substr($credit, 0, 100), $id]);
}

/** @return list<string> Pagina's die het bestand nu gebruiken, in het concept of op de site. */
function media_usage(string $path): array
{
    $query = db()->prepare('SELECT p.name FROM pages p LEFT JOIN page_revisions r ON r.id = p.published_revision
        WHERE INSTR(p.draft, ?) > 0 OR INSTR(r.data, ?) > 0 ORDER BY p.name');
    $query->execute([$path, $path]);
    return $query->fetchAll(PDO::FETCH_COLUMN);
}

/** Staat het bestand in een eerdere versie van een pagina? */
function media_in_history(string $path): bool
{
    $query = db()->prepare('SELECT 1 FROM page_revisions WHERE INSTR(data, ?) > 0 LIMIT 1');
    $query->execute([$path]);
    return (bool) $query->fetchColumn();
}

function delete_media(array $media): void
{
    // Eerst controleren: zonder schrijfrechten zou de regel verdwijnen en het bestand blijven.
    if (is_file(PUBLIC_DIR . '/' . $media['path']) && !is_writable(dirname(PUBLIC_DIR . '/' . $media['path']))) {
        throw new UploadException('Het bestand kan niet worden verwijderd: de server mag niet in die map schrijven.');
    }
    db()->prepare('DELETE FROM media WHERE id = ?')->execute([$media['id']]);
    $file = PUBLIC_DIR . '/' . $media['path'];
    if (is_file($file)) {
        unlink($file);
    }
    if (has_variants($media['path'])) {
        delete_variants($file);
    }
}
