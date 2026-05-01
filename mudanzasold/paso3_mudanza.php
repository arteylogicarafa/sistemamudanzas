<?php
// paso3_mudanza.php
require_once 'db.php';
require_once 'enviar_email_cotizacion.php';
session_start();

// Verificar que existen los pasos anteriores
if (!isset($_SESSION['paso1']) || !isset($_SESSION['paso2'])) {
    header('Location: paso1_mudanza.php');
    exit;
}



function generarReferenciaUnica($conn) {
    $intentos = 0;
    $max_intentos = 10;
    
    do {
        $fecha = date('Ymd'); // 20241027
        $microsegundos = substr(microtime(false), 2, 3); // 3 dígitos de microsegundos
        $aleatorio = str_pad(mt_rand(0, 999), 3, '0', STR_PAD_LEFT); // 3 dígitos aleatorios
        
        $referencia = $fecha . $microsegundos . $aleatorio;
        
        // Verificar si ya existe
        $stmt = $conn->prepare("SELECT COUNT(*) as count FROM cotizaciones WHERE referencia = ?");
        $stmt->bind_param("s", $referencia);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $stmt->close();
        
        if ($row['count'] == 0) {
            // Referencia única encontrada
            error_log("✅ Referencia única generada: " . $referencia);
            return $referencia;
        }
        
        error_log("⚠️ Referencia duplicada: " . $referencia . " - Reintentando...");
        $intentos++;
        usleep(100); // 0.1 milisegundos
        
    } while ($intentos < $max_intentos);
    
    // Si después de 10 intentos no se pudo, usar timestamp completo
    $referencia_final = date('YmdHis') . mt_rand(100000, 999999);
    error_log("⚠️ Usando referencia con timestamp completo: " . $referencia_final);
    return $referencia_final;
}


$mensaje_exito = '';
$mensaje_error = '';

