<?php

declare(strict_types=1);

function convertPngToJpeg(string $src, string $dst): void
{
    if (!is_file($src)) {
        fwrite(STDERR, "Missing: {$src}\n");
        exit(1);
    }

    $im = @imagecreatefrompng($src);
    if (!$im) {
        fwrite(STDERR, "Failed to read PNG: {$src}\n");
        exit(1);
    }

    if (!imagejpeg($im, $dst, 90)) {
        imagedestroy($im);
        fwrite(STDERR, "Failed to write JPG: {$dst}\n");
        exit(1);
    }

    imagedestroy($im);
    fwrite(STDOUT, "Wrote: {$dst}\n");
}

function whitenBlackBackgroundJpeg(string $srcJpg, string $dstJpg, int $threshold = 35): void
{
    if (!is_file($srcJpg)) {
        fwrite(STDERR, "Missing: {$srcJpg}\n");
        exit(1);
    }

    $im = @imagecreatefromjpeg($srcJpg);
    if (!$im) {
        fwrite(STDERR, "Failed to read JPG: {$srcJpg}\n");
        exit(1);
    }

    $w = imagesx($im);
    $h = imagesy($im);
    $white = imagecolorallocate($im, 255, 255, 255);

    // Replace very dark pixels with white to remove black background.
    for ($y = 0; $y < $h; $y++) {
        for ($x = 0; $x < $w; $x++) {
            $rgb = imagecolorat($im, $x, $y);
            $r = ($rgb >> 16) & 0xFF;
            $g = ($rgb >> 8) & 0xFF;
            $b = $rgb & 0xFF;
            if ($r <= $threshold && $g <= $threshold && $b <= $threshold) {
                imagesetpixel($im, $x, $y, $white);
            }
        }
    }

    if (!imagejpeg($im, $dstJpg, 92)) {
        imagedestroy($im);
        fwrite(STDERR, "Failed to write JPG: {$dstJpg}\n");
        exit(1);
    }

    imagedestroy($im);
    fwrite(STDOUT, "Cleaned: {$dstJpg}\n");
}

if (!extension_loaded('gd')) {
    fwrite(STDERR, "GD is not enabled.\n");
    exit(1);
}

$root = dirname(__DIR__);
convertPngToJpeg($root . '/public/images/Logo-CMC.png', $root . '/public/images/Logo-CMC.jpg');
convertPngToJpeg($root . '/public/images/ofppt.png', $root . '/public/images/ofppt.jpg');
whitenBlackBackgroundJpeg($root . '/public/images/Logo-CMC.jpg', $root . '/public/images/Logo-CMC.jpg');
whitenBlackBackgroundJpeg($root . '/public/images/ofppt.jpg', $root . '/public/images/ofppt.jpg');

