<?php
session_start();

$conexion = new mysqli("localhost", "root", "", "login", 3306);

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

if (!empty($_POST['gmail'])) {
    $gmail = trim($_POST['gmail']);
    
    // Verificar si el correo existe
    $sql = "SELECT id, nombre FROM usuarios WHERE gmail = ?";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("s", $gmail);
    $stmt->execute();
    $resultado = $stmt->get_result();
    
    if ($resultado->num_rows > 0) {
        $usuario = $resultado->fetch_assoc();
        
        // Generar código de verificación (6 dígitos)
        $codigo_verificacion = sprintf("%06d", mt_rand(1, 999999));
        
        // Guardar código en sesión (en un caso real, guardarías en la base de datos)
        $_SESSION['codigo_recuperacion'] = $codigo_verificacion;
        $_SESSION['gmail_recuperacion'] = $gmail;
        $_SESSION['id_usuario_recuperacion'] = $usuario['id'];
        $_SESSION['codigo_expiracion'] = time() + 900; // 15 minutos
        
        // En un entorno real, aquí enviarías el código por email
        // Para este ejemplo, mostramos el código en pantalla
        echo "<script>
                alert('Código de verificación $codigo_verificacion. ');
                window.location='verificarCodigo.php';
              </script>";
        
    } else {
        echo "<script>
                alert('El correo electrónico no está registrado.');
                window.history.back();
              </script>";
    }
    
    $stmt->close();
} else {
    echo "<script>
            alert('Por favor ingresa tu correo electrónico.');
            window.history.back();
          </script>";
}

$conexion->close();
?>