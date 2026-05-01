<?php
// paso1_mudanza.php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

// Generar referencia única
if (!isset($_SESSION['referencia_cotizacion'])) {
    $_SESSION['referencia_cotizacion'] = date('Ymd') . rand(100, 999);
}

$referencia = $_SESSION['referencia_cotizacion'];

// Procesar formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['siguiente'])) {
    $_SESSION['paso1'] = array(
        'recogida_cp' => $_POST['recogida_cp'] ?? '',
        'recogida_direccion' => $_POST['recogida_direccion'] ?? '',
        'recogida_localidad' => $_POST['recogida_localidad'] ?? '',
        'recogida_provincia' => $_POST['recogida_provincia'] ?? '',
        'recogida_tipo_propiedad' => $_POST['recogida_tipo_propiedad'] ?? '',
        'entrega_cp' => $_POST['entrega_cp'] ?? '',
        'entrega_direccion' => $_POST['entrega_direccion'] ?? '',
        'entrega_localidad' => $_POST['entrega_localidad'] ?? '',
        'entrega_provincia' => $_POST['entrega_provincia'] ?? '',
        'entrega_tipo_propiedad' => $_POST['entrega_tipo_propiedad'] ?? '',
        'fecha_mudanza' => $_POST['fecha_mudanza'] ?? '',
        'distancia_km' => $_POST['distancia_km'] ?? 0,
        'costo_distancia' => $_POST['costo_distancia'] ?? 0
    );
    
    header('Location: paso2_mudanza.php');
    exit;
}

