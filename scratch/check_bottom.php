<?php
$f2 = "C:/Users/USUARIO/.gemini/antigravity/brain/2378099c-3f5f-42f9-a7e4-d1a1102a3040/.user_uploaded/media_1795489228198_6acc07b9.jpg";
$fNew = "C:/Users/USUARIO/.gemini/antigravity/brain/2378099c-3f5f-42f9-a7e4-d1a1102a3040/.user_uploaded/media_1795490212482_e836ed68.jpg";

$im2 = imagecreatefromjpeg($f2);
$imNew = imagecreatefromjpeg($fNew);

echo "=== Bottom 60 pixels of NUEVA FOTO (Y=420 to 480) ===\n";
// Let's check row 475 across columns
for ($y = 440; $y < 480; $y += 5) {
    $cFlask = imagecolorat($imNew, 960, $y); // around where flask is
    $rF = ($cFlask >> 16) & 0xFF; $gF = ($cFlask >> 8) & 0xFF; $bF = $cFlask & 0xFF;
    
    $cTable = imagecolorat($imNew, 400, $y); // table detail
    $rT = ($cTable >> 16) & 0xFF; $gT = ($cTable >> 8) & 0xFF; $bT = $cTable & 0xFF;
    
    echo "Y=$y: TableRGB=($rT,$gT,$bT) FlaskRGB=($rF,$gF,$bF)\n";
}

echo "=== Bottom 60 pixels of FOTO 2 (Y=430 to 489) ===\n";
for ($y = 440; $y < 489; $y += 5) {
    $cFlask = imagecolorat($im2, 960, $y);
    $rF = ($cFlask >> 16) & 0xFF; $gF = ($cFlask >> 8) & 0xFF; $bF = $cFlask & 0xFF;
    
    $cFoot = imagecolorat($im2, 400, $y);
    $rT = ($cFoot >> 16) & 0xFF; $gT = ($cFoot >> 8) & 0xFF; $bT = $cFoot & 0xFF;
    
    echo "Y=$y: FootRGB=($rT,$gT,$bT) FlaskRGB=($rF,$gF,$bF)\n";
}
