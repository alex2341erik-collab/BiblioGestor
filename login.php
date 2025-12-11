<?php
// login.php
require_once 'config.php';

// Si ya hay sesión activa, redirigir
if (isset($_SESSION['usuario'])) {
    header("Location: Bienvenido.php");
    exit;
}

// Verificar si es POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.html");
    exit;
}

// Obtener datos
$usuario_input = trim($_POST['usuario'] ?? '');
$clave_input = $_POST['contraseña'] ?? '';

// Validar
if (empty($usuario_input) || empty($clave_input)) {
    mostrarError("Por favor completa todos los campos");
}

// Conectar a la base de datos
$conexion = conectarDB();

// Buscar usuario por nombre O email
$sql = "SELECT id, nombre, apellido, gmail, clave FROM usuarios WHERE nombre = ? OR gmail = ?";
$stmt = $conexion->prepare($sql);

if (!$stmt) {
    $conexion->close();
    mostrarError("Error en el sistema. Intenta más tarde.");
}

$stmt->bind_param("ss", $usuario_input, $usuario_input);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows === 0) {
    $stmt->close();
    $conexion->close();
    mostrarError("Usuario no encontrado. Verifica tu usuario/email.");
}

$usuario = $resultado->fetch_assoc();

// DEBUG: Mostrar información (eliminar en producción)
error_log("Usuario: " . $usuario['nombre']);
error_log("Hash en BD: " . substr($usuario['clave'], 0, 30) . "...");
error_log("Clave ingresada: $clave_input");

// Verificar contraseña
if (password_verify($clave_input, $usuario['clave'])) {
    // Configurar sesión
    $_SESSION['usuario'] = $usuario['nombre'];
    $_SESSION['apellido'] = $usuario['apellido'];
    $_SESSION['id_usuario'] = $usuario['id'];
    $_SESSION['email'] = $usuario['gmail'];
    
    $stmt->close();
    $conexion->close();
    
    // Redirigir al panel principal
    header("Location: Bienvenido.php");
    exit;
} else {
    $stmt->close();
    $conexion->close();
    mostrarError("Contraseña incorrecta. Intenta nuevamente.");
}

// Función para mostrar errores
function mostrarError($mensaje) {
    echo "<!DOCTYPE html>
    <html lang='es'>
    <head>
        <meta charset='UTF-8'>
        <meta name='viewport' content='width=device-width, initial-scale=1.0'>
        <title>Error - BiblioGestor</title>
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
                margin-top: 10px;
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
            <a href='index.html' class='btn'>Volver al Login</a>
        </div>
    </body>
    </html>";
    exit;
}
?>