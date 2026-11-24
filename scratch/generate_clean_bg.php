<?php
$refPath = "C:/Users/USUARIO/.gemini/antigravity/brain/2378099c-3f5f-42f9-a7e4-d1a1102a3040/.user_uploaded/media_1795525897845_6cc8ebf7.jpg";
$im = imagecreatefromjpeg($refPath);
$w = imagesx($im); $h = imagesy($im);

$clean = imagecreatetruecolor($w, $h);
imagecopy($clean, $im, 0, 0, 0, 0, $w, $h);

// 1. Let's inspect the text area on the left:
// The text is between X=140 and X=510, Y=65 and Y=390.
// To the left of text (X=110 to 140) and to the right of text (X=515 to 550)
// and above (Y=40 to 65):
// It's a very smooth, bright, slightly desaturated laboratory gradient!
// Let's test interpolating horizontally from X=135 to X=515 for the text area:
for ($y = 65; $y < 390; $y++) {
    // left color at x=135
    $cL = imagecolorat($im, 135, $y);
    $rL = ($cL >> 16) & 0xFF; $gL = ($cL >> 8) & 0xFF; $bL = $cL & 0xFF;
    // right color at x=515
    $cR = imagecolorat($im, 515, $y);
    $rR = ($cR >> 16) & 0xFF; $gR = ($cR >> 8) & 0xFF; $bR = $cR & 0xFF;
    
    for ($x = 136; $x < 515; $x++) {
        $t = ($x - 135) / (515 - 135);
        $r = (int)($rL * (1 - $t) + $rR * $t);
        $g = (int)($gL * (1 - $t) + $gR * $t);
        $b = (int)($bL * (1 - $t) + $bR * $t);
        imagesetpixel($clean, $x, $y, imagecolorallocate($clean, $r, $g, $b));
    }
}

// 2. What about the card area on the right?
// Card is from X=605 to X=970, Y=65 to Y=470.
// Let's see: to the right of card is X=970 to 1024 (width 54px).
// Below the card is Y=470 to 525 (height 55px).
// Above the card is Y=0 to 65 (height 65px).
// In the card area, the background is the blurred rack of test tubes.
// If the HTML card is rendered on top, does it need inpainting?
// If we inpaint it by vertical and horizontal blur of surrounding test tube bokeh:
for ($y = 65; $y < 470; $y++) {
    $cL = imagecolorat($im, 595, $y);
    $rL = ($cL >> 16) & 0xFF; $gL = ($cL >> 8) & 0xFF; $bL = $cL & 0xFF;
    $cR = imagecolorat($im, min(1020, 975), $y);
    $rR = ($cR >> 16) & 0xFF; $gR = ($cR >> 8) & 0xFF; $bR = $cR & 0xFF;
    for ($x = 596; $x < 975; $x++) {
        $t = ($x - 595) / (975 - 595);
        $r = (int)($rL * (1 - $t) + $rR * $t);
        $g = (int)($gL * (1 - $t) + $gR * $t);
        $b = (int)($bL * (1 - $t) + $bR * $t);
        imagesetpixel($clean, $x, $y, imagecolorallocate($clean, $r, $g, $b));
    }
}

// Apply slight blur to smooth
imagefilter($clean, IMG_FILTER_GAUSSIAN_BLUR);

imagejpeg($clean, "c:/laragon/www/microstoc/public/images/login_bg_clean.jpg", 92);
echo "login_bg_clean.jpg created successfully!\n";