// Tipos de propiedad hardcodeados (después lo conectaremos a BD)
$tipos_propiedad = [
    ['id' => 1, 'nombre' => 'Piso/Apartamento'],
    ['id' => 2, 'nombre' => 'Casa Unifamiliar'],
    ['id' => 3, 'nombre' => 'Ático'],
    ['id' => 4, 'nombre' => 'Dúplex'],
    ['id' => 5, 'nombre' => 'Estudio'],
    ['id' => 6, 'nombre' => 'Chalet/Villa'],
    ['id' => 7, 'nombre' => 'Oficina'],
    ['id' => 8, 'nombre' => 'Local Comercial']
];

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalles de Mudanza - Paso 1</title>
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
            max-width: 1400px;
            margin: 0 auto;
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            padding: 30px;
        }
        
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #f0f0f0;
        }
        
        h1 {
            color: #333;
            font-size: 24px;
        }
        
        .referencia {
            color: #666;
            font-size: 14px;
        }
        
        .telefono {
            color: #00a8e1;
            font-size: 20px;
            font-weight: 600;
        }
        
        .main-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-bottom: 30px;
        }
        
        .seccion {
            background: #fafafa;
            padding: 25px;
            border-radius: 8px;
        }
        
        .seccion h2 {
            font-size: 18px;
            color: #333;
            margin-bottom: 20px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            color: #555;
            font-size: 14px;
            font-weight: 500;
        }
        
        input[type="text"],
        input[type="date"],
        select {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
            transition: all 0.3s;
        }
        
        input[type="text"]:focus,
        input[type="date"]:focus,
        select:focus {
            outline: none;
            border-color: #00a8e1;
            box-shadow: 0 0 0 3px rgba(0,168,225,0.1);
        }
        
        input.valid {
            border-color: #4caf50;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='20' height='20' viewBox='0 0 24 24' fill='none' stroke='%234caf50' stroke-width='3'%3E%3Cpolyline points='20 6 9 17 4 12'%3E%3C/polyline%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 12px center;
            padding-right: 40px;
        }
        
        select.valid {
            border-color: #4caf50;
        }
        
        .fecha-mapa-container {
            display: grid;
            grid-template-columns: 1fr 1.2fr;
            gap: 30px;
            margin-bottom: 30px;
        }
        
        .fecha-section {
            background: #fff9e6;
            padding: 25px;
            border-radius: 8px;
            border-left: 4px solid #ffc107;
            height: fit-content;
        }
        
        .fecha-section h2 {
            color: #333;
            margin-bottom: 20px;
            font-size: 18px;
        }
        
        .calendario-wrapper {
            position: relative;
            margin-top: 15px;
        }
        
        input[type="date"] {
            position: relative;
            background: white;
            cursor: pointer;
            font-size: 16px;
            padding: 15px;
            border: 2px solid #ddd;
            border-radius: 8px;
            transition: all 0.3s;
        }
        
        input[type="date"]:hover {
            border-color: #00a8e1;
        }
        
        input[type="date"]:focus {
            border-color: #ffc107;
            box-shadow: 0 0 0 4px rgba(255, 193, 7, 0.1);
        }
        
        input[type="date"]::-webkit-calendar-picker-indicator {
            cursor: pointer;
            border-radius: 4px;
            padding: 5px;
            opacity: 0.7;
            filter: invert(0.3);
            transition: all 0.3s;
        }
        
        input[type="date"]::-webkit-calendar-picker-indicator:hover {
            opacity: 1;
            background: #f0f0f0;
        }
        
        .fecha-info {
            margin-top: 15px;
            padding: 15px;
            background: white;
            border-radius: 8px;
            border: 1px solid #e0e0e0;
        }
        
        .fecha-info p {
            color: #666;
            font-size: 14px;
            line-height: 1.6;
        }
        
        .fecha-info strong {
            color: #333;
        }
        
        .mapa-section {
            background: white;
            padding: 20px;
            border-radius: 8px;
            border: 1px solid #e0e0e0;
        }
        
        .info-distancia {
            background: white;
            padding: 15px;
            border-radius: 8px;
            margin-top: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 14px;
            border: 1px solid #e0e0e0;
        }
        
        .info-distancia-item {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }
        
        .info-distancia-label {
            color: #666;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .info-distancia-valor {
            color: #e92828;
            font-weight: 700;
            font-size: 20px;
        }
        
        .info-costo {
            background: linear-gradient(135deg, #4caf50 0%, #45a049 100%);
            color: white;
            padding: 15px 20px;
            border-radius: 8px;
            text-align: center;
            margin-top: 15px;
            box-shadow: 0 4px 12px rgba(76, 175, 80, 0.3);
        }
        
        .info-costo-label {
            font-size: 12px;
            opacity: 0.9;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .info-costo-valor {
            font-size: 32px;
            font-weight: 700;
            margin-top: 5px;
        }
        
        .btn-siguiente {
            background: linear-gradient(135deg, #e92828 0%, #b61818ff 100%);
            color: white;
            border: none;
            padding: 15px 40px;
            border-radius: 50px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 30px auto 0;
        }
        
        .btn-siguiente:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(233, 30, 99, 0.4);
        }
        
        .btn-siguiente:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            transform: none;
        }
        
        .calculando-ruta {
            display: none;
            text-align: center;
            padding: 20px;
            color: #666;
        }
        
        .calculando-ruta.active {
            display: block;
        }
        
        .spinner {
            border: 3px solid #f3f3f3;
            border-top: 3px solid #e92828;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            animation: spin 1s linear infinite;
            margin: 0 auto 10px;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        @keyframes slideIn {
            from {
                transform: translateX(400px);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        @keyframes slideOut {
            from {
                transform: translateX(0);
                opacity: 1;
            }
            to {
                transform: translateX(400px);
                opacity: 0;
            }
        }
        
        .notificacion {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 15px 25px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
            z-index: 10000;
            color: white;
            font-weight: 500;
            animation: slideIn 0.3s ease;
        }
        
        .notificacion.success {
            background: #4caf50;
        }
        
        .notificacion.info {
            background: #00a8e1;
        }
        
        .notificacion.warning {
            background: #ff9800;
        }
        
        .notificacion.error {
            background: #e92828;
        }
        
        @media (max-width: 1024px) {
            .fecha-mapa-container {
                grid-template-columns: 1fr;
            }
            
            .main-content {
                grid-template-columns: 1fr;
            }
            
            .header {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyASvAIjyiqUuU0s9p35J8Ds0Rn6Uw1KOos&libraries=places,geometry"></script>
    
    <div class="container">
        <div class="header">
            <h1>¿De dónde y hacia dónde te mudas?</h1>
            <div style="text-align: right;">
                <div class="referencia">Referencia: <?php echo htmlspecialchars($referencia); ?></div>
                <div class="telefono">📞 020 3870 2525</div>
            </div>
        </div>
        
        <form method="POST" id="formMudanza">
            <div class="main-content">
                <div class="seccion">
                    <h2>📍 Detalles De Recogida</h2>
                    
                    <div class="form-group">
                        <label>Introduzca el código postal o la dirección</label>
                        <input 
                            type="text" 
                            name="recogida_cp" 
                            id="recogida_cp" 
                            placeholder="Ej: 28001 Madrid, Calle Gran Vía..."
                            autocomplete="off"
                            required
                        >
                    </div>
                    
                    <input type="hidden" name="recogida_direccion" id="recogida_direccion">
                    <input type="hidden" name="recogida_localidad" id="recogida_localidad">
                    <input type="hidden" name="recogida_provincia" id="recogida_provincia">
                    
                    <div class="form-group">
                        <label>Seleccione el tipo de propiedad</label>
                        <select name="recogida_tipo_propiedad" id="recogida_tipo_propiedad" required>
                            <option value="">Seleccionar tipo de propiedad</option>
                            <?php foreach ($tipos_propiedad as $tipo): ?>
                                <option value="<?php echo $tipo['id']; ?>">
                                    <?php echo htmlspecialchars($tipo['nombre']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                
                <div class="seccion">
                    <h2>🎯 Detalles De Entrega</h2>
                    
                    <div class="form-group">
                        <label>Introduzca el código postal o la dirección</label>
                        <input 
                            type="text" 
                            name="entrega_cp" 
                            id="entrega_cp" 
                            placeholder="Ej: Málaga, Calle Larios..."
                            autocomplete="off"
                            required
                        >
                    </div>
                    
                    <input type="hidden" name="entrega_direccion" id="entrega_direccion">
                    <input type="hidden" name="entrega_localidad" id="entrega_localidad">
                    <input type="hidden" name="entrega_provincia" id="entrega_provincia">
                    
                    <div class="form-group">
                        <label>Seleccione el tipo de propiedad</label>
                        <select name="entrega_tipo_propiedad" id="entrega_tipo_propiedad" required>
                            <option value="">Seleccionar tipo de propiedad</option>
                            <?php foreach ($tipos_propiedad as $tipo): ?>
                                <option value="<?php echo $tipo['id']; ?>">
                                    <?php echo htmlspecialchars($tipo['nombre']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="fecha-mapa-container">
                <div class="fecha-section">
                    <h2>📅 Fecha Estimada De Mudanza</h2>
                    
                    <div class="calendario-wrapper">
                        <label>Seleccione una fecha de mudanza</label>
                        <input 
                            type="date" 
                            name="fecha_mudanza" 
                            id="fecha_mudanza" 
                            min="<?php echo date('Y-m-d'); ?>"
                            required
                        >
                    </div>
                    
                    <div class="fecha-info">
                        <p>💡 <strong>Consejo:</strong> Las mudanzas entre semana suelen tener mejor disponibilidad y precios.</p>
                        <p style="margin-top: 10px;">📦 Recomendamos reservar con al menos 2 semanas de anticipación.</p>
                    </div>
                </div>
                
                <div class="mapa-section">
                    <div class="calculando-ruta" id="calculandoRuta">
                        <div class="spinner"></div>
                        <p>Calculando la mejor ruta...</p>
                    </div>
                    
                    <div id="map" style="height: 350px; width: 100%; border-radius: 8px; border: 1px solid #e0e0e0;"></div>
                    
                    <div class="info-distancia">
                        <div class="info-distancia-item">
                            <span class="info-distancia-label">Distancia</span>
                            <span class="info-distancia-valor" id="distancia_texto">--- km</span>
                        </div>
                        <div class="info-distancia-item">
                            <span class="info-distancia-label">Tiempo estimado</span>
                            <span class="info-distancia-valor" style="color: #00a8e1;" id="tiempo_texto">---</span>
                        </div>
                    </div>
                    
                    <div class="info-costo" id="info_costo" style="display: none;">
                        <div class="info-costo-label">Costo por distancia</div>
                        <div class="info-costo-valor" id="costo_texto">0 €</div>
                    </div>
                </div>
            </div>
            
            <input type="hidden" name="distancia_km" id="distancia_km" value="0">
            <input type="hidden" name="costo_distancia" id="costo_distancia" value="0">
            
            <button type="submit" name="siguiente" class="btn-siguiente" id="btnSiguiente" disabled>
                Próximo paso
                <span>→</span>
            </button>
        </form>
    </div>
    
    <footer style="background: #e92828; color: white; text-align: center; padding: 20px 0; margin-top: 50px;">
        <p style="margin: 0; font-size: 14px;">Copyright © Todos los derechos reservados.</p>
    </footer>

    <script>
        let map;
        let directionsService;
        let directionsRenderer;
        let markerRecogida;
        let markerEntrega;
        
        const PRECIO_BASE = 300;
        const KM_INCLUIDOS = 50;
        const PRECIO_POR_KM_50_200 = 0.65;
        const PRECIO_POR_KM_MAS_200 = 0.50;
        
        function calcularCostoDistancia(km) {
            let costo = PRECIO_BASE;
            
            if (km <= KM_INCLUIDOS) {
                return costo;
            } else if (km <= 200) {
                costo += (km - KM_INCLUIDOS) * PRECIO_POR_KM_50_200;
            } else {
                costo += (150 * PRECIO_POR_KM_50_200);
                costo += (km - 200) * PRECIO_POR_KM_MAS_200;
            }
            
            return Math.round(costo);
        }
        
        function initMap() {
            const spain = { lat: 40.4168, lng: -3.7038 };
            
            map = new google.maps.Map(document.getElementById('map'), {
                zoom: 6,
                center: spain,
                mapTypeControl: false,
                streetViewControl: false,
                fullscreenControl: true,
                styles: [{
                    featureType: "poi",
                    elementType: "labels",
                    stylers: [{ visibility: "off" }]
                }]
            });
            
            directionsService = new google.maps.DirectionsService();
            directionsRenderer = new google.maps.DirectionsRenderer({
                map: map,
                suppressMarkers: false,
                polylineOptions: {
                    strokeColor: '#e92828',
                    strokeWeight: 5,
                    strokeOpacity: 0.8
                }
            });
            
            setupPlacesAutocomplete('recogida_cp', 'recogida');
            setupPlacesAutocomplete('entrega_cp', 'entrega');
        }
        
        function setupPlacesAutocomplete(inputId, prefix) {
            const input = document.getElementById(inputId);
            
            const autocomplete = new google.maps.places.Autocomplete(input, {
                componentRestrictions: { country: 'es' },
                fields: ['address_components', 'geometry', 'formatted_address', 'types', 'name'],
                types: ['address']
            });
            
            google.maps.event.addDomListener(input, 'keydown', function(e) {
                if (e.keyCode === 13) e.preventDefault();
            });
            
            autocomplete.addListener('place_changed', function() {
                const place = autocomplete.getPlace();
                
                if (!place.geometry) {
                    mostrarNotificacion('⚠️ Selecciona una dirección de las sugerencias', 'warning');
                    return;
                }
                
                procesarDireccion(place, prefix);
            });
        }
        
        function procesarDireccion(place, prefix) {
            let cp = '', localidad = '', provincia = '';
            
            place.address_components.forEach(component => {
                const types = component.types;
                if (types.includes('postal_code')) cp = component.long_name;
                if (types.includes('locality')) localidad = component.long_name;
                if (types.includes('administrative_area_level_2')) provincia = component.long_name;
                if (types.includes('administrative_area_level_1') && !provincia) provincia = component.long_name;
            });
            
            document.getElementById(prefix + '_direccion').value = place.formatted_address;
            document.getElementById(prefix + '_localidad').value = localidad;
            document.getElementById(prefix + '_provincia').value = provincia;
            
            const input = document.getElementById(prefix + '_cp');
            input.classList.add('valid');
            
            mostrarNotificacion(`✓ Dirección de ${prefix} guardada`, 'success');
            
            autodetectarTipoPropiedad(place, prefix);
            agregarMarcador(prefix, place.geometry.location);
            calculateRoute();
        }
        
        function autodetectarTipoPropiedad(place, prefix) {
            const selectElement = document.getElementById(prefix + '_tipo_propiedad');
            const textoCompleto = (place.formatted_address + ' ' + (place.types?.join(' ') || '') + ' ' + (place.name || '')).toLowerCase();
            
            const mapeo = {
                'piso': ['piso', 'apartment', 'apto', 'apartamento', 'flat'],
                'casa': ['casa', 'house', 'chalet', 'villa', 'unifamiliar'],
                'ático': ['ático', 'atico', 'penthouse'],
                'dúplex': ['duplex', 'dúplex'],
                'estudio': ['estudio', 'studio'],
                'oficina': ['oficina', 'office'],
                'local': ['local', 'comercial']
            };
            
            for (let [tipo, keywords] of Object.entries(mapeo)) {
                if (keywords.some(kw => textoCompleto.includes(kw))) {
                    for (let option of selectElement.options) {
                        const optionText = option.text.toLowerCase();
                        if (optionText.includes(tipo) || keywords.some(kw => optionText.includes(kw))) {
                            selectElement.value = option.value;
                            selectElement.classList.add('valid');
                            selectElement.style.borderColor = '#4caf50';
                            mostrarNotificacion(`🏠 Tipo detectado: ${option.text}`, 'success');
                            return;
                        }
                    }
                }
            }
            
            mostrarNotificacion('ℹ️ Por favor selecciona el tipo de propiedad manualmente', 'info');
            selectElement.focus();
        }
        
        function agregarMarcador(prefix, location) {
            if (prefix === 'recogida') {
                if (markerRecogida) markerRecogida.setMap(null);
                markerRecogida = new google.maps.Marker({
                    position: location,
                    map: map,
                    title: 'Punto de Recogida',
                    label: { text: 'A', color: 'white', fontWeight: 'bold' },
                    icon: { url: 'http://maps.google.com/mapfiles/ms/icons/green-dot.png' },
                    animation: google.maps.Animation.DROP
                });
            } else {
                if (markerEntrega) markerEntrega.setMap(null);
                markerEntrega = new google.maps.Marker({
                    position: location,
                    map: map,
                    title: 'Punto de Entrega',
                    label: { text: 'B', color: 'white', fontWeight: 'bold' },
                    icon: { url: 'http://maps.google.com/mapfiles/ms/icons/red-dot.png' },
                    animation: google.maps.Animation.DROP
                });
            }
        }
        
        function calculateRoute() {
            const origen = document.getElementById('recogida_direccion').value;
            const destino = document.getElementById('entrega_direccion').value;
            
            if (!origen || !destino) return;
            
            document.getElementById('calculandoRuta').classList.add('active');
            
            directionsService.route({
                origin: origen,
                destination: destino,
                travelMode: google.maps.TravelMode.DRIVING,
                unitSystem: google.maps.UnitSystem.METRIC
            }, function(result, status) {
                document.getElementById('calculandoRuta').classList.remove('active');
                
                if (status === google.maps.DirectionsStatus.OK) {
                    directionsRenderer.setDirections(result);
                    
                    const leg = result.routes[0].legs[0];
                    const distanciaKm = (leg.distance.value / 1000).toFixed(1);
                    const duracionSegundos = leg.duration.value;
                    const horas = Math.floor(duracionSegundos / 3600);
                    const minutos = Math.round((duracionSegundos % 3600) / 60);
                    
                    document.getElementById('distancia_texto').textContent = distanciaKm + ' km';
                    
                    let tiempoTexto = horas > 0 ? `${horas}h ${minutos}min` : `${minutos} min`;
                    document.getElementById('tiempo_texto').textContent = tiempoTexto;
                    
                    const costo = calcularCostoDistancia(parseFloat(distanciaKm));
                    document.getElementById('costo_texto').textContent = costo.toLocaleString('es-ES') + ' €';
                    document.getElementById('info_costo').style.display = 'block';
                    
                    document.getElementById('distancia_km').value = distanciaKm;
                    document.getElementById('costo_distancia').value = costo;
                    
                    validarFormulario();
                    
                    map.fitBounds(result.routes[0].bounds);
                    mostrarNotificacion(`✓ Ruta calculada: ${distanciaKm} km - ${costo}€`, 'success');
                    
                } else {
                    console.error('Error al calcular la ruta:', status);
                    mostrarNotificacion('❌ No se pudo calcular la ruta', 'error');
                    
                    document.getElementById('distancia_texto').textContent = '--- km';
                    document.getElementById('tiempo_texto').textContent = '---';
                }
            });
        }
        
        function mostrarNotificacion(mensaje, tipo = 'success') {
            const notificacionesAnteriores = document.querySelectorAll('.notificacion');
            notificacionesAnteriores.forEach(notif => notif.remove());
            
            const notif = document.createElement('div');
            notif.className = `notificacion ${tipo}`;
            notif.textContent = mensaje;
            
            document.body.appendChild(notif);
            
            setTimeout(() => {
                notif.style.animation = 'slideOut 0.3s ease';
                setTimeout(() => notif.remove(), 300);
            }, 3000);
        }
        
        function validarFormulario() {
            const recogidaDir = document.getElementById('recogida_direccion').value;
            const entregaDir = document.getElementById('entrega_direccion').value;
            const recogidaTipo = document.getElementById('recogida_tipo_propiedad').value;
            const entregaTipo = document.getElementById('entrega_tipo_propiedad').value;
            const fecha = document.getElementById('fecha_mudanza').value;
            const distancia = parseFloat(document.getElementById('distancia_km').value);
            
            const btnSiguiente = document.getElementById('btnSiguiente');
            
            if (recogidaDir && entregaDir && recogidaTipo && entregaTipo && fecha && distancia > 0) {
                btnSiguiente.disabled = false;
            } else {
                btnSiguiente.disabled = true;
            }
        }
        
        document.addEventListener('DOMContentLoaded', function() {
            if (typeof google !== 'undefined' && typeof google.maps !== 'undefined') {
                initMap();
            } else {
                console.error('Google Maps no se cargó correctamente');
                mostrarNotificacion('⚠️ Error al cargar el mapa', 'error');
            }
            
            const fechaInput = document.getElementById('fecha_mudanza');
            const hoy = new Date();
            const minFecha = hoy.toISOString().split('T')[0];
            
            const maxFecha = new Date();
            maxFecha.setFullYear(maxFecha.getFullYear() + 1);
            const maxFechaStr = maxFecha.toISOString().split('T')[0];
            
            fechaInput.setAttribute('min', minFecha);
            fechaInput.setAttribute('max', maxFechaStr);
            
            fechaInput.addEventListener('change', function() {
                const fecha = new Date(this.value + 'T00:00:00');
                const diaSemana = fecha.getUTCDay();
                
                if (diaSemana === 0 || diaSemana === 6) {
                    mostrarNotificacion('⚠️ Recomendamos seleccionar un día entre semana', 'warning');
                } else {
                    this.classList.add('valid');
                    mostrarNotificacion('✓ Fecha guardada', 'success');
                }
                
                validarFormulario();
            });
            
            document.getElementById('recogida_tipo_propiedad').addEventListener('change', function() {
                if (this.value) {
                    this.classList.add('valid');
                    this.style.borderColor = '#4caf50';
                }
                validarFormulario();
            });
            
            document.getElementById('entrega_tipo_propiedad').addEventListener('change', function() {
                if (this.value) {
                    this.classList.add('valid');
                    this.style.borderColor = '#4caf50';
                }
                validarFormulario();
            });
            
            document.getElementById('formMudanza').addEventListener('submit', function(e) {
                const recogidaDir = document.getElementById('recogida_direccion').value;
                const entregaDir = document.getElementById('entrega_direccion').value;
                const recogidaTipo = document.getElementById('recogida_tipo_propiedad').value;
                const entregaTipo = document.getElementById('entrega_tipo_propiedad').value;
                const fecha = document.getElementById('fecha_mudanza').value;
                const distancia = parseFloat(document.getElementById('distancia_km').value);
                
                if (!recogidaDir || !entregaDir) {
                    e.preventDefault();
                    mostrarNotificacion('⚠️ Selecciona direcciones válidas', 'warning');
                    return false;
                }
                
                if (!recogidaTipo || !entregaTipo) {
                    e.preventDefault();
                    mostrarNotificacion('⚠️ Selecciona el tipo de propiedad', 'warning');
                    return false;
                }
                
                if (!fecha) {
                    e.preventDefault();
                    mostrarNotificacion('⚠️ Selecciona una fecha de mudanza', 'warning');
                    return false;
                }
                
                if (distancia <= 0) {
                    e.preventDefault();
                    mostrarNotificacion('⚠️ Espera a que se calcule la ruta', 'warning');
                    return false;
                }
                
                if (recogidaDir === entregaDir) {
                    e.preventDefault();
                    mostrarNotificacion('⚠️ Las direcciones deben ser diferentes', 'warning');
                    return false;
                }
                
                mostrarNotificacion('✓ Procesando...', 'success');
                return true;
            });
            
            document.getElementById('recogida_cp').addEventListener('keydown', function(e) {
                if (e.keyCode === 13) e.preventDefault();
            });
            
            document.getElementById('entrega_cp').addEventListener('keydown', function(e) {
                if (e.keyCode === 13) e.preventDefault();
            });
        });
        
        window.addEventListener('error', function(e) {
            if (e.message && e.message.includes('Google Maps')) {
                console.error('Error de Google Maps:', e.message);
                mostrarNotificacion('❌ Error al cargar Google Maps', 'error');
            }
        });
    </script>
</body>
</html>