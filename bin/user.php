#!/usr/bin/env php
<?php
/**
 * Gebruikers beheren vanaf de commandoregel.
 *   php bin/user.php create --username=NAAM --name="Volledige naam" --email=ADRES --role=admin|editor
 *   php bin/user.php password NAAM     (vraagt het wachtwoord, of leest het van de invoer)
 *   php bin/user.php reset-link NAAM   (toont een herstellink, voor als de mail niet aankomt)
 */
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit;
}

require __DIR__ . '/../app/bootstrap.php';
require APP_DIR . '/admin/tokens.php';

function fail(string $message): never
{
    fwrite(STDERR, "$message\n");
    exit(1);
}

function read_password(string $prompt): string
{
    $terminal = stream_isatty(STDIN);
    if ($terminal) {
        fwrite(STDOUT, $prompt);
        shell_exec('stty -echo');
    }
    $password = rtrim((string) fgets(STDIN), "\r\n");
    if ($terminal) {
        shell_exec('stty echo');
        fwrite(STDOUT, "\n");
    }
    return $password;
}

try {
    switch ($argv[1] ?? '') {
        case 'create':
            $options = [];
            foreach (array_slice($argv, 2) as $arg) {
                if (!preg_match('~^--(username|name|email|role)=(.*)$~s', $arg, $m)) {
                    fail("Onbekend argument: $arg");
                }
                $options[$m[1]] = trim($m[2]);
            }
            $username = strtolower($options['username'] ?? '');
            $fields = [$username, $options['name'] ?? '', $options['email'] ?? '', $options['role'] ?? ''];
            if ($errors = user_errors(...$fields)) {
                fail(implode("\n", $errors));
            }
            if (find_user_by_login($username) || find_user_by_login($fields[2])) {
                fail('Die loginnaam of dat e-mailadres bestaat al.');
            }
            create_user(...$fields);
            echo "Gebruiker $username aangemaakt, nog zonder wachtwoord.\n";
            break;

        case 'password':
            $user = find_user_by_login($argv[2] ?? '') ?? fail('Onbekende gebruiker.');
            $password = read_password('Nieuw wachtwoord: ');
            if ($error = password_error($password)) {
                fail($error);
            }
            if (stream_isatty(STDIN) && read_password('Herhaal: ') !== $password) {
                fail('De wachtwoorden zijn niet gelijk.');
            }
            set_password($user['id'], $password);
            echo "Wachtwoord van {$user['username']} ingesteld.\n";
            break;

        case 'reset-link':
            $user = find_user_by_login($argv[2] ?? '') ?? fail('Onbekende gebruiker.');
            if (!$user['is_active']) {
                fail('Deze gebruiker is uitgeschakeld.');
            }
            echo create_password_link($user['id'], 'reset'), "\n";
            break;

        default:
            fail('Gebruik: php bin/user.php create|password|reset-link (zie de toelichting bovenin het bestand).');
    }
} catch (PDOException $error) {
    fail('Databasefout: ' . $error->getMessage());
}
