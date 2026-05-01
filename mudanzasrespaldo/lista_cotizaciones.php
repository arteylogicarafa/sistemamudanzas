<?php
// lista_cotizaciones.php
require_once 'db.php';
session_start();

// Verificar si está logueado
if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}

$conn = getConnection();

// Filtro por fecha si viene del calendario
$filtro_fecha = isset($_GET['fecha']) ? $_GET['fecha'] : '';

// Obtener todas las cotizaciones con datos del cliente Y DATOS DE PAGO
$sql = "SELECT 
            c.id,
            c.referencia,
            c.recogida_localidad,
            c.recogida_provincia,
            c.entrega_localidad,
            c.entrega_provincia,
            c.fecha_mudanza,
            c.sin_fecha,
            c.hora_mudanza,
            COALESCE(c.estado, 'pendiente') as estado,
            c.created_at,
            c.distancia_km,
            c.subtotal,
            c.costo_distancia,
            c.costo_servicios,
            c.ayudante_extra,
            c.costo_ayudante,
            c.total_final,
            COALESCE(c.tipo_pago, 'completo') as tipo_pago,
            c.descuento_aplicado,
            c.total_con_descuento,
            c.monto_reserva,
            c.monto_pendiente,
            c.reserva_pagada,
            c.fecha_pago_reserva,
            c.saldo_pagado,
            c.fecha_pago_saldo,
            c.estado_pago,
            c.metodo_pago,
            cl.nombre,
            cl.apellidos,
            cl.email,
            cl.telefono,
            tp1.nombre as tipo_origen,
            tp2.nombre as tipo_destino
        FROM cotizaciones c
        LEFT JOIN clientes cl ON c.cliente_id = cl.id
        LEFT JOIN tipos_propiedad tp1 ON c.recogida_tipo_propiedad_id = tp1.id
        LEFT JOIN tipos_propiedad tp2 ON c.entrega_tipo_propiedad_id = tp2.id
        WHERE COALESCE(c.estado, 'pendiente') != 'bloqueado_admin'
        ORDER BY c.created_at DESC";

$result = $conn->query($sql);
$cotizaciones = array();

if ($result) {
    while ($row = $result->fetch_assoc()) {
        // Usar el total_final de la base de datos
        $row['total'] = $row['total_final'] ? $row['total_final'] : $row['subtotal'];
        
        // Contar items
        $sql_count = "SELECT COUNT(*) as num_items FROM cotizacion_items WHERE cotizacion_id = ?";
        $stmt_count = $conn->prepare($sql_count);
        $stmt_count->bind_param("i", $row['id']);
        $stmt_count->execute();
        $result_count = $stmt_count->get_result();
        $count_row = $result_count->fetch_assoc();
        $row['num_items'] = $count_row['num_items'];
        $stmt_count->close();
        
        $cotizaciones[] = $row;
    }
}

$conn->close();

// Calcular estadísticas
$total_cotizaciones = count($cotizaciones);
$pendientes = array_filter($cotizaciones, function($c) { 
    return $c['estado'] == 'pendiente'; 
});
$confirmadas = array_filter($cotizaciones, function($c) { 
    return $c['estado'] == 'confirmada'; 
});

