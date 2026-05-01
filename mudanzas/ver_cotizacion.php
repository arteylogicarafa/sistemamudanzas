<?php
// ver_cotizacion.php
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

// Obtener datos de la cotización
$sql = "SELECT 
            c.*,
            cl.nombre,
            cl.apellidos,
            cl.email,
            cl.telefono,
            cl.telefono_alternativo,
            cl.notas as notas_cliente,
            tp1.nombre as tipo_origen,
            tp2.nombre as tipo_destino
        FROM cotizaciones c
        LEFT JOIN clientes cl ON c.cliente_id = cl.id
        LEFT JOIN tipos_propiedad tp1 ON c.recogida_tipo_propiedad_id = tp1.id
        LEFT JOIN tipos_propiedad tp2 ON c.entrega_tipo_propiedad_id = tp2.id
        WHERE c.id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $cotizacion_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("Cotización no encontrada");
}

$cotizacion = $result->fetch_assoc();
$stmt->close();

// Obtener items de la cotización
$sql_items = "SELECT 
                ci.*,
                im.nombre as item_nombre,
                im.metros_cubicos,
                cat.nombre as categoria_nombre
              FROM cotizacion_items ci
              INNER JOIN items_mudanza im ON ci.item_id = im.id
              INNER JOIN categorias_items cat ON im.categoria_id = cat.id
              WHERE ci.cotizacion_id = ?
              ORDER BY cat.orden, im.orden";

$stmt_items = $conn->prepare($sql_items);
$stmt_items->bind_param("i", $cotizacion_id);
$stmt_items->execute();
$result_items = $stmt_items->get_result();

$items = array();
$total_metros_cubicos = 0;
$total_general = 0;

while ($row = $result_items->fetch_assoc()) {
    $items[] = $row;
    $total_metros_cubicos += ($row['metros_cubicos'] * $row['cantidad']);
    $total_general += $row['subtotal'];
}

$stmt_items->close();

// Variables para el desglose - con valores por defecto seguros
$subtotal = $total_general; // Suma real de los items
$costo_distancia = !empty($cotizacion['costo_distancia']) ? floatval($cotizacion['costo_distancia']) : 0;
$costo_fijo = 60.00; // Costo fijo
$costo_servicios = !empty($cotizacion['costo_servicios']) ? floatval($cotizacion['costo_servicios']) : 0;
$costo_ayudante = !empty($cotizacion['costo_ayudante']) ? floatval($cotizacion['costo_ayudante']) : 0;
$ayudante_extra = !empty($cotizacion['ayudante_extra']) ? intval($cotizacion['ayudante_extra']) : 0;
$distancia_km = !empty($cotizacion['distancia_km']) ? floatval($cotizacion['distancia_km']) : 0;
$total_final = $subtotal + $costo_distancia + $costo_fijo + $costo_servicios + $costo_ayudante;
$conn->close();

$page_title = "Cotización " . $cotizacion['referencia'];

include 'headerasa.php';
include 'aside.php';
?>

