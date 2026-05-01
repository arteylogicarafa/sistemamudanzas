<?php
// actualizar_estado.php
require_once 'db.php';
session_start();

// Verificar si está logueado
if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}

if (!isset($_GET['id']) || !isset($_GET['estado'])) {
    header('Location: lista_cotizaciones.php');
    exit;
}

$cotizacion_id = intval($_GET['id']);
$nuevo_estado = $_GET['estado'];

// Validar que el estado sea válido
$estados_validos = ['pendiente', 'confirmada', 'completada', 'cancelada'];
if (!in_array($nuevo_estado, $estados_validos)) {
    header('Location: lista_cotizaciones.php');
    exit;
}

$conn = getConnection();

// Obtener datos completos de la cotización antes de actualizar
$sql = "SELECT 
            c.*,
            cl.nombre,
            cl.apellidos,
            cl.email,
            cl.telefono
        FROM cotizaciones c
        LEFT JOIN clientes cl ON c.cliente_id = cl.id
        WHERE c.id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $cotizacion_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("Cotización no encontrada");
}

$cotizacion = $result->fetch_assoc();
$stmt->close();

// Actualizar el estado
$sql_update = "UPDATE cotizaciones SET estado = ?, updated_at = NOW() WHERE id = ?";
$stmt_update = $conn->prepare($sql_update);
$stmt_update->bind_param("si", $nuevo_estado, $cotizacion_id);
$stmt_update->execute();
$stmt_update->close();

// Si el estado es "confirmada", enviar correo al cliente
if ($nuevo_estado == 'confirmada' && !empty($cotizacion['email'])) {
    enviarCorreoConfirmacion($cotizacion);
}

$conn->close();

// Redirigir de vuelta
header('Location: ver_cotizacion.php?id=' . $cotizacion_id . '&mensaje=Estado actualizado correctamente');
exit;

/**
 * Función para enviar correo de confirmación con información de pago
 */
