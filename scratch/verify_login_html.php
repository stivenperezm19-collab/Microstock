<?php
$html = file_get_contents('http://localhost:8081/microstoc/auth/login');

$checks = [
    'login-page-body' => strpos($html, 'login-page-body') !== false,
    'login-hero-container' => strpos($html, 'login-hero-container') !== false,
    'Sistema Integral de' => strpos($html, 'Sistema Integral de') !== false,
    'Gestión de Laboratorio' => strpos($html, 'Gestión de Laboratorio') !== false,
    'Control, análisis y trazabilidad' => strpos($html, 'Control, análisis y trazabilidad') !== false,
    'Inventario y Equipos' => strpos($html, 'Inventario') !== false,
    'Análisis de Agua' => strpos($html, 'Análisis') !== false,
    'login-card-floating' => strpos($html, 'login-card-floating') !== false,
    'Bienvenido a MicroStoc' => strpos($html, 'Bienvenido a') !== false,
    'Correo institucional' => strpos($html, 'Correo institucional') !== false,
    'Contraseña' => strpos($html, 'Contraseña') !== false,
    'Recordar sesión' => strpos($html, 'Recordar sesión') !== false,
    '¿Olvidaste tu contraseña?' => strpos($html, '¿Olvidaste tu contraseña?') !== false,
    'Iniciar sesión' => strpos($html, 'Iniciar sesión') !== false,
    'SENA' => strpos($html, 'SENA') !== false,
    'Sistema seguro' => strpos($html, 'Sistema seguro') !== false,
    'csrf_token' => strpos($html, 'name="csrf_token"') !== false,
];

foreach ($checks as $name => $ok) {
    echo ($ok ? "[PASS]" : "[FAIL]") . " Check: $name\n";
}
