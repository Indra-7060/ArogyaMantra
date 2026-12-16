<?php

/**
 * Arogya Mantra — DEMO image pipeline (temporary placeholder photos).
 *
 * Reads the royalty-free demo originals listed in resources/images/demo-original/manifest.json
 * (Unsplash / Pexels stock photos — NOT photos of the clinic, doctor, patients, staff or products),
 * applies only an optional centre crop, resize and light sharpening with PHP GD, and writes WebP files to
 * storage/app/public/images/demo/:
 *   <slug>.webp     max width 1600
 *   <slug>-sm.webp  max width 640
 *
 * Originals are never modified. See DUMMY_IMAGE_INVENTORY.md.
 * Usage: php tools/process-demo-images.php
 */
$root = dirname(__DIR__);
$src = "$root/resources/images/demo-original";
$out = "$root/storage/app/public/images/demo";
@mkdir($out, 0755, true);

$manifest = json_decode((string) @file_get_contents("$src/manifest.json"), true);
if (! is_array($manifest)) {
    fwrite(STDERR, "Cannot read $src/manifest.json\n");
    exit(1);
}

$ok = 0;
foreach ($manifest as $entry) {
    $slug = $entry['slug'] ?? null;
    if (! $slug || ! preg_match('/^[a-z0-9-]+$/', $slug)) {
        fwrite(STDERR, "SKIP (bad slug)\n");

        continue;
    }
    $file = "$src/".($entry['file'] ?? "$slug.jpg");
    $im = is_file($file) ? @imagecreatefromjpeg($file) : false;
    if (! $im) {
        fwrite(STDERR, "SKIP (missing/unreadable): $file\n");

        continue;
    }

    // Optional centre crop to the target aspect ratio (w/h).
    $W = imagesx($im);
    $H = imagesy($im);
    $cw = $W;
    $ch = $H;
    $aspect = isset($entry['crop']) ? (float) $entry['crop'] : 0.0;
    if ($aspect > 0) {
        if ($W / $H > $aspect) {
            $cw = (int) round($H * $aspect);
        } else {
            $ch = (int) round($W / $aspect);
        }
    }
    $x = (int) floor(($W - $cw) / 2);
    $y = (int) floor(($H - $ch) / 2);

    foreach ([1600 => '', 640 => '-sm'] as $max => $suffix) {
        $scale = min(1, $max / $cw);
        $nw = (int) round($cw * $scale);
        $nh = (int) round($ch * $scale);
        $dst = imagecreatetruecolor($nw, $nh);
        imagecopyresampled($dst, $im, 0, 0, $x, $y, $nw, $nh, $cw, $ch);
        imageconvolution($dst, [[0, -1, 0], [-1, 16, -1], [0, -1, 0]], 12, 0); // light sharpen
        imagewebp($dst, "$out/$slug$suffix.webp", 80);
    }
    $ok++;
    echo "OK  $slug  ({$cw}x{$ch} crop".($aspect > 0 ? " $aspect" : ' none').")\n";
}
echo "Done: $ok of ".count($manifest)." demo images written to storage/app/public/images/demo/\n";
