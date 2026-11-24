<?php
$sourcePath = 'C:/Users/USUARIO/.gemini/antigravity/brain/2378099c-3f5f-42f9-a7e4-d1a1102a3040/.user_uploaded/media_1795477600401_907509e1.jpg';
$img = imagecreatefromjpeg($sourcePath);

// Vamos a recortar el banner completo del microscopio con fondo degradado suave
// En la imagen de 1024x576:
// Banner total: x: 154, y: 78, width: 852, height: 116
// La foto del microscopio dentro del banner está entre x: 640 y 996, y: 80 y 190.
$microscopeCrop = imagecrop($img, [
    'x' => 640,
    'y' => 78,
    'width' => 366,
    'height' => 116
]);
if ($microscopeCrop) {
    imagepng($microscopeCrop, __DIR__ . '/../public/images/microscope_banner.png');
    echo "Saved microscope_banner.png (366x116)\n";
}

// Logo SENA con el texto MicroStock CEFA en la esquina superior izquierda
// x: 15 a 135, y: 15 a 135
$logoFullCrop = imagecrop($img, [
    'x' => 20,
    'y' => 20,
    'width' => 110,
    'height' => 115
]);
if ($logoFullCrop) {
    imagepng($logoFullCrop, __DIR__ . '/../public/images/sena_microstoc_logo.png');
    echo "Saved sena_microstoc_logo.png\n";
}

// Matraz verde de la tarjeta MicroStock CEFA
// x: 915 a 1000, y: 350 a 455
$flaskCrop = imagecrop($img, [
    'x' => 915,
    'y' => 355,
    'width' => 85,
    'height' => 95
]);
if ($flaskCrop) {
    imagepng($flaskCrop, __DIR__ . '/../public/images/flask_illustration.png');
    echo "Saved flask_illustration.png\n";
}
