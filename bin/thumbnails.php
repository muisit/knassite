#!/usr/bin/env php
<?php
/**
 * Maakt de ontbrekende kleinere versies van geüploade foto's. Eenmalig na het bijwerken van de site;
 * nog eens draaien kan geen kwaad. Gebruik: php bin/thumbnails.php
 * De foto's zelf blijven ongewijzigd.
 */
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit;
}

require __DIR__ . '/../app/bootstrap.php';
ini_set('memory_limit', '384M');

$types = ['jpg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp'];
$done = $failed = 0;
foreach (glob(PUBLIC_DIR . '/uploads/*.{jpg,png,webp}', GLOB_BRACE) ?: [] as $file) {
    if (is_variant($file)) {
        continue;
    }
    $size = getimagesize($file);
    $missing = $size && array_filter(IMAGE_WIDTHS, fn ($width) => $width < $size[0] && !is_file(variant_path($file, $width)));
    if (!$missing) {
        continue;
    }
    $image = @imagecreatefromstring((string) file_get_contents($file));
    if (!$image) {
        fwrite(STDERR, 'Niet te lezen: ' . basename($file) . "\n");
        $failed++;
        continue;
    }
    imagepalettetotruecolor($image);
    write_variants($image, $file, $types[pathinfo($file, PATHINFO_EXTENSION)]);
    $done++;
}
echo "Kleinere versies gemaakt voor $done foto's.\n";
exit($failed ? 1 : 0);
