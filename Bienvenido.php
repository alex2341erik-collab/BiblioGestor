<?php
// Bienvenido.php
require_once 'config.php';

if (!isset($_SESSION['usuario'])) {
    header("Location: index.html");
    exit;
}

$conexion = conectarDB();
$usuario_id = $_SESSION['id_usuario'];

// Obtener estadísticas
$sql = "SELECT 
        COUNT(CASE WHEN estado = 'prestado' THEN 1 END) as activos,
        COUNT(CASE WHEN estado = 'devuelto' THEN 1 END) as devueltos,
        COUNT(*) as total
        FROM prestamos WHERE usuario_id = ?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$resultado = $stmt->get_result();
$estadisticas = $resultado->fetch_assoc();
$stmt->close();
$conexion->close();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Principal - BiblioGestor</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #e4edf5 100%);
            min-height: 100vh;
            color: #333;
        }

        /* Header */
        .header {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            color: white;
            padding: 30px 0;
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
        }

        .header h1 {
            font-size: 42px;
            font-weight: 700;
            margin-bottom: 10px;
            letter-spacing: 1px;
        }

        .user-info {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 20px;
        }

        .user-details {
            font-size: 18px;
            opacity: 0.9;
        }

        .user-details strong {
            color: #a0b4d6;
        }

        .logout-btn {
            padding: 10px 25px;
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .logout-btn:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: translateY(-2px);
        }

        /* Main Content */
        .container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }

        /* Welcome Card */
        .welcome-card {
            background: white;
            border-radius: 20px;
            padding: 40px;
            margin-bottom: 40px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            border: 1px solid #e8f0fe;
            text-align: center;
        }

        .welcome-card h2 {
            color: #1e3c72;
            font-size: 32px;
            margin-bottom: 15px;
        }

        .welcome-card p {
            color: #666;
            font-size: 18px;
            line-height: 1.6;
            max-width: 800px;
            margin: 0 auto;
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            text-align: center;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.06);
            border: 1px solid #e8f0fe;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
        }

        .stat-card.blue {
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            color: white;
        }

        .stat-card.green {
            background: linear-gradient(135deg, #2ecc71, #27ae60);
            color: white;
        }

        .stat-card.orange {
            background: linear-gradient(135deg, #e67e22, #d35400);
            color: white;
        }

        .stat-icon {
            font-size: 40px;
            margin-bottom: 15px;
        }

        .stat-number {
            font-size: 48px;
            font-weight: 700;
            margin: 10px 0;
        }

        .stat-label {
            font-size: 16px;
            opacity: 0.9;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* Quick Actions */
        .quick-actions {
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            border: 1px solid #e8f0fe;
        }

        .quick-actions h2 {
            color: #1e3c72;
            font-size: 28px;
            margin-bottom: 30px;
            text-align: center;
        }

        .actions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }

        .action-btn {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 30px 20px;
            background: #f8faff;
            border: 2px solid #e0e7ff;
            border-radius: 15px;
            text-decoration: none;
            color: #1e3c72;
            transition: all 0.3s ease;
        }

        .action-btn:hover {
            background: #1e3c72;
            color: white;
            border-color: #1e3c72;
            transform: translateY(-3px);
        }

        .action-icon {
            font-size: 40px;
            margin-bottom: 15px;
        }

        .action-label {
            font-size: 16px;
            font-weight: 600;
            text-align: center;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .header h1 {
                font-size: 32px;
            }
            
            .user-info {
                flex-direction: column;
                text-align: center;
                gap: 15px;
            }
            
            .welcome-card {
                padding: 30px 20px;
            }
            
            .stat-card {
                padding: 25px 15px;
            }
            
            .stat-number {
                font-size: 36px;
            }
            
            .actions-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <!-- Header -->
    <div class="header">
        <div class="header-content">
            <h1>BiblioGestor</h1>
            <div class="user-info">
                <div class="user-details">
                    Bienvenido, <strong><?php echo htmlspecialchars($_SESSION['usuario']); ?></strong>
                    <br>
                    <small><?php echo htmlspecialchars($_SESSION['email']); ?></small>
                </div>
                <a href="cerrar_sesion.php" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
                </a>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container">
        <!-- Welcome Message -->
        <div class="welcome-card">
            <h2>¡Bienvenido al Sistema de Gestión de Biblioteca!</h2>
            <p>Gestiona tus préstamos de libros de manera fácil y eficiente. Desde aquí podrás registrar nuevos préstamos, ver el historial y mantener control total sobre tu biblioteca personal.</p>
        </div>

        <!-- Statistics -->
        <div class="stats-grid">
            <div class="stat-card blue">
                <div class="stat-icon">
                    <i class="fas fa-book-open"></i>
                </div>
                <div class="stat-number"><?php echo $estadisticas['activos'] ?? 0; ?></div>
                <div class="stat-label">Préstamos Activos</div>
            </div>
            
            <div class="stat-card green">
                <div class="stat-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stat-number"><?php echo $estadisticas['devueltos'] ?? 0; ?></div>
                <div class="stat-label">Libros Devueltos</div>
            </div>
            
            <div class="stat-card orange">
                <div class="stat-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <div class="stat-number"><?php echo $estadisticas['total'] ?? 0; ?></div>
                <div class="stat-label">Total Préstamos</div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="quick-actions">
            <h2>Acciones Rápidas</h2>
            <div class="actions-grid">
                <a href="prestamos.php" class="action-btn">
                    <div class="action-icon">
                        <i class="fas fa-plus-circle"></i>
                    </div>
                    <div class="action-label">Nuevo Préstamo</div>
                </a>
                
                <a href="lista_prestamos.php" class="action-btn">
                    <div class="action-icon">
                        <i class="fas fa-list"></i>
                    </div>
                    <div class="action-label">Ver Préstamos</div>
                </a>
                
                <a href="lista_prestamos.php?estado=prestado" class="action-btn">
                    <div class="action-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="action-label">Pendientes</div>
                </a>
                
                <a href="cerrar_sesion.php" class="action-btn">
                    <div class="action-icon">
                        <i class="fas fa-sign-out-alt"></i>
                    </div>
                    <div class="action-label">Salir</div>
                </a>
            </div>
        </div>
    </div>

    <script>
        // Efecto de animación suave al cargar
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.stat-card, .action-btn');
            cards.forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                
                setTimeout(() => {
                    card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, 100 * index);
            });
        });
    </script>
</body>
</html>