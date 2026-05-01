<?php
// verificar_disponibilidad.php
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

// 1. Verificar cantidad de reservas en ese día (máximo 3)
$query_count = "SELECT COUNT(*) as total 
                FROM cotizaciones 
                WHERE fecha_mudanza = ? 
                AND estado IN ('confirmada', 'pendiente')";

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

// 2. Verificar conflictos de horario (rango de 5 horas)
// Calculamos 2.5 horas antes y 2.5 horas después
// Convertir hora a timestamp para calcular
$hora_timestamp = strtotime($hora);
$hora_inicio = date('H:i:s', $hora_timestamp - (2.5 * 3600)); // 2.5 horas antes
$hora_fin = date('H:i:s', $hora_timestamp + (2.5 * 3600)); // 2.5 horas después

$query_horario = "SELECT hora_mudanza 
                  FROM cotizaciones 
                  WHERE fecha_mudanza = ? 
                  AND estado IN ('confirmada', 'pendiente')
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

// Si pasó todas las validaciones, está disponible
echo json_encode([
    'disponible' => true,
    'mensaje' => '✓ Horario disponible'
]);

$stmt2->close();
$stmt->close();
$conn->close();
?>
