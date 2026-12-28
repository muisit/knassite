<?php
// Gebruikersbeheer (alleen admin) en het eigen profiel.
declare(strict_types=1);

require_once APP_DIR . '/config.php';

require_once APP_DIR . '/api/keys.php';

/** UTC uit de database als Nederlandse tijd. */
function local_time(?string $utc): string
{
    if ($utc === null) {
        return 'nooit';
    }
    return (new DateTimeImmutable($utc, new DateTimeZone('UTC')))
        ->setTimezone(new DateTimeZone(date_default_timezone_get()))->format('d-m-Y H:i');
}

/** @return bool False als de pagina niet bestaat. */
function users_route(array $user, string $target, string $action, bool $post): bool
{
    if ($target === '') {
        admin_render('users', ['title' => 'Gebruikers', 'user' => $user, 'accounts' => list_users(), 'wide' => true]);
        return true;
    }
    if ($target === 'new') {
        if ($action !== '') {
            return false;
        }
        new_user_page($user, $post);
        return true;
    }
    $account = find_user_by_id((int) $target);
    if (!$account) {
        return false;
    }
    match ($action) {
        'delete' => delete_user_page($user, $account, $post),
        'send-link' => send_link_action($account, $post),
        default => edit_user_page($user, $account, $post),
    };
    return true;
}

/** Velden uit het formulier, opgeschoond. */
function posted_user(): array
{
    return [
        'username' => strtolower(trim(post_param('username'))),
        'display_name' => trim(post_param('display_name')),
        'email' => trim(post_param('email')),
        'role' => post_param('role'),
    ];
}

function new_user_page(array $user, bool $post): void
{
    $form = ['username' => '', 'display_name' => '', 'email' => '', 'role' => 'editor'];
    $errors = [];
    if ($post) {
        $form = posted_user();
        $errors = user_errors(...array_values($form)) ?: duplicate_user_errors($form['username'], $form['email']);
        if (!$errors) {
            $id = create_user($form['username'], $form['display_name'], $form['email'], $form['role'], $user['id']);
            if (send_invite_mail(find_user_by_id($id))) {
                flash("Gebruiker {$form['username']} is toegevoegd en heeft een uitnodiging gekregen.");
            } else {
                flash("Gebruiker {$form['username']} is toegevoegd, maar de uitnodiging is niet verzonden.", 'error');
            }
            admin_redirect('/admin/users');
            return;
        }
    }
    admin_render('user-form', ['title' => 'Gebruiker toevoegen', 'user' => $user, 'account' => null, 'form' => $form, 'errors' => $errors]);
}

function edit_user_page(array $user, array $account, bool $post): void
{
    $self = $account['id'] === $user['id'];
    $form = $account;
    $errors = [];
    if ($post) {
        $form = posted_user();
        $form['is_active'] = post_param('is_active') === '1';
        // Deze velden staan voor jezelf uit en worden dan niet meegestuurd.
        if ($self) {
            $form['role'] = $account['role'];
            $form['is_active'] = true;
        }
        $errors = user_errors($form['username'], $form['display_name'], $form['email'], $form['role'])
            ?: duplicate_user_errors($form['username'], $form['email'], $account['id']);
        if (!$errors) {
            try {
                update_user($user['id'], $account, $form['username'], $form['display_name'], $form['email'], $form['role'], $form['is_active']);
                flash("Gebruiker {$form['username']} is opgeslagen.");
                admin_redirect('/admin/users');
                return;
            } catch (UserRuleException $error) {
                $errors = [$error->getMessage()];
            }
        }
    }
    $editor = $account['updated_by'] === null ? null : find_user_by_id($account['updated_by']);
    admin_render('user-form', [
        'title' => 'Gebruiker bewerken', 'user' => $user, 'account' => $account, 'form' => $form, 'errors' => $errors,
        'changed' => local_time($account['updated_at']) . ' door ' . ($editor['display_name'] ?? 'de commandoregel of een verwijderde gebruiker'),
    ]);
}

function send_link_action(array $account, bool $post): void
{
    if ($post && $account['is_active']) {
        if ($account['password_hash'] === null) {
            $sent = send_invite_mail($account);
        } else {
            $sent = send_reset_link_mail($account);
        }
        $sent ? flash("De link is verstuurd naar {$account['email']}.") : flash('De mail is niet verzonden.', 'error');
    }
    admin_redirect("/admin/users/{$account['id']}");
}

function delete_user_page(array $user, array $account, bool $post): void
{
    $error = $account['id'] === $user['id'] ? 'Je kunt jezelf niet verwijderen.' : null;
    if ($post && $error === null) {
        try {
            delete_user($user['id'], $account['id']);
            flash("Gebruiker {$account['username']} is verwijderd.");
            admin_redirect('/admin/users');
            return;
        } catch (UserRuleException $exception) {
            $error = $exception->getMessage();
        }
    }
    admin_render('user-delete', ['title' => 'Gebruiker verwijderen', 'user' => $user, 'account' => $account, 'error' => $error]);
}

/** De API-sleutel maken of intrekken vanuit het profiel. */
function api_key_action(array $user, string $op): void
{
    if ($op === 'key-revoke') {
        delete_api_key($user['id']);
        flash('De sleutel is ingetrokken.');
    } else {
        create_api_key($user['id']);
        flash('De sleutel is gemaakt.');
    }
    admin_redirect('/admin/profile');
}

function profile_page(array $user, bool $post): void
{
    $form = $user;
    $errors = [];
    $op = post_param('op');
    if ($post && in_array($op, ['key-create', 'key-revoke'], true)) {
        api_key_action($user, $op);
        return;
    } elseif ($post) {
        $name = trim(post_param('display_name'));
        $email = trim(post_param('email'));
        $password = post_param('password');
        $form = ['display_name' => $name, 'email' => $email] + $user;
        $errors = user_errors($user['username'], $name, $email, $user['role'])
            ?: duplicate_user_errors($user['username'], $email, $user['id']);
        if ($password !== '') {
            $error = password_error($password)
                ?? ($password === post_param('repeat') ? null : 'De wachtwoorden zijn niet gelijk.');
            if ($error !== null) {
                $errors[] = $error;
            }
        }
        $newEmail = strcasecmp($email, $user['email']) !== 0;
        // Wie een open sessie vindt, mag daarmee het account niet kunnen overnemen.
        if (!$errors && ($password !== '' || $newEmail)) {
            $error = current_password_error($user, post_param('current'));
            if ($error !== null) {
                $errors[] = $error;
            }
        }
        if (!$errors) {
            update_profile($user['id'], $name, $email);
            if ($newEmail || $password !== '') {
                revoke_password_links($user['id']);
            }
            if ($password !== '') {
                set_password($user['id'], $password, $user['id']);
                // Deze sessie blijft bestaan, alle andere vervallen.
                session_regenerate_id(true);
                $_SESSION['session_version'] = find_user_by_id($user['id'])['session_version'];
            }
            flash('Je profiel is opgeslagen.');
            admin_redirect('/admin/profile');
            return;
        }
    }
    admin_render('profile', [
        'title' => 'Profiel', 'user' => $user, 'form' => $form, 'errors' => $errors,
        'key' => find_api_key($user['id']),
        'apiUrl' => rtrim(config('base_url'), '/') . '/api',
    ]);
}
