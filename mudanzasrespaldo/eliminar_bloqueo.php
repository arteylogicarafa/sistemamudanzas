<?php
// api/eliminar_bloqueo.php
// Elimina un bloqueo existente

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
    
    // Verificar si existe el bloqueo
    $stmt = $conn->prepare("SELECT * FROM dias_bloqueados WHERE id = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        throw new Exception('El bloqueo no existe');
    }
    
    // Eliminar el bloqueo (se puede hacer soft delete cambiando activo = 0, o hard delete)
    // Opción 1: Soft delete (recomendado para mantener historial)
    $stmt = $conn->prepare("UPDATE dias_bloqueados SET activo = 0 WHERE id = ?");
    
    // Opción 2: Hard delete (descomentar si prefieres eliminar completamente)
    // $stmt = $conn->prepare("DELETE FROM dias_bloqueados WHERE id = ?");
    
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
