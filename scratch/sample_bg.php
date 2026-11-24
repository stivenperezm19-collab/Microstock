<?php
$bg = imagecreatefromjpeg("c:/laragon/www/microstoc/public/images/login_bg_clean.jpg");
$w = imagesx($bg); $h = imagesy($bg);

// Let's sample colors in the left text area:
// x=250, y=100
// x=250, y=200
// x=250, y=300
// x=750, y=200 (in card area)

for ($x = 200; $x <= 800; $x += 100) {
    $c = imagecolorat($bg, $x, 250);
    $r = ($c >> 16) & 0xFF; $g = ($c >> 8) & 0xFF; $b = $c & 0xFF;
    echo "x=$x, y=250: RGB($r, $g, $b)\n";
}
