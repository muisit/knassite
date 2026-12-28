<?php
// Gebruikers: opzoeken, controleren en opslaan. Gebruikt door het beheer en door bin/user.php.
declare(strict_types=1);

require_once APP_DIR . '/db.php';

const ROLES = ['admin', 'editor'];
const PASSWORD_MIN = 12;
const PASSWORD_MAX = 1000;

function find_user_by_id(int $id): ?array
{
    $query = db()->prepare('SELECT * FROM users WHERE id = ?');
    $query->execute([$id]);
    return $query->fetch() ?: null;
}

/** Zoekt op loginnaam of e-mailadres; een loginnaam bevat nooit een @. */
function find_user_by_login(string $login): ?array
{
    $column = str_contains($login, '@') ? 'email' : 'username';
    $query = db()->prepare("SELECT * FROM users WHERE $column = ?");
    $query->execute([$login]);
    return $query->fetch() ?: null;
}

/** @return list<string> Foutmeldingen; leeg als alles in orde is. */
function user_errors(string $username, string $name, string $email, string $role): array
{
    $errors = [];
    if (!preg_match('~^[a-z0-9._-]{3,32}$~D', $username)) {
        $errors[] = 'De loginnaam heeft 3 tot 32 tekens: a-z, 0-9, punt, streepje of liggend streepje.';
    }
    if ($name === '' || mb_strlen($name) > 100) {
        $errors[] = 'Vul een naam in van hooguit 100 tekens.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190) {
        $errors[] = 'Vul een geldig e-mailadres in.';
    }
    if (!in_array($role, ROLES, true)) {
        $errors[] = 'De rol is ' . implode(' of ', ROLES) . '.';
    }
    return $errors;
}

function password_error(string $password): ?string
{
    if (mb_strlen($password) < PASSWORD_MIN) {
        return 'Het wachtwoord moet minstens ' . PASSWORD_MIN . ' tekens zijn.';
    }
    return strlen($password) > PASSWORD_MAX ? 'Het wachtwoord is te lang.' : null;
}

/** Maakt een gebruiker zonder wachtwoord. $by is null vanaf de commandoregel. */
function create_user(string $username, string $name, string $email, string $role, ?int $by = null): int
{
    db()->prepare('INSERT INTO users (username, display_name, email, role, created_by, updated_by) VALUES (?, ?, ?, ?, ?, ?)')
        ->execute([$username, $name, $email, $role, $by, $by]);
    return (int) db()->lastInsertId();
}

/** Stelt het wachtwoord in; bestaande sessies van deze gebruiker vervallen. */
function set_password(int $id, string $password, ?int $by = null): void
{
    db()->prepare('UPDATE users SET password_hash = ?, password_changed_at = UTC_TIMESTAMP(),
            session_version = session_version + 1, updated_at = UTC_TIMESTAMP(), updated_by = ? WHERE id = ?')
        ->execute([password_hash($password, PASSWORD_ARGON2ID), $by, $id]);
    // Een nieuw wachtwoord na misbruik moet ook de API afsluiten.
    db()->prepare('DELETE FROM api_keys WHERE user_id = ?')->execute([$id]);
}

/** Een regel voor de gebruiker die de ander wijzigt, is niet meer geldig. */
final class UserRuleException extends RuntimeException
{
}

/** @return list<array<string,mixed>> */
function list_users(): array
{
    return db()->query('SELECT * FROM users ORDER BY display_name, username')->fetchAll();
}

/** Is de loginnaam of het adres al in gebruik bij een ander? */
function duplicate_user_errors(string $username, string $email, int $exceptId = 0): array
{
    $errors = [];
    foreach (['username' => [$username, 'Die loginnaam bestaat al.'], 'email' => [$email, 'Dat e-mailadres is al in gebruik.']] as $column => [$value, $message]) {
        $query = db()->prepare("SELECT 1 FROM users WHERE $column = ? AND id <> ?");
        $query->execute([$value, $exceptId]);
        if ($query->fetchColumn()) {
            $errors[] = $message;
        }
    }
    return $errors;
}

/** Openstaande wachtwoordlinks vervallen, bijvoorbeeld omdat ze naar een oud adres zijn gestuurd. */
function revoke_password_links(int $userId): void
{
    db()->prepare('UPDATE password_tokens SET used_at = UTC_TIMESTAMP() WHERE user_id = ? AND used_at IS NULL')
        ->execute([$userId]);
}

/**
 * Voert een wijziging door een admin uit. De actieve admins worden vergrendeld, zodat twee admins
 * elkaar niet gelijktijdig kunnen uitschakelen en er altijd een admin overblijft.
 */
function as_admin(int $actorId, callable $change): void
{
    $db = db();
    $db->beginTransaction();
    try {
        $admins = $db->query("SELECT id FROM users WHERE role = 'admin' AND is_active = 1 FOR UPDATE")->fetchAll(PDO::FETCH_COLUMN);
        if (!in_array($actorId, $admins, true)) {
            throw new UserRuleException('Je bent geen actieve admin meer.');
        }
        $change();
        $db->commit();
    } catch (Throwable $error) {
        $db->rollBack();
        throw $error;
    }
}

/** Jezelf uitschakelen of je eigen rol verlagen kan niet. */
function update_user(int $actorId, array $account, string $username, string $name, string $email, string $role, bool $active): void
{
    $id = $account['id'];
    if ($id === $actorId && ($role !== $account['role'] || !$active)) {
        throw new UserRuleException('Je kunt je eigen rol niet wijzigen en jezelf niet uitschakelen.');
    }
    as_admin($actorId, function () use ($actorId, $account, $id, $username, $name, $email, $role, $active) {
        // Een andere rol of (de)activering logt de gebruiker uit.
        $logout = $role !== $account['role'] || $active !== (bool) $account['is_active'];
        db()->prepare('UPDATE users SET username = ?, display_name = ?, email = ?, role = ?, is_active = ?,
                session_version = session_version + ?, updated_at = UTC_TIMESTAMP(), updated_by = ? WHERE id = ?')
            ->execute([$username, $name, $email, $role, (int) $active, (int) $logout, $actorId, $id]);
        if (!$active || strcasecmp($email, $account['email']) !== 0) {
            revoke_password_links($id);
        }
    });
}

function delete_user(int $actorId, int $id): void
{
    if ($id === $actorId) {
        throw new UserRuleException('Je kunt jezelf niet verwijderen.');
    }
    as_admin($actorId, function () use ($id) {
        db()->prepare('DELETE FROM users WHERE id = ?')->execute([$id]);
    });
}

function update_profile(int $id, string $name, string $email): void
{
    db()->prepare('UPDATE users SET display_name = ?, email = ?, updated_at = UTC_TIMESTAMP(), updated_by = ? WHERE id = ?')
        ->execute([$name, $email, $id, $id]);
}
