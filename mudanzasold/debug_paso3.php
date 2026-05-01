<?php
/**
 * TEST SIMPLE - Ver exactamente qué se envía a RedSys
 */

echo "<h1>🔍 Test de Depuración RedSys</h1>";
echo "<hr>";

// Datos de prueba
$amount = 150.50;
$amountCents = intval(round(floatval($amount) * 100));

echo "<h2>1. Conversión del importe</h2>";
echo "Importe original: €" . $amount . "<br>";
echo "Importe en céntimos: " . $amountCents . "<br>";
echo "Verificación: €" . ($amountCents / 100) . "<br>";
echo "<br>";

// Crear parámetros EXACTAMENTE como RedSys los espera
$params = array(
    "Ds_Merchant_Amount" => (string)$amountCents,
    "Ds_Merchant_Order" => "000000123456",
    "Ds_Merchant_MerchantCode" => "367685609",
    "Ds_Merchant_Currency" => "978",
    "Ds_Merchant_TransactionType" => "0",
    "Ds_Merchant_Terminal" => "2",
    "Ds_Merchant_MerchantURL" => "",
    "Ds_Merchant_UrlOK" => "http://localhost/ok.php",
    "Ds_Merchant_UrlKO" => "http://localhost/ko.php"
);

echo "<h2>2. Parámetros a enviar</h2>";
echo "<table border='1' cellpadding='10'>";
echo "<tr><th>Parámetro</th><th>Valor</th><th>Tipo</th></tr>";
foreach ($params as $key => $value) {
    $tipo = gettype($value);
    echo "<tr>";
    echo "<td><strong>" . htmlspecialchars($key) . "</strong></td>";
    echo "<td>" . htmlspecialchars($value) . "</td>";
    echo "<td><em>" . $tipo . "</em></td>";
    echo "</tr>";
}
echo "</table>";
echo "<br>";

// Verificar que Ds_Merchant_Amount es string y no está vacío
echo "<h2>3. Verificaciones críticas</h2>";
if (isset($params['Ds_Merchant_Amount']) && !empty($params['Ds_Merchant_Amount'])) {
    echo "✅ Ds_Merchant_Amount está presente<br>";
    if (is_string($params['Ds_Merchant_Amount'])) {
        echo "✅ Ds_Merchant_Amount es string<br>";
    } else {
        echo "❌ Ds_Merchant_Amount NO es string (es " . gettype($params['Ds_Merchant_Amount']) . ")<br>";
    }
    if ($params['Ds_Merchant_Amount'] > 0) {
        echo "✅ Ds_Merchant_Amount es mayor que 0<br>";
    } else {
        echo "❌ Ds_Merchant_Amount es 0 o negativo<br>";
    }
} else {
    echo "❌ Ds_Merchant_Amount NO está presente o está vacío<br>";
}
echo "<br>";

// Codificar a JSON
$json = json_encode($params);
echo "<h2>4. JSON generado</h2>";
echo "<pre>" . htmlspecialchars($json) . "</pre>";
echo "<br>";

// Codificar a Base64
$base64 = base64_encode($json);
echo "<h2>5. Base64 (primeros 200 caracteres)</h2>";
echo "<pre>" . htmlspecialchars(substr($base64, 0, 200)) . "...</pre>";
echo "<br>";

// Decodificar de vuelta para verificar
$jsonDecoded = base64_decode($base64);
$paramsDecoded = json_decode($jsonDecoded, true);

echo "<h2>6. Verificación: Decodificar de vuelta</h2>";
echo "<table border='1' cellpadding='10'>";
echo "<tr><th>Parámetro</th><th>Valor Original</th><th>Valor Decodificado</th><th>¿Coincide?</th></tr>";
foreach ($params as $key => $value) {
    $decodedValue = isset($paramsDecoded[$key]) ? $paramsDecoded[$key] : 'NO EXISTE';
    $coincide = ($value === $decodedValue) ? '✅' : '❌';
    echo "<tr>";
    echo "<td><strong>" . htmlspecialchars($key) . "</strong></td>";
    echo "<td>" . htmlspecialchars($value) . "</td>";
    echo "<td>" . htmlspecialchars($decodedValue) . "</td>";
    echo "<td>" . $coincide . "</td>";
    echo "</tr>";
}
echo "</table>";
echo "<br>";

// Verificar específicamente el importe
echo "<h2>7. Verificación específica del IMPORTE</h2>";
if (isset($paramsDecoded['Ds_Merchant_Amount'])) {
    $importeDecodificado = $paramsDecoded['Ds_Merchant_Amount'];
    echo "Importe decodificado: " . htmlspecialchars($importeDecodificado) . "<br>";
    echo "Importe en euros: €" . ($importeDecodificado / 100) . "<br>";
    
    if ($importeDecodificado == $amountCents) {
        echo "✅ <strong style='color: green;'>EL IMPORTE SE ESTÁ CODIFICANDO CORRECTAMENTE</strong><br>";
    } else {
        echo "❌ <strong style='color: red;'>ERROR: El importe no coincide</strong><br>";
    }
} else {
    echo "❌ <strong style='color: red;'>ERROR: Ds_Merchant_Amount no existe después de decodificar</strong><br>";
}
echo "<br>";

echo "<h2>8. Conclusión</h2>";
echo "<p>Si todos los checks anteriores son ✅, entonces el problema NO está en la codificación de PHP.</p>";
echo "<p>El problema estaría en:</p>";
echo "<ul>";
echo "<li>Los nombres de los parámetros no son exactamente los que RedSys espera</li>";
echo "<li>La configuración del terminal en RedSys</li>";
echo "<li>Alguna validación adicional en el lado de RedSys</li>";
echo "</ul>";

echo "<hr>";
echo "<h2>📋 SIGUIENTE PASO</h2>";
echo "<p>Revisa el <strong>código fuente</strong> de la página de error de RedSys:</p>";
echo "<ol>";
echo "<li>Cuando veas el error en RedSys (Importe 0,00)</li>";
echo "<li>Haz clic derecho → Ver código fuente</li>";
echo "<li>Busca la línea que empieza con: <code>&lt;!--SIS</code></li>";
echo "<li>Copia ese código de error completo</li>";
echo "</ol>";

?>

<style>
    body {
        font-family: Arial, sans-serif;
        padding: 20px;
        max-width: 1200px;
        margin: 0 auto;
    }
    h1 { color: #00a8e1; }
    h2 { color: #333; margin-top: 30px; border-bottom: 2px solid #00a8e1; padding-bottom: 5px; }
    table { width: 100%; border-collapse: collapse; }
    th { background: #00a8e1; color: white; padding: 10px; }
    td { padding: 8px; }
    pre { background: #f5f5f5; padding: 15px; border-radius: 5px; overflow-x: auto; }
</style>