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
$monto_a_pagar = $_SESSION['monto_a_pagar'] ?? 999.72;
$tipo_pago = $_SESSION['tipo_pago_actual'] ?? 'completo';

// ============================================================================
// CONFIGURACIÓN REDSYS
// ============================================================================
$fuc = "367685609";
$terminal = "2";
$moneda = "978";
$clave_secreta = "MpHQtXyJFLI+/v+CBB1G/XeGAHQsBHgL";

// URLs de retorno
$url_ok = "https://www.portesymudanzassaura.com/mudanzas/pago_ok.php";
$url_ko = "https://www.portesymudanzassaura.com/mudanzas/pago_ko.php";

// URL de RedSys TEST
$url_redsys = "https://sis.redsys.es/sis/realizarPago";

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
    "DS_MERCHANT_MERCHANTURL" => "https://www.portesymudanzassaura.com/mudanzas/notificacion.php",
    "DS_MERCHANT_URLOK" => $url_ok,
    "DS_MERCHANT_URLKO" => $url_ko
);

// Codificar parámetros en base64
$parametros_json = json_encode($parametros);
$Ds_MerchantParameters = Utils::base64_url_encode_safe($parametros_json);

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
    <title>Procesar Pago - Portes y Mudanzas Saura</title>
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
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        
        .container {
            background: white;
            border-radius: 24px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.08);
            padding: 50px 40px;
            max-width: 600px;
            width: 100%;
        }
        
        .header {
            text-align: center;
            margin-bottom: 40px;
        }
        
        .header h1 {
            color: linear-gradient(135deg, #e92828 0%, #c21b1b 100%);   
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 12px;
        }
        
        .header p {
            color: #6c757d;
            font-size: 16px;
        }
        
        .payment-card {
            background: linear-gradient(135deg, #e92828 0%, #c21b1b 100%);
            border-radius: 20px;
            padding: 40px 30px;
            margin: 30px 0;
            box-shadow: 0 8px 24px rgba(233, 40, 40, 0.2);
            text-align: center;
        }
        
        .payment-card .label {
            color: rgba(255, 255, 255, 0.9);
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin-bottom: 15px;
            font-weight: 600;
        }
        
        .payment-card .amount {
            font-size: 56px;
            font-weight: 700;
            color: white;
            margin: 15px 0;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        
        .payment-card .currency {
            font-size: 32px;
        }
        
        .details {
            background: #f8f9fa;
            border-radius: 16px;
            padding: 30px;
            margin: 30px 0;
        }
        
        .detail-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 16px 0;
            border-bottom: 1px solid #e9ecef;
        }
        
        .detail-row:last-child {
            border-bottom: none;
        }
        
        .detail-label {
            color: #6c757d;
            font-size: 15px;
            font-weight: 500;
        }
        
        .detail-value {
            color: #1a1a1a;
            font-size: 15px;
            font-weight: 600;
            font-family: 'Courier New', monospace;
        }
        
        .security-badge {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-radius: 12px;
            padding: 20px;
            margin: 25px 0;
            text-align: center;
        }
        
        .security-badge .icon {
            font-size: 32px;
            margin-bottom: 10px;
        }
        
        .security-badge p {
            color: #495057;
            font-size: 14px;
            line-height: 1.6;
        }
        
        .security-badge strong {
            color: #1a1a1a;
        }
        
        .btn-payment {
            background: linear-gradient(135deg, #e92828 0%, #c21b1b 100%);
            color: white;
            padding: 20px 40px;
            border: none;
            border-radius: 16px;
            font-size: 18px;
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
        
        .btn-payment .icon {
            margin-right: 10px;
            font-size: 20px;
        }
        
        .footer-note {
            text-align: center;
            color: #6c757d;
            font-size: 13px;
            margin-top: 25px;
            line-height: 1.6;
        }
        
        @media (max-width: 600px) {
            .container {
                padding: 40px 25px;
            }
            
            .payment-card .amount {
                font-size: 48px;
            }
            
            .header h1 {
                font-size: 28px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Confirmar Pago</h1>
            <p>Revisa los detalles antes de proceder</p>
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
                <span class="detail-label">Tipo de Pago</span>
                <span class="detail-value"><?php echo $tipo_pago === 'completo' ? 'Pago Completo' : 'Reserva 30%'; ?></span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Número de Pedido</span>
                <span class="detail-value"><?php echo $order; ?></span>
            </div>
        </div>
        
        <div class="security-badge">
            <div class="icon">🔒</div>
            <p><strong>Pago 100% Seguro</strong><br>
            Tu información está protegida con encriptación SSL</p>
        </div>
        
        <form action="<?php echo $url_redsys; ?>" method="POST" id="paymentForm">
            <input type="hidden" name="Ds_SignatureVersion" value="HMAC_SHA512_V2">
            <input type="hidden" name="Ds_MerchantParameters" value="<?php echo $Ds_MerchantParameters; ?>">
            <input type="hidden" name="Ds_Signature" value="<?php echo $Ds_Signature; ?>">
            
            <button type="submit" class="btn-payment">
                <span class="icon">→</span>Continuar al Pago Seguro
            </button>
        </form>
        
        <p class="footer-note">
            Serás redirigido a la pasarela de pago segura de RedSys<br>
            para completar tu transacción
        </p>
    </div>

    <script>
        document.getElementById('paymentForm').addEventListener('submit', function(e) {
            console.log('Procesando pago...');
            console.log('Referencia:', '<?php echo $referencia; ?>');
            console.log('Order:', '<?php echo $order; ?>');
        });
    </script>
</body>
</html>