// Procesar formulario si se envía
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['finalizar'])) {
    $conn = getConnection();
    
    try {
        // Iniciar transacción
        $conn->begin_transaction();
        
        // 1. INSERTAR O BUSCAR CLIENTE
        $email = trim($_POST['email']);
        $nombre = trim($_POST['nombre']);
        $apellidos = trim($_POST['apellidos']);
        $telefono = trim($_POST['telefono']);
        $telefono_alt = trim($_POST['telefono_alternativo']);
        $notas = trim($_POST['notas']);
        
        // Verificar si el cliente ya existe
        $stmt = $conn->prepare("SELECT id FROM clientes WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $cliente_id = $row['id'];
            
            $stmt_update = $conn->prepare("UPDATE clientes SET nombre = ?, apellidos = ?, telefono = ?, telefono_alternativo = ?, notas = ? WHERE id = ?");
            $stmt_update->bind_param("sssssi", $nombre, $apellidos, $telefono, $telefono_alt, $notas, $cliente_id);
            $stmt_update->execute();
            $stmt_update->close();
        } else {
            $stmt_insert = $conn->prepare("INSERT INTO clientes (nombre, apellidos, email, telefono, telefono_alternativo, notas) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt_insert->bind_param("ssssss", $nombre, $apellidos, $email, $telefono, $telefono_alt, $notas);
            $stmt_insert->execute();
            $cliente_id = $conn->insert_id;
            $stmt_insert->close();
        }
        $stmt->close();
        
        // 2. INSERTAR COTIZACIÓN
        $paso1 = $_SESSION['paso1'];
        // SIEMPRE generar nueva referencia única en cada envío
        $_SESSION['referencia_cotizacion'] = generarReferenciaUnica($conn);
        $referencia = $_SESSION['referencia_cotizacion'];
        error_log("🔵 Nueva referencia generada: " . $referencia);
        
        $fecha_mudanza = (!empty($paso1['fecha_mudanza'])) ? $paso1['fecha_mudanza'] : NULL;
        $sin_fecha_valor = empty($paso1['fecha_mudanza']) ? 1 : 0;
        
        // ⭐ CALCULAR TIEMPO EN HORAS (DECIMAL)
        $tiempo_horas = isset($paso1['tiempo_estimado_minutos']) ? 
            round($paso1['tiempo_estimado_minutos'] / 60, 2) : 0;
        
        // ⭐ OBTENER DISTANCIA CALCULADA (de JavaScript)
        $distancia_km = isset($_POST['distancia_calculada_km']) && $_POST['distancia_calculada_km'] > 0 ? 
            floatval($_POST['distancia_calculada_km']) : 
            (isset($paso1['distancia_km']) ? $paso1['distancia_km'] : 0);
        
        // ⭐ OBTENER COSTOS ADICIONALES
        $costo_base = isset($_POST['costo_base']) ? floatval($_POST['costo_base']) : 80.00;
        $ayudante_extra = isset($_POST['trabajador_adicional']) ? intval($_POST['trabajador_adicional']) : 0;
        // Nuevos costos individuales
        $costo_embalaje = isset($_POST['costo_total_embalaje']) ? floatval($_POST['costo_total_embalaje']) : 0;
        $costo_montaje = isset($_POST['costo_total_montaje']) ? floatval($_POST['costo_total_montaje']) : 0;
        $costo_desmontaje = isset($_POST['costo_total_desmontaje']) ? floatval($_POST['costo_total_desmontaje']) : 0;

        
        // ⭐ METROS CUADRADOS Y TRANSPORTE EXTRA
        $total_metros_cubicos = isset($_POST["total_metros_cubicos"]) ? floatval($_POST["total_metros_cubicos"]) : 0;
        $costo_transporte_extra = isset($_POST["costo_transporte_extra"]) ? floatval($_POST["costo_transporte_extra"]) : 0;
        // Para mantener compatibilidad, “costo_servicios” puede ser la suma total de los tres
        $costo_servicios = $costo_embalaje + $costo_montaje + $costo_desmontaje;        
        //
        $costo_distancia = isset($_POST['costo_kilometros']) ? floatval($_POST['costo_kilometros']) : ($distancia_km * 1.30);
        $costo_ayudante = isset($_POST['costo_trabajador_valor']) ? floatval($_POST['costo_trabajador_valor']) : 0;
        $subtotal = floatval($paso2['total']);
        $total_final = isset($_POST['total_final_valor']) ? floatval($_POST['total_final_valor']) : ($paso2['total'] + $costo_base);
        $metodo_pago = isset($_POST['metodo_pago']) && in_array($_POST['metodo_pago'], ['redsys', 'destino', 'paypal']) ? $_POST['metodo_pago'] : 'destino';

        // ⭐⭐⭐ NUEVO - OBTENER DATOS DE TIPO DE PAGO ⭐⭐⭐
        $tipo_pago = isset($_POST['tipo_pago']) && in_array($_POST['tipo_pago'], ['completo', 'reserva']) ? $_POST['tipo_pago'] : 'completo';
        $descuento_aplicado = isset($_POST['descuento_aplicado']) ? floatval($_POST['descuento_aplicado']) : 0;
        $total_con_descuento = isset($_POST['total_con_descuento']) ? floatval($_POST['total_con_descuento']) : $total_final;
        $monto_reserva = isset($_POST['monto_reserva']) ? floatval($_POST['monto_reserva']) : 0;
        $monto_pendiente = isset($_POST['monto_pendiente']) ? floatval($_POST['monto_pendiente']) : 0;
        error_log("DEBUG - Valores recibidos:");
        error_log("costo_base: " . $costo_base);
        error_log("ayudante_extra: " . $ayudante_extra);
        error_log("costo_servicios (embalaje): " . $costo_servicios);
        error_log("costo_embalaje: " . $costo_embalaje);
        error_log("costo_montaje: " . $costo_montaje);
        error_log("costo_desmontaje: " . $costo_desmontaje);
        error_log("costo_distancia: " . $costo_distancia);
        error_log("costo_ayudante: " . $costo_ayudante);
        error_log("distancia_km: " . $distancia_km);
        error_log("subtotal: " . $subtotal);
        error_log("total_final: " . $total_final);
        error_log("total_metros_cubicos: " . $total_metros_cubicos);
        error_log("costo_transporte_extra: " . $costo_transporte_extra);
        
        error_log("DEBUG - Tipo de pago:");
        error_log("tipo_pago: " . $tipo_pago);
        error_log("descuento_aplicado: " . $descuento_aplicado);
        error_log("total_con_descuento: " . $total_con_descuento);
        error_log("monto_reserva: " . $monto_reserva);
        error_log("monto_pendiente: " . $monto_pendiente);
       $sql_cotizacion = "INSERT INTO cotizaciones (
            cliente_id,
            referencia,
            recogida_codigo_postal,
            recogida_direccion,
            recogida_localidad,
            recogida_provincia,
            recogida_tipo_propiedad_id,
            entrega_codigo_postal,
            entrega_direccion,
            entrega_localidad,
            entrega_provincia,
            entrega_tipo_propiedad_id,
            fecha_mudanza,
            sin_fecha,
            estado,
            distancia_km,
            tiempo_estimado_horas,
            ayudante_extra,
            costo_ayudante,
            costo_servicios,
            total_metros_cubicos,
            costo_transporte_extra,
            costo_embalaje,
            costo_montaje,
            costo_desmontaje,
            costo_distancia,
            subtotal,
            total_final,
            metodo_pago,
            tipo_pago,
            descuento_aplicado,
            total_con_descuento,
            monto_reserva,
            monto_pendiente
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        
        $stmt_cot = $conn->prepare($sql_cotizacion);
        
        if (!$stmt_cot) {
            throw new Exception("Error al preparar consulta: " . $conn->error);
        }
        
        $estado = 'pendiente';
        
        // ⭐ DEBUG: Verificar que todas las variables existan
        error_log("=== VERIFICACIÓN DE VARIABLES ===");
        error_log("1. cliente_id: " . (isset($cliente_id) ? $cliente_id : 'NO DEFINIDO'));
        error_log("2. referencia: " . (isset($referencia) ? $referencia : 'NO DEFINIDO'));
        error_log("16. distancia_km: " . (isset($distancia_km) ? $distancia_km : 'NO DEFINIDO'));
        error_log("17. tiempo_horas: " . (isset($tiempo_horas) ? $tiempo_horas : 'NO DEFINIDO'));
        error_log("18. ayudante_extra: " . (isset($ayudante_extra) ? $ayudante_extra : 'NO DEFINIDO'));
        error_log("19. costo_ayudante: " . (isset($costo_ayudante) ? $costo_ayudante : 'NO DEFINIDO'));
        error_log("20. costo_servicios: " . (isset($costo_servicios) ? $costo_servicios : 'NO DEFINIDO'));
        error_log("21. total_metros_cubicos: " . (isset($total_metros_cubicos) ? $total_metros_cubicos : 'NO DEFINIDO'));
        error_log("22. costo_transporte_extra: " . (isset($costo_transporte_extra) ? $costo_transporte_extra : 'NO DEFINIDO'));
        error_log("23. costo_embalaje: " . (isset($costo_embalaje) ? $costo_embalaje : 'NO DEFINIDO'));
        error_log("24. costo_montaje: " . (isset($costo_montaje) ? $costo_montaje : 'NO DEFINIDO'));
        error_log("25. costo_desmontaje: " . (isset($costo_desmontaje) ? $costo_desmontaje : 'NO DEFINIDO'));
        error_log("26. costo_distancia: " . (isset($costo_distancia) ? $costo_distancia : 'NO DEFINIDO'));
        error_log("27. subtotal: " . (isset($subtotal) ? $subtotal : 'NO DEFINIDO'));
        error_log("28. total_final: " . (isset($total_final) ? $total_final : 'NO DEFINIDO'));
        error_log("29. metodo_pago: " . (isset($metodo_pago) ? $metodo_pago : 'NO DEFINIDO'));
        // ⭐⭐⭐ NUEVO ⭐⭐⭐
        error_log("30. tipo_pago: " . (isset($tipo_pago) ? $tipo_pago : 'NO DEFINIDO'));
        error_log("31. descuento_aplicado: " . (isset($descuento_aplicado) ? $descuento_aplicado : 'NO DEFINIDO'));
        error_log("32. total_con_descuento: " . (isset($total_con_descuento) ? $total_con_descuento : 'NO DEFINIDO'));
        error_log("33. monto_reserva: " . (isset($monto_reserva) ? $monto_reserva : 'NO DEFINIDO'));
        error_log("34. monto_pendiente: " . (isset($monto_pendiente) ? $monto_pendiente : 'NO DEFINIDO'));
        error_log("================================");
        
       $stmt_cot->bind_param(
            "isssssississisisddidddddddddssdddd",
            $cliente_id,                          // 1.  i
            $referencia,                          // 2.  s
            $paso1['recogida_cp'],               // 3.  s
            $paso1['recogida_direccion'],        // 4.  s
            $paso1['recogida_localidad'],        // 5.  s
            $paso1['recogida_provincia'],        // 6.  s
            $paso1['recogida_tipo_propiedad'],   // 7.  i
            $paso1['entrega_cp'],                // 8.  s
            $paso1['entrega_direccion'],         // 9.  s
            $paso1['entrega_localidad'],         // 10. s
            $paso1['entrega_provincia'],         // 11. s
            $paso1['entrega_tipo_propiedad'],    // 12. i
            $fecha_mudanza,                       // 13. s
            $sin_fecha_valor,                     // 14. i
            $estado,                              // 15. s
            $distancia_km,                        // 16. d
            $tiempo_horas,                        // 17. d
            $ayudante_extra,                      // 18. i
            $costo_ayudante,                      // 19. d
            $costo_servicios,                     // 20. d
            $total_metros_cubicos,                // 21. d
            $costo_transporte_extra,              // 22. d
            $costo_embalaje,                      // 23. d
            $costo_montaje,                       // 24. d
            $costo_desmontaje,                    // 25. d
            $costo_distancia,                     // 26. d
            $subtotal,                            // 27. d
            $total_final,                         // 28. d
            $metodo_pago,                         // 29. s
            $tipo_pago,                           // 30. s
            $descuento_aplicado,                  // 31. d
            $total_con_descuento,                 // 32. d
            $monto_reserva,                       // 33. d
            $monto_pendiente                      // 34. d
        );
        
        if (!$stmt_cot->execute()) {
            throw new Exception("Error al ejecutar consulta: " . $stmt_cot->error);
        }
        
        $cotizacion_id = $conn->insert_id;
        $stmt_cot->close();
        
        // 3. INSERTAR ITEMS DE LA COTIZACIÓN
        $paso2 = $_SESSION['paso2'];
        
        if (!empty($paso2['items'])) {
            $sql_item = "INSERT INTO cotizacion_items (cotizacion_id, item_id, cantidad, precio_unitario, subtotal) VALUES (?, ?, ?, ?, ?)";
            $stmt_item = $conn->prepare($sql_item);
            
            foreach ($paso2['items'] as $item_id => $cantidad) {
                if ($cantidad > 0) {
                    $stmt_precio = $conn->prepare("SELECT precio_base FROM items_mudanza WHERE id = ?");
                    $stmt_precio->bind_param("i", $item_id);
                    $stmt_precio->execute();
                    $result_precio = $stmt_precio->get_result();
                    
                    if ($row_precio = $result_precio->fetch_assoc()) {
                        $precio_unitario = $row_precio['precio_base'];
                        $subtotal_item = $precio_unitario * $cantidad;
                        
                        $stmt_item->bind_param("iiidd", $cotizacion_id, $item_id, $cantidad, $precio_unitario, $subtotal_item);
                        $stmt_item->execute();
                    }
                    $stmt_precio->close();
                }
            }
            $stmt_item->close();
        }
        
        // Confirmar transacción
        // Confirmar transacción
        $conn->commit();
        
        // ========================================
        // 📧 ENVIAR CORREOS ELECTRÓNICOS
        // ========================================
        try {
            // Preparar datos de la cotización
            $datos_cotizacion = [
                'referencia' => $referencia,
                'total_final' => $total_final,
                'fecha_mudanza' => $fecha_mudanza,
                'sin_fecha' => $sin_fecha_valor,
                'distancia_km' => $distancia_km,
                'metodo_pago' => $metodo_pago,
                'recogida_direccion' => $paso1['recogida_direccion'] . ', ' . 
                                       $paso1['recogida_localidad'] . ', ' . 
                                       $paso1['recogida_provincia'] . ' (' . 
                                       $paso1['recogida_cp'] . ')',
                'entrega_direccion' => $paso1['entrega_direccion'] . ', ' . 
                                      $paso1['entrega_localidad'] . ', ' . 
                                      $paso1['entrega_provincia'] . ' (' . 
                                      $paso1['entrega_cp'] . ')',
                'subtotal' => $subtotal,
                'costo_distancia' => $costo_distancia,
                'costo_servicios' => $costo_servicios,
                'ayudante_extra' => $ayudante_extra,
                'costo_ayudante' => $costo_ayudante
            ];
            
            // Preparar datos del cliente
            $datos_cliente = [
                'nombre' => $nombre,
                'apellidos' => $apellidos,
                'email' => $email,
                'telefono' => $telefono,
                'telefono_alternativo' => $telefono_alt,
                'notas' => $notas
            ];
            
            // Obtener items para el email
            $items_email = [];
            if (!empty($paso2['items'])) {
                foreach ($paso2['items'] as $item_id => $cantidad) {
                    if ($cantidad > 0) {
                        $stmt_item_email = $conn->prepare("SELECT nombre, precio_base FROM items_mudanza WHERE id = ?");
                        $stmt_item_email->bind_param("i", $item_id);
                        $stmt_item_email->execute();
                        $result_item = $stmt_item_email->get_result();
                        
                        if ($item_data = $result_item->fetch_assoc()) {
                            $items_email[] = [
                                'nombre' => $item_data['nombre'],
                                'cantidad' => $cantidad,
                                'precio_unitario' => $item_data['precio_base'],
                                'subtotal' => $item_data['precio_base'] * $cantidad
                            ];
                        }
                        $stmt_item_email->close();
                    }
                }
            }
            
            // Enviar correos
            error_log("📧 Enviando correos electrónicos...");
            $email_enviado = enviarEmailCotizacion($datos_cotizacion, $datos_cliente, $items_email);
            
            if ($email_enviado) {
                error_log("✅ Correos enviados correctamente a " . $email . " y rafa.guerrero@datadicoco.com");
            } else {
                error_log("⚠️ Hubo un problema al enviar los correos");
            }
            
        } catch (Exception $e) {
            error_log("❌ Error en envío de emails: " . $e->getMessage());
            // No lanzar excepción para que no afecte el guardado de la cotización
        }
        
       
        
        
        $mensaje_exito = "¡Cotización guardada exitosamente! Referencia: " . $referencia;
        
        // Limpiar sesión
        unset($_SESSION['paso1']);
        unset($_SESSION['paso2']);
        unset($_SESSION['referencia_cotizacion']);
        
    } catch (Exception $e) {
        $conn->rollback();
        $mensaje_error = "Error al guardar la cotización: " . $e->getMessage();
        
        // Log del error para debugging
        error_log("Error en paso3_mudanza.php: " . $e->getMessage());
        error_log("Trace: " . $e->getTraceAsString());
    }
    
    $conn->close();
}

$paso1 = isset($_SESSION['paso1']) ? $_SESSION['paso1'] : array();
$paso2 = isset($_SESSION['paso2']) ? $_SESSION['paso2'] : array();
require_once 'header.php';

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Datos del Cliente - Paso 3</title>
    
    <!-- ⭐ CARGAR GOOGLE MAPS API -->
    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyASvAIjyiqUuU0s9p35J8Ds0Rn6Uw1KOos&libraries=places,geometry"></script>
    <link rel="stylesheet" href="style.css">


</head>
<body>
    <div class="container">
        <?php if ($mensaje_exito): ?>
            <div class="alert alert-success">
                ✓ <?php echo htmlspecialchars($mensaje_exito); ?>
            </div>
            <div style="text-align: center; padding: 40px 0;">
                <h2 style="color: #28a745; margin-bottom: 20px;">✓ ¡Cotización guardada con éxito!</h2>
                <p style="color: #666; margin-bottom: 30px;">Los datos han sido almacenados en la base de datos</p>
                <button onclick="window.location.href='paso1_mudanza.php'" class="btn btn-nueva">
                    Nueva Cotización
                </button>
            </div>
        <?php elseif ($mensaje_error): ?>
            <div class="alert alert-error">
                ✗ <?php echo htmlspecialchars($mensaje_error); ?>
            </div>
        <?php endif; ?>
        
        <?php if (!$mensaje_exito): ?>
        <div class="header">
            <h1>Finalizar Cotización</h1>
            <p style="color: #666;">Ingrese sus datos de contacto</p>
        </div>
        
        <!-- RESUMEN DE LA COTIZACIÓN -->
        <div class="resumen-section">
            <h2>📋 Resumen de su mudanza</h2>
            
            <div class="resumen-item">
                <span class="resumen-label">Origen:</span>
                <span class="resumen-value"><?php echo htmlspecialchars($paso1['recogida_localidad'] . ', ' . $paso1['recogida_provincia']); ?></span>
            </div>
            
            <div class="resumen-item">
                <span class="resumen-label">Destino:</span>
                <span class="resumen-value"><?php echo htmlspecialchars($paso1['entrega_localidad'] . ', ' . $paso1['entrega_provincia']); ?></span>
            </div>
            
            <div class="resumen-item">
                <span class="resumen-label">Fecha:</span>
                <span class="resumen-value">
                    <?php 
                    if ($paso1['sin_fecha']) {
                        echo 'Sin fecha definida';
                    } else {
                        echo date('d/m/Y', strtotime($paso1['fecha_mudanza']));
                    }
                    ?>
                </span>
            </div>
            
            <!-- ⭐ MOSTRAR DISTANCIA Y TIEMPO -->
            <div class="resumen-item">
                <span class="resumen-label">Distancia:</span>
                <span class="resumen-value" id="distancia_resumen">Calculando...</span>
            </div>
            
            <div class="resumen-item">
                <span class="resumen-label">Tiempo estimado:</span>
                <span class="resumen-value" id="tiempo_resumen">Calculando...</span>
            </div>
            
            <div class="resumen-item" style="cursor: pointer;" onclick="mostrarModalItems()">
                <span class="resumen-label">Artículos seleccionados:</span>
                <span class="resumen-value" style="color: #00a8e1; text-decoration: underline;">
                    <?php echo count($paso2['items']); ?> items - Ver detalle
                </span>
            </div>
            
            <!-- DESGLOSE DETALLADO -->
            <div style="margin: 25px 0; padding: 20px; background: white; border-radius: 8px; border: 1px solid #e0e0e0;">
                <h3 style="margin: 0 0 20px 0; font-size: 16px; color: #333;">💰 Desglose de Costos</h3>
                
                <div class="resumen-item">
                    <span class="resumen-label">Costo Base del Servicio:</span>
                    <span class="resumen-value">€80.00</span>
                </div>
                
                <div class="resumen-item">
                    <span class="resumen-label">Subtotal Artículos:</span>
                    <span class="resumen-value">€<?php echo number_format($paso2['total'], 2); ?></span>
                </div>
                
                <div class="resumen-item">
                    <span class="resumen-label" id="kilometros_label">Costos por Kilómetros (0 km × €1.30):</span>
                    <span class="resumen-value" id="costo_kilometros_display">€0.00</span>
                </div>
                
                <div class="resumen-item" id="fila-embalaje-resumen" style="display: none;">
                    <span class="resumen-label">Costos por Embalajes:</span>
                    <span class="resumen-value" id="costo_embalaje_resumen">€0.00</span>
                </div>
                
                <div class="resumen-item" id="fila-montaje-resumen" style="display: none;">
                    <span class="resumen-label">Costos por Montaje:</span>
                    <span class="resumen-value" id="costo_montaje_resumen">€0.00</span>
                </div>
                
                <div class="resumen-item" id="fila-desmontaje-resumen" style="display: none;">
                    <span class="resumen-label">Costos por Desmontaje:</span>
                    <span class="resumen-value" id="costo_desmontaje_resumen">€0.00</span>
                </div>
                
                <div class="resumen-item" style="border-top: 1px solid #e0e0e0; padding-top: 10px; margin-top: 10px;">
                    <span class="resumen-label">📦 Total metros cúbicos:</span>
                    <span class="resumen-value" style="color: #00a8e1; font-weight: 600;" id="total_metros_resumen">0.00 m³</span>
                </div>
                
                <div class="resumen-item" id="fila-transporte-extra-resumen" style="display: none; background: #fff3cd; padding: 10px; border-radius: 5px; margin: 10px 0;">
                    <span class="resumen-label" style="color: #856404;">🚚 Transporte adicional (>25 m³):</span>
                    <span class="resumen-value" style="color: #856404; font-weight: 600;">+€100.00</span>
                </div>
                
                <div class="resumen-item" id="fila-trabajador-resumen" style="display: none;">
                    <span class="resumen-label">Trabajador Adicional (35% del total):</span>
                    <span class="resumen-value" id="costo_trabajador_resumen">€0.00</span>
                </div>
            </div>
            
            <!-- OPCIÓN DE TRABAJADOR ADICIONAL -->
            <div style="margin: 20px 0; padding: 15px; background: #f0f9ff; border-radius: 8px; border-left: 4px solid #00a8e1;">
                <label style="display: flex; align-items: center; cursor: pointer; gap: 15px;">
                    <input type="radio" name="trabajador_extra" value="no" id="sin_trabajador" checked onchange="calcularTotal()" style="width: 20px; height: 20px;">
                    <div style="flex: 1;">
                        <strong style="color: #333;">Sin trabajador adicional</strong>
                        <p style="font-size: 13px; color: #666; margin-top: 3px;">Servicio estándar</p>
                    </div>
                </label>
                
                <label style="display: flex; align-items: center; cursor: pointer; gap: 15px; margin-top: 15px;">
                    <input type="radio" name="trabajador_extra" value="si" id="con_trabajador" onchange="calcularTotal()" style="width: 20px; height: 20px;">
                    <div style="flex: 1;">
                        <strong style="color: #333;">👷 Agregar trabajador adicional</strong>
                        <p style="font-size: 13px; color: #666; margin-top: 3px;">Un ayudante extra para facilitar la mudanza (+35% del total)</p>
                    </div>
                    <div style="font-size: 16px; font-weight: 600; color: #00a8e1;" id="costo_trabajador">+€0.00</div>
                </label>
            </div>
            
            <div class="total-destacado">
                <span class="label">TOTAL A PAGAR:</span>
                <span class="valor" id="total_final">€<?php 
                    $total_base = $paso2['total'];
                    $costo_km = isset($paso1['distancia_km']) ? $paso1['distancia_km'] : 0;
                    $costo_base_servicio = 80.00;
                    echo number_format($costo_base_servicio + $total_base + $costo_km, 2); 
                ?></span>
            </div>
        </div>
        
        <!-- ⭐ SECCIÓN DEL MAPA -->
        <div class="form-section" style="background: #f9f9f9; padding: 25px; border-radius: 8px; margin-bottom: 30px;">
            <h2>🗺️ Ruta de la Mudanza</h2>
            
            <div id="map" style="height: 400px; width: 100%; border-radius: 8px; margin-bottom: 15px; border: 1px solid #e0e0e0;"></div>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 15px; margin-top: 15px;">
                <div style="background: white; padding: 15px; border-radius: 8px; text-align: center;">
                    <div style="font-size: 12px; color: #666; margin-bottom: 5px;">DISTANCIA</div>
                    <div id="distancia_texto" style="font-size: 24px; font-weight: 700; color: #e92828;">--- km</div>
                </div>
                
                <div style="background: white; padding: 15px; border-radius: 8px; text-align: center;">
                    <div style="font-size: 12px; color: #666; margin-bottom: 5px;">TIEMPO ESTIMADO</div>
                    <div id="tiempo_texto" style="font-size: 24px; font-weight: 700; color: #00a8e1;">---</div>
                </div>
                
                <div style="background: white; padding: 15px; border-radius: 8px; text-align: center;">
                    <div style="font-size: 12px; color: #666; margin-bottom: 5px;">TIPO DE RUTA</div>
                    <div style="font-size: 18px; font-weight: 600; color: #333;">🚛 Por carretera</div>
                </div>
            </div>
            
            <div style="margin-top: 15px; padding: 15px; background: white; border-radius: 8px; border-left: 4px solid #00a8e1;">
                <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px;">
                    <div>
                        <div style="font-size: 12px; color: #666; margin-bottom: 5px;">📍 ORIGEN</div>
                        <div style="font-weight: 600; color: #333;"><?php echo htmlspecialchars($paso1['recogida_direccion']); ?></div>
                    </div>
                    <div>
                        <div style="font-size: 12px; color: #666; margin-bottom: 5px;">🎯 DESTINO</div>
                        <div style="font-weight: 600; color: #333;"><?php echo htmlspecialchars($paso1['entrega_direccion']); ?></div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- MODAL DE ITEMS -->
        <div id="modalItems" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 9999; align-items: center; justify-content: center;">
            <div style="background: white; border-radius: 16px; width: 90%; max-width: 800px; max-height: 80vh; overflow: hidden; box-shadow: 0 10px 40px rgba(0,0,0,0.3);">
                <!-- Header del Modal -->
                <div style="padding: 25px; border-bottom: 2px solid #f0f0f0; display: flex; justify-content: space-between; align-items: center; background: #f8f9fa;">
                    <h2 style="margin: 0; color: #333; font-size: 22px;">📦 Artículos de la Mudanza</h2>
                    <button onclick="cerrarModalItems()" style="background: none; border: none; font-size: 28px; cursor: pointer; color: #999; line-height: 1;">&times;</button>
                </div>
                
                <!-- Contenido del Modal -->
                <div style="padding: 25px; overflow-y: auto; max-height: calc(80vh - 180px);">
                    <table style="width: 100%; border-collapse: collapse;">
                        <thead>
                            <tr style="background: #f8f9fa; border-bottom: 2px solid #e0e0e0;">
                                <th style="padding: 12px; text-align: left; font-size: 13px; color: #666; text-transform: uppercase;">Artículo</th>
                                <th style="padding: 12px; text-align: center; font-size: 13px; color: #666; text-transform: uppercase;">Cantidad</th>
                                <th style="padding: 12px; text-align: right; font-size: 13px; color: #666; text-transform: uppercase;">Precio Unit.</th>
                                <th style="padding: 12px; text-align: center; font-size: 13px; color: #666; text-transform: uppercase;">Embalaje</th>
                                <th style="padding: 12px; text-align: center; font-size: 13px; color: #666; text-transform: uppercase;">Montaje</th>
                                <th style="padding: 12px; text-align: center; font-size: 13px; color: #666; text-transform: uppercase;">Desmontaje</th>
                                <th style="padding: 12px; text-align: right; font-size: 13px; color: #666; text-transform: uppercase;">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody id="tablaItems">
                            <?php 
                            $conn = getConnection();
                            $total_items = 0;
                            $total_embalaje = 0;
                            
                            foreach ($paso2['items'] as $item_id => $cantidad):
                                if ($cantidad > 0):
                                    $stmt = $conn->prepare("SELECT im.nombre, im.precio_base, im.metros_cubicos, cat.nombre as categoria 
                                                           FROM items_mudanza im 
                                                           INNER JOIN categorias_items cat ON im.categoria_id = cat.id 
                                                           WHERE im.id = ?");
                                    $stmt->bind_param("i", $item_id);
                                    $stmt->execute();
                                    $result = $stmt->get_result();
                                    
                                    if ($item = $result->fetch_assoc()):
                                        $subtotal_item = $item['precio_base'] * $cantidad;
                                        $costo_embalaje_unit = $item['precio_base'] * 0.05;
                                        // ⭐ COSTOS FIJOS POR ARTÍCULO
                                        $costo_montaje_unit = 30.00;      // €30 por artículo
                                        $costo_desmontaje_unit = 20.00;   // €20 por artículo
                                        // ⭐ CALCULAR METROS CUADRADOS TOTALES
                                        $metros_item = floatval($item['metros_cubicos']) * $cantidad;
                                        $total_items += $subtotal_item;
                            ?>
                            <tr style="border-bottom: 1px solid #f0f0f0;" 
                                data-item-id="<?php echo $item_id; ?>"
                                data-metros="<?php echo $item['metros_cubicos']; ?>"
                                data-cantidad="<?php echo $cantidad; ?>">
                                <td style="padding: 15px;">
                                    <div style="font-weight: 500; color: #333; margin-bottom: 3px;">
                                        <?php echo htmlspecialchars($item['nombre']); ?>
                                    </div>
                                    <div style="font-size: 12px; color: #999;">
                                        <?php echo htmlspecialchars($item['categoria']); ?>
                                    </div>
                                </td>
                                <td style="padding: 15px; text-align: center;">
                                    <strong style="font-size: 16px; color: #00a8e1;"><?php echo $cantidad; ?></strong>
                                </td>
                                <td style="padding: 15px; text-align: right; color: #666;">
                                    <div style="font-weight: 500;">€<?php echo number_format($item['precio_base'], 2); ?></div>
                                    <div style="font-size: 11px; color: #999; margin-top: 3px;">
                                        📏 <?php echo number_format($item['metros_cubicos'], 2); ?> m³
                                    </div>
                                </td>
                                <td style="padding: 15px; text-align: center;">
                                    <label style="display: flex; flex-direction: column; align-items: center; gap: 5px; cursor: pointer;">
                                        <input type="checkbox" 
                                        class="embalaje-checkbox" 
                                        data-tipo="embalaje"
                                        data-item-id="<?php echo $item_id; ?>"
                                        data-cantidad="<?php echo $cantidad; ?>"
                                        data-costo-unit="<?php echo $costo_embalaje_unit; ?>"
                                        onchange="calcularTotalConExtras()">
                                        </span>
                                    </label>
                                </td>
                                <td style="padding: 15px; text-align: center;">
                                    <label style="display: flex; flex-direction: column; align-items: center; gap: 5px; cursor: pointer;">
                                        <input type="checkbox" 
                                        class="embalaje-checkbox" 
                                        data-tipo="montaje"
                                        data-item-id="<?php echo $item_id; ?>"
                                        data-cantidad="<?php echo $cantidad; ?>"
                                        data-costo-unit="<?php echo $costo_montaje_unit; ?>"
                                        onchange="calcularTotalConExtras()">
                                        </span>
                                    </label>
                                </td>
                                <td style="padding: 15px; text-align: center;">
                                    <label style="display: flex; flex-direction: column; align-items: center; gap: 5px; cursor: pointer;">
                                        <input type="checkbox" 
                                        class="embalaje-checkbox" 
                                        data-tipo="desmontaje"
                                        data-item-id="<?php echo $item_id; ?>"
                                        data-cantidad="<?php echo $cantidad; ?>"
                                        data-costo-unit="<?php echo $costo_desmontaje_unit; ?>"
                                        onchange="calcularTotalConExtras()">
                                        </span>
                                    </label>
                                </td>
                                <td style="padding: 15px; text-align: right;">
                                    <strong style="font-size: 16px; color: #333;" class="subtotal-item">
                                        €<?php echo number_format($subtotal_item, 2); ?>
                                    </strong>
                                </td>
                            </tr>
                            <?php 
                                    endif;
                                    $stmt->close();
                                endif;
                            endforeach;
                            $conn->close();
                            ?>
                        </tbody>
                        <tfoot>
                            <tr style="background: #f8f9fa; font-weight: 600;">
                                <td colspan="6" style="padding: 15px; text-align: right; color: #666;">
                                    Subtotal artículos:
                                </td>
                                <td style="padding: 15px; text-align: right; color: #333; font-size: 18px;">
                                    €<?php echo number_format($total_items, 2); ?>
                                </td>
                            </tr>
                            <tr id="fila-embalaje" style="background: #fff9e6; display: none;">
                                <td colspan="6" style="padding: 15px; text-align: right; color: #666;">
                                    Costo de embalaje:
                                </td>
                                <td style="padding: 15px; text-align: right; color: #f59e0b; font-size: 18px;" id="total-embalaje">
                                    €0.00
                                </td>
                            </tr>
                            <tr id="fila-montaje" style="background: #fff9e6; display: none;">
                                <td colspan="6" style="padding: 15px; text-align: right; color: #666;">Costo de montaje:</td>
                                <td style="padding: 15px; text-align: right; color: #f59e0b; font-size: 18px;" id="total-montaje">€0.00</td>
                            </tr>
                            <tr id="fila-desmontaje" style="background: #fff9e6; display: none;">
                                <td colspan="6" style="padding: 15px; text-align: right; color: #666;">Costo de desmontaje:</td>
                                <td style="padding: 15px; text-align: right; color: #f59e0b; font-size: 18px;" id="total-desmontaje">€0.00</td>
                            </tr>
                            <tr style="background: #e8f4f8; border-top: 2px solid #00a8e1;">
                                <td colspan="6" style="padding: 15px; text-align: right; color: #333; font-weight: 500;">
                                    📦 Total metros cúbicos:
                                </td>
                                <td style="padding: 15px; text-align: right; font-size: 18px; font-weight: 600; color: #00a8e1;" id="total-metros-cuadrados">
                                    0.00 m³
                                </td>
                            </tr>
                            <tr id="fila-transporte-extra" style="background: #fff3cd; display: none;">
                                <td colspan="6" style="padding: 15px; text-align: right; color: #856404; font-weight: 500;">
                                    🚚 Transporte adicional (>25 m³):
                                </td>
                                <td style="padding: 15px; text-align: right; color: #856404; font-size: 18px; font-weight: 600;" id="costo-transporte-extra">
                                    +€100.00
                                </td>
                            </tr>
                            <tr style="background: #00a8e1; color: white;">
                                <td colspan="6" style="padding: 20px; text-align: right; font-size: 18px;">
                                    <strong>TOTAL:</strong>
                                </td>
                                <td style="padding: 20px; text-align: right; font-size: 24px;" id="total-con-embalaje">
                                    <strong>€<?php echo number_format($total_items, 2); ?></strong>
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                
                <!-- Footer del Modal -->
                <div style="padding: 20px; border-top: 2px solid #f0f0f0; background: #f8f9fa; text-align: right;">
                    <button onclick="cerrarModalItems()" style="background: #00a8e1; color: white; border: none; padding: 12px 30px; border-radius: 8px; font-size: 15px; font-weight: 600; cursor: pointer;">
                        Aceptar
                    </button>
                </div>
            </div>
        </div>

        <!-- FORMULARIO DE DATOS DEL CLIENTE -->
        <form method="POST" id="formCliente" onsubmit="return verificarDatosAntes();">
            
            <!-- ⭐ CAMPOS OCULTOS PARA ENVIAR LOS COSTOS -->
            <input type="hidden" name="costo_base" id="costo_base" value="80.00">
            <input type="hidden" name="trabajador_adicional" id="trabajador_adicional" value="0">
            <input type="hidden" name="subtotal_base" id="subtotal_base" value="<?php echo $paso2['total']; ?>">
            <input type="hidden" name="costo_embalaje_total" id="costo_embalaje_total" value="0">
            <input type="hidden" name="costo_kilometros" id="costo_kilometros" value="0">
            <input type="hidden" name="distancia_calculada_km" id="distancia_calculada_km" value="0">
            <input type="hidden" name="costo_trabajador_valor" id="costo_trabajador_valor" value="0">
            <input type="hidden" name="total_final_valor" id="total_final_valor" value="<?php echo $paso2['total'] + 80; ?>">
            <input type="hidden" name="items_con_embalaje" id="items_con_embalaje" value="">
            <input type="hidden" name="costo_total_embalaje" id="costo_total_embalaje" value="0">
            <input type="hidden" id="costo_total_montaje" name="costo_total_montaje" value="0">
            <input type="hidden" id="costo_total_desmontaje" name="costo_total_desmontaje" value="0">
            <input type="hidden" id="total_metros_cubicos" name="total_metros_cubicos" value="0">
            <input type="hidden" id="costo_transporte_extra" name="costo_transporte_extra" value="0">
            <div class="form-section">
                <h2>👤 Datos de contacto</h2>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Nombre <span class="required">*</span></label>
                        <input type="text" name="nombre" required placeholder="Ej: Juan">
                    </div>
                    
                    <div class="form-group">
                        <label>Apellidos <span class="required">*</span></label>
                        <input type="text" name="apellidos" required placeholder="Ej: García Pérez">
                    </div>
                    
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Email <span class="required">*</span></label>
                        <input type="email" name="email" required placeholder="ejemplo@correo.com">
                    </div>
                    
                    <div class="form-group">
                        <label>Teléfono <span class="required">*</span></label>
                        <input type="tel" name="telefono" required placeholder="600 123 456">
                    </div>
                </div>
                
                <div class="form-group full-width">
                    <label>Teléfono alternativo</label>
                    <input type="tel" name="telefono_alternativo" placeholder="600 654 321">
                </div>
                
                <div class="form-group full-width">
                    <label>Notas adicionales</label>
                    <textarea name="notas" placeholder="Información adicional sobre la mudanza, accesos especiales, horarios preferidos, etc."></textarea>
                </div>
            </div>
            
            <!-- ============================================ -->
                <!-- SECCIÓN DE TIPO DE PAGO SIMPLIFICADA -->
                <!-- Solo opciones: Pago Completo o Pago en Cuotas -->
                <!-- ============================================ -->

                <!-- SECCIÓN DE TIPO DE PAGO -->
                <div class="form-section" style="background: #f9f9f9; padding: 25px; border-radius: 8px; margin-bottom: 30px;">
                    <h2>💰 Selecciona tu tipo de pago</h2>
                    
                    <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; margin-top: 20px;">
                        <!-- OPCIÓN 1: PAGO COMPLETO CON 10% DE DESCUENTO -->
                        <label style="cursor: pointer;">
                            <input type="radio" name="tipo_pago" value="completo" id="tipo_completo" required style="display: none;">
                            <div id="card_completo" style="border: 2px solid #e0e0e0; border-radius: 12px; padding: 25px; transition: all 0.3s; background: #f8fff8;">
                                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                                    <strong style="font-size: 18px; color: #2ecc71;">✅ Pago Completo</strong>
                                    <span style="background: #2ecc71; color: white; padding: 6px 15px; border-radius: 20px; font-size: 12px; font-weight: 700;">-10% DESCUENTO</span>
                                </div>
                                <p style="font-size: 14px; color: #555; margin: 0 0 15px 0;">Paga el total ahora y ahorra el 10%</p>
                                
                                <div id="ejemplo_completo" style="margin-top: 15px; padding: 15px; background: #e8f8f5; border-radius: 8px; font-size: 13px; color: #16a085;">
                                    <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                                        <span>Total:</span>
                                        <span id="total_ejemplo_completo" style="font-weight: 600;">€0.00</span>
                                    </div>
                                    <div style="display: flex; justify-content: space-between; margin-bottom: 12px;">
                                        <span>Descuento (10%):</span>
                                        <span id="descuento_ejemplo_completo" style="font-weight: 600; color: #e74c3c;">-€0.00</span>
                                    </div>
                                    <div style="display: flex; justify-content: space-between; padding-top: 12px; border-top: 2px solid #2ecc71;">
                                        <strong style="font-size: 15px;">A pagar ahora:</strong>
                                        <strong id="pago_final_completo" style="color: #2ecc71; font-size: 18px;">€0.00</strong>
                                    </div>
                                </div>
                            </div>
                        </label>

                        <!-- OPCIÓN 2: PAGO EN CUOTAS (30% + 70%) -->
                        <label style="cursor: pointer;">
                            <input type="radio" name="tipo_pago" value="reserva" id="tipo_reserva" required style="display: none;">
                            <div id="card_reserva" style="border: 2px solid #e0e0e0; border-radius: 12px; padding: 25px; transition: all 0.3s; background: #fffef8;">
                                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                                    <strong style="font-size: 18px; color: #f39c12;">📅 Pago en Cuotas</strong>
                                    <span style="background: #f39c12; color: white; padding: 6px 15px; border-radius: 20px; font-size: 12px; font-weight: 700;">SIN DESCUENTO</span>
                                </div>
                                <p style="font-size: 14px; color: #555; margin: 0 0 15px 0;">Paga 30% ahora y 70% después</p>
                                
                                <div id="ejemplo_reserva" style="margin-top: 15px; padding: 15px; background: #fef5e7; border-radius: 8px; font-size: 13px; color: #d68910;">
                                    <div style="display: flex; justify-content: space-between; margin-bottom: 12px;">
                                        <span>Total sin descuento:</span>
                                        <span id="total_ejemplo_reserva" style="font-weight: 600;">€0.00</span>
                                    </div>
                                    <div style="display: flex; justify-content: space-between; padding-top: 12px; border-top: 2px solid #f39c12; margin-bottom: 8px;">
                                        <strong style="font-size: 15px;">Reserva (30%):</strong>
                                        <strong id="reserva_ejemplo" style="color: #f39c12; font-size: 18px;">€0.00</strong>
                                    </div>
                                    <div style="display: flex; justify-content: space-between; color: #7f8c8d; font-size: 12px;">
                                        <span>Saldo restante (70%):</span>
                                        <span id="saldo_ejemplo" style="font-weight: 600;">€0.00</span>
                                    </div>
                                </div>
                            </div>
                        </label>
                    </div>

                    <!-- Campos ocultos para enviar los datos -->
                    <input type="hidden" name="tipo_pago" id="tipo_pago_hidden" value="">
                    <input type="hidden" name="descuento_aplicado" id="descuento_aplicado" value="0">
                    <input type="hidden" name="total_con_descuento" id="total_con_descuento" value="0">
                    <input type="hidden" name="monto_reserva" id="monto_reserva" value="0">
                    <input type="hidden" name="monto_pendiente" id="monto_pendiente" value="0">
                </div>

            
            
            <div class="navigation-buttons">
                <button type="button" class="btn btn-volver" onclick="window.location.href='paso2_mudanza.php'">
                    <span>←</span> Volver
                </button>
                <button type="submit" name="finalizar" class="btn btn-finalizar">
                    Finalizar y Guardar <span>✓</span>
                </button>
            </div>
        </form>
        <?php endif; ?>

    </div>
    
    <footer style="background: #e92828; color: white !important; text-align: center; padding: 20px 0; margin-top: 50px;">
        <p style="margin: 0; font-size: 14px;">Copyright © Todos los derechos reservados.</p>
    </footer>
    
    <script>
        var subtotalBase = parseFloat(<?php echo $paso2['total']; ?>);
        var costoEmbalaje = 0;
        var costoKilometros = parseFloat(<?php echo isset($paso1['distancia_km']) ? $paso1['distancia_km'] : 0; ?>);
        
        // ========== MAPA Y RUTA ==========
        let map;
        let directionsService;
        let directionsRenderer;

        function initMap() {
            // Verificar que el elemento del mapa existe
            const mapElement = document.getElementById('map');
            if (!mapElement) {
                console.error('❌ Elemento del mapa no encontrado');
                return;
            }
            
            const spain = { lat: 40.4168, lng: -3.7038 };
            
            map = new google.maps.Map(mapElement, {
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
            
            // Calcular la ruta automáticamente
            calculateRoute();
        }

        function calculateRoute() {
            const origen = '<?php echo addslashes($paso1['recogida_direccion']); ?>';
            const destino = '<?php echo addslashes($paso1['entrega_direccion']); ?>';
            
            if (!origen || !destino) {
                console.error('Faltan direcciones para calcular la ruta');
                return;
            }
            
            // Verificar que directionsService esté inicializado
            if (!directionsService) {
                console.error('❌ DirectionsService no inicializado');
                // Usar distancia de PHP como respaldo
                const distanciaRespaldo = <?php echo isset($paso1['distancia_km']) && $paso1['distancia_km'] > 0 ? $paso1['distancia_km'] : 0; ?>;
                if (distanciaRespaldo > 0) {
                    console.log('ℹ️ Usando distancia del paso 1:', distanciaRespaldo, 'km');
                    costoKilometros = distanciaRespaldo * 1.30;
                    document.getElementById('distancia_calculada_km').value = distanciaRespaldo.toFixed(2);
                    document.getElementById('costo_kilometros').value = (distanciaRespaldo * 1.30).toFixed(2);
                    document.getElementById('distancia_resumen').textContent = distanciaRespaldo.toFixed(1) + ' km';
                    document.getElementById('kilometros_label').textContent = 
                        'Costos por Kilómetros (' + distanciaRespaldo.toFixed(1) + ' km × €1.30):';
                    document.getElementById('costo_kilometros_display').textContent = 
                        '€' + (distanciaRespaldo * 1.30).toFixed(2);
                    calcularTotal();
                }
                return;
            }
            
            const request = {
                origin: origen,
                destination: destino,
                travelMode: google.maps.TravelMode.DRIVING,
                unitSystem: google.maps.UnitSystem.METRIC,
                avoidHighways: false,
                avoidTolls: false
            };
            
            directionsService.route(request, function(result, status) {
                if (status === google.maps.DirectionsStatus.OK) {
                    directionsRenderer.setDirections(result);
                    
                    const route = result.routes[0];
                    const leg = route.legs[0];
                    
                    // Calcular distancia y tiempo
                    const distanciaKm = (leg.distance.value / 1000).toFixed(1);
                    const duracionSegundos = leg.duration.value;
                    const horas = Math.floor(duracionSegundos / 3600);
                    const minutos = Math.round((duracionSegundos % 3600) / 60);
                    
                    // ⭐ ACTUALIZAR LA VARIABLE GLOBAL DE KILÓMETROS
                    costoKilometros = parseFloat(distanciaKm) * 1.30;
                    
                    // ⭐ GUARDAR LA DISTANCIA EN EL CAMPO OCULTO
                    document.getElementById('distancia_calculada_km').value = distanciaKm;
                    document.getElementById('costo_kilometros').value = (parseFloat(distanciaKm) * 1.30).toFixed(2);
                    
                    // Actualizar la interfaz del mapa (abajo)
                    document.getElementById('distancia_texto').textContent = distanciaKm + ' km';
                    
                    let tiempoTexto = '';
                    if (horas > 0) {
                        tiempoTexto = `${horas}h ${minutos}min`;
                    } else {
                        tiempoTexto = `${minutos} minutos`;
                    }
                    document.getElementById('tiempo_texto').textContent = tiempoTexto;
                    
                    // ⭐ ACTUALIZAR EL RESUMEN DE ARRIBA
                    document.getElementById('distancia_resumen').textContent = distanciaKm + ' km';
                    document.getElementById('tiempo_resumen').textContent = tiempoTexto;
                    
                    // ⭐ ACTUALIZAR EL DESGLOSE DE COSTOS POR KILÓMETROS
                    document.getElementById('kilometros_label').textContent = 
                        'Costos por Kilómetros (' + distanciaKm + ' km × €1.30):';
                    document.getElementById('costo_kilometros_display').textContent = 
                        '€' + (parseFloat(distanciaKm) * 1.30).toFixed(2);
                    
                    // ⭐ RECALCULAR EL TOTAL CON LOS NUEVOS KILÓMETROS
                    calcularTotal();
                    
                    // Ajustar el mapa para mostrar toda la ruta
                    map.fitBounds(route.bounds);
                    
                    console.log('✅ Ruta calculada:', distanciaKm, 'km -', tiempoTexto);
                    console.log('✅ Costo por kilómetros: €' + parseFloat(distanciaKm).toFixed(2));
                    
                } else {
                    console.error('❌ Error al calcular la ruta:', status);
                    document.getElementById('distancia_texto').textContent = 'Error';
                    document.getElementById('tiempo_texto').textContent = 'Error';
                    document.getElementById('distancia_resumen').textContent = 'Error al calcular';
                    document.getElementById('tiempo_resumen').textContent = 'Error al calcular';
                }
            });
        }

        // Inicializar el mapa cuando se carga la página
        if (typeof google !== 'undefined' && typeof google.maps !== 'undefined') {
            google.maps.event.addDomListener(window, 'load', initMap);
        } else {
            console.error('❌ Google Maps no se cargó correctamente');
            // Intentar calcular distancia de respaldo sin mapa
            setTimeout(calculateRoute, 1000);
        }
        
      
 // ========== CÁLCULOS DE TOTALES (CÓDIGO EXISTENTE - NO CAMBIAR) ==========
var subtotalBase = parseFloat(<?php echo $paso2['total']; ?>);
var costoBase = 80.00;
var costoEmbalaje = 0;
var costoMontaje = 0;
var costoDesmontaje = 0;
var costoKilometros = parseFloat(<?php echo isset($paso1['distancia_km']) ? $paso1['distancia_km'] : 0; ?>);

function calcularTotal() {
    var conTrabajador = document.getElementById('con_trabajador').checked;
    
    costoEmbalaje = parseFloat(document.getElementById('costo_total_embalaje').value) || 0;
    costoMontaje = parseFloat(document.getElementById('costo_total_montaje').value) || 0;
    costoDesmontaje = parseFloat(document.getElementById('costo_total_desmontaje').value) || 0;
    var costoTransporteExtra = parseFloat(document.getElementById('costo_transporte_extra').value) || 0;
    
    var totalServicios = costoEmbalaje + costoMontaje + costoDesmontaje + costoTransporteExtra;
    var baseParaTrabajador = costoBase + subtotalBase + totalServicios;
    var costoTrabajadorCalculado = baseParaTrabajador * 0.35;
    var costoTrabajador = conTrabajador ? costoTrabajadorCalculado : 0;
    var totalFinal = costoBase + subtotalBase + totalServicios + costoKilometros + costoTrabajador;
    
    document.getElementById('costo_trabajador').textContent = '+€' + costoTrabajadorCalculado.toFixed(2);
    document.getElementById('total_final').textContent = '€' + totalFinal.toFixed(2);
    
    document.getElementById('trabajador_adicional').value = conTrabajador ? '1' : '0';
    document.getElementById('costo_trabajador_valor').value = costoTrabajador.toFixed(2);
    document.getElementById('costo_kilometros').value = costoKilometros.toFixed(2);
    document.getElementById('distancia_calculada_km').value = costoKilometros.toFixed(2);
    document.getElementById('total_final_valor').value = totalFinal.toFixed(2);
    
    var filaTrabajador = document.getElementById('fila-trabajador-resumen');
    if (conTrabajador) {
        filaTrabajador.style.display = 'flex';
        document.getElementById('costo_trabajador_resumen').textContent = '€' + costoTrabajador.toFixed(2);
    } else {
        filaTrabajador.style.display = 'none';
    }
    
    var filaEmbalaje = document.getElementById('fila-embalaje-resumen');
    if (costoEmbalaje > 0) {
        filaEmbalaje.style.display = 'flex';
        document.getElementById('costo_embalaje_resumen').textContent = '€' + costoEmbalaje.toFixed(2);
    } else {
        filaEmbalaje.style.display = 'none';
    }
    
    var filaMontaje = document.getElementById('fila-montaje-resumen');
    if (costoMontaje > 0) {
        filaMontaje.style.display = 'flex';
        document.getElementById('costo_montaje_resumen').textContent = '€' + costoMontaje.toFixed(2);
    } else {
        filaMontaje.style.display = 'none';
    }
    
    var filaDesmontaje = document.getElementById('fila-desmontaje-resumen');
    if (costoDesmontaje > 0) {
        filaDesmontaje.style.display = 'flex';
        document.getElementById('costo_desmontaje_resumen').textContent = '€' + costoDesmontaje.toFixed(2);
    } else {
        filaDesmontaje.style.display = 'none';
    }
    
    var totalMetros = parseFloat(document.getElementById('total_metros_cubicos').value) || 0;
    console.log('📦 Actualizando resumen con metros:', totalMetros);
    document.getElementById('total_metros_resumen').textContent = totalMetros.toFixed(2) + ' m³';
    
    var filaTransporteExtra = document.getElementById('fila-transporte-extra-resumen');
    if (costoTransporteExtra > 0) {
        filaTransporteExtra.style.display = 'flex';
    } else {
        filaTransporteExtra.style.display = 'none';
    }
    
    console.log('💰 Total calculado:', {
        costoBase: costoBase,
        subtotal: subtotalBase,
        kilometros: costoKilometros,
        embalaje: costoEmbalaje,
        montaje: costoMontaje,
        desmontaje: costoDesmontaje,
        trabajador: costoTrabajador,
        total: totalFinal
    });
    
    // ⭐⭐⭐ NUEVA LÍNEA - ACTUALIZAR VALORES DE TIPO DE PAGO ⭐⭐⭐
    actualizarTiposPago();
}

// ========== ⭐⭐⭐ CÓDIGO NUEVO - FUNCIONES PARA TIPO DE PAGO ⭐⭐⭐ ==========

/**
 * Actualiza los valores de las opciones de pago (completo vs cuotas)
 * basándose en el total final calculado
 */
function actualizarTiposPago() {
    // Obtener el total final actual
    var totalFinal = parseFloat(document.getElementById('total_final_valor').value) || 0;
    
    console.log('💳 Actualizando tipos de pago con total:', totalFinal);
    
    // ========== OPCIÓN 1: PAGO COMPLETO (10% descuento) ==========
    var descuento = totalFinal * 0.10; // 10% de descuento
    var totalConDescuento = totalFinal - descuento;
    
    // Actualizar valores en la interfaz - PAGO COMPLETO
    document.getElementById('total_ejemplo_completo').textContent = '€' + totalFinal.toFixed(2);
    document.getElementById('descuento_ejemplo_completo').textContent = '-€' + descuento.toFixed(2);
    document.getElementById('pago_final_completo').textContent = '€' + totalConDescuento.toFixed(2);
    
    // ========== OPCIÓN 2: PAGO EN CUOTAS (30% + 70%) ==========
    var reserva30 = totalFinal * 0.30; // 30% de reserva
    var saldo70 = totalFinal * 0.70;   // 70% restante
    
    // Actualizar valores en la interfaz - PAGO EN CUOTAS
    document.getElementById('total_ejemplo_reserva').textContent = '€' + totalFinal.toFixed(2);
    document.getElementById('reserva_ejemplo').textContent = '€' + reserva30.toFixed(2);
    document.getElementById('saldo_ejemplo').textContent = '€' + saldo70.toFixed(2);
    
    // ========== ACTUALIZAR CAMPOS OCULTOS ==========
    // Solo actualizar si hay una opción seleccionada
    var tipoSeleccionado = document.querySelector('input[name="tipo_pago"]:checked');
    
    if (tipoSeleccionado) {
        if (tipoSeleccionado.value === 'completo') {
            document.getElementById('descuento_aplicado').value = descuento.toFixed(2);
            document.getElementById('total_con_descuento').value = totalConDescuento.toFixed(2);
            document.getElementById('monto_reserva').value = '0';
            document.getElementById('monto_pendiente').value = '0';
        } else if (tipoSeleccionado.value === 'reserva') {
            document.getElementById('descuento_aplicado').value = '0';
            document.getElementById('total_con_descuento').value = totalFinal.toFixed(2);
            document.getElementById('monto_reserva').value = reserva30.toFixed(2);
            document.getElementById('monto_pendiente').value = saldo70.toFixed(2);
        }
    }
    
    console.log('✅ Tipos de pago actualizados:', {
        totalFinal: totalFinal,
        descuento: descuento,
        totalConDescuento: totalConDescuento,
        reserva30: reserva30,
        saldo70: saldo70
    });
}

/**
 * Maneja el cambio de selección entre pago completo y pago en cuotas
 */
function manejarSeleccionTipoPago() {
    var tipoSeleccionado = document.querySelector('input[name="tipo_pago"]:checked');
    
    if (!tipoSeleccionado) return;
    
    var cardCompleto = document.getElementById('card_completo');
    var cardReserva = document.getElementById('card_reserva');
    
    // Actualizar estilos visuales
    if (tipoSeleccionado.value === 'completo') {
        cardCompleto.style.borderColor = '#2ecc71';
        cardCompleto.style.borderWidth = '3px';
        cardReserva.style.borderColor = '#e0e0e0';
        cardReserva.style.borderWidth = '2px';
    } else if (tipoSeleccionado.value === 'reserva') {
        cardReserva.style.borderColor = '#f39c12';
        cardReserva.style.borderWidth = '3px';
        cardCompleto.style.borderColor = '#e0e0e0';
        cardCompleto.style.borderWidth = '2px';
    }
    
    // Actualizar campo oculto
    document.getElementById('tipo_pago_hidden').value = tipoSeleccionado.value;
    
    // Actualizar los campos ocultos con los valores correspondientes
    actualizarTiposPago();
}

// ========== ⭐⭐⭐ FIN DEL CÓDIGO NUEVO ⭐⭐⭐ ==========

// ... (el resto de tu código continúa aquí - calcularTotalConExtras, etc.)

// ========== AL FINAL DEL SCRIPT - REEMPLAZAR LA INICIALIZACIÓN ==========

// ⭐⭐⭐ CÓDIGO NUEVO - EVENT LISTENERS PARA TIPO DE PAGO ⭐⭐⭐
var radioCompleto = document.getElementById('tipo_completo');
var radioReserva = document.getElementById('tipo_reserva');

if (radioCompleto) {
    radioCompleto.addEventListener('change', manejarSeleccionTipoPago);
}

if (radioReserva) {
    radioReserva.addEventListener('change', manejarSeleccionTipoPago);
}

// Hacer que las tarjetas sean clicables
var cardCompleto = document.getElementById('card_completo');
var cardReserva = document.getElementById('card_reserva');

if (cardCompleto && radioCompleto) {
    cardCompleto.addEventListener('click', function() {
        radioCompleto.checked = true;
        manejarSeleccionTipoPago();
    });
}

if (cardReserva && radioReserva) {
    cardReserva.addEventListener('click', function() {
        radioReserva.checked = true;
        manejarSeleccionTipoPago();
    });
}
// ⭐⭐⭐ FIN CÓDIGO NUEVO ⭐⭐⭐

// Inicializar solo si estamos en el formulario
if (document.getElementById('formCliente')) {
    // ⭐ CALCULAR METROS CÚBICOS AL CARGAR LA PÁGINA
    calcularTotalConExtras();
    // Esto ya llama a calcularTotal() internamente
    
    // ⭐⭐⭐ NUEVA LÍNEA - ACTUALIZAR VALORES DE TIPO DE PAGO DESPUÉS DE UN BREVE DELAY ⭐⭐⭐
    setTimeout(function() {
        actualizarTiposPago();
    }, 500);
}



       function calcularTotalConExtras() {
    // Seleccionamos todos los checkboxes de embalaje, montaje y desmontaje
    var checkboxes = document.querySelectorAll('.embalaje-checkbox');
    
    // Totales separados
    var totalEmbalaje = 0;
    var totalMontaje = 0;
    var totalDesmontaje = 0;

    // Arrays para guardar los IDs de los ítems seleccionados por tipo
    var itemsConEmbalaje = [];
    var itemsConMontaje = [];
    var itemsConDesmontaje = [];

    checkboxes.forEach(function(checkbox) {
        if (checkbox.checked) {
            var tipo = checkbox.getAttribute('data-tipo'); // <- NUEVO: tipo de servicio
            var itemId = checkbox.getAttribute('data-item-id');
            var cantidad = parseInt(checkbox.getAttribute('data-cantidad'));
            var costoUnit = parseFloat(checkbox.getAttribute('data-costo-unit'));
            var costoTotal = costoUnit * cantidad;

            if (tipo === 'embalaje') {
                totalEmbalaje += costoTotal;
                itemsConEmbalaje.push(itemId);
            } else if (tipo === 'montaje') {
                totalMontaje += costoTotal;
                itemsConMontaje.push(itemId);
            } else if (tipo === 'desmontaje') {
                totalDesmontaje += costoTotal;
                itemsConDesmontaje.push(itemId);
            }
        }
    });

    // Actualizamos los totales en el DOM (igual que antes)
    document.getElementById('total-embalaje').textContent = '€' + totalEmbalaje.toFixed(2);
    if (document.getElementById('total-montaje'))
        document.getElementById('total-montaje').textContent = '€' + totalMontaje.toFixed(2);
    if (document.getElementById('total-desmontaje'))
        document.getElementById('total-desmontaje').textContent = '€' + totalDesmontaje.toFixed(2);

    // Mostrar u ocultar filas según haya selección
    toggleFila('fila-embalaje', totalEmbalaje);
    toggleFila('fila-montaje', totalMontaje);
    toggleFila('fila-desmontaje', totalDesmontaje);

    // ⭐ CALCULAR METROS CUADRADOS TOTALES
    var totalMetrosCuadrados = 0;
    var filas = document.querySelectorAll('tr[data-metros]');
    console.log('📏 Filas encontradas con data-metros:', filas.length);
    filas.forEach(function(fila) {
        var metros = parseFloat(fila.getAttribute('data-metros')) || 0;
        var cantidad = parseInt(fila.getAttribute('data-cantidad')) || 0;
        console.log('  - Metros:', metros, 'x Cantidad:', cantidad, '=', metros * cantidad);
        totalMetrosCuadrados += metros * cantidad;
    });
    
    console.log('📦 Total metros cúbicos calculado:', totalMetrosCuadrados);
    
    // Mostrar total de metros cuadrados
    document.getElementById('total-metros-cuadrados').textContent = totalMetrosCuadrados.toFixed(2) + ' m³';
    
    // ⭐ CALCULAR TRANSPORTE EXTRA SI EXCEDE 25 m³
    var costoTransporteExtra = 0;
    if (totalMetrosCuadrados > 25) {
        costoTransporteExtra = 100.00;
        document.getElementById('fila-transporte-extra').style.display = 'table-row';
    } else {
        document.getElementById('fila-transporte-extra').style.display = 'none';
    }
    
    // Total general (incluye transporte extra si aplica)
    var totalExtras = totalEmbalaje + totalMontaje + totalDesmontaje + costoTransporteExtra;
    document.getElementById('total-con-embalaje').textContent = '€' + (subtotalBase + totalExtras).toFixed(2);

    // Guardar en campos ocultos (si existen)
    setHiddenValue('items_con_embalaje', itemsConEmbalaje.join(','));
    setHiddenValue('items_con_montaje', itemsConMontaje.join(','));
    setHiddenValue('items_con_desmontaje', itemsConDesmontaje.join(','));

    setHiddenValue('costo_total_embalaje', totalEmbalaje.toFixed(2));
    setHiddenValue('costo_total_montaje', totalMontaje.toFixed(2));
    setHiddenValue('costo_total_desmontaje', totalDesmontaje.toFixed(2));
    setHiddenValue('total_metros_cubicos', totalMetrosCuadrados.toFixed(2));
    setHiddenValue('costo_transporte_extra', costoTransporteExtra.toFixed(2));
    
    // ⭐ ACTUALIZAR TAMBIÉN EL RESUMEN DE METROS DIRECTAMENTE
    if (document.getElementById('total_metros_resumen')) {
        document.getElementById('total_metros_resumen').textContent = totalMetrosCuadrados.toFixed(2) + ' m³';
    }

    // ⭐ FORZAR RECALCULO DEL TOTAL GENERAL
    calcularTotal();
}

function toggleFila(id, total) {
    var fila = document.getElementById(id);
    if (fila) fila.style.display = total > 0 ? 'table-row' : 'none';
}

function setHiddenValue(id, value) {
    var el = document.getElementById(id);
    if (el) el.value = value;
}        
        function mostrarModalItems() {
            document.getElementById('modalItems').style.display = 'flex';
            document.body.style.overflow = 'hidden';
            // ⭐ CALCULAR METROS CÚBICOS AL ABRIR EL MODAL
            calcularTotalConExtras();
        }
        
        function cerrarModalItems() {
            document.getElementById('modalItems').style.display = 'none';
            document.body.style.overflow = 'auto';
        }
        
        // ⭐ DECLARAR VARIABLES DE ELEMENTOS DEL DOM AL INICIO
        var modalItems = document.getElementById('modalItems');
        var cardDestino = document.getElementById('card_destino');
        var cardRedsys = document.getElementById('card_redsys');
        var pagoDestino = document.getElementById('pago_destino');
        var pagoRedsys = document.getElementById('pago_redsys');
        var cardPaypal = document.getElementById('card_paypal');
        var pagoPaypal = document.getElementById('pago_paypal');
        
        // Cerrar modal al hacer clic fuera (solo si existe)
        if (modalItems) {
            modalItems.addEventListener('click', function(e) {
                if (e.target === this) {
                    cerrarModalItems();
                }
            });
        }
        
        // Manejar selección de método de pago (solo si existen)
        if (pagoDestino) {
            pagoDestino.addEventListener('change', function() {
                if (this.checked && cardDestino && cardRedsys && cardPaypal) {
                    cardDestino.style.borderColor = '#00a8e1';
                    cardRedsys.style.borderColor = '#e0e0e0';
                    cardPaypal.style.borderColor = '#e0e0e0';
                }
            });
        }
        
        if (pagoRedsys) {
            pagoRedsys.addEventListener('change', function() {
                if (this.checked && cardRedsys && cardDestino && cardPaypal) {
                    cardRedsys.style.borderColor = '#00a8e1';
                    cardDestino.style.borderColor = '#e0e0e0';
                    cardPaypal.style.borderColor = '#e0e0e0';
                }
            });
        }
        
        if (pagoPaypal) {
            pagoPaypal.addEventListener('change', function() {
                if (this.checked && cardPaypal && cardDestino && cardRedsys) {
                    cardPaypal.style.borderColor = '#0070ba';
                    cardDestino.style.borderColor = '#e0e0e0';
                    cardRedsys.style.borderColor = '#e0e0e0';
                }
            });
        }
        
        // ⭐ FUNCIÓN PARA VERIFICAR DATOS ANTES DE ENVIAR
        function verificarDatosAntes() {
            // ⭐ FORZAR ACTUALIZACIÓN DE TODOS LOS CAMPOS ANTES DE ENVIAR
            calcularTotal();
            
            console.log('📤 DATOS QUE SE ENVIARÁN:');
            console.log('Trabajador adicional:', document.getElementById('trabajador_adicional').value);
            console.log('Costo trabajador:', document.getElementById('costo_trabajador_valor').value);
            console.log('Costo embalaje:', document.getElementById('costo_embalaje_total').value);
            console.log('Costo kilómetros:', document.getElementById('costo_kilometros').value);
            console.log('Distancia km:', document.getElementById('distancia_calculada_km').value);
            console.log('Total final:', document.getElementById('total_final_valor').value);
            console.log('Subtotal base:', document.getElementById('subtotal_base').value);
            
            // Verificar que no estén vacíos o en 0
            var distanciaKm = parseFloat(document.getElementById('distancia_calculada_km').value);
            
            if (distanciaKm === 0 || isNaN(distanciaKm)) {
                alert('⚠️ La distancia no se ha calculado correctamente. El mapa no pudo calcular la ruta.\n\nDistancia detectada: ' + distanciaKm + ' km\n\nPor favor, revisa que las direcciones sean correctas.');
                return false;
            }
            
            console.log('✅ Todos los datos verificados, enviando formulario...');
            return true; // Permite enviar el formulario
        }
        
        // Hacer que los divs sean clicables (solo si existen - variables ya declaradas arriba)
        if (cardDestino && pagoDestino) {
            cardDestino.addEventListener('click', function() {
                pagoDestino.checked = true;
                pagoDestino.dispatchEvent(new Event('change'));
            });
        }
        
        if (cardRedsys && pagoRedsys) {
            cardRedsys.addEventListener('click', function() {
                pagoRedsys.checked = true;
                pagoRedsys.dispatchEvent(new Event('change'));
            });
        }
        
        if (cardPaypal && pagoPaypal) {
            cardPaypal.addEventListener('click', function() {
                pagoPaypal.checked = true;
                pagoPaypal.dispatchEvent(new Event('change'));
            });
        }
        
        // Inicializar solo si estamos en el formulario
        if (document.getElementById('formCliente')) {
            // ⭐ CALCULAR METROS CÚBICOS AL CARGAR LA PÁGINA
            calcularTotalConExtras();
            // Esto ya llama a calcularTotal() internamente
        }
    </script>
</body>
</html>