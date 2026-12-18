<?php
// Variables: inician con $ y no se declara el tipo
$sistema   = "AGENDA-ITTH";      // string
$version   = 1.0;                // float
$usuarios  = 25;                 // int
$activo    = true;               // bool
 
// Constantes
define("INSTITUTO", "Instituto Tecnológico de Tehuacán");
 
// Operadores y concatenación con el punto (.)
$citasPorUsuario = 4;
$totalCitas = $usuarios * $citasPorUsuario;
 
// Fecha del servidor
date_default_timezone_set("America/Mexico_City");
$hoy = date("d/m/Y H:i");
?>
<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"><title>Práctica 1</title></head>
<body>
  <h1><?php echo $sistema . " v" . $version; ?></h1>
  <p><?= INSTITUTO ?></p>
  <p>Usuarios registrados: <?= $usuarios ?></p>
  <p>Total estimado de citas: <?= $totalCitas ?></p>
  <p>Fecha del servidor: <?= $hoy ?></p>
  <p>Tipo de $version: <?= gettype($version) ?></p>
</body>
</html>
