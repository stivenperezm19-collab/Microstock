<?php
$sourcePath = 'C:/Users/USUARIO/.gemini/antigravity/brain/2378099c-3f5f-42f9-a7e4-d1a1102a3040/.user_uploaded/media_1795479108378_fe059d15.jpg';
if (!file_exists($sourcePath)) {
    $sourcePath = 'C:/Users/USUARIO/.gemini/antigravity/brain/2378099c-3f5f-42f9-a7e4-d1a1102a3040/.user_uploaded/media_1795477600401_907509e1.jpg';
}

$img = imagecreatefromjpeg($sourcePath);
$w = imagesx($img);
$h = imagesy($img);
echo "Image dimensions: {$w}x{$h}\n";

$imgDir = __DIR__ . '/../public/images';
if (!is_dir($imgDir)) mkdir($imgDir, 0777, true);

// 1. Logo SENA + MicroStock CEFA del Sidebar
// x: aprox 15 a 130 (115px), y: 15 a 135 (120px) en escala 1024x576
$logoCrop = imagecrop($img, [
    'x' => (int)($w * 0.015),
    'y' => (int)($h * 0.025),
    'width' => (int)($w * 0.11),
    'height' => (int)($h * 0.20)
]);
if ($logoCrop) {
    imagepng($logoCrop, $imgDir . '/sidebar_brand_ref.png');
    echo "Saved sidebar_brand_ref.png\n";
}

// 2. Banner completo de microscopio (desde el inicio del degradado verde a la derecha)
// x: 620 a 1008, y: 78 a 194
$bannerCrop = imagecrop($img, [
    'x' => (int)($w * 0.61),
    'y' => (int)($h * 0.138),
    'width' => (int)($w * 0.38),
    'height' => (int)($h * 0.20)
]);
if ($bannerCrop) {
    imagepng($bannerCrop, $imgDir . '/microscope_banner_hq.png');
    echo "Saved microscope_banner_hq.png\n";
}

// 3. Matraz de la tarjeta MicroStock CEFA
// x: 890 a 1000, y: 345 a 455
$flaskCrop = imagecrop($img, [
    'x' => (int)($w * 0.88),
    'y' => (int)($h * 0.60),
    'width' => (int)($w * 0.105),
    'height' => (int)($h * 0.19)
]);
if ($flaskCrop) {
    imagepng($flaskCrop, $imgDir . '/flask_illustration_hq.png');
    echo "Saved flask_illustration_hq.png\n";
}

// 4. Ondas decorativas de la esquina inferior del Sidebar
// x: 0 a 140, y: 460 a 576
$waveCrop = imagecrop($img, [
    'x' => 0,
    'y' => (int)($h * 0.78),
    'width' => (int)($w * 0.14),
    'height' => (int)($h * 0.22)
]);
if ($waveCrop) {
    imagepng($waveCrop, $imgDir . '/sidebar_bottom_wave.png');
    echo "Saved sidebar_bottom_wave.png\n";
}

// 5. Ondas decorativas de la tarjeta MicroStock CEFA
// x: 710 a 1010, y: 320 a 535 (tarjeta completa)
$cardPromoCrop = imagecrop($img, [
    'x' => (int)($w * 0.70),
    'y' => (int)($h * 0.55),
    'width' => (int)($w * 0.29),
    'height' => (int)($h * 0.38)
]);
if ($cardPromoCrop) {
    imagepng($cardPromoCrop, $imgDir . '/card_promo_ref.png');
    echo "Saved card_promo_ref.png\n";
}
