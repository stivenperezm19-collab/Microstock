<?php
$path = "c:/laragon/www/microstoc/uploads/img/logo microbiologia.png";
$im = imagecreatefrompng($path);
$w = imagesx($im); $h = imagesy($im);

// Let's create a 300x300 thumbnail so we can see its exact structure
$thumb = imagecreatetruecolor(300, 300);
imagealphablending($thumb, false);
imagesavealpha($thumb, true);
imagecopyresampled($thumb, $im, 0, 0, 0, 0, 300, 300, $w, $h);
imagepng($thumb, "c:/laragon/www/microstoc/public/images/logo_microbiologia_thumb.png");

// Let's copy the full high-res file directly to public/images/logo_microbiologia.png
copy($path, "c:/laragon/www/microstoc/public/images/logo_microbiologia.png");

echo "Logo copied to public/images/logo_microbiologia.png\n";
