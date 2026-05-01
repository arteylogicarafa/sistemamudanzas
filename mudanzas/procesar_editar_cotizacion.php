<?php
// procesar_editar_cotizacion.php
require_once 'db.php';
session_start();

// Verificar si está logueado
if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: lista_cotizaciones.php');
    exit;
}

$cotizacion_id = intval($_POST['cotizacion_id']);
$conn = getConnection();

try {
    // Iniciar transacción
    $conn->begin_transaction();
    
    // 1. ACTUALIZAR O CREAR CLIENTE
    $nombre = $_POST['nombre'];
    $apellidos = $_POST['apellidos'];
    $email = $_POST['email'];
    $telefono = $_POST['telefono'];
    $telefono_alternativo = $_POST['telefono_alternativo'];
    $notas_cliente = $_POST['notas_cliente'];
    
    // Obtener cliente_id de la cotización actual
    $sql_get_cliente = "SELECT cliente_id FROM cotizaciones WHERE id = ?";
    $stmt_get = $conn->prepare($sql_get_cliente);
    $stmt_get->bind_param("i", $cotizacion_id);
    $stmt_get->execute();
    $result_get = $stmt_get->get_result();
    $row_get = $result_get->fetch_assoc();
    $cliente_id = $row_get['cliente_id'];
    $stmt_get->close();
    
    // Actualizar datos del cliente
    $sql_update_cliente = "UPDATE clientes 
                           SET nombre = ?, 
                               apellidos = ?, 
                               email = ?, 
                               telefono = ?, 
                               telefono_alternativo = ?, 
                               notas = ?
                           WHERE id = ?";
    
    $stmt_cliente = $conn->prepare($sql_update_cliente);
    $stmt_cliente->bind_param("ssssssi", 
        $nombre, 
        $apellidos, 
        $email, 
        $telefono, 
        $telefono_alternativo, 
        $notas_cliente, 
        $cliente_id
    );
    
    if (!$stmt_cliente->execute()) {
        throw new Exception("Error al actualizar cliente: " . $stmt_cliente->error);
    }
    $stmt_cliente->close();
    
    // 2. ACTUALIZAR COTIZACIÓN
    $recogida_cp = $_POST['recogida_codigo_postal'];
    $recogida_direccion = $_POST['recogida_direccion'];
    $recogida_localidad = $_POST['recogida_localidad'];
    $recogida_provincia = $_POST['recogida_provincia'];
    $recogida_tipo = intval($_POST['recogida_tipo_propiedad_id']);
    
    $entrega_cp = $_POST['entrega_codigo_postal'];
    $entrega_direccion = $_POST['entrega_direccion'];
    $entrega_localidad = $_POST['entrega_localidad'];
    $entrega_provincia = $_POST['entrega_provincia'];
    $entrega_tipo = intval($_POST['entrega_tipo_propiedad_id']);
    
    $sin_fecha = isset($_POST['sin_fecha']) ? 1 : 0;
    $fecha_mudanza = ($sin_fecha == 1 || empty($_POST['fecha_mudanza'])) ? NULL : $_POST['fecha_mudanza'];
    $estado = $_POST['estado'];
    
    // Preparar SQL con o sin fecha
    if ($fecha_mudanza === NULL) {
        $sql_update_cot = "UPDATE cotizaciones 
                           SET recogida_codigo_postal = ?,
                               recogida_direccion = ?,
                               recogida_localidad = ?,
                               recogida_provincia = ?,
                               recogida_tipo_propiedad_id = ?,
                               entrega_codigo_postal = ?,
                               entrega_direccion = ?,
                               entrega_localidad = ?,
                               entrega_provincia = ?,
                               entrega_tipo_propiedad_id = ?,
                               fecha_mudanza = NULL,
                               sin_fecha = ?,
                               estado = ?,
                               updated_at = NOW()
                           WHERE id = ?";
        
        $stmt_cot = $conn->prepare($sql_update_cot);
        // 10 strings + 2 integers + 1 integer = ssssisssssisi (13 parámetros)
        $stmt_cot->bind_param("ssssisssssisi",
            $recogida_cp,           // 1 - s
            $recogida_direccion,    // 2 - s
            $recogida_localidad,    // 3 - s
            $recogida_provincia,    // 4 - s
            $recogida_tipo,         // 5 - i
            $entrega_cp,            // 6 - s
            $entrega_direccion,     // 7 - s
            $entrega_localidad,     // 8 - s
            $entrega_provincia,     // 9 - s
            $entrega_tipo,          // 10 - i
            $sin_fecha,             // 11 - i
            $estado,                // 12 - s
            $cotizacion_id          // 13 - i
        );
    } else {
        $sql_update_cot = "UPDATE cotizaciones 
                           SET recogida_codigo_postal = ?,
                               recogida_direccion = ?,
                               recogida_localidad = ?,
                               recogida_provincia = ?,
                               recogida_tipo_propiedad_id = ?,
                               entrega_codigo_postal = ?,
                               entrega_direccion = ?,
                               entrega_localidad = ?,
                               entrega_provincia = ?,
                               entrega_tipo_propiedad_id = ?,
                               fecha_mudanza = ?,
                               sin_fecha = ?,
                               estado = ?,
                               updated_at = NOW()
                           WHERE id = ?";
        
        $stmt_cot = $conn->prepare($sql_update_cot);
        // 10 strings + 1 string (fecha) + 2 integers + 1 string + 1 integer = ssssississsisi (14 parámetros)
        $stmt_cot->bind_param("ssssississsisi",
            $recogida_cp,           // 1 - s
            $recogida_direccion,    // 2 - s
            $recogida_localidad,    // 3 - s
            $recogida_provincia,    // 4 - s
            $recogida_tipo,         // 5 - i
            $entrega_cp,            // 6 - s
            $entrega_direccion,     // 7 - s
            $entrega_localidad,     // 8 - s
            $entrega_provincia,     // 9 - s
            $entrega_tipo,          // 10 - i
            $fecha_mudanza,         // 11 - s
            $sin_fecha,             // 12 - i
            $estado,                // 13 - s
            $cotizacion_id          // 14 - i
        );
    }
    
    if (!$stmt_cot->execute()) {
        throw new Exception("Error al actualizar cotización: " . $stmt_cot->error);
    }
    $stmt_cot->close();
    
    // 3. ELIMINAR ITEMS ANTERIORES
    $sql_delete_items = "DELETE FROM cotizacion_items WHERE cotizacion_id = ?";
    $stmt_delete = $conn->prepare($sql_delete_items);
    $stmt_delete->bind_param("i", $cotizacion_id);
    
    if (!$stmt_delete->execute()) {
        throw new Exception("Error al eliminar items anteriores: " . $stmt_delete->error);
    }
    $stmt_delete->close();
    
    // 4. INSERTAR NUEVOS ITEMS
    $items = isset($_POST['items']) ? $_POST['items'] : array();
    $total_general = 0;
    
    if (!empty($items)) {
        $sql_insert_item = "INSERT INTO cotizacion_items 
                           (cotizacion_id, item_id, cantidad, precio_unitario, subtotal) 
                           VALUES (?, ?, ?, ?, ?)";
        $stmt_item = $conn->prepare($sql_insert_item);
        
        foreach ($items as $item_id => $cantidad) {
            $cantidad = intval($cantidad);
            
            if ($cantidad > 0) {
                // Obtener precio del item
                $sql_precio = "SELECT precio_base FROM items_mudanza WHERE id = ?";
                $stmt_precio = $conn->prepare($sql_precio);
                $stmt_precio->bind_param("i", $item_id);
                $stmt_precio->execute();
                $result_precio = $stmt_precio->get_result();
                $row_precio = $result_precio->fetch_assoc();
                $precio_unitario = $row_precio['precio_base'];
                $stmt_precio->close();
                
                $subtotal = $precio_unitario * $cantidad;
                $total_general += $subtotal;
                
                $stmt_item->bind_param("iiidd", 
                    $cotizacion_id, 
                    $item_id, 
                    $cantidad, 
                    $precio_unitario, 
                    $subtotal
                );
                
                if (!$stmt_item->execute()) {
                    throw new Exception("Error al insertar item: " . $stmt_item->error);
                }
            }
        }
        
        $stmt_item->close();
    }
    
    // 5. ACTUALIZAR TOTALES DE LA COTIZACIÓN
    $sql_update_totales = "UPDATE cotizaciones 
                           SET subtotal = ?, 
                               total_final = ?
                           WHERE id = ?";
    $stmt_totales = $conn->prepare($sql_update_totales);
    $stmt_totales->bind_param("ddi", $total_general, $total_general, $cotizacion_id);
    
    if (!$stmt_totales->execute()) {
        throw new Exception("Error al actualizar totales: " . $stmt_totales->error);
    }
    $stmt_totales->close();
    
    // Confirmar transacción
    $conn->commit();
    $conn->close();
    
    // Redirigir con mensaje de éxito
    header('Location: ver_cotizacion.php?id=' . $cotizacion_id . '&success=1');
    exit;
    
} catch (Exception $e) {
    // Revertir cambios en caso de error
    $conn->rollback();
    $conn->close();
    
    // Redirigir con mensaje de error
    die("Error al actualizar la cotización: " . $e->getMessage() . 
        "<br><br><a href='editar_cotizacion.php?id=" . $cotizacion_id . "'>Volver a intentar</a>");
}
?>