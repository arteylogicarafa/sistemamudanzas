<?php
// api/eliminar_bloqueo.php
// Elimina un bloqueo (registro de cotizaciones con estado='bloqueado_admin')

header('Content-Type: application/json');
session_start();
require_once '../db.php';

// Verificar autenticaci¨®n
if (!isset($_SESSION['usuario_id'])) {
    echo json_encode(['success' => false, 'message' => 'No autorizado']);
    exit;
}

// Obtener datos del POST
$input = json_decode(file_get_contents('php://input'), true);
$id = $input['id'] ?? null;

// Validar datos
if (!$id) {
    echo json_encode([
        'success' => false,
        'message' => 'ID de bloqueo no especificado'
    ]);
    exit;
}

try {
    $conn = getConnection();
    
    // Verificar que es un bloqueo admin (no eliminar reservas reales por error)
    $stmt = $conn->prepare("SELECT id, estado FROM cotizaciones WHERE id = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        throw new Exception('El bloqueo no existe');
    }
    
    $row = $result->fetch_assoc();
    
    if ($row['estado'] !== 'bloqueado_admin') {
        throw new Exception('Este registro no es un bloqueo administrativo');
    }
    
    // Eliminar el bloqueo
    $stmt = $conn->prepare("DELETE FROM cotizaciones WHERE id = ? AND estado = 'bloqueado_admin'");
    $stmt->bind_param('i', $id);
    
    if (!$stmt->execute()) {
        throw new Exception('Error al eliminar el bloqueo');
    }
    
    $conn->close();
    
    echo json_encode([
        'success' => true,
        'message' => 'Bloqueo eliminado correctamente'
    ]);
    
} catch (Exception $e) {
    if (isset($conn)) {
        $conn->close();
    }
    
    echo json_encode([
        'success' => false,
        'message' => 'Error al eliminar bloqueo: ' . $e->getMessage()
    ]);
}
?>