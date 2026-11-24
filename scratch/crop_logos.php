<?php
$refPath = "C:/Users/USUARIO/.gemini/antigravity/brain/2378099c-3f5f-42f9-a7e4-d1a1102a3040/.user_uploaded/media_1795525897845_6cc8ebf7.jpg";
$im = imagecreatefromjpeg($refPath);

// Let's crop the microorganism logo from the card:
// Inside card at top: X around 740 to 815, Y around 85 to 165
$logoCard = imagecreatetruecolor(90, 85);
// copy
imagecopy($logoCard, $im, 0, 0, 735, 85, 90, 85);
imagepng($logoCard, "c:/laragon/www/microstoc/public/images/login_logo_symbol.png");

// Let's also check the full logo on the left: X around 145 to 480, Y around 70 to 175
$logoLeft = imagecreatetruecolor(340, 110);
imagecopy($logoLeft, $im, 0, 0, 145, 70, 340, 110);
imagepng($logoLeft, "c:/laragon/www/microstoc/public/images/login_hero_logo.png");

echo "Logos cropped.\n";
