<?php
// eliminar_cotizacion.php
require_once 'db.php';
session_start();

// Verificar si está logueado
if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}

if (!isset($_GET['id'])) {
    header('Location: lista_cotizaciones.php');
    exit;
}

$cotizacion_id = intval($_GET['id']);
$conn = getConnection();

try {
    // Iniciar transacción
    $conn->begin_transaction();
    
    // 1. Eliminar items de la cotización
    $sql_delete_items = "DELETE FROM cotizacion_items WHERE cotizacion_id = ?";
    $stmt_items = $conn->prepare($sql_delete_items);
    $stmt_items->bind_param("i", $cotizacion_id);
    
    if (!$stmt_items->execute()) {
        throw new Exception("Error al eliminar items: " . $stmt_items->error);
    }
    $stmt_items->close();
    
    // 2. Eliminar la cotización
    $sql_delete_cot = "DELETE FROM cotizaciones WHERE id = ?";
    $stmt_cot = $conn->prepare($sql_delete_cot);
    $stmt_cot->bind_param("i", $cotizacion_id);
    
    if (!$stmt_cot->execute()) {
        throw new Exception("Error al eliminar cotización: " . $stmt_cot->error);
    }
    $stmt_cot->close();
    
    // Confirmar transacción
    $conn->commit();
    $conn->close();
    
    // Redirigir con mensaje de éxito
    header('Location: lista_cotizaciones.php?eliminado=1');
    exit;
    
} catch (Exception $e) {
    // Revertir cambios en caso de error
    $conn->rollback();
    $conn->close();
    
    die("Error al eliminar la cotización: " . $e->getMessage() . 
        "<br><br><a href='lista_cotizaciones.php'>Volver al listado</a>");
}
?>