<?php
// Este archivo se ejecuta automáticamente con CRON
// Comando CRON para ejecutar diariamente a las 9 AM: 
// 0 9 * * * /usr/bin/php /ruta/a/tu/proyecto/cron.php

require_once 'check_vencimientos.php';

// Registrar en log
$log_file = 'log_notificaciones.txt';
$timestamp = date('Y-m-d H:i:s');
$resultado = "Inicio verificación: $timestamp\n";

$verificador = new VerificadorVencimientos();
$notificaciones = $verificador->verificarYNotificar();

$resultado .= "Notificaciones enviadas: $notificaciones\n";
$resultado .= "Fin verificación: " . date('Y-m-d H:i:s') . "\n\n";

file_put_contents($log_file, $resultado, FILE_APPEND);

echo $resultado;
?>