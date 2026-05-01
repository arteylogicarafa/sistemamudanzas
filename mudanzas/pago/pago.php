<?php
// Activar reporte de errores para debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Verificar si existe la librería
if (!file_exists('signatureUtils/signature.php')) {
    die('<h1>Error: No se encuentra la librería signatureUtils/signature.php</h1>
         <p>Por favor, asegúrate de que la carpeta signatureUtils existe en el mismo directorio.</p>');
}

// Se incluye la librería
include 'signatureUtils/signature.php';

// Verificar que las clases existen
if (!class_exists('Signature') || !class_exists('Utils')) {
    die('<h1>Error: Las clases Signature o Utils no están disponibles</h1>');
}

// Datos de configuración actualizados
$version = "HMAC_SHA256_V1";  // CORREGIDO: V1 no V2
$kc = 'sq7HjrUOBfKmC576ILgskD5srU870gJ7'; // Clave secreta

// Parámetros del comercio
$fuc = "367685609"; // Número de Comercio
$terminal = "2"; // Número de terminal
$moneda = "978"; // EUR
$transactionType = "0"; // Autorización
$url = ""; // URL para recibir notificaciones del pago

// Monto por defecto (en céntimos: 145 = 1.45€)
$amount = isset($_POST['amount']) ? $_POST['amount'] : "145";

// URLs de respuesta - versión simplificada
$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
$host = $_SERVER['HTTP_HOST'];
$uri = $_SERVER['REQUEST_URI'];
$currentUrl = $protocol . "://" . $host . $uri;
$pos = strpos($currentUrl, basename(__FILE__));
$urlOKKO = $pos !== false ? substr($currentUrl, 0, $pos) . "ejemploRecepcionaPet.php" : "";

// Procesar el formulario si se envió
$params = null;
$signature = null;
$error = null;
$data = null;
$order = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['process_payment'])) {
    try {
        // Generar número de pedido (10 dígitos)
        $order = substr(time(), -10);
        
        // Se rellenan los campos
        $data = array(
            "DS_MERCHANT_AMOUNT" => $amount,
            "DS_MERCHANT_ORDER" => $order,
            "DS_MERCHANT_MERCHANTCODE" => $fuc,
            "DS_MERCHANT_CURRENCY" => $moneda,
            "DS_MERCHANT_TRANSACTIONTYPE" => $transactionType,
            "DS_MERCHANT_TERMINAL" => $terminal,
            "DS_MERCHANT_MERCHANTURL" => $url,
            "DS_MERCHANT_URLOK" => $urlOKKO,
            "DS_MERCHANT_URLKO" => $urlOKKO
        );

        // USAR LA LIBRERÍA que ya corregimos
        $params = Utils::base64_url_encode_safe(json_encode($data));
        $signature = Signature::createMerchantSignature($kc, $params, $order);
        
     

      
        
    } catch (Exception $e) {
        $error = "Error al procesar: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pago con RedSys</title>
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
            max-width: 500px;
            width: 100%;
        }
        
        h1 {
            color: #333;
            margin-bottom: 10px;
            font-size: 28px;
            text-align: center;
        }
        
        .subtitle {
            color: #666;
            text-align: center;
            margin-bottom: 30px;
            font-size: 14px;
        }
        
        .form-group {
            margin-bottom: 25px;
        }
        
        label {
            display: block;
            color: #555;
            font-weight: 600;
            margin-bottom: 8px;
            font-size: 14px;
        }
        
        input[type="text"],
        input[type="number"] {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 16px;
            transition: all 0.3s;
        }
        
        input[type="text"]:focus,
        input[type="number"]:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        
        .amount-info {
            font-size: 12px;
            color: #999;
            margin-top: 5px;
        }
        
        .btn {
            width: 100%;
            padding: 15px;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            margin-bottom: 15px;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
        }
        
        .btn-secondary {
            background: #f5f5f5;
            color: #666;
        }
        
        .btn-secondary:hover {
            background: #e0e0e0;
        }
        
        .payment-form {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            margin-top: 20px;
        }
        
        .payment-form h2 {
            color: #333;
            font-size: 18px;
            margin-bottom: 15px;
        }
        
        .hidden-field {
            font-size: 12px;
            margin-bottom: 10px;
            word-break: break-all;
        }
        
        .hidden-field strong {
            color: #667eea;
        }
        
        .info-box {
            background: #e3f2fd;
            border-left: 4px solid #2196F3;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        
        .info-box p {
            color: #1976D2;
            font-size: 14px;
            margin: 0;
        }
        
        .error-box {
            background: #ffebee;
            border-left: 4px solid #f44336;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        
        .error-box p {
            color: #c62828;
            font-size: 14px;
            margin: 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>💳 Pago con RedSys</h1>
        <p class="subtitle">Introduce el monto y procede al pago seguro</p>
        
        <div class="info-box">
            <p><strong>ℹ️ Entorno:</strong> TEST - Comercio: <?php echo htmlspecialchars($fuc); ?> | Terminal: <?php echo htmlspecialchars($terminal); ?></p>
        </div>
        
        <?php if ($error): ?>
        <div class="error-box">
            <p><strong>⚠️ Error:</strong> <?php echo htmlspecialchars($error); ?></p>
        </div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label for="amount">Monto a pagar (en céntimos)</label>
                <input 
                    type="number" 
                    id="amount" 
                    name="amount" 
                    value="<?php echo htmlspecialchars($amount); ?>" 
                    required
                    min="1"
                    step="1"
                >
                <div class="amount-info">
                    💡 Ejemplo: 145 céntimos = 1,45€ | 10000 céntimos = 100,00€
                </div>
            </div>
            
            <button type="submit" name="process_payment" class="btn btn-primary">
                🔒 Procesar Pago
            </button>
        </form>
        
        <?php if ($params && $signature && !$error): ?>
        <div class="payment-form">
            <h2>✅ Redirigiendo a RedSys...</h2>
            
            <form name="redsysForm" id="redsysForm" action="https://sis-t.redsys.es:25443/sis/realizarPago" method="POST">
                <input type="hidden" name="Ds_SignatureVersion" value="<?php echo htmlspecialchars($version); ?>">
                <input type="hidden" name="Ds_MerchantParameters" value="<?php echo htmlspecialchars($params); ?>">
                <input type="hidden" name="Ds_Signature" value="<?php echo htmlspecialchars($signature); ?>">
                
                <div class="hidden-field">
                    <strong>Pedido:</strong> <?php echo htmlspecialchars($order); ?>
                </div>
                <div class="hidden-field">
                    <strong>Monto:</strong> <?php echo number_format($amount / 100, 2, ',', '.'); ?>€
                </div>
                
                <button type="submit" class="btn btn-primary">
                    🚀 Ir a la Pasarela de Pago
                </button>
                <button type="button" onclick="location.reload()" class="btn btn-secondary">
                    ← Cancelar
                </button>
            </form>
            
            <script>
                // Auto-submit después de 2 segundos
                setTimeout(function() {
                    document.getElementById('redsysForm').submit();
                }, 2000);
            </script>
        </div>
        <?php endif; ?>
    </div>
</body>
</html>