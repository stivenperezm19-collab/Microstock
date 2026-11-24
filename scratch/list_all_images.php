<?php
$files = [
    'd3f067e1' => "C:/Users/USUARIO/.gemini/antigravity/brain/2378099c-3f5f-42f9-a7e4-d1a1102a3040/.user_uploaded/media_1795486641488_d3f067e1.jpg",
    '7aabb6ae' => "C:/Users/USUARIO/.gemini/antigravity/brain/2378099c-3f5f-42f9-a7e4-d1a1102a3040/.user_uploaded/media_1795487672316_7aabb6ae.jpg",
    'fde3f35f' => "C:/Users/USUARIO/.gemini/antigravity/brain/2378099c-3f5f-42f9-a7e4-d1a1102a3040/.user_uploaded/media_1795488247834_fde3f35f.jpg",
    '060ab04b' => "C:/Users/USUARIO/.gemini/antigravity/brain/2378099c-3f5f-42f9-a7e4-d1a1102a3040/.user_uploaded/media_1795488669825_060ab04b.jpg",
    '5fed0581' => "C:/Users/USUARIO/.gemini/antigravity/brain/2378099c-3f5f-42f9-a7e4-d1a1102a3040/.user_uploaded/media_1795488717000_5fed0581.jpg",
    '0badaee3' => "C:/Users/USUARIO/.gemini/antigravity/brain/2378099c-3f5f-42f9-a7e4-d1a1102a3040/.user_uploaded/media_1795489206047_0badaee3.jpg",
    '6acc07b9' => "C:/Users/USUARIO/.gemini/antigravity/brain/2378099c-3f5f-42f9-a7e4-d1a1102a3040/.user_uploaded/media_1795489228198_6acc07b9.jpg",
    'e836ed68' => "C:/Users/USUARIO/.gemini/antigravity/brain/2378099c-3f5f-42f9-a7e4-d1a1102a3040/.user_uploaded/media_1795490212482_e836ed68.jpg",
];

foreach ($files as $tag => $path) {
    if (!file_exists($path)) continue;
    $im = imagecreatefromjpeg($path);
    $w = imagesx($im); $h = imagesy($im);
    
    // Find sidebar border
    $sbX = 0;
    for ($x = 100; $x < 300; $x++) {
        $c = imagecolorat($im, $x, 100);
        $avg = ((($c >> 16) & 0xFF) + (($c >> 8) & 0xFF) + ($c & 0xFF)) / 3;
        if ($avg < 235) { $sbX = $x; break; }
    }
    
    // Find table header Y
    $tblY = 0;
    for ($y = 150; $y < 350; $y++) {
        $c = imagecolorat($im, 400, $y);
        $r = ($c >> 16) & 0xFF; $g = ($c >> 8) & 0xFF; $b = $c & 0xFF;
        if ($g > 238 && $r < 238 && $b < 238) { $tblY = $y; break; }
    }
    
    // Check if footer visible (near bottom)
    $hasFooter = "NO";
    for ($y = $h - 20; $y < $h - 5; $y++) {
        $c = imagecolorat($im, 400, $y);
        $avg = ((($c >> 16) & 0xFF) + (($c >> 8) & 0xFF) + ($c & 0xFF)) / 3;
        if ($avg < 200) { $hasFooter = "YES (Y=$y)"; break; }
    }
    
    echo "$tag: size={$w}x{$h}, sbX=$sbX, tblHeaderY=$tblY, footer=$hasFooter\n";
}
