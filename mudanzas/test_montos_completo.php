<?php
// TEST DE MONTOS - CON TU CÓDIGO EXACTO - EN DOS COLUMNAS
session_start();

// Incluir bibliotecas oficiales de RedSys
require_once __DIR__ . '/signature.php';
require_once __DIR__ . '/utils.php';

// ============================================================================
// MONTOS ESTÁTICOS PARA PROBAR
// ============================================================================
$montos_test = [
    ['monto' => 50.00, 'nombre' => '50 Euros'],
    ['monto' => 99.00, 'nombre' => '99 Euros'],
    ['monto' => 100.00, 'nombre' => '100 Euros'],
    ['monto' => 200.00, 'nombre' => '200 Euros']
];

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test de Montos - RedSys</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f8f9fa;
            min-height: 100vh;
            padding: 40px 20px;
        }
        
        .main-header {
            text-align: center;
            margin-bottom: 40px;
        }
        
        .main-header h1 {
            color: #e92828;
            font-size: 36px;
            margin-bottom: 10px;
        }
        
        .main-header p {
            color: #6c757d;
            font-size: 16px;
        }
        
        .grid-container {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 30px;
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .container {
            background: white;
            border-radius: 24px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.08);
            padding: 30px;
        }
        
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        
        .header h2 {
            color: #e92828;   
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 8px;
        }
        
        .payment-card {
            background: linear-gradient(135deg, #e92828 0%, #c21b1b 100%);
            border-radius: 20px;
            padding: 25px 20px;
            margin: 20px 0;
            box-shadow: 0 8px 24px rgba(233, 40, 40, 0.2);
            text-align: center;
        }
        
        .payment-card .label {
            color: rgba(255, 255, 255, 0.9);
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin-bottom: 10px;
            font-weight: 600;
        }
        
        .payment-card .amount {
            font-size: 42px;
            font-weight: 700;
            color: white;
            margin: 10px 0;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        
        .payment-card .currency {
            font-size: 24px;
        }
        
        .details {
            background: #f8f9fa;
            border-radius: 16px;
            padding: 15px;
            margin: 15px 0;
            font-size: 12px;
        }
        
        .detail-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 0;
            border-bottom: 1px solid #e9ecef;
        }
        
        .detail-row:last-child {
            border-bottom: none;
        }
        
        .detail-label {
            color: #6c757d;
            font-size: 12px;
            font-weight: 500;
        }
        
        .detail-value {
            color: #1a1a1a;
            font-size: 12px;
            font-weight: 600;
            font-family: 'Courier New', monospace;
            word-break: break-all;
        }
        
        .btn-payment {
            background: linear-gradient(135deg, #e92828 0%, #c21b1b 100%);
            color: white;
            padding: 16px 30px;
            border: none;
            border-radius: 16px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            width: 100%;
            transition: all 0.3s ease;
            box-shadow: 0 6px 20px rgba(233, 40, 40, 0.25);
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .btn-payment:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(233, 40, 40, 0.35);
        }
        
        .btn-payment:active {
            transform: translateY(0);
        }
        
        .footer-note {
            text-align: center;
            color: #6c757d;
            font-size: 11px;
            margin-top: 15px;
            line-height: 1.6;
        }
        
        .info-box {
            background: #d1ecf1;
            border: 1px solid #bee5eb;
            border-radius: 12px;
            padding: 20px;
            margin: 30px auto;
            max-width: 1200px;
            color: #0c5460;
        }
        
        .info-box strong {
            display: block;
            margin-bottom: 10px;
            font-size: 16px;
        }
        
        @media (max-width: 900px) {
            .grid-container {
                grid-template-columns: 1fr;
            }
        }
        
        @media (max-width: 600px) {
            .container {
                padding: 25px 15px;
            }
            
            .payment-card .amount {
                font-size: 36px;
            }
        }
    </style>
</head>
<body>
    <div class="main-header">
        <h1>Test de Montos RedSys</h1>
    </div>



    <div class="grid-container">
<?php
// ============================================================================
// CONFIGURACIÓN REDSYS (TU CONFIGURACIÓN EXACTA)
// ============================================================================
$fuc = "367685609";
$terminal = "2";
$moneda = "978";
$clave_secreta = "MpHQtXyJFLI+/v+CBB1G/XeGAHQsBHgL";

$url_ok = "https://www.portesymudanzassaura.com/mudanzas/pago_ok.php";
$url_ko = "https://www.portesymudanzassaura.com/mudanzas/pago_ko.php";
$url_redsys = "https://sis.redsys.es/sis/realizarPago";

// Generar un formulario para cada monto
foreach ($montos_test as $index => $test) {
    $monto_a_pagar = $test['monto'];
    $referencia = 'TEST' . ($index + 1);
    $tipo_pago = 'completo';
    
    // ============================================================================
    // PREPARAR DATOS DEL PAGO (TU CÓDIGO EXACTO)
    // ============================================================================
    
    // Convertir a céntimos
    $amount = strval(intval($monto_a_pagar * 100));
    
    // Generar número de pedido único (12 dígitos)
    $order = str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT) . substr(time(), -8);
    
    // ============================================================================
    // PREPARAR PARÁMETROS (TU CÓDIGO EXACTO)
    // ============================================================================
    $parametros = array(
        "DS_MERCHANT_AMOUNT" => $amount,
        "DS_MERCHANT_ORDER" => $order,
        "DS_MERCHANT_MERCHANTCODE" => $fuc,
        "DS_MERCHANT_CURRENCY" => $moneda,
        "DS_MERCHANT_TRANSACTIONTYPE" => "0",
        "DS_MERCHANT_TERMINAL" => $terminal,
        "DS_MERCHANT_MERCHANTURL" => "https://www.portesymudanzassaura.com/mudanzas/notificacion.php",
        "DS_MERCHANT_URLOK" => $url_ok,
        "DS_MERCHANT_URLKO" => $url_ko
    );
    
    // Codificar parámetros en base64
    $parametros_json = json_encode($parametros);
    $Ds_MerchantParameters = base64_encode($parametros_json);
    
    // ============================================================================
    // GENERAR FIRMA USANDO BIBLIOTECA OFICIAL (TU CÓDIGO EXACTO)
    // ============================================================================
    $Ds_Signature = Signature::createMerchantSignature(
        $clave_secreta,
        $Ds_MerchantParameters,
        $order
    );
    
    ?>
    <div class="container">
        <div class="header">
            <h2><?php echo $test['nombre']; ?></h2>
        </div>
        
        <div class="payment-card">
            <div class="label">Importe a Pagar</div>
            <div class="amount">
                <span class="currency">€</span><?php echo number_format($monto_a_pagar, 2, ',', '.'); ?>
            </div>
        </div>
        
        <div class="details">
            <div class="detail-row">
                <span class="detail-label">Referencia</span>
                <span class="detail-value">#<?php echo htmlspecialchars($referencia); ?></span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Amount</span>
                <span class="detail-value"><?php echo $amount; ?> cts</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Order</span>
                <span class="detail-value"><?php echo $order; ?></span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Terminal</span>
                <span class="detail-value"><?php echo $terminal; ?></span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Firma</span>
                <span class="detail-value">HMAC_SHA512_V2</span>
            </div>
        </div>
        
        <form action="<?php echo $url_redsys; ?>" method="POST" target="_blank" id="paymentForm<?php echo $index; ?>">
            <input type="hidden" name="Ds_SignatureVersion" value="HMAC_SHA512_V2">
            <input type="hidden" name="Ds_MerchantParameters" value="<?php echo $Ds_MerchantParameters; ?>">
            <input type="hidden" name="Ds_Signature" value="<?php echo $Ds_Signature; ?>">
            
            <button type="submit" class="btn-payment">
                🚀 PROBAR <?php echo number_format($monto_a_pagar, 2, ',', '.'); ?>€
            </button>
        </form>
        
        <p class="footer-note">
            Se abrirá en ventana nueva
        </p>
    </div>
    <?php
}
?>
    </div>


</body>
</html>