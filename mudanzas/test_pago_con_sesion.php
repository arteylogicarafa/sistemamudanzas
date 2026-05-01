<?php
// test_pago_con_sesion.php - PRUEBA DIRECTA CON SESIÓN
session_start();

// Incluir bibliotecas oficiales de RedSys
require_once __DIR__ . '/signature.php';
require_once __DIR__ . '/utils.php';

// ============================================================================
// OBTENER DATOS DE LA SESIÓN
// ============================================================================
$referencia = $_SESSION['referencia_cotizacion'] ?? 'TEST123';
$monto_a_pagar = $_SESSION['monto_a_pagar'] ?? 74.72;
$tipo_pago = $_SESSION['tipo_pago_actual'] ?? 'completo';

// ============================================================================
// CONFIGURACIÓN REDSYS
// ============================================================================
$fuc = "367685609";
$terminal = "2";
$moneda = "978";
$clave_secreta = "sq7HjrUOBfKmC576ILgskD5srU870gJ7";

// URLs de retorno
$url_ok = "https://mudanzas.cocolytics.com/mudanzas/pago_ok.php";
$url_ko = "https://mudanzas.cocolytics.com/mudanzas/pago_ko.php";

// URL de RedSys TEST
$url_redsys = "https://sis-t.redsys.es:25443/sis/realizarPago";

// ============================================================================
// PREPARAR DATOS DEL PAGO
// ============================================================================

// Convertir a céntimos
$amount = strval(intval($monto_a_pagar * 100));

// Generar número de pedido único (12 dígitos)
$order = str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT) . substr(time(), -8);
$_SESSION['numero_pedido_actual'] = $order;

// ============================================================================
// PREPARAR PARÁMETROS
// ============================================================================
$parametros = array(
    "DS_MERCHANT_AMOUNT" => $amount,
    "DS_MERCHANT_ORDER" => $order,
    "DS_MERCHANT_MERCHANTCODE" => $fuc,
    "DS_MERCHANT_CURRENCY" => $moneda,
    "DS_MERCHANT_TRANSACTIONTYPE" => "0",
    "DS_MERCHANT_TERMINAL" => $terminal,
    "DS_MERCHANT_MERCHANTURL" => "https://mudanzas.cocolytics.com/mudanzas/notificacion.php",
    "DS_MERCHANT_URLOK" => $url_ok,
    "DS_MERCHANT_URLKO" => $url_ko
);

// Codificar parámetros en base64
$parametros_json = json_encode($parametros);
$Ds_MerchantParameters = base64_encode($parametros_json);

