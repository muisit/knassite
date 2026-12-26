<?php
declare(strict_types=1);

function sync_log(string $message): void
{
    if (!SYNC_QUIET) {
        fwrite(STDOUT, "$message\n");
    }
}

function sync_warn(string $message): void
{
    fwrite(STDERR, "$message\n");
}

/**
 * GET-verzoek via curl, of via de PHP-streams als curl ontbreekt.
 *
 * @return array{status:int, type:string, body:string}
 */
function http_get(string $url, string $userAgent, int $timeout = 30): array
{
    $maxBytes = 30 * 1024 * 1024;
    if (function_exists('curl_init')) {
        $body = '';
        $handle = curl_init($url);
        curl_setopt_array($handle, [
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_MAXREDIRS => 5,
            CURLOPT_PROTOCOLS => CURLPROTO_HTTP | CURLPROTO_HTTPS,
            CURLOPT_TIMEOUT => $timeout,
            CURLOPT_USERAGENT => $userAgent,
            CURLOPT_ENCODING => '',
            CURLOPT_WRITEFUNCTION => function ($handle, string $chunk) use (&$body, $maxBytes): int {
                $body .= $chunk;
                return strlen($body) > $maxBytes ? -1 : strlen($chunk);
            },
        ]);
        if (curl_exec($handle) === false) {
            throw new RuntimeException(curl_error($handle));
        }
        return [
            'status' => (int) curl_getinfo($handle, CURLINFO_RESPONSE_CODE),
            'type' => (string) curl_getinfo($handle, CURLINFO_CONTENT_TYPE),
            'body' => $body,
        ];
    }

    $context = stream_context_create(['http' => ['user_agent' => $userAgent, 'timeout' => $timeout, 'ignore_errors' => true, 'max_redirects' => 5]]);
    $body = @file_get_contents($url, false, $context, 0, $maxBytes + 1);
    if ($body === false || strlen($body) > $maxBytes) {
        throw new RuntimeException($body === false ? (error_get_last()['message'] ?? 'niet bereikbaar') : 'antwoord te groot');
    }
    $status = 0;
    $type = '';
    foreach ($http_response_header ?? [] as $line) {
        if (preg_match('~^HTTP/\S+\s+(\d+)~', $line, $m)) {
            $status = (int) $m[1];
            $type = '';
        } elseif (stripos($line, 'content-type:') === 0) {
            $type = trim(substr($line, 13));
        }
    }
    return ['status' => $status, 'type' => $type, 'body' => $body];
}

function http_get_ok(string $url, string $userAgent, int $timeout = 30): array
{
    $response = http_get($url, $userAgent, $timeout);
    if ($response['status'] < 200 || $response['status'] >= 300) {
        throw new RuntimeException("HTTP {$response['status']} voor $url");
    }
    return $response;
}

/** Schrijft in één keer, zodat bezoekers nooit een half bestand zien. */
function write_atomic(string $file, string $content): void
{
    if (!is_dir(dirname($file)) && !mkdir(dirname($file), 0775, true) && !is_dir(dirname($file))) {
        throw new RuntimeException('Kan map niet aanmaken: ' . dirname($file));
    }
    $temp = $file . '.' . getmypid() . '.tmp';
    if (file_put_contents($temp, $content) !== strlen($content) || !chmod($temp, 0644) || !rename($temp, $file)) {
        @unlink($temp);
        throw new RuntimeException("Kan niet schrijven naar $file");
    }
}

function write_data(string $name, array $data): void
{
    write_atomic(DATA_DIR . "/$name.json", json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE | JSON_THROW_ON_ERROR) . "\n");
}

function sync_now(): string
{
    return gmdate('Y-m-d\TH:i:s.000\Z');
}
