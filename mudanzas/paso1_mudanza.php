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
    $_SESSION['referencia_cotizacion'] = date('Ymd') . rand(1, 9);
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
        'recogida_tiene_ascensor' => isset($_POST['recogida_tiene_ascensor']) ? (int)$_POST['recogida_tiene_ascensor'] : 0,
        'recogida_piso' => isset($_POST['recogida_piso']) ? (int)$_POST['recogida_piso'] : 1,
        'entrega_cp' => isset($_POST['entrega_cp']) ? $_POST['entrega_cp'] : '',
        'entrega_direccion' => isset($_POST['entrega_direccion']) ? $_POST['entrega_direccion'] : '',
        'entrega_localidad' => isset($_POST['entrega_localidad']) ? $_POST['entrega_localidad'] : '',
        'entrega_provincia' => isset($_POST['entrega_provincia']) ? $_POST['entrega_provincia'] : '',
        'entrega_tipo_propiedad' => isset($_POST['entrega_tipo_propiedad']) ? $_POST['entrega_tipo_propiedad'] : '',
        'entrega_tiene_ascensor' => isset($_POST['entrega_tiene_ascensor']) ? (int)$_POST['entrega_tiene_ascensor'] : 0,
        'entrega_piso' => isset($_POST['entrega_piso']) ? (int)$_POST['entrega_piso'] : 1,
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
     <style>
        button.btn-seleccionar-fecha {
            background: #c21b1b !important;
        }
        /* =================================================================
   ESTILOS MEJORADOS PARA CALENDARIO CON POCA DISPONIBILIDAD
   Borde marcado + Fondo claro para mejor visualización
   ================================================================= */

