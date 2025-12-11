<?php
session_start();

// Limpiar todas las variables de sesión
$_SESSION = array();

// Destruir la sesión
session_destroy();

// Redirigir con mensaje opcional
header("Location: index.html?logout=success");
exit;
?>
