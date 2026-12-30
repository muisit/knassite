<?php
// Categorieën van Bestanden: een boom, waarin elk bestand in hooguit één categorie staat.
declare(strict_types=1);

require_once APP_DIR . '/db.php';

/** Markeringen; elke markering hoort bij hooguit één categorie. */
const CATEGORY_MARKS = ['news' => 'Nieuws', 'collection' => 'Collectie'];
const CATEGORY_NAME_MAX = 80;
const CATEGORY_KEYWORDS_MAX = 500;

/** Een wijziging die niet kan; de melding is voor de gebruiker. */
final class CategoryException extends RuntimeException
{
}

/**
 * Alle categorieën in boomvolgorde: elke categorie direct gevolgd door haar subcategorieën.
 *
 * @return array<int,array{id:int,parent_id:?int,name:string,mark:?string,keywords:string,depth:int,path:string,files:int}>
 *     Op id. 'path' is de naam met die van de bovenliggende categorieën ervoor; 'files' telt alleen
 *     de bestanden in de categorie zelf.
 */
function category_tree(): array
{
    $rows = db()->query('SELECT c.id, c.parent_id, c.name, c.mark, c.keywords, COUNT(m.id) AS files
        FROM media_categories c LEFT JOIN media m ON m.category_id = c.id
        GROUP BY c.id, c.parent_id, c.name, c.mark, c.keywords')->fetchAll();
    usort($rows, fn ($a, $b) => strnatcasecmp($a['name'], $b['name']) ?: $a['id'] <=> $b['id']);
    $children = [];
    foreach ($rows as $row) {
        $children[(int) $row['parent_id']][] = $row;
    }
    $tree = [];
    $add = function (int $parent, int $depth, string $prefix) use (&$add, &$tree, $children): void {
        foreach ($children[$parent] ?? [] as $row) {
            $id = (int) $row['id'];
            $path = $prefix . $row['name'];
            $tree[$id] = [
                'id' => $id, 'parent_id' => $parent ?: null, 'name' => $row['name'], 'mark' => $row['mark'],
                'keywords' => $row['keywords'],
                'depth' => $depth, 'path' => $path, 'files' => (int) $row['files'],
            ];
            $add($id, $depth + 1, "$path › ");
        }
    };
    $add(0, 0, '');
    return $tree;
}

/** @return list<int> De categorie zelf en alles daaronder. */
function category_branch(array $tree, int $id): array
{
    $branch = [$id];
    foreach ($tree as $category) {
        // De boomvolgorde zet een categorie altijd na haar bovenliggende.
        if (in_array($category['parent_id'], $branch, true)) {
            $branch[] = $category['id'];
        }
    }
    return $branch;
}

function marked_category(string $mark): ?int
{
    $query = db()->prepare('SELECT id FROM media_categories WHERE mark = ?');
    $query->execute([$mark]);
    $id = $query->fetchColumn();
    return $id === false ? null : (int) $id;
}

/** Controleert een gekozen categorie; null is 'zonder categorie'. */
function check_category(?int $id): void
{
    if ($id !== null && !isset(category_tree()[$id])) {
        throw new CategoryException('Deze categorie bestaat niet (meer).');
    }
}

/**
 * Maakt een categorie ($id is null) of wijzigt haar. Krijgt een andere categorie de markering 'Nieuws',
 * dan gaan de nieuwsfoto's mee die nog in de oude stonden of nergens in stonden. Wat iemand zelf in een
 * andere categorie heeft gezet, blijft daar.
 *
 * @return int Id van de categorie.
 */
function save_category(?int $id, string $name, ?int $parent, ?string $mark, string $keywords = ''): int
{
    $tree = category_tree();
    if ($id !== null && !isset($tree[$id])) {
        throw new CategoryException('Deze categorie bestaat niet (meer).');
    }
    $name = trim($name);
    if ($name === '' || mb_strlen($name) > CATEGORY_NAME_MAX) {
        throw new CategoryException('Vul een naam in van hooguit ' . CATEGORY_NAME_MAX . ' tekens.');
    }
    if ($parent !== null && !isset($tree[$parent])) {
        throw new CategoryException('De bovenliggende categorie bestaat niet (meer).');
    }
    if ($id !== null && $parent !== null && in_array($parent, category_branch($tree, $id), true)) {
        throw new CategoryException('Een categorie kan niet onder zichzelf of onder een eigen subcategorie staan.');
    }
    if ($mark !== null && !isset(CATEGORY_MARKS[$mark])) {
        throw new CategoryException('Onbekende markering.');
    }
    foreach ($tree as $other) {
        if ($other['id'] !== $id && $other['parent_id'] === $parent && lower($other['name']) === lower($name)) {
            throw new CategoryException('Op deze plek bestaat al een categorie met die naam.');
        }
    }

    // Eén schrijfwijze: gescheiden door komma's, zonder lege en dubbele.
    $keywords = implode(', ', array_unique(array_filter(array_map(trim(...), preg_split('~[,;\n]+~', $keywords) ?: []), 'strlen')));
    if (mb_strlen($keywords) > CATEGORY_KEYWORDS_MAX) {
        throw new CategoryException('De trefwoorden zijn samen hooguit ' . CATEGORY_KEYWORDS_MAX . ' tekens.');
    }

    $db = db();
    $db->beginTransaction();
    try {
        $previous = null;
        if ($mark !== null) {
            $previous = marked_category($mark);
            $db->prepare('UPDATE media_categories SET mark = NULL WHERE mark = ?')->execute([$mark]);
        }
        if ($id === null) {
            $db->prepare('INSERT INTO media_categories (name, parent_id, mark, keywords) VALUES (?, ?, ?, ?)')->execute([$name, $parent, $mark, $keywords]);
            $id = (int) $db->lastInsertId();
        } else {
            $db->prepare('UPDATE media_categories SET name = ?, parent_id = ?, mark = ?, keywords = ? WHERE id = ?')->execute([$name, $parent, $mark, $keywords, $id]);
        }
        if ($mark === 'news' && $previous !== $id) {
            $db->prepare("UPDATE media SET category_id = ? WHERE path LIKE 'uploads/news/%' AND (category_id IS NULL OR category_id = ?)")
                ->execute([$id, $previous]);
        }
        $db->commit();
    } catch (Throwable $error) {
        $db->rollBack();
        throw $error;
    }
    return $id;
}

/** Waarom de categorie niet weg kan, of null. */
function category_blocker(array $tree, int $id): ?string
{
    if ($tree[$id]['mark'] !== null) {
        return 'Deze categorie is gemarkeerd als ‘' . CATEGORY_MARKS[$tree[$id]['mark']] . '’. Haal eerst de markering weg of zet haar op een andere categorie.';
    }
    return count(category_branch($tree, $id)) > 1 ? 'Deze categorie heeft subcategorieën. Verwijder of verplaats die eerst.' : null;
}

/** De bestanden in de categorie blijven bestaan, zonder categorie. */
function delete_category(int $id): void
{
    $tree = category_tree();
    if (!isset($tree[$id])) {
        throw new CategoryException('Deze categorie bestaat niet (meer).');
    }
    if ($reason = category_blocker($tree, $id)) {
        throw new CategoryException($reason);
    }
    db()->prepare('DELETE FROM media_categories WHERE id = ?')->execute([$id]);
}
