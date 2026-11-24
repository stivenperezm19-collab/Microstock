<?php
$refPath = "C:/Users/USUARIO/.gemini/antigravity/brain/2378099c-3f5f-42f9-a7e4-d1a1102a3040/.user_uploaded/media_1795525897845_6cc8ebf7.jpg";
$im = imagecreatefromjpeg($refPath);
$w = imagesx($im);
$h = imagesy($im);

// Let's inspect the colors across the background
// Top left:
$cTL = imagecolorat($im, 50, 50);
// Top center:
$cTC = imagecolorat($im, 500, 50);
// Bottom left (green wave):
$cBL = imagecolorat($im, 30, $h - 50);
// Bottom bar:
$cBB = imagecolorat($im, 200, $h - 15);

function prRgb($c, $lbl) {
    $r = ($c >> 16) & 0xFF; $g = ($c >> 8) & 0xFF; $b = $c & 0xFF;
    echo "$lbl: RGB($r, $g, $b)\n";
}

prRgb($cTL, "Top Left");
prRgb($cTC, "Top Center");
prRgb($cBL, "Bottom Left Wave");
prRgb($cBB, "Bottom Bar");

// Let's check the bottom bar height
$barH = 0;
for ($y = $h - 1; $y > $h - 80; $y--) {
    $c = imagecolorat($im, 500, $y);
    $r = ($c >> 16) & 0xFF; $g = ($c >> 8) & 0xFF; $b = $c & 0xFF;
    if ($r > 30 || $g > 40 || $b > 30) {
        $barH = $h - $y - 1;
        echo "Bottom bar starts at Y=".($y+1)." (height=$barH)\n";
        break;
    }
}
