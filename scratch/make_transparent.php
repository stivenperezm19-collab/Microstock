<?php
$im = imagecreatefrompng("c:/laragon/www/microstoc/public/images/login_logo_symbol.png");
$w = imagesx($im); $h = imagesy($im);

$trans = imagecreatetruecolor($w, $h);
imagealphablending($trans, false);
imagesavealpha($trans, true);
$transparentColor = imagecolorallocatealpha($trans, 0, 0, 0, 127);
imagefill($trans, 0, 0, $transparentColor);

for ($y = 0; $y < $h; $y++) {
    for ($x = 0; $x < $w; $x++) {
        $c = imagecolorat($im, $x, $y);
        $r = ($c >> 16) & 0xFF; $g = ($c >> 8) & 0xFF; $b = $c & 0xFF;
        if ($r > 240 && $g > 240 && $b > 240) {
            // make transparent
            imagesetpixel($trans, $x, $y, $transparentColor);
        } else {
            imagesetpixel($trans, $x, $y, imagecolorallocate($trans, $r, $g, $b));
        }
    }
}
imagepng($trans, "c:/laragon/www/microstoc/public/images/login_logo_symbol_transparent.png");
echo "Transparent logo created.\n";
