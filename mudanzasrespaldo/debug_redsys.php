<?php
// ============================================================================
// DEBUG ULTRA DETALLADO - Comparación con manual RedSys
// ============================================================================

$fuc = "367685609";
$terminal = "2";
$moneda = "978";
$clave_secreta = "sq7HjrUOBfKmC576ILgskD5srU870gJ7";

$amount = "7472";
$order = str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT) . substr(time(), -8);

$url_ok = "https://mudanzas.cocolytics.com/mudanzas/pago_ok.php";
$url_ko = "https://mudanzas.cocolytics.com/mudanzas/pago_ko.php";

// ============================================================================
// PASO 1: CREAR JSON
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

$parametros_json = json_encode($parametros);
$Ds_MerchantParameters = base64_encode($parametros_json);

// ============================================================================
// PASO 2: CALCULAR FIRMA - Método 1 (actual)
// ============================================================================
$key = base64_decode($clave_secreta);
$cipher = "des-ede3-cbc";
$iv = "\0\0\0\0\0\0\0\0";
$claveOperacion = openssl_encrypt($order, $cipher, $key, OPENSSL_RAW_DATA, $iv);
$firma = hash_hmac('sha256', $Ds_MerchantParameters, $claveOperacion, true);
$Ds_Signature = base64_encode($firma);

// ============================================================================
// PASO 3: CALCULAR FIRMA - Método 2 (alternativo sin flags)
// ============================================================================
$claveOperacion2 = openssl_encrypt($order, $cipher, $key, 0, $iv);
$firma2 = hash_hmac('sha256', $Ds_MerchantParameters, $claveOperacion2, true);
$Ds_Signature2 = base64_encode($firma2);

