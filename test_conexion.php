<?php
// Test de conexión a la base de datos
$conexion = new mysqli("localhost", "root", "", "login", 3306);

if ($conexion->connect_error) {
    echo "Error de conexión: " . $conexion->connect_error;
} else {
    echo "Conexión exitosa a la base de datos.<br>";
    
    // Verificar tablas
    $result = $conexion->query("SHOW TABLES");
    echo "Tablas en la base de datos:<br>";
    while ($row = $result->fetch_array()) {
        echo "- " . $row[0] . "<br>";
    }
    
    // Verificar usuarios
    $result = $conexion->query("SELECT COUNT(*) as total FROM usuarios");
    $row = $result->fetch_assoc();
    echo "Total de usuarios: " . $row['total'] . "<br>";
    
    // Mostrar usuarios
    $result = $conexion->query("SELECT id, nombre, gmail FROM usuarios LIMIT 5");
    echo "<br>Usuarios registrados:<br>";
    while ($row = $result->fetch_assoc()) {
        echo "- ID: " . $row['id'] . ", Nombre: " . $row['nombre'] . ", Email: " . $row['gmail'] . "<br>";
    }
}

$conexion->close();
?>