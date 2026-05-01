<?php
// confirmacion_contacto.php
session_start();

// Verificar que existen los datos necesarios
if (!isset($_SESSION['paso1']) || !isset($_SESSION['paso2']) || !isset($_SESSION['paso_datos'])) {
    header('Location: paso1_mudanza.php');
    exit;
}

$datos = $_SESSION['paso_datos'];
$paso1 = $_SESSION['paso1'];

require_once 'header.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Solicitud Recibida - Portes y Mudanzas Saura</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background-color: #f5f5f5;
            padding: 20px;
        }
        
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            padding: 40px;
        }
        
        .header {
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #f0f0f0;
            text-align: center;
        }
        
        .header .icon-check {
            font-size: 60px;
            margin-bottom: 15px;
        }
        
        h1 {
            color: #333;
            font-size: 28px;
            margin-bottom: 10px;
        }
        
        .header p {
            color: #666;
            font-size: 16px;
            line-height: 1.5;
        }
        
        .resumen-solicitud {
            background: #f8fafb;
            border: 2px solid #e8eef2;
            border-radius: 10px;
            padding: 25px;
            margin-bottom: 30px;
        }
        
        .resumen-solicitud h2 {
            color: #333;
            font-size: 18px;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .resumen-item {
            display: flex;
            padding: 8px 0;
            border-bottom: 1px solid #eee;
        }
        
        .resumen-item:last-child {
            border-bottom: none;
        }
        
        .resumen-label {
            font-weight: 600;
            color: #555;
            min-width: 140px;
            font-size: 14px;
        }
        
        .resumen-valor {
            color: #333;
            font-size: 14px;
        }
        
        .notas-box {
            background: #fffbeb;
            border: 2px solid #f0e4b8;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 30px;
        }
        
        .notas-box h3 {
            color: #92710a;
            font-size: 16px;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .notas-box p {
            color: #665415;
            font-size: 14px;
            line-height: 1.6;
        }
        
        .contacto-empresa {
            background: linear-gradient(135deg, #f0f9ff 0%, #e8f4fd 100%);
            border: 2px solid #b8dff5;
            border-radius: 12px;
            padding: 30px;
            margin-bottom: 30px;
            text-align: center;
        }
        
        .contacto-empresa h2 {
            color: #333;
            font-size: 20px;
            margin-bottom: 8px;
        }
        
        .contacto-empresa .subtitulo {
            color: #666;
            font-size: 14px;
            margin-bottom: 25px;
        }
        
        .datos-contacto {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: center;
            margin-bottom: 25px;
        }
        
        .dato-contacto {
            background: white;
            border-radius: 10px;
            padding: 18px 25px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.08);
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: #333;
            transition: all 0.3s;
            min-width: 220px;
        }
        
        .dato-contacto:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }
        
        .dato-contacto .icono {
            font-size: 28px;
        }
        
        .dato-contacto .info {
            text-align: left;
        }
        
        .dato-contacto .info .label {
            font-size: 12px;
            color: #999;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .dato-contacto .info .valor {
            font-size: 16px;
            font-weight: 600;
            color: #333;
        }
        
        .btn-whatsapp {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            background: #25D366;
            color: white;
            padding: 18px 40px;
            border-radius: 50px;
            text-decoration: none;
            font-size: 18px;
            font-weight: 700;
            transition: all 0.3s;
            box-shadow: 0 4px 15px rgba(37, 211, 102, 0.4);
        }
        
        .btn-whatsapp:hover {
            background: #1fb855;
            transform: translateY(-3px);
            box-shadow: 0 6px 25px rgba(37, 211, 102, 0.5);
        }
        
        .btn-whatsapp svg {
            width: 28px;
            height: 28px;
            fill: white;
        }
        
        .mensaje-final {
            text-align: center;
            margin-top: 30px;
            padding-top: 25px;
            border-top: 2px solid #f0f0f0;
        }
        
        .mensaje-final p {
            color: #888;
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 20px;
        }
        
        .btn-salir {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #f5f5f5;
            color: #666;
            padding: 14px 35px;
            border-radius: 50px;
            text-decoration: none;
            font-size: 15px;
            font-weight: 600;
            transition: all 0.3s;
            border: 2px solid #e0e0e0;
        }
        
        .btn-salir:hover {
            background: #e0e0e0;
            color: #333;
            transform: translateY(-2px);
        }
        
        @media (max-width: 768px) {
            .container {
                padding: 25px 20px;
            }
            
            .datos-contacto {
                flex-direction: column;
                align-items: center;
            }
            
            .dato-contacto {
                width: 100%;
                justify-content: center;
            }
            
            .resumen-item {
                flex-direction: column;
                gap: 4px;
            }
            
            .resumen-label {
                min-width: auto;
            }
            
            .btn-whatsapp {
                padding: 16px 30px;
                font-size: 16px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="icon-check">✅</div>
            <h1>¡Solicitud Recibida!</h1>
            <p>Hemos recibido tu información correctamente. Debido a que has incluido notas adicionales, nuestro equipo revisará los detalles y se pondrá en contacto contigo lo antes posible.</p>
        </div>
        
        <!-- Resumen de la solicitud -->
        <div class="resumen-solicitud">
            <h2>📋 Resumen de tu solicitud</h2>
            <div class="resumen-item">
                <span class="resumen-label">Nombre:</span>
                <span class="resumen-valor"><?php echo htmlspecialchars($datos['nombre'] . ' ' . $datos['apellidos']); ?></span>
            </div>
            <div class="resumen-item">
                <span class="resumen-label">Teléfono:</span>
                <span class="resumen-valor"><?php echo htmlspecialchars($datos['telefono']); ?></span>
            </div>
            <div class="resumen-item">
                <span class="resumen-label">Email:</span>
                <span class="resumen-valor"><?php echo htmlspecialchars($datos['email']); ?></span>
            </div>
            <div class="resumen-item">
                <span class="resumen-label">Origen:</span>
                <span class="resumen-valor"><?php echo htmlspecialchars($paso1['recogida_direccion'] . ', ' . $paso1['recogida_localidad']); ?></span>
            </div>
            <div class="resumen-item">
                <span class="resumen-label">Destino:</span>
                <span class="resumen-valor"><?php echo htmlspecialchars($paso1['entrega_direccion'] . ', ' . $paso1['entrega_localidad']); ?></span>
            </div>
        </div>
        
        <!-- Notas del cliente -->
        <div class="notas-box">
            <h3>📝 Tus notas adicionales</h3>
            <p><?php echo nl2br(htmlspecialchars($datos['notas'])); ?></p>
        </div>
        
        <!-- Datos de contacto de la empresa -->
        <div class="contacto-empresa">
            <h2>📞 ¿Necesitas contactarnos?</h2>
            <p class="subtitulo">Si prefieres hablar directamente con nosotros, aquí tienes nuestros datos</p>
            
            <div class="datos-contacto">
                <a href="tel:+34644341570" class="dato-contacto">
                    <span class="icono">📱</span>
                    <div class="info">
                        <div class="label">Teléfono</div>
                        <div class="valor">644 341 570</div>
                    </div>
                </a>
                
                <a href="mailto:info@portesymudanzassaura.com" class="dato-contacto">
                    <span class="icono">✉️</span>
                    <div class="info">
                        <div class="label">Email</div>
                        <div class="valor">info@portesymudanzassaura.com</div>
                    </div>
                </a>
            </div>
            
            <!-- Botón WhatsApp -->
            <?php
            // Construir mensaje de WhatsApp con contexto
            $wa_mensaje = "Hola, soy " . $datos['nombre'] . " " . $datos['apellidos'] . ". "
                . "Acabo de enviar una solicitud de mudanza desde la web. "
                . "Origen: " . $paso1['recogida_localidad'] . " → Destino: " . $paso1['entrega_localidad'] . ". "
                . "Notas: " . $datos['notas'];
            $wa_url = "https://wa.me/34644341570?text=" . urlencode($wa_mensaje);
            ?>
            <a href="<?php echo $wa_url; ?>" target="_blank" class="btn-whatsapp">
                <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                </svg>
                Escribirnos por WhatsApp
            </a>
        </div>
        
        <!-- Mensaje final y botón salir -->
        <div class="mensaje-final">
            <p>Nos pondremos en contacto contigo a la mayor brevedad. ¡Gracias por confiar en Portes y Mudanzas Saura!</p>
            <a href="https://www.portesymudanzassaura.com/" class="btn-salir">
                <span>🏠</span> Volver a la página principal
            </a>
        </div>
    </div>
    
    <footer style="background: #e92828; color: white !important; text-align: center; padding: 20px 0; margin-top: 50px;">
        <p style="margin: 0; font-size: 14px;">Copyright © Todos los derechos reservados.</p>
    </footer>
</body>
</html>
