<?php
// api/guardar_bloqueo.php
// Guarda un nuevo bloqueo (día completo o franjas horarias)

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
$motivo = $input['motivo'] ?? 'Sin motivo';
$usuario_id = $_SESSION['usuario_id'];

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
        // Bloquear día completo
        // Primero, eliminar cualquier bloqueo existente de ese día
        $stmt = $conn->prepare("DELETE FROM dias_bloqueados WHERE fecha = ?");
        $stmt->bind_param('s', $fecha);
        $stmt->execute();
        
        // Insertar el bloqueo de día completo
        $stmt = $conn->prepare("INSERT INTO dias_bloqueados 
            (fecha, franja_horaria, motivo, tipo_bloqueo, created_by) 
            VALUES (?, NULL, ?, 'dia_completo', ?)");
        $stmt->bind_param('ssi', $fecha, $motivo, $usuario_id);
        
        if (!$stmt->execute()) {
            throw new Exception('Error al insertar el bloqueo');
        }
        
        $mensaje = 'Día bloqueado completamente';
        
    } else if ($tipo === 'franja_horaria') {
        // Bloquear franjas específicas
        $franjas = $input['franjas'] ?? [];
        
        if (empty($franjas)) {
            throw new Exception('No se especificaron franjas horarias');
        }
        
        // Primero eliminar bloqueo de día completo si existe
        $stmt = $conn->prepare("DELETE FROM dias_bloqueados WHERE fecha = ? AND tipo_bloqueo = 'dia_completo'");
        $stmt->bind_param('s', $fecha);
        $stmt->execute();
        
        // Eliminar franjas antiguas de ese día
        $stmt = $conn->prepare("DELETE FROM dias_bloqueados WHERE fecha = ? AND tipo_bloqueo = 'franja_horaria'");
        $stmt->bind_param('s', $fecha);
        $stmt->execute();
        
        // Insertar las nuevas franjas
        $stmt = $conn->prepare("INSERT INTO dias_bloqueados 
            (fecha, franja_horaria, motivo, tipo_bloqueo, created_by) 
            VALUES (?, ?, ?, 'franja_horaria', ?)");
        
        foreach ($franjas as $franja) {
            $stmt->bind_param('sssi', $fecha, $franja, $motivo, $usuario_id);
            
            if (!$stmt->execute()) {
                throw new Exception('Error al insertar franja: ' . $franja);
            }
        }
        
        $mensaje = 'Franjas horarias bloqueadas correctamente';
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