$page_title = "Lista de Cotizaciones";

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
    
    .content-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
        flex-wrap: wrap;
        gap: 20px;
    }
    
    .page-title {
        font-size: 28px;
        font-weight: 700;
        color: var(--text-dark);
        margin-bottom: 5px;
    }
    
    .page-subtitle {
        font-size: 14px;
        color: var(--text-light);
    }
    
    .header-actions {
        display: flex;
        align-items: center;
        gap: 30px;
    }
    
    /* Stats Cards */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }
    
    .stat-card {
        background: var(--white);
        padding: 20px;
        border-radius: 12px;
        box-shadow: var(--shadow);
        text-align: center;
        transition: all 0.3s;
    }
    
    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: var(--shadow-lg);
    }
    
    .stat-number {
        font-size: 32px;
        font-weight: 700;
        color: var(--primary-color);
        margin-bottom: 5px;
    }
    
    .stat-label {
        font-size: 13px;
        color: var(--text-light);
    }
    
    /* Filters */
    .filters {
        background: var(--white);
        padding: 20px;
        border-radius: 12px;
        box-shadow: var(--shadow);
        margin-bottom: 20px;
        display: flex;
        gap: 15px;
        flex-wrap: wrap;
    }
    
    .filter-item {
        flex: 1;
        min-width: 200px;
    }
    
    .filter-item input,
    .filter-item select {
        width: 100%;
        padding: 10px 15px;
        border: 1px solid var(--border-color);
        border-radius: 8px;
        font-size: 14px;
        transition: all 0.3s;
    }
    
    .filter-item input:focus,
    .filter-item select:focus {
        outline: none;
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(233, 40, 40, 0.1);
    }
    
    /* Table */
    .table-container {
        background: var(--white);
        border-radius: 12px;
        box-shadow: var(--shadow);
        overflow: hidden;
    }
    
    table {
        width: 100%;
        border-collapse: collapse;
    }
    
    thead {
        background: var(--bg-color);
    }
    
    th {
        padding: 15px;
        text-align: left;
        font-weight: 600;
        color: var(--text-dark);
        font-size: 13px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 2px solid var(--border-color);
    }
    
    td {
        padding: 15px;
        border-bottom: 1px solid var(--border-color);
        color: var(--text-medium);
        font-size: 14px;
    }
    
    tbody tr {
        transition: all 0.2s;
    }
    
    tbody tr:hover {
        background: var(--bg-color);
    }
    
    /* Cliente info */
    .cliente-info {
        display: flex;
        flex-direction: column;
        gap: 5px;
    }
    
    .cliente-nombre {
        font-weight: 600;
        color: var(--text-dark);
    }
    
    .cliente-contacto {
        font-size: 12px;
        color: var(--text-light);
        line-height: 1.4;
    }
    
    /* Ruta */
    .ruta {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 13px;
    }
    
    .ruta-icon {
        color: var(--primary-color);
        font-weight: bold;
    }
    
    /* NUEVA SECCIÓN: Total con información de pago */
    .total-pago-container {
        position: relative;
        display: flex;
        flex-direction: column;
        gap: 8px;
    }
    
    .total-principal-pago {
        display: flex;
        align-items: center;
        gap: 8px;
        font-weight: 700;
        font-size: 16px;
        color: var(--text-dark);
    }
    
    .icono-info-pago {
        cursor: help;
        background: var(--primary-color);
        color: white;
        width: 18px;
        height: 18px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 11px;
        font-weight: bold;
        transition: all 0.3s;
    }
    
    .icono-info-pago:hover {
        transform: scale(1.1);
        background: #d63232;
    }
    
    /* Badges de tipo de pago */
    .pago-badges {
        display: flex;
        flex-wrap: wrap;
        gap: 5px;
    }
    
    .badge-pago {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 12px;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }
    
    .badge-pago-completo {
        background: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }
    
    .badge-pago-cuotas {
        background: #fff3cd;
        color: #856404;
        border: 1px solid #ffeaa7;
    }
    
    .badge-reserva-pagada {
        background: #d1ecf1;
        color: #0c5460;
        border: 1px solid #bee5eb;
    }
    
    .badge-reserva-pendiente {
        background: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
    }
    
    .badge-saldo-pagado {
        background: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }
    
    .badge-saldo-pendiente {
        background: #fff3cd;
        color: #856404;
        border: 1px solid #ffeaa7;
    }
    
    /* Tooltip mejorado para información de pago */
    .pago-tooltip {
        visibility: hidden;
        opacity: 0;
        position: absolute;
        z-index: 1000;
        background: white;
        border: 1px solid var(--border-color);
        border-radius: 8px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        padding: 15px;
        min-width: 320px;
        top: 50%;
        left: 110%;
        transform: translateY(-50%);
        transition: all 0.3s;
        pointer-events: none;
    }
    
    .total-pago-container:hover .pago-tooltip {
        visibility: visible;
        opacity: 1;
        left: 100%;
    }
    
    .pago-tooltip::before {
        content: '';
        position: absolute;
        top: 50%;
        right: 100%;
        transform: translateY(-50%);
        border: 8px solid transparent;
        border-right-color: white;
    }
    
    .pago-tooltip-header {
        font-weight: 700;
        font-size: 13px;
        color: var(--primary-color);
        margin-bottom: 12px;
        padding-bottom: 8px;
        border-bottom: 2px solid var(--bg-color);
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .pago-tooltip-section {
        margin-bottom: 12px;
    }
    
    .pago-tooltip-section:last-child {
        margin-bottom: 0;
    }
    
    .pago-tooltip-titulo {
        font-size: 11px;
        font-weight: 600;
        color: var(--text-light);
        text-transform: uppercase;
        margin-bottom: 6px;
        letter-spacing: 0.3px;
    }
    
    .pago-tooltip-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 6px 0;
        font-size: 13px;
    }
    
    .pago-tooltip-label {
        color: var(--text-medium);
        display: flex;
        align-items: center;
        gap: 6px;
    }
    
    .pago-tooltip-valor {
        font-weight: 600;
        color: var(--text-dark);
    }
    
    .pago-tooltip-total {
        border-top: 2px solid var(--border-color);
        padding-top: 10px;
        margin-top: 10px;
    }
    
    .pago-tooltip-total .pago-tooltip-valor {
        color: var(--primary-color);
        font-size: 16px;
    }
    
    .pago-tooltip-fecha {
        font-size: 11px;
        color: var(--text-light);
        font-style: italic;
        margin-top: 3px;
    }
    
    .pago-tooltip-warning {
        background: #fff3cd;
        border: 1px solid #ffeaa7;
        padding: 8px;
        border-radius: 6px;
        font-size: 12px;
        color: #856404;
        margin-top: 10px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .pago-tooltip-success {
        background: #d4edda;
        border: 1px solid #c3e6cb;
        padding: 8px;
        border-radius: 6px;
        font-size: 12px;
        color: #155724;
        margin-top: 10px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    /* Desglose de costos (tooltip original) */
    .total-desglose {
        position: relative;
        display: inline-block;
    }
    
    .total-principal {
        display: flex;
        align-items: center;
        gap: 8px;
        cursor: help;
        font-weight: 700;
        font-size: 16px;
        color: var(--text-dark);
    }
    
    .icono-info {
        cursor: help;
        background: #6c757d;
        color: white;
        width: 18px;
        height: 18px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 11px;
        font-weight: bold;
        transition: all 0.3s;
    }
    
    .icono-info:hover {
        transform: scale(1.1);
        background: #5a6268;
    }
    
    .desglose-tooltip {
        visibility: hidden;
        opacity: 0;
        position: absolute;
        z-index: 999;
        background: white;
        border: 1px solid var(--border-color);
        border-radius: 8px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        padding: 15px;
        min-width: 280px;
        top: 50%;
        left: 110%;
        transform: translateY(-50%);
        transition: all 0.3s;
        pointer-events: none;
    }
    
    .total-desglose:hover .desglose-tooltip {
        visibility: visible;
        opacity: 1;
        left: 100%;
    }
    
    .desglose-tooltip::before {
        content: '';
        position: absolute;
        top: 50%;
        right: 100%;
        transform: translateY(-50%);
        border: 8px solid transparent;
        border-right-color: white;
    }
    
    .desglose-item-tooltip {
        display: flex;
        justify-content: space-between;
        padding: 8px 0;
        border-bottom: 1px solid var(--bg-color);
        font-size: 13px;
    }
    
    .desglose-item-tooltip:last-child {
        border-bottom: none;
        padding-top: 12px;
        margin-top: 8px;
        border-top: 2px solid var(--border-color);
    }
    
    .desglose-label-tooltip {
        color: var(--text-medium);
    }
    
    .desglose-valor-tooltip {
        font-weight: 600;
        color: var(--text-dark);
    }
    
    /* Badges de estado */
    .badge {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        text-transform: capitalize;
    }
    
    .badge-pendiente {
        background: #fff3cd;
        color: #856404;
    }
    
    .badge-confirmada {
        background: #d4edda;
        color: #155724;
    }
    
    .badge-completada {
        background: #d1ecf1;
        color: #0c5460;
    }
    
    .badge-cancelada {
        background: #f8d7da;
        color: #721c24;
    }
    
    /* Actions */
    .actions {
        display: flex;
        gap: 8px;
        justify-content: center;
    }
    
    .btn-action {
        width: 35px;
        height: 35px;
        border-radius: 8px;
        border: none;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s;
        font-size: 14px;
        text-decoration: none;
    }
    
    .btn-ver {
        background: #e3f2fd;
        color: #1976d2;
    }
    
    .btn-ver:hover {
        background: #1976d2;
        color: white;
    }
    
    .btn-pdf {
        background: #ffebee;
        color: #c62828;
    }
    
    .btn-pdf:hover {
        background: #c62828;
        color: white;
    }
    
    .btn-editar {
        background: #fff3e0;
        color: #e65100;
    }
    
    .btn-editar:hover {
        background: #e65100;
        color: white;
    }
    
    .btn-eliminar {
        background: #fce4ec;
        color: #c2185b;
    }
    
    .btn-eliminar:hover {
        background: #c2185b;
        color: white;
    }
    
    /* Empty state */
    .empty-state {
        text-align: center;
        padding: 60px 20px;
    }
    
    .empty-state-icon {
        font-size: 64px;
        margin-bottom: 20px;
        opacity: 0.5;
    }
    
    .empty-state h3 {
        font-size: 22px;
        color: var(--text-dark);
        margin-bottom: 10px;
    }
    
    .empty-state p {
        color: var(--text-light);
        font-size: 15px;
    }
    
    /* Buttons */
    .btn {
        padding: 12px 24px;
        border-radius: 8px;
        border: none;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    
    .btn-primary {
        background: var(--primary-color);
        color: white;
    }
    
    .btn-primary:hover {
        background: #d63232;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(233, 40, 40, 0.3);
    }
    
    .btn-secondary {
        background: white;
        color: var(--text-dark);
        border: 1px solid var(--border-color);
    }
    
    .btn-secondary:hover {
        background: var(--bg-color);
        border-color: var(--primary-color);
        color: var(--primary-color);
    }
    
    /* Quick actions */
    .quick-actions {
        display: flex;
        gap: 15px;
        margin-top: 30px;
    }
</style>

<div class="main-content" id="mainContent">
    <!-- Header -->
    <div class="content-header">
        <div>
            <h1 class="page-title">📋 Lista de Cotizaciones</h1>
            <p class="page-subtitle">Gestiona y visualiza todas las cotizaciones</p>
        </div>
        <div class="header-actions">
            <a href="paso1_mudanza.php" class="btn btn-primary">
                <i class="fas fa-plus"></i> Nueva Cotización
            </a>
        </div>
    </div>
    
    <!-- Stats -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-number"><?php echo $total_cotizaciones; ?></div>
            <div class="stat-label">Total Cotizaciones</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?php echo count($pendientes); ?></div>
            <div class="stat-label">Pendientes</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?php echo count($confirmadas); ?></div>
            <div class="stat-label">Confirmadas</div>
        </div>
    </div>
    
    <!-- Filtros -->
    <div class="filters">
        <div class="filter-item">
            <input type="text" id="filtro_buscar" placeholder="🔍 Buscar por referencia, cliente, localidad...">
        </div>
        <div class="filter-item">
            <select id="filtro_estado">
                <option value="">Todos los estados</option>
                <option value="pendiente">Pendiente</option>
                <option value="confirmada">Confirmada</option>
                <option value="completada">Completada</option>
                <option value="cancelada">Cancelada</option>
            </select>
        </div>
        <div class="filter-item">
            <input type="date" id="filtro_fecha" placeholder="Filtrar por fecha" 
                   value="<?php echo $filtro_fecha; ?>">
        </div>
    </div>
    
    <!-- Tabla -->
    <div class="table-container">
        <?php if (count($cotizaciones) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Referencia</th>
                    <th>Cliente</th>
                    <th>Tipo Propiedad</th>
                    <th>Fecha Mudanza</th>
                    <th>Total y Pago</th>
                    <th>Estado</th>
                    <th>Creado</th>
                    <th style="text-align: center;">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($cotizaciones as $cot): ?>
                <tr>
                    <!-- COLUMNA 1: Referencia -->
                    <td>
                        <strong><?php echo htmlspecialchars($cot['referencia']); ?></strong>
                    </td>
                    
                    <!-- COLUMNA 2: Cliente -->
                    <td>
                        <div class="cliente-info">
                            <div class="cliente-nombre">
                                <?php echo htmlspecialchars($cot['nombre'] . ' ' . $cot['apellidos']); ?>
                            </div>
                            <div class="cliente-contacto">
                                <?php echo htmlspecialchars($cot['email']); ?><br>
                                📞 <?php echo htmlspecialchars($cot['telefono']); ?>
                            </div>
                        </div>
                    </td>
                    
                    <!-- COLUMNA 3: Tipo Propiedad -->
                    <td>
                        <div style="font-size: 12px;">
                            <div>📤 <?php echo htmlspecialchars($cot['tipo_origen']); ?></div>
                            <div>📥 <?php echo htmlspecialchars($cot['tipo_destino']); ?></div>
                        </div>
                    </td>
                    
                    <!-- COLUMNA 4: Fecha Mudanza -->
                    <td>
                        <?php 
                        if ($cot['sin_fecha']) {
                            echo '<span style="color: var(--text-light);">Sin fecha</span>';
                        } else {
                            echo date('d/m/Y', strtotime($cot['fecha_mudanza']));
                            if (!empty($cot['hora_mudanza'])) {
                                echo '<br><small style="color: var(--text-light);">' . date('H:i', strtotime($cot['hora_mudanza'])) . '</small>';
                            }
                        }
                        ?>
                    </td>
                    
                    <!-- COLUMNA 5: Total y Pago -->
                    <td>
                        <!-- NUEVA COLUMNA CON INFORMACIÓN DE PAGO -->
                        <div class="total-pago-container">
                            <div class="total-principal-pago">
                                €<?php 
                                    // Mostrar el total correcto según el tipo de pago
                                    if ($cot['tipo_pago'] == 'completo' && $cot['total_con_descuento'] > 0) {
                                        echo number_format($cot['total_con_descuento'], 2);
                                    } else {
                                        echo number_format($cot['total'], 2);
                                    }
                                ?>
                                <span class="icono-info-pago">ⓘ</span>
                            </div>
                            
                            <div class="pago-badges">
                                <?php if ($cot['tipo_pago'] == 'completo'): ?>
                                    <span class="badge-pago badge-pago-completo">💰 Pago Completo</span>
                                <?php else: ?>
                                    <span class="badge-pago badge-pago-cuotas">📊 Pago en Cuotas</span>
                                    
                                    <?php if ($cot['reserva_pagada']): ?>
                                        <span class="badge-pago badge-reserva-pagada">✓ 30% Pagado</span>
                                    <?php else: ?>
                                        <span class="badge-pago badge-reserva-pendiente">⏳ 30% Pendiente</span>
                                    <?php endif; ?>
                                    
                                    <?php if ($cot['saldo_pagado']): ?>
                                        <span class="badge-pago badge-saldo-pagado">✓ 70% Pagado</span>
                                    <?php elseif ($cot['reserva_pagada']): ?>
                                        <span class="badge-pago badge-saldo-pendiente">⏳ 70% Pendiente</span>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </div>
                            
                            <!-- TOOLTIP CON INFORMACIÓN DETALLADA DE PAGO -->
                            <div class="pago-tooltip">
                                <div class="pago-tooltip-header">
                                    💳 Información de Pago
                                </div>
                                
                                <?php if ($cot['tipo_pago'] == 'completo'): ?>
                                    <!-- PAGO COMPLETO -->
                                    <div class="pago-tooltip-section">
                                        <div class="pago-tooltip-titulo">Modalidad: Pago Completo</div>
                                        <div class="pago-tooltip-item">
                                            <span class="pago-tooltip-label">💵 Total Original:</span>
                                            <span class="pago-tooltip-valor">€<?php echo number_format($cot['total'], 2); ?></span>
                                        </div>
                                        <?php if ($cot['descuento_aplicado'] > 0): ?>
                                        <div class="pago-tooltip-item">
                                            <span class="pago-tooltip-label">🎁 Descuento (10%):</span>
                                            <span class="pago-tooltip-valor" style="color: #28a745;">-€<?php echo number_format($cot['descuento_aplicado'], 2); ?></span>
                                        </div>
                                        <div class="pago-tooltip-item pago-tooltip-total">
                                            <span class="pago-tooltip-label"><strong>💰 Total a Pagar:</strong></span>
                                            <span class="pago-tooltip-valor">€<?php echo number_format($cot['total_con_descuento'], 2); ?></span>
                                        </div>
                                        <?php else: ?>
                                        <div class="pago-tooltip-item pago-tooltip-total">
                                            <span class="pago-tooltip-label"><strong>💰 Total a Pagar:</strong></span>
                                            <span class="pago-tooltip-valor">€<?php echo number_format($cot['total'], 2); ?></span>
                                        </div>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <div class="pago-tooltip-success">
                                        ✅ <strong>Beneficio:</strong> 10% de descuento aplicado
                                    </div>
                                    
                                <?php else: ?>
                                    <!-- PAGO EN CUOTAS -->
                                    <div class="pago-tooltip-section">
                                        <div class="pago-tooltip-titulo">Modalidad: Pago en Cuotas</div>
                                        <div class="pago-tooltip-item">
                                            <span class="pago-tooltip-label">💵 Total:</span>
                                            <span class="pago-tooltip-valor">€<?php echo number_format($cot['total'], 2); ?></span>
                                        </div>
                                    </div>
                                    
                                    <div class="pago-tooltip-section">
                                        <div class="pago-tooltip-titulo">📌 Reserva Inicial (30%)</div>
                                        <div class="pago-tooltip-item">
                                            <span class="pago-tooltip-label">Monto de Reserva:</span>
                                            <span class="pago-tooltip-valor">€<?php echo number_format($cot['monto_reserva'], 2); ?></span>
                                        </div>
                                        <div class="pago-tooltip-item">
                                            <span class="pago-tooltip-label">Estado:</span>
                                            <span class="pago-tooltip-valor" style="color: <?php echo $cot['reserva_pagada'] ? '#28a745' : '#dc3545'; ?>;">
                                                <?php echo $cot['reserva_pagada'] ? '✓ Pagado' : '✗ Pendiente'; ?>
                                            </span>
                                        </div>
                                        <?php if ($cot['reserva_pagada'] && $cot['fecha_pago_reserva']): ?>
                                        <div class="pago-tooltip-fecha">
                                            📅 Pagado el: <?php echo date('d/m/Y H:i', strtotime($cot['fecha_pago_reserva'])); ?>
                                        </div>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <div class="pago-tooltip-section">
                                        <div class="pago-tooltip-titulo">💰 Saldo Restante (70%)</div>
                                        <div class="pago-tooltip-item">
                                            <span class="pago-tooltip-label">Monto Pendiente:</span>
                                            <span class="pago-tooltip-valor">€<?php echo number_format($cot['monto_pendiente'], 2); ?></span>
                                        </div>
                                        <div class="pago-tooltip-item">
                                            <span class="pago-tooltip-label">Estado:</span>
                                            <span class="pago-tooltip-valor" style="color: <?php echo $cot['saldo_pagado'] ? '#28a745' : '#dc3545'; ?>;">
                                                <?php echo $cot['saldo_pagado'] ? '✓ Pagado' : '✗ Pendiente'; ?>
                                            </span>
                                        </div>
                                        <?php if ($cot['saldo_pagado'] && $cot['fecha_pago_saldo']): ?>
                                        <div class="pago-tooltip-fecha">
                                            📅 Pagado el: <?php echo date('d/m/Y H:i', strtotime($cot['fecha_pago_saldo'])); ?>
                                        </div>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <?php if (!$cot['reserva_pagada']): ?>
                                    <div class="pago-tooltip-warning">
                                        ⚠️ <strong>Pendiente:</strong> Esperando pago de reserva (30%)
                                    </div>
                                    <?php elseif (!$cot['saldo_pagado']): ?>
                                    <div class="pago-tooltip-warning">
                                        ⏳ <strong>Pendiente:</strong> Pago del 70% restante
                                    </div>
                                    <?php else: ?>
                                    <div class="pago-tooltip-success">
                                        ✅ <strong>Completado:</strong> Pago total recibido
                                    </div>
                                    <?php endif; ?>
                                <?php endif; ?>
                                
                                <?php if ($cot['metodo_pago']): ?>
                                <div class="pago-tooltip-section" style="border-top: 1px solid var(--border-color); padding-top: 10px; margin-top: 10px;">
                                    <div class="pago-tooltip-item">
                                        <span class="pago-tooltip-label">💳 Método de Pago:</span>
                                        <span class="pago-tooltip-valor" style="text-transform: uppercase;">
                                            <?php 
                                            $metodos = [
                                                'paypal' => 'PayPal',
                                                'redsys' => 'Tarjeta (Redsys)',
                                                'destino' => 'En Destino'
                                            ];
                                            echo $metodos[$cot['metodo_pago']] ?? $cot['metodo_pago']; 
                                            ?>
                                        </span>
                                    </div>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </td>
                    
                    <!-- COLUMNA 6: Estado -->
                    <td>
                        <?php 
                        $estado_actual = !empty($cot['estado']) ? $cot['estado'] : 'pendiente';
                        ?>
                        <span class="badge badge-<?php echo $estado_actual; ?>">
                            <?php echo ucfirst($estado_actual); ?>
                        </span>
                    </td>
                    
                    <!-- COLUMNA 7: Creado -->
                    <td>
                        <?php echo date('d/m/Y', strtotime($cot['created_at'])); ?>
                    </td>
                    
                    <!-- COLUMNA 8: Acciones -->
                    <td>
                        <div class="actions">
                            <a href="ver_cotizacion.php?id=<?php echo $cot['id']; ?>" 
                               class="btn-action btn-ver" 
                               title="Ver detalles">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="generar_pdf_cotizacion.php?id=<?php echo $cot['id']; ?>" 
                               class="btn-action btn-pdf" 
                               title="Descargar PDF">
                                <i class="fas fa-file-pdf"></i>
                            </a>
                             <a href="generar_pdf_factura.php?id=<?php echo $cot['id']; ?>" 
                               class="btn-action btn-pdf" 
                               title="Generar Factura">
                                <i class="fas fa-file-pdf"></i>
                            </a>
                            <button class="btn-action btn-editar" 
                                    onclick="window.location.href='editar_cotizacion.php?id=<?php echo $cot['id']; ?>'"
                                    title="Editar">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn-action btn-eliminar" 
                                    onclick="confirmarEliminar(<?php echo $cot['id']; ?>)" 
                                    title="Eliminar">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php else: ?>
        <div class="empty-state">
            <div class="empty-state-icon">📦</div>
            <h3>No hay cotizaciones registradas</h3>
            <p style="margin: 15px 0;">Crea tu primera cotización para comenzar</p>
            <a href="paso1_mudanza.php" class="btn btn-primary">
                <i class="fas fa-plus"></i> Nueva Cotización
            </a>
        </div>
        <?php endif; ?>
    </div>
    
    <!-- Acciones rápidas -->
    <div class="quick-actions">
        <a href="calendario.php" class="btn btn-secondary">
            <i class="fas fa-calendar"></i> Ver Calendario
        </a>
        <a href="dashboard.php" class="btn btn-secondary">
            <i class="fas fa-home"></i> Dashboard
        </a>
    </div>
</div>

<script>
    // Filtro de búsqueda
    document.getElementById('filtro_buscar').addEventListener('input', filtrarTabla);
    document.getElementById('filtro_estado').addEventListener('change', filtrarTabla);
    document.getElementById('filtro_fecha').addEventListener('change', filtrarTabla);
    
    function filtrarTabla() {
        var buscar = document.getElementById('filtro_buscar').value.toLowerCase();
        var estado = document.getElementById('filtro_estado').value.toLowerCase();
        var fecha = document.getElementById('filtro_fecha').value;
        
        var filas = document.querySelectorAll('tbody tr');
        
        filas.forEach(function(fila) {
            var texto = fila.textContent.toLowerCase();
            var estadoFila = fila.querySelector('.badge') ? 
                           fila.querySelector('.badge').textContent.toLowerCase() : '';
            
            var cumpleBuscar = texto.indexOf(buscar) > -1;
            var cumpleEstado = estado === '' || estadoFila.indexOf(estado) > -1;
            
            if (cumpleBuscar && cumpleEstado) {
                fila.style.display = '';
            } else {
                fila.style.display = 'none';
            }
        });
    }
    
    function confirmarEliminar(id) {
        if (confirm('¿Está seguro de que desea eliminar esta cotización?\n\nEsta acción no se puede deshacer.')) {
            window.location.href = 'eliminar_cotizacion.php?id=' + id;
        }
    }
    
    // Si viene con fecha del calendario, aplicar filtro automáticamente
    <?php if ($filtro_fecha): ?>
    document.getElementById('filtro_fecha').value = '<?php echo $filtro_fecha; ?>';
    filtrarTabla();
    <?php endif; ?>
</script>

<?php include 'footer.php'; ?>