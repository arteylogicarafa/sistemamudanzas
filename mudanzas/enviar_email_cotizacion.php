<?php
// enviar_email_cotizacion.php - VERSIÓN CON PHPMAILER

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Cargar PHPMailer (ajusta la ruta según tu instalación)
// Si instalaste con Composer: require 'vendor/autoload.php';
// Si descargaste manualmente: require 'PHPMailer/src/Exception.php'; etc.

// Intentar cargar PHPMailer
$phpmailer_disponible = false;

if (file_exists(__DIR__ . '/vendor/autoload.php')) {
    require __DIR__ . '/vendor/autoload.php';
    $phpmailer_disponible = true;
} elseif (file_exists(__DIR__ . '/PHPMailer/src/PHPMailer.php')) {
    require __DIR__ . '/PHPMailer/src/Exception.php';
    require __DIR__ . '/PHPMailer/src/PHPMailer.php';
    require __DIR__ . '/PHPMailer/src/SMTP.php';
    $phpmailer_disponible = true;
}

/**
 * Envía correo de confirmación de cotización
 */
function enviarEmailCotizacion($datos_cotizacion, $datos_cliente, $items = []) {
    global $phpmailer_disponible;
    
    // Email de destino de la empresa
    $email_empresa = "info@portesymudanzassaura.com";
    $nombre_empresa = "Portes y Mudanzas Saura";
    
    // Extraer datos
    $referencia = $datos_cotizacion['referencia'];
    $total_final = $datos_cotizacion['total_final'];
    $fecha_mudanza = $datos_cotizacion['fecha_mudanza'];
    $sin_fecha = $datos_cotizacion['sin_fecha'];
    $distancia_km = $datos_cotizacion['distancia_km'];
    $metodo_pago = $datos_cotizacion['metodo_pago'];
    
    $nombre_cliente = $datos_cliente['nombre'] . ' ' . $datos_cliente['apellidos'];
    $email_cliente = $datos_cliente['email'];
    $telefono_cliente = $datos_cliente['telefono'];
    
    // Construir HTML del email (igual que antes)
    $html = construirHtmlEmail($datos_cotizacion, $datos_cliente, $items, $referencia, $total_final, $fecha_mudanza, $sin_fecha, $distancia_km, $metodo_pago, $nombre_cliente, $email_cliente, $telefono_cliente, $nombre_empresa, $email_empresa);
    
    // ========================================
    // INTENTAR ENVIAR CON PHPMAILER
    // ========================================
    if ($phpmailer_disponible) {
        error_log("📧 Usando PHPMailer para enviar correos");
        return enviarConPHPMailer($email_cliente, $nombre_cliente, $email_empresa, $nombre_empresa, $referencia, $html);
    }
    
    // ========================================
    // FALLBACK: USAR mail() NATIVO
    // ========================================
    error_log("📧 Usando mail() nativo de PHP");
    return enviarConMailNativo($email_cliente, $nombre_cliente, $email_empresa, $nombre_empresa, $referencia, $html);
}

/**
 * Enviar con PHPMailer (más confiable)
 */
function enviarConPHPMailer($email_cliente, $nombre_cliente, $email_empresa, $nombre_empresa, $referencia, $html) {
    try {
        // Cargar configuración SMTP
        if (file_exists(__DIR__ . '/config_smtp.php')) {
            $config = require __DIR__ . '/config_smtp.php';
        } else {
            error_log("❌ Archivo config_smtp.php no encontrado");
            return false;
        }
        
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
        
        // Configurar para menos verbosidad
        $mail->SMTPDebug = 0;
        
        // 1. ENVIAR AL CLIENTE
        $mail->setFrom($config['from_email'], $config['from_name']);
        $mail->addAddress($email_cliente, $nombre_cliente);
        $mail->addBCC($email_empresa); // Copia oculta a la empresa
        
        $mail->isHTML(true);
        $mail->Subject = "Confirmación de Cotización #" . $referencia . " - " . $nombre_empresa;
        $mail->Body = $html;
        
        $envio_cliente = $mail->send();
        
        if ($envio_cliente) {
            error_log("✅ Email PHPMailer enviado al cliente: " . $email_cliente);
        }
        
        // 2. ENVIAR A LA EMPRESA (adicional)
        $mail->clearAddresses();
        $mail->addAddress($email_empresa);
        $mail->Subject = "Nueva Cotización Recibida #" . $referencia . " - " . $nombre_cliente;
        
        $envio_empresa = $mail->send();
        
        if ($envio_empresa) {
            error_log("✅ Email PHPMailer enviado a la empresa: " . $email_empresa);
        }
        
        return ($envio_cliente || $envio_empresa); // Al menos uno debe enviarse
        
    } catch (Exception $e) {
        error_log("❌ Error PHPMailer: " . $mail->ErrorInfo);
        return false;
    }
}

