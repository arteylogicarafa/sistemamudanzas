<?php
// ============================================================================
// PRUEBA ULTRA SIMPLE REDSYS
// ============================================================================

// CONFIGURACIÓN - YA CON TUS DATOS
$fuc = "367685609";
$terminal = "2";
$moneda = "978"; // EUR
$clave_secreta = "sq7HjrUOBfKmC576ILgskD5srU870gJ7";

// IMPORTE A PROBAR (en céntimos)
$amount = 7472; // = 74,72 EUR

// Generar número de pedido único (12 dígitos)
$order = substr(time(), -10) . rand(10, 99);

// URLs de retorno - CAMBIAR POR LAS TUYAS
$url_ok = "https://mudanzas.cocolytics.com/mudanzas/pago_ok.php";
$url_ko = "https://mudanzas.cocolytics.com/mudanzas/pago_ko.php";

// URL de RedSys TEST
$url_redsys = "https://sis-t.redsys.es:25443/sis/realizarPago";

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
    "DS_MERCHANT_MERCHANTURL" => "",
    "DS_MERCHANT_URLOK" => $url_ok,
    "DS_MERCHANT_URLKO" => $url_ko
);

// Codificar en Base64
$parametros_json = json_encode($parametros);
$parametros_base64 = base64_encode($parametros_json);

// ============================================================================
// GENERAR FIRMA
// ============================================================================
$key = base64_decode($clave_secreta);
$cipher = "des-ede3-cbc";
$bytes = [0,0,0,0,0,0,0,0];
$iv = implode(array_map("chr", $bytes));
$order_encrypted = openssl_encrypt($order, $cipher, $key, OPENSSL_RAW_DATA, $iv);
$signature = hash_hmac('sha256', $parametros_base64, $order_encrypted, true);
$signature_base64 = base64_encode($signature);

?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Prueba RedSys Ultra Simple</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            background: #f5f5f5;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #667eea;
            text-align: center;
        }
        .info {
            background: #f0f0f0;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
        }
        .info p {
            margin: 5px 0;
        }
        button {
            background: #667eea;
            color: white;
            padding: 20px 40px;
            border: none;
            border-radius: 5px;
            font-size: 18px;
            cursor: pointer;
            width: 100%;
            font-weight: bold;
        }
        button:hover {
            background: #5568d3;
        }
        .debug {
            background: #fff3cd;
            border: 1px solid #ffc107;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
            font-size: 12px;
        }
        .debug h3 {
            margin-top: 0;
            color: #856404;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🧪 Prueba RedSys</h1>
        
        <div class="info">
            <p><strong>Importe:</strong> <?php echo number_format($amount/100, 2, ',', '.'); ?> EUR</p>
            <p><strong>Pedido:</strong> <?php echo $order; ?></p>
            <p><strong>Comercio:</strong> <?php echo $fuc; ?>-<?php echo $terminal; ?></p>
        </div>

        <form action="<?php echo $url_redsys; ?>" method="POST">
            <input type="hidden" name="Ds_SignatureVersion" value="HMAC_SHA256_V1">
            <input type="hidden" name="Ds_MerchantParameters" value="<?php echo $parametros_base64; ?>">
            <input type="hidden" name="Ds_Signature" value="<?php echo $signature_base64; ?>">
            
            <button type="submit">💳 PAGAR CON REDSYS</button>
        </form>

        <div class="debug">
            <h3>📋 Tarjeta de prueba:</h3>
            <p><strong>Número:</strong> 4548810000000003</p>
            <p><strong>Caducidad:</strong> 12/27</p>
            <p><strong>CVV:</strong> 123</p>
        </div>

        <div class="debug">
            <h3>🔍 Datos técnicos:</h3>
            <p><strong>Amount:</strong> <?php echo $amount; ?> centavos</p>
            <p><strong>Order:</strong> <?php echo $order; ?></p>
            <p><strong>Signature:</strong> <?php echo substr($signature_base64, 0, 20); ?>...</p>
        </div>
    </div>
</body>
</html>