<?php
$f2 = "C:/Users/USUARIO/.gemini/antigravity/brain/2378099c-3f5f-42f9-a7e4-d1a1102a3040/.user_uploaded/media_1795489228198_6acc07b9.jpg";
$fNew = "C:/Users/USUARIO/.gemini/antigravity/brain/2378099c-3f5f-42f9-a7e4-d1a1102a3040/.user_uploaded/media_1795490212482_e836ed68.jpg";

$im2 = imagecreatefromjpeg($f2);
$imNew = imagecreatefromjpeg($fNew);

// Let's find:
// 1. Width of Sidebar
// In f2, sidebar width:
// In fNew, sidebar width:
echo "Measuring sidebar...\n";
// Let's find the vertical separator line in row 100
for ($x = 50; $x < 300; $x++) {
    $c2 = imagecolorat($im2, $x, 100);
    $avg2 = ((($c2 >> 16) & 0xFF) + (($c2 >> 8) & 0xFF) + ($c2 & 0xFF)) / 3;
    if ($avg2 < 240) {
        // border in f2
    }
}

// Let's find width of the "Panel de Control" active button in both
// In f2:
$p2Start = 0; $p2End = 0;
for ($x = 0; $x < 250; $x++) {
    $c = imagecolorat($im2, $x, 80);
    $g = ($c >> 8) & 0xFF; $r = ($c >> 16) & 0xFF; $b = $c & 0xFF;
    if ($g > 235 && $r < 240 && $b < 235) {
        if (!$p2Start) $p2Start = $x;
        $p2End = $x;
    }
}

$pNewStart = 0; $pNewEnd = 0;
for ($x = 0; $x < 250; $x++) {
    $c = imagecolorat($imNew, $x, 80);
    $g = ($c >> 8) & 0xFF; $r = ($c >> 16) & 0xFF; $b = $c & 0xFF;
    if ($g > 235 && $r < 240 && $b < 235) {
        if (!$pNewStart) $pNewStart = $x;
        $pNewEnd = $x;
    }
}

echo "Active button in FOTO 2: X=$p2Start to $p2End (width = " . ($p2End - $p2Start) . ")\n";
echo "Active button in NUEVA FOTO: X=$pNewStart to $pNewEnd (width = " . ($pNewEnd - $pNewStart) . ")\n";

// Let's find the 4 KPI cards row in both:
// In f2:
// In fNew:
// Card 1 X start and end
$c1Start2 = 0; $c1End2 = 0;
$c1StartNew = 0; $c1EndNew = 0;

for ($x = 150; $x < 450; $x++) {
    // Card 1 has light green icon box
    $c = imagecolorat($im2, $x, 150);
    // icon box is green
}