/**
 * Enviar con mail() nativo (fallback)
 */
function enviarConMailNativo($email_cliente, $nombre_cliente, $email_empresa, $nombre_empresa, $referencia, $html) {
    $asunto = "Confirmación de Cotización #" . $referencia . " - " . $nombre_empresa;
    
    $headers = "MIME-Version: 1.0\r\n";
    $headers .= "Content-type: text/html; charset=UTF-8\r\n";
    $headers .= "From: " . $nombre_empresa . " <noreply@portesymudanzassaura.com>\r\n";
    $headers .= "Reply-To: " . $email_empresa . "\r\n";
    
    // 1. ENVIAR AL CLIENTE
    $envio_cliente = @mail($email_cliente, $asunto, $html, $headers);
    
    if ($envio_cliente) {
        error_log("✅ Email nativo enviado al cliente: " . $email_cliente);
    } else {
        error_log("❌ Error al enviar email nativo al cliente: " . $email_cliente);
    }
    
    // 2. ENVIAR A LA EMPRESA
    $asunto_empresa = "Nueva Cotización Recibida #" . $referencia . " - " . $nombre_cliente;
    $envio_empresa = @mail($email_empresa, $asunto_empresa, $html, $headers);
    
    if ($envio_empresa) {
        error_log("✅ Email nativo enviado a la empresa: " . $email_empresa);
    } else {
        error_log("❌ Error al enviar email nativo a la empresa: " . $email_empresa);
    }
    
    return ($envio_cliente && $envio_empresa);
}

/**
 * Construir HTML del email
 */
