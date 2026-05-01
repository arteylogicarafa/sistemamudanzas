<?php
// dashboard.php
session_start();
require_once 'db.php';

// Verificar si está logueado
if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}

$page_title = "Dashboard";

// Obtener estadísticas
$conn = getConnection();

// Total de cotizaciones del mes actual
$sql_cotizaciones = "SELECT COUNT(*) as total FROM cotizaciones WHERE MONTH(created_at) = MONTH(CURRENT_DATE()) AND YEAR(created_at) = YEAR(CURRENT_DATE())";
$result_cotizaciones = $conn->query($sql_cotizaciones);
$total_cotizaciones = $result_cotizaciones ? $result_cotizaciones->fetch_assoc()['total'] : 0;

// Total de clientes
$sql_clientes = "SELECT COUNT(*) as total FROM clientes";
$result_clientes = $conn->query($sql_clientes);
$total_clientes = $result_clientes ? $result_clientes->fetch_assoc()['total'] : 0;

// Total de mudanzas CONFIRMADAS (las que realmente se van a realizar)
$sql_confirmadas = "SELECT COUNT(*) as total FROM cotizaciones WHERE estado IN ('confirmada', 'completada')";
$result_confirmadas = $conn->query($sql_confirmadas);
$total_confirmadas = $result_confirmadas ? $result_confirmadas->fetch_assoc()['total'] : 0;

// Ingresos del mes (suma de subtotales de cotizaciones confirmadas)
$sql_ingresos = "SELECT COALESCE(SUM(subtotal), 0) as ingresos 
                 FROM cotizaciones 
                 WHERE estado IN ('confirmada', 'completada') 
                 AND MONTH(created_at) = MONTH(CURRENT_DATE()) 
                 AND YEAR(created_at) = YEAR(CURRENT_DATE())";
$result_ingresos = $conn->query($sql_ingresos);
$total_ingresos = $result_ingresos ? $result_ingresos->fetch_assoc()['ingresos'] : 0;

// NUEVAS MÉTRICAS ÚTILES

// Tasa de conversión (cotizaciones confirmadas vs totales)
$sql_conversion = "SELECT 
    COUNT(*) as total,
    SUM(CASE WHEN estado IN ('confirmada', 'completada') THEN 1 ELSE 0 END) as confirmadas
FROM cotizaciones 
WHERE MONTH(created_at) = MONTH(CURRENT_DATE()) 
AND YEAR(created_at) = YEAR(CURRENT_DATE())";
$result_conversion = $conn->query($sql_conversion);
$datos_conversion = $result_conversion->fetch_assoc();
$tasa_conversion = $datos_conversion['total'] > 0 ? 
    round(($datos_conversion['confirmadas'] / $datos_conversion['total']) * 100, 1) : 0;

// Próximas mudanzas (próximos 7 días)
$sql_proximas = "SELECT COUNT(*) as total 
FROM cotizaciones 
WHERE estado IN ('confirmada', 'completada')
AND fecha_mudanza BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY)";
$result_proximas = $conn->query($sql_proximas);
$proximas_mudanzas = $result_proximas ? $result_proximas->fetch_assoc()['total'] : 0;

// Datos para la gráfica - Totales de cotizaciones confirmadas de los últimos 6 meses
$meses_labels = [];
$ingresos_data = [];
$cotizaciones_data = [];
for ($i = 5; $i >= 0; $i--) {
    $fecha = date('Y-m-01', strtotime("-$i months"));
    $mes_nombre = strftime('%b', strtotime($fecha));
    $meses_labels[] = ucfirst($mes_nombre);
    
    // Totales de cotizaciones confirmadas
    $sql_mes = "SELECT 
        COALESCE(SUM(subtotal), 0) as total,
        COUNT(*) as cantidad
    FROM cotizaciones 
    WHERE estado IN ('confirmada', 'completada')
    AND DATE_FORMAT(created_at, '%Y-%m') = '" . date('Y-m', strtotime($fecha)) . "'";
    $result_mes = $conn->query($sql_mes);
    $datos_mes = $result_mes->fetch_assoc();
    $ingresos_data[] = floatval($datos_mes['total']);
    $cotizaciones_data[] = intval($datos_mes['cantidad']);
}

