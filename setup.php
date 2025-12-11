<?php
// setup.php - Configurar la base de datos
echo "<h2>Configurando Base de Datos</h2>";

// Conectar sin seleccionar base de datos
$conexion = new mysqli("localhost", "root", "", "", 3306);

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// 1. Crear base de datos
echo "1. Creando base de datos 'login'...<br>";
$sql = "CREATE DATABASE IF NOT EXISTS login CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
if ($conexion->query($sql)) {
    echo "✓ Base de datos creada<br>";
} else {
    echo "✗ Error: " . $conexion->error . "<br>";
}

// 2. Seleccionar base de datos
$conexion->select_db("login");

// 3. Crear tabla usuarios
echo "<br>2. Creando tabla 'usuarios'...<br>";
$sql = "CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    apellido VARCHAR(100) NOT NULL,
    gmail VARCHAR(150) NOT NULL UNIQUE,
    clave VARCHAR(255) NOT NULL,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB";

if ($conexion->query($sql)) {
    echo "✓ Tabla 'usuarios' creada<br>";
} else {
    echo "✗ Error: " . $conexion->error . "<br>";
}

// 4. Crear tabla préstamos
echo "<br>3. Creando tabla 'prestamos'...<br>";
$sql = "CREATE TABLE IF NOT EXISTS prestamos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    nombre_libro VARCHAR(200) NOT NULL,
    nombre_persona VARCHAR(150) NOT NULL,
    fecha_prestamo DATE NOT NULL,
    fecha_devolucion_esperada DATE,
    fecha_devolucion DATE NULL,
    estado ENUM('prestado', 'devuelto') DEFAULT 'prestado',
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
) ENGINE=InnoDB";

if ($conexion->query($sql)) {
    echo "✓ Tabla 'prestamos' creada<br>";
} else {
    echo "✗ Error: " . $conexion->error . "<br>";
}

// 5. Insertar usuarios de prueba (contraseña: 123456)
echo "<br>4. Insertando usuarios de prueba...<br>";

// Primero verificar si ya existen
$result = $conexion->query("SELECT COUNT(*) as total FROM usuarios");
$row = $result->fetch_assoc();

if ($row['total'] == 0) {
    $usuarios = [
        ['Admin', 'Test', 'admin@test.com', '123456'],
        ['Juan', 'Perez', 'juan@test.com', '123456'],
        ['Maria', 'Gomez', 'maria@test.com', '123456']
    ];
    
    foreach ($usuarios as $usuario) {
        $hash = password_hash($usuario[3], PASSWORD_DEFAULT);
        $sql = "INSERT INTO usuarios (nombre, apellido, gmail, clave) VALUES (?, ?, ?, ?)";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("ssss", $usuario[0], $usuario[1], $usuario[2], $hash);
        
        if ($stmt->execute()) {
            echo "✓ Usuario {$usuario[0]} creado<br>";
        } else {
            echo "✗ Error con {$usuario[0]}: " . $stmt->error . "<br>";
        }
        $stmt->close();
    }
} else {
    echo "✓ Ya existen usuarios en la base de datos<br>";
}

// 6. Mostrar usuarios existentes
echo "<br>5. Usuarios en la base de datos:<br>";
$result = $conexion->query("SELECT id, nombre, apellido, gmail FROM usuarios");
echo "<table border='1' cellpadding='5'>";
echo "<tr><th>ID</th><th>Nombre</th><th>Apellido</th><th>Email</th></tr>";
while ($row = $result->fetch_assoc()) {
    echo "<tr>";
    echo "<td>{$row['id']}</td>";
    echo "<td>{$row['nombre']}</td>";
    echo "<td>{$row['apellido']}</td>";
    echo "<td>{$row['gmail']}</td>";
    echo "</tr>";
}
echo "</table>";

// 7. Probar contraseñas
echo "<br>6. Verificando contraseñas...<br>";
$result = $conexion->query("SELECT nombre, gmail, clave FROM usuarios");
echo "<table border='1' cellpadding='5'>";
echo "<tr><th>Usuario</th><th>Contraseña 123456</th></tr>";
while ($row = $result->fetch_assoc()) {
    $verifica = password_verify('123456', $row['clave']) ? '✓ CORRECTA' : '✗ INCORRECTA';
    echo "<tr>";
    echo "<td>{$row['nombre']} ({$row['gmail']})</td>";
    echo "<td>{$verifica}</td>";
    echo "</tr>";
}
echo "</table>";

$conexion->close();

echo "<hr><h3>Configuración completada!</h3>";
echo "<p><strong>Instrucciones:</strong></p>";
echo "<ol>";
echo "<li>Abre <a href='index.html'>index.html</a></li>";
echo "<li>Prueba con usuario: <strong>Admin</strong> o <strong>admin@test.com</strong></li>";
echo "<li>Contraseña: <strong>123456</strong></li>";
echo "</ol>";
?>