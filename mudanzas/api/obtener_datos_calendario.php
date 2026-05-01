<?php
// api/obtener_datos_calendario.php
// API ÚNICA que obtiene bloqueos y reservas de la tabla cotizaciones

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
    // OBTENER TODO DE COTIZACIONES (Bloqueos + Reservas)
    // Traer desde HOY en adelante (sin restricción de mes/año)
    // ============================================================
    $sql = "SELECT 
        id,
        fecha_mudanza as fecha,
        hora_mudanza as hora,
        estado,
        cliente_id,
        referencia
    FROM cotizaciones 
    WHERE fecha_mudanza >= CURDATE()
    AND (
        estado IN ('confirmada', 'completada', 'pendiente') 
        OR estado = 'bloqueado_admin'
    )
    ORDER BY fecha_mudanza ASC, hora_mudanza ASC";
    
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $bloqueos = [];
    $reservas = [];
    
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            if ($row['estado'] === 'bloqueado_admin') {
                // Es un bloqueo
                $bloqueos[] = [
                    'id' => $row['id'],
                    'fecha' => $row['fecha'],
                    'franja_horaria' => substr($row['hora'], 0, 5), // 08:00:00 -> 08:00
                    'tipo_bloqueo' => 'franja_horaria',
                    'motivo' => 'Bloqueado por administrador',
                    'referencia' => $row['referencia']
                ];
            } else {
                // Es una reserva real
                // Obtener nombre del cliente
                $clienteNombre = 'Cliente';
                if ($row['cliente_id']) {
                    $sqlCliente = "SELECT nombre, apellidos FROM clientes WHERE id = ?";
                    $stmtCliente = $conn->prepare($sqlCliente);
                    $stmtCliente->bind_param('i', $row['cliente_id']);
                    $stmtCliente->execute();
                    $resultCliente = $stmtCliente->get_result();
                    if ($resultCliente->num_rows > 0) {
                        $cliente = $resultCliente->fetch_assoc();
                        $clienteNombre = trim($cliente['nombre'] . ' ' . $cliente['apellidos']);
                    }
                }
                
                $reservas[] = [
                    'fecha' => $row['fecha'],
                    'hora' => substr($row['hora'], 0, 5),
                    'cliente' => $clienteNombre,
                    'estado' => $row['estado'],
                    'referencia' => $row['referencia']
                ];
            }
        }
    }
    
    $conn->close();
    
    // ============================================================
    // RETORNAR TODO EN UNA SOLA RESPUESTA
    // ============================================================
    echo json_encode([
        'success' => true,
        'bloqueos' => $bloqueos,
        'reservas' => $reservas,
        'total_bloqueos' => count($bloqueos),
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