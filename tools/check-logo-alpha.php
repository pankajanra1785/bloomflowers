<?php
$i = imagecreatefrompng(__DIR__ . '/../assets/images/logo-horizontal.png');
imagesavealpha($i, true);
$w = imagesx($i);
$h = imagesy($i);

$points = [
    'corner' => [5, 5],
    'left-lotus' => [(int) ($w * 0.12), (int) ($h * 0.45)],
    'blooms-text' => [(int) ($w * 0.45), (int) ($h * 0.35)],
    'flowers-right' => [(int) ($w * 0.85), (int) ($h * 0.45)],
    'true-center' => [(int) ($w / 2), (int) ($h / 2)],
];

foreach ($points as $label => [$x, $y]) {
    $p = imagecolorat($i, $x, $y);
    $a = ($p & 0x7F000000) >> 24;
    $r = ($p >> 16) & 255;
    $g = ($p >> 8) & 255;
    $b = $p & 255;
    echo sprintf("%s (%d,%d): rgb(%d,%d,%d) alpha=%d\n", $label, $x, $y, $r, $g, $b, $a);
}

// Count opaque vs transparent
$opaque = 0;
$trans = 0;
for ($y = 0; $y < $h; $y += 2) {
    for ($x = 0; $x < $w; $x += 2) {
        $p = imagecolorat($i, $x, $y);
        $a = ($p & 0x7F000000) >> 24;
        if ($a >= 120) {
            $trans++;
        } else {
            $opaque++;
        }
    }
}
echo "sampled opaque≈$opaque transparent≈$trans\n";
