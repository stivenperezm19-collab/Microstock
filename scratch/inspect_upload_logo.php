<?php
$path = "c:/laragon/www/microstoc/uploads/img/logo microbiologia.png";
$im = imagecreatefrompng($path);
$w = imagesx($im); $h = imagesy($im);

// Let's sample colors in center, top, bottom:
// Check background:
$c00 = imagecolorat($im, 10, 10);
$alpha = ($c00 >> 24) & 0x7F;
echo "Top-left alpha=$alpha\n";

// Let's check where pixels are non-transparent or non-white:
$minX = $w; $maxX = 0; $minY = $h; $maxY = 0;
for ($y = 0; $y < $h; $y += 5) {
    for ($x = 0; $x < $w; $x += 5) {
        $c = imagecolorat($im, $x, $y);
        $a = ($c >> 24) & 0x7F;
        $r = ($c >> 16) & 0xFF; $g = ($c >> 8) & 0xFF; $b = $c & 0xFF;
        if ($a < 120 && ($r < 245 || $g < 245 || $b < 245)) {
            if ($x < $minX) $minX = $x;
            if ($x > $maxX) $maxX = $x;
            if ($y < $minY) $minY = $y;
            if ($y > $maxY) $maxY = $y;
        }
    }
}
echo "Content bounds: X=$minX..$maxX (w=" . ($maxX - $minX) . "), Y=$minY..$maxY (h=" . ($maxY - $minY) . ")\n";
