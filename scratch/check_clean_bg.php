<?php
$bg = imagecreatefromjpeg("c:/laragon/www/microstoc/public/images/login_bg_clean.jpg");
echo "Dimensions: " . imagesx($bg) . " x " . imagesy($bg) . "\n";
echo "File size: " . filesize("c:/laragon/www/microstoc/public/images/login_bg_clean.jpg") . " bytes\n";