// Cotizaciones recientes con más información
$sql_recientes = "SELECT c.*, cl.nombre, cl.apellidos, cl.email, cl.telefono
                  FROM cotizaciones c
                  LEFT JOIN clientes cl ON c.cliente_id = cl.id
                  ORDER BY c.created_at DESC
                  LIMIT 10";
$result_recientes = $conn->query($sql_recientes);
$cotizaciones_recientes = [];
if ($result_recientes && $result_recientes->num_rows > 0) {
    while ($row = $result_recientes->fetch_assoc()) {
        $cotizaciones_recientes[] = $row;
    }
}

// Top rutas más solicitadas con origen y destino (provincias)
$sql_rutas = "SELECT 
    recogida_provincia as origen,
    entrega_provincia as destino,
    COUNT(*) as veces,
    AVG(subtotal) as promedio
FROM cotizaciones 
WHERE MONTH(created_at) >= MONTH(CURRENT_DATE()) - 2
GROUP BY recogida_provincia, entrega_provincia
ORDER BY veces DESC
LIMIT 5";
$result_rutas = $conn->query($sql_rutas);
$rutas_populares = [];
if ($result_rutas && $result_rutas->num_rows > 0) {
    while ($row = $result_rutas->fetch_assoc()) {
        $rutas_populares[] = $row;
    }
}

// ========================================
// LEADS - Personas que llegaron hasta paso_datos
// ========================================
$sql_leads = "SELECT 
    id,
    nombre,
    apellidos,
    email,
    telefono,
    telefono_alternativo,
    origen_localidad,
    origen_codigo_postal,
    destino_localidad,
    destino_codigo_postal,
    fecha_mudanza,
    fecha_registro,
    completado
FROM leads_contacto
WHERE completado = 0
ORDER BY fecha_registro DESC
LIMIT 20";
$result_leads = $conn->query($sql_leads);
$leads_pendientes = [];
if ($result_leads && $result_leads->num_rows > 0) {
    while ($row = $result_leads->fetch_assoc()) {
        $leads_pendientes[] = $row;
    }
}

// Contar total de leads no completados
$sql_count_leads = "SELECT COUNT(*) as total FROM leads_contacto WHERE completado = 0";
$result_count_leads = $conn->query($sql_count_leads);
$total_leads_pendientes = $result_count_leads ? $result_count_leads->fetch_assoc()['total'] : 0;

$conn->close();

