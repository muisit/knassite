<?php
// De JSON-API onder /api, voor programma's en agents. Elk verzoek vraagt een sleutel uit het profiel.
// Geen sessie en dus geen CSRF: de sleutel wordt niet vanzelf door een browser meegestuurd.
// Gebruikersbeheer zit er bewust niet in. De beschrijving voor gebruikers van de API staat in api.md.
declare(strict_types=1);

require_once APP_DIR . '/api/keys.php';
require_once APP_DIR . '/api/input.php';
require_once APP_DIR . '/api/pages.php';
require_once APP_DIR . '/api/content.php';

/** Beëindigt het verzoek met een foutmelding. */
final class ApiError extends RuntimeException
{
    public function __construct(public int $status, string $message, public array $extra = [])
    {
        parent::__construct($message);
    }
}

function api_dispatch(string $path): void
{
    header('Cache-Control: no-store');
    header('X-Robots-Tag: noindex, nofollow');
    header('X-Content-Type-Options: nosniff');

    try {
        api_route($path);
    } catch (ApiError $error) {
        if ($error->status === 401) {
            header('WWW-Authenticate: Bearer');
        }
        json_response(['error' => $error->getMessage()] + $error->extra, $error->status);
    } catch (UploadException | CategoryException $error) {
        json_response(['error' => $error->getMessage()], 422);
    } catch (Throwable $error) {
        error_log('API: ' . $error);
        json_response(['error' => 'De API is tijdelijk niet beschikbaar.'], 503);
    }
}

function api_route(string $path): void
{
    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
    $header = (string) ($_SERVER['HTTP_AUTHORIZATION'] ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? '');
    $user = preg_match('~^Bearer\s+(knas_[0-9a-f]{48})\s*$~i', $header, $m) ? api_key_user($m[1]) : null;
    if (!$user) {
        throw new ApiError(401, 'Geef een geldige sleutel mee in de header "Authorization: Bearer <sleutel>". Een sleutel maak je in het beheer onder Profiel.');
    }

    if ($path === '/api' && $method === 'GET') {
        header('Content-Type: text/markdown; charset=utf-8');
        echo str_replace('{base}', rtrim(config('base_url'), '/'), (string) file_get_contents(APP_DIR . '/api/api.md'));
        return;
    }
    if ($path === '/api/schema' && $method === 'GET') {
        api_schema();
        return;
    }
    if (preg_match('~^/api/pages(?:/([a-z0-9-]{1,64})(?:/(blocks|publish|preview|revisions|restore)(?:/(\d{1,3}))?)?)?$~D', $path, $m)) {
        api_pages($user, $method, $m[1] ?? '', $m[2] ?? '', isset($m[3]) ? (int) $m[3] : null);
        return;
    }
    if (preg_match('~^/api/lists/(clubs|news|tournaments)(?:/(\d{1,9}))?$~D', $path, $m)) {
        api_lists($user, $method, $m[1], isset($m[2]) ? (int) $m[2] : null);
        return;
    }
    if (preg_match('~^/api/media-categories(?:/(\d{1,9}))?$~D', $path, $m)) {
        api_categories($method, isset($m[1]) ? (int) $m[1] : null);
        return;
    }
    if (preg_match('~^/api/media(?:/(\d{1,9}))?$~D', $path, $m)) {
        api_media($user, $method, isset($m[1]) ? (int) $m[1] : null);
        return;
    }
    throw new ApiError(404, 'Dit adres bestaat niet. Zie GET /api.');
}

/** @return array<string,mixed> De JSON uit het verzoek. */
function api_body(): array
{
    $body = json_decode((string) file_get_contents('php://input'), true, 64);
    if (!is_array($body) || ($body !== [] && array_is_list($body))) {
        throw new ApiError(400, 'Stuur een JSON-object als inhoud van het verzoek.');
    }
    return $body;
}

function api_method_not_allowed(): never
{
    throw new ApiError(405, 'Deze methode kan niet op dit adres. Zie GET /api.');
}
