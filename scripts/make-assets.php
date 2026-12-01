<?php
/**
 * Generates web-ready brand assets from assets-src/ using GD:
 *   logo.png (on light), logo-light.png (on dark), favicon PNGs, apple-touch-icon, og-default.png
 * Usage: php scripts/make-assets.php
 */
declare(strict_types=1);

$root = dirname(__DIR__);
$src = "$root/assets-src";
$out = "$root/public/assets/img";
@mkdir($out, 0755, true);

/** Crop to the bounding box of non-background pixels. */
function trim_image(GdImage $im, int $pad = 0): GdImage
{
    $w = imagesx($im); $h = imagesy($im);
    $minX = $w; $minY = $h; $maxX = 0; $maxY = 0;
    for ($y = 0; $y < $h; $y++) {
        for ($x = 0; $x < $w; $x++) {
            $c = imagecolorat($im, $x, $y);
            $a = ($c >> 24) & 0x7F;
            $r = ($c >> 16) & 0xFF; $g = ($c >> 8) & 0xFF; $b = $c & 0xFF;
            $isBg = $a > 110 || ($r > 248 && $g > 248 && $b > 248 && $a < 10 && false);
            if (!$isBg) {
                $minX = min($minX, $x); $minY = min($minY, $y);
                $maxX = max($maxX, $x); $maxY = max($maxY, $y);
            }
        }
    }
    $minX = max(0, $minX - $pad); $minY = max(0, $minY - $pad);
    $maxX = min($w - 1, $maxX + $pad); $maxY = min($h - 1, $maxY + $pad);
    $cw = $maxX - $minX + 1; $ch = $maxY - $minY + 1;
    $dst = imagecreatetruecolor($cw, $ch);
    imagealphablending($dst, false); imagesavealpha($dst, true);
    imagefill($dst, 0, 0, imagecolorallocatealpha($dst, 0, 0, 0, 127));
    imagecopy($dst, $im, 0, 0, $minX, $minY, $cw, $ch);
    return $dst;
}

function load(string $path): GdImage
{
    $im = imagecreatefrompng($path);
    imagealphablending($im, false); imagesavealpha($im, true);
    return $im;
}

function resize(GdImage $im, int $width): GdImage
{
    $h = (int) round(imagesy($im) * $width / imagesx($im));
    $dst = imagecreatetruecolor($width, $h);
    imagealphablending($dst, false); imagesavealpha($dst, true);
    imagefill($dst, 0, 0, imagecolorallocatealpha($dst, 0, 0, 0, 127));
    imagecopyresampled($dst, $im, 0, 0, 0, 0, $width, $h, imagesx($im), imagesy($im));
    return $dst;
}

// --- Logos -------------------------------------------------------------------
$light = load("$src/logo-on-light.png");
$lightHasAlpha = ((imagecolorat($light, 0, 0) >> 24) & 0x7F) > 100;
$light = $lightHasAlpha ? trim_image($light) : $light;
$logo = resize($light, 360);                  // 2x for a 180px display width
imagepng($logo, "$out/logo.png", 9);

$dark = trim_image(load("$src/logo-on-dark.png"));
$logoLight = resize($dark, 340);
imagepng($logoLight, "$out/logo-light.png", 9);
printf("logo.png %dx%d, logo-light.png %dx%d\n", imagesx($logo), imagesy($logo), imagesx($logoLight), imagesy($logoLight));

// --- Mark (the orange sail) for favicons: left portion of the dark-bg logo ----
// The sail sits before the wordmark; find the first fully transparent column gap.
$w = imagesx($dark); $h = imagesy($dark);
$gapX = (int) ($w * 0.12);
for ($x = (int) ($w * 0.05); $x < $w * 0.3; $x++) {
    $empty = true;
    for ($y = 0; $y < $h; $y++) {
        if ((((imagecolorat($dark, $x, $y)) >> 24) & 0x7F) < 110) { $empty = false; break; }
    }
    if ($empty) { $gapX = $x; break; }
}
$mark = imagecreatetruecolor($gapX, $h);
imagealphablending($mark, false); imagesavealpha($mark, true);
imagecopy($mark, $dark, 0, 0, 0, 0, $gapX, $h);
$mark = trim_image($mark);

function square_icon(GdImage $mark, int $size, array $bg, float $scale): GdImage
{
    $im = imagecreatetruecolor($size, $size);
    imagealphablending($im, true); imagesavealpha($im, true);
    if ($bg) {
        imagefill($im, 0, 0, imagecolorallocate($im, ...$bg));
    } else {
        imagealphablending($im, false);
        imagefill($im, 0, 0, imagecolorallocatealpha($im, 0, 0, 0, 127));
        imagealphablending($im, true);
    }
    $mh = (int) round($size * $scale);
    $mw = (int) round(imagesx($mark) * $mh / imagesy($mark));
    imagecopyresampled($im, $mark, (int) (($size - $mw) / 2), (int) (($size - $mh) / 2), 0, 0, $mw, $mh, imagesx($mark), imagesy($mark));
    return $im;
}
$navy = [23, 43, 80];
imagepng(square_icon($mark, 32, $navy, .8), "$out/favicon-32.png", 9);
imagepng(square_icon($mark, 180, $navy, .7), "$out/apple-touch-icon.png", 9);
imagepng(square_icon($mark, 512, $navy, .7), "$out/icon-512.png", 9);
echo "favicons written\n";

// --- Open Graph default image (1200x630) --------------------------------------
$og = imagecreatetruecolor(1200, 630);
imagealphablending($og, true);
imagefill($og, 0, 0, imagecolorallocate($og, ...$navy));
// Subtle skewed outlines echoing the sail mark
$orange = imagecolorallocatealpha($og, 236, 128, 9, 80);
$blue = imagecolorallocatealpha($og, 86, 136, 199, 95);
imagesetthickness($og, 3);
imagepolygon($og, [900, -40, 1260, -40, 1060, 700, 700, 700], $orange);
imagepolygon($og, [990, -40, 1300, -40, 1120, 700, 810, 700], $blue);
$big = resize($dark, 760);
imagecopy($og, $big, 110, (int) ((630 - imagesy($big)) / 2), 0, 0, imagesx($big), imagesy($big));
// Orange rule under the logo
imagefilledrectangle($og, 116, (int) ((630 + imagesy($big)) / 2) + 36, 196, (int) ((630 + imagesy($big)) / 2) + 41, imagecolorallocate($og, 236, 128, 9));
imagepng($og, "$out/og-default.png", 9);
echo "og-default.png written\n";
