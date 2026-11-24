<?php
$sourcePath = 'C:/Users/USUARIO/.gemini/antigravity/brain/2378099c-3f5f-42f9-a7e4-d1a1102a3040/.user_uploaded/media_1795477600401_907509e1.jpg';
if (!file_exists($sourcePath)) {
    die("File not found: $sourcePath\n");
}

$info = getimagesize($sourcePath);
echo "Image dimensions: {$info[0]} x {$info[1]} ({$info['mime']})\n";

$img = imagecreatefromjpeg($sourcePath);
if (!$img) {
    die("Failed to load image with GD\n");
}

$imgDir = __DIR__ . '/../public/images';
if (!is_dir($imgDir)) {
    mkdir($imgDir, 0777, true);
}

// 1. Extraer el logo SENA de la esquina superior izquierda
// En la imagen (1024 x 576 o tamaño similar), el logo SENA está aprox en:
// x: 30 a 115, y: 30 a 115
// Vamos a calcular las coordenadas exactas proporcionales:
$w = $info[0];
$h = $info[1];

// Logo SENA: aprox x: 0.02*w a 0.12*w, y: 0.04*h a 0.20*h
$senaCrop = imagecrop($img, [
    'x' => (int)($w * 0.025),
    'y' => (int)($h * 0.04),
    'width' => (int)($w * 0.095),
    'height' => (int)($h * 0.18)
]);
if ($senaCrop) {
    imagepng($senaCrop, $imgDir . '/sena_logo_ref.png');
    echo "Saved sena_logo_ref.png\n";
}

// 2. Extraer la imagen del microscopio y probetas del banner de bienvenida
// En el banner, la foto del microscopio está en la parte derecha del banner:
// x: aprox 0.60*w a 0.98*w, y: 0.13*h a 0.34*h
$microscopeCrop = imagecrop($img, [
    'x' => (int)($w * 0.63),
    'y' => (int)($h * 0.14),
    'width' => (int)($w * 0.35),
    'height' => (int)($h * 0.20)
]);
if ($microscopeCrop) {
    imagepng($microscopeCrop, $imgDir . '/banner_microscope.png');
    echo "Saved banner_microscope.png\n";
}

// 3. Extraer el icono/ilustración del matraz verde de la tarjeta "MicroStock CEFA"
// x: aprox 0.88*w a 0.98*w, y: 0.61*h a 0.78*h
$flaskCrop = imagecrop($img, [
    'x' => (int)($w * 0.89),
    'y' => (int)($h * 0.61),
    'width' => (int)($w * 0.09),
    'height' => (int)($h * 0.18)
]);
if ($flaskCrop) {
    imagepng($flaskCrop, $imgDir . '/card_flask.png');
    echo "Saved card_flask.png\n";
}

echo "Asset extraction completed!\n";
