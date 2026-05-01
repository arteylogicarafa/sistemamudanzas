<?php
/**
 * ARCHIVO DE DIAGNÓSTICO
 * Sube este archivo al servidor y accede a él para ver los errores
 */

// Activar visualización de errores
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

echo "<h1>🔍 Diagnóstico del Sistema</h1>";
echo "<hr>";

// 1. VERIFICAR VERSIÓN DE PHP
echo "<h2>1. Información de PHP</h2>";
echo "Versión de PHP: " . phpversion() . "<br>";
echo "Función mail() disponible: " . (function_exists('mail') ? '✅ Sí' : '❌ No') . "<br>";
echo "<hr>";

// 2. VERIFICAR ARCHIVOS
echo "<h2>2. Verificación de Archivos</h2>";
$archivos_requeridos = [
    'db.php',
    'paso1_mudanza.php',
    'paso2_mudanza.php',
    'paso3_mudanza.php',
    'header.php',
    'enviar_email_cotizacion.php'
];

foreach ($archivos_requeridos as $archivo) {
    if (file_exists($archivo)) {
        echo "✅ $archivo - <span style='color: green;'>EXISTE</span><br>";
    } else {
        echo "❌ $archivo - <span style='color: red;'>NO EXISTE</span><br>";
    }
}
echo "<hr>";

// 3. VERIFICAR CONEXIÓN A BASE DE DATOS
echo "<h2>3. Conexión a Base de Datos</h2>";
if (file_exists('db.php')) {
    try {
        require_once 'db.php';
        $conn = getConnection();
        echo "✅ Conexión a BD: <span style='color: green;'>EXITOSA</span><br>";
        $conn->close();
    } catch (Exception $e) {
        echo "❌ Error de conexión: <span style='color: red;'>" . $e->getMessage() . "</span><br>";
    }
} else {
    echo "❌ No se puede verificar - archivo db.php no existe<br>";
}
echo "<hr>";

// 4. VERIFICAR SESIÓN
echo "<h2>4. Verificación de Sesión</h2>";
session_start();
if (isset($_SESSION)) {
    echo "✅ Sesión: <span style='color: green;'>ACTIVA</span><br>";
    echo "ID de Sesión: " . session_id() . "<br>";
    
    if (isset($_SESSION['paso1'])) {
        echo "✅ Datos paso1: <span style='color: green;'>PRESENTES</span><br>";
    } else {
        echo "⚠️ Datos paso1: <span style='color: orange;'>NO PRESENTES</span><br>";
    }
    
    if (isset($_SESSION['paso2'])) {
        echo "✅ Datos paso2: <span style='color: green;'>PRESENTES</span><br>";
    } else {
        echo "⚠️ Datos paso2: <span style='color: orange;'>NO PRESENTES</span><br>";
    }
} else {
    echo "❌ Sesión: <span style='color: red;'>NO ACTIVA</span><br>";
}
echo "<hr>";

// 5. VERIFICAR PERMISOS
echo "<h2>5. Permisos de Escritura</h2>";
$carpeta_actual = __DIR__;
if (is_writable($carpeta_actual)) {
    echo "✅ Carpeta actual: <span style='color: green;'>ESCRIBIBLE</span><br>";
} else {
    echo "❌ Carpeta actual: <span style='color: red;'>NO ESCRIBIBLE</span><br>";
}
echo "Ruta: $carpeta_actual<br>";
echo "<hr>";

// 6. VERIFICAR LOGS DE ERRORES
echo "<h2>6. Logs de Errores PHP</h2>";
$log_file = ini_get('error_log');
echo "Archivo de log: " . ($log_file ? $log_file : 'No configurado') . "<br>";
echo "<hr>";

// 7. TEST DE FUNCIÓN DE EMAIL
echo "<h2>7. Verificar Función de Email</h2>";
if (file_exists('enviar_email_cotizacion.php')) {
    echo "✅ Archivo enviar_email_cotizacion.php existe<br>";
    
    // Intentar incluir el archivo
    try {
        require_once 'enviar_email_cotizacion.php';
        echo "✅ Archivo incluido correctamente<br>";
        
        if (function_exists('enviarEmailCotizacion')) {
            echo "✅ Función enviarEmailCotizacion disponible<br>";
        } else {
            echo "❌ Función enviarEmailCotizacion NO encontrada<br>";
        }
    } catch (Exception $e) {
        echo "❌ Error al incluir archivo: " . $e->getMessage() . "<br>";
    }
} else {
    echo "⚠️ Archivo enviar_email_cotizacion.php no existe (esto puede estar causando el error)<br>";
}
echo "<hr>";

// 8. VERIFICAR CONFIGURACIÓN DE PHP
echo "<h2>8. Configuración PHP Importante</h2>";
echo "max_execution_time: " . ini_get('max_execution_time') . "<br>";
echo "memory_limit: " . ini_get('memory_limit') . "<br>";
echo "post_max_size: " . ini_get('post_max_size') . "<br>";
echo "upload_max_filesize: " . ini_get('upload_max_filesize') . "<br>";
echo "<hr>";

echo "<h2>✅ Diagnóstico Completado</h2>";
echo "<p>Si hay errores en rojo (❌), esos son los problemas que deben solucionarse.</p>";
echo "<p><strong>Siguiente paso:</strong> Revisa los logs del servidor para más detalles del error 500.</p>";
?>

<style>
    body {
        font-family: Arial, sans-serif;
        margin: 20px;
        background: #f5f5f5;
    }
    h1 {
        color: #333;
        background: linear-gradient(135deg, #e92828 0%, #00a8e1 100%);
        color: white;
        padding: 20px;
        border-radius: 8px;
    }
    h2 {
        color: #333;
        margin-top: 20px;
    }
    hr {
        margin: 20px 0;
        border: none;
        border-top: 2px solid #ddd;
    }
</style>