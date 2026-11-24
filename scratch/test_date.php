<?php
require 'config/database.php';
$mysqlDate = $pdo->query('SELECT CURRENT_DATE')->fetchColumn();
echo "MySQL Date: " . $mysqlDate . "\n";
echo "PHP Date:   " . date('Y-m-d') . "\n";

$tomas = $pdo->query("SELECT id_muestreo, fecha_muestreo, hora_muestreo FROM muestreos_cadena_custodia ORDER BY id_muestreo DESC LIMIT 5")->fetchAll();
print_r($tomas);
