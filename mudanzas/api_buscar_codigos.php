<?php
// api_buscar_codigos.php
header('Content-Type: application/json; charset=utf-8');
require_once 'db.php';

$conn = getConnection();

$query = isset($_GET['q']) ? trim($_GET['q']) : '';

if (strlen($query) < 2) {
    echo json_encode(['success' => false, 'data' => []]);
    exit;
}

$sql = "SELECT 
            cp.codigo_postal, 
            cp.localidad, 
            p.nombre as provincia 
        FROM codigos_postales cp
        INNER JOIN provincias p ON cp.provincia_id = p.id
        WHERE 
            cp.codigo_postal LIKE ? 
            OR cp.localidad LIKE ? 
            OR p.nombre LIKE ?
        LIMIT 10";

$stmt = $conn->prepare($sql);
$searchTerm = "%{$query}%";
$stmt->bind_param("sss", $searchTerm, $searchTerm, $searchTerm);
$stmt->execute();
$result = $stmt->get_result();

$resultados = [];
while ($row = $result->fetch_assoc()) {
    $resultados[] = [
        'codigo_postal' => $row['codigo_postal'],
        'localidad' => $row['localidad'],
        'provincia' => $row['provincia'],
        'display' => $row['codigo_postal'] . ' ' . $row['localidad'] . ', ' . $row['provincia']
    ];
}

echo json_encode([
    'success' => true,
    'data' => $resultados
]);

$stmt->close();
$conn->close();