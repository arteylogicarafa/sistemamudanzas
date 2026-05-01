<?php
// enviar_email_notificacion_datos.php
// Envía notificación SOLO a la empresa cuando se completan los datos del cliente

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Cargar PHPMailer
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
 * Envía notificación SOLO a la empresa con datos básicos del cliente
 */
function enviarNotificacionDatosBasicos($datos_cliente, $datos_mudanza, $items = array()) {
    global $phpmailer_disponible;
    
    // ⭐ SI NO VIENEN ITEMS, OBTENERLOS DE LA SESIÓN
    if (empty($items) && isset($_SESSION['paso2']['items']) && !empty($_SESSION['paso2']['items'])) {
        if (file_exists(__DIR__ . '/db.php')) {
            require_once 'db.php';
            $conn = getConnection();
            
            foreach ($_SESSION['paso2']['items'] as $item_id => $cantidad) {
                if ($cantidad > 0) {
                    $stmt = $conn->prepare("SELECT nombre FROM items_mudanza WHERE id = ?");
                    if ($stmt) {
                        $stmt->bind_param("i", $item_id);
                        $stmt->execute();
                        $result = $stmt->get_result();
                        
                        if ($row = $result->fetch_assoc()) {
                            $items[] = array(
                                'nombre' => $row['nombre'],
                                'cantidad' => $cantidad
                            );
                        }
                        $stmt->close();
                    }
                }
            }
            $conn->close();
        }
    }
    
    $email_empresa = "info@portesymudanzassaura.com";
    $nombre_empresa = "Portes y Mudanzas Saura";
    
    // Construir HTML
    $html = construirHtmlNotificacion($datos_cliente, $datos_mudanza, $items);
    
    $asunto = "🔔 Nueva solicitud de mudanza - " . $datos_cliente['nombre'] . " " . $datos_cliente['apellidos'];
    
    // Intentar con PHPMailer
    if ($phpmailer_disponible) {
        return enviarConPHPMailer($email_empresa, $nombre_empresa, $asunto, $html);
    }
    
    // Fallback con mail()
    return enviarConMailNativo($email_empresa, $nombre_empresa, $asunto, $html);
}

/**
 * Enviar con PHPMailer
 */
function enviarConPHPMailer($email_empresa, $nombre_empresa, $asunto, $html) {
    try {
        if (file_exists(__DIR__ . '/config_smtp.php')) {
            $config = require __DIR__ . '/config_smtp.php';
        } else {
            return enviarConMailNativo($email_empresa, $nombre_empresa, $asunto, $html);
        }
        
        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->Host = $config['host'];
        $mail->SMTPAuth = true;
        $mail->Username = $config['username'];
        $mail->Password = $config['password'];
        $mail->SMTPSecure = $config['encryption'];
        $mail->Port = $config['port'];
        $mail->CharSet = 'UTF-8';
        $mail->SMTPDebug = 0;
        
        $mail->setFrom($config['from_email'], $config['from_name']);
        $mail->addAddress($email_empresa, $nombre_empresa);
        $mail->addBCC("rafa.guerrero@datadicoco.com", "Rafa Datadicoco");
        $mail->addBCC("anabelen@datadicoco.com", "Ana Datadicoco");
        $mail->isHTML(true);
        $mail->Subject = $asunto;
        $mail->Body = $html;
        
        return $mail->send();
        
    } catch (Exception $e) {
        error_log("Error PHPMailer: " . $mail->ErrorInfo);
        return enviarConMailNativo($email_empresa, $nombre_empresa, $asunto, $html);
    }
}

/**
 * Enviar con mail() nativo
 */
function enviarConMailNativo($email_empresa, $nombre_empresa, $asunto, $html) {
    $headers = "MIME-Version: 1.0\r\n";
    $headers .= "Content-type: text/html; charset=UTF-8\r\n";
    $headers .= "From: Notificaciones Mudanzas <noreply@portesymudanzassaura.com>\r\n";
    $headers .= "Reply-To: " . $email_empresa . "\r\n";
    
    return @mail($email_empresa, $asunto, $html, $headers);
}

/**
 * Construir HTML del email
 */
