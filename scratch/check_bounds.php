<?php
$im = imagecreatefrompng("c:/laragon/www/microstoc/uploads/img/logo microbiologia.png");
$w = imagesx($im);
$h = imagesy($im);
$minX = $w;
$minY = $h;
$maxX = 0;
$maxY = 0;
for ($y = 0; $y < $h; $y += 2) {
    for ($x = 0; $x < $w; $x += 2) {
        $rgba = imagecolorat($im, $x, $y);
        $alpha = ($rgba >> 24) & 0x7F;
        if ($alpha < 120) {
            if ($x < $minX) $minX = $x;
            if ($x > $maxX) $maxX = $x;
            if ($y < $minY) $minY = $y;
            if ($y > $maxY) $maxY = $y;
        }
    }
}
$cw = $maxX - $minX;
$ch = $maxY - $minY;
echo "Dimensions: {$w}x{$h}\n";
echo "Content bounds: minX={$minX}, minY={$minY}, maxX={$maxX}, maxY={$maxY}\n";
echo "Content size: {$cw}x{$ch}\n";
echo "Padding ratio: " . round($cw / $w * 100, 1) . "%\n";
