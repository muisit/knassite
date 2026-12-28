<?php
// Inloggen, uitloggen en de ingelogde gebruiker.
declare(strict_types=1);

require_once APP_DIR . '/admin/users.php';

const ATTEMPT_WINDOW_MINUTES = 15;
const ATTEMPTS_PER_NAME = 5;
const ATTEMPTS_PER_IP = 20;

/** Wordt elk verzoek opnieuw uit de database gelezen, zodat uitschakelen direct werkt. */
function current_user(): ?array
{
    if (!isset($_SESSION['user_id'])) {
        return null;
    }
    $user = find_user_by_id($_SESSION['user_id']);
    if (!$user || !$user['is_active'] || $user['session_version'] !== $_SESSION['session_version']) {
        reset_session();
        return null;
    }
    return $user;
}

/**
 * Telt een poging en zegt of die nog mag. Eerst schrijven en dan tellen, zodat
 * gelijktijdige verzoeken de grens niet samen kunnen passeren.
 */
function allow_attempt(string $kind, string $username, string $ip): bool
{
    $db = db();
    $db->exec('DELETE FROM login_attempts WHERE created_at < UTC_TIMESTAMP() - INTERVAL 1 DAY');
    $db->prepare('INSERT INTO login_attempts (username, ip, kind) VALUES (?, ?, ?)')->execute([$username, $ip, $kind]);
    $id = $db->lastInsertId();

    $count = $db->prepare('SELECT COALESCE(SUM(username = ?), 0) AS by_name, COUNT(*) AS by_ip FROM login_attempts
        WHERE kind = ? AND ip = ? AND created_at > UTC_TIMESTAMP() - INTERVAL ' . ATTEMPT_WINDOW_MINUTES . ' MINUTE');
    $count->execute([$username, $kind, $ip]);
    $row = $count->fetch();
    if ($row['by_name'] <= ATTEMPTS_PER_NAME && $row['by_ip'] <= ATTEMPTS_PER_IP) {
        return true;
    }
    // Geweigerde pogingen tellen niet mee, anders houdt de wachttijd nooit op.
    $db->prepare('DELETE FROM login_attempts WHERE id = ?')->execute([$id]);
    return false;
}

/** @return ?string Foutmelding, of null als het inloggen gelukt is. */
function attempt_login(string $login, string $password): ?string
{
    $login = mb_substr(mb_strtolower(trim($login)), 0, 190);
    $ip = (string) ($_SERVER['REMOTE_ADDR'] ?? '');
    $user = find_user_by_login($login);
    // Naam en e-mailadres van dezelfde gebruiker delen één teller.
    $key = $user['username'] ?? $login;

    if (!allow_attempt('login', $key, $ip)) {
        return 'Te veel mislukte pogingen. Probeer het over een kwartier opnieuw.';
    }

    $valid = false;
    if (strlen($password) <= PASSWORD_MAX) {
        if ($user && $user['password_hash'] !== null) {
            $valid = password_verify($password, $user['password_hash']);
        } else {
            // Kost evenveel tijd als controleren, zodat de duur niet verraadt of het account bestaat.
            password_hash($password, PASSWORD_ARGON2ID);
        }
    }
    if (!$valid || !$user['is_active']) {
        return 'Onjuiste combinatie van naam en wachtwoord.';
    }

    db()->prepare("DELETE FROM login_attempts WHERE kind = 'login' AND username = ? AND ip = ?")->execute([$key, $ip]);
    if (password_needs_rehash($user['password_hash'], PASSWORD_ARGON2ID)) {
        db()->prepare('UPDATE users SET password_hash = ? WHERE id = ?')
            ->execute([password_hash($password, PASSWORD_ARGON2ID), $user['id']]);
    }
    db()->prepare('UPDATE users SET last_login_at = UTC_TIMESTAMP() WHERE id = ?')->execute([$user['id']]);

    session_regenerate_id(true);
    unset($_SESSION['csrf']);
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['session_version'] = $user['session_version'];
    $_SESSION['login_at'] = $_SESSION['seen_at'] = time();
    return null;
}

/** Controleert het huidige wachtwoord, met dezelfde begrenzing als bij het inloggen. */
function current_password_error(array $user, string $password): ?string
{
    $ip = (string) ($_SERVER['REMOTE_ADDR'] ?? '');
    if (!allow_attempt('login', $user['username'], $ip)) {
        return 'Te veel mislukte pogingen. Probeer het over een kwartier opnieuw.';
    }
    if (strlen($password) > PASSWORD_MAX || !password_verify($password, (string) $user['password_hash'])) {
        return 'Vul je huidige wachtwoord in.';
    }
    db()->prepare("DELETE FROM login_attempts WHERE kind = 'login' AND username = ? AND ip = ?")->execute([$user['username'], $ip]);
    return null;
}
