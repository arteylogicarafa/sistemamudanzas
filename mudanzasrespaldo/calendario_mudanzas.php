<?php
// calendario.php
session_start();
require_once 'db.php';

// Verificar si está logueado
if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}

$page_title = "Calendario de Mudanzas";

$conn = getConnection();

// Obtener mes y año actual o del parámetro
$mes = isset($_GET['mes']) ? intval($_GET['mes']) : date('n');
$anio = isset($_GET['anio']) ? intval($_GET['anio']) : date('Y');

// Validar mes y año
if ($mes < 1 || $mes > 12) $mes = date('n');
if ($anio < 2020 || $anio > 2030) $anio = date('Y');

// Calcular mes anterior y siguiente
$mes_anterior = $mes - 1;
$anio_anterior = $anio;
if ($mes_anterior < 1) {
    $mes_anterior = 12;
    $anio_anterior--;
}

$mes_siguiente = $mes + 1;
$anio_siguiente = $anio;
if ($mes_siguiente > 12) {
    $mes_siguiente = 1;
    $anio_siguiente++;
}

// Obtener mudanzas del mes
$primer_dia = date('Y-m-01', mktime(0, 0, 0, $mes, 1, $anio));
$ultimo_dia = date('Y-m-t', mktime(0, 0, 0, $mes, 1, $anio));

$sql = "SELECT 
            fecha_mudanza,
            COUNT(*) as num_mudanzas,
            GROUP_CONCAT(id) as ids,
            GROUP_CONCAT(referencia SEPARATOR '||') as referencias,
            GROUP_CONCAT(CONCAT(recogida_localidad, ' → ', entrega_localidad) SEPARATOR '||') as rutas
        FROM cotizaciones
        WHERE fecha_mudanza >= ? 
        AND fecha_mudanza <= ?
        AND sin_fecha = 0
        AND estado != 'cancelada'
        GROUP BY fecha_mudanza";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $primer_dia, $ultimo_dia);
$stmt->execute();
$result = $stmt->get_result();

$mudanzas_por_fecha = array();
while ($row = $result->fetch_assoc()) {
    $dia = date('j', strtotime($row['fecha_mudanza']));
    $mudanzas_por_fecha[$dia] = array(
        'num_mudanzas' => $row['num_mudanzas'],
        'ids' => explode(',', $row['ids']),
        'referencias' => explode('||', $row['referencias']),
        'rutas' => explode('||', $row['rutas'])
    );
}

$stmt->close();

// Obtener estadísticas del mes
$sql_stats = "SELECT 
                COUNT(*) as total_mes,
                SUM(CASE WHEN estado = 'confirmada' THEN 1 ELSE 0 END) as confirmadas,
                SUM(CASE WHEN estado = 'completada' THEN 1 ELSE 0 END) as completadas
              FROM cotizaciones
              WHERE fecha_mudanza >= ? 
              AND fecha_mudanza <= ?
              AND sin_fecha = 0";

$stmt_stats = $conn->prepare($sql_stats);
$stmt_stats->bind_param("ss", $primer_dia, $ultimo_dia);
$stmt_stats->execute();
$result_stats = $stmt_stats->get_result();
$stats = $result_stats->fetch_assoc();
$stmt_stats->close();

$conn->close();

