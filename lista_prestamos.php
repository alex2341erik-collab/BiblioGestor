<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: index.html");
    exit;
}

if (!isset($_SESSION['id_usuario'])) {
    header("Location: index.html");
    exit;
}

$conexion = new mysqli("localhost", "root", "", "login", 3306);
$usuario_id = $_SESSION['id_usuario'];
$estado_filtro = $_GET['estado'] ?? '';

// Construir consulta con filtro
if ($estado_filtro && in_array($estado_filtro, ['prestado', 'devuelto'])) {
    $sql_prestamos = "SELECT * FROM prestamos WHERE usuario_id = ? AND estado = ? ORDER BY fecha_prestamo DESC, id DESC";
    $stmt_prestamos = $conexion->prepare($sql_prestamos);
    $stmt_prestamos->bind_param("is", $usuario_id, $estado_filtro);
} else {
    $sql_prestamos = "SELECT * FROM prestamos WHERE usuario_id = ? ORDER BY fecha_prestamo DESC, id DESC";
    $stmt_prestamos = $conexion->prepare($sql_prestamos);
    $stmt_prestamos->bind_param("i", $usuario_id);
}

$stmt_prestamos->execute();
$prestamos = $stmt_prestamos->get_result();

// Procesar devolución
if (isset($_GET['devolver']) && is_numeric($_GET['devolver'])) {
    $prestamo_id = $_GET['devolver'];
    
    $sql_verificar = "SELECT * FROM prestamos WHERE id = ? AND usuario_id = ?";
    $stmt_verificar = $conexion->prepare($sql_verificar);
    $stmt_verificar->bind_param("ii", $prestamo_id, $usuario_id);
    $stmt_verificar->execute();
    $resultado_verificar = $stmt_verificar->get_result();
    
    if ($resultado_verificar->num_rows > 0) {
        $sql_devolver = "UPDATE prestamos SET estado = 'devuelto', fecha_devolucion = CURDATE() WHERE id = ?";
        $stmt_devolver = $conexion->prepare($sql_devolver);
        $stmt_devolver->bind_param("i", $prestamo_id);
        $stmt_devolver->execute();
        $stmt_devolver->close();
        
        header("Location: lista_prestamos.php?mensaje=devolucion_ok");
        exit;
    }
    $stmt_verificar->close();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Mis Préstamos - BiblioGestor</title>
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
        max-width: 1200px;
        margin: 40px auto;
        padding: 0 20px;
    }

    /* Stats Cards */
    .stats-cards {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-bottom: 40px;
    }

    .stat-card {
        background: rgba(255, 255, 255, 0.9);
        border-radius: 15px;
        padding: 25px;
        text-align: center;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.2);
        transition: transform 0.3s ease;
        backdrop-filter: blur(10px);
    }

    .stat-card:hover {
        transform: translateY(-5px);
    }

    .stat-number {
        font-size: 42px;
        font-weight: 700;
        color: #1e3c72;
        margin: 10px 0;
    }

    .stat-label {
        font-size: 14px;
        color: #4a6fa5;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    /* Main Card */
    .main-card {
        background: rgba(255, 255, 255, 0.95);
        border-radius: 20px;
        padding: 40px;
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
        flex-wrap: wrap;
        gap: 20px;
    }

    .card-header h2 {
        color: #1e3c72;
        font-size: 28px;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 15px;
    }

    /* Filters */
    .filters {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .filter-btn {
        padding: 10px 25px;
        background: #f8faff;
        color: #4a6fa5;
        border: 2px solid #e0e7ff;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .filter-btn:hover {
        background: #e0e7ff;
        transform: translateY(-2px);
    }

    .filter-btn.active {
        background: #1e3c72;
        color: white;
        border-color: #1e3c72;
    }

    /* Success Message */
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

    /* Table */
    .table-container {
        overflow-x: auto;
        border-radius: 12px;
        border: 1px solid #e0e7ff;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        min-width: 800px;
    }

    thead {
        background: linear-gradient(135deg, #1e3c72, #2a5298);
    }

    th {
        padding: 18px 20px;
        text-align: left;
        color: white;
        font-weight: 600;
        font-size: 14px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    tbody tr {
        border-bottom: 1px solid #e0e7ff;
        transition: background 0.3s ease;
    }

    tbody tr:hover {
        background: #f8faff;
    }

    td {
        padding: 18px 20px;
        color: #333;
    }

    /* Status Badges */
    .status-badge {
        padding: 8px 16px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        display: inline-block;
    }

    .status-prestado {
        background: #ffeaa7;
        color: #e17055;
    }

    .status-devuelto {
        background: #a3e4d7;
        color: #1d8348;
    }

    /* Action Buttons */
    .action-buttons {
        display: flex;
        gap: 10px;
    }

    .action-btn {
        padding: 8px 16px;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        border: none;
        cursor: pointer;
    }

    .action-btn.devuelto {
        background: #27ae60;
        color: white;
    }

    .action-btn.prestado {
        background: #e74c3c;
        color: white;
    }

    .action-btn.prestado:hover {
        background: #c0392b;
        transform: translateY(-2px);
    }

    .action-btn.devuelto {
        background: #95a5a6;
        color: white;
        cursor: default;
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 60px 20px;
    }

    .empty-state i {
        font-size: 80px;
        color: #e0e7ff;
        margin-bottom: 20px;
    }

    .empty-state h3 {
        color: #4a6fa5;
        font-size: 24px;
        margin-bottom: 10px;
    }

    .empty-state p {
        color: #666;
        margin-bottom: 30px;
        max-width: 500px;
        margin-left: auto;
        margin-right: auto;
    }

    .btn-primary {
        display: inline-block;
        padding: 15px 30px;
        background: linear-gradient(135deg, #2a5298 0%, #1e3c72 100%);
        color: white;
        border: none;
        border-radius: 10px;
        font-size: 16px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .btn-primary:hover {
        background: linear-gradient(135deg, #3a62a8 0%, #2e4c82 100%);
        transform: translateY(-2px);
        box-shadow: 0 7px 20px rgba(42, 82, 152, 0.3);
    }

    /* Footer Actions */
    .footer-actions {
        display: flex;
        justify-content: center;
        gap: 20px;
        margin-top: 40px;
        padding-top: 30px;
        border-top: 1px solid #e0e7ff;
    }

    @media (max-width: 768px) {
        .header-content {
            flex-direction: column;
            gap: 20px;
            text-align: center;
        }
        
        .card-header {
            flex-direction: column;
            align-items: stretch;
        }
        
        .filters {
            justify-content: center;
        }
        
        .main-card {
            padding: 30px 20px;
        }
        
        th, td {
            padding: 15px;
        }
        
        .footer-actions {
            flex-direction: column;
        }
        
        .action-buttons {
            flex-direction: column;
        }
    }

    @media (max-width: 480px) {
        .header h1 {
            font-size: 26px;
        }
        
        .card-header h2 {
            font-size: 22px;
        }
        
        .stats-cards {
            grid-template-columns: 1fr;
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
        </div>
      </div>
      <div class="nav-buttons">
        <a href="Bienvenido.php" class="nav-btn">
          <i class="fas fa-home"></i> Inicio
        </a>
        <a href="prestamos.php" class="nav-btn">
          <i class="fas fa-plus"></i> Nuevo
        </a>
      </div>
    </div>
  </div>

  <!-- Main Content -->
  <div class="container">
    <?php 
    // Obtener estadísticas
    $sql_stats = "SELECT 
        COUNT(CASE WHEN estado = 'prestado' THEN 1 END) as activos,
        COUNT(CASE WHEN estado = 'devuelto' THEN 1 END) as devueltos,
        COUNT(*) as total
        FROM prestamos WHERE usuario_id = ?";
    $stmt_stats = $conexion->prepare($sql_stats);
    $stmt_stats->bind_param("i", $usuario_id);
    $stmt_stats->execute();
    $result_stats = $stmt_stats->get_result();
    $stats = $result_stats->fetch_assoc();
    $stmt_stats->close();
    ?>
    
    <!-- Stats Cards -->
    <div class="stats-cards">
      <div class="stat-card">
        <div class="stat-number"><?php echo $stats['total'] ?? 0; ?></div>
        <div class="stat-label">Total Préstamos</div>
      </div>
      <div class="stat-card">
        <div class="stat-number"><?php echo $stats['activos'] ?? 0; ?></div>
        <div class="stat-label">Activos</div>
      </div>
      <div class="stat-card">
        <div class="stat-number"><?php echo $stats['devueltos'] ?? 0; ?></div>
        <div class="stat-label">Devueltos</div>
      </div>
    </div>

    <!-- Main Card -->
    <div class="main-card">
      <!-- Card Header -->
      <div class="card-header">
        <h2><i class="fas fa-book"></i> Mis Préstamos de Libros</h2>
        <div class="filters">
          <a href="lista_prestamos.php" class="filter-btn <?php echo !isset($_GET['estado']) ? 'active' : ''; ?>">
            Todos (<?php echo $stats['total'] ?? 0; ?>)
          </a>
          <a href="lista_prestamos.php?estado=prestado" class="filter-btn <?php echo isset($_GET['estado']) && $_GET['estado'] == 'prestado' ? 'active' : ''; ?>">
            Prestados (<?php echo $stats['activos'] ?? 0; ?>)
          </a>
          <a href="lista_prestamos.php?estado=devuelto" class="filter-btn <?php echo isset($_GET['estado']) && $_GET['estado'] == 'devuelto' ? 'active' : ''; ?>">
            Devueltos (<?php echo $stats['devueltos'] ?? 0; ?>)
          </a>
        </div>
      </div>

      <!-- Success Message -->
      <?php if (isset($_GET['mensaje']) && $_GET['mensaje'] == 'devolucion_ok'): ?>
        <div class="success-message">
          <i class="fas fa-check-circle"></i> 
          <div>
            <strong>¡Libro marcado como devuelto!</strong>
            <p>El préstamo ha sido actualizado correctamente.</p>
          </div>
        </div>
      <?php endif; ?>

      <!-- Table -->
      <div class="table-container">
        <?php if ($prestamos->num_rows > 0): ?>
          <table>
            <thead>
              <tr>
                <th>Libro</th>
                <th>Prestado a</th>
                <th>Fecha Préstamo</th>
                <th>Fecha Devolución</th>
                <th>Estado</th>
                <th>Acciones</th>
              </tr>
            </thead>
            <tbody>
              <?php while($prestamo = $prestamos->fetch_assoc()): ?>
              <tr>
                <td>
                  <strong><?php echo htmlspecialchars($prestamo['nombre_libro']); ?></strong>
                </td>
                <td><?php echo htmlspecialchars($prestamo['nombre_persona']); ?></td>
                <td><?php echo date('d/m/Y', strtotime($prestamo['fecha_prestamo'])); ?></td>
                <td>
                  <?php 
                    if ($prestamo['fecha_devolucion']) {
                      echo '<span class="text-success">' . date('d/m/Y', strtotime($prestamo['fecha_devolucion'])) . '</span>';
                    } elseif ($prestamo['fecha_devolucion_esperada']) {
                      $fecha_esperada = strtotime($prestamo['fecha_devolucion_esperada']);
                      $hoy = time();
                      $dias_restantes = floor(($fecha_esperada - $hoy) / (60 * 60 * 24));
                      
                      if ($dias_restantes < 0) {
                        echo '<span class="text-danger">' . date('d/m/Y', $fecha_esperada) . ' <small>(Vencido)</small></span>';
                      } elseif ($dias_restantes <= 3) {
                        echo '<span class="text-warning">' . date('d/m/Y', $fecha_esperada) . ' <small>(Próximo)</small></span>';
                      } else {
                        echo date('d/m/Y', $fecha_esperada) . ' <small>(esperada)</small>';
                      }
                    } else {
                      echo '-';
                    }
                  ?>
                </td>
                <td>
                  <span class="status-badge status-<?php echo $prestamo['estado']; ?>">
                    <?php echo ucfirst($prestamo['estado']); ?>
                  </span>
                </td>
                <td>
                  <div class="action-buttons">
                    <?php if ($prestamo['estado'] == 'prestado'): ?>
                      <a href="lista_prestamos.php?devolver=<?php echo $prestamo['id']; ?>" 
                         class="action-btn prestado"
                         onclick="return confirm('¿Marcar \'<?php echo htmlspecialchars($prestamo['nombre_libro']); ?>\' como devuelto?')">
                        <i class="fas fa-check"></i> Marcar Devuelto
                      </a>
                    <?php else: ?>
                      <span class="action-btn devuelto">
                        <i class="fas fa-check"></i> Devuelto
                      </span>
                    <?php endif; ?>
                  </div>
                </td>
              </tr>
              <?php endwhile; ?>
            </tbody>
          </table>
        <?php else: ?>
          <!-- Empty State -->
          <div class="empty-state">
            <i class="fas fa-book-open"></i>
            <h3>No hay préstamos registrados</h3>
            <p>Comienza registrando tu primer préstamo de libro para llevar el control de tu biblioteca personal.</p>
            <a href="prestamos.php" class="btn-primary">
              <i class="fas fa-plus"></i> Registrar Primer Préstamo
            </a>
          </div>
        <?php endif; ?>
      </div>

      <!-- Footer Actions -->
      <div class="footer-actions">
        <a href="Bienvenido.php" class="btn-primary">
          <i class="fas fa-arrow-left"></i> Volver al Inicio
        </a>
        <a href="prestamos.php" class="btn-primary">
          <i class="fas fa-plus"></i> Nuevo Préstamo
        </a>
      </div>
    </div>
  </div>

  <script>
    // Confirmación para marcar como devuelto
    document.querySelectorAll('.action-btn.prestado').forEach(btn => {
      btn.addEventListener('click', function(e) {
        const libro = this.closest('tr').querySelector('td:first-child strong').textContent;
        if (!confirm(`¿Estás seguro de marcar "${libro}" como devuelto?`)) {
          e.preventDefault();
        }
      });
    });
    
    // Tooltips para fechas vencidas
    document.querySelectorAll('.text-danger, .text-warning').forEach(element => {
      const text = element.textContent;
      if (text.includes('Vencido')) {
        element.title = 'Este préstamo está vencido. Por favor, contacta a la persona.';
      } else if (text.includes('Próximo')) {
        element.title = 'Este préstamo vence pronto. Recuerda seguir el préstamo.';
      }
    });
  </script>
  
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</body>
</html>
<?php
$stmt_prestamos->close();
$conexion->close();
?>