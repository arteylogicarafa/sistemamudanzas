<?php
/**
 * test_post.php - Archivo temporal para verificar qué datos se envían
 * SOLO PARA DEBUGGING - ELIMINAR DESPUÉS
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test POST Data</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 900px;
            margin: 50px auto;
            padding: 20px;
            background: #f5f5f5;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #333;
            border-bottom: 3px solid #00a8e1;
            padding-bottom: 10px;
        }
        h2 {
            color: #666;
            margin-top: 30px;
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        .data-table th {
            background: #00a8e1;
            color: white;
            padding: 12px;
            text-align: left;
        }
        .data-table td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }
        .data-table tr:nth-child(even) {
            background: #f8f9fa;
        }
        .highlight {
            background: #fff3cd !important;
            font-weight: bold;
        }
        .success {
            background: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
        }
        .error {
            background: #f8d7da;
            border: 1px solid #f5c6cb;
            color: #721c24;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
        }
        .info {
            background: #d1ecf1;
            border: 1px solid #bee5eb;
            color: #0c5460;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
        }
        pre {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            overflow-x: auto;
            border-left: 4px solid #00a8e1;
        }
        .btn {
            display: inline-block;
            padding: 10px 20px;
            background: #00a8e1;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 20px;
        }
        .btn:hover {
            background: #0088b8;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔍 Test de Datos POST</h1>
        
        <?php if ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
            
            <div class="success">
                ✅ Formulario recibido correctamente
            </div>
            
            <h2>📋 Datos POST Recibidos</h2>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Campo</th>
                        <th>Valor</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($_POST as $key => $value): ?>
                    <tr class="<?php echo ($key === 'metodo_pago') ? 'highlight' : ''; ?>">
                        <td><strong><?php echo htmlspecialchars($key); ?></strong></td>
                        <td><?php echo htmlspecialchars(is_array($value) ? json_encode($value) : $value); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            
            <h2>🎯 Verificación de Método de Pago</h2>
            <?php if (isset($_POST['metodo_pago'])): ?>
                <?php if ($_POST['metodo_pago'] === 'redsys'): ?>
                    <div class="success">
                        ✅ Método de pago: <strong>REDSYS</strong> - ¡Correcto!
                    </div>
                <?php elseif ($_POST['metodo_pago'] === 'destino'): ?>
                    <div class="info">
                        ℹ️ Método de pago: <strong>Destino</strong>
                    </div>
                <?php else: ?>
                    <div class="error">
                        ⚠️ Método de pago: <strong><?php echo htmlspecialchars($_POST['metodo_pago']); ?></strong>
                    </div>
                <?php endif; ?>
            <?php else: ?>
                <div class="error">
                    ❌ No se recibió el campo 'metodo_pago'
                </div>
            <?php endif; ?>
            
            <h2>📊 Datos JSON</h2>
            <pre><?php echo json_encode($_POST, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE); ?></pre>
            
            <a href="test_post.php" class="btn">Volver a probar</a>
            
        <?php else: ?>
            
            <div class="info">
                ℹ️ Este archivo verifica qué datos se están enviando desde el formulario
            </div>
            
            <h2>📝 Formulario de Prueba</h2>
            <form method="POST" action="test_post.php">
                <div style="margin: 20px 0;">
                    <label style="display: block; margin-bottom: 10px;">
                        <strong>Nombre:</strong><br>
                        <input type="text" name="nombre" value="Test Cliente" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                    </label>
                </div>
                
                <div style="margin: 20px 0;">
                    <strong>Método de Pago:</strong>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-top: 10px;">
                        <label style="cursor: pointer;">
                            <input type="radio" name="metodo_pago" value="destino" id="test_destino">
                            <div style="border: 2px solid #ddd; padding: 20px; border-radius: 8px; text-align: center;">
                                🏠 Pago en Destino
                            </div>
                        </label>
                        
                        <label style="cursor: pointer;">
                            <input type="radio" name="metodo_pago" value="redsys" id="test_redsys">
                            <div style="border: 2px solid #ddd; padding: 20px; border-radius: 8px; text-align: center;">
                                💳 Tarjeta de Crédito (REDSYS)
                            </div>
                        </label>
                    </div>
                </div>
                
                <button type="submit" class="btn" style="border: none; cursor: pointer; font-size: 16px;">
                    Enviar Prueba
                </button>
            </form>
            
            <h2>📖 Instrucciones</h2>
            <div style="background: #f8f9fa; padding: 20px; border-radius: 8px; margin-top: 20px;">
                <ol style="margin: 0; padding-left: 20px;">
                    <li>Selecciona un método de pago</li>
                    <li>Haz clic en "Enviar Prueba"</li>
                    <li>Verifica que el campo <code>metodo_pago</code> tenga el valor correcto</li>
                    <li>Si muestra 'redsys' cuando seleccionas tarjeta → ✅ OK</li>
                    <li>Si NO aparece o tiene otro valor → ❌ Problema en el formulario</li>
                </ol>
            </div>
            
        <?php endif; ?>
    </div>
</body>
</html>