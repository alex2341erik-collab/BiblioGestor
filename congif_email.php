<?php
// config_email.php
// Configuración para enviar correos usando PHPMailer

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

class EmailNotifier {
    private $mail;
    private $smtp_host = 'smtp.gmail.com';
    private $smtp_port = 587;
    private $smtp_secure = 'tls';
    private $smtp_auth = true;
    
    // Credenciales de Gmail
    private $username = 'novaescuela74@gmail.com'; 
    private $password = 'xqsp bfil wnhv flex'; // Tu contraseña de aplicación
    
    public function __construct() {
        // Pasar true habilita las excepciones para capturar errores
        $this->mail = new PHPMailer(true);
        $this->configure();
    }
    
    private function configure() {
        try {
            // Configuración del Servidor
            // Descomenta la siguiente línea si quieres ver el log detallado en pantalla:
            // $this->mail->SMTPDebug = SMTP::DEBUG_SERVER; 
            
            $this->mail->isSMTP();
            $this->mail->Host       = $this->smtp_host;
            $this->mail->SMTPAuth   = $this->smtp_auth;
            $this->mail->Username   = $this->username;
            $this->mail->Password   = $this->password;
            $this->mail->SMTPSecure = $this->smtp_secure;
            $this->mail->Port       = $this->smtp_port;
            $this->mail->CharSet    = 'UTF-8'; // Para acentos y ñ
            
            // CORRECCIÓN IMPORTANTE: El remitente debe ser el mismo que el Username
            $this->mail->setFrom($this->username, 'BiblioGestor');
            $this->mail->isHTML(true);
            
        } catch (Exception $e) {
            echo "Error en configuración de correo: {$this->mail->ErrorInfo}";
        }
    }
    
    public function enviarNotificacionVencimiento($destinatario, $nombre_usuario, $prestamos_vencidos) {
        try {
            // Limpiar destinatarios anteriores por si acaso se reusa la instancia
            $this->mail->clearAddresses();
            
            $this->mail->addAddress($destinatario);
            $this->mail->Subject = 'Notificación de Préstamos Vencidos - BiblioGestor';
            
            // Crear contenido del correo
            $html = $this->crearContenidoCorreo($nombre_usuario, $prestamos_vencidos);
            $this->mail->Body = $html;
            $this->mail->AltBody = $this->crearContenidoTexto($nombre_usuario, $prestamos_vencidos);
            
            $this->mail->send();
            return true;
            
        } catch (Exception $e) {
            // Esto mostrará el error en pantalla si lo ejecutas manualmente
            echo "Error enviando a $destinatario: " . $this->mail->ErrorInfo . "<br>";
            return false;
        }
    }
    
    private function crearContenidoCorreo($nombre_usuario, $prestamos_vencidos) {
        $html = '
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background-color: #004080; color: white; padding: 20px; text-align: center; }
                .content { background-color: #f9f9f9; padding: 20px; border-radius: 5px; }
                .book-list { margin: 20px 0; }
                .book-item { background: white; padding: 15px; margin: 10px 0; border-left: 4px solid #004080; }
                .footer { margin-top: 20px; padding-top: 20px; border-top: 1px solid #ddd; font-size: 12px; color: #666; }
                .urgent { color: #d32f2f; font-weight: bold; }
            </style>
        </head>
        <body>
            <div class="container">
                <div class="header">
                    <h1> BiblioGestor</h1>
                    <h2>Notificación de Préstamos Vencidos</h2>
                </div>
                
                <div class="content">
                    <p>Hola <strong>' . htmlspecialchars($nombre_usuario) . '</strong>,</p>
                    <p>Tienes <span class="urgent">' . count($prestamos_vencidos) . '</span> préstamo(s) que ha(n) vencido su fecha de entrega:</p>
                    
                    <div class="book-list">';
        
        foreach ($prestamos_vencidos as $prestamo) {
            $fecha_vencimiento = date('d/m/Y', strtotime($prestamo['fecha_devolucion_esperada']));
            $dias_retraso = floor((time() - strtotime($prestamo['fecha_devolucion_esperada'])) / (60 * 60 * 24));
            
            $html .= '
                    <div class="book-item">
                        <h3>' . htmlspecialchars($prestamo['nombre_libro']) . '</h3>
                        <p><strong>Prestado a:</strong> ' . htmlspecialchars($prestamo['nombre_persona']) . '</p>
                        <p><strong>Fecha de vencimiento:</strong> ' . $fecha_vencimiento . '</p>
                        <p class="urgent"><strong>Días de retraso:</strong> ' . $dias_retraso . ' días</p>
                        <p><strong>Fecha de préstamo:</strong> ' . date('d/m/Y', strtotime($prestamo['fecha_prestamo'])) . '</p>
                    </div>';
        }
        
        $html .= '
                    </div>
                    
                    <p>Por favor, regulariza la situación lo antes posible.</p>
                    <p>Accede a tu cuenta para más detalles: <a href="http://tu-dominio.com/Bienvenido.php">BiblioGestor</a></p>
                </div>
                
                <div class="footer">
                    <p>Este es un mensaje automático de BiblioGestor. Por favor, no respondas a este correo.</p>
                    <p>© ' . date('Y') . ' BiblioGestor - Sistema de Gestión de Préstamos de Libros</p>
                </div>
            </div>
        </body>
        </html>';
        
        return $html;
    }
    
    private function crearContenidoTexto($nombre_usuario, $prestamos_vencidos) {
        $texto = "Notificación de BiblioGestor\n\n";
        $texto .= "Hola " . $nombre_usuario . ",\n\n";
        $texto .= "Tienes " . count($prestamos_vencidos) . " préstamo(s) vencido(s):\n\n";
        
        foreach ($prestamos_vencidos as $prestamo) {
            $fecha_vencimiento = date('d/m/Y', strtotime($prestamo['fecha_devolucion_esperada']));
            $texto .= "- Libro: " . $prestamo['nombre_libro'] . "\n";
            $texto .= "  Prestado a: " . $prestamo['nombre_persona'] . "\n";
            $texto .= "  Vencimiento: " . $fecha_vencimiento . "\n\n";
        }
        
        $texto .= "Por favor, regulariza la situación lo antes posible.\n";
        $texto .= "Accede a tu cuenta para más detalles.\n\n";
        $texto .= "Este es un mensaje automático. No respondas a este correo.";
        
        return $texto;
    }
}
?>