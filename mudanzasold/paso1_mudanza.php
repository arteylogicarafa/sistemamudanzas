<?php
// paso1_mudanza.php
require_once 'db.php';

// Iniciar sesión para mantener datos entre pasos
session_start();

$conn = getConnection();

// Obtener tipos de propiedad
$tipos_propiedad = [];
$query = "SELECT id, nombre FROM tipos_propiedad WHERE activo = 1 ORDER BY orden";
$result = $conn->query($query);
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $tipos_propiedad[] = $row;
    }
}

// Generar referencia única
if (!isset($_SESSION['referencia_cotizacion'])) {
    $_SESSION['referencia_cotizacion'] = date('Ymd') . rand(100, 999);
}

$referencia = $_SESSION['referencia_cotizacion'];

// Procesar formulario si se envía
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['siguiente'])) {
    $_SESSION['paso1'] = array(
        'recogida_cp' => isset($_POST['recogida_cp']) ? $_POST['recogida_cp'] : '',
        'recogida_direccion' => isset($_POST['recogida_direccion']) ? $_POST['recogida_direccion'] : '',
        'recogida_localidad' => isset($_POST['recogida_localidad']) ? $_POST['recogida_localidad'] : '',
        'recogida_provincia' => isset($_POST['recogida_provincia']) ? $_POST['recogida_provincia'] : '',
        'recogida_tipo_propiedad' => isset($_POST['recogida_tipo_propiedad']) ? $_POST['recogida_tipo_propiedad'] : '',
        'recogida_tiene_ascensor' => isset($_POST['recogida_tiene_ascensor']) ? 1 : 0,
        'entrega_cp' => isset($_POST['entrega_cp']) ? $_POST['entrega_cp'] : '',
        'entrega_direccion' => isset($_POST['entrega_direccion']) ? $_POST['entrega_direccion'] : '',
        'entrega_localidad' => isset($_POST['entrega_localidad']) ? $_POST['entrega_localidad'] : '',
        'entrega_provincia' => isset($_POST['entrega_provincia']) ? $_POST['entrega_provincia'] : '',
        'entrega_tipo_propiedad' => isset($_POST['entrega_tipo_propiedad']) ? $_POST['entrega_tipo_propiedad'] : '',
        'entrega_tiene_ascensor' => isset($_POST['entrega_tiene_ascensor']) ? 1 : 0,
        'fecha_mudanza' => isset($_POST['fecha_mudanza']) ? $_POST['fecha_mudanza'] : '',
        'hora_mudanza' => isset($_POST['hora_mudanza']) ? $_POST['hora_mudanza'] : ''
    );
    
    // Redirigir al siguiente paso
    header('Location: paso2_mudanza.php');
    exit;
}

$conn->close();
require_once 'header.php';

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalles de Mudanza - Paso 1</title>
    <link rel="stylesheet" href="paso1.css">
    <link rel="stylesheet" href="calendario_disponibilidad.css">
    <script src="calendario_disponibilidad.js" defer></script>
    <script src="validacion_reservas.js" defer></script>