// Información del calendario
$primer_dia_semana = date('N', mktime(0, 0, 0, $mes, 1, $anio)); // 1 = Lunes, 7 = Domingo
$dias_en_mes = date('t', mktime(0, 0, 0, $mes, 1, $anio));
$nombre_mes = array('', 'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 
                    'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre');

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
    
    /* Calendar Controls */
    .calendar-controls {
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: var(--white);
        padding: 20px 30px;
        border-radius: 12px;
        box-shadow: var(--shadow);
        margin-bottom: 20px;
    }
    
    .btn-nav {
        background: var(--bg-color);
        color: var(--text-dark);
        border: none;
        padding: 10px 20px;
        border-radius: 8px;
        cursor: pointer;
        font-size: 15px;
        font-weight: 600;
        transition: all 0.3s;
        text-decoration: none;
        display: inline-block;
    }
    
    .btn-nav:hover {
        background: var(--primary-color);
        color: var(--white);
        transform: translateY(-2px);
    }
    
    .month-title {
        font-size: 24px;
        font-weight: 700;
        color: var(--text-dark);
    }
    
    /* Calendar */
    .calendar {
        background: var(--white);
        border-radius: 12px;
        box-shadow: var(--shadow);
        padding: 20px;
    }
    
    .calendar-grid {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        gap: 10px;
    }
    
    .calendar-header {
        text-align: center;
        font-weight: 600;
        color: var(--text-light);
        padding: 15px;
        font-size: 14px;
        text-transform: uppercase;
    }
    
    .calendar-day {
        aspect-ratio: 1;
        border: 2px solid var(--border-color);
        border-radius: 12px;
        padding: 10px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        transition: all 0.3s;
        cursor: pointer;
        background: var(--white);
        position: relative;
    }
    
    .calendar-day:hover {
        border-color: var(--primary-color);
        box-shadow: 0 4px 12px rgba(233, 40, 40, 0.2);
        transform: translateY(-2px);
    }
    
    .calendar-day.empty {
        background: var(--bg-color);
        border-color: transparent;
        cursor: default;
    }
    
    .calendar-day.empty:hover {
        transform: none;
        box-shadow: none;
    }
    
    .calendar-day.today {
        border-color: var(--primary-color);
        background: rgba(233, 40, 40, 0.05);
    }
    
    .calendar-day.has-mudanza {
        background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
        border-color: var(--primary-color);
        color: var(--white);
    }
    
    .calendar-day.has-mudanza:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 20px rgba(233, 40, 40, 0.4);
    }
    
    .day-number {
        font-size: 18px;
        font-weight: 600;
        color: var(--text-dark);
    }
    
    .calendar-day.has-mudanza .day-number {
        color: var(--white);
    }
    
    .mudanza-badge {
        background: var(--white);
        color: var(--primary-color);
        padding: 4px 8px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
        text-align: center;
        margin-top: 8px;
    }
    
    .mudanza-icon {
        font-size: 24px;
        text-align: center;
        margin-top: 5px;
    }
    
    .tooltip {
        position: absolute;
        bottom: 100%;
        left: 50%;
        transform: translateX(-50%) translateY(-10px);
        background: #333;
        color: var(--white);
        padding: 12px 15px;
        border-radius: 8px;
        font-size: 13px;
        opacity: 0;
        pointer-events: none;
        transition: all 0.3s;
        z-index: 1000;
        box-shadow: 0 4px 12px rgba(0,0,0,0.3);
        max-width: 300px;
        white-space: normal;
    }
    
    .calendar-day:hover .tooltip {
        opacity: 1;
        transform: translateX(-50%) translateY(-5px);
    }
    
    .tooltip::after {
        content: '';
        position: absolute;
        top: 100%;
        left: 50%;
        transform: translateX(-50%);
        border: 6px solid transparent;
        border-top-color: #333;
    }
    
    .tooltip-item {
        margin: 5px 0;
        padding: 5px 0;
        border-bottom: 1px solid rgba(255,255,255,0.2);
    }
    
    .tooltip-item:last-child {
        border-bottom: none;
    }
    
    .legend {
        display: flex;
        justify-content: center;
        gap: 30px;
        margin-top: 20px;
        padding: 15px;
        background: var(--bg-color);
        border-radius: 8px;
    }
    
    .legend-item {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 14px;
    }
    
    .legend-box {
        width: 24px;
        height: 24px;
        border-radius: 6px;
    }
    
    .legend-box.today {
        background: rgba(233, 40, 40, 0.05);
        border: 2px solid var(--primary-color);
    }
    
    .legend-box.mudanza {
        background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
    }
    
    .quick-actions {
        display: flex;
        gap: 15px;
        justify-content: center;
        margin-top: 20px;
        flex-wrap: wrap;
    }
    
    .btn {
        padding: 12px 25px;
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
        box-shadow: 0 6px 20px rgba(233, 40, 40, 0.3);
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
        
        .calendar-grid {
            gap: 5px;
        }
        
        .calendar-day {
            padding: 5px;
        }
        
        .day-number {
            font-size: 14px;
        }
        
        .mudanza-badge {
            font-size: 10px;
            padding: 2px 6px;
        }
        
        .stats-grid {
            grid-template-columns: 1fr;
        }
        
        .quick-actions {
            flex-direction: column;
        }
    }
</style>

