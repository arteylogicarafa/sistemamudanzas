<?php
/**
 * notificacion.php - WEBHOOK SIMPLE DE REDSYS
 * 
 * Solo valida la firma y responde a RedSys
 * NO guarda nada en base de datos
 */

// Desactivar salida de errores
error_reporting(0);
ini_set('display_errors', 0);

// Incluir bibliotecas de RedSys
require_once __DIR__ . '/signature.php';
require_once __DIR__ . '/utils.php';

// Configuración RedSys (DEBE SER LA MISMA que en confirmacion_pago.php)
$clave_secreta = "MpHQtXyJFLI+/v+CBB1G/XeGAHQsBHgL";

// Verificar que sea POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(400);
    exit;
}

// Obtener parámetros de RedSys
$parametros = $_POST['Ds_MerchantParameters'] ?? '';
$firma_recibida = $_POST['Ds_Signature'] ?? '';

// Validar que tenemos datos
if (empty($parametros) || empty($firma_recibida)) {
    http_response_code(400);
    exit;
}

// Decodificar parámetros
$parametros_decodificados = base64_decode($parametros);
$datos = json_decode($parametros_decodificados, true);

if (!$datos) {
    http_response_code(400);
    exit;
}

// Obtener el número de pedido
$order = $datos['Ds_Order'] ?? '';

if (empty($order)) {
    http_response_code(400);
    exit;
}

// Calcular firma para validar
$firma_calculada = Signature::createMerchantSignature(
    $clave_secreta,
    $parametros,
    $order
);

// Validar firma (seguridad)
if ($firma_recibida !== $firma_calculada) {
    // Firma no válida - posible fraude
    http_response_code(400);
    exit;
}

// Todo OK - Responder a RedSys
http_response_code(200);
exit;
?>
