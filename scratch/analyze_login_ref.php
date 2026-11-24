<?php
$path = "C:/Users/USUARIO/.gemini/antigravity/brain/2378099c-3f5f-42f9-a7e4-d1a1102a3040/.user_uploaded/media_1795525897845_6cc8ebf7.jpg";
$im = imagecreatefromjpeg($path);
$w = imagesx($im);
$h = imagesy($im);
echo "Image Size: {$w} x {$h}\n";

// Let's inspect layout:
// 1. Where does the login card sit?
// The login card is white, finding its boundaries:
$cardLeft = 0; $cardRight = 0; $cardTop = 0; $cardBottom = 0;
for ($x = (int)($w * 0.4); $x < $w - 20; $x++) {
    for ($y = 40; $y < $h - 80; $y++) {
        $c = imagecolorat($im, $x, $y);
        $r = ($c >> 16) & 0xFF; $g = ($c >> 8) & 0xFF; $b = $c & 0xFF;
        if ($r > 250 && $g > 250 && $b > 250) {
            // inside card
            if (!$cardLeft || $x < $cardLeft) $cardLeft = $x;
            if ($x > $cardRight) $cardRight = $x;
            if (!$cardTop || $y < $cardTop) $cardTop = $y;
            if ($y > $cardBottom) $cardBottom = $y;
        }
    }
}
echo "Login card estimated bounds: Left=$cardLeft, Right=$cardRight, Top=$cardTop, Bottom=$cardBottom\n";
echo "Card dimensions: " . ($cardRight - $cardLeft) . " x " . ($cardBottom - $cardTop) . "\n";
echo "Card position: " . round(($cardLeft / $w) * 100, 1) . "% from left, width = " . round((($cardRight - $cardLeft) / $w) * 100, 1) . "% of screen\n";

// 2. Bottom footer bar:
// Let's check from bottom up to find dark footer bar
for ($y = $h - 1; $y > $h - 100; $y--) {
    $c = imagecolorat($im, (int)($w * 0.5), $y);
    $r = ($c >> 16) & 0xFF; $g = ($c >> 8) & 0xFF; $b = $c & 0xFF;
    if ($r > 30 || $g > 40 || $b > 30) {
        echo "Dark footer ends at Y=$y, height=" . ($h - $y) . "\n";
        break;
    }
}
