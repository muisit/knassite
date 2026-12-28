<?php
// Eenmalige links om een wachtwoord in te stellen. In de database staat alleen de hash van het token.
declare(strict_types=1);

require_once APP_DIR . '/admin/users.php';
require_once APP_DIR . '/config.php';

/** Geldigheid in uren per soort link. */
const TOKEN_HOURS = ['reset' => 1, 'invite' => 72];

/** Maakt een token en geeft de volledige link terug. */
function create_password_link(int $userId, string $purpose): string
{
    $token = bin2hex(random_bytes(32));
    db()->exec('DELETE FROM password_tokens WHERE expires_at < UTC_TIMESTAMP() - INTERVAL 1 DAY');
    db()->prepare('INSERT INTO password_tokens (user_id, token_hash, purpose, expires_at)
            VALUES (?, ?, ?, UTC_TIMESTAMP() + INTERVAL ' . TOKEN_HOURS[$purpose] . ' HOUR)')
        ->execute([$userId, hash('sha256', $token), $purpose]);
    // Het adres komt uit de configuratie: de Host-header van een verzoek is niet te vertrouwen.
    return rtrim(config('base_url'), '/') . '/admin/reset-password?token=' . $token;
}

/** Het ongebruikte, niet verlopen token van een actieve gebruiker, of null. */
function find_password_token(string $token): ?array
{
    $query = db()->prepare('SELECT t.id, t.user_id, u.username FROM password_tokens t JOIN users u ON u.id = t.user_id
        WHERE t.token_hash = ? AND t.used_at IS NULL AND t.expires_at > UTC_TIMESTAMP() AND u.is_active = 1');
    $query->execute([hash('sha256', $token)]);
    return $query->fetch() ?: null;
}

/** Verbruikt het token en stelt het wachtwoord in. False als een ander verzoek het token voor was. */
function redeem_password_token(array $token, string $password): bool
{
    $db = db();
    $db->beginTransaction();
    try {
        $claim = $db->prepare('UPDATE password_tokens SET used_at = UTC_TIMESTAMP() WHERE id = ? AND used_at IS NULL');
        $claim->execute([$token['id']]);
        if ($claim->rowCount() !== 1) {
            $db->rollBack();
            return false;
        }
        set_password($token['user_id'], $password, $token['user_id']);
        // Andere openstaande links vervallen, en een blokkade door mislukte pogingen ook.
        $db->prepare('UPDATE password_tokens SET used_at = UTC_TIMESTAMP() WHERE user_id = ? AND used_at IS NULL')
            ->execute([$token['user_id']]);
        $db->prepare("DELETE FROM login_attempts WHERE kind = 'login' AND username = ?")->execute([$token['username']]);
        $db->commit();
    } catch (Throwable $error) {
        $db->rollBack();
        throw $error;
    }
    return true;
}