</head>
<body>
    <!-- Cargar Google Maps API -->
    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyASvAIjyiqUuU0s9p35J8Ds0Rn6Uw1KOos&libraries=places,geometry"></script>
    
    <div class="container">
        <div class="header">
            <h1>¿De dónde y hacia dónde te mudas?</h1>
            <div style="text-align: right;">
                <div class="referencia">Referencia de cotización: <?php echo htmlspecialchars($referencia); ?></div>
                <div class="telefono">📞 020 3870 2525</div>
            </div>
        </div>
        
        <form method="POST" id="formMudanza">
            <div class="main-content">
                <div class="seccion">
                    <h2>📍 Detalles De Recogida</h2>
                    
                    <div class="form-group">
                        <label>Introduzca la dirección</label>
                        <input 
                            type="text" 
                            name="recogida_cp" 
                            id="recogida_cp" 
                            placeholder="Introduzca dirección de Recogida"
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
                    
                    <div class="form-group" style="margin-top: 15px;">
                        <label style="display: flex; align-items: center; gap: 10px; cursor: pointer; user-select: none;">
                            <input type="checkbox" name="recogida_tiene_ascensor" id="recogida_tiene_ascensor" value="1" style="width: 20px; height: 20px; cursor: pointer;">
                            <span style="font-size: 14px;">La propiedad tiene ascensor</span>
                        </label>
                    </div>
                </div>
                
                <div class="seccion">
                    <h2>🎯 Detalles De Entrega</h2>
                    
                    <div class="form-group">
                        <label>Introduzca la dirección</label>
                        <input 
                            type="text" 
                            name="entrega_cp" 
                            id="entrega_cp" 
                            placeholder="Introduzca dirección de Entrega"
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
                    
                    <div class="form-group" style="margin-top: 15px;">
                        <label style="display: flex; align-items: center; gap: 10px; cursor: pointer; user-select: none;">
                            <input type="checkbox" name="entrega_tiene_ascensor" id="entrega_tiene_ascensor" value="1" style="width: 20px; height: 20px; cursor: pointer;">
                            <span style="font-size: 14px;">La propiedad tiene ascensor</span>
                        </label>
                    </div>
                </div>
            </div>
            
        <div class="fecha-mapa-container">
    <div class="fecha-section">
        <h2>📅 Fecha y Hora de Mudanza</h2>
        
        <div class="alerta" style="background: linear-gradient(135deg, #fff9e6 0%, #fffbf0 100%); border: 2px solid #ffd54f; box-shadow: 0 2px 8px rgba(255, 193, 7, 0.15);">
            ⚠️ Por favor seleccione fecha y hora
        </div>
        
        <div style="margin-top: 20px;">
            <div class="form-group">
                <label for="fecha_mudanza">Fecha de mudanza</label>
                <input type="date" name="fecha_mudanza" id="fecha_mudanza" min="<?php echo date('Y-m-d'); ?>" required 
                       style="background-color: white; cursor: pointer; font-weight: 500;">
            </div>
            
            <div class="form-group" style="margin-top: 15px;">
                <label for="hora_mudanza">⏰ Hora de mudanza</label>
                <select name="hora_mudanza" id="hora_mudanza" required>
                    <option value="">Seleccionar franja horaria</option>
                    <option value="08:00">8:00 - 10:00</option>
                    <option value="10:00">10:00 - 12:00</option>
                    <option value="12:00">12:00 - 14:00</option>
                    <option value="14:00">14:00 - 16:00</option>
                    <option value="16:00">16:00 - 18:00</option>
                    <option value="18:00">18:00 - 20:00</option>
                </select>
                <div style="display: flex; align-items: center; gap: 8px; margin-top: 8px; padding: 10px; background-color: rgba(0, 168, 225, 0.1); border-radius: 6px; font-size: 13px; color: #00a8e1;">
                    <span>ℹ️</span> Horario disponible: 8:00 AM - 8:00 PM
                </div>
            </div>
            <button type="button" class="btn-consultar-disponibilidad" onclick="abrirModalCalendario()">
                📅 Consultar Disponibilidad de Fechas
            </button>
        </div>
    </div>

    <div class="mapa-section">
        <div class="calculando-ruta" id="calculandoRuta">
            <div class="spinner"></div>
            <p>Calculando la mejor ruta...</p>
        </div>
        
        <div id="map"></div>
    </div>
</div>

<div class="info-distancia">
    <div>
        <strong>Distancia:</strong> 
        <span id="distancia_texto" style="color: #e92828; font-weight: 600;">--- km</span>
    </div>
    <div>
        <strong>Tiempo estimado:</strong> 
        <span id="tiempo_texto" style="color: #00a8e1;">---</span>
    </div>
