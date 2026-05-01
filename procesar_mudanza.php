<?php
// procesar_mudanza.php - Versión con PHPMailer oficial para Banahosting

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
    $telefono = isset($_POST['telefono']) ? strip_tags(trim($_POST['telefono'])) : '';
    $origen = isset($_POST['origen']) ? strip_tags(trim($_POST['origen'])) : '';
    $destino = isset($_POST['destino']) ? strip_tags(trim($_POST['destino'])) : '';
    $fecha = isset($_POST['fecha']) ? strip_tags(trim($_POST['fecha'])) : '';
    $tipo_vivienda = isset($_POST['tipo_vivienda']) ? strip_tags(trim($_POST['tipo_vivienda'])) : '';
    $comentarios = isset($_POST['comentarios']) ? strip_tags(trim($_POST['comentarios'])) : '';
    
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
    
    if (empty($telefono)) {
        $errores[] = "El teléfono es obligatorio.";
    }
    
    if (empty($origen)) {
        $errores[] = "La dirección de origen es obligatoria.";
    }
    
    if (empty($destino)) {
        $errores[] = "La dirección de destino es obligatoria.";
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
            
            $mail->Subject = 'Nueva solicitud de presupuesto de mudanza';
            
            // Construir el mensaje del email
            $contenido = "Has recibido una nueva solicitud de presupuesto de mudanza.\n\n";
            $contenido .= "DATOS DEL CLIENTE:\n";
            $contenido .= "==================\n\n";
            $contenido .= "Nombre: " . $nombre . "\n";
            $contenido .= "Email: " . $email . "\n";
            $contenido .= "Teléfono: " . $telefono . "\n\n";
            
            $contenido .= "DETALLES DE LA MUDANZA:\n";
            $contenido .= "==================\n\n";
            $contenido .= "Dirección de Origen: " . $origen . "\n";
            $contenido .= "Dirección de Destino: " . $destino . "\n";
            
            if (!empty($fecha)) {
                $contenido .= "Fecha deseada: " . $fecha . "\n";
            }
            
            if (!empty($tipo_vivienda)) {
                $contenido .= "Tipo de vivienda: " . $tipo_vivienda . "\n";
            }
            
            if (!empty($comentarios)) {
                $contenido .= "\nCOMENTARIOS ADICIONALES:\n";
                $contenido .= "==================\n\n";
                $contenido .= $comentarios . "\n";
            }
            
            $contenido .= "\n==================\n";
            $contenido .= "Este mensaje fue enviado desde el formulario de presupuesto de portesymudanzassaura.com\n";
            $contenido .= "Fecha de solicitud: " . date('d/m/Y H:i:s') . "\n";
            
            $mail->Body = $contenido;
            
            // Enviar el email
            $mail->send();
            
            // REDIRIGIR A GRACIAS.HTML
            header('Location: gracias.html');
            exit();
            
        } catch (Exception $e) {
            // Error al enviar email - volver a index con mensaje de error
            session_start();
            $_SESSION['mensaje_mudanza'] = 'Error al enviar el mensaje: ' . $mail->ErrorInfo;
            $_SESSION['tipo_mensaje'] = 'error';
            header('Location: index.html#contacto');
            exit();
        }
        
    } else {
        // Errores de validación - volver a index
        session_start();
        $_SESSION['mensaje_mudanza'] = implode('<br>', $errores);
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