/* Días con POCA DISPONIBILIDAD - NARANJA */
.dia-calendario.poca-disponibilidad {
    background: linear-gradient(135deg, #fff3e0 0%, #ffe0b2 100%) !important;
    color: #e65100 !important;
    font-weight: 700;
    border: 3px solid #ff6f00;
    box-shadow: 0 2px 8px rgba(255, 111, 0, 0.2);
    position: relative;
}

.dia-calendario.poca-disponibilidad:hover {
    background: linear-gradient(135deg, #ffe0b2 0%, #ffcc80 100%) !important;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(255, 111, 0, 0.3);
    border-color: #f57c00;
}

.dia-calendario.poca-disponibilidad::after {
    content: '⚠️';
    position: absolute;
    top: 2px;
    right: 2px;
    font-size: 10px;
}

/* Días RESERVADOS - ROJO */
.dia-calendario.reservado {
    background: linear-gradient(135deg, #ffebee 0%, #ffcdd2 100%) !important;
    color: #b71c1c !important;
    font-weight: 700;
    border: 3px solid #d32f2f;
    cursor: not-allowed !important;
    box-shadow: 0 2px 8px rgba(211, 47, 47, 0.2);
}

.dia-calendario.reservado:hover {
    background: linear-gradient(135deg, #ffebee 0%, #ffcdd2 100%) !important;
    transform: none !important;
}

/* Fechas especiales reservadas (25/12, 01/01, 09/01) */
.dia-calendario.fecha-especial-reservada {
    position: relative;
}

.dia-calendario.fecha-especial-reservada::before {
    content: '🚫';
    position: absolute;
    top: 2px;
    right: 2px;
    font-size: 10px;
}

/* Días DISPONIBLES - VERDE */
.dia-calendario.disponible {
    background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%);
    color: #1b5e20;
    font-weight: 600;
    border: 3px solid #388e3c;
    cursor: pointer;
    transition: all 0.3s ease;
}

.dia-calendario.disponible:hover {
    background: linear-gradient(135deg, #c8e6c9 0%, #a5d6a7 100%);
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(56, 142, 60, 0.3);
    border-color: #2e7d32;
}

/* Días PASADOS - GRIS (mantener como está) */
.dia-calendario.pasado {
    background: #e0e0e0;
    color: #9e9e9e;
    cursor: not-allowed;
    border: 1px solid #bdbdbd;
}

/* LEYENDA DEL CALENDARIO */
.leyenda-calendario {
    display: flex;
    justify-content: center;
    gap: 20px;
    flex-wrap: wrap;
    margin-top: 20px;
    padding: 15px;
    background: #f5f5f5;
    border-radius: 8px;
}

.leyenda-item {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 13px;
    color: #333;
    font-weight: 500;
}

.indicador {
    width: 24px;
    height: 24px;
    border-radius: 4px;
    display: inline-block;
    border: 3px solid transparent;
}

/* Indicador DISPONIBLE - Verde claro con borde verde oscuro */
.indicador.disponible {
    background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%);
    border-color: #388e3c;
}

/* Indicador POCA DISPONIBILIDAD - Naranja claro con borde naranja oscuro */
.indicador.poca-disponibilidad {
    background: linear-gradient(135deg, #fff3e0 0%, #ffe0b2 100%);
    border-color: #ff6f00;
}

/* Indicador RESERVADO - Rojo claro con borde rojo oscuro */
.indicador.reservado {
    background: linear-gradient(135deg, #ffebee 0%, #ffcdd2 100%);
    border-color: #d32f2f;
}

/* Indicador NO DISPONIBLE - Gris */
.indicador.pasado {
    background: #e0e0e0;
    border-color: #bdbdbd;
}

/* Estilos base del calendario (si no existen) */
.dia-calendario {
    padding: 12px;
    text-align: center;
    border-radius: 8px;
    font-size: 14px;
    transition: all 0.3s ease;
    min-height: 45px;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* Día actual con borde especial azul */
.dia-calendario.hoy {
    box-shadow: 0 0 0 3px #2196f3 !important;
}

/* Animación suave para días con poca disponibilidad */
@keyframes pulse-naranja {
    0%, 100% {
        box-shadow: 0 2px 8px rgba(255, 111, 0, 0.2);
    }
    50% {
        box-shadow: 0 4px 16px rgba(255, 111, 0, 0.4);
    }
}

.dia-calendario.poca-disponibilidad {
    animation: pulse-naranja 2s ease-in-out infinite;
}

/* Mejorar contraste del texto en días claros */
.dia-calendario.disponible,
.dia-calendario.poca-disponibilidad,
.dia-calendario.reservado {
    text-shadow: 0 1px 2px rgba(255, 255, 255, 0.5);
}

/* Responsive para móviles */
@media (max-width: 768px) {
    .leyenda-calendario {
        gap: 12px;
        padding: 12px;
    }
    
    .leyenda-item {
        font-size: 11px;
    }
    
    .indicador {
        width: 20px;
        height: 20px;
        border-width: 2px;
    }
    
    .dia-calendario {
        padding: 8px;
        font-size: 12px;
        min-height: 35px;
        border-width: 2px;
    }
    
    .dia-calendario.hoy {
        box-shadow: 0 0 0 2px #2196f3 !important;
    }
}

/* Efecto de hover más suave */
.dia-calendario.disponible:active,
.dia-calendario.poca-disponibilidad:active {
    transform: translateY(0);
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
}

/* Mejorar la visibilidad de los iconos */
.dia-calendario.poca-disponibilidad::after,
.dia-calendario.fecha-especial-reservada::before {
    font-size: 12px;
    filter: drop-shadow(0 1px 2px rgba(0, 0, 0, 0.2));
}

/* ========================================
   ESTILOS PARA MODAL DE FERRY
   ======================================== */
.modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.7);
    display: flex;
    justify-content: center;
    align-items: center;
    z-index: 99999;
    animation: fadeIn 0.3s ease;
}

.modal-contenido {
    background: white;
    padding: 40px;
    border-radius: 15px;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
    max-width: 550px;
    width: 90%;
    text-align: center;
    animation: slideDown 0.4s ease;
}

.modal-icono {
    font-size: 60px;
    margin-bottom: 20px;
}

.modal-titulo {
    font-size: 26px;
    font-weight: 700;
    color: #333;
    margin-bottom: 15px;
}

.modal-descripcion {
    font-size: 16px;
    color: #666;
    margin-bottom: 30px;
    line-height: 1.6;
}

.modal-botones {
    display: flex;
    gap: 15px;
    justify-content: center;
    flex-wrap: wrap;
}

.btn-modal {
    padding: 15px 35px;
    font-size: 16px;
    font-weight: 600;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.3s ease;
    min-width: 180px;
}

.btn-no-ferry {
    background: #4caf50;
    color: white;
}

.btn-no-ferry:hover {
    background: #45a049;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(76, 175, 80, 0.3);
}

.btn-si-ferry {
    background: #f44336;
    color: white;
}

.btn-si-ferry:hover {
    background: #da190b;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(244, 67, 54, 0.3);
}

@keyframes fadeIn {
    from {
        opacity: 0;
    }
    to {
        opacity: 1;
    }
}

@keyframes slideDown {
    from {
        transform: translateY(-50px);
        opacity: 0;
    }
    to {
        transform: translateY(0);
        opacity: 1;
    }
}

@media (max-width: 600px) {
    .modal-contenido {
        padding: 30px 20px;
    }
    
    .modal-titulo {
        font-size: 22px;
    }
    
    .modal-descripcion {
        font-size: 14px;
    }
    
    .modal-botones {
        flex-direction: column;
    }
    
    .btn-modal {
        width: 100%;
    }
}
     </style>
</head>
<body>
    <!-- ========================================
         MODAL DE VERIFICACIÓN DE FERRY
         ======================================== -->
    <div id="modalFerry" class="modal-overlay">
        <div class="modal-contenido">
            <div class="modal-icono">🚢</div>
            <h2 class="modal-titulo">¿Tu ruta requiere cruzar en Ferry?</h2>
            <p class="modal-descripcion">
                Por favor, indícanos si tu mudanza necesita cruzar en ferry. 
                Esto nos ayudará a ofrecerte el mejor servicio.
            </p>
            <div class="modal-botones">
                <button type="button" class="btn-modal btn-no-ferry" onclick="cerrarModalFerry()">
                    ✅ No hay Ferry
                </button>
                <button type="button" class="btn-modal btn-si-ferry" onclick="redirigirContacto()">
                    🚢 Sí hay Ferry
                </button>
            </div>
        </div>
    </div>

    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyClUN6saDKucViop_EO79Ks5xraGy1-hAU&libraries=places,geometry"></script>
    
    <div class="container">
        <div class="header">
            <h1>¿De dónde y hacia dónde te mudas?</h1>
            <div style="text-align: right;">
                <div class="referencia">Referencia de cotización: <?php echo htmlspecialchars($referencia); ?></div>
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
                    <!--
                    <div class="form-group" style="margin-top: 15px;">
                        <label style="font-size: 14px; font-weight: 500; margin-bottom: 10px; display: block;">
                            ¿La propiedad tiene ascensor o escaleras? *
                        </label>
                        <div style="display: flex; gap: 20px;">
                            <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                                <input type="radio" name="recogida_tipo_acceso" id="recogida_ascensor" value="1"  style="width: 18px; height: 18px;">
                                <span style="font-size: 14px;">🛗 Ascensor</span>
                            </label>
                            <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                                <input type="radio" name="recogida_tipo_acceso" id="recogida_escalera" value="0"  style="width: 18px; height: 18px;">
                                <span style="font-size: 14px;">🪜 Escalera</span>
                            </label>
                        </div>
                        <input type="hidden" name="recogida_tiene_ascensor" id="recogida_tiene_ascensor" value="0">
                    </div>
                    -->
                    <div class="form-group" id="recogida_campo_piso" style="display: none; margin-top: 15px;">
                        <label for="recogida_piso">📊 ¿En qué piso está la propiedad?</label>
                        <input type="number" name="recogida_piso" id="recogida_piso" min="1" max="20" value="1" style="width: 120px; padding: 10px;">
                        <div style="display: flex; align-items: center; gap: 8px; margin-top: 8px; padding: 10px; background-color: rgba(255, 193, 7, 0.1); border-radius: 6px; font-size: 13px; color: #f57c00;">
                            <span>ℹ️</span> ⚠️ Escaleras tiene un costo extra de 5€ por cada planta por cada artículo ⚠️
                        </div>
                        <div id="recogida_cargo_info" style="display: none; margin-top: 8px; padding: 10px; background-color: rgba(76, 175, 80, 0.1); border-radius: 6px; font-size: 14px; color: #2e7d32; font-weight: 500;">
                            💶 Cargo adicional: <strong id="recogida_cargo_monto">0€</strong>
                        </div>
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
                    <!--
                    <div class="form-group" style="margin-top: 15px;">
                        <label style="font-size: 14px; font-weight: 500; margin-bottom: 10px; display: block;">
                            ¿La propiedad tiene ascensor o escaleras? *
                        </label>
                        <div style="display: flex; gap: 20px;">
                            <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                                <input type="radio" name="entrega_tipo_acceso" id="entrega_ascensor" value="1"  style="width: 18px; height: 18px;">
                                <span style="font-size: 14px;">🛗 Ascensor</span>
                            </label>
                            <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                                <input type="radio" name="entrega_tipo_acceso" id="entrega_escalera" value="0"  style="width: 18px; height: 18px;">
                                <span style="font-size: 14px;">🪜 Escalera</span>
                            </label>
                        </div>
                        <input type="hidden" name="entrega_tiene_ascensor" id="entrega_tiene_ascensor" value="0">
                    </div>
                    -->
                    <div class="form-group" id="entrega_campo_piso" style="display: none; margin-top: 15px;">
                        <label for="entrega_piso">📊 ¿En qué piso está la propiedad?</label>
                        <input type="number" name="entrega_piso" id="entrega_piso" min="1" max="20" value="1" style="width: 120px; padding: 10px;">
                        <div style="display: flex; align-items: center; gap: 8px; margin-top: 8px; padding: 10px; background-color: rgba(255, 193, 7, 0.1); border-radius: 6px; font-size: 13px; color: #f57c00;">
                            <span>ℹ️</span> ⚠️ Escaleras tiene un costo extra de 5€ por cada planta por cada artículo ⚠️
                        </div>
                        <div id="entrega_cargo_info" style="display: none; margin-top: 8px; padding: 10px; background-color: rgba(76, 175, 80, 0.1); border-radius: 6px; font-size: 14px; color: #2e7d32; font-weight: 500;">
                            💶 Cargo adicional: <strong id="entrega_cargo_monto">0€</strong>
                        </div>
                    </div>
                </div>
            </div>
            
        <div class="fecha-mapa-container">
<!-- FRAGMENTO PARA AGREGAR/REEMPLAZAR EN paso1_mudanza.php -->
<!-- Este código mejora la sección de fecha y hora con validación obligatoria -->

<!-- Reemplazar la sección de fecha y hora (aproximadamente líneas 174-212) con esto: -->

<div class="seccion">
    <h2>📅 Fecha y Hora de Mudanza</h2>
    
    <!-- Alerta que aparece si intenta continuar sin seleccionar fecha -->
    <div id="alertaFecha" style="display: none; padding: 12px; background-color: #fff3cd; border: 1px solid #ffc107; border-radius: 6px; margin-bottom: 15px; animation: shake 0.5s;">
        <div style="display: flex; align-items: center; gap: 10px;">
            <span style="font-size: 20px;">⚠️</span>
            <span style="color: #856404; font-weight: 500;">Debes seleccionar una fecha y hora desde el calendario antes de continuar</span>
        </div>
    </div>
    
    <div class="form-group">
        <label>Selecciona la fecha de tu mudanza *</label>
        <div style="position: relative;">
            <input 
                type="hidden" 
                name="fecha_mudanza" 
                id="fecha_mudanza"
                required
            >
            <input 
                type="hidden" 
                name="hora_mudanza" 
                id="hora_mudanza"
                required
            >
            
            <button 
                type="button" 
                class="btn-seleccionar-fecha" 
                onclick="abrirModalCalendario()"
                style="width: 100%; padding: 15px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border: none; border-radius: 8px; font-size: 16px; font-weight: 600; cursor: pointer; transition: all 0.3s; box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);"
                onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 20px rgba(102, 126, 234, 0.5)'"
                onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 15px rgba(102, 126, 234, 0.4)'"
            >
                📅 Seleccionar Fecha y Hora
            </button>
        </div>
        
        <div 
            id="fechaHoraSeleccionada" 
            style="display: none; margin-top: 15px; padding: 15px; background-color: #e8f5e9; border: 2px solid #4caf50; border-radius: 8px;"
        >
            <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 10px;">
                <span style="font-size: 20px;">✓</span>
                <span style="font-weight: 600; color: #2e7d32;">Fecha y hora seleccionadas:</span>
            </div>
            <div style="margin-left: 30px;">
                <div style="margin-bottom: 8px;">
                    <span style="font-weight: 500;">📅 Fecha:</span>
                    <span id="fechaSeleccionadaTexto" style="margin-left: 8px; color: #424242;"></span>
                </div>
                <div>
                    <span style="font-weight: 500;">⏰ Horario:</span>
                    <span id="horaSeleccionadaTexto" style="margin-left: 8px; color: #424242;"></span>
                </div>
            </div>
        </div>
        
        <p class="campo-nota" style="margin-top: 10px; font-size: 13px; color: #666;">
            * La selección de fecha y hora es <strong>obligatoria</strong> para continuar
        </p>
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

            // --- OPCIÓN C: Aviso en tiempo real + limpieza al perder foco ---

            // Crear aviso inline debajo del input
            const aviso = document.createElement('div');
            aviso.id = prefix + '_aviso_google';
            aviso.style.cssText = 'display:none; margin-top:6px; padding:8px 12px; background:#fff8e1; border:1px solid #ffc107; border-radius:6px; font-size:13px; color:#856404;';
            aviso.innerHTML = '👆 Escribe tu dirección y selecciona una opción del listado desplegable';
            input.parentNode.insertBefore(aviso, input.nextSibling);

            // Flag: true SOLO cuando place_changed recibe geometría válida.
            // false cuando el usuario escribe teclas reales (no flechas/Enter/Escape).
            let direccionConfirmada = false;

            input.addEventListener('keydown', function(e) {
                const teclaNavegacion = [13, 27, 38, 40].indexOf(e.keyCode) !== -1;
                if (!teclaNavegacion) {
                    direccionConfirmada = false;
                    aviso.style.display = 'block';
                }
            });

            // Limpiar si pierde el foco sin haber confirmado selección válida
            input.addEventListener('blur', function() {
                setTimeout(function() {
                    if (!direccionConfirmada && input.value.trim() !== '') {
                        input.value = '';
                        input.style.borderColor = '#f44336';
                        aviso.style.display = 'none';
                        mostrarNotificacion('⚠️ Debes seleccionar una dirección del listado de sugerencias', 'error');
                        setTimeout(function() { input.style.borderColor = '#ddd'; }, 3000);
                    } else if (direccionConfirmada) {
                        aviso.style.display = 'none';
                    }
                }, 400);
            });

            // --- FIN OPCIÓN C ---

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

                // Dirección válida: confirmar y procesar
                direccionConfirmada = true;
                aviso.style.display = 'none';
                input.style.borderColor = '#4caf50';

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
        
        // Función para actualizar fecha y hora desde el calendario modal
        window.actualizarFechaHoraDesdeCalendario = function(fecha, hora) {
            const fechaInput = document.getElementById('fecha_mudanza');
            const horaInput = document.getElementById('hora_mudanza');
            
            fechaInput.value = fecha;
            horaInput.value = hora;
            
            fechaInput.classList.add('valid');
            horaInput.classList.add('valid');
            
            const changeEvent = new Event('change', { bubbles: true });
            fechaInput.dispatchEvent(changeEvent);
            horaInput.dispatchEvent(changeEvent);
            
            const fechaObj = new Date(fecha + 'T00:00:00');
            const opciones = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
            const fechaFormateada = fechaObj.toLocaleDateString('es-ES', opciones);
            
            const horaFormateada = `${hora} - ${parseInt(hora.split(':')[0]) + 2}:00`;
            
            document.getElementById('fechaSeleccionadaTexto').textContent = fechaFormateada;
            document.getElementById('horaSeleccionadaTexto').textContent = horaFormateada;
            document.getElementById('fechaHoraSeleccionada').style.display = 'block';
            document.getElementById('alertaFecha').style.display = 'none';
            
            window.fechaHoraSeleccionadaDesdeCalendario = true;
            
            const diaSemana = fechaObj.getUTCDay();
            if (diaSemana === 0 || diaSemana === 6) {
                mostrarNotificacion('⚠️ Has seleccionado un fin de semana. Recomendamos días entre semana.', 'warning');
            } else {
                mostrarNotificacion('✓ Fecha y hora de mudanza guardadas correctamente', 'success');
            }
        };
        
        document.addEventListener('DOMContentLoaded', function() {
            if (typeof google !== 'undefined' && typeof google.maps !== 'undefined') {
                initMap();
            } else {
                console.error('Google Maps no se cargó correctamente.');
                mostrarNotificacion('⚠️ Error al cargar el mapa.', 'error');
            }
            
            // Lógica para campos de piso y escaleras
            // MODIFICADO: Ya NO se limita a ciertos tipos, SIEMPRE pregunta si tiene escalera
            
            function calcularCargoEscaleras(piso) {
                if (piso <= 1) return 0;
                return (piso - 1) * 5;
            }
            
            function actualizarCampoPiso(prefix) {
                const radioEscalera = document.getElementById(prefix + '_escalera');
                const radioAscensor = document.getElementById(prefix + '_ascensor');
                const campoPiso = document.getElementById(prefix + '_campo_piso');
                const inputPiso = document.getElementById(prefix + '_piso');
                const hiddenAscensor = document.getElementById(prefix + '_tiene_ascensor');
                
                const tieneEscalera = radioEscalera && radioEscalera.checked;
                const tieneAscensor = radioAscensor && radioAscensor.checked;
                
                if (tieneAscensor) {
                    hiddenAscensor.value = '1';
                } else if (tieneEscalera) {
                    hiddenAscensor.value = '0';
                }
                
                // SIEMPRE mostrar campo si selecciona ESCALERA
                if (tieneEscalera) {
                    campoPiso.style.display = 'block';
                    actualizarCargoDisplay(prefix);
                } else {
                    campoPiso.style.display = 'none';
                    inputPiso.value = '1';
                }
            }
            
            function actualizarCargoDisplay(prefix) {
                const inputPiso = document.getElementById(prefix + '_piso');
                const cargoInfo = document.getElementById(prefix + '_cargo_info');
                const cargoMonto = document.getElementById(prefix + '_cargo_monto');
                
                const piso = parseInt(inputPiso.value) || 1;
                const cargo = calcularCargoEscaleras(piso);
                
                if (cargo > 0) {
                    cargoInfo.style.display = 'block';
                    cargoMonto.textContent = cargo + '€';
                } else {
                    cargoInfo.style.display = 'none';
                }
            }
            
            // Event listeners para RECOGIDA
            document.getElementById('recogida_ascensor').addEventListener('change', function() {
                actualizarCampoPiso('recogida');
            });
            
            document.getElementById('recogida_escalera').addEventListener('change', function() {
                actualizarCampoPiso('recogida');
            });
            
            document.getElementById('recogida_piso').addEventListener('input', function() {
                actualizarCargoDisplay('recogida');
            });
            
            // Event listeners para ENTREGA
            document.getElementById('entrega_ascensor').addEventListener('change', function() {
                actualizarCampoPiso('entrega');
            });
            
            document.getElementById('entrega_escalera').addEventListener('change', function() {
                actualizarCampoPiso('entrega');
            });
            
            document.getElementById('entrega_piso').addEventListener('input', function() {
                actualizarCargoDisplay('entrega');
            });
            
            document.getElementById('recogida_tipo_propiedad').addEventListener('change', function() {
                if (this.value) {
                    this.classList.add('valid');
                    this.style.borderColor = '#4caf50';
                }
            });
            
            document.getElementById('entrega_tipo_propiedad').addEventListener('change', function() {
                if (this.value) {
                    this.classList.add('valid');
                    this.style.borderColor = '#4caf50';
                }
            });
            
            document.getElementById('recogida_cp').addEventListener('input', function() {
                this.style.borderColor = '#ddd';
            });
            
            document.getElementById('entrega_cp').addEventListener('input', function() {
                this.style.borderColor = '#ddd';
            });
            
            document.getElementById('recogida_cp').addEventListener('keydown', function(e) {
                if (e.keyCode === 13) e.preventDefault();
            });
            
            document.getElementById('entrega_cp').addEventListener('keydown', function(e) {
                if (e.keyCode === 13) e.preventDefault();
            });
        });
        

window.fechaSeleccionadaValida = false;

// Sobrescribir la función actualizarFechaHoraDesdeCalendario para marcar como válida
const actualizarOriginal = window.actualizarFechaHoraDesdeCalendario;
window.actualizarFechaHoraDesdeCalendario = function(fecha, hora) {
    // Llamar a la función original
    if (typeof actualizarOriginal === 'function') {
        actualizarOriginal(fecha, hora);
    }
    
    // Marcar como válida la selección
    window.fechaSeleccionadaValida = true;
    
    // Habilitar el botón siguiente si el horario es disponible
    const btnSiguiente = document.querySelector('button[name="siguiente"]');
    if (btnSiguiente) {
        // Esperar un momento para que se verifique la disponibilidad
        setTimeout(function() {
            if (typeof horarioDisponible !== 'undefined' && horarioDisponible) {
                btnSiguiente.disabled = false;
                btnSiguiente.style.opacity = '1';
                btnSiguiente.style.cursor = 'pointer';
            }
        }, 500);
    }
};

// Validación adicional al enviar el formulario
document.addEventListener('DOMContentLoaded', function() {
    const formulario = document.getElementById('formMudanza');
    
    if (formulario) {
        // Agregar listener para el evento submit
        formulario.addEventListener('submit', function(e) {
            if (!window.fechaSeleccionadaValida) {
                e.preventDefault();
                e.stopPropagation();
                
                // Mostrar alerta
                const alertaFecha = document.getElementById('alertaFecha');
                if (alertaFecha) {
                    alertaFecha.style.display = 'block';
                    
                    // Scroll hasta la alerta
                    alertaFecha.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    
                    // Hacer que parpadee
                    setTimeout(function() {
                        alertaFecha.style.animation = 'pulse 0.5s ease-in-out 3';
                    }, 300);
                }
                
                // Mostrar notificación
                if (typeof mostrarNotificacion === 'function') {
                    mostrarNotificacion('⚠️ Por favor, selecciona una fecha y hora desde el calendario', 'error');
                }
                
                return false;
            }
        }, true);
    }
});

    </script>

    <!-- ========================================
         JAVASCRIPT PARA EL MODAL DE FERRY
         ======================================== -->
    <script>
        // Función para cerrar el modal y continuar con el flujo normal
        function cerrarModalFerry() {
            const modal = document.getElementById('modalFerry');
            if (modal) {
                modal.style.animation = 'fadeOut 0.3s ease';
                setTimeout(function() {
                    modal.style.display = 'none';
                }, 300);
            }
        }
        
        // Función para redirigir a la página de contacto si hay ferry
        function redirigirContacto() {
            window.location.href = 'https://portesymudanzassaura.com/#contacto';
        }
        
        // Mostrar el modal automáticamente al cargar la página
        window.addEventListener('DOMContentLoaded', function() {
            const modal = document.getElementById('modalFerry');
            if (modal) {
                modal.style.display = 'flex';
            }
        });
        
        // Agregar animación de fadeOut al CSS
        const style = document.createElement('style');
        style.textContent = `
            @keyframes fadeOut {
                from {
                    opacity: 1;
                }
                to {
                    opacity: 0;
                }
            }
        `;
        document.head.appendChild(style);
    </script>
</body>
</html>