</div>
            
            <button type="submit" name="siguiente" class="btn-siguiente">
                Próximo paso
                <span>→</span>
            </button>
        </form>
    </div>
    
    <footer style="background: #e92828; color: white !important; text-align: center; padding: 20px 0; margin-top: 50px;">
        <p style="margin: 0; font-size: 14px;">Copyright © Todos los derechos reservados.</p>
    </footer>

    <script>
        let map;
        let directionsService;
        let directionsRenderer;
        let markerRecogida;
        let markerEntrega;
        
        const TIPOS_PROPIEDAD = <?php echo json_encode($tipos_propiedad); ?>;
        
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
                if (e.keyCode === 13) {
                    e.preventDefault();
                }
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
            let cp = '';
            let localidad = '';
            let provincia = '';
            
            place.address_components.forEach(component => {
                const types = component.types;
                
                if (types.includes('postal_code')) {
                    cp = component.long_name;
                }
                if (types.includes('locality')) {
                    localidad = component.long_name;
                }
                if (types.includes('administrative_area_level_2')) {
                    provincia = component.long_name;
                }
                if (types.includes('administrative_area_level_1') && !provincia) {
                    provincia = component.long_name;
                }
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
                'casa': ['casa', 'house', 'chalet', 'villa', 'unifamiliar', 'vivienda unifamiliar'],
                'ático': ['ático', 'atico', 'penthouse', 'ático'],
                'dúplex': ['duplex', 'dúplex', 'duplex'],
                'estudio': ['estudio', 'studio'],
                'oficina': ['oficina', 'office', 'despacho'],
                'local': ['local', 'local comercial', 'tienda', 'comercio'],
                'nave': ['nave', 'almacén', 'warehouse']
            };
            
            let tipoDetectado = false;
            
            for (let [tipo, keywords] of Object.entries(mapeo)) {
                if (keywords.some(kw => textoCompleto.includes(kw))) {
                    for (let option of selectElement.options) {
                        const optionText = option.text.toLowerCase();
                        
                        if (optionText.includes(tipo) || keywords.some(kw => optionText.includes(kw))) {
                            selectElement.value = option.value;
                            selectElement.classList.add('valid');
                            selectElement.style.borderColor = '#4caf50';
                            selectElement.style.backgroundColor = '#f1f8f4';
                            
                            setTimeout(() => {
                                selectElement.style.backgroundColor = '';
                            }, 2000);
                            
                            mostrarNotificacion(`🏠 Tipo detectado: ${option.text}`, 'success');
                            tipoDetectado = true;
                            return;
                        }
                    }
                }
            }
            
            if (!tipoDetectado) {
                mostrarNotificacion('ℹ️ Por favor selecciona el tipo de propiedad manualmente', 'info');
                selectElement.focus();
                selectElement.style.borderColor = '#ff9800';
                setTimeout(() => {
                    selectElement.style.borderColor = '#ddd';
                }, 2000);
            }
        }
        
        function agregarMarcador(prefix, location) {
            if (prefix === 'recogida') {
                if (markerRecogida) {
                    markerRecogida.setMap(null);
                }
                markerRecogida = new google.maps.Marker({
                    position: location,
                    map: map,
                    title: 'Punto de Recogida',
                    label: { text: 'A', color: 'white', fontWeight: 'bold' },
                    icon: { url: 'http://maps.google.com/mapfiles/ms/icons/green-dot.png' },
                    animation: google.maps.Animation.DROP
                });
                
                const infowindow = new google.maps.InfoWindow({
                    content: '<div style="padding: 10px;"><strong>Punto de Recogida</strong><br>' + 
                             document.getElementById('recogida_direccion').value + '</div>'
                });
                
                markerRecogida.addListener('click', function() {
                    infowindow.open(map, markerRecogida);
                });
                
            } else {
                if (markerEntrega) {
                    markerEntrega.setMap(null);
                }
                markerEntrega = new google.maps.Marker({
                    position: location,
                    map: map,
                    title: 'Punto de Entrega',
                    label: { text: 'B', color: 'white', fontWeight: 'bold' },
                    icon: { url: 'http://maps.google.com/mapfiles/ms/icons/red-dot.png' },
                    animation: google.maps.Animation.DROP
                });
                
                const infowindow = new google.maps.InfoWindow({
                    content: '<div style="padding: 10px;"><strong>Punto de Entrega</strong><br>' + 
                             document.getElementById('entrega_direccion').value + '</div>'
                });
                
                markerEntrega.addListener('click', function() {
                    infowindow.open(map, markerEntrega);
                });
            }
        }
        
        function calculateRoute() {
            const origen = document.getElementById('recogida_direccion').value;
            const destino = document.getElementById('entrega_direccion').value;
            
            if (!origen || !destino) {
                return;
            }
            
            document.getElementById('calculandoRuta').classList.add('active');
            
            const request = {
                origin: origen,
                destination: destino,
                travelMode: google.maps.TravelMode.DRIVING,
                unitSystem: google.maps.UnitSystem.METRIC,
                avoidHighways: false,
                avoidTolls: false
            };
            
            directionsService.route(request, function(result, status) {
                document.getElementById('calculandoRuta').classList.remove('active');
                
                if (status === google.maps.DirectionsStatus.OK) {
                    directionsRenderer.setDirections(result);
                    
                    const route = result.routes[0];
                    const leg = route.legs[0];
                    
                    const distanciaKm = (leg.distance.value / 1000).toFixed(1);
                    const duracionSegundos = leg.duration.value;
                    const horas = Math.floor(duracionSegundos / 3600);
                    const minutos = Math.round((duracionSegundos % 3600) / 60);
                    
                    document.getElementById('distancia_texto').textContent = distanciaKm + ' km';
                    
                    let tiempoTexto = '';
                    if (horas > 0) {
                        tiempoTexto = `${horas}h ${minutos}min`;
                    } else {
                        tiempoTexto = `${minutos} minutos`;
                    }
                    document.getElementById('tiempo_texto').textContent = tiempoTexto;
                    
                    map.fitBounds(route.bounds);
                    mostrarNotificacion(`✓ Ruta calculada: ${distanciaKm} km`, 'success');
                    
                } else {
                    console.error('Error al calcular la ruta:', status);
                    mostrarNotificacion('❌ No se pudo calcular la ruta. Verifica las direcciones.', 'error');
                    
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
        
        document.addEventListener('DOMContentLoaded', function() {
            if (typeof google !== 'undefined' && typeof google.maps !== 'undefined') {
                initMap();
            } else {
                console.error('Google Maps no se cargó correctamente. Verifica tu API Key.');
                mostrarNotificacion('⚠️ Error al cargar el mapa. Verifica la conexión.', 'error');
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
                    mostrarNotificacion('⚠️ Recomendamos seleccionar un día entre semana (Lunes a Viernes)', 'warning');
                } else {
                    this.classList.add('valid');
                    mostrarNotificacion('✓ Fecha de mudanza guardada', 'success');
                }
            });
            
            // Configurar hora por defecto
            const horaInput = document.getElementById('hora_mudanza');
            horaInput.value = '09:00';
            
            horaInput.addEventListener('change', function() {
                const hora = this.value;
                if (hora) {
                    const [horas, minutos] = hora.split(':');
                    const horaNum = parseInt(horas);
                    
                    if (horaNum < 8 || horaNum >= 20) {
                        mostrarNotificacion('⚠️ Por favor selecciona una hora entre 8:00 AM y 8:00 PM', 'warning');
                        this.value = '09:00';
                    } else {
                        this.classList.add('valid');
                        mostrarNotificacion('✓ Hora de mudanza guardada', 'success');
                    }
                }
            });
            
            document.getElementById('formMudanza').addEventListener('submit', function(e) {
                const recogidaDir = document.getElementById('recogida_direccion').value;
                const entregaDir = document.getElementById('entrega_direccion').value;
                const recogidaTipo = document.getElementById('recogida_tipo_propiedad').value;
                const entregaTipo = document.getElementById('entrega_tipo_propiedad').value;
                const fechaInput = document.getElementById('fecha_mudanza');
                const horaInput = document.getElementById('hora_mudanza');
                
                if (!recogidaDir || !entregaDir) {
                    e.preventDefault();
                    mostrarNotificacion('⚠️ Por favor selecciona direcciones válidas usando el autocompletado', 'warning');
                    
                    if (!recogidaDir) {
                        document.getElementById('recogida_cp').style.borderColor = '#e92828';
                        document.getElementById('recogida_cp').focus();
                    }
                    if (!entregaDir) {
                        document.getElementById('entrega_cp').style.borderColor = '#e92828';
                    }
                    
                    return false;
                }
                
                if (!recogidaTipo || !entregaTipo) {
                    e.preventDefault();
                    mostrarNotificacion('⚠️ Por favor selecciona el tipo de propiedad para ambas ubicaciones', 'warning');
                    
                    if (!recogidaTipo) {
                        document.getElementById('recogida_tipo_propiedad').style.borderColor = '#e92828';
                        document.getElementById('recogida_tipo_propiedad').focus();
                    }
                    if (!entregaTipo) {
                        document.getElementById('entrega_tipo_propiedad').style.borderColor = '#e92828';
                    }
                    
                    return false;
                }
                
                if (!fechaInput.value) {
                    e.preventDefault();
                    mostrarNotificacion('⚠️ Por favor selecciona una fecha de mudanza', 'warning');
                    fechaInput.style.borderColor = '#e92828';
                    fechaInput.focus();
                    return false;
                }
                
                if (!horaInput.value) {
                    e.preventDefault();
                    mostrarNotificacion('⚠️ Por favor selecciona una hora de mudanza', 'warning');
                    horaInput.style.borderColor = '#e92828';
                    horaInput.focus();
                    return false;
                }
                
                if (recogidaDir === entregaDir) {
                    e.preventDefault();
                    mostrarNotificacion('⚠️ Las direcciones de recogida y entrega deben ser diferentes', 'warning');
                    return false;
                }
                
                mostrarNotificacion('✓ Formulario válido. Procesando...', 'success');
                return true;
            });
            
            document.getElementById('recogida_tipo_propiedad').addEventListener('change', function() {
                if (this.value) {
                    this.classList.add('valid');
                    this.style.borderColor = '#4caf50';
                } else {
                    this.classList.remove('valid');
                    this.style.borderColor = '#ddd';
                }
            });
            
            document.getElementById('entrega_tipo_propiedad').addEventListener('change', function() {
                if (this.value) {
                    this.classList.add('valid');
                    this.style.borderColor = '#4caf50';
                } else {
                    this.classList.remove('valid');
                    this.style.borderColor = '#ddd';
                }
            });
            
            document.getElementById('recogida_cp').addEventListener('input', function() {
                this.style.borderColor = '#ddd';
            });
            
            document.getElementById('entrega_cp').addEventListener('input', function() {
                this.style.borderColor = '#ddd';
            });
            
            document.getElementById('recogida_cp').addEventListener('keydown', function(e) {
                if (e.keyCode === 13) {
                    e.preventDefault();
                }
            });
            
            document.getElementById('entrega_cp').addEventListener('keydown', function(e) {
                if (e.keyCode === 13) {
                    e.preventDefault();
                }
            });
        });
        
        window.addEventListener('error', function(e) {
            if (e.message && e.message.includes('Google Maps')) {
                console.error('Error de Google Maps:', e.message);
                mostrarNotificacion('❌ Error al cargar Google Maps. Verifica tu API Key.', 'error');
            }
        });
        
        if (window.location.hostname === 'localhost' || window.location.hostname === '127.0.0.1') {
            console.log('🔧 Modo DEBUG activado');
            console.log('📍 Tipos de propiedad cargados:', TIPOS_PROPIEDAD);
            
            window.addEventListener('load', function() {
                if (typeof google !== 'undefined') {
                    console.log('✅ Google Maps API cargada correctamente');
                } else {
                    console.error('❌ Google Maps API NO cargada');
                }
            });
        }
    </script>
</body>
</html>