<?php
// pago_ko.php - VERSIÓN SIMPLE
session_start();

// ============================================================================
// RECIBIR RESPUESTA DE REDSYS (si viene)
// ============================================================================

$parametros_recibidos = isset($_POST['Ds_MerchantParameters']) ? $_POST['Ds_MerchantParameters'] : '';
$mensaje_error = 'No se pudo procesar el pago';
$codigo_error = 'N/A';

if (!empty($parametros_recibidos)) {
    $parametros_json = base64_decode($parametros_recibidos);
    $parametros = json_decode($parametros_json, true);
    
    $codigo_error = $parametros['Ds_Response'] ?? 'N/A';
    
    // Mensajes de error comunes
    $errores = [
        '0101' => 'Tarjeta caducada',
        '0102' => 'Tarjeta en excepción transitoria o bajo sospecha de fraude',
        '0104' => 'Operación no permitida para esa tarjeta o terminal',
        '0106' => 'Intentos de PIN excedidos',
        '0129' => 'Código de seguridad (CVV2) incorrecto',
        '0180' => 'Tarjeta ajena al servicio',
        '0190' => 'Denegación del emisor sin especificar motivo',
        '0191' => 'Fecha de caducidad errónea',
        '0913' => 'Pedido repetido',
        '9915' => 'Pago cancelado por el usuario'
    ];
    
    $mensaje_error = isset($errores[$codigo_error]) ? $errores[$codigo_error] : 'Error desconocido';
}

$referencia = $_SESSION['referencia_cotizacion'] ?? 'N/A';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pago No Procesado - Portes y Mudanzas Saura</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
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
            max-width: 700px;
            width: 100%;
        }
        
        .error-icon {
            text-align: center;
            font-size: 80px;
            margin-bottom: 20px;
            animation: shake 0.5s ease-in-out;
        }
        
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-10px); }
            75% { transform: translateX(10px); }
        }
        
        h1 {
            color: #dc3545;
            margin-bottom: 15px;
            font-size: 36px;
            text-align: center;
        }
        
        .subtitle {
            color: #666;
            text-align: center;
            margin-bottom: 30px;
            font-size: 18px;
        }
        
        .error-box {
            background: #f8d7da;
            color: #721c24;
            padding: 25px;
            border-radius: 15px;
            border-left: 4px solid #f5c6cb;
            margin: 30px 0;
        }
        
        .error-box h3 {
            font-size: 18px;
            margin-bottom: 10px;
        }
        
        .error-code {
            background: #721c24;
            color: white;
            padding: 10px 15px;
            border-radius: 8px;
            display: inline-block;
            margin-top: 10px;
            font-family: monospace;
        }
        
        .reasons-box {
            background: #fff9e6;
            border-left: 4px solid #ffc107;
            padding: 20px;
            border-radius: 10px;
            margin: 25px 0;
        }
        
        .reasons-box h4 {
            color: #d68910;
            margin-bottom: 15px;
        }
        
        .reasons-box ul {
            color: #856404;
            margin: 10px 0 10px 25px;
            line-height: 1.8;
        }
        
        .info-box {
            background: #e3f2fd;
            border-left: 4px solid #2196F3;
            padding: 20px;
            border-radius: 10px;
            margin: 25px 0;
        }
        
        .info-box h4 {
            color: #1976D2;
            margin-bottom: 15px;
        }
        
        .info-box ul {
            color: #1565C0;
            margin: 10px 0 10px 25px;
            line-height: 1.8;
        }
        
        .btn {
            width: 100%;
            padding: 18px;
            border: none;
            border-radius: 12px;
            font-size: 18px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 15px;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #e92828 0%, #b91d1d 100%);
            color: white;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(233, 40, 40, 0.4);
        }
        
        .btn-secondary {
            background: #f5f5f5;
            color: #666;
        }
        
        .btn-secondary:hover {
            background: #e0e0e0;
        }
        
        .contact-info {
            background: #f1f8e9;
            border-left: 4px solid #8bc34a;
            padding: 20px;
            border-radius: 10px;
            margin-top: 25px;
            text-align: center;
        }
        
        .contact-info h4 {
            color: #558b2f;
            margin-bottom: 10px;
        }
        
        .contact-info p {
            color: #558b2f;
            margin: 8px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="error-icon">❌</div>
        
        <h1>Pago No Procesado</h1>
        <p class="subtitle">
            Lo sentimos, no pudimos procesar tu pago.<br>
            Tu reserva está guardada, puedes intentar nuevamente.
        </p>
        
        <div class="error-box">
            <h3>⚠️ Información del Error</h3>
            <p><strong>Motivo:</strong> <?php echo htmlspecialchars($mensaje_error); ?></p>
            <div class="error-code">CÓDIGO: <?php echo htmlspecialchars($codigo_error); ?></div>
            <p style="margin-top: 15px;">
                <strong>Tu referencia:</strong> #<?php echo htmlspecialchars($referencia); ?>
            </p>
        </div>
        
        <div class="reasons-box">
            <h4>🤔 Posibles Causas</h4>
            <ul>
                <li>Fondos insuficientes en la tarjeta</li>
                <li>Datos incorrectos (número, fecha, CVV)</li>
                <li>Tarjeta vencida o no habilitada para compras online</li>
                <li>Límite diario alcanzado</li>
                <li>Bloqueo temporal por seguridad</li>
                <li>Cancelaste la operación</li>
            </ul>
        </div>
        
        <div class="info-box">
            <h4>💡 ¿Qué puedes hacer?</h4>
            <ul>
                <li>Verifica que los datos de tu tarjeta sean correctos</li>
                <li>Asegúrate de tener fondos suficientes</li>
                <li>Contacta con tu banco si sospechas un bloqueo</li>
                <li>Intenta con otra tarjeta</li>
                <li>Espera unos minutos e intenta nuevamente</li>
            </ul>
        </div>
        
        <a href="paso1_mudanza.php" class="btn btn-secondary">
            🏠 Volver al Inicio
        </a>
        
        <div class="contact-info">
            <h4>¿Necesitas Ayuda?</h4>
            <p>👤 Antonella Bruno - Agente Comercial</p>
            <p>📱 <a href="tel:+34653512568" style="color: #558b2f; text-decoration: none; font-weight: 600;">+34 653 512 568</a></p>
            <p>📍 CAMINO HERA, NAVE 1 - 29651 Mijas, MÁLAGA</p>
        </div>
    </div>
</body>
</html>
