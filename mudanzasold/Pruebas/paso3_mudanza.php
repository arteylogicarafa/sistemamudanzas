<?php
// Agregar manejo de errores al inicio
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

// Verificar que existan los datos del paso 1 y 2
if (!isset($_SESSION['paso1'])) {
    echo "Error: No hay datos del Paso 1. <a href='paso1_mudanza.php'>Volver al Paso 1</a>";
    exit;
}

if (!isset($_SESSION['paso2'])) {
    echo "Error: No hay datos del Paso 2. <a href='paso2_mudanza.php'>Volver al Paso 2</a>";
    exit;
}

$paso1 = $_SESSION['paso1'];
$paso2 = $_SESSION['paso2'];
$referencia = $_SESSION['referencia_cotizacion'] ?? 'SIN-REF';

// Calcular costos
$costo_distancia = floatval($paso1['costo_distancia'] ?? 0);
$subtotal = floatval($paso2['total_costo'] ?? 0);
$total_estimado = $costo_distancia + $subtotal;

// Procesar formulario (simplificado - guardaremos en BD después)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $_SESSION['paso3'] = [
        'nombre_cliente' => $_POST['nombre_cliente'] ?? '',
        'email_cliente' => $_POST['email_cliente'] ?? '',
        'telefono_cliente' => $_POST['telefono_cliente'] ?? '',
        'ayudante_extra' => isset($_POST['ayudante_extra']) ? 1 : 0,
        'metodo_pago' => $_POST['metodo_pago'] ?? ''
    ];
    
    // Por ahora solo redirigimos a confirmación
    header('Location: confirmacion.php?ref=' . $referencia);
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resumen y Confirmación - Paso 3</title>
    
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
            padding: 20px;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            overflow: hidden;
        }
        
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        
        .header h1 {
            font-size: 32px;
            margin-bottom: 10px;
        }
        
        .header p {
            opacity: 0.9;
            font-size: 18px;
        }
        
        .progress-bar {
            display: flex;
            justify-content: space-around;
            padding: 20px;
            background: #f8f9fa;
        }
        
        .progress-step {
            text-align: center;
            position: relative;
            flex: 1;
        }
        
        .progress-step::before {
            content: '';
            position: absolute;
            top: 20px;
            left: 50%;
            width: 100%;
            height: 3px;
            background: #dee2e6;
            z-index: 0;
        }
        
        .progress-step:last-child::before {
            display: none;
        }
        
        .step-circle {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #dee2e6;
            color: #6c757d;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 10px;
            font-weight: bold;
            position: relative;
            z-index: 1;
        }
        
        .progress-step.completed .step-circle {
            background: #28a745;
            color: white;
        }
        
        .progress-step.active .step-circle {
            background: #667eea;
            color: white;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.2);
        }
        
        .step-label {
            font-size: 14px;
            color: #6c757d;
        }
        
        .progress-step.active .step-label {
            color: #667eea;
            font-weight: bold;
        }
        
        .content {
            padding: 40px;
        }
        
        .section {
            margin-bottom: 30px;
            padding: 25px;
            background: #f8f9fa;
            border-radius: 15px;
            border-left: 4px solid #667eea;
        }
        
        .section h2 {
            color: #667eea;
            margin-bottom: 20px;
            font-size: 24px;
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 15px;
            margin-bottom: 20px;
        }
        
        .info-item {
            background: white;
            padding: 15px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        
        .info-label {
            font-size: 12px;
            color: #6c757d;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 5px;
        }
        
        .info-value {
            font-size: 16px;
            color: #212529;
            font-weight: 600;
        }
        
        .map-container {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            margin-bottom: 20px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        
        #map {
            width: 100%;
            height: 400px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #495057;
            font-weight: 600;
        }
        
        .form-group input,
        .form-group select {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #dee2e6;
            border-radius: 10px;
            font-size: 16px;
            transition: all 0.3s;
        }
        
        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        
        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 15px;
            background: white;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .checkbox-group:hover {
            background: #f8f9fa;
        }
        
        .checkbox-group input[type="checkbox"] {
            width: 20px;
            height: 20px;
            cursor: pointer;
        }
        
        .cost-summary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 25px;
            border-radius: 15px;
            margin: 30px 0;
        }
        
        .cost-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid rgba(255,255,255,0.2);
        }
        
        .cost-row:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }
        
        .cost-total {
            font-size: 24px;
            font-weight: bold;
        }
        
        .btn-container {
            display: flex;
            gap: 15px;
            justify-content: space-between;
            margin-top: 30px;
        }
        
        .btn {
            flex: 1;
            padding: 15px 30px;
            border: none;
            border-radius: 10px;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
        }
        
        .btn-secondary {
            background: #6c757d;
            color: white;
        }
        
        .btn-secondary:hover {
            background: #5a6268;
        }
        
        .error-message {
            background: #f8d7da;
            color: #721c24;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            border-left: 4px solid #f5c6cb;
        }
        
        @media (max-width: 768px) {
            .content {
                padding: 20px;
            }
            
            .btn-container {
                flex-direction: column;
            }
            
            .info-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Cargar Google Maps API -->
    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyASvAIjyiqUuU0s9p35J8Ds0Rn6Uw1KOos&libraries=places,geometry"></script>

    <div class="container">
        <div class="header">
            <h1>🎉 ¡Casi listo!</h1>
            <p>Revisa tu resumen y confirma tu mudanza</p>
        </div>
        
        <div class="progress-bar">
            <div class="progress-step completed">
                <div class="step-circle">✓</div>
                <div class="step-label">Ubicaciones</div>
            </div>
            <div class="progress-step completed">
                <div class="step-circle">✓</div>
                <div class="step-label">Inventario</div>
            </div>
            <div class="progress-step active">
                <div class="step-circle">3</div>
                <div class="step-label">Confirmación</div>
            </div>
        </div>
        
        <div class="content">
            <div class="section">
                <h2>📍 Tu Ruta de Mudanza</h2>
                
                <div class="info-grid">
                    <div class="info-item">
                        <div class="info-label">Desde</div>
                        <div class="info-value"><?php echo htmlspecialchars($paso1['recogida_direccion']); ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Hasta</div>
                        <div class="info-value"><?php echo htmlspecialchars($paso1['entrega_direccion']); ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Fecha de mudanza</div>
                        <div class="info-value">
                            <?php 
                            $fecha = new DateTime($paso1['fecha_mudanza']);
                            echo $fecha->format('d/m/Y'); 
                            ?>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Distancia</div>
                        <div class="info-value"><?php echo number_format($paso1['distancia_km'] ?? 0, 1); ?> km</div>
                    </div>
                </div>
                
                <div class="map-container">
                    <div id="map"></div>
                </div>
            </div>
            
            <div class="section">
                <h2>📦 Resumen del Inventario</h2>
                
                <div class="info-grid">
                    <div class="info-item">
                        <div class="info-label">Total de objetos</div>
                        <div class="info-value"><?php echo $paso2['total_objetos'] ?? 0; ?> items</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Volumen estimado</div>
                        <div class="info-value"><?php echo number_format($paso2['total_volumen'] ?? 0, 2); ?> m³</div>
                    </div>
                </div>
            </div>
            
            <form method="POST" id="formFinal">
                <div class="section">
                    <h2>👤 Tus Datos</h2>
                    
                    <div class="form-group">
                        <label>Nombre completo *</label>
                        <input type="text" name="nombre_cliente" required placeholder="Ej: Juan Pérez García">
                    </div>
                    
                    <div class="form-group">
                        <label>Email *</label>
                        <input type="email" name="email_cliente" required placeholder="tu@email.com">
                    </div>
                    
                    <div class="form-group">
                        <label>Teléfono *</label>
                        <input type="tel" name="telefono_cliente" required placeholder="+34 600 123 456">
                    </div>
                    
                    <label class="checkbox-group">
                        <input type="checkbox" name="ayudante_extra" id="ayudante_extra" onchange="actualizarTotal()">
                        <span>
                            <strong>Añadir ayudante extra</strong> 
                            <span style="color: #28a745; font-weight: bold;">(+50€)</span>
                            <br>
                            <small style="color: #6c757d;">Un operario adicional para agilizar la mudanza</small>
                        </span>
                    </label>
                </div>
                
                <div class="section">
                    <h2>💳 Método de Pago</h2>
                    
                    <div class="form-group">
                        <label>Selecciona cómo deseas pagar *</label>
                        <select name="metodo_pago" required>
                            <option value="">Selecciona una opción</option>
                            <option value="paypal">PayPal (Pago online)</option>
                            <option value="destino">Pago en destino (Efectivo/Tarjeta)</option>
                        </select>
                    </div>
                </div>
                
                <div class="cost-summary">
                    <h3 style="margin-bottom: 20px;">💰 Resumen de Costos</h3>
                    
                    <div class="cost-row">
                        <span>Costo por distancia (<?php echo number_format($paso1['distancia_km'] ?? 0, 1); ?> km)</span>
                        <span><?php echo number_format($costo_distancia, 2); ?>€</span>
                    </div>
                    
                    <div class="cost-row">
                        <span>Costo por volumen e inventario</span>
                        <span><?php echo number_format($subtotal, 2); ?>€</span>
                    </div>
                    
                    <div class="cost-row">
                        <span>Ayudante extra</span>
                        <span id="costo_ayudante_display">0.00€</span>
                    </div>
                    
                    <div class="cost-row cost-total">
                        <span>TOTAL</span>
                        <span id="total_display"><?php echo number_format($total_estimado, 2); ?>€</span>
                    </div>
                </div>
                
                <div class="btn-container">
                    <button type="button" class="btn btn-secondary" onclick="window.location.href='paso2_mudanza.php'">
                        ← Volver
                    </button>
                    <button type="submit" class="btn btn-primary">
                        Confirmar Mudanza →
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        let map;
        let directionsService;
        let directionsRenderer;
        
        const origenDireccion = <?php echo json_encode($paso1['recogida_direccion']); ?>;
        const destinoDireccion = <?php echo json_encode($paso1['entrega_direccion']); ?>;
        const costoDistancia = <?php echo $costo_distancia; ?>;
        const subtotal = <?php echo $subtotal; ?>;
        
        function initMap() {
            console.log('Iniciando mapa...');
            console.log('Origen:', origenDireccion);
            console.log('Destino:', destinoDireccion);
            
            if (!origenDireccion || !destinoDireccion) {
                document.getElementById('map').innerHTML = '<div style="display:flex;align-items:center;justify-content:center;height:100%;color:#999;">No hay ruta para mostrar</div>';
                return;
            }
            
            const spain = { lat: 40.4168, lng: -3.7038 };
            
            map = new google.maps.Map(document.getElementById('map'), {
                zoom: 6,
                center: spain,
                mapTypeControl: false,
                streetViewControl: false,
                fullscreenControl: true
            });
            
            directionsService = new google.maps.DirectionsService();
            directionsRenderer = new google.maps.DirectionsRenderer({
                map: map,
                suppressMarkers: false,
                polylineOptions: {
                    strokeColor: '#667eea',
                    strokeWeight: 5,
                    strokeOpacity: 0.8
                }
            });
            
            mostrarRuta();
        }
        
        function mostrarRuta() {
            const request = {
                origin: origenDireccion,
                destination: destinoDireccion,
                travelMode: google.maps.TravelMode.DRIVING,
                unitSystem: google.maps.UnitSystem.METRIC
            };
            
            directionsService.route(request, function(result, status) {
                if (status === google.maps.DirectionsStatus.OK) {
                    directionsRenderer.setDirections(result);
                    map.fitBounds(result.routes[0].bounds);
                    console.log('✓ Ruta mostrada correctamente');
                } else {
                    console.error('Error al mostrar la ruta:', status);
                    document.getElementById('map').innerHTML = '<div style="display:flex;align-items:center;justify-content:center;height:100%;color:#e74c3c;flex-direction:column;gap:10px;"><div>❌ No se pudo cargar la ruta</div><div style="font-size:12px;color:#999;">Error: ' + status + '</div></div>';
                }
            });
        }
        
        function actualizarTotal() {
            const ayudanteExtra = document.getElementById('ayudante_extra').checked;
            const costoAyudante = ayudanteExtra ? 50 : 0;
            const total = costoDistancia + subtotal + costoAyudante;
            
            document.getElementById('costo_ayudante_display').textContent = costoAyudante.toFixed(2) + '€';
            document.getElementById('total_display').textContent = total.toFixed(2) + '€';
        }
        
        document.addEventListener('DOMContentLoaded', function() {
            if (typeof google !== 'undefined' && typeof google.maps !== 'undefined') {
                initMap();
            } else {
                console.error('Google Maps no cargó');
                document.getElementById('map').innerHTML = '<div style="display:flex;align-items:center;justify-content:center;height:100%;color:#e74c3c;">Error: Google Maps no disponible</div>';
            }
        });
    </script>
</body>
</html>