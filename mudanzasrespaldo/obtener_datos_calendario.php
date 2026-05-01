<?php
// api/obtener_datos_calendario.php
// API ÚNICA que obtiene tanto bloqueos como reservas en una sola llamada

header('Content-Type: application/json');
session_start();
require_once '../db.php';

// Verificar autenticación
if (!isset($_SESSION['usuario_id'])) {
    echo json_encode(['success' => false, 'message' => 'No autorizado']);
    exit;
}

try {
    $conn = getConnection();
    
    // Obtener mes y año (por defecto el actual)
    $mes = $_GET['mes'] ?? date('m');
    $ano = $_GET['ano'] ?? date('Y');
    
    // ============================================================
    // 1. OBTENER BLOQUEOS ACTIVOS DEL MES
    // ============================================================
    $sql_bloqueados = "SELECT 
        fecha,
        franja_horaria,
        tipo_bloqueo,
        motivo,
        id
    FROM dias_bloqueados 
    WHERE MONTH(fecha) >= ?
    AND YEAR(fecha) >= ?
    AND activo = 1
    ORDER BY fecha ASC";
    
    $stmt = $conn->prepare($sql_bloqueados);
    $stmt->bind_param('ii', $mes, $ano);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $bloqueados = [];
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $bloqueados[] = $row;
        }
    }
    
    // ============================================================
    // 2. OBTENER RESERVAS CONFIRMADAS DEL MES
    // ============================================================
    $sql_reservas = "SELECT 
        fecha_mudanza as fecha,
        hora_mudanza as hora,
        c.id,
        cl.nombre,
        cl.apellidos,
        c.estado
    FROM cotizaciones c
    LEFT JOIN clientes cl ON c.cliente_id = cl.id
    WHERE MONTH(fecha_mudanza) >= ?
    AND YEAR(fecha_mudanza) >= ?
    AND estado IN ('confirmada', 'completada', 'pendiente')
    ORDER BY fecha_mudanza ASC";
    
    $stmt = $conn->prepare($sql_reservas);
    $stmt->bind_param('ii', $mes, $ano);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $reservas = [];
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $reservas[] = [
                'fecha' => $row['fecha'],
                'hora' => $row['hora'],
                'cliente' => $row['nombre'] . ' ' . $row['apellidos'],
                'estado' => $row['estado']
            ];
        }
    }
    
    $conn->close();
    
    // ============================================================
    // 3. RETORNAR TODO EN UNA SOLA RESPUESTA
    // ============================================================
    echo json_encode([
        'success' => true,
        'bloqueos' => $bloqueados,
        'reservas' => $reservas,
        'total_bloqueos' => count($bloqueados),
        'total_reservas' => count($reservas),
        'mes' => (int)$mes,
        'ano' => (int)$ano
    ]);
    
} catch (Exception $e) {
    if (isset($conn)) {
        $conn->close();
    }
    
    echo json_encode([
        'success' => false,
        'message' => 'Error: ' . $e->getMessage(),
        'bloqueos' => [],
        'reservas' => []
    ]);
}
?>