function construirHtmlNotificacion($datos_cliente, $datos_mudanza, $items = array()) {
    
    $cantidad_total = 0;
    foreach ($items as $item) {
        $cantidad_total += $item['cantidad'];
    }
    
    $html = '<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<style>
body { font-family: Arial, sans-serif; margin: 0; padding: 0; background: #f5f5f5; }
.container { max-width: 650px; margin: 20px auto; background: white; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
.header { background: #e92828; color: white; padding: 30px 25px; text-align: center; }
.header h1 { margin: 0; font-size: 26px; }
.content { padding: 30px 25px; }
.section { margin-bottom: 25px; background: #f8f9fa; padding: 20px; border-radius: 8px; }
.section h2 { color: #e92828; font-size: 18px; margin: 0 0 15px 0; }
.info-row { padding: 10px 0; border-bottom: 1px solid #e0e0e0; }
.info-row:last-child { border-bottom: none; }
.label { color: #666; font-weight: 600; min-width: 180px; display: inline-block; }
.value { color: #333; }
.destacado { background: white; padding: 20px; border-radius: 8px; border-left: 4px solid #00a8e1; margin-bottom: 25px; }
.nombre { font-size: 22px; font-weight: 700; color: #333; margin: 0 0 10px 0; }
.badge { background: #e92828; color: white; padding: 4px 12px; border-radius: 20px; font-size: 12px; margin-left: 10px; }
table { width: 100%; border-collapse: collapse; margin-top: 10px; background: white; }
th { background: #00a8e1; color: white; padding: 12px; text-align: left; font-size: 13px; }
td { padding: 12px; border-bottom: 1px solid #e0e0e0; }
tr:last-child td { border-bottom: none; }
.footer { background: #f8f9fa; padding: 20px; text-align: center; border-top: 3px solid #e92828; }
</style>
</head>
<body>
<div class="container">
<div class="header">
<h1>🚚 Nueva Solicitud de Mudanza</h1>
<p style="margin:5px 0 0 0;">Un cliente ha completado el formulario</p>
</div>

<div class="content">
<div class="destacado">
<p class="nombre">' . htmlspecialchars($datos_cliente['nombre'] . ' ' . $datos_cliente['apellidos']) . '</p>
<p style="margin:5px 0; color:#666;"><strong>Email:</strong> ' . htmlspecialchars($datos_cliente['email']) . '</p>
<p style="margin:5px 0; color:#666;"><strong>Telefono:</strong> ' . htmlspecialchars($datos_cliente['telefono']) . '</p>';
    
    if (!empty($datos_cliente['telefono_alternativo'])) {
        $html .= '<p style="margin:5px 0; color:#666;"><strong>Tel. alternativo:</strong> ' . htmlspecialchars($datos_cliente['telefono_alternativo']) . '</p>';
    }
    
    $html .= '</div>

<div class="section">
<h2>Detalles de la Mudanza</h2>
<div class="info-row"><span class="label">Origen:</span> <span class="value">' . htmlspecialchars($datos_mudanza['origen']) . '</span></div>
<div class="info-row"><span class="label">Destino:</span> <span class="value">' . htmlspecialchars($datos_mudanza['destino']) . '</span></div>
<div class="info-row"><span class="label">Fecha:</span> <span class="value">' . htmlspecialchars($datos_mudanza['fecha']) . '</span></div>
<div class="info-row"><span class="label">Hora:</span> <span class="value">' . htmlspecialchars($datos_mudanza['hora']) . '</span></div>
</div>';
    
    if (!empty($items)) {
        $html .= '<div class="section">
<h2>Inventario a Mudar <span class="badge">' . $cantidad_total . ' articulos</span></h2>
<table>
<thead><tr><th>Articulo</th><th style="text-align:center; width:120px;">Cantidad</th></tr></thead>
<tbody>';
        
        foreach ($items as $item) {
            $html .= '<tr>
<td>' . htmlspecialchars($item['nombre']) . '</td>
<td style="text-align:center; font-weight:600; color:#00a8e1;">' . $item['cantidad'] . '</td>
</tr>';
        }
        
        $html .= '</tbody></table></div>';
    }
    
    if (!empty($datos_cliente['notas'])) {
        $html .= '<div class="section">
<h2>Notas del Cliente</h2>
<p style="margin:0;">' . nl2br(htmlspecialchars($datos_cliente['notas'])) . '</p>
</div>';
    }
    
    $html .= '</div>

<div class="footer">
<p><strong>Portes y Mudanzas Saura</strong></p>
<p style="font-size:11px; margin-top:10px;">Recibido el ' . date('d/m/Y H:i:s') . '</p>
</div>
</div>
</body>
</html>';
    
    return $html;
}
?>