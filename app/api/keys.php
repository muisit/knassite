<?php
// Eén sleutel per gebruiker, waarmee programma's namens hen de API gebruiken. De sleutel blijft geldig tot hij
// wordt ingetrokken en is in het profiel terug te lezen; daarom staat hij zelf in de database.
declare(strict_types=1);

require_once APP_DIR . '/db.php';

/** Heeft de gebruiker al een sleutel, dan blijft die staan. */
function create_api_key(int $userId): void
{
    db()->prepare('INSERT IGNORE INTO api_keys (user_id, api_key) VALUES (?, ?)')
        ->execute([$userId, 'knas_' . bin2hex(random_bytes(24))]);
}

function find_api_key(int $userId): ?array
{
    $query = db()->prepare('SELECT * FROM api_keys WHERE user_id = ?');
    $query->execute([$userId]);
    return $query->fetch() ?: null;
}

function delete_api_key(int $userId): void
{
    db()->prepare('DELETE FROM api_keys WHERE user_id = ?')->execute([$userId]);
}

/** De actieve gebruiker bij een geldige sleutel, of null. */
function api_key_user(string $key): ?array
{
    $query = db()->prepare('SELECT u.* FROM api_keys k JOIN users u ON u.id = k.user_id WHERE k.api_key = ? AND u.is_active = 1');
    $query->execute([$key]);
    $user = $query->fetch();
    if (!$user) {
        return null;
    }
    db()->prepare('UPDATE api_keys SET last_used_at = UTC_TIMESTAMP() WHERE user_id = ?')->execute([$user['id']]);
    return $user;
}
