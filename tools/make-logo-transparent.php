<?php
declare(strict_types=1);

/**
 * Remove dark forest-green background from logo JPEG → transparent PNG.
 * Keeps gold / cream / white artwork opaque.
 */

$srcPath = __DIR__ . '/../assets/images/logo-horizontal.jpg';
$outPath = __DIR__ . '/../assets/images/logo-horizontal.png';

$src = imagecreatefromjpeg($srcPath);
if (!$src) {
    fwrite(STDERR, "Failed to load JPEG\n");
    exit(1);
}

$w = imagesx($src);
$h = imagesy($src);
$dst = imagecreatetruecolor($w, $h);
imagealphablending($dst, false);
imagesavealpha($dst, true);
$transparent = imagecolorallocatealpha($dst, 0, 0, 0, 127);
imagefilledrectangle($dst, 0, 0, $w, $h, $transparent);

// Background key from corners
$corners = [[4, 4], [$w - 5, 4], [4, $h - 5], [$w - 5, $h - 5], [(int) ($w / 2), 4]];
$sumR = 0;
$sumG = 0;
$sumB = 0;
foreach ($corners as $c) {
    $rgb = imagecolorat($src, $c[0], $c[1]);
    $sumR += ($rgb >> 16) & 0xFF;
    $sumG += ($rgb >> 8) & 0xFF;
    $sumB += $rgb & 0xFF;
}
$n = count($corners);
$br = $sumR / $n;
$bg = $sumG / $n;
$bb = $sumB / $n;

echo sprintf("bg key: %.1f, %.1f, %.1f\n", $br, $bg, $bb);

for ($y = 0; $y < $h; $y++) {
    for ($x = 0; $x < $w; $x++) {
        $rgb = imagecolorat($src, $x, $y);
        $r = ($rgb >> 16) & 0xFF;
        $g = ($rgb >> 8) & 0xFF;
        $b = $rgb & 0xFF;

        $lum = 0.2126 * $r + 0.7152 * $g + 0.0722 * $b;
        $maxc = max($r, $g, $b);
        $minc = min($r, $g, $b);
        $sat = $maxc > 0 ? (($maxc - $minc) / $maxc) : 0;

        // Gold / cream / white — always keep
        $isBright = $lum >= 70;
        $isGoldish = ($r > 90 && $g > 70 && $r >= $b + 15 && $g >= $b);
        $isCream = ($r > 140 && $g > 130 && $b > 100 && $lum > 120);

        if ($isBright || $isGoldish || $isCream) {
            imagesetpixel($dst, $x, $y, imagecolorallocatealpha($dst, $r, $g, $b, 0));
            continue;
        }

        // Distance from background green
        $dr = $r - $br;
        $dg = $g - $bg;
        $db = $b - $bb;
        $dist = sqrt($dr * $dr + $dg * $dg + $db * $db);

        // Dark green / near-black background
        $isBg = ($dist < 42) || ($lum < 48 && $sat < 0.55 && $g <= 80 && $r < 70);

        if ($isBg) {
            // Soft fringe for anti-aliased edges near logo
            if ($dist > 28 && $lum > 35) {
                $t = ($dist - 28) / 20;
                $t = max(0.0, min(1.0, $t));
                $a = (int) round(127 * (1.0 - $t));
                imagesetpixel($dst, $x, $y, imagecolorallocatealpha($dst, $r, $g, $b, $a));
            } else {
                imagesetpixel($dst, $x, $y, $transparent);
            }
        } else {
            imagesetpixel($dst, $x, $y, imagecolorallocatealpha($dst, $r, $g, $b, 0));
        }
    }
}

imagepng($dst, $outPath, 6);
imagedestroy($src);
imagedestroy($dst);

echo 'saved ' . $outPath . ' (' . filesize($outPath) . " bytes)\n";
