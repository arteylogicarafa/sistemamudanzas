<?php
/**
 * Script para encontrar dónde están los logs de PHP
 * Sube este archivo a tu servidor y accede desde el navegador
 */

echo "<h1>🔍 Ubicación de los logs de PHP</h1>";

// 1. Configuración de error_log en php.ini
$error_log = ini_get('error_log');
echo "<h2>1. Configuración error_log en php.ini:</h2>";
echo "<p><strong>$error_log</strong></p>";

// 2. Ubicaciones comunes
echo "<h2>2. Ubicaciones comunes de logs:</h2>";
$ubicaciones_comunes = [
    '/var/log/apache2/error.log',
    '/var/log/httpd/error_log',
    '/var/log/php_errors.log',
    '/var/log/php/error.log',
    '/tmp/php_errors.log',
    getcwd() . '/error_log',
    getcwd() . '/php_errors.log',
];

echo "<ul>";
foreach ($ubicaciones_comunes as $ubicacion) {
    if (file_exists($ubicacion)) {
        echo "<li style='color: green;'>✅ <strong>$ubicacion</strong> (existe)</li>";
    } else {
        echo "<li style='color: gray;'>❌ $ubicacion (no existe)</li>";
    }
}
echo "</ul>";

// 3. Información del servidor
echo "<h2>3. Información del servidor:</h2>";
echo "<p><strong>DOCUMENT_ROOT:</strong> " . $_SERVER['DOCUMENT_ROOT'] . "</p>";
echo "<p><strong>Directorio actual:</strong> " . getcwd() . "</p>";
echo "<p><strong>Usuario PHP:</strong> " . get_current_user() . "</p>";

// 4. Test de escritura
echo "<h2>4. Probar escribir log:</h2>";
error_log("🧪 TEST DE LOG - " . date('Y-m-d H:i:s'));
echo "<p>Se ha intentado escribir un log de prueba. Busca '🧪 TEST DE LOG' en tus archivos de log.</p>";

// 5. Mostrar phpinfo (comentado por seguridad)
// echo "<h2>5. PHP Info completo:</h2>";
// phpinfo();
?>