<style>
    .main-content {
        margin-left: var(--sidebar-width);
        margin-top: var(--header-height);
        padding: 30px;
        min-height: calc(100vh - var(--header-height) - 60px);
        transition: margin-left 0.3s ease;
        padding-bottom: 80px;
    }
    
    .main-content.sidebar-collapsed {
        margin-left: 80px;
    }
    
    .btn-volver {
        background: var(--bg-color);
        color: var(--text-dark);
        padding: 10px 20px;
        border-radius: 8px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 20px;
        transition: all 0.3s;
        font-weight: 600;
    }
    
    .btn-volver:hover {
        background: var(--border-color);
        transform: translateX(-3px);
    }
    
    .cotizacion-header {
        background: var(--white);
        padding: 30px;
        border-radius: 12px;
        box-shadow: var(--shadow);
        margin-bottom: 20px;
    }
    
    .header-top {
        display: flex;
        justify-content: space-between;
        align-items: start;
        margin-bottom: 20px;
        flex-wrap: wrap;
        gap: 15px;
    }
    
    .referencia {
        font-size: 32px;
        font-weight: 700;
        color: var(--text-dark);
    }
    
    .fecha-creacion {
        color: var(--text-light);
        margin-top: 5px;
        font-size: 14px;
    }
    
    .badge {
        padding: 8px 16px;
        border-radius: 20px;
        font-size: 14px;
        font-weight: 600;
        display: inline-block;
    }
    
    .badge-pendiente { background: #fff3cd; color: #856404; }
    .badge-confirmada { background: #d4edda; color: #155724; }
    .badge-completada { background: #d1ecf1; color: #0c5460; }
    .badge-cancelada { background: #f8d7da; color: #721c24; }
    .badge-borrador { background: #e0e0e0; color: #555; }
    
    .info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 20px;
        margin-bottom: 20px;
    }
    
    .info-card {
        background: var(--white);
        padding: 25px;
        border-radius: 12px;
        box-shadow: var(--shadow);
        transition: all 0.3s;
    }
    
    .info-card:hover {
        transform: translateY(-3px);
        box-shadow: var(--shadow-lg);
    }
    
    .info-card h2 {
        font-size: 18px;
        color: var(--text-dark);
        margin-bottom: 15px;
        display: flex;
        align-items: center;
        gap: 10px;
        font-weight: 700;
    }
    
    .info-row {
        display: flex;
        justify-content: space-between;
        padding: 10px 0;
        border-bottom: 1px solid var(--border-color);
        gap: 15px;
    }
    
    .info-row:last-child {
        border-bottom: none;
    }
    
    .info-label {
        color: var(--text-light);
        font-weight: 600;
    }
    
    .info-value {
        color: var(--text-dark);
        font-weight: 600;
        text-align: right;
    }
    
    .items-section {
        background: var(--white);
        padding: 30px;
        border-radius: 12px;
        box-shadow: var(--shadow);
        margin-bottom: 20px;
    }
    
    .items-section h2 {
        font-size: 24px;
        color: var(--text-dark);
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
        font-weight: 700;
    }
    
    .items-table {
        width: 100%;
        border-collapse: collapse;
        background: white;
        border-radius: 8px;
        overflow: hidden;
    }
    
    .items-table thead {
        background: #e92828;
    }
    
    .items-table thead th {
        color: white;
        padding: 15px;
        text-align: left;
        font-weight: 600;
        font-size: 14px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .items-table tbody tr {
        border-bottom: 1px solid var(--border-color);
        transition: all 0.2s;
    }
    
    .items-table tbody tr:hover {
        background: #f8f9fa;
    }
    
    .items-table tbody td {
        padding: 15px;
        color: var(--text-dark);
    }
    
    .actions-section {
        display: flex;
        gap: 15px;
        flex-wrap: wrap;
        justify-content: center;
        padding: 20px;
        background: white;
        border-radius: 12px;
        box-shadow: var(--shadow);
    }
    
    .btn {
        padding: 12px 24px;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
        font-size: 14px;
    }
    
    .btn-primary {
        background: #e92828;
        color: white;
    }
    
    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(233, 40, 40, 0.4);
    }
    
    .btn-success {
        background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
        color: white;
    }
    
    .btn-success:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(56, 239, 125, 0.4);
    }
    
    .btn-danger {
        background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%);
        color: white;
    }
    
    .btn-danger:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(255, 107, 107, 0.4);
    }
    
    @media print {
        .actions-section,
        .btn-volver,
        aside,
        header {
            display: none !important;
        }
        
        .main-content {
            margin: 0;
            padding: 20px;
        }
        
        .items-table {
            page-break-inside: auto;
        }
        
        .items-table tr {
            page-break-inside: avoid;
            page-break-after: auto;
        }
    }
</style>

<div class="main-content">
    <a href="lista_cotizaciones.php" class="btn-volver">
        <i class="fas fa-arrow-left"></i> Volver a Cotizaciones
    </a>
    
    <!-- HEADER -->
    <div class="cotizacion-header">
        <div class="header-top">
            <div>
                <div class="referencia"><?php echo htmlspecialchars($cotizacion['referencia']); ?></div>
                <div class="fecha-creacion">
                    Creada el <?php echo date('d/m/Y', strtotime($cotizacion['created_at'])); ?>
                </div>
            </div>
            <span class="badge badge-<?php echo $cotizacion['estado']; ?>">
                <?php echo ucfirst($cotizacion['estado']); ?>
            </span>
        </div>
    </div>
    
    <!-- INFO GRID -->
    <div class="info-grid">
        <!-- CLIENTE -->
        <div class="info-card">
            <h2>👤 Cliente</h2>
            <div class="info-row">
                <span class="info-label">Nombre:</span>
                <span class="info-value"><?php echo htmlspecialchars($cotizacion['nombre'] . ' ' . $cotizacion['apellidos']); ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Email:</span>
                <span class="info-value"><?php echo htmlspecialchars($cotizacion['email']); ?></span>
            </div>
            <?php if ($cotizacion['telefono']): ?>
            <div class="info-row">
                <span class="info-label">Teléfono:</span>
                <span class="info-value"><?php echo htmlspecialchars($cotizacion['telefono']); ?></span>
            </div>
            <?php endif; ?>
            <?php if ($cotizacion['telefono_alternativo']): ?>
            <div class="info-row">
                <span class="info-label">Teléfono Alt.:</span>
                <span class="info-value"><?php echo htmlspecialchars($cotizacion['telefono_alternativo']); ?></span>
            </div>
            <?php endif; ?>
            <?php if ($cotizacion['notas_cliente']): ?>
            <div class="info-row">
                <span class="info-label">Notas:</span>
                <span class="info-value"><?php echo htmlspecialchars($cotizacion['notas_cliente']); ?></span>
            </div>
            <?php endif; ?>
        </div>
        
        <!-- ORIGEN -->
        <div class="info-card">
            <h2>📤 Origen</h2>
            <div class="info-row">
                <span class="info-label">Dirección:</span>
                <span class="info-value"><?php echo htmlspecialchars($cotizacion['recogida_direccion']); ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Localidad:</span>
                <span class="info-value"><?php echo htmlspecialchars($cotizacion['recogida_localidad']); ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Provincia:</span>
                <span class="info-value"><?php echo htmlspecialchars($cotizacion['recogida_provincia']); ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">CP:</span>
                <span class="info-value"><?php echo htmlspecialchars($cotizacion['recogida_codigo_postal']); ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Tipo:</span>
                <span class="info-value"><?php echo htmlspecialchars($cotizacion['tipo_origen']); ?></span>
            </div>
        </div>
        
        <!-- DESTINO -->
        <div class="info-card">
            <h2>📥 Destino</h2>
            <div class="info-row">
                <span class="info-label">Dirección:</span>
                <span class="info-value"><?php echo htmlspecialchars($cotizacion['entrega_direccion']); ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Localidad:</span>
                <span class="info-value"><?php echo htmlspecialchars($cotizacion['entrega_localidad']); ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Provincia:</span>
                <span class="info-value"><?php echo htmlspecialchars($cotizacion['entrega_provincia']); ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">CP:</span>
                <span class="info-value"><?php echo htmlspecialchars($cotizacion['entrega_codigo_postal']); ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Tipo:</span>
                <span class="info-value"><?php echo htmlspecialchars($cotizacion['tipo_destino']); ?></span>
            </div>
        </div>
        
        <!-- DETALLES DE MUDANZA -->
        <div class="info-card">
            <h2>📅 Detalles de Mudanza</h2>
            <div class="info-row">
                <span class="info-label">Fecha:</span>
                <span class="info-value">
                    <?php 
                    if ($cotizacion['sin_fecha']) {
                        echo '<span style="color: var(--text-light);">Sin fecha definida</span>';
                    } else {
                        echo date('d/m/Y', strtotime($cotizacion['fecha_mudanza']));
                    }
                    ?>
                </span>
            </div>
            <div class="info-row">
                <span class="info-label">Estado:</span>
                <span class="info-value">
                    <span class="badge badge-<?php echo $cotizacion['estado']; ?>">
                        <?php echo ucfirst($cotizacion['estado']); ?>
                    </span>
                </span>
            </div>
            <div class="info-row">
                <span class="info-label">Total Items:</span>
                <span class="info-value"><strong><?php echo count($items); ?></strong></span>
            </div>
            <div class="info-row">
                <span class="info-label">Última actualización:</span>
                <span class="info-value"><?php echo date('d/m/Y H:i', strtotime($cotizacion['updated_at'])); ?></span>
            </div>
        </div>
    </div>
    
    <!-- ITEMS DETALLADOS -->
    <div class="items-section">
        <h2>📦 Inventario de Artículos</h2>
        
        <table class="items-table">
            <thead>
                <tr>
                    <th style="width: 25%;">Categoría</th>
                    <th style="width: 30%;">Artículo</th>
                    <th style="text-align: center; width: 15%;">Cantidad</th>
                    <th style="text-align: center; width: 10%;">Metros m³</th>
                    <th style="text-align: right; width: 15%;">Precio Unit.</th>
                    <th style="text-align: right; width: 15%;">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                <tr>
                    <td><?php echo htmlspecialchars($item['categoria_nombre']); ?></td>
                    <td><?php echo htmlspecialchars($item['item_nombre']); ?></td>
                    <td style="text-align: center;">
                        <strong><?php echo $item['cantidad']; ?></strong>
                    </td>
                    <td style="text-align: center;">
                        <strong><?php echo number_format($item['metros_cubicos'] * $item['cantidad'], 2); ?> m³</strong>
                    </td>
                    <td style="text-align: right;">
                        €<?php echo number_format($item['precio_unitario'], 2); ?>
                    </td>
                    <td style="text-align: right;">
                        <strong>€<?php echo number_format($item['subtotal'], 2); ?></strong>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr style="background-color: #f8f9fa; font-weight: bold;">
                    <td colspan="3" style="text-align: right; padding: 15px;">TOTAL METROS CÚBICOS:</td>
                    <td style="text-align: center; padding: 15px; color: #e92828; font-size: 16px;"><?php echo number_format($total_metros_cubicos, 2); ?> m³</td>
                    <td colspan="2"></td>
                </tr>
            </tfoot>
        </table>
        
        <!-- DESGLOSE DE COSTOS -->
        <div style="background: #f8f9fa; padding: 20px; border-radius: 12px; margin-top: 20px;">
            <h3 style="margin: 0 0 15px 0; color: #333; font-size: 18px;">💰 Desglose de Costos</h3>
            
            <!-- Subtotal Artículos -->
            <div style="display: flex; justify-content: space-between; padding: 10px; background: white; border-radius: 8px; margin-bottom: 10px;">
                <span style="color: #666;">📦 Artículos:</span>
                <strong style="color: #333;">€<?php echo number_format($subtotal, 2); ?></strong>
            </div>
            
            <!-- Kilómetros (solo si hay distancia) -->
            <?php if ($costo_distancia > 0 && $distancia_km > 0): ?>
            <div style="display: flex; justify-content: space-between; padding: 10px; background: white; border-radius: 8px; margin-bottom: 10px;">
                <span style="color: #666;">🚗 Kilómetros (<?php echo number_format($distancia_km, 1); ?> km):</span>
                <strong style="color: #333;">€<?php echo number_format($costo_distancia, 2); ?></strong>
            </div>
            <?php endif; ?>
            
            <!-- Costo Fijo -->
            <div style="display: flex; justify-content: space-between; padding: 10px; background: white; border-radius: 8px; margin-bottom: 10px;">
                <span style="color: #666;">🏢 Costo Fijo:</span>
                <strong style="color: #333;">€<?php echo number_format($costo_fijo, 2); ?></strong>
            </div>
            
            <!-- Embalaje (solo si hay costo) -->
            <?php if ($costo_servicios > 0): ?>
            <div style="display: flex; justify-content: space-between; padding: 10px; background: white; border-radius: 8px; margin-bottom: 10px;">
                <span style="color: #666;">📦 Servicio de Embalaje:</span>
                <strong style="color: #333;">€<?php echo number_format($costo_servicios, 2); ?></strong>
            </div>
            <?php endif; ?>
            
            <!-- Trabajador Adicional (solo si está marcado) -->
            <?php if ($ayudante_extra == 1 && $costo_ayudante > 0): ?>
            <div style="display: flex; justify-content: space-between; padding: 10px; background: white; border-radius: 8px; margin-bottom: 10px;">
                <span style="color: #666;">👷 Trabajador Adicional:</span>
                <strong style="color: #333;">€<?php echo number_format($costo_ayudante, 2); ?></strong>
            </div>
            <?php endif; ?>
            
            <!-- Total Final -->
            <div style="display: flex; justify-content: space-between; padding: 15px; background: #e92828; border-radius: 8px; margin-top: 15px;">
                <span style="color: white; font-size: 18px; font-weight: 600;">💵 TOTAL FINAL:</span>
                <strong style="color: white; font-size: 24px;">€<?php echo number_format($total_final, 2); ?></strong>
            </div>
        </div>
        
        <!-- INFORMACIÓN DE PAGO -->
        <div style="background: #f8f9fa; padding: 25px; border-radius: 12px; margin-top: 20px;">
            <h3 style="margin: 0 0 20px 0; color: #333; font-size: 18px; display: flex; align-items: center; gap: 10px;">
                💳 Información de Pago
            </h3>
            
            <?php 
            $tipo_pago = !empty($cotizacion['tipo_pago']) ? $cotizacion['tipo_pago'] : 'completo';
            $metodo_pago = !empty($cotizacion['metodo_pago']) ? $cotizacion['metodo_pago'] : 'No especificado';
            $metodos_nombres = [
                'paypal' => 'PayPal',
                'redsys' => 'Tarjeta (Redsys)',
                'destino' => 'Pago en Destino'
            ];
            ?>
            
            <!-- Método de Pago -->
            <div style="background: white; padding: 15px; border-radius: 8px; margin-bottom: 15px; border-left: 4px solid #007bff;">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <span style="color: #666; font-size: 14px;">Método de Pago:</span>
                    <strong style="color: #333; font-size: 16px;"><?php echo $metodos_nombres[$metodo_pago] ?? $metodo_pago; ?></strong>
                </div>
            </div>
            
            <?php if ($tipo_pago == 'completo'): ?>
                <!-- PAGO COMPLETO -->
                <div style="background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%); padding: 20px; border-radius: 12px; border: 2px solid #28a745;">
                    <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 15px;">
                        <span style="font-size: 24px;">💰</span>
                        <h4 style="margin: 0; color: #155724; font-size: 18px;">Pago Completo - ¡10% de Descuento!</h4>
                    </div>
                    
                    <div style="background: white; padding: 15px; border-radius: 8px; margin-bottom: 10px;">
                        <div style="display: flex; justify-content: space-between; padding: 8px 0;">
                            <span style="color: #666;">Total Original:</span>
                            <strong style="color: #333;">€<?php echo number_format($total_final, 2); ?></strong>
                        </div>
                        
                        <?php 
                        $descuento = !empty($cotizacion['descuento_aplicado']) ? floatval($cotizacion['descuento_aplicado']) : ($total_final * 0.10);
                        $total_con_descuento = !empty($cotizacion['total_con_descuento']) ? floatval($cotizacion['total_con_descuento']) : ($total_final - $descuento);
                        ?>
                        
                        <div style="display: flex; justify-content: space-between; padding: 8px 0; border-top: 1px solid #e0e0e0;">
                            <span style="color: #28a745; font-weight: 600;">🎁 Descuento (10%):</span>
                            <strong style="color: #28a745;">-€<?php echo number_format($descuento, 2); ?></strong>
                        </div>
                        
                        <div style="display: flex; justify-content: space-between; padding: 12px 0; border-top: 2px solid #28a745; margin-top: 8px;">
                            <span style="color: #155724; font-size: 18px; font-weight: 700;">💵 TOTAL A PAGAR:</span>
                            <strong style="color: #155724; font-size: 24px;">€<?php echo number_format($total_con_descuento, 2); ?></strong>
                        </div>
                    </div>
                    
                    <div style="background: rgba(255,255,255,0.7); padding: 12px; border-radius: 8px; margin-top: 10px;">
                        <p style="margin: 0; color: #155724; font-size: 13px; display: flex; align-items: center; gap: 8px;">
                            <span>✅</span>
                            <strong>Beneficio:</strong> Ahorro de €<?php echo number_format($descuento, 2); ?> pagando el monto completo
                        </p>
                    </div>
                </div>
                
            <?php else: ?>
                <!-- PAGO EN CUOTAS -->
                <div style="background: linear-gradient(135deg, #fff3cd 0%, #ffeaa7 100%); padding: 20px; border-radius: 12px; border: 2px solid #ffc107;">
                    <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 15px;">
                        <span style="font-size: 24px;">📊</span>
                        <h4 style="margin: 0; color: #856404; font-size: 18px;">Pago en Cuotas (30% - 70%)</h4>
                    </div>
                    
                    <div style="background: white; padding: 15px; border-radius: 8px; margin-bottom: 10px;">
                        <div style="display: flex; justify-content: space-between; padding: 8px 0; margin-bottom: 10px;">
                            <span style="color: #666; font-weight: 600;">Total de la Mudanza:</span>
                            <strong style="color: #333; font-size: 16px;">€<?php echo number_format($total_final, 2); ?></strong>
                        </div>
                    </div>
                    
                    <?php 
                    $monto_reserva = !empty($cotizacion['monto_reserva']) ? floatval($cotizacion['monto_reserva']) : ($total_final * 0.30);
                    $monto_pendiente = !empty($cotizacion['monto_pendiente']) ? floatval($cotizacion['monto_pendiente']) : ($total_final * 0.70);
                    $reserva_pagada = !empty($cotizacion['reserva_pagada']) ? intval($cotizacion['reserva_pagada']) : 0;
                    $saldo_pagado = !empty($cotizacion['saldo_pagado']) ? intval($cotizacion['saldo_pagado']) : 0;
                    ?>
                    
                    <!-- RESERVA INICIAL (30%) -->
                    <div style="background: white; padding: 15px; border-radius: 8px; margin-bottom: 10px; border-left: 4px solid <?php echo $reserva_pagada ? '#28a745' : '#dc3545'; ?>;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                            <div>
                                <div style="color: #666; font-size: 13px; margin-bottom: 5px;">📌 RESERVA INICIAL (30%)</div>
                                <div style="font-size: 20px; font-weight: 700; color: #333;">€<?php echo number_format($monto_reserva, 2); ?></div>
                            </div>
                            <div style="text-align: right;">
                                <?php if ($reserva_pagada): ?>
                                    <span style="background: #28a745; color: white; padding: 6px 12px; border-radius: 20px; font-size: 12px; font-weight: 600;">
                                        ✓ PAGADO
                                    </span>
                                    <?php if (!empty($cotizacion['fecha_pago_reserva'])): ?>
                                    <div style="font-size: 11px; color: #666; margin-top: 5px;">
                                        <?php echo date('d/m/Y H:i', strtotime($cotizacion['fecha_pago_reserva'])); ?>
                                    </div>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <span style="background: #dc3545; color: white; padding: 6px 12px; border-radius: 20px; font-size: 12px; font-weight: 600;">
                                        ✗ PENDIENTE
                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div style="background: #f8f9fa; padding: 10px; border-radius: 6px; font-size: 12px; color: #666;">
                            ℹ️ Reserva requerida para confirmar la mudanza
                        </div>
                    </div>
                    
                    <!-- SALDO RESTANTE (70%) -->
                    <div style="background: white; padding: 15px; border-radius: 8px; margin-bottom: 10px; border-left: 4px solid <?php echo $saldo_pagado ? '#28a745' : '#ffc107'; ?>;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                            <div>
                                <div style="color: #666; font-size: 13px; margin-bottom: 5px;">💰 SALDO RESTANTE (70%)</div>
                                <div style="font-size: 20px; font-weight: 700; color: #333;">€<?php echo number_format($monto_pendiente, 2); ?></div>
                            </div>
                            <div style="text-align: right;">
                                <?php if ($saldo_pagado): ?>
                                    <span style="background: #28a745; color: white; padding: 6px 12px; border-radius: 20px; font-size: 12px; font-weight: 600;">
                                        ✓ PAGADO
                                    </span>
                                    <?php if (!empty($cotizacion['fecha_pago_saldo'])): ?>
                                    <div style="font-size: 11px; color: #666; margin-top: 5px;">
                                        <?php echo date('d/m/Y H:i', strtotime($cotizacion['fecha_pago_saldo'])); ?>
                                    </div>
                                    <?php endif; ?>
                                <?php elseif ($reserva_pagada): ?>
                                    <span style="background: #ffc107; color: #856404; padding: 6px 12px; border-radius: 20px; font-size: 12px; font-weight: 600;">
                                        ⏳ PENDIENTE
                                    </span>
                                <?php else: ?>
                                    <span style="background: #6c757d; color: white; padding: 6px 12px; border-radius: 20px; font-size: 12px; font-weight: 600;">
                                        - EN ESPERA
                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div style="background: #f8f9fa; padding: 10px; border-radius: 6px; font-size: 12px; color: #666;">
                            ℹ️ Pago a realizar antes o el día de la mudanza
                        </div>
                    </div>
                    
                    <!-- RESUMEN DE ESTADO -->
                    <div style="background: rgba(255,255,255,0.7); padding: 12px; border-radius: 8px; margin-top: 10px;">
                        <?php if (!$reserva_pagada): ?>
                            <p style="margin: 0; color: #856404; font-size: 13px; display: flex; align-items: center; gap: 8px;">
                                <span>⚠️</span>
                                <strong>Estado:</strong> Esperando pago de reserva del 30%
                            </p>
                        <?php elseif (!$saldo_pagado): ?>
                            <p style="margin: 0; color: #856404; font-size: 13px; display: flex; align-items: center; gap: 8px;">
                                <span>⏳</span>
                                <strong>Estado:</strong> Reserva confirmada - Pendiente pago del 70% restante
                            </p>
                        <?php else: ?>
                            <p style="margin: 0; color: #28a745; font-size: 13px; display: flex; align-items: center; gap: 8px;">
                                <span>✅</span>
                                <strong>Estado:</strong> Pago completado (100%)
                            </p>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- ACCIONES -->
<!-- ACCIONES -->
<div class="actions-section">
    <button onclick="window.print()" class="btn btn-primary">
        <i class="fas fa-print"></i> Imprimir / PDF
    </button>
    
    <!-- Botón para descargar cotización en PDF -->
    <a href="generar_pdf_cotizacion.php?id=<?php echo $cotizacion_id; ?>" 
       class="btn btn-primary" 
       target="_blank">
        <i class="fas fa-file-pdf"></i> Descargar Cotización PDF
    </a>
    
    <?php if ($cotizacion['estado'] == 'confirmada' || $cotizacion['estado'] == 'completada'): ?>
    <!-- Botón para generar factura (solo visible si está confirmada o completada) -->
    <a href="generar_pdf_factura.php?id=<?php echo $cotizacion_id; ?>" 
       class="btn btn-success" 
       target="_blank">
        <i class="fas fa-file-invoice-dollar"></i> Generar Factura
    </a>
    <?php endif; ?>
    
    <?php if ($cotizacion['estado'] != 'confirmada' && $cotizacion['estado'] != 'completada'): ?>
    <button onclick="confirmarCotizacion()" class="btn btn-success">
        <i class="fas fa-check"></i> Confirmar Cotización
    </button>
    <?php endif; ?>
    
    <a href="editar_cotizacion.php?id=<?php echo $cotizacion_id; ?>" class="btn btn-primary">
        <i class="fas fa-edit"></i> Editar
    </a>
    
    <button onclick="eliminarCotizacion()" class="btn btn-danger">
        <i class="fas fa-trash"></i> Eliminar
    </button>
</div>
</div>

<script>
    function confirmarCotizacion() {
        if (confirm('¿Desea confirmar esta cotización?')) {
            window.location.href = 'actualizar_estado.php?id=<?php echo $cotizacion_id; ?>&estado=confirmada';
        }
    }
    
    function eliminarCotizacion() {
        if (confirm('¿Está seguro de que desea eliminar esta cotización?\n\nEsta acción no se puede deshacer.')) {
            window.location.href = 'eliminar_cotizacion.php?id=<?php echo $cotizacion_id; ?>';
        }
    }
</script>

<?php include 'footer.php'; ?>