<?php
$f2 = "C:/Users/USUARIO/.gemini/antigravity/brain/2378099c-3f5f-42f9-a7e4-d1a1102a3040/.user_uploaded/media_1795489228198_6acc07b9.jpg";
$im = imagecreatefromjpeg($f2);
$w = imagesx($im);
$h = imagesy($im);
echo "FOTO 2 dimensions: $w x $h\n";

// Let's sample along vertical line at X=400 (inside main content)
// Find background transitions:
// 1. Topbar top & bottom
// 2. Welcome card top & bottom
// 3. KPI card top & bottom
// 4. Table header top & bottom
// 5. Table rows: find each row line
// 6. Footer top & bottom

for ($y = 0; $y < $h; $y++) {
    $c = imagecolorat($im, 400, $y);
    $r = ($c >> 16) & 0xFF; $g = ($c >> 8) & 0xFF; $b = $c & 0xFF;
    
    // Topbar ends where white topbar meets #F8FAF8 background (around y=20..35)
    // Welcome card starts where #F8FAF8 meets white/card border
    // Welcome card ends where white meets #F8FAF8
    // KPI card starts
    // KPI card ends
    // Table header starts (green header)
    // Table bottom
    // Footer starts
}

// Let's find green header of table:
$tblHeaderY = 0;
for ($y = 150; $y < 350; $y++) {
    $c = imagecolorat($im, 300, $y);
    $r = ($c >> 16) & 0xFF; $g = ($c >> 8) & 0xFF; $b = $c & 0xFF;
    if ($g > 230 && $r < 238 && $b < 235) {
        $tblHeaderY = $y;
        echo "Table header green at Y=$y (RGB: $r, $g, $b)\n";
        break;
    }
}

// Let's find table rows by checking border lines between rows (light grey lines at x=400)
echo "Scanning table rows between Y=$tblHeaderY and Y=".($tblHeaderY+200)."...\n";
for ($y = $tblHeaderY + 10; $y < $tblHeaderY + 200; $y++) {
    $c = imagecolorat($im, 400, $y);
    $r = ($c >> 16) & 0xFF; $g = ($c >> 8) & 0xFF; $b = $c & 0xFF;
    $avg = ($r + $g + $b) / 3;
    if ($avg < 245 && $avg > 220) {
        // row divider
        echo "Row divider at Y=$y\n";
    }
}

// Let's find where footer starts:
for ($y = $h - 60; $y < $h; $y++) {
    $c = imagecolorat($im, 400, $y);
    $r = ($c >> 16) & 0xFF; $g = ($c >> 8) & 0xFF; $b = $c & 0xFF;
    $avg = ($r + $g + $b) / 3;
    if ($avg < 240) {
        echo "Footer top border around Y=$y\n";
        break;
    }
}
