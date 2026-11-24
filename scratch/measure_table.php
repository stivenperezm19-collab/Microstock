<?php
$f2 = "C:/Users/USUARIO/.gemini/antigravity/brain/2378099c-3f5f-42f9-a7e4-d1a1102a3040/.user_uploaded/media_1795490764045_1e1a0b3f.jpg";
$f1 = "C:/Users/USUARIO/.gemini/antigravity/brain/2378099c-3f5f-42f9-a7e4-d1a1102a3040/.user_uploaded/media_1795490737740_8a6bc8e4.jpg";

$im2 = imagecreatefromjpeg($f2);
$im1 = imagecreatefromjpeg($f1);

echo "Foto 1 table rows:\n";
// Find row dividers
for ($y = 200; $y < 400; $y++) {
    $c = imagecolorat($im1, 300, $y);
    $avg = ((($c >> 16) & 0xFF) + (($c >> 8) & 0xFF) + ($c & 0xFF)) / 3;
    if ($avg < 245 && $avg > 230) {
        // divider
    }
}

// Find table bottom in Foto 1 and Foto 2
// In Foto 1:
// Scan up from bottom (Y=480 down)
for ($y = 480; $y > 200; $y--) {
    $c = imagecolorat($im1, 300, $y);
    $avg = ((($c >> 16) & 0xFF) + (($c >> 8) & 0xFF) + ($c & 0xFF)) / 3;
    if ($avg < 240) {
        echo "Foto 1 table bottom row text/border around Y=$y\n";
        break;
    }
}

for ($y = 488; $y > 200; $y--) {
    $c = imagecolorat($im2, 300, $y);
    $avg = ((($c >> 16) & 0xFF) + (($c >> 8) & 0xFF) + ($c & 0xFF)) / 3;
    if ($avg < 240) {
        echo "Foto 2 table bottom row text/border around Y=$y\n";
        break;
    }
}
