<?php

/**
 * Arogya Mantra — website image pipeline (non-AI).
 *
 * Reads the untouched client originals from storage/app/public/images/original/,
 * applies ONLY basic programmatic adjustments (crop, resize, mild brightness/contrast,
 * light sharpening) with PHP GD and writes WebP files to storage/app/public/images/optimized/.
 *
 * This is NOT AI enhancement. See IMAGE_INVENTORY.md.
 * Usage: php tools/process-images.php
 */
$root = dirname(__DIR__);
$src = "$root/storage/app/public/images/original";
$out = "$root/storage/app/public/images/optimized";
@mkdir($out, 0755, true);
@mkdir($src, 0755, true);
foreach (['enhanced', 'generated', 'uploads'] as $dir) {
    @mkdir("$root/storage/app/public/images/$dir", 0755, true);
}

// storage/ is git-ignored, so on a fresh clone copy the client originals from the committed
// images/ folder first. Files are only copied (never moved or modified) and existing copies are kept.
foreach (glob("$root/images/*") ?: [] as $file) {
    $target = "$src/".basename($file);
    if (is_file($file) && ! is_file($target)) {
        copy($file, $target);
    }
}

// slug => [original filename, centerX, centerY, widthFraction, aspect (w/h), adjust]
$map = [
    'sugandhi-utane' => ['WhatsApp Image 2026-12-14 at 13.22.53 (1).jpeg', .5, .44, 1, 3 / 4, true],
    'chandan-facepack' => ['WhatsApp Image 2026-12-14 at 13.22.53 (2).jpeg', .5, .45, .8, 3 / 4, true],
    'abhyanga-tail' => ['WhatsApp Image 2026-12-14 at 13.22.53.jpeg', .5, .42, 1, 3 / 4, true],
    'chyawanprash' => ['WhatsApp Image 2026-12-14 at 13.22.54 (1).jpeg', .45, .55, .8, 3 / 4, true],
    'amla-murabba' => ['WhatsApp Image 2026-12-14 at 13.22.54.jpeg', .43, .55, .8, 3 / 4, true],
    'keshya-tail' => ['WhatsApp Image 2026-12-14 at 13.22.55.jpeg', .5, .42, 1, 3 / 4, true],
    'shikakai-shampoo' => ['WhatsApp Image 2026-12-14 at 13.22.56 (1).jpeg', .5, .45, 1, 3 / 4, true],
    'handmade-soaps' => ['WhatsApp Image 2026-12-14 at 13.22.56 (2).jpeg', .5, .5, 1, 3 / 4, true],
    'keshya-tail-box' => ['WhatsApp Image 2026-12-14 at 13.22.56.jpeg', .5, .46, 1, 3 / 4, true],
    'ubtan-powder' => ['WhatsApp Image 2026-12-14 at 13.22.57 (1).jpeg', .5, .45, 1, 3 / 4, true],
    'kumkumadi-cream' => ['WhatsApp Image 2026-12-14 at 13.22.57 (2).jpeg', .5, .56, 1, 3 / 4, true],
    'ubtan-powder-2' => ['WhatsApp Image 2026-12-14 at 13.22.57.jpeg', .5, .6, 1, 3 / 4, true],
    'amla-murabba-promo' => ['WhatsApp Image 2026-12-14 at 13.22.58 (1).jpeg', .5, .5, 1, 1448 / 1086, false],
    'chandan-facepack-top' => ['WhatsApp Image 2026-12-14 at 13.22.58 3.29.34 PM.jpeg', .5, .55, 1, 3 / 4, true],
    'abhyanga-oil-batch' => ['WhatsApp Image 2026-12-14 at 13.23.02 (1).jpeg', .5, .45, 1, 3 / 4, true],
    'hair-oil-batch' => ['WhatsApp Image 2026-12-14 at 13.23.02.jpeg', .5, .5, 1, 16 / 9, true],
    'keshya-tail-wood' => ['WhatsApp Image 2026-12-14 at 13.23.03 (1).jpeg', .5, .35, 1, 3 / 4, true],
    'abhyanga-tail-wood' => ['WhatsApp Image 2026-12-14 at 13.23.03 (2).jpeg', .5, .38, 1, 3 / 4, true],
    'natural-soaps-colourful' => ['WhatsApp Image 2026-12-14 at 13.23.03.jpeg', .5, .5, 1, 16 / 9, true],
    'abhyanga-oil-classic' => ['WhatsApp Image 2026-12-14 at 13.23.04 (1).jpeg', .5, .5, 1, 3 / 4, true],
    'hair-oil-classic' => ['WhatsApp Image 2026-12-14 at 13.23.04.jpeg', .5, .5, 1, 3 / 4, true],
    'gift-hamper-lit' => ['WhatsApp Image 2026-12-14 at 13.23.05 (1).jpeg', .5, .5, 1, 16 / 9, true],
    'gift-kit-products' => ['WhatsApp Image 2026-12-14 at 13.23.05 (2).jpeg', .5, .5, 1, 16 / 9, true],
    'amla-murabba-jar' => ['WhatsApp Image 2026-12-14 at 13.23.05.jpeg', .5, .5, 1, 3 / 4, true],
    'gift-hamper-table' => ['WhatsApp Image 2026-12-14 at 13.23.06 (1).jpeg', .5, .5, 1, 16 / 9, true],
    'gift-hamper-top' => ['WhatsApp Image 2026-12-14 at 13.23.06.jpeg', .5, .45, 1, 3 / 4, true],
];

foreach ($map as $slug => [$file, $cx, $cy, $wf, $aspect, $adjust]) {
    $path = "$src/$file";
    if (! is_file($path)) {
        $g = glob("$src/".preg_replace('/[^A-Za-z0-9().-]/u', '*', $file));
        $path = $g[0] ?? $path;
    }
    $im = @imagecreatefromjpeg($path);
    if (! $im) {
        fwrite(STDERR, "SKIP (unreadable): $file\n");

        continue;
    }
    $W = imagesx($im);
    $H = imagesy($im);
    $cw = $W * $wf;
    $ch = $cw / $aspect;
    if ($ch > $H) {
        $ch = $H;
        $cw = $ch * $aspect;
    }
    $x = max(0, min($W - $cw, $cx * $W - $cw / 2));
    $y = max(0, min($H - $ch, $cy * $H - $ch / 2));
    foreach ([1200 => '', 600 => '-sm'] as $max => $suffix) {
        $scale = min(1, $max / max($cw, $ch));
        $nw = (int) round($cw * $scale);
        $nh = (int) round($ch * $scale);
        $dst = imagecreatetruecolor($nw, $nh);
        imagecopyresampled($dst, $im, 0, 0, (int) $x, (int) $y, $nw, $nh, (int) $cw, (int) $ch);
        if ($adjust) {
            imagefilter($dst, IMG_FILTER_BRIGHTNESS, 6);
            imagefilter($dst, IMG_FILTER_CONTRAST, -6);
            imageconvolution($dst, [[0, -1, 0], [-1, 12, -1], [0, -1, 0]], 8, 0); // light sharpen
        }
        imagewebp($dst, "$out/$slug$suffix.webp", 82);
    }
    echo "OK  $slug  <=  $file\n";
}
