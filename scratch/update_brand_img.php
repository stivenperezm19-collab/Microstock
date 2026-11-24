<?php
$srcPath = __DIR__ . '/../public/images/logo_microbiologia.png';
$dstPath = __DIR__ . '/../public/images/sidebar_brand_ref.png';

$src = imagecreatefrompng($srcPath);
$w = imagesx($src);
$h = imagesy($src);

$targetW = 220;
$targetH = 220;
$dst = imagecreatetruecolor($targetW, $targetH);
imagealphablending($dst, false);
imagesavealpha($dst, true);
$trans = imagecolorallocatealpha($dst, 0, 0, 0, 127);
imagefilledrectangle($dst, 0, 0, $targetW, $targetH, $trans);

imagealphablending($dst, true);
imagecopyresampled($dst, $src, 10, 10, 0, 0, 200, 200, $w, $h);

imagealphablending($dst, false);
imagesavealpha($dst, true);
imagepng($dst, $dstPath);
imagedestroy($src);
imagedestroy($dst);

echo "sidebar_brand_ref.png successfully updated with new logo\n";
