<?php
// Registrar.php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: registro.html");
    exit;
}

// Obtener datos
$nombre = trim($_POST['nombre'] ?? '');
$apellido = trim($_POST['apellido'] ?? '');
$gmail = trim($_POST['gmail'] ?? '');
$clave = $_POST['clave'] ?? '';
$confirmar_clave = $_POST['confirmar_clave'] ?? '';

// Validaciones
if (empty($nombre) || empty($apellido) || empty($gmail) || empty($clave)) {
    mostrarErrorRegistro("Todos los campos son obligatorios");
}

if ($clave !== $confirmar_clave) {
    mostrarErrorRegistro("Las contraseñas no coinciden");
}

if (strlen($clave) < 6) {
    mostrarErrorRegistro("La contraseña debe tener al menos 6 caracteres");
}

if (!filter_var($gmail, FILTER_VALIDATE_EMAIL)) {
    mostrarErrorRegistro("Correo electrónico no válido");
}

// Conectar a la base de datos
$conexion = conectarDB();

// Verificar si el correo ya existe
$sql = "SELECT id FROM usuarios WHERE gmail = ?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("s", $gmail);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    $stmt->close();
    $conexion->close();
    mostrarErrorRegistro("Este correo ya está registrado");
}
$stmt->close();

// Hashear contraseña
$hash_clave = password_hash($clave, PASSWORD_DEFAULT);

// Insertar usuario
$sql = "INSERT INTO usuarios (nombre, apellido, gmail, clave) VALUES (?, ?, ?, ?)";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("ssss", $nombre, $apellido, $gmail, $hash_clave);

if ($stmt->execute()) {
    // Obtener ID del nuevo usuario
    $nuevo_id = $conexion->insert_id;
    
    // Configurar sesión automáticamente
    $_SESSION['usuario'] = $nombre;
    $_SESSION['apellido'] = $apellido;
    $_SESSION['id_usuario'] = $nuevo_id;
    $_SESSION['email'] = $gmail;
    
    $stmt->close();
    $conexion->close();
    
    // Redirigir directamente al panel
    header("Location: Bienvenido.php");
    exit;
} else {
    $stmt->close();
    $conexion->close();
    mostrarErrorRegistro("Error al registrar: " . $conexion->error);
}

function mostrarErrorRegistro($mensaje) {
    echo "<!DOCTYPE html>
    <html lang='es'>
    <head>
        <meta charset='UTF-8'>
        <meta name='viewport' content='width=device-width, initial-scale=1.0'>
        <title>Error de Registro</title>
        <style>
            body {
                font-family: Arial, sans-serif;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                min-height: 100vh;
                display: flex;
                justify-content: center;
                align-items: center;
                padding: 20px;
            }
            .container {
                background: white;
                width: 400px;
                padding: 40px;
                border-radius: 10px;
                box-shadow: 0 10px 30px rgba(0,0,0,0.2);
                text-align: center;
            }
            .error {
                background: #ffebee;
                color: #c62828;
                padding: 15px;
                border-radius: 5px;
                margin-bottom: 20px;
                border: 1px solid #ffcdd2;
            }
            .btn {
                display: inline-block;
                padding: 10px 20px;
                background: #667eea;
                color: white;
                text-decoration: none;
                border-radius: 5px;
                margin: 5px;
            }
            .btn:hover {
                background: #764ba2;
            }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='error'>
                <strong>Error:</strong> $mensaje
            </div>
            <a href='registro.html' class='btn'>Volver al Registro</a>
            <a href='index.html' class='btn'>Ir al Login</a>
        </div>
    </body>
    </html>";
    exit;
}
?>