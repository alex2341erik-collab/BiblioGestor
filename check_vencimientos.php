<?php
session_start();
// Asegúrate de que el nombre del archivo aquí coincida con el que guardaste
require_once 'config_email.php'; 

class VerificadorVencimientos {
    private $conexion;
    private $emailNotifier;
    
    public function __construct() {
        // Conexión a BD con manejo de errores
        $this->conexion = new mysqli("localhost", "root", "", "login", 3306);
        
        if ($this->conexion->connect_error) {
            die("Error de conexión a la base de datos: " . $this->conexion->connect_error);
        }
        
        // Establecer charset para evitar problemas con acentos
        $this->conexion->set_charset("utf8");
        
        $this->emailNotifier = new EmailNotifier();
    }
    
    public function verificarYNotificar() {
        // Buscar préstamos vencidos que no han sido notificados
        $hoy = date('Y-m-d');
        
        // NOTA: Asegúrate de que la columna en tu tabla 'usuarios' se llame 'gmail'
        // Si se llama 'email' o 'correo', cambia 'u.gmail' por el nombre correcto abajo
        $sql = "SELECT p.*, u.nombre, u.gmail 
                FROM prestamos p 
                JOIN usuarios u ON p.usuario_id = u.id 
                WHERE p.estado = 'prestado' 
                AND p.fecha_devolucion_esperada < ? 
                AND p.notificado = 0 
                ORDER BY u.id";
        
        $stmt = $this->conexion->prepare($sql);
        if (!$stmt) {
            echo "Error en la consulta SQL: " . $this->conexion->error;
            return 0;
        }
        
        $stmt->bind_param("s", $hoy);
        $stmt->execute();
        $resultado = $stmt->get_result();
        
        $prestamos_por_usuario = [];
        
        // Agrupar préstamos por usuario
        while ($prestamo = $resultado->fetch_assoc()) {
            $usuario_id = $prestamo['usuario_id'];
            
            // Validación extra para asegurar que el usuario tenga correo
            if (empty($prestamo['gmail'])) {
                echo "Advertencia: El usuario " . $prestamo['nombre'] . " tiene préstamos vencidos pero no tiene correo registrado.<br>";
                continue;
            }

            if (!isset($prestamos_por_usuario[$usuario_id])) {
                $prestamos_por_usuario[$usuario_id] = [
                    'usuario' => $prestamo['nombre'],
                    'email' => $prestamo['gmail'], // Asegúrate que coincida con tu BD
                    'prestamos' => []
                ];
            }
            $prestamos_por_usuario[$usuario_id]['prestamos'][] = $prestamo;
        }
        
        $stmt->close();
        
        $emails_enviados = 0;

        if (count($prestamos_por_usuario) == 0) {
            // Mensaje para depuración manual
            if (isset($_GET['ejecutar'])) {
                echo "No se encontraron préstamos vencidos sin notificar hoy ($hoy).<br>";
            }
        }

        // Enviar notificaciones y marcar como notificados
        foreach ($prestamos_por_usuario as $usuario_id => $datos_usuario) {
            echo "Intentando enviar correo a: " . $datos_usuario['email'] . "... ";
            
            if ($this->enviarNotificacion($datos_usuario)) {
                $this->marcarComoNotificado($usuario_id);
                echo "<span style='color:green'>ENVIADO</span><br>";
                $emails_enviados++;
            } else {
                echo "<span style='color:red'>FALLÓ</span><br>";
            }
        }
        
        return $emails_enviados;
    }
    
    private function enviarNotificacion($datos_usuario) {
        return $this->emailNotifier->enviarNotificacionVencimiento(
            $datos_usuario['email'],
            $datos_usuario['usuario'],
            $datos_usuario['prestamos']
        );
    }
    
    private function marcarComoNotificado($usuario_id) {
        // Actualizamos solo los que están vencidos hoy o antes
        $sql = "UPDATE prestamos 
                SET notificado = 1 
                WHERE usuario_id = ? 
                AND estado = 'prestado' 
                AND fecha_devolucion_esperada < CURDATE()";
        
        $stmt = $this->conexion->prepare($sql);
        $stmt->bind_param("i", $usuario_id);
        $stmt->execute();
        $stmt->close();
    }
    
    public function __destruct() {
        if ($this->conexion) {
            $this->conexion->close();
        }
    }
}

// Ejecutar verificación manualmente (vía navegador o consola)
if (php_sapi_name() === 'cli' || isset($_GET['ejecutar'])) {
    $verificador = new VerificadorVencimientos();
    $notificaciones_enviadas = $verificador->verificarYNotificar();
    
    if (php_sapi_name() === 'cli') {
        echo "Notificaciones enviadas: " . $notificaciones_enviadas . "\n";
    } else {
        echo "<hr><strong>Proceso finalizado. Total correos enviados: $notificaciones_enviadas</strong>";
    }
}
?>