// ============================================================================
// GENERAR FIRMA USANDO BIBLIOTECA OFICIAL
// ============================================================================
$Ds_Signature = Signature::createMerchantSignature(
    $clave_secreta,
    $Ds_MerchantParameters,
    $order
);

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Pago - Mudanzas Cocolytics</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        
        .container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            padding: 40px;
            max-width: 700px;
            width: 100%;
        }
        
        h1 {
            color: #667eea;
            margin-bottom: 10px;
            font-size: 32px;
            text-align: center;
        }
        
        .badge {
            background: #4CAF50;
            color: white;
            padding: 8px 20px;
            border-radius: 25px;
            font-size: 13px;
            display: inline-block;
            margin: 10px 0 20px 0;
            text-align: center;
            width: 100%;
            font-weight: 600;
        }
        
        .amount {
            font-size: 48px;
            font-weight: bold;
            color: #667eea;
            text-align: center;
            margin: 30px 0;
        }
        
        .info-box {
            background: #f8f9fa;
            border-left: 4px solid #667eea;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
        }
        
        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #e0e0e0;
        }
        
        .info-row:last-child {
            border-bottom: none;
        }
        
        .info-label {
            font-weight: 600;
            color: #555;
        }
        
        .info-value {
            color: #333;
            font-family: 'Courier New', monospace;
            text-align: right;
        }
        
        button {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px 40px;
            border: none;
            border-radius: 50px;
            font-size: 18px;
            cursor: pointer;
            width: 100%;
            font-weight: bold;
            transition: all 0.3s;
            margin-top: 20px;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }
        
        button:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.6);
        }
        
        .test-card {
            background: linear-gradient(135deg, #fff3cd 0%, #ffe8a1 100%);
            border: 2px solid #ffc107;
            padding: 20px;
            border-radius: 12px;
            margin: 20px 0;
        }
        
        .test-card h3 {
            color: #856404;
            margin-bottom: 15px;
            font-size: 16px;
        }
        
        .test-card p {
            margin: 8px 0;
            font-size: 14px;
            color: #856404;
        }
        
        .test-card strong {
            color: #000;
            font-family: 'Courier New', monospace;
        }
        
        .debug-box {
            background: #e3f2fd;
            border: 2px solid #2196F3;
            padding: 20px;
            border-radius: 12px;
            margin: 20px 0;
        }
        
        .debug-box h3 {
            color: #1976D2;
            margin-bottom: 15px;
        }
        
        .debug-box pre {
            background: #fff;
            padding: 10px;
            border-radius: 5px;
            overflow-x: auto;
            font-size: 12px;
            color: #333;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🧪 TEST - Pago con Sesión</h1>
        <div class="badge">✓ BIBLIOTECA OFICIAL REDSYS SHA-512 V2.0</div>
        
        <div class="amount">
            €<?php echo number_format($monto_a_pagar, 2, ',', '.'); ?>
        </div>

        <div class="info-box">
            <div class="info-row">
                <span class="info-label">Referencia Cotización:</span>
                <span class="info-value"><?php echo htmlspecialchars($referencia); ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Tipo de Pago:</span>
                <span class="info-value"><?php echo $tipo_pago === 'completo' ? 'Completo' : 'Reserva 30%'; ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Comercio:</span>
                <span class="info-value"><?php echo $fuc; ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Terminal:</span>
                <span class="info-value"><?php echo $terminal; ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Nº Pedido:</span>
                <span class="info-value"><?php echo $order; ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Importe (céntimos):</span>
                <span class="info-value"><?php echo $amount; ?></span>
            </div>
        </div>

        <div class="debug-box">
            <h3>🔍 Debug - Parámetros JSON</h3>
            <pre><?php echo json_encode($parametros, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE); ?></pre>
        </div>

        <div class="debug-box">
            <h3>🔐 Debug - Firma y Codificación</h3>
            <pre>Ds_MerchantParameters: <?php echo substr($Ds_MerchantParameters, 0, 50); ?>...
Ds_Signature: <?php echo substr($Ds_Signature, 0, 50); ?>...
SignatureVersion: HMAC_SHA512_V2</pre>
        </div>

        <form action="<?php echo $url_redsys; ?>" method="POST" id="paymentForm">
            <input type="hidden" name="Ds_SignatureVersion" value="HMAC_SHA512_V2">
            <input type="hidden" name="Ds_MerchantParameters" value="<?php echo $Ds_MerchantParameters; ?>">
            <input type="hidden" name="Ds_Signature" value="<?php echo $Ds_Signature; ?>">
            
            <button type="submit">
                🔒 PAGAR DE FORMA SEGURA
            </button>
        </form>

        <div class="test-card">
            <h3>🧪 Tarjeta de Prueba</h3>
            <p><strong>Número:</strong> 4548 8100 0000 0003</p>
            <p><strong>Caducidad:</strong> 12/27</p>
            <p><strong>CVV:</strong> 123</p>
        </div>
    </div>

    <script>
        document.getElementById('paymentForm').addEventListener('submit', function(e) {
            console.log('Enviando pago a RedSys...');
            console.log('Order:', '<?php echo $order; ?>');
            console.log('Amount:', '<?php echo $amount; ?>');
        });
    </script>
</body>
</html>