<?php
// config.php - Configuración de conexión a la base de datos
$host = "localhost";
$user = "root";
$password = "";
$database = "login";
$port = 3306;

// Función para conexión a la base de datos
function conectarDB() {
    global $host, $user, $password, $database, $port;
    
    $conexion = new mysqli($host, $user, $password, $database, $port);
    
    if ($conexion->connect_error) {
        die("Error de conexión: " . $conexion->connect_error);
    }
    
    $conexion->set_charset("utf8mb4");
    return $conexion;
}

// Iniciar sesión si no está iniciada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>