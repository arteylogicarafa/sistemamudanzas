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

// Total de cotizaciones pendientes
$sql_pendientes = "SELECT COUNT(*) as total FROM cotizaciones WHERE estado = 'pendiente'";
$result_pendientes = $conn->query($sql_pendientes);
$total_pendientes = $result_pendientes ? $result_pendientes->fetch_assoc()['total'] : 0;

// Ingresos del mes (suma de subtotales de cotizaciones confirmadas)
$sql_ingresos = "SELECT COALESCE(SUM(subtotal), 0) as ingresos 
                 FROM cotizaciones 
                 WHERE estado IN ('confirmada', 'completada') 
                 AND MONTH(created_at) = MONTH(CURRENT_DATE()) 
                 AND YEAR(created_at) = YEAR(CURRENT_DATE())";
$result_ingresos = $conn->query($sql_ingresos);
$total_ingresos = $result_ingresos ? $result_ingresos->fetch_assoc()['ingresos'] : 0;

// Datos para la gráfica - Ingresos de los últimos 6 meses
$meses_labels = [];
$ingresos_data = [];
for ($i = 5; $i >= 0; $i--) {
    $fecha = date('Y-m-01', strtotime("-$i months"));
    $mes_nombre = strftime('%b', strtotime($fecha));
    $meses_labels[] = ucfirst($mes_nombre);
    
    $sql_mes = "SELECT COALESCE(SUM(subtotal), 0) as total 
                FROM cotizaciones 
                WHERE estado IN ('confirmada', 'completada')
                AND DATE_FORMAT(created_at, '%Y-%m') = '" . date('Y-m', strtotime($fecha)) . "'";
    $result_mes = $conn->query($sql_mes);
    $ingresos_data[] = $result_mes ? floatval($result_mes->fetch_assoc()['total']) : 0;
}

// Cotizaciones recientes
$sql_recientes = "SELECT c.*, cl.nombre, cl.apellidos, cl.email 
                  FROM cotizaciones c
                  LEFT JOIN clientes cl ON c.cliente_id = cl.id
                  ORDER BY c.created_at DESC
                  LIMIT 5";
