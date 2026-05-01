<?php
/**
 * API PÚBLICA - Obtener Bloqueos Administrativos
 * 
 * Este endpoint es accesible sin autenticación para que el calendario
 * público pueda consultar qué fechas/horas están bloqueadas.
 * 
 * Solo devuelve información de bloqueos (estado='bloqueado_admin')
 * sin exponer datos sensibles de clientes o reservas.
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require_once '../db.php';

try {
    $conn = getConnection();
    
    // Consultar solo bloqueos administrativos desde hoy en adelante
    $sql = "SELECT 
                fecha_mudanza as fecha,
                hora_mudanza as hora
            FROM cotizaciones 
            WHERE estado = 'bloqueado_admin'
            AND fecha_mudanza >= CURDATE()
            ORDER BY fecha_mudanza, hora_mudanza";
    
    $result = $conn->query($sql);
    
    $bloqueos = [];
    
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            // Normalizar hora de HH:MM:SS a HH:MM
            $hora_formateada = substr($row['hora'], 0, 5);
            
            $bloqueos[] = [
                'fecha' => $row['fecha'],
                'franja_horaria' => $hora_formateada
            ];
        }
    }
    
    echo json_encode([
        'success' => true,
        'bloqueos' => $bloqueos,
        'total_bloqueos' => count($bloqueos)
    ]);
    
    $conn->close();
    
} catch (Exception $e) {
    // No exponer detalles del error en producción
    echo json_encode([
        'success' => false,
        'message' => 'Error al cargar disponibilidad',
        'bloqueos' => []
    ]);
}
?>