<div class="main-content" id="main-content">
    <div class="content-header">
        <div>
            <h1 class="page-title">📅 Calendario de Mudanzas</h1>
            <p class="page-subtitle"><?php echo $nombre_mes[$mes] . ' ' . $anio; ?></p>
        </div>
        <a href="paso1_mudanza.php" class="btn btn-primary">
            <i class="fas fa-plus"></i>
            Nueva Cotización
        </a>
    </div>
    
    <!-- Estadísticas -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-number"><?php echo $stats['total_mes'] ? $stats['total_mes'] : 0; ?></div>
            <div class="stat-label">Total del mes</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?php echo $stats['confirmadas'] ? $stats['confirmadas'] : 0; ?></div>
            <div class="stat-label">Confirmadas</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?php echo $stats['completadas'] ? $stats['completadas'] : 0; ?></div>
            <div class="stat-label">Completadas</div>
        </div>
    </div>
    
    <!-- Controles de navegación -->
    <div class="calendar-controls">
        <a href="?mes=<?php echo $mes_anterior; ?>&anio=<?php echo $anio_anterior; ?>" class="btn-nav">
            <i class="fas fa-chevron-left"></i> Anterior
        </a>
        <div class="month-title">
            <?php echo $nombre_mes[$mes] . ' ' . $anio; ?>
        </div>
        <a href="?mes=<?php echo $mes_siguiente; ?>&anio=<?php echo $anio_siguiente; ?>" class="btn-nav">
            Siguiente <i class="fas fa-chevron-right"></i>
        </a>
    </div>
    
    <!-- Calendario -->
    <div class="calendar">
        <div class="calendar-grid">
            <!-- Encabezados de días -->
            <div class="calendar-header">Lun</div>
            <div class="calendar-header">Mar</div>
            <div class="calendar-header">Mié</div>
            <div class="calendar-header">Jue</div>
            <div class="calendar-header">Vie</div>
            <div class="calendar-header">Sáb</div>
            <div class="calendar-header">Dom</div>
            
            <!-- Días vacíos al inicio -->
            <?php for ($i = 1; $i < $primer_dia_semana; $i++): ?>
                <div class="calendar-day empty"></div>
            <?php endfor; ?>
            
            <!-- Días del mes -->
            <?php 
            $hoy = date('Y-m-d');
            for ($dia = 1; $dia <= $dias_en_mes; $dia++): 
                $fecha_actual = date('Y-m-d', mktime(0, 0, 0, $mes, $dia, $anio));
                $es_hoy = ($fecha_actual == $hoy);
                $tiene_mudanza = isset($mudanzas_por_fecha[$dia]);
                
                $clases = 'calendar-day';
                if ($es_hoy) $clases .= ' today';
                if ($tiene_mudanza) $clases .= ' has-mudanza';
            ?>
                <div class="<?php echo $clases; ?>" 
                     onclick="<?php if ($tiene_mudanza) echo 'verMudanzas(' . $dia . ')'; ?>">
                    <div class="day-number"><?php echo $dia; ?></div>
                    
                    <?php if ($tiene_mudanza): ?>
                        <div class="mudanza-badge">
                            <?php echo $mudanzas_por_fecha[$dia]['num_mudanzas']; ?> 
                            <?php echo $mudanzas_por_fecha[$dia]['num_mudanzas'] == 1 ? 'mudanza' : 'mudanzas'; ?>
                        </div>
                        <div class="mudanza-icon">🚚</div>
                        
                        <div class="tooltip">
                            <strong><?php echo $mudanzas_por_fecha[$dia]['num_mudanzas']; ?> mudanza(s) programada(s)</strong>
                            <?php for ($i = 0; $i < count($mudanzas_por_fecha[$dia]['referencias']); $i++): ?>
                                <div class="tooltip-item">
                                    <div><strong><?php echo $mudanzas_por_fecha[$dia]['referencias'][$i]; ?></strong></div>
                                    <div style="font-size: 11px;"><?php echo $mudanzas_por_fecha[$dia]['rutas'][$i]; ?></div>
                                </div>
                            <?php endfor; ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endfor; ?>
        </div>
        
        <!-- Leyenda -->
        <div class="legend">
            <div class="legend-item">
                <div class="legend-box today"></div>
                <span>Hoy</span>
            </div>
            <div class="legend-item">
                <div class="legend-box mudanza"></div>
                <span>Día con mudanzas</span>
            </div>
        </div>
    </div>
    
    <!-- Acciones rápidas -->
    <div class="quick-actions">
        <a href="lista_cotizaciones.php" class="btn btn-secondary">
            <i class="fas fa-list"></i> Ver Lista Completa
        </a>
        <a href="?mes=<?php echo date('n'); ?>&anio=<?php echo date('Y'); ?>" class="btn btn-secondary">
            <i class="fas fa-calendar-day"></i> Ir a Hoy
        </a>
        <a href="dashboard.php" class="btn btn-secondary">
            <i class="fas fa-home"></i> Dashboard
        </a>
    </div>
</div>

<script>
    function verMudanzas(dia) {
        // Redirigir a la lista filtrada por fecha
        var mes = '<?php echo str_pad($mes, 2, '0', STR_PAD_LEFT); ?>';
        var anio = '<?php echo $anio; ?>';
        var diaFormateado = dia < 10 ? '0' + dia : dia;
        var fecha = anio + '-' + mes + '-' + diaFormateado;
        
        window.location.href = 'lista_cotizaciones.php?fecha=' + fecha;
    }
</script>

<?php include 'footer.php'; ?>