<?php
$refPath = "C:/Users/USUARIO/.gemini/antigravity/brain/2378099c-3f5f-42f9-a7e4-d1a1102a3040/.user_uploaded/media_1795525897845_6cc8ebf7.jpg";
$im = imagecreatefromjpeg($refPath);
$w = imagesx($im); $h = imagesy($im);

// Let's create an extracted background:
// On the left side (0 to 600), we can have the visual artwork
// What if we crop the logo and icons?
// Actually, let's see what images already exist in public/images/!
// We already have:
// - microscope_banner_hq.png
// - logo_microbiologia.png
// - logo_sena.svg
