<?php
$f1 = "C:/Users/USUARIO/.gemini/antigravity/brain/2378099c-3f5f-42f9-a7e4-d1a1102a3040/.user_uploaded/media_1795490737740_8a6bc8e4.jpg";
$f2 = "C:/Users/USUARIO/.gemini/antigravity/brain/2378099c-3f5f-42f9-a7e4-d1a1102a3040/.user_uploaded/media_1795490764045_1e1a0b3f.jpg";

$im1 = imagecreatefromjpeg($f1);
$im2 = imagecreatefromjpeg($f2);

$w1 = imagesx($im1); $h1 = imagesy($im1);
$w2 = imagesx($im2); $h2 = imagesy($im2);

echo "Foto 1 (actual): {$w1}x{$h1}\n";
echo "Foto 2 (objetivo): {$w2}x{$h2}\n";

// 1. Sidebar border X
$sbX1 = 0; $sbX2 = 0;
for ($x = 50; $x < 300; $x++) {
    $c1 = imagecolorat($im1, $x, 100);
    $c2 = imagecolorat($im2, $x, 100);
    $avg1 = ((($c1 >> 16) & 0xFF) + (($c1 >> 8) & 0xFF) + ($c1 & 0xFF)) / 3;
    $avg2 = ((($c2 >> 16) & 0xFF) + (($c2 >> 8) & 0xFF) + ($c2 & 0xFF)) / 3;
    if ($avg1 < 235 && !$sbX1) $sbX1 = $x;
    if ($avg2 < 235 && !$sbX2) $sbX2 = $x;
}
echo "Sidebar border X: Foto 1 = $sbX1, Foto 2 = $sbX2\n";

// 2. Active pill "Panel de Control" width and height
function findActivePill($im) {
    $minX = 999; $maxX = 0; $minY = 999; $maxY = 0;
    for ($y = 40; $y < 120; $y++) {
        for ($x = 5; $x < 250; $x++) {
            $c = imagecolorat($im, $x, $y);
            $r = ($c >> 16) & 0xFF; $g = ($c >> 8) & 0xFF; $b = $c & 0xFF;
            if ($g > 230 && $r < 240 && $b < 235) {
                if ($x < $minX) $minX = $x;
                if ($x > $maxX) $maxX = $x;
                if ($y < $minY) $minY = $y;
                if ($y > $maxY) $maxY = $y;
            }
        }
    }
    return [$minX, $maxX, $minY, $maxY, ($maxX - $minX), ($maxY - $minY)];
}
$p1 = findActivePill($im1);
$p2 = findActivePill($im2);
echo "Active pill Foto 1: X={$p1[0]}..{$p1[1]} (w={$p1[4]}), Y={$p1[2]}..{$p1[3]} (h={$p1[5]})\n";
echo "Active pill Foto 2: X={$p2[0]}..{$p2[1]} (w={$p2[4]}), Y={$p2[2]}..{$p2[3]} (h={$p2[5]})\n";

// 3. Topbar height
function findTopbarHeight($im) {
    for ($y = 20; $y < 80; $y++) {
        $c = imagecolorat($im, 500, $y);
        $avg = ((($c >> 16) & 0xFF) + (($c >> 8) & 0xFF) + ($c & 0xFF)) / 3;
        if ($avg < 235) return $y;
    }
    return 0;
}
echo "Topbar bottom Y: Foto 1 = " . findTopbarHeight($im1) . ", Foto 2 = " . findTopbarHeight($im2) . "\n";

// 4. Welcome card Y top and bottom
function findCardY($im, $x, $startY, $endY) {
    $top = 0; $bot = 0;
    for ($y = $startY; $y < $endY; $y++) {
        $c = imagecolorat($im, $x, $y);
        $avg = ((($c >> 16) & 0xFF) + (($c >> 8) & 0xFF) + ($c & 0xFF)) / 3;
        if ($avg < 238 && !$top) $top = $y;
    }
    for ($y = $top + 20; $y < $endY + 60; $y++) {
        $c = imagecolorat($im, $x, $y);
        $avg = ((($c >> 16) & 0xFF) + (($c >> 8) & 0xFF) + ($c & 0xFF)) / 3;
        if ($avg < 238) $bot = $y;
    }
    return [$top, $bot, ($bot - $top)];
}
$w1 = findCardY($im1, 500, 35, 120);
$w2 = findCardY($im2, 500, 35, 120);
echo "Welcome card Foto 1: Y={$w1[0]}..{$w1[1]} (h={$w1[2]})\n";
echo "Welcome card Foto 2: Y={$w2[0]}..{$w2[1]} (h={$w2[2]})\n";

// 5. KPI card Y
$k1 = findCardY($im1, 500, $w1[1] + 5, $w1[1] + 120);
$k2 = findCardY($im2, 500, $w2[1] + 5, $w2[1] + 120);
echo "KPI card Foto 1: Y={$k1[0]}..{$k1[1]} (h={$k1[2]})\n";
echo "KPI card Foto 2: Y={$k2[0]}..{$k2[1]} (h={$k2[2]})\n";

// 6. Table Header Green Y
function findTableGreenY($im) {
    for ($y = 120; $y < 350; $y++) {
        $c = imagecolorat($im, 400, $y);
        $r = ($c >> 16) & 0xFF; $g = ($c >> 8) & 0xFF; $b = $c & 0xFF;
        if ($g > 238 && $r < 238 && $b < 238) return $y;
    }
    return 0;
}
echo "Table green header Y: Foto 1 = " . findTableGreenY($im1) . ", Foto 2 = " . findTableGreenY($im2) . "\n";

// 7. Check microscope image width & height in Welcome card
// Look at microscope image in Foto 1 vs Foto 2
