<?php
$refPath = "C:/Users/USUARIO/.gemini/antigravity/brain/2378099c-3f5f-42f9-a7e4-d1a1102a3040/.user_uploaded/media_1795525897845_6cc8ebf7.jpg";
$im = imagecreatefromjpeg($refPath);
$w = imagesx($im);
$h = imagesy($im);

for ($y = $h - 80; $y < $h; $y += 5) {
    $c = imagecolorat($im, 500, $y);
    $r = ($c >> 16) & 0xFF; $g = ($c >> 8) & 0xFF; $b = $c & 0xFF;
    echo "Y=$y: RGB($r, $g, $b)\n";
}