// Incluir header y sidebar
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
    
    .btn-primary {
        padding: 12px 24px;
        background: var(--primary-color);
        color: var(--white);
        border: none;
        border-radius: 10px;
        font-weight: 600;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s;
        box-shadow: 0 4px 15px rgba(233, 40, 40, 0.2);
        text-decoration: none;
    }
    
    .btn-primary:hover {
        background: var(--primary-dark);
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(233, 40, 40, 0.3);
    }
    
    /* Stats Grid */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }
    
    .stat-card {
        background: var(--white);
        padding: 25px;
        border-radius: 15px;
        box-shadow: var(--shadow);
        display: flex;
        gap: 20px;
        align-items: center;
        transition: all 0.3s;
    }
    
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-lg);
    }
    
    .stat-icon {
        width: 60px;
        height: 60px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        color: var(--white);
        flex-shrink: 0;
    }
    
    .stat-icon.red {
        background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
    }
    
    .stat-icon.blue {
        background: linear-gradient(135deg, #3498db, #5dade2);
    }
    
    .stat-icon.orange {
        background: linear-gradient(135deg, #f39c12, #f8b739);
    }
    
    .stat-icon.green {
        background: linear-gradient(135deg, #27ae60, #2ecc71);
    }
    
    .stat-icon.purple {
        background: linear-gradient(135deg, #9b59b6, #c39bd3);
    }
    
    .stat-icon.teal {
        background: linear-gradient(135deg, #16a085, #1abc9c);
    }
    
    .stat-details {
        display: flex;
        flex-direction: column;
    }
    
    .stat-value {
        font-size: 28px;
        font-weight: 700;
        color: var(--text-dark);
        line-height: 1;
        margin-bottom: 5px;
    }
    
    .stat-label {
        font-size: 14px;
        color: var(--text-light);
        margin-bottom: 8px;
    }
    
    .stat-change {
        font-size: 12px;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 4px;
    }
    
    .stat-change.positive {
        color: #27ae60;
    }
    
    .stat-change.negative {
        color: #e74c3c;
    }
    
    .stat-change.neutral {
        color: #95a5a6;
    }
    
    /* Dashboard Cards */
    .dashboard-grid {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 20px;
        margin-bottom: 30px;
    }
    
    @media (max-width: 1200px) {
        .dashboard-grid {
            grid-template-columns: 1fr;
        }
    }
    
    .dashboard-card {
        background: var(--white);
        border-radius: 15px;
        box-shadow: var(--shadow);
        overflow: hidden;
    }
    
    .card-header {
        padding: 20px 25px;
        border-bottom: 1px solid #f0f0f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .card-header h3 {
        font-size: 18px;
        font-weight: 600;
        color: var(--text-dark);
        margin: 0;
    }
    
    .card-link {
        color: var(--primary-color);
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
        transition: all 0.3s;
    }
    
    .card-link:hover {
        color: var(--primary-dark);
    }
    
    .card-body {
        padding: 25px;
    }
    
    /* Chart */
    .chart-container {
        position: relative;
        height: 300px;
    }
    
    /* Activity Feed */
    .activity-feed {
        display: flex;
        flex-direction: column;
        gap: 15px;
    }
    
    .activity-item {
        display: flex;
        gap: 15px;
        align-items: start;
        padding: 15px;
        background: #f8f9fa;
        border-radius: 10px;
        transition: all 0.3s;
    }
    
    .activity-item:hover {
        background: #f0f1f3;
    }
    
    .activity-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        color: var(--white);
        flex-shrink: 0;
    }
    
    .activity-details {
        flex: 1;
    }
    
    .activity-title {
        font-weight: 600;
        color: var(--text-dark);
        margin-bottom: 4px;
    }
    
    .activity-subtitle {
        font-size: 13px;
        color: var(--text-light);
    }
    
    /* Table */
    .table-responsive {
        overflow-x: auto;
    }
    
    .data-table {
        width: 100%;
        border-collapse: collapse;
    }
    
    .data-table thead {
        background: #f8f9fa;
    }
    
    .data-table th {
        padding: 12px 15px;
        text-align: left;
        font-weight: 600;
        color: var(--text-dark);
        font-size: 13px;
        white-space: nowrap;
    }
    
    .data-table td {
        padding: 15px;
        border-bottom: 1px solid #f0f0f0;
        font-size: 14px;
        color: var(--text-dark);
    }
    
    .data-table tr:hover {
        background: #f8f9fa;
    }
    
    .client-info {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    
    .client-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: var(--primary-color);
        color: var(--white);
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        font-size: 14px;
    }
    
    .client-name {
        font-weight: 600;
        color: var(--text-dark);
    }
    
    .client-email {
        font-size: 12px;
        color: var(--text-light);
    }
    
    .badge {
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        display: inline-block;
    }
    
    .badge-borrador {
        background: #ecf0f1;
        color: #7f8c8d;
    }
    
    .badge-pendiente {
        background: #fff3cd;
        color: #856404;
    }
    
    .badge-confirmada {
        background: #d1ecf1;
        color: #0c5460;
    }
    
    .badge-completada {
        background: #d4edda;
        color: #155724;
    }
    
    .badge-cancelada {
        background: #f8d7da;
        color: #721c24;
    }
    
    .badge-confirmado {
        background: #d1ecf1;
        color: #0c5460;
    }
    
    .action-buttons {
        display: flex;
        gap: 8px;
    }
    
    .btn-icon {
        width: 32px;
        height: 32px;
        border-radius: 6px;
        border: none;
        background: #f8f9fa;
        color: var(--text-dark);
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s;
    }
    
    .btn-icon:hover {
        background: var(--primary-color);
        color: var(--white);
    }
    
    .empty-state {
        text-align: center;
        padding: 40px 20px;
        color: var(--text-light);
    }
    
    .empty-state i {
        font-size: 48px;
        margin-bottom: 15px;
        opacity: 0.5;
    }
    
    .empty-state p {
        margin-bottom: 0;
    }
    
    .text-muted {
        color: var(--text-light);
    }
    
    /* Rutas Populares */
    .route-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px 0;
        border-bottom: 1px solid #f0f0f0;
    }
    
    .route-item:last-child {
        border-bottom: none;
    }
    
    .route-name {
        font-weight: 600;
        color: var(--text-dark);
        font-size: 14px;
    }
    
    .route-stats {
        display: flex;
        gap: 15px;
        font-size: 13px;
    }
    
    .route-count {
        color: var(--primary-color);
        font-weight: 600;
    }
    
    .route-avg {
        color: var(--text-light);
    }
</style>

<div class="main-content">
    <!-- Header -->
    <div class="content-header">
        <div>
            <h1 class="page-title">Dashboard</h1>
            <p class="page-subtitle">Bienvenido de nuevo, aquí está el resumen de tu negocio</p>
        </div>
        <a href="paso1_mudanza.php" class="btn-primary">
            <i class="fas fa-plus"></i>
            Nueva Cotización
        </a>
    </div>
    
    <!-- Stats Cards -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon red">
                <i class="fas fa-euro-sign"></i>
            </div>
            <div class="stat-details">
                <div class="stat-value"><?php echo number_format($total_ingresos, 2); ?>€</div>
                <div class="stat-label">Ingresos del Mes</div>
                <div class="stat-change positive">
                    <i class="fas fa-chart-line"></i>
                    Cotizaciones confirmadas
                </div>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon blue">
                <i class="fas fa-file-invoice"></i>
            </div>
            <div class="stat-details">
                <div class="stat-value"><?php echo $total_cotizaciones; ?></div>
                <div class="stat-label">Cotizaciones del Mes</div>
                <div class="stat-change <?php echo $tasa_conversion >= 50 ? 'positive' : ($tasa_conversion >= 30 ? 'neutral' : 'negative'); ?>">
                    <i class="fas fa-percentage"></i>
                    <?php echo $tasa_conversion; ?>% tasa de conversión
                </div>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon green">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="stat-details">
                <div class="stat-value"><?php echo $total_confirmadas; ?></div>
                <div class="stat-label">Mudanzas Confirmadas</div>
                <div class="stat-change positive">
                    <i class="fas fa-calendar-check"></i>
                    <?php echo $proximas_mudanzas; ?> próximos 7 días
                </div>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon teal">
                <i class="fas fa-users"></i>
            </div>
            <div class="stat-details">
                <div class="stat-value"><?php echo $total_clientes; ?></div>
                <div class="stat-label">Clientes Totales</div>
                <div class="stat-change positive">
                    <i class="fas fa-user-plus"></i>
                    Base de datos
                </div>
            </div>
        </div>
    </div>
    
    <!-- Dashboard Grid -->
    <div class="dashboard-grid">
        <!-- Gráfica de Ingresos -->
        <div class="dashboard-card">
            <div class="card-header">
                <h3>Ingresos de los Últimos 6 Meses</h3>
                <span class="card-link">Cotizaciones confirmadas</span>
            </div>
            <div class="card-body">
                <div class="chart-container">
                    <canvas id="salesChart"></canvas>
                </div>
            </div>
        </div>
        
        <!-- Rutas Más Populares -->
        <div class="dashboard-card">
            <div class="card-header">
                <h3>Rutas Más Solicitadas</h3>
                <span class="card-link">Últimos 3 meses</span>
            </div>
            <div class="card-body">
                <?php if (count($rutas_populares) > 0): ?>
                <div class="activity-feed">
                    <?php foreach ($rutas_populares as $ruta): ?>
                    <div class="route-item">
                        <div class="route-name">
                            <div style="display: flex; flex-direction: column; gap: 4px;">
                                <div style="display: flex; align-items: center; gap: 8px;">
                                    <i class="fas fa-circle" style="color: #27ae60; font-size: 8px;"></i>
                                    <strong>Origen:</strong> <?php echo htmlspecialchars($ruta['origen']); ?>
                                </div>
                                <div style="display: flex; align-items: center; gap: 8px;">
                                    <i class="fas fa-map-marker-alt" style="color: var(--primary-color); font-size: 10px;"></i>
                                    <strong>Destino:</strong> <?php echo htmlspecialchars($ruta['destino']); ?>
                                </div>
                            </div>
                        </div>
                        <div class="route-stats">
                            <span class="route-count">
                                <i class="fas fa-sync-alt"></i>
                                <?php echo $ruta['veces']; ?>x
                            </span>
                            <span class="route-avg">
                                ~<?php echo number_format($ruta['promedio'], 0); ?>€
                            </span>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-route"></i>
                    <p>No hay datos de rutas aún</p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- Actividad Reciente -->
    <div class="dashboard-card">
        <div class="card-header">
            <h3>Resumen de Estados</h3>
        </div>
        <div class="card-body">
            <div class="activity-feed">
                <div class="activity-item">
                    <div class="activity-icon blue">
                        <i class="fas fa-file-alt"></i>
                    </div>
                    <div class="activity-details">
                        <p class="activity-title">Cotizaciones Totales</p>
                        <p class="activity-subtitle"><?php 
                            $conn_temp = getConnection();
                            $result_total = $conn_temp->query("SELECT COUNT(*) as total FROM cotizaciones");
                            echo $result_total->fetch_assoc()['total'];
                            $conn_temp->close();
                        ?> cotizaciones creadas</p>
                    </div>
                </div>
                
                <div class="activity-item">
                    <div class="activity-icon green">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="activity-details">
                        <p class="activity-title">Completadas</p>
                        <p class="activity-subtitle"><?php 
                            $conn_temp = getConnection();
                            $result_comp = $conn_temp->query("SELECT COUNT(*) as total FROM cotizaciones WHERE estado = 'completada'");
                            echo $result_comp->fetch_assoc()['total'];
                            $conn_temp->close();
                        ?> mudanzas finalizadas</p>
                    </div>
                </div>
                
                <div class="activity-item">
                    <div class="activity-icon orange">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <div class="activity-details">
                        <p class="activity-title">Confirmadas</p>
                        <p class="activity-subtitle"><?php 
                            $conn_temp = getConnection();
                            $result_conf = $conn_temp->query("SELECT COUNT(*) as total FROM cotizaciones WHERE estado = 'confirmada'");
                            echo $result_conf->fetch_assoc()['total'];
                            $conn_temp->close();
                        ?> mudanzas programadas</p>
                    </div>
                </div>
                
                <div class="activity-item">
                    <div class="activity-icon red">
                        <i class="fas fa-exclamation-circle"></i>
                    </div>
                    <div class="activity-details">
                        <p class="activity-title">Pendientes</p>
                        <p class="activity-subtitle"><?php 
                            $conn_temp = getConnection();
                            $result_pend = $conn_temp->query("SELECT COUNT(*) as total FROM cotizaciones WHERE estado = 'pendiente'");
                            echo $result_pend->fetch_assoc()['total'];
                            $conn_temp->close();
                        ?> esperando respuesta</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Tabla de Cotizaciones Recientes -->
    <div class="dashboard-card">
        <div class="card-header">
            <h3>Cotizaciones Recientes</h3>
            <a href="lista_cotizaciones.php" class="card-link">Ver todas</a>
        </div>
        <div class="card-body">
            <?php if (count($cotizaciones_recientes) > 0): ?>
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Referencia</th>
                            <th>Cliente</th>
                            <th>Origen → Destino</th>
                            <th>Fecha Mudanza</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($cotizaciones_recientes as $cot): 
                            $iniciales = '';
                            if ($cot['nombre']) {
                                $iniciales = strtoupper(substr($cot['nombre'], 0, 1));
                                if ($cot['apellidos']) {
                                    $iniciales .= strtoupper(substr($cot['apellidos'], 0, 1));
                                }
                            } else {
                                $iniciales = '?';
                            }
                        ?>
                        <tr>
                            <td><strong>#<?php echo htmlspecialchars($cot['referencia']); ?></strong></td>
                            <td>
                                <?php if ($cot['nombre']): ?>
                                <div class="client-info">
                                    <div class="client-avatar"><?php echo $iniciales; ?></div>
                                    <div>
                                        <div class="client-name">
                                            <?php echo htmlspecialchars($cot['nombre'] . ' ' . $cot['apellidos']); ?>
                                        </div>
                                        <div class="client-email"><?php echo htmlspecialchars($cot['telefono'] ?: $cot['email']); ?></div>
                                    </div>
                                </div>
                                <?php else: ?>
                                <span class="text-muted">Sin cliente</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div style="display: flex; flex-direction: column; gap: 2px; font-size: 13px;">
                                    <div>
                                        <i class="fas fa-circle" style="color: #27ae60; font-size: 6px; margin-right: 6px;"></i>
                                        <?php echo htmlspecialchars($cot['recogida_provincia']); ?>
                                    </div>
                                    <div>
                                        <i class="fas fa-map-marker-alt" style="color: var(--primary-color); font-size: 8px; margin-right: 6px;"></i>
                                        <?php echo htmlspecialchars($cot['entrega_provincia']); ?>
                                    </div>
                                </div>
                            </td>
                            <td><?php echo $cot['fecha_mudanza'] && $cot['fecha_mudanza'] != '0000-00-00' ? date('d/m/Y', strtotime($cot['fecha_mudanza'])) : '<span class="text-muted">Sin fecha</span>'; ?></td>
                            <td><span class="badge badge-<?php echo $cot['estado']; ?>"><?php echo ucfirst($cot['estado']); ?></span></td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn-icon" title="Ver" onclick="window.location.href='ver_cotizacion.php?id=<?php echo $cot['id']; ?>'">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="btn-icon" title="Editar" onclick="window.location.href='editar_cotizacion.php?id=<?php echo $cot['id']; ?>'">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn-icon" title="PDF" onclick="window.location.href='generar_pdf.php?id=<?php echo $cot['id']; ?>'">
                                        <i class="fas fa-file-pdf"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-inbox"></i>
                <p>No hay cotizaciones registradas aún</p>
                <a href="paso1_mudanza.php" class="btn-primary" style="margin: 20px auto; width: fit-content;">
                    <i class="fas fa-plus"></i>
                    Crear primera cotización
                </a>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Tabla de Leads Pendientes -->
<div class="dashboard-card" style="margin-top: 30px;">
    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
        <div>
            <h3 style="margin: 0; color: #2c3e50; font-size: 20px; display: flex; align-items: center; gap: 10px;">
                <i class="fas fa-user-clock" style="color: #f39c12;"></i>
                Leads Pendientes
            </h3>
            <p style="margin: 5px 0 0 0; color: #7f8c8d; font-size: 14px;">
                Personas que completaron datos de contacto pero no finalizaron
            </p>
        </div>
        <div style="background: linear-gradient(135deg, #f39c12, #e67e22); color: white; padding: 10px 20px; border-radius: 20px; font-weight: 600;">
            <?php echo $total_leads_pendientes; ?> pendientes
        </div>
    </div>
    <div class="card-body">
        <?php if (empty($leads_pendientes)): ?>
            <div class="empty-state">
                <i class="fas fa-inbox"></i>
                <p>No hay leads pendientes en este momento</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th style="min-width: 180px;">Cliente</th>
                            <th style="min-width: 200px;">Contacto</th>
                            <th style="min-width: 150px;">Origen</th>
                            <th style="min-width: 150px;">Destino</th>
                            <th style="min-width: 120px;">Fecha Mudanza</th>
                            <th style="min-width: 150px;">Registrado</th>
                            <th style="min-width: 100px; text-align: center;">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($leads_pendientes as $lead): ?>
                        <tr>
                            <td>
                                <div class="client-info">
                                    <div class="client-avatar" style="background: linear-gradient(135deg, #3498db, #2980b9);">
                                        <?php echo strtoupper(substr($lead['nombre'], 0, 1)); ?>
                                    </div>
                                    <div>
                                        <div class="client-name">
                                            <?php echo htmlspecialchars($lead['nombre'] . ' ' . $lead['apellidos']); ?>
                                        </div>
                                        <div class="client-email" style="font-size: 12px;">
                                            ID: #<?php echo $lead['id']; ?>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div style="font-size: 13px;">
                                    <div style="margin-bottom: 4px;">
                                        <i class="fas fa-envelope" style="color: #3498db; width: 16px;"></i>
                                        <a href="mailto:<?php echo htmlspecialchars($lead['email']); ?>" style="color: #3498db; text-decoration: none;">
                                            <?php echo htmlspecialchars($lead['email']); ?>
                                        </a>
                                    </div>
                                    <div>
                                        <i class="fas fa-phone" style="color: #27ae60; width: 16px;"></i>
                                        <a href="tel:<?php echo htmlspecialchars($lead['telefono']); ?>" style="color: #27ae60; text-decoration: none;">
                                            <?php echo htmlspecialchars($lead['telefono']); ?>
                                        </a>
                                    </div>
                                    <?php if (!empty($lead['telefono_alternativo'])): ?>
                                    <div style="margin-top: 2px;">
                                        <i class="fas fa-phone-alt" style="color: #95a5a6; width: 16px;"></i>
                                        <span style="color: #7f8c8d;"><?php echo htmlspecialchars($lead['telefono_alternativo']); ?></span>
                                    </div>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td>
                                <div style="font-size: 13px;">
                                    <div style="font-weight: 600; color: #2c3e50;">
                                        <?php echo htmlspecialchars($lead['origen_localidad']); ?>
                                    </div>
                                    <div style="color: #95a5a6; font-size: 12px;">
                                        CP: <?php echo htmlspecialchars($lead['origen_codigo_postal']); ?>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div style="font-size: 13px;">
                                    <div style="font-weight: 600; color: #2c3e50;">
                                        <?php echo htmlspecialchars($lead['destino_localidad']); ?>
                                    </div>
                                    <div style="color: #95a5a6; font-size: 12px;">
                                        CP: <?php echo htmlspecialchars($lead['destino_codigo_postal']); ?>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <?php if (!empty($lead['fecha_mudanza'])): ?>
                                    <span class="badge" style="background: #ecf0f1; color: #2c3e50; padding: 4px 12px; border-radius: 12px; font-size: 12px; font-weight: 600;">
                                        <?php echo date('d/m/Y', strtotime($lead['fecha_mudanza'])); ?>
                                    </span>
                                <?php else: ?>
                                    <span style="color: #95a5a6; font-size: 12px;">Sin fecha</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div style="font-size: 13px;">
                                    <div style="font-weight: 600; color: #2c3e50;">
                                        <?php echo date('d/m/Y', strtotime($lead['fecha_registro'])); ?>
                                    </div>
                                    <div style="color: #95a5a6; font-size: 12px;">
                                        <?php echo date('H:i', strtotime($lead['fecha_registro'])); ?>
                                    </div>
                                </div>
                            </td>
                            <td style="text-align: center;">
                                <div class="action-buttons">
                                    <a href="mailto:<?php echo htmlspecialchars($lead['email']); ?>" 
                                       class="btn-icon" 
                                       title="Enviar email"
                                       style="text-decoration: none;">
                                        <i class="fas fa-envelope"></i>
                                    </a>
                                    <a href="tel:<?php echo htmlspecialchars($lead['telefono']); ?>" 
                                       class="btn-icon" 
                                       title="Llamar"
                                       style="text-decoration: none;">
                                        <i class="fas fa-phone"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <?php if ($total_leads_pendientes > 20): ?>
            <div style="text-align: center; padding: 20px; border-top: 1px solid #ecf0f1;">
                <span style="color: #7f8c8d; font-size: 14px;">
                    Mostrando 20 de <?php echo $total_leads_pendientes; ?> leads pendientes
                </span>
            </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js"></script>
<script>
    // Gráfica de Ingresos con datos reales
    const ctx = document.getElementById('salesChart');
    if (ctx) {
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: <?php echo json_encode($meses_labels); ?>,
                datasets: [{
                    label: 'Ingresos (€)',
                    data: <?php echo json_encode($ingresos_data); ?>,
                    borderColor: '#e92828',
                    backgroundColor: 'rgba(233, 40, 40, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#e92828',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 5,
                    pointHoverRadius: 7
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: '#fff',
                        titleColor: '#2c3e50',
                        bodyColor: '#2c3e50',
                        borderColor: '#e9ecef',
                        borderWidth: 1,
                        padding: 12,
                        displayColors: false,
                        callbacks: {
                            label: function(context) {
                                return context.parsed.y.toLocaleString('es-ES', {minimumFractionDigits: 2, maximumFractionDigits: 2}) + '€';
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: '#f8f9fa',
                            drawBorder: false
                        },
                        ticks: {
                            callback: function(value) {
                                return value.toLocaleString('es-ES') + '€';
                            }
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    }
</script>

<?php include 'footer.php'; ?>