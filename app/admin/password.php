<?php
// Pagina's "wachtwoord vergeten" en "wachtwoord instellen". Zonder login bereikbaar.
declare(strict_types=1);

require_once APP_DIR . '/admin/tokens.php';
require_once APP_DIR . '/admin/mail.php';

const RESET_MAILS_PER_HOUR = 5;
/** Zo lang duurt een aanvraag altijd, zodat de duur niet verraadt of er mail verstuurd is. */
const FORGOT_SECONDS = 2.0;

function send_reset_mail(array $user): void
{
    $recent = db()->prepare("SELECT COUNT(*) FROM password_tokens
        WHERE user_id = ? AND purpose = 'reset' AND created_at > UTC_TIMESTAMP() - INTERVAL 1 HOUR");
    $recent->execute([$user['id']]);
    if ($recent->fetchColumn() >= RESET_MAILS_PER_HOUR) {
        return;
    }
    if (!send_reset_link_mail($user)) {
        error_log("Beheer: herstelmail voor gebruiker {$user['id']} niet verzonden.");
    }
}

function send_reset_link_mail(array $user): bool
{
    $link = create_password_link($user['id'], 'reset');
    $body = "Beste {$user['display_name']},\n\n"
        . "Er is gevraagd om een nieuw wachtwoord voor het KNAS-beheer (loginnaam: {$user['username']}).\n"
        . "Stel het in via deze link, die 1 uur geldig is en één keer werkt:\n\n$link\n\n"
        . "Heb je dit niet aangevraagd? Dan hoef je niets te doen.\n";
    return send_mail($user['email'], 'Nieuw wachtwoord voor het KNAS-beheer', $body);
}

function send_invite_mail(array $user): bool
{
    $link = create_password_link($user['id'], 'invite');
    $body = "Beste {$user['display_name']},\n\n"
        . "Er is een account voor je gemaakt voor het KNAS-beheer (loginnaam: {$user['username']}).\n"
        . "Stel je wachtwoord in via deze link, die 72 uur geldig is en één keer werkt:\n\n$link\n\n"
        . "Is de link verlopen? Kies dan \"Wachtwoord vergeten\" op de inlogpagina.\n";
    return send_mail($user['email'], 'Je account voor het KNAS-beheer', $body);
}

function forgot_password_page(bool $post): void
{
    $vars = ['title' => 'Wachtwoord vergeten', 'sent' => false, 'error' => null];
    if ($post) {
        $started = microtime(true);
        $login = mb_substr(mb_strtolower(trim(post_param('login'))), 0, 190);
        $user = find_user_by_login($login);
        if (!allow_attempt('reset', $user['username'] ?? $login, (string) ($_SERVER['REMOTE_ADDR'] ?? ''))) {
            $vars['error'] = 'Te veel aanvragen. Probeer het over een kwartier opnieuw.';
        } else {
            if ($user && $user['is_active']) {
                send_reset_mail($user);
            }
            usleep((int) max(0, (FORGOT_SECONDS - (microtime(true) - $started)) * 1_000_000));
            $vars['sent'] = true;
        }
    }
    admin_render('forgot-password', $vars);
}

function reset_password_page(bool $post): void
{
    $token = $post ? post_param('token') : query_param('token');
    $found = find_password_token($token);
    $error = null;
    if ($found && $post) {
        $password = post_param('password');
        $error = password_error($password)
            ?? ($password === post_param('repeat') ? null : 'De wachtwoorden zijn niet gelijk.');
        if ($error === null) {
            if (redeem_password_token($found, $password)) {
                reset_session();
                flash('Je wachtwoord is ingesteld. Je kunt nu inloggen.');
                admin_redirect('/admin/login');
                return;
            }
            $found = null;
        }
    }
    admin_render('reset-password', ['title' => 'Wachtwoord instellen', 'token' => $token, 'found' => $found, 'error' => $error]);
}
