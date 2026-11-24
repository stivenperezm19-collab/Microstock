<?php
$f2 = "C:/Users/USUARIO/.gemini/antigravity/brain/2378099c-3f5f-42f9-a7e4-d1a1102a3040/.user_uploaded/media_1795489228198_6acc07b9.jpg";
$fNew = "C:/Users/USUARIO/.gemini/antigravity/brain/2378099c-3f5f-42f9-a7e4-d1a1102a3040/.user_uploaded/media_1795490212482_e836ed68.jpg";

$im2 = imagecreatefromjpeg($f2);
$imNew = imagecreatefromjpeg($fNew);

echo "=== Colors in NUEVA FOTO at y=200 ===\n";
for ($x = 130; $x < 240; $x += 2) {
    $c = imagecolorat($imNew, $x, 200);
    $r = ($c >> 16) & 0xFF; $g = ($c >> 8) & 0xFF; $b = $c & 0xFF;
    if ($r != 255 || $g != 255 || $b != 255) {
        echo "x=$x: rgb($r, $g, $b)\n";
    }
}

echo "=== Colors in FOTO 2 at y=200 ===\n";
for ($x = 130; $x < 240; $x += 2) {
    $c = imagecolorat($im2, $x, 200);
    $r = ($c >> 16) & 0xFF; $g = ($c >> 8) & 0xFF; $b = $c & 0xFF;
    if ($r != 255 || $g != 255 || $b != 255) {
        echo "x=$x: rgb($r, $g, $b)\n";
    }
}