// ============================================================================
// PASO 4: MOSTRAR TODO
// ============================================================================
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Debug RedSys - Análisis Completo</title>
    <style>
        body {
            font-family: 'Courier New', monospace;
            padding: 20px;
            background: #1e1e1e;
            color: #d4d4d4;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        h1, h2 {
            color: #4ec9b0;
            border-bottom: 2px solid #4ec9b0;
            padding-bottom: 10px;
        }
        .section {
            background: #252526;
            padding: 20px;
            margin: 20px 0;
            border-left: 4px solid #007acc;
            border-radius: 5px;
        }
        .ok {
            color: #4ec9b0;
        }
        .error {
            color: #f48771;
        }
        .warning {
            color: #dcdcaa;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 10px 0;
        }
        table td {
            padding: 8px;
            border: 1px solid #3e3e42;
            vertical-align: top;
        }
        table td:first-child {
            background: #2d2d30;
            font-weight: bold;
            width: 200px;
            color: #4ec9b0;
        }
        code {
            background: #1e1e1e;
            padding: 2px 6px;
            border-radius: 3px;
            color: #ce9178;
            word-break: break-all;
        }
        .hex {
            font-family: 'Courier New', monospace;
            background: #1e1e1e;
            padding: 10px;
            border-radius: 5px;
            overflow-x: auto;
            color: #9cdcfe;
        }
        button {
            background: #007acc;
            color: white;
            padding: 15px 30px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            margin: 10px 5px;
        }
        button:hover {
            background: #005a9e;
        }
        .compare {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        .compare > div {
            background: #2d2d30;
            padding: 15px;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔍 DEBUG REDSYS - ANÁLISIS COMPLETO</h1>

        <div class="section">
            <h2>📋 DATOS BÁSICOS</h2>
            <table>
                <tr>
                    <td>Comercio (FUC)</td>
                    <td><code><?php echo $fuc; ?></code></td>
                </tr>
                <tr>
                    <td>Terminal</td>
                    <td><code><?php echo $terminal; ?></code></td>
                </tr>
                <tr>
                    <td>Número de pedido</td>
                    <td><code><?php echo $order; ?></code> <span class="ok">(<?php echo strlen($order); ?> dígitos)</span></td>
                </tr>
                <tr>
                    <td>Importe</td>
                    <td><code><?php echo $amount; ?></code> centavos = <span class="ok"><?php echo number_format($amount/100, 2); ?> EUR</span></td>
                </tr>
                <tr>
                    <td>Clave secreta</td>
                    <td><code><?php echo $clave_secreta; ?></code></td>
                </tr>
            </table>
        </div>

        <div class="section">
            <h2>🔧 PASO 1: JSON (Manual página 11)</h2>
            <table>
                <tr>
                    <td>JSON generado</td>
                    <td><code><?php echo htmlspecialchars($parametros_json); ?></code></td>
                </tr>
                <tr>
                    <td>Longitud</td>
                    <td><?php echo strlen($parametros_json); ?> caracteres</td>
                </tr>
                <tr>
                    <td>Formato válido</td>
                    <td><?php echo json_last_error() === JSON_ERROR_NONE ? '<span class="ok">✓ Sí</span>' : '<span class="error">✗ No</span>'; ?></td>
                </tr>
            </table>
        </div>

        <div class="section">
            <h2>🔐 PASO 2: BASE64 (Manual página 11)</h2>
            <table>
                <tr>
                    <td>Ds_MerchantParameters</td>
                    <td><code><?php echo $Ds_MerchantParameters; ?></code></td>
                </tr>
                <tr>
                    <td>Longitud</td>
                    <td><?php echo strlen($Ds_MerchantParameters); ?> caracteres</td>
                </tr>
                <tr>
                    <td>Tiene retornos de carro</td>
                    <td><?php echo (strpos($Ds_MerchantParameters, "\n") !== false || strpos($Ds_MerchantParameters, "\r") !== false) ? '<span class="error">✗ SÍ (ERROR)</span>' : '<span class="ok">✓ NO (Correcto)</span>'; ?></td>
                </tr>
                <tr>
                    <td>Decodifica OK</td>
                    <td><?php echo base64_decode($Ds_MerchantParameters) === $parametros_json ? '<span class="ok">✓ Sí</span>' : '<span class="error">✗ No</span>'; ?></td>
                </tr>
            </table>
        </div>

        <div class="section">
            <h2>✍️ PASO 3: FIRMA (Manual página 12-13)</h2>
            
            <h3>3.1 - Decodificar clave</h3>
            <table>
                <tr>
                    <td>Clave original (Base64)</td>
                    <td><code><?php echo $clave_secreta; ?></code></td>
                </tr>
                <tr>
                    <td>Clave decodificada (HEX)</td>
                    <td><code><?php echo bin2hex($key); ?></code></td>
                </tr>
                <tr>
                    <td>Longitud clave</td>
                    <td><?php echo strlen($key); ?> bytes <?php echo strlen($key) === 24 ? '<span class="ok">(✓ Correcto para 3DES)</span>' : '<span class="error">(✗ Debería ser 24)</span>'; ?></td>
                </tr>
            </table>

            <h3>3.2 - Cifrar pedido con 3DES</h3>
            <table>
                <tr>
                    <td>Número de pedido</td>
                    <td><code><?php echo $order; ?></code></td>
                </tr>
                <tr>
                    <td>Algoritmo</td>
                    <td><code>des-ede3-cbc</code></td>
                </tr>
                <tr>
                    <td>IV (8 bytes cero)</td>
                    <td><code><?php echo bin2hex($iv); ?></code></td>
                </tr>
                <tr>
                    <td>Clave operación (HEX)</td>
                    <td><code><?php echo bin2hex($claveOperacion); ?></code></td>
                </tr>
                <tr>
                    <td>Longitud</td>
                    <td><?php echo strlen($claveOperacion); ?> bytes</td>
                </tr>
            </table>

            <h3>3.3 - HMAC SHA256</h3>
            <table>
                <tr>
                    <td>Entrada (parámetros)</td>
                    <td><code><?php echo substr($Ds_MerchantParameters, 0, 50); ?>...</code></td>
                </tr>
                <tr>
                    <td>Clave HMAC (HEX)</td>
                    <td><code><?php echo substr(bin2hex($claveOperacion), 0, 40); ?>...</code></td>
                </tr>
                <tr>
                    <td>Firma RAW (HEX)</td>
                    <td><code><?php echo bin2hex($firma); ?></code></td>
                </tr>
                <tr>
                    <td>Longitud firma</td>
                    <td><?php echo strlen($firma); ?> bytes</td>
                </tr>
            </table>

            <h3>3.4 - Base64 final</h3>
            <table>
                <tr>
                    <td>Ds_Signature (Método 1)</td>
                    <td><code><?php echo $Ds_Signature; ?></code></td>
                </tr>
                <tr>
                    <td>Longitud</td>
                    <td><?php echo strlen($Ds_Signature); ?> caracteres</td>
                </tr>
                <tr>
                    <td>Tiene +/=</td>
                    <td><?php echo (strpos($Ds_Signature, '+') !== false || strpos($Ds_Signature, '/') !== false || strpos($Ds_Signature, '=') !== false) ? '<span class="ok">✓ Sí (Base64 normal)</span>' : '<span class="warning">⚠ No tiene</span>'; ?></td>
                </tr>
            </table>
        </div>

        <div class="section">
            <h2>🧪 COMPARACIÓN CON EJEMPLO DEL MANUAL</h2>
            <p>El manual (página 10) muestra este ejemplo:</p>
            <table>
                <tr>
                    <td>Ejemplo manual</td>
                    <td><code>PqV2+SF6asdasMjXasKJRTh3UIYya1hmU/igHkzhC+R=</code></td>
                </tr>
                <tr>
                    <td>Tu firma</td>
                    <td><code><?php echo $Ds_Signature; ?></code></td>
                </tr>
                <tr>
                    <td>Longitud ejemplo</td>
                    <td>44 caracteres</td>
                </tr>
                <tr>
                    <td>Longitud tuya</td>
                    <td><?php echo strlen($Ds_Signature); ?> caracteres</td>
                </tr>
            </table>
        </div>

        <div class="section">
            <h2>📤 FORMULARIO 1 - MÉTODO ACTUAL</h2>
            <form action="https://sis-t.redsys.es:25443/sis/realizarPago" method="POST" target="_blank">
                <input type="hidden" name="Ds_SignatureVersion" value="HMAC_SHA256_V1">
                <input type="hidden" name="Ds_MerchantParameters" value="<?php echo $Ds_MerchantParameters; ?>">
                <input type="hidden" name="Ds_Signature" value="<?php echo $Ds_Signature; ?>">
                <button type="submit">🚀 PROBAR MÉTODO 1 (OPENSSL_RAW_DATA)</button>
            </form>
        </div>

        <div class="section">
            <h2>📤 FORMULARIO 2 - MÉTODO ALTERNATIVO</h2>
            <p class="warning">Probando sin flag OPENSSL_RAW_DATA</p>
            <form action="https://sis-t.redsys.es:25443/sis/realizarPago" method="POST" target="_blank">
                <input type="hidden" name="Ds_SignatureVersion" value="HMAC_SHA256_V1">
                <input type="hidden" name="Ds_MerchantParameters" value="<?php echo $Ds_MerchantParameters; ?>">
                <input type="hidden" name="Ds_Signature" value="<?php echo $Ds_Signature2; ?>">
                <button type="submit">🧪 PROBAR MÉTODO 2 (Sin OPENSSL_RAW_DATA)</button>
            </form>
            <table>
                <tr>
                    <td>Firma Método 2</td>
                    <td><code><?php echo $Ds_Signature2; ?></code></td>
                </tr>
            </table>
        </div>

        <div class="section">
            <h2>💾 COPIAR PARA ENVIAR A REDSYS</h2>
            <textarea style="width: 100%; height: 150px; background: #1e1e1e; color: #d4d4d4; border: 1px solid #007acc; padding: 10px; font-family: 'Courier New', monospace;">
INFORMACIÓN PARA SOPORTE REDSYS:

Comercio: <?php echo $fuc; ?>

Terminal: <?php echo $terminal; ?>

Número de pedido: <?php echo $order; ?>

Importe: <?php echo $amount; ?> centavos (<?php echo number_format($amount/100, 2); ?> EUR)

Ds_MerchantParameters:
<?php echo $Ds_MerchantParameters; ?>

Ds_Signature:
<?php echo $Ds_Signature; ?>

JSON decodificado:
<?php echo $parametros_json; ?>

Clave cifrada (HEX):
<?php echo bin2hex($claveOperacion); ?>

Firma RAW (HEX):
<?php echo bin2hex($firma); ?>
            </textarea>
        </div>

    </div>
</body>
</html>