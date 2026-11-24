<?php
$path = "c:/laragon/www/microstoc/uploads/img/logo microbiologia.png";
$im = imagecreatefrompng($path);
$w = imagesx($im); $h = imagesy($im);

// Sample colors in top third, middle third, bottom third
echo "Sampling logo microbiologia.png:\n";
// Let's find green pixels (SENA green: r~57, g~169, b~0 or similar)
$greenCount = 0;
$darkCount = 0;
for ($y = 0; $y < $h; $y += 20) {
    for ($x = 0; $x < $w; $x += 20) {
        $c = imagecolorat($im, $x, $y);
        $a = ($c >> 24) & 0x7F;
        if ($a < 60) {
            $r = ($c >> 16) & 0xFF; $g = ($c >> 8) & 0xFF; $b = $c & 0xFF;
            if ($g > $r && $g > $b && $g > 100) $greenCount++;
            if ($r < 80 && $g < 80 && $b < 80) $darkCount++;
        }
    }
}
echo "Green pixels: $greenCount, Dark pixels: $darkCount\n";
