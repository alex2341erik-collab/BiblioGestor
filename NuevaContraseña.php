<?php
session_start();

if (empty($_SESSION['id_usuario_recuperacion'])) {
    echo "<script>
            alert('Sesión expirada. Por favor inicia el proceso nuevamente.');
            window.location='recuperar_contrasena.php';
          </script>";
    exit;
}

$conexion = new mysqli("localhost", "root", "", "login", 3306);

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

if (!empty($_POST['nueva_clave']) && !empty($_POST['confirmar_clave'])) {
    $nueva_clave = $_POST['nueva_clave'];
    $confirmar_clave = $_POST['confirmar_clave'];
    $id_usuario = $_SESSION['id_usuario_recuperacion'];
    
    // Verificar que las contraseñas coincidan
    if ($nueva_clave !== $confirmar_clave) {
        echo "<script>
                alert('Las contraseñas no coinciden.');
                window.history.back();
              </script>";
        exit;
    }
    
    // Verificar longitud mínima
    if (strlen($nueva_clave) < 6) {
        echo "<script>
                alert('La contraseña debe tener al menos 6 caracteres.');
                window.history.back();
              </script>";
        exit;
    }
    
    // Hashear nueva contraseña
    $clave_hash = password_hash($nueva_clave, PASSWORD_DEFAULT);
    
    // Actualizar contraseña en la base de datos
    $sql = "UPDATE usuarios SET clave = ? WHERE id = ?";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("si", $clave_hash, $id_usuario);
    
    if ($stmt->execute()) {
        // Limpiar sesión de recuperación
        unset($_SESSION['codigo_recuperacion']);
        unset($_SESSION['gmail_recuperacion']);
        unset($_SESSION['id_usuario_recuperacion']);
        unset($_SESSION['codigo_expiracion']);
        
        echo "<script>
                alert('Contraseña actualizada correctamente. Ahora puedes iniciar sesión.');
                window.location='index.html';
              </script>";
    } else {
        echo "<script>
                alert('Error al actualizar la contraseña. Por favor intenta nuevamente.');
                window.history.back();
              </script>";
    }
    
    $stmt->close();
} else {
    echo "<script>
            alert('Por favor completa todos los campos.');
            window.history.back();
          </script>";
}

$conexion->close();
?>