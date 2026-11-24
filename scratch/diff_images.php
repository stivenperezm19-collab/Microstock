<?php
$imA = imagecreatefromjpeg("C:/Users/USUARIO/.gemini/antigravity/brain/2378099c-3f5f-42f9-a7e4-d1a1102a3040/.user_uploaded/media_1795489228198_6acc07b9.jpg");
$imB = imagecreatefromjpeg("C:/Users/USUARIO/.gemini/antigravity/brain/2378099c-3f5f-42f9-a7e4-d1a1102a3040/.user_uploaded/media_1795490212482_e836ed68.jpg");

// Let's compute average difference
$diffCount = 0;
$totalPixels = 1024 * 480;
for ($y = 0; $y < 480; $y++) {
    for ($x = 0; $x < 1024; $x++) {
        $cA = imagecolorat($imA, $x, $y);
        $cB = imagecolorat($imB, $x, $y);
        $rDiff = abs((($cA >> 16) & 0xFF) - (($cB >> 16) & 0xFF));
        $gDiff = abs((($cA >> 8) & 0xFF) - (($cB >> 8) & 0xFF));
        $bDiff = abs(($cA & 0xFF) - ($cB & 0xFF));
        if ($rDiff > 20 || $gDiff > 20 || $bDiff > 20) {
            $diffCount++;
        }
    }
}
$diffPct = round(($diffCount / $totalPixels) * 100, 2);
echo "Difference between 6acc07b9 and e836ed68: $diffPct%\n";

// Now let's compare e836ed68 with 0badaee3 (Foto 1 from turn 10)
$imC = imagecreatefromjpeg("C:/Users/USUARIO/.gemini/antigravity/brain/2378099c-3f5f-42f9-a7e4-d1a1102a3040/.user_uploaded/media_1795489206047_0badaee3.jpg");
$diffCountC = 0;
for ($y = 0; $y < 480; $y++) {
    for ($x = 0; $x < 1024; $x++) {
        $cC = imagecolorat($imC, $x, $y);
        $cB = imagecolorat($imB, $x, $y);
        $rDiff = abs((($cC >> 16) & 0xFF) - (($cB >> 16) & 0xFF));
        $gDiff = abs((($cC >> 8) & 0xFF) - (($cB >> 8) & 0xFF));
        $bDiff = abs(($cC & 0xFF) - ($cB & 0xFF));
        if ($rDiff > 20 || $gDiff > 20 || $bDiff > 20) {
            $diffCountC++;
        }
    }
}
$diffPctC = round(($diffCountC / $totalPixels) * 100, 2);
echo "Difference between 0badaee3 (Foto 1) and e836ed68 (current): $diffPctC%\n";
