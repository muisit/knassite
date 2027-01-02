<?php
declare(strict_types=1);

const ROOT_DIR = __DIR__ . '/..';
const APP_DIR = __DIR__;
const PUBLIC_DIR = ROOT_DIR . '/public';
const TEMPLATE_DIR = ROOT_DIR . '/templates';
const DATA_DIR = ROOT_DIR . '/var/data';
const SEED_DIR = APP_DIR . '/seed';

date_default_timezone_set('Europe/Amsterdam');

/** Pad waaronder de site draait: '' in de root, of bijvoorbeeld '/knas' in een submap. */
function base_path(): string
{
    static $base = null;
    if ($base === null) {
        $script = str_replace('\\', '/', (string) ($_SERVER['SCRIPT_NAME'] ?? '/index.php'));
        // De testserver van PHP zet bij onbekende paden het verzoekpad in SCRIPT_NAME.
        $base = PHP_SAPI === 'cli-server' || !str_ends_with($script, '/index.php') ? '' : substr($script, 0, -strlen('/index.php'));
    }
    return $base;
}

function e(?string $text): string
{
    return htmlspecialchars((string) $text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Interne link, al ge-escaped voor gebruik in een attribuut. */
function url(string $path): string
{
    return e(base_path() . $path);
}

/** Verwijzing naar een bestand in public/. Externe adressen blijven ongewijzigd. */
function asset(string $path): string
{
    if (preg_match('~^(https?:|mailto:|tel:|#|/)~', $path)) {
        return e($path);
    }
    $version = '';
    if (str_starts_with($path, 'assets/')) {
        $file = PUBLIC_DIR . '/' . $path;
        $version = is_file($file) ? '?v=' . filemtime($file) : '';
    }
    return e(base_path() . '/' . $path . $version);
}

require_once __DIR__ . '/images.php';

/** Lucide-icoon als inline SVG. */
function icon(string $name, string $class = ''): string
{
    static $icons = null;
    $icons ??= require APP_DIR . '/data/icons.php';
    $classes = trim("lucide lucide-$name $class");
    return '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"'
        . ' stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="' . e($classes) . '" aria-hidden="true">'
        . ($icons[$name] ?? '') . '</svg>';
}

/** @param array<string,mixed> $vars */
function partial(string $name, array $vars = []): void
{
    extract($vars, EXTR_SKIP);
    require TEMPLATE_DIR . "/partials/$name.php";
}

/** Kleine letters, ook zonder de mbstring-extensie. */
function lower(string $text): string
{
    return function_exists('mb_strtolower')
        ? mb_strtolower($text, 'UTF-8')
        : strtr(strtolower($text), ['Ä' => 'ä', 'Ë' => 'ë', 'Ï' => 'ï', 'Ö' => 'ö', 'Ü' => 'ü', 'É' => 'é', 'È' => 'è']);
}

/** Query-parameter als tekst; arrays en dergelijke worden genegeerd. */
function query_param(string $key): string
{
    $value = $_GET[$key] ?? '';
    return is_string($value) ? $value : '';
}

require APP_DIR . '/content.php';
