<?php
// Activar reporte de errores para debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Parámetros del comercio
$fuc = "367685609"; // Número de Comercio
$terminal = "2"; // Número de terminal

// Monto por defecto (en céntimos: 145 = 1.45€)
$amount = isset($_POST['amount']) ? $_POST['amount'] : "145";

// Procesar el formulario si se envió
$showPaymentInfo = false;
$order = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['process_payment'])) {
    $showPaymentInfo = true;
    // Generar número de pedido único
    $order = date('Ymd') . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pago con RedSys</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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
            max-width: 600px;
            width: 100%;
        }
        
        h1 {
            color: #333;
            margin-bottom: 10px;
            font-size: 28px;
            text-align: center;
        }
        
        .subtitle {
            color: #666;
            text-align: center;
            margin-bottom: 30px;
            font-size: 14px;
        }
        
        .form-group {
            margin-bottom: 25px;
        }
        
        label {
            display: block;
            color: #555;
            font-weight: 600;
            margin-bottom: 8px;
            font-size: 14px;
        }
        
        input[type="number"] {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 16px;
            transition: all 0.3s;
        }
        
        input[type="number"]:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        
        .amount-info {
            font-size: 12px;
            color: #999;
            margin-top: 5px;
        }
        
        .btn {
            width: 100%;
            padding: 15px;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            text-transform: uppercase;
            letter-spacing: 1px;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            margin-bottom: 15px;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
        }
        
        .btn-redsys {
            background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
            color: white;
            margin-bottom: 15px;
            font-size: 18px;
            padding: 18px;
        }
        
        .btn-redsys:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(231, 76, 60, 0.4);
        }
        
        .btn-secondary {
            background: #f5f5f5;
            color: #666;
        }
        
        .btn-secondary:hover {
            background: #e0e0e0;
        }
        
        .payment-info {
            background: #f8f9fa;
            padding: 30px;
            border-radius: 15px;
            margin-top: 20px;
        }
        
        .payment-info h2 {
            color: #333;
            font-size: 24px;
            margin-bottom: 20px;
            text-align: center;
        }
        
        .info-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            border-left: 4px solid #667eea;
        }
        
        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid #eee;
        }
        
        .info-row:last-child {
            border-bottom: none;
        }
        
        .info-label {
            color: #666;
            font-weight: 500;
        }
        
        .info-value {
            color: #333;
            font-weight: 700;
            font-size: 18px;
        }
        
        .info-value.amount {
            color: #667eea;
            font-size: 28px;
        }
        
        .instructions {
            background: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 20px;
            border-radius: 10px;
            margin: 20px 0;
        }
        
        .instructions h3 {
            color: #856404;
            font-size: 16px;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .instructions ol {
            color: #856404;
            padding-left: 20px;
            line-height: 1.8;
        }
        
        .instructions li {
            margin-bottom: 8px;
        }
        
        .info-box {
            background: #e3f2fd;
            border-left: 4px solid #2196F3;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        
        .info-box p {
            color: #1976D2;
            font-size: 14px;
            margin: 0;
        }
        
        .contact-info {
            background: #f1f8e9;
            border-left: 4px solid #8bc34a;
            padding: 15px;
            border-radius: 10px;
            margin-top: 20px;
            text-align: center;
        }
        
        .contact-info p {
            color: #558b2f;
            margin: 5px 0;
        }
        
        .reference-box {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            margin: 20px 0;
        }
        
        .reference-box .ref-label {
            font-size: 12px;
            opacity: 0.9;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .reference-box .ref-number {
            font-size: 32px;
            font-weight: 700;
            margin: 10px 0;
            letter-spacing: 2px;
        }
    </style>
</head>
<body>
    <div class="container">
        <?php if (!$showPaymentInfo): ?>
            <h1>💳 Pago con RedSys</h1>
            <p class="subtitle">Introduce el monto y procede al pago seguro</p>
            
            <div class="info-box">
                <p><strong>ℹ️ Entorno:</strong> TEST - Comercio: <?php echo htmlspecialchars($fuc); ?> | Terminal: <?php echo htmlspecialchars($terminal); ?></p>
            </div>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="amount">Monto a pagar (en céntimos)</label>
                    <input 
                        type="number" 
                        id="amount" 
                        name="amount" 
                        value="<?php echo htmlspecialchars($amount); ?>" 
                        required
                        min="1"
                        step="1"
                    >
                    <div class="amount-info">
                        💡 Ejemplo: 145 céntimos = 1,45€ | 10000 céntimos = 100,00€
                    </div>
                </div>
                
                <button type="submit" name="process_payment" class="btn btn-primary">
                    🔒 Generar Información de Pago
                </button>
            </form>
        <?php else: ?>
            <div class="payment-info">
                <h2>💳 Completa tu pago</h2>
                
                <p style="text-align: center; color: #666; margin-bottom: 20px;">
                    Para finalizar tu reserva, realiza el pago a través de RedSys
                </p>
                
                <div class="reference-box">
                    <div class="ref-label">Número de Referencia</div>
                    <div class="ref-number">#<?php echo htmlspecialchars($order); ?></div>
                    <div style="font-size: 12px; opacity: 0.9;">Guarda este número para tu registro</div>
                </div>
                
                <div class="info-card">
                    <div class="info-row">
                        <span class="info-label">💰 Importe a pagar:</span>
                        <span class="info-value amount"><?php echo number_format($amount / 100, 2, ',', '.'); ?>€</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">🏢 Comercio:</span>
                        <span class="info-value">Mudanzas Cocolytics</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">🔢 Nº Comercio:</span>
                        <span class="info-value"><?php echo htmlspecialchars($fuc); ?></span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">📱 Terminal:</span>
                        <span class="info-value"><?php echo htmlspecialchars($terminal); ?></span>
                    </div>
                </div>
                
                <div class="instructions">
                    <h3>📋 Instrucciones para pagar</h3>
                    <ol>
                        <li>Haz clic en el botón "Ir a RedSys" abajo</li>
                        <li>Se abrirá la página de pago de RedSys</li>
                        <li>Introduce los datos de tu tarjeta</li>
                        <li>En el campo "Referencia" o "Concepto", indica: <strong>#<?php echo htmlspecialchars($order); ?></strong></li>
                        <li>Completa el pago por <strong><?php echo number_format($amount / 100, 2, ',', '.'); ?>€</strong></li>
                        <li>Guarda el comprobante de pago</li>
                    </ol>
                </div>
                
                <a href="https://sis-t.redsys.es:25443/sis/realizarPago" target="_blank" class="btn btn-redsys">
                    🚀 Ir a RedSys para Pagar
                </a>
                
                <button type="button" onclick="location.reload()" class="btn btn-secondary">
                    ← Volver
                </button>
                
                <div class="contact-info">
                    <p><strong>¿Necesitas ayuda?</strong></p>
                    <p>📧 Contacta con nosotros: soporte@mudanzas.com</p>
                    <p>📞 Teléfono: +34 900 123 456</p>
                </div>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>