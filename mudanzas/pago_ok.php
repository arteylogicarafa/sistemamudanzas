<?php
// pago_ok.php - PÁGINA DE GRACIAS SIMPLE
session_start();

// Obtener datos básicos de la sesión
$referencia = $_SESSION['referencia_cotizacion'] ?? 'N/A';
$monto = $_SESSION['monto_a_pagar'] ?? 0;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>¡Gracias! - Portes y Mudanzas Saura</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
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
            padding: 50px;
            max-width: 700px;
            width: 100%;
            text-align: center;
            animation: slideIn 0.5s ease-out;
        }
        
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .success-icon {
            font-size: 120px;
            margin-bottom: 30px;
            animation: bounce 1s ease-in-out;
        }
        
        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% {
                transform: translateY(0);
            }
            40% {
                transform: translateY(-30px);
            }
            60% {
                transform: translateY(-15px);
            }
        }
        
        h1 {
            color: #28a745;
            font-size: 48px;
            margin-bottom: 20px;
            font-weight: 700;
        }
        
        .subtitle {
            color: #666;
            font-size: 20px;
            line-height: 1.8;
            margin-bottom: 40px;
        }
        
        .info-card {
            background: #f8f9fa;
            padding: 30px;
            border-radius: 15px;
            margin: 30px 0;
        }
        
        .info-card h3 {
            color: #333;
            font-size: 22px;
            margin-bottom: 20px;
        }
        
        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 15px 0;
            border-bottom: 1px solid #e0e0e0;
        }
        
        .info-row:last-child {
            border-bottom: none;
        }
        
        .info-label {
            color: #666;
            font-weight: 500;
            font-size: 16px;
        }
        
        .info-value {
            color: #333;
            font-weight: 700;
            font-size: 16px;
        }
        
        .highlight-box {
            background: linear-gradient(135deg, #e92828 0%, #c21b1b 100%);
            color: white;
            padding: 30px;
            border-radius: 15px;
            margin: 30px 0;
            box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3);
        }
        
        .highlight-box h3 {
            font-size: 20px;
            margin-bottom: 15px;
        }
        
        .highlight-box p {
            font-size: 18px;
            line-height: 1.6;
        }
        
        .checkmark {
            color: #28a745;
            font-size: 24px;
            margin-right: 10px;
        }
        
        .next-steps {
            background: #e7f3ff;
            border-left: 4px solid #2196F3;
            padding: 25px;
            border-radius: 10px;
            margin: 30px 0;
            text-align: left;
        }
        
        .next-steps h3 {
            color: #1976D2;
            margin-bottom: 20px;
            font-size: 20px;
        }
        
        .next-steps ul {
            color: #1565C0;
            margin-left: 25px;
            line-height: 2;
            font-size: 16px;
        }
        
        .next-steps li {
            margin-bottom: 10px;
        }
        
        .btn {
            display: inline-block;
            padding: 20px 50px;
            background: linear-gradient(135deg, #e92828 0%, #c21b1b 100%);
            color: white;
            text-decoration: none;
            border-radius: 50px;
            font-size: 18px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s;
            margin-top: 30px;
            box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3);
        }
        
        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(40, 167, 69, 0.5);
        }
        
        .contact-info {
            background: #fff3cd;
            padding: 20px;
            border-radius: 10px;
            margin-top: 30px;
        }
        
        .contact-info p {
            color: #856404;
            font-size: 16px;
            margin: 5px 0;
        }
        
        .contact-info strong {
            color: #000;
        }
    </style>
    
    
    <!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-KNZVP6RP');</script>
<!-- End Google Tag Manager -->

</head>
<body>
    <div class="container">
     
        
        <h1>¡Muchas Gracias!</h1>
        
        <p class="subtitle">
            Tu pago ha sido procesado correctamente.<br>
            Hemos recibido tu solicitud de mudanza.
        </p>
        
        <div class="highlight-box">
            <h3>✓ Reserva Confirmada</h3>
            <p>Tu mudanza ha sido registrada en nuestro sistema.<br>
            Pronto recibirás un email de confirmación con todos los detalles.</p>
        </div>
        
        <div class="info-card">
            <h3>📋 Información de tu Reserva</h3>
            
                     <div class="info-row">
                <span class="info-label">Fecha:</span>
                <span class="info-value"><?php echo date('d/m/Y H:i'); ?></span>
            </div>
        </div>
        
     
        
        <div class="contact-info">
            <p><strong>📞 ¿Necesitas ayuda?</strong></p>
            <p>Teléfono: <strong>+34 653 512 568</strong></p>
            <p>Email: <strong>info@portesymudanzassaura.com</strong></p>
            <p><strong>Guarda tu número de referencia:</strong> #<?php echo htmlspecialchars($referencia); ?></p>
        </div>
        
        <a href="https://www.portesymudanzassaura.com/" class="btn">
            🏠 Volver al Inicio
        </a>
    </div>
    <!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-KNZVP6RP"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->

</body>
</html>