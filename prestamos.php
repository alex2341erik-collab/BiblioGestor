<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: index.html");
    exit;
}

if (!isset($_SESSION['id_usuario'])) {
    $conexion_temp = new mysqli("localhost", "root", "", "login", 3306);
    $sql_temp = "SELECT id FROM usuarios WHERE nombre = ?";
    $stmt_temp = $conexion_temp->prepare($sql_temp);
    $stmt_temp->bind_param("s", $_SESSION['usuario']);
    $stmt_temp->execute();
    $result_temp = $stmt_temp->get_result();
    
    if ($result_temp->num_rows > 0) {
        $row_temp = $result_temp->fetch_assoc();
        $_SESSION['id_usuario'] = $row_temp['id'];
    } else {
        header("Location: index.html");
        exit;
    }
    $stmt_temp->close();
    $conexion_temp->close();
}

$conexion = new mysqli("localhost", "root", "", "login", 3306);
$mensaje = "";
$notificacion_email = "0"; // Por defecto

// Obtener email del usuario para mostrar
$email_usuario = "";
$sql_email = "SELECT gmail FROM usuarios WHERE id = ?";
$stmt_email = $conexion->prepare($sql_email);
$stmt_email->bind_param("i", $_SESSION['id_usuario']);
$stmt_email->execute();
$result_email = $stmt_email->get_result();
if ($result_email->num_rows > 0) {
    $row_email = $result_email->fetch_assoc();
    $email_usuario = $row_email['gmail'];
}
$stmt_email->close();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre_libro = trim($_POST['nombre_libro'] ?? '');
    $nombre_persona = trim($_POST['nombre_persona'] ?? '');
    $fecha_prestamo = $_POST['fecha_prestamo'] ?? date('Y-m-d');
    $dias_prestamo = isset($_POST['dias_prestamo']) ? intval($_POST['dias_prestamo']) : 7;
    $notificacion_email = $_POST['notificacion_email'] ?? '0';
    
    $usuario_id = $_SESSION['id_usuario'];
    $fecha_devolucion_esperada = date('Y-m-d', strtotime($fecha_prestamo . " + $dias_prestamo days"));
    
    if (empty($nombre_libro) || empty($nombre_persona)) {
        $mensaje = '<div class="error-message"><i class="fas fa-exclamation-circle"></i> Por favor, complete todos los campos.</div>';
    } else {
        // Verificar si la columna 'notificado' existe en la tabla
        $verificar_columna = $conexion->query("SHOW COLUMNS FROM prestamos LIKE 'notificado'");
        
        if ($verificar_columna->num_rows > 0) {
            // Columna 'notificado' existe - usar consulta completa
            $sql = "INSERT INTO prestamos (usuario_id, nombre_libro, nombre_persona, fecha_prestamo, fecha_devolucion_esperada, estado, notificado) 
                    VALUES (?, ?, ?, ?, ?, 'prestado', 0)";
        } else {
            // Columna 'notificado' NO existe - usar consulta básica
            $sql = "INSERT INTO prestamos (usuario_id, nombre_libro, nombre_persona, fecha_prestamo, fecha_devolucion_esperada, estado) 
                    VALUES (?, ?, ?, ?, ?, 'prestado')";
        }
        
        $stmt = $conexion->prepare($sql);
        
        if ($stmt) {
            if ($verificar_columna->num_rows > 0) {
                $stmt->bind_param("issss", $usuario_id, $nombre_libro, $nombre_persona, $fecha_prestamo, $fecha_devolucion_esperada);
            } else {
                $stmt->bind_param("issss", $usuario_id, $nombre_libro, $nombre_persona, $fecha_prestamo, $fecha_devolucion_esperada);
            }
            
            if ($stmt->execute()) {
                $mensaje = '<div class="success-message"><i class="fas fa-check-circle"></i> Préstamo registrado exitosamente.';
                
                // Mensaje adicional si seleccionó notificaciones por email
                if ($notificacion_email == '1') {
                    $mensaje .= '<br><small>Recibirás recordatorios por correo cuando el préstamo esté próximo a vencer.</small>';
                }
                $mensaje .= '</div>';
            } else {
                $mensaje = '<div class="error-message"><i class="fas fa-exclamation-circle"></i> Error al registrar el préstamo: ' . htmlspecialchars($conexion->error) . '</div>';
            }
            $stmt->close();
        } else {
            $mensaje = '<div class="error-message"><i class="fas fa-exclamation-circle"></i> Error en la consulta: ' . htmlspecialchars($conexion->error) . '</div>';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Registrar Préstamo - BiblioGestor</title>
  <style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    body {
        background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
        min-height: 100vh;
        color: #333;
    }

    /* Header */
    .header {
        background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
        color: white;
        padding: 25px 0;
        box-shadow: 0 4px 20px rgba(30, 60, 114, 0.2);
        position: relative;
        overflow: hidden;
    }

    .header::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 100%;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" preserveAspectRatio="none"><path d="M0,0 L100,0 L100,100 Z" fill="rgba(255,255,255,0.05)"/></svg>');
        background-size: cover;
    }

    .header-content {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px;
        position: relative;
        z-index: 1;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .header h1 {
        font-size: 32px;
        font-weight: 700;
        letter-spacing: 1px;
    }

    .user-info {
        font-size: 16px;
        opacity: 0.9;
    }

    .user-info strong {
        color: #a0b4d6;
    }

    .nav-buttons {
        display: flex;
        gap: 10px;
    }

    .nav-btn {
        padding: 10px 20px;
        background: rgba(255, 255, 255, 0.1);
        color: white;
        border: 2px solid rgba(255, 255, 255, 0.2);
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .nav-btn:hover {
        background: rgba(255, 255, 255, 0.2);
        transform: translateY(-2px);
    }

    /* Main Content */
    .container {
        max-width: 800px;
        margin: 40px auto;
        padding: 0 20px;
    }

    .form-card {
        background: rgba(255, 255, 255, 0.95);
        border-radius: 20px;
        padding: 50px;
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .form-header {
        text-align: center;
        margin-bottom: 40px;
    }

    .form-header h2 {
        color: #1e3c72;
        font-size: 32px;
        font-weight: 700;
        margin-bottom: 10px;
    }

    .form-header p {
        color: #4a6fa5;
        font-size: 16px;
        opacity: 0.8;
    }

    /* Messages */
    .success-message {
        background: linear-gradient(135deg, #27ae60, #219653);
        color: white;
        padding: 20px;
        border-radius: 10px;
        margin-bottom: 30px;
        border: none;
        display: flex;
        align-items: center;
        gap: 15px;
        animation: slideIn 0.5s ease;
    }

    .error-message {
        background: linear-gradient(135deg, #e74c3c, #c0392b);
        color: white;
        padding: 20px;
        border-radius: 10px;
        margin-bottom: 30px;
        border: none;
        display: flex;
        align-items: center;
        gap: 15px;
        animation: slideIn 0.5s ease;
    }

    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Form Groups */
    .form-group {
        margin-bottom: 30px;
    }

    .form-group label {
        display: block;
        color: #1e3c72;
        font-weight: 600;
        margin-bottom: 10px;
        font-size: 15px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .form-group input, 
    .form-group select,
    .form-group textarea {
        width: 100%;
        padding: 18px 25px;
        border: 2px solid #e0e7ff;
        border-radius: 12px;
        font-size: 16px;
        color: #333;
        background: #f8faff;
        transition: all 0.3s ease;
    }

    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
        outline: none;
        border-color: #4a6fa5;
        background: white;
        box-shadow: 0 0 0 4px rgba(74, 111, 165, 0.1);
        transform: translateY(-2px);
    }

    .form-group input::placeholder {
        color: #a0b4d6;
    }

    /* Checkbox personalizado */
    .checkbox-group {
        display: flex;
        align-items: center;
        gap: 15px;
        margin: 20px 0;
        padding: 15px;
        background: #f0f7ff;
        border-radius: 12px;
        border-left: 4px solid #4a6fa5;
    }

    .checkbox-group input[type="checkbox"] {
        width: 20px;
        height: 20px;
        accent-color: #1e3c72;
    }

    .checkbox-group label {
        margin: 0;
        font-weight: 600;
        color: #1e3c72;
        text-transform: none;
    }

    .checkbox-info {
        font-size: 14px;
        color: #666;
        margin-top: 5px;
        display: block;
    }

    /* Date and Number Inputs */
    .date-input, .number-input {
        position: relative;
    }

    .date-input::after,
    .number-input::after {
        position: absolute;
        right: 20px;
        top: 50%;
        transform: translateY(-50%);
        color: #4a6fa5;
        pointer-events: none;
    }

    .number-input::after {
        content: "#";
    }

    /* Button Groups */
    .button-group {
        display: flex;
        gap: 15px;
        margin-top: 40px;
    }

    .btn-primary {
        flex: 1;
        padding: 18px;
        background: linear-gradient(135deg, #2a5298 0%, #1e3c72 100%);
        color: white;
        border: none;
        border-radius: 12px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        letter-spacing: 1px;
        text-transform: uppercase;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
    }

    .btn-primary:hover {
        background: linear-gradient(135deg, #3a62a8 0%, #2e4c82 100%);
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(42, 82, 152, 0.3);
    }

    .btn-secondary {
        flex: 1;
        padding: 18px;
        background: transparent;
        color: #4a6fa5;
        border: 2px solid #e0e7ff;
        border-radius: 12px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        text-align: center;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
    }

    .btn-secondary:hover {
        background: #f8faff;
        border-color: #4a6fa5;
        transform: translateY(-3px);
    }

    .info-box {
        background: #f8faff;
        border-radius: 12px;
        padding: 25px;
        margin: 30px 0;
        border-left: 4px solid #4a6fa5;
    }

    .info-box h3 {
        color: #1e3c72;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .info-box ul {
        padding-left: 25px;
        color: #666;
    }

    .info-box li {
        margin-bottom: 8px;
        line-height: 1.5;
    }

    .email-info {
        background: #e8f4fd;
        border-radius: 10px;
        padding: 15px;
        margin: 15px 0;
        border-left: 4px solid #2196f3;
        font-size: 14px;
    }

    .email-info strong {
        color: #1976d2;
    }

    .config-info {
        background: #fff3cd;
        border-radius: 10px;
        padding: 15px;
        margin: 15px 0;
        border-left: 4px solid #ffc107;
        font-size: 14px;
    }

    .config-info strong {
        color: #856404;
    }

    @media (max-width: 768px) {
        .header-content {
            flex-direction: column;
            gap: 20px;
            text-align: center;
        }
        
        .form-card {
            padding: 30px 25px;
        }
        
        .button-group {
            flex-direction: column;
        }
        
        .info-box {
            padding: 20px;
        }
    }

    @media (max-width: 480px) {
        .header h1 {
            font-size: 26px;
        }
        
        .form-header h2 {
            font-size: 26px;
        }
        
        .form-group input,
        .form-group select {
            padding: 15px 20px;
        }
    }
  </style>
</head>
<body>
  <!-- Header -->
  <div class="header">
    <div class="header-content">
      <div>
        <h1>BiblioGestor</h1>
        <div class="user-info">
          Usuario: <strong><?php echo htmlspecialchars($_SESSION['usuario']); ?></strong>
          <?php if (!empty($email_usuario)): ?>
            <br><small>Email: <?php echo htmlspecialchars($email_usuario); ?></small>
          <?php endif; ?>
        </div>
      </div>
      <div class="nav-buttons">
        <a href="Bienvenido.php" class="nav-btn">
          <i class="fas fa-home"></i> Inicio
        </a>
        <a href="lista_prestamos.php" class="nav-btn">
          <i class="fas fa-list"></i> Préstamos
        </a>
      </div>
    </div>
  </div>

  <!-- Main Content -->
  <div class="container">
    <div class="form-card">
      <div class="form-header">
        <h2><i class="fas fa-book-medical"></i> Registrar Nuevo Préstamo</h2>
        <p>Completa los datos para registrar un nuevo préstamo de libro</p>
      </div>
      
      <?php echo $mensaje; ?>
      
      <!-- Información de configuración -->
      <?php
      // Verificar estado de la tabla
      $verificar_columna = $conexion->query("SHOW COLUMNS FROM prestamos LIKE 'notificado'");
      if ($verificar_columna->num_rows == 0): ?>
      <div class="config-info">
        <h3><i class="fas fa-exclamation-triangle"></i> Configuración Pendiente</h3>
        <p>Para activar completamente el sistema de notificaciones:</p>
        <ol>
          <li><strong>Ejecuta este comando SQL:</strong></li>
          <pre style="background:#f8f9fa; padding:10px; border-radius:5px; font-size:12px;">
ALTER TABLE prestamos ADD COLUMN notificado TINYINT(1) DEFAULT 0;</pre>
          <li><strong>Configura el script CRON</strong> para ejecución automática diaria</li>
          <li><strong>Verifica config_email.php</strong> con tus credenciales de Gmail</li>
        </ol>
        <p><a href="check_vencimientos.php?ejecutar=1" style="color:#856404; font-weight:bold; text-decoration:underline;">
          <i class="fas fa-play-circle"></i> Probar sistema de notificaciones manualmente
        </a></p>
      </div>
      <?php endif; ?>
      
      <form method="POST" action="">
        <div class="form-group">
          <label for="nombre_libro"><i class="fas fa-book"></i> Nombre del Libro</label>
          <input type="text" id="nombre_libro" name="nombre_libro" required 
                 placeholder="Ingresa el título completo del libro">
        </div>
        
        <div class="form-group">
          <label for="nombre_persona"><i class="fas fa-user"></i> Persona que Recibe el Libro</label>
          <input type="text" id="nombre_persona" name="nombre_persona" required 
                 placeholder="Nombre completo de la persona">
        </div>
        
        <div class="form-group">
          <label for="fecha_prestamo"><i class="fas fa-calendar-alt"></i> Fecha de Préstamo</label>
          <div class="date-input">
            <input type="date" id="fecha_prestamo" name="fecha_prestamo" 
                   value="<?php echo date('Y-m-d'); ?>" required>
          </div>
        </div>
        
        <div class="form-group">
          <label for="dias_prestamo"><i class="fas fa-clock"></i> Días de Préstamo</label>
          <div class="number-input">
            <input type="number" id="dias_prestamo" name="dias_prestamo" 
                   value="7" min="1" max="90" required>
          </div>
          <small style="color: #666; margin-top: 5px; display: block;">
            El libro deberá ser devuelto en <span id="fechaDevolucion"><?php echo date('d/m/Y', strtotime('+7 days')); ?></span>
          </small>
        </div>

        <!-- Sección de Notificaciones por Email -->
        <?php if (!empty($email_usuario)): ?>
        <div class="checkbox-group">
          <input type="checkbox" id="notificacion_email" name="notificacion_email" value="1" <?php echo ($notificacion_email == '1') ? 'checked' : ''; ?>>
          <label for="notificacion_email">
            <i class="fas fa-bell"></i> Recibir recordatorios por correo electrónico
            <span class="checkbox-info">Te enviaremos un correo cuando el préstamo esté próximo a vencer o haya vencido.</span>
          </label>
        </div>
        <div class="email-info">
          <i class="fas fa-info-circle"></i> Las notificaciones se enviarán a: <strong><?php echo htmlspecialchars($email_usuario); ?></strong>
        </div>
        <?php else: ?>
        <div class="email-info" style="background:#fff3cd; border-color:#ffc107;">
          <i class="fas fa-exclamation-triangle"></i> <strong>No tienes un email registrado.</strong> 
          Para recibir notificaciones por correo, actualiza tu perfil con un email válido.
        </div>
        <?php endif; ?>
        
        <div class="info-box">
          <h3><i class="fas fa-info-circle"></i> Información Importante</h3>
          <ul>
            <li>Verifica que los datos sean correctos antes de registrar</li>
            <li>La fecha de devolución se calculará automáticamente</li>
            <li>Puedes registrar la devolución desde la lista de préstamos</li>
            <li>Recibirás recordatorios de préstamos próximos a vencer</li>
            <li>El sistema de notificaciones se ejecuta automáticamente todos los días</li>
          </ul>
        </div>
        
        <div class="button-group">
          <button type="submit" class="btn-primary">
            <i class="fas fa-save"></i> Registrar Préstamo
          </button>
          <a href="lista_prestamos.php" class="btn-secondary">
            <i class="fas fa-times"></i> Cancelar
          </a>
        </div>
      </form>
    </div>
  </div>

  <script>
    // Actualizar fecha de devolución automáticamente
    const fechaPrestamo = document.getElementById('fecha_prestamo');
    const diasPrestamo = document.getElementById('dias_prestamo');
    const fechaDevolucion = document.getElementById('fechaDevolucion');
    
    function actualizarFechaDevolucion() {
      const fecha = new Date(fechaPrestamo.value);
      const dias = parseInt(diasPrestamo.value);
      
      if (!isNaN(fecha.getTime()) && !isNaN(dias)) {
        fecha.setDate(fecha.getDate() + dias);
        const options = { day: '2-digit', month: '2-digit', year: 'numeric' };
        fechaDevolucion.textContent = fecha.toLocaleDateString('es-ES', options);
      }
    }
    
    fechaPrestamo.addEventListener('change', actualizarFechaDevolucion);
    diasPrestamo.addEventListener('input', actualizarFechaDevolucion);
    
    // Inicializar fecha de devolución
    actualizarFechaDevolucion();
    
    // Validación del formulario
    document.querySelector('form').addEventListener('submit', function(e) {
      const libro = document.getElementById('nombre_libro').value.trim();
      const persona = document.getElementById('nombre_persona').value.trim();
      
      if (!libro || !persona) {
        e.preventDefault();
        alert('Por favor complete todos los campos requeridos');
        return false;
      }
      
      return true;
    });

    // Mostrar información sobre notificaciones
    const notificacionCheckbox = document.getElementById('notificacion_email');
    if (notificacionCheckbox) {
      notificacionCheckbox.addEventListener('change', function() {
        if (this.checked) {
          // Verificar si la columna notificado existe
          const configInfo = document.querySelector('.config-info');
          if (configInfo) {
            alert('Nota: Primero debes completar la configuración del sistema de notificaciones (ver instrucciones arriba).');
          } else {
            alert('¡Perfecto! Recibirás notificaciones por correo cuando el préstamo esté próximo a vencer.');
          }
        }
      });
    }
  </script>
  
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</body>
</html>
<?php
$conexion->close();
?>