$result_recientes = $conn->query($sql_recientes);
$cotizaciones_recientes = [];
if ($result_recientes && $result_recientes->num_rows > 0) {
    while ($row = $result_recientes->fetch_assoc()) {
        $cotizaciones_recientes[] = $row;
    }
}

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
    
    /* Dashboard Grid */
    .dashboard-grid {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 20px;
        margin-bottom: 30px;
    }
    
    .dashboard-card {
        background: var(--white);
        border-radius: 15px;
        box-shadow: var(--shadow);
        overflow: hidden;
    }
    
    .card-header {
        padding: 20px 25px;
        border-bottom: 1px solid var(--border-color);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .card-header h3 {
        font-size: 18px;
        font-weight: 600;
        color: var(--text-dark);
    }
    
    .card-select {
        padding: 8px 12px;
        border: 2px solid var(--border-color);
        border-radius: 8px;
        font-size: 13px;
        color: var(--text-dark);
        cursor: pointer;
        transition: all 0.3s;
    }
    
    .card-select:focus {
        outline: none;
        border-color: var(--primary-color);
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
    
    /* Activity List */
    .activity-list {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }
    
    .activity-item {
        display: flex;
        gap: 15px;
        padding-bottom: 20px;
        border-bottom: 1px solid var(--border-color);
    }
    
    .activity-item:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }
    
    .activity-icon {
        width: 45px;
        height: 45px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--white);
        font-size: 18px;
        flex-shrink: 0;
    }
    
    .activity-icon.red { background: var(--primary-color); }
    .activity-icon.blue { background: #3498db; }
    .activity-icon.green { background: #27ae60; }
    .activity-icon.orange { background: #f39c12; }
    
    .activity-details {
        flex: 1;
    }
    
    .activity-title {
        font-size: 14px;
        font-weight: 600;
        color: var(--text-dark);
        margin-bottom: 3px;
    }
    
    .activity-subtitle {
        font-size: 13px;
        color: var(--text-light);
        margin-bottom: 5px;
    }
    
    .activity-time {
        font-size: 12px;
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
        background: var(--bg-color);
    }
    
    .data-table th {
        padding: 15px;
        text-align: left;
        font-size: 13px;
        font-weight: 600;
        color: var(--text-dark);
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .data-table td {
        padding: 15px;
        border-bottom: 1px solid var(--border-color);
        font-size: 14px;
    }
    
    .data-table tbody tr {
        transition: all 0.3s;
    }
    
    .data-table tbody tr:hover {
        background: var(--bg-color);
    }
    
    .client-info {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    
    .client-avatar {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--white);
        font-weight: bold;
        font-size: 14px;
        flex-shrink: 0;
    }
    
    .client-name {
        font-weight: 600;
        color: var(--text-dark);
        margin-bottom: 2px;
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
        text-transform: uppercase;
    }
    
    .badge-success {
        background: rgba(39, 174, 96, 0.1);
        color: #27ae60;
    }
    
    .badge-confirmada {
        background: rgba(39, 174, 96, 0.1);
        color: #27ae60;
    }
    
    .badge-warning {
        background: rgba(243, 156, 18, 0.1);
        color: #f39c12;
    }
    
    .badge-pendiente {
        background: rgba(243, 156, 18, 0.1);
        color: #f39c12;
    }
    
    .badge-danger {
        background: rgba(231, 76, 60, 0.1);
        color: #e74c3c;
    }
    
    .badge-cancelada {
        background: rgba(231, 76, 60, 0.1);
        color: #e74c3c;
    }
    
    .badge-borrador {
        background: rgba(149, 165, 166, 0.1);
        color: #95a5a6;
    }
    
    .badge-completada {
        background: rgba(52, 152, 219, 0.1);
        color: #3498db;
    }
    
    .action-buttons {
        display: flex;
        gap: 8px;
    }
    
    .btn-icon {
        width: 35px;
        height: 35px;
        border: none;
        background: var(--bg-color);
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        color: var(--text-dark);
        transition: all 0.3s;
    }
    
    .btn-icon:hover {
        background: var(--primary-color);
        color: var(--white);
        transform: translateY(-2px);
    }
    
    .empty-state {
        text-align: center;
        padding: 40px 20px;
        color: var(--text-light);
    }
    
    .empty-state i {
        font-size: 48px;
        margin-bottom: 15px;
        opacity: 0.3;
    }
    
    @media (max-width: 1024px) {
        .dashboard-grid {
            grid-template-columns: 1fr;
        }
    }
    
    @media (max-width: 768px) {
        .main-content {
            margin-left: 0;
            padding: 20px 15px;
        }
        
        .content-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 15px;
        }
        
        .stats-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="main-content" id="main-content">
    <div class="content-header">
        <div>
            <h1 class="page-title">Dashboard</h1>
            <p class="page-subtitle">Bienvenido de nuevo, <?php echo htmlspecialchars($_SESSION['usuario_nombre']); ?>!</p>
        </div>
        <a href="paso1_mudanza.php" class="btn-primary">
            <i class="fas fa-plus"></i>
            Nueva Cotización
        </a>
    </div>
    
    <!-- Tarjetas de Estadísticas -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon red">
                <i class="fas fa-file-invoice"></i>
            </div>
            <div class="stat-details">
                <span class="stat-value"><?php echo number_format($total_cotizaciones); ?></span>
                <span class="stat-label">Cotizaciones este mes</span>
                <span class="stat-change positive">
                    <i class="fas fa-calendar-alt"></i> <?php echo date('F Y'); ?>
                </span>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon blue">
                <i class="fas fa-users"></i>
            </div>
            <div class="stat-details">
                <span class="stat-value"><?php echo number_format($total_clientes); ?></span>
                <span class="stat-label">Clientes Totales</span>
                <span class="stat-change positive">
                    <i class="fas fa-user-plus"></i> Base de datos
                </span>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon orange">
                <i class="fas fa-clock"></i>
            </div>
            <div class="stat-details">
                <span class="stat-value"><?php echo number_format($total_pendientes); ?></span>
                <span class="stat-label">Pendientes</span>
                <span class="stat-change <?php echo $total_pendientes > 0 ? 'negative' : 'positive'; ?>">
                    <i class="fas fa-<?php echo $total_pendientes > 0 ? 'exclamation-circle' : 'check-circle'; ?>"></i> 
                    <?php echo $total_pendientes > 0 ? 'Requieren atención' : 'Todo al día'; ?>
                </span>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon green">
                <i class="fas fa-euro-sign"></i>
            </div>
            <div class="stat-details">
                <span class="stat-value"><?php echo number_format($total_ingresos, 2); ?>€</span>
                <span class="stat-label">Ingresos del Mes</span>
                <span class="stat-change positive">
                    <i class="fas fa-arrow-up"></i> Confirmadas y completadas
                </span>
            </div>
        </div>
    </div>
    
    <!-- Gráficas y Contenido Principal -->
    <div class="dashboard-grid">
        <!-- Gráfica de Ventas -->
        <div class="dashboard-card chart-card">
            <div class="card-header">
                <h3>Ingresos Mensuales (Últimos 6 meses)</h3>
            </div>
            <div class="card-body">
                <canvas id="salesChart" height="300"></canvas>
            </div>
        </div>
        
        <!-- Actividad Reciente -->
        <div class="dashboard-card">
            <div class="card-header">
                <h3>Resumen Rápido</h3>
            </div>
            <div class="card-body">
                <div class="activity-list">
                    <div class="activity-item">
                        <div class="activity-icon blue">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="activity-details">
                            <p class="activity-title">Clientes Registrados</p>
                            <p class="activity-subtitle"><?php echo $total_clientes; ?> clientes en total</p>
                        </div>
                    </div>
                    
                    <div class="activity-item">
                        <div class="activity-icon red">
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
                            <th>Subtotal</th>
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
                                        <div class="client-email"><?php echo htmlspecialchars($cot['email']); ?></div>
                                    </div>
                                </div>
                                <?php else: ?>
                                <span class="text-muted">Sin cliente asignado</span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo htmlspecialchars($cot['recogida_localidad'] . ' → ' . $cot['entrega_localidad']); ?></td>
                            <td><?php echo $cot['fecha_mudanza'] ? date('d/m/Y', strtotime($cot['fecha_mudanza'])) : 'Sin fecha'; ?></td>
                            <td><strong><?php echo number_format($cot['subtotal'], 2); ?>€</strong></td>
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