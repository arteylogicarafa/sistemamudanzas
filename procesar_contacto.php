<?php
// Activar reporte de errores para depuración
error_reporting(E_ALL);
ini_set('display_errors', 1);

// procesar_contacto.php - Versión con PHPMailer oficial para Banahosting
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Cargar PHPMailer
require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

// Cargar configuración SMTP
$config = require 'config_smtp.php';

// Validar que sea una petición POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Obtener y limpiar datos del formulario
    $nombre = isset($_POST['nombre']) ? strip_tags(trim($_POST['nombre'])) : '';
    $email = isset($_POST['email']) ? filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL) : '';
    
    // Validar campos obligatorios
    $errores = [];
    
    if (empty($nombre)) {
        $errores[] = "El nombre es obligatorio.";
    }
    
    if (empty($email)) {
        $errores[] = "El email es obligatorio.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errores[] = "El formato del email no es válido.";
    }
    
    // Si no hay errores, enviar el email
    if (empty($errores)) {
        
        try {
            // Crear instancia de PHPMailer
            $mail = new PHPMailer(true);
            
            // Configuración del servidor SMTP
            $mail->isSMTP();
            $mail->Host = $config['host'];
            $mail->SMTPAuth = true;
            $mail->Username = $config['username'];
            $mail->Password = $config['password'];
            $mail->SMTPSecure = $config['encryption'];
            $mail->Port = $config['port'];
            $mail->CharSet = 'UTF-8';
            $mail->SMTPDebug = 0;
            
            // Configuración del email
            $mail->setFrom($config['from_email'], $config['from_name']);
            $mail->addAddress($config['email_destino']);
            
            $mail->Subject = 'Nuevo contacto desde la web';
            
            // Contenido del email
            $contenido = "Has recibido un nuevo contacto desde la web.\n\n";
            $contenido .= "DATOS DEL CONTACTO:\n";
            $contenido .= "==================\n\n";
            $contenido .= "Nombre: " . $nombre . "\n";
            $contenido .= "Email: " . $email . "\n\n";
            $contenido .= "==================\n";
            $contenido .= "Este mensaje fue enviado desde el formulario de contacto de portesymudanzassaura.com\n";
            $contenido .= "Fecha: " . date('d/m/Y H:i:s') . "\n";
            
            $mail->Body = $contenido;
            
            // Enviar el email
            $mail->send();
            
            // REDIRIGIR A GRACIAS.HTML
            header('Location: gracias.html');
            exit();
            
        } catch (Exception $e) {
            // Error al enviar email - volver a index con mensaje de error
            session_start();
            $_SESSION['mensaje_contacto'] = 'Error al enviar el mensaje: ' . $mail->ErrorInfo;
            $_SESSION['tipo_mensaje'] = 'error';
            header('Location: index.html#contacto');
            exit();
        }
        
    } else {
        // Errores de validación - volver a index
        session_start();
        $_SESSION['mensaje_contacto'] = implode('<br>', $errores);
        $_SESSION['tipo_mensaje'] = 'error';
        header('Location: index.html#contacto');
        exit();
    }
    
} else {
    // No es POST - volver al inicio
    header('Location: index.html');
    exit();
}
?>