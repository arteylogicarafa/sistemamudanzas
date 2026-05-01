<?php
// reportes.php
require_once 'db.php';
session_start();

// Verificar si está logueado
if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}

$conn = getConnection();

// Obtener rango de fechas (por defecto último mes)
$fecha_inicio = isset($_GET['fecha_inicio']) ? $_GET['fecha_inicio'] : date('Y-m-01');
$fecha_fin = isset($_GET['fecha_fin']) ? $_GET['fecha_fin'] : date('Y-m-t');

// ESTADÍSTICAS GENERALES
$sql_stats = "SELECT 
                COUNT(*) as total_cotizaciones,
                SUM(CASE WHEN estado = 'pendiente' THEN 1 ELSE 0 END) as pendientes,
                SUM(CASE WHEN estado = 'confirmada' THEN 1 ELSE 0 END) as confirmadas,
                SUM(CASE WHEN estado = 'completada' THEN 1 ELSE 0 END) as completadas,
                SUM(CASE WHEN estado = 'cancelada' THEN 1 ELSE 0 END) as canceladas,
                SUM(CASE WHEN estado = 'completada' THEN total_final ELSE 0 END) as ingresos_totales
              FROM cotizaciones
              WHERE created_at BETWEEN ? AND ?";

$stmt_stats = $conn->prepare($sql_stats);
$stmt_stats->bind_param("ss", $fecha_inicio, $fecha_fin);
$stmt_stats->execute();
$result_stats = $stmt_stats->get_result();
$stats = $result_stats->fetch_assoc();
$stmt_stats->close();

// COTIZACIONES POR MES
$sql_por_mes = "SELECT 
                    DATE_FORMAT(created_at, '%Y-%m') as mes,
                    COUNT(*) as cantidad,
                    SUM(total_final) as total
                FROM cotizaciones
                WHERE created_at >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
                GROUP BY DATE_FORMAT(created_at, '%Y-%m')
                ORDER BY mes DESC";

$result_por_mes = $conn->query($sql_por_mes);
$datos_por_mes = array();
while ($row = $result_por_mes->fetch_assoc()) {
    $datos_por_mes[] = $row;
}

// TOP CLIENTES
$sql_top_clientes = "SELECT 
                        cl.nombre,
                        cl.apellidos,
                        cl.email,
                        COUNT(c.id) as num_cotizaciones,
                        SUM(c.total_final) as total_gastado
                     FROM clientes cl
                     INNER JOIN cotizaciones c ON cl.id = c.cliente_id
                     WHERE c.created_at BETWEEN ? AND ?
                     GROUP BY cl.id
                     ORDER BY num_cotizaciones DESC
                     LIMIT 10";

$stmt_clientes = $conn->prepare($sql_top_clientes);
$stmt_clientes->bind_param("ss", $fecha_inicio, $fecha_fin);
$stmt_clientes->execute();
$result_clientes = $stmt_clientes->get_result();
$top_clientes = array();
while ($row = $result_clientes->fetch_assoc()) {
    $top_clientes[] = $row;
}
$stmt_clientes->close();

// ITEMS MÁS SOLICITADOS
$sql_top_items = "SELECT 
                    im.nombre,
                    cat.nombre as categoria,
                    SUM(ci.cantidad) as total_cantidad,
                    COUNT(DISTINCT ci.cotizacion_id) as num_cotizaciones
                  FROM cotizacion_items ci
                  INNER JOIN items_mudanza im ON ci.item_id = im.id
                  INNER JOIN categorias_items cat ON im.categoria_id = cat.id
                  INNER JOIN cotizaciones c ON ci.cotizacion_id = c.id
                  WHERE c.created_at BETWEEN ? AND ?
                  GROUP BY ci.item_id
                  ORDER BY total_cantidad DESC
                  LIMIT 15";

