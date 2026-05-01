<?php
// test_email.php
// Archivo para probar si el servidor puede enviar emails

echo "<h2>Test de envío de email</h2>";
echo "<hr>";

$email_destino = "info@portesymudanzassaura.com";
$asunto = "Test de email desde el servidor";
$mensaje = "Este es un email de prueba para verificar que el servidor puede enviar correos.";
$headers = "From: test@portesymudanzassaura.com\r\n";
$headers .= "Reply-To: test@portesymudanzassaura.com\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

echo "<p><strong>Enviando email a:</strong> " . $email_destino . "</p>";
echo "<p><strong>Asunto:</strong> " . $asunto . "</p>";
echo "<hr>";

if (mail($email_destino, $asunto, $mensaje, $headers)) {
    echo "<p style='color: green; font-weight: bold;'>✅ EMAIL ENVIADO CORRECTAMENTE</p>";
    echo "<p>Verifica tu bandeja de entrada (y la carpeta de spam) en: " . $email_destino . "</p>";
} else {
    echo "<p style='color: red; font-weight: bold;'>❌ ERROR AL ENVIAR EMAIL</p>";
    echo "<p>Posibles causas:</p>";
    echo "<ul>";
    echo "<li>La función mail() no está habilitada en el servidor</li>";
    echo "<li>El servidor necesita configuración SMTP</li>";
    echo "<li>Falta configuración de DNS (SPF/DKIM)</li>";
    echo "</ul>";
    echo "<p><strong>Solución:</strong> Contacta con tu proveedor de hosting para activar el envío de emails.</p>";
}

echo "<hr>";
echo "<h3>Información del servidor:</h3>";
echo "<ul>";
echo "<li><strong>PHP Version:</strong> " . phpversion() . "</li>";
echo "<li><strong>Server:</strong> " . $_SERVER['SERVER_SOFTWARE'] . "</li>";
echo "<li><strong>Host:</strong> " . $_SERVER['HTTP_HOST'] . "</li>";
echo "</ul>";

// Verificar si la función mail existe
if (function_exists('mail')) {
    echo "<p style='color: green;'>✅ La función mail() está disponible</p>";
} else {
    echo "<p style='color: red;'>❌ La función mail() NO está disponible</p>";
}
?>