function enviarCorreoConfirmacion($cotizacion) {
    $destinatario = $cotizacion['email'];
    $nombre_cliente = $cotizacion['nombre'] . ' ' . $cotizacion['apellidos'];
    $referencia = $cotizacion['referencia'];
    
    // Calcular montos
    $total = floatval($cotizacion['total_final']);
    $tipo_pago = !empty($cotizacion['tipo_pago']) ? $cotizacion['tipo_pago'] : 'completo';
    
    // Preparar información según tipo de pago
    if ($tipo_pago == 'completo') {
        $descuento = !empty($cotizacion['descuento_aplicado']) ? floatval($cotizacion['descuento_aplicado']) : ($total * 0.10);
        $total_pagar = !empty($cotizacion['total_con_descuento']) ? floatval($cotizacion['total_con_descuento']) : ($total - $descuento);
    } else {
        $monto_reserva = !empty($cotizacion['monto_reserva']) ? floatval($cotizacion['monto_reserva']) : ($total * 0.30);
        $monto_pendiente = !empty($cotizacion['monto_pendiente']) ? floatval($cotizacion['monto_pendiente']) : ($total * 0.70);
    }
    
    // Método de pago
    $metodo_pago = !empty($cotizacion['metodo_pago']) ? $cotizacion['metodo_pago'] : 'No especificado';
    $metodos_nombres = [
        'paypal' => 'PayPal',
        'redsys' => 'Tarjeta de Crédito/Débito',
        'destino' => 'Pago en Destino'
    ];
    $metodo_nombre = $metodos_nombres[$metodo_pago] ?? $metodo_pago;
    
    // Fecha de mudanza
    $fecha_mudanza = '';
    if ($cotizacion['sin_fecha']) {
        $fecha_mudanza = 'Por confirmar';
    } else {
        $fecha_mudanza = date('d/m/Y', strtotime($cotizacion['fecha_mudanza']));
    }
    
    // Asunto del correo
    $asunto = "Confirmación de Mudanza - Ref: " . $referencia;
    
    // Construir el cuerpo del correo en HTML
    $mensaje = '
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmación de Mudanza</title>
</head>
<body style="margin: 0; padding: 0; font-family: Arial, sans-serif; background-color: #f4f4f4;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background-color: #f4f4f4; padding: 20px;">
        <tr>
            <td align="center">
                <table width="600" cellpadding="0" cellspacing="0" style="background-color: #ffffff; border-radius: 10px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                    
                    <!-- HEADER -->
                    <tr>
                        <td style="background: linear-gradient(135deg, #e92828 0%, #c41e1e 100%); padding: 30px; text-align: center;">
                            <h1 style="color: #ffffff; margin: 0; font-size: 28px; font-weight: bold;">
                                ✅ Cotización Confirmada
                            </h1>
                            <p style="color: #ffffff; margin: 10px 0 0 0; font-size: 14px; opacity: 0.9;">
                                Referencia: ' . htmlspecialchars($referencia) . '
                            </p>
                        </td>
                    </tr>
                    
                    <!-- SALUDO -->
                    <tr>
                        <td style="padding: 30px;">
                            <p style="margin: 0 0 20px 0; font-size: 16px; color: #333;">
                                Estimado/a <strong>' . htmlspecialchars($nombre_cliente) . '</strong>,
                            </p>
                            <p style="margin: 0 0 20px 0; font-size: 14px; color: #666; line-height: 1.6;">
                                ¡Gracias por confiar en nosotros! Nos complace informarle que su cotización ha sido confirmada. A continuación encontrará los detalles de su mudanza y la información de pago.
                            </p>
                        </td>
                    </tr>
                    
                    <!-- INFORMACIÓN DE MUDANZA -->
                    <tr>
                        <td style="padding: 0 30px 20px 30px;">
                            <table width="100%" cellpadding="10" cellspacing="0" style="background-color: #f8f9fa; border-radius: 8px;">
                                <tr>
                                    <td colspan="2" style="border-bottom: 2px solid #e0e0e0;">
                                        <h2 style="margin: 0; font-size: 18px; color: #333;">
                                            📦 Detalles de la Mudanza
                                        </h2>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="width: 40%; color: #666; font-size: 14px; border-bottom: 1px solid #e0e0e0;">
                                        <strong>📤 Origen:</strong>
                                    </td>
                                    <td style="color: #333; font-size: 14px; border-bottom: 1px solid #e0e0e0;">
                                        ' . htmlspecialchars($cotizacion['recogida_localidad']) . ', ' . htmlspecialchars($cotizacion['recogida_provincia']) . '
                                    </td>
                                </tr>
                                <tr>
                                    <td style="color: #666; font-size: 14px; border-bottom: 1px solid #e0e0e0;">
                                        <strong>📥 Destino:</strong>
                                    </td>
                                    <td style="color: #333; font-size: 14px; border-bottom: 1px solid #e0e0e0;">
                                        ' . htmlspecialchars($cotizacion['entrega_localidad']) . ', ' . htmlspecialchars($cotizacion['entrega_provincia']) . '
                                    </td>
                                </tr>
                                <tr>
                                    <td style="color: #666; font-size: 14px;">
                                        <strong>📅 Fecha:</strong>
                                    </td>
                                    <td style="color: #333; font-size: 14px;">
                                        ' . $fecha_mudanza . '
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>';
    
    // INFORMACIÓN DE PAGO SEGÚN TIPO
    if ($tipo_pago == 'completo') {
        // PAGO COMPLETO
        $mensaje .= '
                    <!-- PAGO COMPLETO -->
                    <tr>
                        <td style="padding: 0 30px 30px 30px;">
                            <table width="100%" cellpadding="15" cellspacing="0" style="background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%); border-radius: 8px; border: 2px solid #28a745;">
                                <tr>
                                    <td>
                                        <h2 style="margin: 0 0 15px 0; font-size: 18px; color: #155724;">
                                            💰 Pago Completo - ¡10% de Descuento!
                                        </h2>
                                        
                                        <table width="100%" cellpadding="8" cellspacing="0" style="background-color: #ffffff; border-radius: 6px;">
                                            <tr>
                                                <td style="color: #666; font-size: 14px; border-bottom: 1px solid #e0e0e0;">
                                                    Total Original:
                                                </td>
                                                <td align="right" style="color: #333; font-size: 14px; font-weight: bold; border-bottom: 1px solid #e0e0e0;">
                                                    €' . number_format($total, 2) . '
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="color: #28a745; font-size: 14px; border-bottom: 1px solid #e0e0e0;">
                                                    🎁 Descuento (10%):
                                                </td>
                                                <td align="right" style="color: #28a745; font-size: 14px; font-weight: bold; border-bottom: 1px solid #e0e0e0;">
                                                    -€' . number_format($descuento, 2) . '
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="color: #155724; font-size: 18px; font-weight: bold; padding-top: 10px;">
                                                    💵 TOTAL A PAGAR:
                                                </td>
                                                <td align="right" style="color: #155724; font-size: 24px; font-weight: bold; padding-top: 10px;">
                                                    €' . number_format($total_pagar, 2) . '
                                                </td>
                                            </tr>
                                        </table>
                                        
                                        <div style="background-color: rgba(255,255,255,0.7); padding: 12px; border-radius: 6px; margin-top: 15px;">
                                            <p style="margin: 0; color: #155724; font-size: 13px;">
                                                ✅ <strong>Beneficio:</strong> Ahorro de €' . number_format($descuento, 2) . ' pagando el monto completo
                                            </p>
                                        </div>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>';
    } else {
        // PAGO EN CUOTAS
        $mensaje .= '
                    <!-- PAGO EN CUOTAS -->
                    <tr>
                        <td style="padding: 0 30px 30px 30px;">
                            <table width="100%" cellpadding="15" cellspacing="0" style="background: linear-gradient(135deg, #fff3cd 0%, #ffeaa7 100%); border-radius: 8px; border: 2px solid #ffc107;">
                                <tr>
                                    <td>
                                        <h2 style="margin: 0 0 15px 0; font-size: 18px; color: #856404;">
                                            📊 Pago en Cuotas (30% - 70%)
                                        </h2>
                                        
                                        <table width="100%" cellpadding="8" cellspacing="0" style="background-color: #ffffff; border-radius: 6px; margin-bottom: 15px;">
                                            <tr>
                                                <td style="color: #666; font-size: 14px; font-weight: bold;">
                                                    Total de la Mudanza:
                                                </td>
                                                <td align="right" style="color: #333; font-size: 16px; font-weight: bold;">
                                                    €' . number_format($total, 2) . '
                                                </td>
                                            </tr>
                                        </table>
                                        
                                        <!-- RESERVA INICIAL -->
                                        <table width="100%" cellpadding="12" cellspacing="0" style="background-color: #ffffff; border-radius: 6px; margin-bottom: 10px; border-left: 4px solid #dc3545;">
                                            <tr>
                                                <td>
                                                    <div style="color: #666; font-size: 13px; margin-bottom: 5px;">
                                                        📌 <strong>RESERVA INICIAL (30%)</strong>
                                                    </div>
                                                    <div style="font-size: 20px; font-weight: bold; color: #333; margin-bottom: 8px;">
                                                        €' . number_format($monto_reserva, 2) . '
                                                    </div>
                                                    <div style="background-color: #f8f9fa; padding: 10px; border-radius: 6px; font-size: 12px; color: #666;">
                                                        ℹ️ Reserva requerida para confirmar la mudanza
                                                    </div>
                                                </td>
                                            </tr>
                                        </table>
                                        
                                        <!-- SALDO RESTANTE -->
                                        <table width="100%" cellpadding="12" cellspacing="0" style="background-color: #ffffff; border-radius: 6px; margin-bottom: 10px; border-left: 4px solid #ffc107;">
                                            <tr>
                                                <td>
                                                    <div style="color: #666; font-size: 13px; margin-bottom: 5px;">
                                                        💰 <strong>SALDO RESTANTE (70%)</strong>
                                                    </div>
                                                    <div style="font-size: 20px; font-weight: bold; color: #333; margin-bottom: 8px;">
                                                        €' . number_format($monto_pendiente, 2) . '
                                                    </div>
                                                    <div style="background-color: #f8f9fa; padding: 10px; border-radius: 6px; font-size: 12px; color: #666;">
                                                        ℹ️ Pago a realizar antes o el día de la mudanza
                                                    </div>
                                                </td>
                                            </tr>
                                        </table>
                                        
                                        <div style="background-color: rgba(255,255,255,0.7); padding: 12px; border-radius: 6px; margin-top: 10px;">
                                            <p style="margin: 0; color: #856404; font-size: 13px;">
                                                ⚠️ <strong>Importante:</strong> Se requiere el pago de la reserva del 30% para confirmar definitivamente su mudanza
                                            </p>
                                        </div>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>';
    }
    
    // MÉTODO DE PAGO
    $mensaje .= '
                    <!-- MÉTODO DE PAGO -->
                    <tr>
                        <td style="padding: 0 30px 20px 30px;">
                            <table width="100%" cellpadding="12" cellspacing="0" style="background-color: #e3f2fd; border-radius: 8px; border-left: 4px solid #2196f3;">
                                <tr>
                                    <td>
                                        <strong style="color: #1976d2; font-size: 14px;">💳 Método de Pago:</strong>
                                        <span style="color: #333; font-size: 16px; font-weight: bold; margin-left: 10px;">
                                            ' . htmlspecialchars($metodo_nombre) . '
                                        </span>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    
                    <!-- INSTRUCCIONES -->
                    <tr>
                        <td style="padding: 0 30px 30px 30px;">
                            <div style="background-color: #fff3cd; padding: 15px; border-radius: 8px; border-left: 4px solid #ffc107;">
                                <h3 style="margin: 0 0 10px 0; font-size: 16px; color: #856404;">
                                    📋 Próximos Pasos
                                </h3>
                                <p style="margin: 0; color: #856404; font-size: 14px; line-height: 1.6;">
                                    Por favor, proceda con el pago según el método seleccionado. Una vez recibamos su pago, le enviaremos una confirmación inmediata. Si tiene alguna pregunta, no dude en contactarnos.
                                </p>
                            </div>
                        </td>
                    </tr>
                    
                    <!-- CONTACTO -->
                    <tr>
                        <td style="padding: 0 30px 30px 30px;">
                            <table width="100%" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td style="text-align: center; padding: 20px; background-color: #f8f9fa; border-radius: 8px;">
                                        <p style="margin: 0 0 10px 0; font-size: 14px; color: #666;">
                                            <strong>¿Necesita ayuda?</strong>
                                        </p>
                                        <p style="margin: 0; font-size: 14px; color: #333;">
                                            📞 Teléfono: [TU_TELEFONO]<br>
                                            📧 Email: [TU_EMAIL]<br>
                                            🌐 Web: [TU_WEB]
                                        </p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    
                    <!-- FOOTER -->
                    <tr>
                        <td style="background-color: #333; padding: 20px; text-align: center;">
                            <p style="margin: 0; color: #ffffff; font-size: 12px;">
                                © ' . date('Y') . ' [TU_EMPRESA] - Todos los derechos reservados
                            </p>
                            <p style="margin: 10px 0 0 0; color: #999; font-size: 11px;">
                                Este es un correo automático, por favor no responda directamente a este mensaje.
                            </p>
                        </td>
                    </tr>
                    
                </table>
            </td>
        </tr>
    </table>
</body>
</html>';
    
    // Cabeceras para enviar HTML
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= "From: Portes y mudanzas <rafaguerrero@datadicoco.com>" . "\r\n";
    $headers .= "Reply-To: rafaguerrero@datadicoco.com" . "\r\n";
    
    // Enviar el correo
    return mail($destinatario, $asunto, $mensaje, $headers);
}
?>
