<?php
$f2 = "C:/Users/USUARIO/.gemini/antigravity/brain/2378099c-3f5f-42f9-a7e4-d1a1102a3040/.user_uploaded/media_1795490764045_1e1a0b3f.jpg";
$f1 = "C:/Users/USUARIO/.gemini/antigravity/brain/2378099c-3f5f-42f9-a7e4-d1a1102a3040/.user_uploaded/media_1795490737740_8a6bc8e4.jpg";

$im2 = imagecreatefromjpeg($f2);
$im1 = imagecreatefromjpeg($f1);

// Find Welcome Card bounds in Foto 1 and Foto 2
// In Foto 1:
// X range for welcome card
$w1_top = 0; $w1_bot = 0;
for ($y = 30; $y < 200; $y++) {
    $c = imagecolorat($im1, 500, $y);
    $avg = ((($c >> 16) & 0xFF) + (($c >> 8) & 0xFF) + ($c & 0xFF)) / 3;
    if ($avg < 235 && !$w1_top) $w1_top = $y;
    if ($avg < 235 && $y > 60) $w1_bot = $y;
}

$w2_top = 0; $w2_bot = 0;
for ($y = 30; $y < 200; $y++) {
    $c = imagecolorat($im2, 500, $y);
    $avg = ((($c >> 16) & 0xFF) + (($c >> 8) & 0xFF) + ($c & 0xFF)) / 3;
    if ($avg < 235 && !$w2_top) $w2_top = $y;
    if ($avg < 235 && $y > 60) $w2_bot = $y;
}

echo "Foto 1 Welcome Card: Top=$w1_top, Bot=$w1_bot, Height=" . ($w1_bot - $w1_top) . "\n";
echo "Foto 2 Welcome Card: Top=$w2_top, Bot=$w2_bot, Height=" . ($w2_bot - $w2_top) . "\n";

// Let's find microscope height in both
// The microscope image is at right side of welcome card:
// In Foto 2: Welcome card right side is around x=980..1010
// In Foto 1: Welcome card right side is around x=980..1010
// Let's measure KPI card height in Foto 1 vs Foto 2
$k1_top = 0; $k1_bot = 0;
for ($y = $w1_bot + 2; $y < $w1_bot + 120; $y++) {
    $c = imagecolorat($im1, 500, $y);
    $avg = ((($c >> 16) & 0xFF) + (($c >> 8) & 0xFF) + ($c & 0xFF)) / 3;
    if ($avg < 235 && !$k1_top) $k1_top = $y;
    if ($avg < 235 && $y > $k1_top + 10) $k1_bot = $y;
}

$k2_top = 0; $k2_bot = 0;
for ($y = $w2_bot + 2; $y < $w2_bot + 120; $y++) {
    $c = imagecolorat($im2, 500, $y);
    $avg = ((($c >> 16) & 0xFF) + (($c >> 8) & 0xFF) + ($c & 0xFF)) / 3;
    if ($avg < 235 && !$k2_top) $k2_top = $y;
    if ($avg < 235 && $y > $k2_top + 10) $k2_bot = $y;
}

echo "Foto 1 KPI Card: Top=$k1_top, Bot=$k1_bot, Height=" . ($k1_bot - $k1_top) . "\n";
echo "Foto 2 KPI Card: Top=$k2_top, Bot=$k2_bot, Height=" . ($k2_bot - $k2_top) . "\n";

// Let's find Table rows height in Foto 1 vs Foto 2
// In Foto 1: table starts at
// In Foto 2: table starts at
for ($y = 100; $y < 350; $y++) {
    $c1 = imagecolorat($im1, 300, $y);
    $r1 = ($c1 >> 16) & 0xFF; $g1 = ($c1 >> 8) & 0xFF; $b1 = $c1 & 0xFF;
    if ($g1 > 238 && $r1 < 238 && $b1 < 238) {
        echo "Foto 1 table header at Y=$y\n";
        break;
    }
}
for ($y = 100; $y < 350; $y++) {
    $c2 = imagecolorat($im2, 300, $y);
    $r2 = ($c2 >> 16) & 0xFF; $g2 = ($c2 >> 8) & 0xFF; $b2 = $c2 & 0xFF;
    if ($g2 > 238 && $r2 < 238 && $b2 < 238) {
        echo "Foto 2 table header at Y=$y\n";
        break;
    }
}
