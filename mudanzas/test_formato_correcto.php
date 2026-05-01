<?php
// ==================================================
// TEST COMPARATIVO - MAYÚSCULAS vs CAMELCASE
// ==================================================

echo "<h1>🔍 TEST: Diferencia entre formatos</h1>";
echo "<style>
body { font-family: Arial, sans-serif; padding: 20px; max-width: 1200px; margin: 0 auto; }
.comparison { display: flex; gap: 20px; margin: 20px 0; }
.box { flex: 1; padding: 20px; border-radius: 5px; }
.wrong { background: #ffebee; border: 2px solid #f44336; }
.correct { background: #e8f5e9; border: 2px solid #4CAF50; }
pre { background: white; padding: 15px; border-radius: 5px; overflow-x: auto; }
h3 { margin-top: 0; }
.highlight { background: yellow; font-weight: bold; }
</style>";

// CONFIGURACIÓN
$merchantCode = "327234688";
$terminal = "1";
$merchantKey = "sq7HjrUOBfKmC576ILgskD5srU870gJ7";
$amount = "100";
$order = "001761602632";

echo "<h2>📊 Comparación de formatos</h2>";

// FORMATO 1: MAYÚSCULAS (el que estábamos usando - INCORRECTO)
$params_mayusculas = array(
    "DS_MERCHANT_AMOUNT" => $amount,
    "DS_MERCHANT_ORDER" => $order,
    "DS_MERCHANT_MERCHANTCODE" => $merchantCode,
    "DS_MERCHANT_CURRENCY" => "978",
    "DS_MERCHANT_TRANSACTIONTYPE" => "0",
    "DS_MERCHANT_TERMINAL" => $terminal
);

// FORMATO 2: CAMELCASE (según documentación - CORRECTO)
$params_camelcase = array(
    "Ds_Merchant_Amount" => $amount,
    "Ds_Merchant_Order" => $order,
    "Ds_Merchant_MerchantCode" => $merchantCode,
    "Ds_Merchant_Currency" => "978",
    "Ds_Merchant_TransactionType" => "0",
    "Ds_Merchant_Terminal" => $terminal
);

echo "<div class='comparison'>";

// COLUMNA IZQUIERDA - INCORRECTO
echo "<div class='box wrong'>";
echo "<h3>❌ FORMATO MAYÚSCULAS (INCORRECTO)</h3>";
echo "<p><strong>Este es el que daba error SIS0042</strong></p>";
$json1 = json_encode($params_mayusculas, JSON_PRETTY_PRINT);
echo "<pre>" . htmlspecialchars($json1) . "</pre>";
$base64_1 = base64_encode(json_encode($params_mayusculas));
echo "<p><strong>Base64:</strong></p>";
echo "<pre style='font-size: 10px;'>" . chunk_split($base64_1, 60) . "</pre>";
echo "</div>";

// COLUMNA DERECHA - CORRECTO
echo "<div class='box correct'>";
echo "<h3>✅ FORMATO CAMELCASE (CORRECTO)</h3>";
echo "<p><strong>Este es el formato que usa RedSys</strong></p>";
$json2 = json_encode($params_camelcase, JSON_PRETTY_PRINT);
echo "<pre>" . htmlspecialchars($json2) . "</pre>";
$base64_2 = base64_encode(json_encode($params_camelcase));
echo "<p><strong>Base64:</strong></p>";
echo "<pre style='font-size: 10px;'>" . chunk_split($base64_2, 60) . "</pre>";
echo "</div>";

echo "</div>";

// DIFERENCIAS CLAVE
echo "<h2>🔑 Diferencias clave:</h2>";
echo "<table border='1' cellpadding='10' style='width: 100%; border-collapse: collapse;'>";
echo "<tr style='background: #f5f5f5;'>
        <th>Parámetro</th>
        <th style='background: #ffebee;'>❌ Incorrecto (Mayúsculas)</th>
        <th style='background: #e8f5e9;'>✅ Correcto (CamelCase)</th>
      </tr>";

$comparaciones = [
    "Importe" => ["DS_MERCHANT_AMOUNT", "Ds_Merchant_Amount"],
    "Pedido" => ["DS_MERCHANT_ORDER", "Ds_Merchant_Order"],
    "Comercio" => ["DS_MERCHANT_MERCHANTCODE", "Ds_Merchant_MerchantCode"],
    "Moneda" => ["DS_MERCHANT_CURRENCY", "Ds_Merchant_Currency"],
    "Tipo trans." => ["DS_MERCHANT_TRANSACTIONTYPE", "Ds_Merchant_TransactionType"],
    "Terminal" => ["DS_MERCHANT_TERMINAL", "Ds_Merchant_Terminal"]
];

foreach ($comparaciones as $nombre => $valores) {
    echo "<tr>";
    echo "<td><strong>$nombre</strong></td>";
    echo "<td style='font-family: monospace; background: #ffebee;'>" . $valores[0] . "</td>";
    echo "<td style='font-family: monospace; background: #e8f5e9;'>" . $valores[1] . "</td>";
    echo "</tr>";
}

echo "</table>";

// GENERAR FIRMA PARA FORMATO CORRECTO
echo "<h2>🔐 Firma para formato CamelCase:</h2>";

$paramsJson = json_encode($params_camelcase);
$paramsBase64 = base64_encode($paramsJson);

$key = base64_decode($merchantKey);
$iv = "\0\0\0\0\0\0\0\0";
$encrypted = openssl_encrypt($order, 'DES-EDE3-CBC', $key, OPENSSL_RAW_DATA, $iv);
$signature = hash_hmac('sha256', $paramsBase64, $encrypted, true);
$signatureBase64 = base64_encode($signature);

echo "<pre>";
echo "Ds_MerchantParameters: " . $paramsBase64 . "\n\n";
echo "Ds_Signature: " . $signatureBase64;
echo "</pre>";

// FORMULARIO DE PRUEBA
echo "<h2>🧪 Probar con formato correcto:</h2>";
echo "<p>Haz clic en el botón para enviar con el formato CamelCase correcto:</p>";
?>

<form action="https://sis-t.redsys.es:25443/sis/realizarPago" method="POST" style="background: #e8f5e9; padding: 20px; border-radius: 5px;">
    <input type="hidden" name="Ds_SignatureVersion" value="HMAC_SHA256_V1"/>
    <input type="hidden" name="Ds_MerchantParameters" value="<?php echo $paramsBase64; ?>"/>
    <input type="hidden" name="Ds_Signature" value="<?php echo $signatureBase64; ?>"/>
    
    <button type="submit" style="background: #4CAF50; color: white; padding: 15px 30px; border: none; border-radius: 5px; font-size: 16px; cursor: pointer;">
        🔒 Probar Pago con Formato CORRECTO
    </button>
</form>

<?php
echo "<h2>📚 Referencia de la documentación:</h2>";
echo "<p>Según la documentación oficial de RedSys (sección 3.5.1), la librería usa:</p>";
echo "<pre>";
echo '$miObj->setParameter("Ds_Merchant_Amount", $amount);
$miObj->setParameter("Ds_Merchant_Order", $id);
$miObj->setParameter("Ds_Merchant_MerchantCode", $fuc);';
echo "</pre>";
echo "<p><strong>Nota:</strong> Aunque internamente la librería puede usar mayúsculas, el JSON final que se envía a RedSys DEBE usar CamelCase.</p>";
?>
