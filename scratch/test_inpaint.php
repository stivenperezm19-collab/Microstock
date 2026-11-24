<?php
$refPath = "C:/Users/USUARIO/.gemini/antigravity/brain/2378099c-3f5f-42f9-a7e4-d1a1102a3040/.user_uploaded/media_1795525897845_6cc8ebf7.jpg";
$im = imagecreatefromjpeg($refPath);
$w = imagesx($im); $h = imagesy($im);

// Let's create a copy
$bg = imagecreatetruecolor($w, $h);
imagecopy($bg, $im, 0, 0, 0, 0, $w, $h);

// In the card region (x=608 to 970, y=70 to 468):
// Above the card (y=0 to 70) and to the right (x=970 to 1024) and below (y=468 to 525)
// and to the left (x=500 to 608):
// We have the test tubes!
// In fact, if the HTML card is positioned at the exact same location (X~60% to 95%, Y~12% to 80%),
// the HTML card will sit EXACTLY where the card is in the mockup!
// The card in HTML is white with rounded corners and shadow, so whatever is underneath the card is completely covered by the card itself!
// AND what about on smaller screens or different aspect ratios?
// If we have a clean background, the card can move or resize without exposing text underneath!

// Let's test inpainting the text on the left:
// The text on the left sits on a very soft gradient (#F8F9FA to #FFFFFF)
// Let's check the background color around the text
for ($y = 70; $y < 390; $y += 30) {
    $c = imagecolorat($im, 550, $y);
    $r = ($c >> 16) & 0xFF; $g = ($c >> 8) & 0xFF; $b = $c & 0xFF;
    echo "y=$y at x=550: RGB($r, $g, $b)\n";
}
