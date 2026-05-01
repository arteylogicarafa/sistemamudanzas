<?php
// verificar_disponibilidad.php
// Actualizado para verificar bloqueos administrativos
header('Content-Type: application/json');
require_once 'db.php';

// Obtener datos del POST
$fecha = isset($_POST['fecha']) ? $_POST['fecha'] : '';
$hora = isset($_POST['hora']) ? $_POST['hora'] : '';

// Validar que se reciban los datos
if (empty($fecha) || empty($hora)) {
    echo json_encode([
        'disponible' => false,
        'mensaje' => 'Datos incompletos'
    ]);
    exit;
}

$conn = getConnection();

// ============================================================
// 0. VERIFICAR BLOQUEOS ADMINISTRATIVOS (NUEVA VALIDACIÓN)
// ============================================================

// Verificar si el día está completamente bloqueado (6 franjas)
$query_bloqueo_completo = "SELECT COUNT(*) as total_bloqueadas 
                           FROM cotizaciones 
                           WHERE fecha_mudanza = ? 
                           AND estado = 'bloqueado_admin'";

$stmt_bloqueo = $conn->prepare($query_bloqueo_completo);
$stmt_bloqueo->bind_param("s", $fecha);
$stmt_bloqueo->execute();
$result_bloqueo = $stmt_bloqueo->get_result();
$row_bloqueo = $result_bloqueo->fetch_assoc();
$franjas_bloqueadas = $row_bloqueo['total_bloqueadas'];

// Si hay 6 franjas bloqueadas, el día está completamente bloqueado
if ($franjas_bloqueadas >= 6) {
    echo json_encode([
        'disponible' => false,
        'mensaje' => '❌ Esta fecha no está disponible'
    ]);
    $stmt_bloqueo->close();
    $conn->close();
    exit;
}

// Verificar si la franja horaria específica está bloqueada
// Convertir hora de "08:00" a "08:00:00" para comparar con la BD
$hora_con_segundos = $hora . ':00';

$query_franja_bloqueada = "SELECT id 
                           FROM cotizaciones 
                           WHERE fecha_mudanza = ? 
                           AND hora_mudanza = ?
                           AND estado = 'bloqueado_admin'
                           LIMIT 1";

$stmt_franja = $conn->prepare($query_franja_bloqueada);
$stmt_franja->bind_param("ss", $fecha, $hora_con_segundos);
$stmt_franja->execute();
$result_franja = $stmt_franja->get_result();

if ($result_franja->num_rows > 0) {
    echo json_encode([
        'disponible' => false,
        'mensaje' => '❌ Este horario no está disponible'
    ]);
    $stmt_franja->close();
    $stmt_bloqueo->close();
    $conn->close();
    exit;
}

$stmt_franja->close();
$stmt_bloqueo->close();

// ============================================================
// 1. Verificar cantidad de reservas en ese día (máximo 3)
// ============================================================
$query_count = "SELECT COUNT(*) as total 
                FROM cotizaciones 
                WHERE fecha_mudanza = ? 
                AND estado_pago IN ('pendiente', 'pagado')";

$stmt = $conn->prepare($query_count);
$stmt->bind_param("s", $fecha);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$total_reservas = $row['total'];

if ($total_reservas >= 3) {
    echo json_encode([
        'disponible' => false,
        'mensaje' => '⚠️ Lo sentimos, ya hay 3 reservas confirmadas para este día. Por favor selecciona otra fecha.'
    ]);
    $stmt->close();
    $conn->close();
    exit;
}

// ============================================================
// 2. Verificar conflictos de horario (rango de 5 horas)
// ============================================================
// Calculamos 2.5 horas antes y 2.5 horas después
$hora_timestamp = strtotime($hora);
$hora_inicio = date('H:i:s', $hora_timestamp - (2.5 * 3600)); // 2.5 horas antes
$hora_fin = date('H:i:s', $hora_timestamp + (2.5 * 3600)); // 2.5 horas después

$query_horario = "SELECT hora_mudanza 
                  FROM cotizaciones 
                  WHERE fecha_mudanza = ? 
                  AND estado_pago IN ('pendiente', 'pagado')
                  AND hora_mudanza BETWEEN ? AND ?";

$stmt2 = $conn->prepare($query_horario);
$stmt2->bind_param("sss", $fecha, $hora_inicio, $hora_fin);
$stmt2->execute();
$result2 = $stmt2->get_result();

if ($result2->num_rows > 0) {
    // Hay conflicto de horario
    $hora_conflicto = $result2->fetch_assoc()['hora_mudanza'];
    echo json_encode([
        'disponible' => false,
        'mensaje' => '⚠️ Ya existe una reserva muy cercana a este horario (' . substr($hora_conflicto, 0, 5) . '). Por favor selecciona otra hora con al menos 5 horas de diferencia.'
    ]);
    $stmt2->close();
    $stmt->close();
    $conn->close();
    exit;
}

// ============================================================
// Si pasó todas las validaciones, está disponible
// ============================================================
echo json_encode([
    'disponible' => true,
    'mensaje' => '✔ Horario disponible'
]);

$stmt2->close();
$stmt->close();
$conn->close();
?>