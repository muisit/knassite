<?php
// Kleinere versies van geüploade foto's, zodat elke plek op de site een passend formaat laadt.
declare(strict_types=1);

/** Breedtes van de kleinere versies; de foto zelf is hooguit 2000 px. */
const IMAGE_WIDTHS = [320, 960];

/** Een kleinere versie staat naast de foto: uploads/naam.jpg krijgt uploads/naam.w320.jpg. */
function variant_path(string $path, int $width): string
{
    return (string) preg_replace('~\.(\w+)$~', ".w$width.$1", $path);
}

function is_variant(string $path): bool
{
    return (bool) preg_match('~\.w\d+\.\w+$~', $path);
}

/** Alleen eigen uploads: nieuwsfoto's en de vaste afbeeldingen van de site hebben geen kleinere versies. */
function has_variants(string $path): bool
{
    return (bool) preg_match('~^uploads/[^/]+\.(jpg|png|webp)$~', $path) && !is_variant($path);
}

/** De kleinste versie, voor miniaturen. Zonder kleinere versie is dat de foto zelf. */
function thumb_path(string $path): string
{
    $variant = variant_path($path, IMAGE_WIDTHS[0]);
    return has_variants($path) && is_file(PUBLIC_DIR . "/$variant") ? $variant : $path;
}

/**
 * De attributen src, srcset en sizes van een foto, klaar voor in een <img>.
 *
 * @param string $sizes Hoe breed de foto op die plek getoond wordt.
 */
function image_src(string $path, string $sizes): string
{
    $src = 'src="' . asset($path) . '"';
    if (!has_variants($path)) {
        return $src;
    }
    $set = [];
    foreach (IMAGE_WIDTHS as $width) {
        $variant = variant_path($path, $width);
        if (is_file(PUBLIC_DIR . "/$variant")) {
            $set[] = asset($variant) . " {$width}w";
        }
    }
    if (!$set || !($size = @getimagesize(PUBLIC_DIR . "/$path"))) {
        return $src;
    }
    $set[] = asset($path) . " {$size[0]}w";
    return $src . ' srcset="' . implode(', ', $set) . '" sizes="' . e($sizes) . '"';
}

function write_image(GdImage $image, string $target, string $type): void
{
    $saved = match ($type) {
        'image/jpeg' => imagejpeg($image, $target, 82),
        'image/png' => imagepng($image, $target),
        'image/webp' => imagewebp($image, $target, 82),
    };
    if (!$saved) {
        throw new RuntimeException("Schrijven naar $target mislukt.");
    }
    chmod($target, 0644);
}

/** Maakt de kleinere versies die smaller zijn dan de foto zelf. */
function write_variants(GdImage $image, string $target, string $type): void
{
    foreach (IMAGE_WIDTHS as $width) {
        if ($width >= imagesx($image)) {
            continue;
        }
        $height = max(1, (int) round(imagesy($image) * $width / imagesx($image)));
        $small = imagecreatetruecolor($width, $height);
        imagealphablending($small, false);
        imagesavealpha($small, true);
        imagecopyresampled($small, $image, 0, 0, 0, 0, $width, $height, imagesx($image), imagesy($image));
        write_image($small, variant_path($target, $width), $type);
    }
}

function delete_variants(string $file): void
{
    foreach (IMAGE_WIDTHS as $width) {
        $variant = variant_path($file, $width);
        if (is_file($variant)) {
            unlink($variant);
        }
    }
}

/** Is ergens in de foto iets doorzichtig? */
function has_transparency(GdImage $image): bool
{
    for ($y = 0, $h = imagesy($image), $w = imagesx($image); $y < $h; $y++) {
        for ($x = 0; $x < $w; $x++) {
            if (imagecolorat($image, $x, $y) >> 24) {
                return true;
            }
        }
    }
    return false;
}