function construirHtmlEmail($datos_cotizacion, $datos_cliente, $items, $referencia, $total_final, $fecha_mudanza, $sin_fecha, $distancia_km, $metodo_pago, $nombre_cliente, $email_cliente, $telefono_cliente, $nombre_empresa, $email_empresa) {
    
    $html = '<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Confirmación #' . htmlspecialchars($referencia) . '</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; background: #f5f5f5; }
        .container { max-width: 600px; margin: 20px auto; background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        .header { background: linear-gradient(135deg, #e92828 0%, #00a8e1 100%); color: white; padding: 30px 20px; text-align: center; }
        .header h1 { margin: 0 0 10px 0; font-size: 28px; }
        .content { padding: 30px 20px; }
        .ref-box { background: #f8f9fa; border-left: 4px solid #00a8e1; padding: 15px 20px; margin-bottom: 25px; border-radius: 6px; }
        .ref-box strong { color: #00a8e1; font-size: 24px; display: block; margin-top: 5px; }
        .section { margin-bottom: 25px; }
        .section h2 { color: #333; font-size: 18px; margin: 0 0 15px 0; padding-bottom: 10px; border-bottom: 2px solid #f0f0f0; }
        .info-row { display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #f0f0f0; }
        .info-label { color: #666; font-size: 14px; }
        .info-value { color: #333; font-weight: 600; font-size: 14px; text-align: right; }
        .total-box { background: #00a8e1; color: white; padding: 20px; border-radius: 8px; text-align: center; margin: 25px 0; }
        .total-box .amount { font-size: 36px; font-weight: bold; }
        .footer { background: #f8f9fa; padding: 20px; text-align: center; font-size: 13px; color: #666; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th { background: #f8f9fa; padding: 12px; text-align: left; font-size: 13px; color: #666; border-bottom: 2px solid #e0e0e0; }
        td { padding: 12px; border-bottom: 1px solid #f0f0f0; font-size: 14px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>✅ Cotización Confirmada</h1>
            <p>Su solicitud ha sido registrada exitosamente</p>
        </div>
        
        <div class="content">
            <div class="ref-box">
                <div style="font-size: 14px; color: #666;">Número de Referencia</div>
                <strong>#' . htmlspecialchars($referencia) . '</strong>
            </div>
            
            <p>Estimado/a <strong>' . htmlspecialchars($nombre_cliente) . '</strong>,</p>
            <p>Hemos recibido su solicitud de cotización para su mudanza. A continuación los detalles:</p>
            
            <div class="section">
                <h2>📦 Detalles de la Mudanza</h2>
                <div class="info-row">
                    <span class="info-label">📍 Origen:</span>
                    <span class="info-value">' . htmlspecialchars($datos_cotizacion['recogida_direccion']) . '</span>
                </div>
                <div class="info-row">
                    <span class="info-label">🎯 Destino:</span>
                    <span class="info-value">' . htmlspecialchars($datos_cotizacion['entrega_direccion']) . '</span>
                </div>
                <div class="info-row">
                    <span class="info-label">📅 Fecha:</span>
                    <span class="info-value">' . ($sin_fecha ? 'Sin fecha definida' : date('d/m/Y', strtotime($fecha_mudanza))) . '</span>
                </div>
                <div class="info-row">
                    <span class="info-label">📏 Distancia:</span>
                    <span class="info-value">' . number_format($distancia_km, 1) . ' km</span>
                </div>
            </div>
            
            <div class="section">
                <h2>💰 Desglose de Costos</h2>
                <div class="info-row">
                    <span class="info-label">Costo Base:</span>
                    <span class="info-value">€60.00</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Subtotal Artículos:</span>
                    <span class="info-value">€' . number_format($datos_cotizacion['subtotal'], 2) . '</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Costo por KM:</span>
                    <span class="info-value">€' . number_format($datos_cotizacion['costo_distancia'], 2) . '</span>
                </div>';
    
    if ($datos_cotizacion['costo_servicios'] > 0) {
        $html .= '<div class="info-row">
                    <span class="info-label">Embalaje:</span>
                    <span class="info-value">€' . number_format($datos_cotizacion['costo_servicios'], 2) . '</span>
                </div>';
    }
    
    if ($datos_cotizacion['ayudante_extra']) {
        $html .= '<div class="info-row">
                    <span class="info-label">Trabajador Extra:</span>
                    <span class="info-value">€' . number_format($datos_cotizacion['costo_ayudante'], 2) . '</span>
                </div>';
    }
    
    $html .= '</div>';
    
    if (!empty($items)) {
        $html .= '<div class="section">
                <h2>📋 Artículos</h2>
                <table><thead><tr><th>Artículo</th><th style="text-align:center;">Cant.</th><th style="text-align:right;">Precio</th><th style="text-align:right;">Subtotal</th></tr></thead><tbody>';
        
        foreach ($items as $item) {
            $html .= '<tr>
                        <td>' . htmlspecialchars($item['nombre']) . '</td>
                        <td style="text-align:center;">' . $item['cantidad'] . '</td>
                        <td style="text-align:right;">€' . number_format($item['precio_unitario'], 2) . '</td>
                        <td style="text-align:right;">€' . number_format($item['subtotal'], 2) . '</td>
                    </tr>';
        }
        
        $html .= '</tbody></table></div>';
    }
    
    $html .= '<div class="total-box">
                <div style="font-size: 16px; margin-bottom: 5px;">TOTAL A PAGAR</div>
                <div class="amount">€' . number_format($total_final, 2) . '</div>
            </div>
            
            <div class="section">
                <h2>👤 Contacto</h2>
                <div class="info-row">
                    <span class="info-label">Nombre:</span>
                    <span class="info-value">' . htmlspecialchars($nombre_cliente) . '</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Email:</span>
                    <span class="info-value">' . htmlspecialchars($email_cliente) . '</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Teléfono:</span>
                    <span class="info-value">' . htmlspecialchars($telefono_cliente) . '</span>
                </div>
            </div>
        </div>
        
        <div class="footer">
            <p style="margin: 0 0 10px 0;"><strong>' . $nombre_empresa . '</strong></p>
            <p style="margin: 0;">Email: ' . $email_empresa . '</p>
        </div>
    </div>
</body>
</html>';
    
    return $html;
}
?>