$stmt_items = $conn->prepare($sql_top_items);
$stmt_items->bind_param("ss", $fecha_inicio, $fecha_fin);
$stmt_items->execute();
$result_items = $stmt_items->get_result();
$top_items = array();
while ($row = $result_items->fetch_assoc()) {
    $top_items[] = $row;
}
$stmt_items->close();

// RUTAS MÁS FRECUENTES
$sql_rutas = "SELECT 
                CONCAT(recogida_localidad, ' → ', entrega_localidad) as ruta,
                COUNT(*) as cantidad,
                AVG(total_final) as promedio
              FROM cotizaciones
              WHERE created_at BETWEEN ? AND ?
              GROUP BY recogida_localidad, entrega_localidad
              ORDER BY cantidad DESC
              LIMIT 10";

$stmt_rutas = $conn->prepare($sql_rutas);
$stmt_rutas->bind_param("ss", $fecha_inicio, $fecha_fin);
$stmt_rutas->execute();
$result_rutas = $stmt_rutas->get_result();
$rutas_frecuentes = array();
while ($row = $result_rutas->fetch_assoc()) {
    $rutas_frecuentes[] = $row;
}
$stmt_rutas->close();

$conn->close();

$page_title = "Reportes y Estadísticas";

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
    
    .page-header {
        background: var(--white);
        padding: 25px 30px;
        border-radius: 12px;
        box-shadow: var(--shadow);
        margin-bottom: 30px;
    }
    
    .page-header h1 {
        font-size: 28px;
        font-weight: 700;
        color: var(--text-dark);
        margin-bottom: 5px;
    }
    
    .page-header p {
        color: var(--text-light);
        font-size: 14px;
    }
    
    .filtros-fecha {
        background: var(--white);
        padding: 20px;
        border-radius: 12px;
        box-shadow: var(--shadow);
        margin-bottom: 30px;
        display: flex;
        gap: 15px;
        align-items: end;
        flex-wrap: wrap;
    }
    
    .form-group {
        flex: 1;
        min-width: 200px;
    }
    
    .form-group label {
        display: block;
        font-weight: 600;
        color: var(--text-dark);
        margin-bottom: 8px;
        font-size: 14px;
    }
    
    .form-group input {
        width: 100%;
        padding: 10px 15px;
        border: 1px solid var(--border-color);
        border-radius: 8px;
        font-size: 14px;
    }
    
    .btn {
        padding: 10px 25px;
        border: none;
        border-radius: 8px;
        font-size: 15px;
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
        color: var(--white);
        box-shadow: 0 4px 15px rgba(233, 40, 40, 0.2);
    }
    
    .btn-primary:hover {
        background: var(--primary-dark);
        transform: translateY(-2px);
    }
    
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }
    
    .stat-card {
        background: var(--white);
        padding: 25px;
        border-radius: 12px;
        box-shadow: var(--shadow);
        transition: all 0.3s;
    }
    
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-lg);
    }
    
    .stat-icon {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        margin-bottom: 15px;
    }
    
    .stat-icon.primary { background: rgba(233, 40, 40, 0.1); color: var(--primary-color); }
    .stat-icon.success { background: rgba(40, 167, 69, 0.1); color: #28a745; }
    .stat-icon.warning { background: rgba(255, 193, 7, 0.1); color: #ffc107; }
    .stat-icon.info { background: rgba(0, 123, 255, 0.1); color: #007bff; }
    .stat-icon.danger { background: rgba(220, 53, 69, 0.1); color: #dc3545; }
    
    .stat-number {
        font-size: 32px;
        font-weight: 700;
        color: var(--text-dark);
        margin-bottom: 5px;
    }
    
    .stat-label {
        font-size: 14px;
        color: var(--text-light);
    }
    
    .report-section {
        background: var(--white);
        padding: 30px;
        border-radius: 12px;
        box-shadow: var(--shadow);
        margin-bottom: 20px;
    }
    
    .section-title {
        font-size: 20px;
        font-weight: 700;
        color: var(--text-dark);
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .table-responsive {
        overflow-x: auto;
    }
    
    table {
        width: 100%;
        border-collapse: collapse;
    }
    
    thead {
        background: var(--bg-color);
    }
    
    th {
        padding: 12px;
        text-align: left;
        font-size: 13px;
        font-weight: 600;
        color: var(--text-dark);
        border-bottom: 2px solid var(--border-color);
    }
    
    td {
        padding: 12px;
        border-bottom: 1px solid var(--border-color);
        font-size: 14px;
        color: var(--text-dark);
    }
    
    tbody tr:hover {
        background: var(--bg-color);
    }
    
    .chart-container {
        margin-top: 20px;
        padding: 20px;
        background: var(--bg-color);
        border-radius: 8px;
    }
    
    .progress-bar {
        width: 100%;
        height: 8px;
        background: var(--border-color);
        border-radius: 4px;
        overflow: hidden;
        margin-top: 8px;
    }
    
    .progress-fill {
        height: 100%;
        background: var(--primary-color);
        transition: width 0.3s ease;
    }
    
    .actions-bar {
        display: flex;
        gap: 10px;
        justify-content: flex-end;
        margin-bottom: 20px;
        flex-wrap: wrap;
    }
    
    .btn-secondary {
        background: var(--bg-color);
        color: var(--text-dark);
    }
    
    .btn-secondary:hover {
        background: var(--border-color);
    }
    
    @media (max-width: 768px) {
        .main-content {
            margin-left: 0;
            padding: 20px 15px;
        }
        
        .stats-grid {
            grid-template-columns: 1fr;
        }
        
        .filtros-fecha {
            flex-direction: column;
        }
        
        .form-group {
            width: 100%;
        }
    }
</style>

<div class="main-content" id="main-content">
    <div class="page-header">
        <h1>📊 Reportes y Estadísticas</h1>
        <p>Análisis detallado del desempeño del negocio</p>
    </div>
    
    <!-- FILTROS DE FECHA -->
    <form method="GET" action="reportes.php" class="filtros-fecha">
        <div class="form-group">
            <label>Fecha Inicio</label>
            <input type="date" name="fecha_inicio" value="<?php echo $fecha_inicio; ?>">
        </div>
        <div class="form-group">
            <label>Fecha Fin</label>
            <input type="date" name="fecha_fin" value="<?php echo $fecha_fin; ?>">
        </div>
        <button type="submit" class="btn btn-primary">
            <i class="fas fa-filter"></i> Filtrar
        </button>
    </form>
    
    <!-- ACCIONES -->
    <div class="actions-bar">
        <button onclick="window.print()" class="btn btn-secondary">
            <i class="fas fa-print"></i> Imprimir
        </button>
        <button onclick="exportarPDF()" class="btn btn-secondary">
            <i class="fas fa-file-pdf"></i> Exportar PDF
        </button>
        <button onclick="exportarExcel()" class="btn btn-secondary">
            <i class="fas fa-file-excel"></i> Exportar Excel
        </button>
    </div>
    
    <!-- ESTADÍSTICAS PRINCIPALES -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon primary">
                <i class="fas fa-clipboard-list"></i>
            </div>
            <div class="stat-number"><?php echo $stats['total_cotizaciones']; ?></div>
            <div class="stat-label">Total Cotizaciones</div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon warning">
                <i class="fas fa-clock"></i>
            </div>
            <div class="stat-number"><?php echo $stats['pendientes']; ?></div>
            <div class="stat-label">Pendientes</div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon info">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="stat-number"><?php echo $stats['confirmadas']; ?></div>
            <div class="stat-label">Confirmadas</div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon success">
                <i class="fas fa-flag-checkered"></i>
            </div>
            <div class="stat-number"><?php echo $stats['completadas']; ?></div>
            <div class="stat-label">Completadas</div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon danger">
                <i class="fas fa-times-circle"></i>
            </div>
            <div class="stat-number"><?php echo $stats['canceladas']; ?></div>
            <div class="stat-label">Canceladas</div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon success">
                <i class="fas fa-euro-sign"></i>
            </div>
            <div class="stat-number">€<?php echo number_format($stats['ingresos_totales'], 2); ?></div>
            <div class="stat-label">Ingresos Totales</div>
        </div>
    </div>
    
    <!-- COTIZACIONES POR MES -->
    <div class="report-section">
        <h2 class="section-title">
            <i class="fas fa-chart-line"></i>
            Tendencia Últimos 6 Meses
        </h2>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Mes</th>
                        <th>Cantidad</th>
                        <th>Total Generado</th>
                        <th>Promedio</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($datos_por_mes as $mes): ?>
                    <tr>
                        <td><strong><?php echo date('F Y', strtotime($mes['mes'] . '-01')); ?></strong></td>
                        <td><?php echo $mes['cantidad']; ?> cotizaciones</td>
                        <td>€<?php echo number_format($mes['total'], 2); ?></td>
                        <td>€<?php echo number_format($mes['total'] / $mes['cantidad'], 2); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- TOP CLIENTES -->
    <div class="report-section">
        <h2 class="section-title">
            <i class="fas fa-users"></i>
            Top 10 Clientes
        </h2>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Cliente</th>
                        <th>Email</th>
                        <th>Cotizaciones</th>
                        <th>Total Gastado</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $pos = 1; foreach ($top_clientes as $cliente): ?>
                    <tr>
                        <td><strong><?php echo $pos++; ?></strong></td>
                        <td><?php echo htmlspecialchars($cliente['nombre'] . ' ' . $cliente['apellidos']); ?></td>
                        <td><?php echo htmlspecialchars($cliente['email']); ?></td>
                        <td><?php echo $cliente['num_cotizaciones']; ?></td>
                        <td><strong>€<?php echo number_format($cliente['total_gastado'], 2); ?></strong></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- ITEMS MÁS SOLICITADOS -->
    <div class="report-section">
        <h2 class="section-title">
            <i class="fas fa-box"></i>
            Items Más Solicitados
        </h2>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Artículo</th>
                        <th>Categoría</th>
                        <th>Total Unidades</th>
                        <th>En Cotizaciones</th>
                        <th>Popularidad</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $pos = 1; 
                    $max_cantidad = $top_items[0]['total_cantidad'];
                    foreach ($top_items as $item): 
                        $porcentaje = ($item['total_cantidad'] / $max_cantidad) * 100;
                    ?>
                    <tr>
                        <td><strong><?php echo $pos++; ?></strong></td>
                        <td><?php echo htmlspecialchars($item['nombre']); ?></td>
                        <td><?php echo htmlspecialchars($item['categoria']); ?></td>
                        <td><?php echo $item['total_cantidad']; ?></td>
                        <td><?php echo $item['num_cotizaciones']; ?></td>
                        <td>
                            <div class="progress-bar">
                                <div class="progress-fill" style="width: <?php echo $porcentaje; ?>%;"></div>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- RUTAS FRECUENTES -->
    <div class="report-section">
        <h2 class="section-title">
            <i class="fas fa-route"></i>
            Rutas Más Frecuentes
        </h2>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Ruta</th>
                        <th>Cantidad</th>
                        <th>Promedio por Mudanza</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $pos = 1; foreach ($rutas_frecuentes as $ruta): ?>
                    <tr>
                        <td><strong><?php echo $pos++; ?></strong></td>
                        <td><?php echo htmlspecialchars($ruta['ruta']); ?></td>
                        <td><?php echo $ruta['cantidad']; ?> mudanzas</td>
                        <td><strong>€<?php echo number_format($ruta['promedio'], 2); ?></strong></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    function exportarPDF() {
        window.print();
    }
    
    function exportarExcel() {
        alert('Funcionalidad de exportación a Excel en desarrollo');
    }
</script>

<?php include 'footer.php'; ?>