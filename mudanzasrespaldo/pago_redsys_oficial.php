<?php
// ============================================================================
// REDSYS - USANDO BIBLIOTECAS OFICIALES SHA-512 v2.0
// ============================================================================

// Incluir las bibliotecas oficiales de RedSys
include_once "signature.php";
include_once "utils.php";

// CONFIGURACIÓN
$fuc = "367685609";
$terminal = "2";
$moneda = "978";
$clave_secreta = "sq7HjrUOBfKmC576ILgskD5srU870gJ7"; // Clave original completa

// IMPORTE (en céntimos)
$amount = "7472"; // 74,72 EUR

// Generar número de pedido (12 dígitos)
$order = str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT) . substr(time(), -8);

// URLs de retorno
$url_ok = "https://mudanzas.cocolytics.com/mudanzas/pago_ok.php";
$url_ko = "https://mudanzas.cocolytics.com/mudanzas/pago_ko.php";

// URL de RedSys TEST
$url_redsys = "https://sis-t.redsys.es:25443/sis/realizarPago";

// ============================================================================
// PASO 1: CREAR PARÁMETROS Y CODIFICAR EN BASE64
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

$parametros_json = json_encode($parametros);
$Ds_MerchantParameters = base64_encode($parametros_json);

// ============================================================================
// PASO 2: GENERAR FIRMA USANDO BIBLIOTECA OFICIAL
// ============================================================================
// Usar la función de la biblioteca oficial de RedSys
$Ds_Signature = Signature::createMerchantSignature(
    $clave_secreta,           // Clave del comercio
    $Ds_MerchantParameters,   // Parámetros codificados en Base64
    $order                     // Número de pedido (factor de diversificación)
);

?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Pago RedSys - Biblioteca Oficial SHA-512</title>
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
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .container {
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            max-width: 600px;
            width: 100%;
        }
        h1 {
            color: #667eea;
            text-align: center;
            margin-bottom: 10px;
            font-size: 28px;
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
        .amount {
            font-size: 48px;
            font-weight: bold;
            color: #667eea;
            text-align: center;
            margin: 30px 0;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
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
        button:active {
            transform: translateY(-1px);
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
            display: flex;
            align-items: center;
            gap: 10px;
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
        .success-box {
            background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
            border: 2px solid #28a745;
            padding: 20px;
            border-radius: 12px;
            margin: 20px 0;
            text-align: center;
        }
        .success-box h3 {
            color: #155724;
            margin-bottom: 10px;
        }
        .success-box p {
            color: #155724;
            font-size: 14px;
            line-height: 1.6;
        }
        .check-icon {
            font-size: 24px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>💳 Pago Seguro</h1>
        <div class="badge">✓ BIBLIOTECA OFICIAL REDSYS SHA-512 V2.0</div>
        
        <div class="amount">
            <?php echo number_format($amount/100, 2, ',', '.'); ?> €
        </div>

        <div class="info-box">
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
                <span class="info-label">Algoritmo:</span>
                <span class="info-value">HMAC SHA-512</span>
            </div>
            <div class="info-row">
                <span class="info-label">Cifrado:</span>
                <span class="info-value">AES-128-CBC</span>
            </div>
            <div class="info-row">
                <span class="info-label">Firma:</span>
                <span class="info-value"><?php echo substr($Ds_Signature, 0, 20); ?>...</span>
            </div>
        </div>

        <div class="success-box">
            <h3><span class="check-icon">✓</span> Usando Biblioteca Oficial</h3>
            <p>Este formulario usa las bibliotecas oficiales de RedSys v2.0 descargadas del área de desarrolladores.</p>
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
        // Validación básica antes de enviar
        document.getElementById('paymentForm').addEventListener('submit', function(e) {
            console.log('Enviando pago a RedSys...');
            console.log('SignatureVersion: HMAC_SHA512_V2');
            console.log('Order:', '<?php echo $order; ?>');
            console.log('Amount:', '<?php echo $amount; ?> centavos');
        });
    </script>
</body>
</html>
