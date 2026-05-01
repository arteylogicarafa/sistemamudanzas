<?php
// debug_retorno.php - Ver qué datos llegan desde RedSys
session_start();

// Capturar TODA la información que llega
$metodo = $_SERVER['REQUEST_METHOD'];
$get_params = $_GET;
$post_params = $_POST;
$headers = getallheaders();
$session_data = $_SESSION;

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Debug Retorno RedSys</title>
    <style>
        body {
            font-family: 'Courier New', monospace;
            background: #1e1e1e;
            color: #d4d4d4;
            padding: 20px;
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
        pre {
            background: #1e1e1e;
            padding: 15px;
            border-radius: 5px;
            overflow-x: auto;
            color: #9cdcfe;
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
    </style>
</head>
<body>
    <div class="container">
        <h1>🔍 DEBUG - Retorno de RedSys</h1>
        
        <div class="section">
            <h2>📊 Información General</h2>
            <table>
                <tr>
                    <td>Método HTTP</td>
                    <td><?php echo $metodo; ?></td>
                </tr>
                <tr>
                    <td>URL Actual</td>
                    <td><?php echo htmlspecialchars($_SERVER['REQUEST_URI']); ?></td>
                </tr>
                <tr>
                    <td>Fecha/Hora</td>
                    <td><?php echo date('Y-m-d H:i:s'); ?></td>
                </tr>
            </table>
        </div>

        <div class="section">
            <h2>📬 Parámetros POST (Lo que envía RedSys)</h2>
            <?php if (!empty($post_params)): ?>
                <p class="ok">✅ Se recibieron <?php echo count($post_params); ?> parámetros POST</p>
                <table>
                    <?php foreach ($post_params as $key => $value): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($key); ?></td>
                        <td><pre><?php echo htmlspecialchars(substr($value, 0, 200)); ?><?php echo strlen($value) > 200 ? '...' : ''; ?></pre></td>
                    </tr>
                    <?php endforeach; ?>
                </table>
                
                <?php if (isset($post_params['Ds_MerchantParameters'])): ?>
                    <h3>📦 Parámetros Decodificados:</h3>
                    <?php
                    $decoded = base64_decode($post_params['Ds_MerchantParameters']);
                    $json = json_decode($decoded, true);
                    ?>
                    <pre><?php echo json_encode($json, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE); ?></pre>
                <?php endif; ?>
            <?php else: ?>
                <p class="error">❌ NO se recibieron parámetros POST</p>
                <p>Esto significa que RedSys NO está redirigiendo a esta página, o la URL configurada es incorrecta.</p>
            <?php endif; ?>
        </div>

        <div class="section">
            <h2>🔗 Parámetros GET (URL)</h2>
            <?php if (!empty($get_params)): ?>
                <pre><?php print_r($get_params); ?></pre>
            <?php else: ?>
                <p>No hay parámetros GET</p>
            <?php endif; ?>
        </div>

        <div class="section">
            <h2>🔐 Datos de Sesión</h2>
            <?php if (!empty($session_data)): ?>
                <pre><?php 
                // Ocultar datos sensibles
                $safe_session = $session_data;
                unset($safe_session['password']);
                print_r($safe_session); 
                ?></pre>
            <?php else: ?>
                <p>No hay datos en sesión</p>
            <?php endif; ?>
        </div>

        <div class="section">
            <h2>📋 Headers HTTP</h2>
            <pre><?php print_r($headers); ?></pre>
        </div>

        <div class="section">
            <h2>🔧 URLs Configuradas en confirmacion_pago.php</h2>
            <p>Verifica que estas URLs sean exactamente las que configuraste:</p>
            <table>
                <tr>
                    <td>URL OK (éxito)</td>
                    <td><code>https://mudanzas.cocolytics.com/mudanzas/pago_ok.php</code></td>
                </tr>
                <tr>
                    <td>URL KO (error)</td>
                    <td><code>https://mudanzas.cocolytics.com/mudanzas/pago_ko.php</code></td>
                </tr>
            </table>
            <p><strong>⚠️ Importante:</strong> Estas URLs deben ser accesibles públicamente desde internet.</p>
        </div>

        <div class="section">
            <h2>💡 Pasos para solucionar</h2>
            <ol style="color: #d4d4d4; line-height: 1.8;">
                <li><strong>Cambia temporalmente la URL OK en confirmacion_pago.php a:</strong>
                    <pre>$url_ok = "https://mudanzas.cocolytics.com/mudanzas/debug_retorno.php";</pre>
                </li>
                <li><strong>Haz una prueba de pago</strong></li>
                <li><strong>RedSys debería redirigir aquí</strong> y verás todos los datos</li>
                <li><strong>Si sigues sin ver datos POST</strong>, el problema está en:
                    <ul>
                        <li>La URL no es accesible públicamente</li>
                        <li>Hay un firewall bloqueando las peticiones</li>
                        <li>La URL configurada es diferente a la real</li>
                    </ul>
                </li>
            </ol>
        </div>

        <div class="section">
            <h2>🧪 Test de Accesibilidad</h2>
            <p>Abre esta URL en tu navegador:</p>
            <pre>https://mudanzas.cocolytics.com/mudanzas/debug_retorno.php</pre>
            <p>Si ves esta página, la URL es accesible ✅</p>
            <p>Si NO la ves, hay un problema con tu servidor o URL ❌</p>
        </div>
    </div>
</body>
</html>
