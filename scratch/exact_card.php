<?php
$refPath = "C:/Users/USUARIO/.gemini/antigravity/brain/2378099c-3f5f-42f9-a7e4-d1a1102a3040/.user_uploaded/media_1795525897845_6cc8ebf7.jpg";
$im = imagecreatefromjpeg($refPath);
$w = imagesx($im); $h = imagesy($im);

// The card is white. Let's find its exact boundary:
// Look at row 200, from right to left:
$cardRight = 0; $cardLeft = 0;
for ($x = $w - 10; $x > 500; $x--) {
    $c = imagecolorat($im, $x, 200);
    $r = ($c >> 16) & 0xFF; $g = ($c >> 8) & 0xFF; $b = $c & 0xFF;
    if ($r > 250 && $g > 250 && $b > 250) {
        $cardRight = $x;
        break;
    }
}
for ($x = $cardRight; $x > 400; $x--) {
    $c = imagecolorat($im, $x, 200);
    $r = ($c >> 16) & 0xFF; $g = ($c >> 8) & 0xFF; $b = $c & 0xFF;
    if ($r < 245 || $g < 245 || $b < 245) {
        $cardLeft = $x + 1;
        break;
    }
}

// Top and bottom at card center
$cardCenterX = (int)(($cardLeft + $cardRight) / 2);
$cardTop = 0; $cardBottom = 0;
for ($y = 20; $y < 200; $y++) {
    $c = imagecolorat($im, $cardCenterX, $y);
    $r = ($c >> 16) & 0xFF; $g = ($c >> 8) & 0xFF; $b = $c & 0xFF;
    if ($r > 250 && $g > 250 && $b > 250) {
        $cardTop = $y;
        break;
    }
}
for ($y = 350; $y < 520; $y++) {
    $c = imagecolorat($im, $cardCenterX, $y);
    $r = ($c >> 16) & 0xFF; $g = ($c >> 8) & 0xFF; $b = $c & 0xFF;
    if ($r < 245 || $g < 245 || $b < 245) {
        $cardBottom = $y - 1;
        break;
    }
}

echo "Exact Card bounds: Left=$cardLeft, Right=$cardRight, Top=$cardTop, Bottom=$cardBottom\n";
echo "Card Width=" . ($cardRight - $cardLeft) . ", Height=" . ($cardBottom - $cardTop) . "\n";
