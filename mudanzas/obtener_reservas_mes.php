<?php
// obtener_reservas_mes.php
header('Content-Type: application/json');
require_once 'db.php';

// Obtener mes y año del GET (o usar mes actual)
$mes = isset($_GET['mes']) ? intval($_GET['mes']) : date('n');
$anio = isset($_GET['anio']) ? intval($_GET['anio']) : date('Y');

// Validar mes y año
if ($mes < 1 || $mes > 12 || $anio < 2025 || $anio > 2030) {
    echo json_encode(['error' => 'Mes o año inválido']);
    exit;
}

$conn = getConnection();

// Obtener primer y último día del mes
$primer_dia = date('Y-m-01', strtotime("$anio-$mes-01"));
$ultimo_dia = date('Y-m-t', strtotime("$anio-$mes-01"));

// Consultar reservas del mes
$query = "SELECT 
            fecha_mudanza,
            hora_mudanza,
            COUNT(*) as total_reservas,
            GROUP_CONCAT(CONCAT(TIME_FORMAT(hora_mudanza, '%H:%i'), ' (', estado_pago, ')') ORDER BY hora_mudanza SEPARATOR '|') as detalle_horas
          FROM cotizaciones 
          WHERE fecha_mudanza BETWEEN ? AND ?
          AND estado_pago IN ('pendiente', 'pagado')
          GROUP BY fecha_mudanza
          ORDER BY fecha_mudanza";

$stmt = $conn->prepare($query);
$stmt->bind_param("ss", $primer_dia, $ultimo_dia);
$stmt->execute();
$result = $stmt->get_result();

$reservas = [];
while ($row = $result->fetch_assoc()) {
    $fecha = $row['fecha_mudanza'];
    $total = intval($row['total_reservas']);
    $horas = explode('|', $row['detalle_horas']);
    
    $reservas[$fecha] = [
        'total' => $total,
        'horas' => $horas,
        'disponible' => $total < 3
    ];
}

echo json_encode([
    'mes' => $mes,
    'anio' => $anio,
    'reservas' => $reservas
]);

$stmt->close();
$conn->close();
?>