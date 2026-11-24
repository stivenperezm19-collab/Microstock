<?php
// Simular el flujo HTTP completo que hace el navegador del usuario:
$cookieJar = __DIR__ . '/cookies.txt';
if (file_exists($cookieJar)) unlink($cookieJar);

// 1. GET /microstoc/auth/login
$ch = curl_init('http://localhost:8081/microstoc/auth/login');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_COOKIEJAR, $cookieJar);
curl_setopt($ch, CURLOPT_COOKIEFILE, $cookieJar);
$html = curl_exec($ch);
curl_close($ch);

// Extraer token CSRF
preg_match('/name="csrf_token"\s+value="([^"]+)"/', $html, $matches);
$csrfToken = $matches[1] ?? '';
echo "1. GET /auth/login - CSRF Token obtenido: " . ($csrfToken ? substr($csrfToken, 0, 10) . '...' : 'NO OBTENIDO') . "\n";

// 2. POST /microstoc/auth/login con identificador y contraseña
$postData = [
    'csrf_token'    => $csrfToken,
    'identificador' => '1000000001',
    'contrasena'    => 'Admin123*',
];

$ch = curl_init('http://localhost:8081/microstoc/auth/login');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($postData));
curl_setopt($ch, CURLOPT_COOKIEJAR, $cookieJar);
curl_setopt($ch, CURLOPT_COOKIEFILE, $cookieJar);
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
$response = curl_exec($ch);
$info = curl_getinfo($ch);
curl_close($ch);

echo "2. POST /auth/login - HTTP Code: " . $info['http_code'] . "\n";
echo "   URL Final: " . $info['url'] . "\n";
echo "   Contiene 'Bienvenido': " . (strpos($response, 'Bienvenido') !== false ? 'SI' : 'NO') . "\n";
echo "   Contiene 'Panel de Control': " . (strpos($response, 'Panel de Control') !== false ? 'SI' : 'NO') . "\n";

if (file_exists($cookieJar)) unlink($cookieJar);
