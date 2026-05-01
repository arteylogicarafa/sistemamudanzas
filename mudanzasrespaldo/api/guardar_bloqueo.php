<?php
// api/guardar_bloqueo.php
// Guarda bloqueos como registros en cotizaciones con estado='bloqueado_admin'

header('Content-Type: application/json');
session_start();
require_once '../db.php';

// Verificar autenticación
if (!isset($_SESSION['usuario_id'])) {
    echo json_encode(['success' => false, 'message' => 'No autorizado']);
    exit;
}

// Obtener datos del POST
$input = json_decode(file_get_contents('php://input'), true);

$fecha = $input['fecha'] ?? null;
$tipo = $input['tipo'] ?? null;
$motivo = $input['motivo'] ?? 'Bloqueado por administrador';

// Validar datos
if (!$fecha || !$tipo) {
    echo json_encode([
        'success' => false,
        'message' => 'Faltan datos requeridos'
    ]);
    exit;
}

try {
    $conn = getConnection();
    $conn->begin_transaction();
    
    if ($tipo === 'dia_completo') {
        // Bloquear día completo (todas las 6 franjas)
        $franjas = ['08:00:00', '10:00:00', '12:00:00', '14:00:00', '16:00:00', '18:00:00'];
        
        // Primero eliminar bloqueos existentes de ese día
        $stmt = $conn->prepare("DELETE FROM cotizaciones 
                               WHERE fecha_mudanza = ? 
                               AND estado = 'bloqueado_admin'");
        $stmt->bind_param('s', $fecha);
        $stmt->execute();
        
        // Insertar bloqueo para cada franja
        $stmt = $conn->prepare("INSERT INTO cotizaciones 
            (referencia, fecha_mudanza, hora_mudanza, estado, 
             recogida_codigo_postal, recogida_direccion, recogida_localidad, recogida_provincia, recogida_tipo_propiedad_id,
             entrega_codigo_postal, entrega_direccion, entrega_localidad, entrega_provincia, entrega_tipo_propiedad_id,
             subtotal, total_final) 
            VALUES (?, ?, ?, 'bloqueado_admin', 
                    '00000', ?, 'Sistema', 'Sistema', 1,
                    '00000', ?, 'Sistema', 'Sistema', 1,
                    0.00, 0.00)");
        
        foreach ($franjas as $franja) {
            $referencia = 'BLOQ-' . time() . '-' . rand(1000, 9999);
            $stmt->bind_param('sssss', $referencia, $fecha, $franja, $motivo, $motivo);
            
            if (!$stmt->execute()) {
                throw new Exception('Error al insertar bloqueo: ' . $stmt->error);
            }
        }
        
        $mensaje = 'Día bloqueado completamente (6 franjas)';
        
    } else if ($tipo === 'franja_horaria') {
        // Bloquear franjas específicas
        $franjas = $input['franjas'] ?? [];
        
        if (empty($franjas)) {
            throw new Exception('No se especificaron franjas horarias');
        }
        
        // Eliminar bloqueos antiguos de ese día
        $stmt = $conn->prepare("DELETE FROM cotizaciones 
                               WHERE fecha_mudanza = ? 
                               AND estado = 'bloqueado_admin'");
        $stmt->bind_param('s', $fecha);
        $stmt->execute();
        
        // Insertar las nuevas franjas
        $stmt = $conn->prepare("INSERT INTO cotizaciones 
            (referencia, fecha_mudanza, hora_mudanza, estado, 
             recogida_codigo_postal, recogida_direccion, recogida_localidad, recogida_provincia, recogida_tipo_propiedad_id,
             entrega_codigo_postal, entrega_direccion, entrega_localidad, entrega_provincia, entrega_tipo_propiedad_id,
             subtotal, total_final) 
            VALUES (?, ?, ?, 'bloqueado_admin', 
                    '00000', ?, 'Sistema', 'Sistema', 1,
                    '00000', ?, 'Sistema', 'Sistema', 1,
                    0.00, 0.00)");
        
        foreach ($franjas as $franja) {
            // Convertir 08:00 a 08:00:00
            $franjaCompleta = $franja . ':00';
            $referencia = 'BLOQ-' . time() . '-' . rand(1000, 9999);
            
            $stmt->bind_param('sssss', $referencia, $fecha, $franjaCompleta, $motivo, $motivo);
            
            if (!$stmt->execute()) {
                throw new Exception('Error al insertar franja: ' . $franja);
            }
        }
        
        $mensaje = count($franjas) . ' franja(s) bloqueada(s) correctamente';
    } else {
        throw new Exception('Tipo de bloqueo no válido');
    }
    
    $conn->commit();
    $conn->close();
    
    echo json_encode([
        'success' => true,
        'message' => $mensaje
    ]);
    
} catch (Exception $e) {
    if (isset($conn)) {
        $conn->rollback();
        $conn->close();
    }
    
    echo json_encode([
        'success' => false,
        'message' => 'Error al guardar bloqueo: ' . $e->getMessage()
    ]);
}
?>