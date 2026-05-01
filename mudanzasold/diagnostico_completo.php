<?php
// ==================================================
// DIAGNÓSTICO COMPLETO - SIS0042
// ==================================================

error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<!DOCTYPE html>
<html>
<head>
    <meta charset='UTF-8'>
    <title>Diagnóstico Completo RedSys</title>
    <style>
        body { font-family: monospace; padding: 20px; background: #f5f5f5; }
        .section { background: white; padding: 20px; margin: 20px 0; border-radius: 5px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .ok { color: green; font-weight: bold; }
        .error { color: red; font-weight: bold; }
        pre { background: #f9f9f9; padding: 15px; border-left: 3px solid #4CAF50; overflow-x: auto; }
        .warning { background: #fff3cd; padding: 15px; border-left: 3px solid #ffc107; margin: 10px 0; }
        h2 { color: #2196F3; border-bottom: 2px solid #2196F3; padding-bottom: 10px; }
        .json-viewer { background: #263238; color: #aed581; padding: 15px; border-radius: 5px; }
    </style>
</head>
<body>";

echo "<h1>🔍 DIAGNÓSTICO COMPLETO - ERROR SIS0042</h1>";

// CONFIGURACIÓN
$merchantCode = "327234688";
$terminal = "1";
$merchantKey = "sq7HjrUOBfKmC576ILgskD5srU870gJ7";
$currency = "978";
$transactionType = "0";
$amount = "100";
$order = time();
$order = str_pad($order, 12, '0', STR_PAD_LEFT);

// URLs
$merchantURL = "https://mudanzas.cocolytics.com/mudanzas/notificacion_redsys.php";
$urlOK = "https://mudanzas.cocolytics.com/mudanzas/pago_ok.php";
$urlKO = "https://mudanzas.cocolytics.com/mudanzas/pago_ko.php";

echo "<div class='section'>";
echo "<h2>📋 CONFIGURACIÓN</h2>";
echo "<pre>";
echo "FUC (Código comercio): $merchantCode\n";
echo "Terminal: $terminal\n";
echo "Moneda: $currency (EUR)\n";
echo "Tipo transacción: $transactionType (Autorización)\n";
echo "Importe: $amount céntimos (€" . number_format($amount/100, 2) . ")\n";
echo "Número pedido: $order\n";
echo "Longitud pedido: " . strlen($order) . " caracteres\n";
echo "</pre>";
echo "</div>";

// PRUEBA DE DIFERENTES FORMATOS
$formatos = [
    "Formato 1: CamelCase estándar" => [
        "Ds_Merchant_Amount" => $amount,
        "Ds_Merchant_Order" => $order,
        "Ds_Merchant_MerchantCode" => $merchantCode,
        "Ds_Merchant_Currency" => $currency,
        "Ds_Merchant_TransactionType" => $transactionType,
        "Ds_Merchant_Terminal" => $terminal,
        "Ds_Merchant_MerchantURL" => $merchantURL,
        "Ds_Merchant_UrlOK" => $urlOK,
        "Ds_Merchant_UrlKO" => $urlKO
    ],
    "Formato 2: Todo minúsculas después de Ds_" => [
        "Ds_Merchant_Amount" => $amount,
        "Ds_Merchant_Order" => $order,
        "Ds_Merchant_Merchantcode" => $merchantCode,
        "Ds_Merchant_Currency" => $currency,
        "Ds_Merchant_Transactiontype" => $transactionType,
        "Ds_Merchant_Terminal" => $terminal,
        "Ds_Merchant_Merchanturl" => $merchantURL,
        "Ds_Merchant_Urlok" => $urlOK,
        "Ds_Merchant_Urlko" => $urlKO
    ],
    "Formato 3: Según ejemplos de doc" => [
        "Ds_Merchant_Amount" => $amount,
        "Ds_Merchant_Order" => $order,
        "Ds_Merchant_MerchantCode" => $merchantCode,
        "Ds_Merchant_Currency" => $currency,
        "Ds_Merchant_TransactionType" => $transactionType,
        "Ds_Merchant_Terminal" => $terminal
        // Sin URLs para comparar
    ]
];

foreach ($formatos as $nombre => $params) {
    echo "<div class='section'>";
    echo "<h2>🧪 $nombre</h2>";
    
    // Generar JSON
    $json = json_encode($params, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    echo "<div class='json-viewer'>";
    echo htmlspecialchars($json);
    echo "</div>";
    
    // Base64
    $paramsBase64 = base64_encode(json_encode($params));
    
    // Generar firma
    $key = base64_decode($merchantKey);
    $iv = "\0\0\0\0\0\0\0\0";
    $encrypted = openssl_encrypt($order, 'DES-EDE3-CBC', $key, OPENSSL_RAW_DATA, $iv);
    $signature = hash_hmac('sha256', $paramsBase64, $encrypted, true);
    $signatureBase64 = base64_encode($signature);
    
    echo "<h3>📦 Datos generados:</h3>";
    echo "<pre>";
    echo "<strong>Ds_MerchantParameters (primeros 100 chars):</strong>\n";
    echo substr($paramsBase64, 0, 100) . "...\n\n";
    echo "<strong>Ds_Signature:</strong>\n";
    echo $signatureBase64 . "\n\n";
    echo "<strong>Longitud base64:</strong> " . strlen($paramsBase64) . " caracteres\n";
    echo "<strong>Longitud firma:</strong> " . strlen($signatureBase64) . " caracteres\n";
    echo "</pre>";
    
    // Verificar decodificación
    $decoded = json_decode(base64_decode($paramsBase64), true);
    echo "<h3>🔍 Verificación de decodificación:</h3>";
    if ($decoded && isset($decoded['Ds_Merchant_Amount'])) {
        echo "<p class='ok'>✅ Se puede decodificar correctamente</p>";
        echo "<pre>";
        echo "Importe decodificado: " . $decoded['Ds_Merchant_Amount'] . "\n";
        echo "Pedido decodificado: " . $decoded['Ds_Merchant_Order'] . "\n";
        echo "</pre>";
    } else {
        echo "<p class='error'>❌ Error al decodificar</p>";
    }
    
    echo "</div>";
}

// BUSCAR EN DOCUMENTACIÓN
echo "<div class='section'>";
echo "<h2>📚 Búsqueda en ejemplos de RedSys</h2>";
echo "<div class='warning'>";
echo "<strong>⚠️ IMPORTANTE:</strong> Necesito que busques en el PDF estos ejemplos exactos:\n\n";
echo "1. Busca en el documento 'TPV-Virtual Manual Integración - Redirección V3.0'\n";
echo "2. Ve al ejemplo del formulario de pago (sección 3)\n";
echo "3. Copia EXACTAMENTE el valor de 'Ds_MerchantParameters' del ejemplo\n";
echo "4. Decodifícalo aquí abajo para ver el formato\n";
echo "</div>";
echo "</div>";

// DECODIFICADOR
echo "<div class='section'>";
echo "<h2>🔓 Decodificador de Ds_MerchantParameters</h2>";
echo "<p>Pega aquí el Ds_MerchantParameters del ejemplo de la documentación:</p>";

if (isset($_POST['decode_params'])) {
    $toDecode = $_POST['decode_params'];
    echo "<h3>Resultado:</h3>";
    $decoded = base64_decode($toDecode);
    $json = json_decode($decoded, true);
    
    if ($json) {
        echo "<div class='json-viewer'>";
        echo htmlspecialchars(json_encode($json, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
        echo "</div>";
        
        echo "<h3>📋 Nombres de parámetros encontrados:</h3>";
        echo "<pre>";
        foreach (array_keys($json) as $key) {
            echo "- $key\n";
        }
        echo "</pre>";
    } else {
        echo "<p class='error'>❌ No se pudo decodificar</p>";
    }
}

echo "<form method='POST'>";
echo "<textarea name='decode_params' rows='5' style='width: 100%; font-family: monospace;'></textarea><br><br>";
echo "<button type='submit' style='padding: 10px 20px; background: #4CAF50; color: white; border: none; border-radius: 3px; cursor: pointer;'>Decodificar</button>";
echo "</form>";
echo "</div>";

// VERIFICACIÓN DE CLAVE
echo "<div class='section'>";
echo "<h2>🔐 Verificación de clave SHA-256</h2>";
$keyDecoded = base64_decode($merchantKey);
echo "<pre>";
echo "Clave original: $merchantKey\n";
echo "Longitud clave: " . strlen($merchantKey) . " caracteres\n";
echo "Clave decodificada (hex): " . bin2hex($keyDecoded) . "\n";
echo "Longitud decodificada: " . strlen($keyDecoded) . " bytes\n\n";

if (strlen($keyDecoded) == 24) {
    echo "<span class='ok'>✅ Clave válida (24 bytes = 3DES)</span>\n";
} else {
    echo "<span class='error'>❌ Clave inválida (debe ser 24 bytes)</span>\n";
}
echo "</pre>";
echo "</div>";

// EJEMPLO DE CURL PARA PROBAR
echo "<div class='section'>";
echo "<h2>🌐 Prueba manual con CURL</h2>";
echo "<p>Copia este comando y ejecútalo en tu terminal para ver la respuesta exacta de RedSys:</p>";

$params_test = [
    "Ds_Merchant_Amount" => "100",
    "Ds_Merchant_Order" => $order,
    "Ds_Merchant_MerchantCode" => $merchantCode,
    "Ds_Merchant_Currency" => "978",
    "Ds_Merchant_TransactionType" => "0",
    "Ds_Merchant_Terminal" => "1"
];

$test_base64 = base64_encode(json_encode($params_test));
$key = base64_decode($merchantKey);
$iv = "\0\0\0\0\0\0\0\0";
$encrypted = openssl_encrypt($order, 'DES-EDE3-CBC', $key, OPENSSL_RAW_DATA, $iv);
$test_signature = base64_encode(hash_hmac('sha256', $test_base64, $encrypted, true));

echo "<pre style='background: #263238; color: #aed581; padding: 15px; overflow-x: auto;'>";
echo "curl -X POST 'https://sis-t.redsys.es:25443/sis/realizarPago' \\\n";
echo "  -d 'Ds_SignatureVersion=HMAC_SHA256_V1' \\\n";
echo "  -d 'Ds_MerchantParameters=" . $test_base64 . "' \\\n";
echo "  -d 'Ds_Signature=" . $test_signature . "'";
echo "</pre>";
echo "</div>";

// CONTACTO CON SOPORTE
echo "<div class='section'>";
echo "<h2>📞 ¿Sigues teniendo el error?</h2>";
echo "<div class='warning'>";
echo "<strong>Si después de probar todo sigues con SIS0042, necesitas:</strong>\n\n";
echo "1. Contactar con soporte de CaixaBank/RedSys\n";
echo "2. Verificar que el comercio está activado correctamente\n";
echo "3. Confirmar que la clave SHA-256 es la correcta\n";
echo "4. Verificar que el terminal está habilitado\n\n";
echo "<strong>Teléfono soporte RedSys:</strong> 902 151 530\n";
echo "<strong>Email:</strong> soporte@redsys.es\n";
echo "</div>";
echo "</div>";

echo "</body></html>";
?>
