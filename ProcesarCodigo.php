<?php
session_start();

if (empty($_SESSION['codigo_recuperacion']) || empty($_SESSION['codigo_expiracion'])) {
    echo "<script>
            alert('Sesión expirada. Por favor inicia el proceso nuevamente.');
            window.location='recuperar_contrasena.php';
          </script>";
    exit;
}

// Verificar expiración del código (15 minutos)
if (time() > $_SESSION['codigo_expiracion']) {
    unset($_SESSION['codigo_recuperacion']);
    unset($_SESSION['codigo_expiracion']);
    unset($_SESSION['gmail_recuperacion']);
    unset($_SESSION['id_usuario_recuperacion']);
    
    echo "<script>
            alert('El código ha expirado. Por favor solicita uno nuevo.');
            window.location='recuperar_contrasena.php';
          </script>";
    exit;
}

if (!empty($_POST['codigo'])) {
    $codigo_ingresado = trim($_POST['codigo']);
    $codigo_correcto = $_SESSION['codigo_recuperacion'];
    
    if ($codigo_ingresado === $codigo_correcto) {
        // Código correcto, redirigir a cambiar contraseña
        header("Location: CambiarContraseña.php");
        exit;
    } else {
        echo "<script>
                alert('Código incorrecto. Por favor intenta nuevamente.');
                window.history.back();
              </script>";
    }
} else {
    echo "<script>
            alert('Por favor ingresa el código de verificación.');
            window.history.back();
          </script>";
}
?>