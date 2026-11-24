<?php
require_once __DIR__ . '/../config/database.php';

$hash = password_hash('Admin123*', PASSWORD_BCRYPT);
$stmt = $pdo->prepare('UPDATE usuarios SET contrasena_hash = :hash WHERE id_usuario = 1');
$stmt->execute([':hash' => $hash]);

echo "Usuario 1 actualizado con hash BCRYPT válido para Admin123*\n";
