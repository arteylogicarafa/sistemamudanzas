<?php
// disponibilidad.php
session_start();
require_once 'db.php';

// Verificar si está logueado
if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}

$page_title = "Gestión de Disponibilidad";

// Obtener estadísticas de bloqueos
$conn = getConnection();

// Total de días bloqueados activos
$sql_bloqueados = "SELECT COUNT(DISTINCT fecha) as total FROM dias_bloqueados WHERE activo = 1";
$result_bloqueados = $conn->query($sql_bloqueados);
$total_bloqueados = $result_bloqueados ? $result_bloqueados->fetch_assoc()['total'] : 0;

// Próximos bloqueos (7 días)
$sql_proximos = "SELECT COUNT(DISTINCT fecha) as total FROM dias_bloqueados 
                 WHERE activo = 1 AND fecha BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY)";
$result_proximos = $conn->query($sql_proximos);
$proximos_bloqueados = $result_proximos ? $result_proximos->fetch_assoc()['total'] : 0;

// Franjas bloqueadas este mes
$sql_franjas = "SELECT COUNT(*) as total FROM dias_bloqueados 
                WHERE activo = 1 AND tipo_bloqueo = 'franja_horaria' 
                AND MONTH(fecha) = MONTH(CURRENT_DATE()) AND YEAR(fecha) = YEAR(CURRENT_DATE())";
$result_franjas = $conn->query($sql_franjas);
$total_franjas = $result_franjas ? $result_franjas->fetch_assoc()['total'] : 0;

// Días completamente bloqueados este mes
$sql_completos = "SELECT COUNT(DISTINCT fecha) as total FROM dias_bloqueados 
                  WHERE activo = 1 AND tipo_bloqueo = 'dia_completo' 
                  AND MONTH(fecha) = MONTH(CURRENT_DATE()) AND YEAR(fecha) = YEAR(CURRENT_DATE())";
$result_completos = $conn->query($sql_completos);
$total_completos = $result_completos ? $result_completos->fetch_assoc()['total'] : 0;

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
    
    .stat-icon.orange {
        background: linear-gradient(135deg, #f39c12, #f8b739);
    }
    
    .stat-icon.blue {
        background: linear-gradient(135deg, #3498db, #5dade2);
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
    }
    
    /* Layout principal */
    .disponibilidad-layout {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 25px;
        margin-bottom: 30px;
    }
    
    @media (max-width: 1200px) {
        .disponibilidad-layout {
            grid-template-columns: 1fr;
        }
    }
    
    .panel-card {
        background: var(--white);
        border-radius: 15px;
        box-shadow: var(--shadow);
        overflow: hidden;
    }
    
    .panel-header {
        padding: 20px 25px;
        border-bottom: 1px solid #f0f0f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .panel-header h3 {
        font-size: 18px;
        font-weight: 600;
        color: var(--text-dark);
        margin: 0;
    }
    
    .panel-body {
        padding: 25px;
    }
    
    /* Calendario personalizado */
    .calendario-controles {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }
    
    .calendario-controles h3 {
        margin: 0;
        font-size: 18px;
        font-weight: 600;
        color: var(--text-dark);
    }
    
    .btn-mes {
        width: 40px;
        height: 40px;
        border: none;
        background: #f8f9fa;
        border-radius: 8px;
        cursor: pointer;
        font-size: 18px;
        color: var(--text-dark);
        transition: all 0.3s;
    }
    
    .btn-mes:hover {
        background: var(--primary-color);
        color: white;
    }
    
    .calendario-grid {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        gap: 8px;
    }
    
    .dia-semana {
        text-align: center;
        font-weight: 600;
        font-size: 12px;
        color: var(--text-light);
        padding: 10px;
    }
    
    .dia-calendario {
        aspect-ratio: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        font-weight: 600;
        font-size: 14px;
        cursor: pointer;
        transition: all 0.3s;
        position: relative;
    }
    
    /* Estados del día - Usando los estilos mejorados */
    .dia-calendario.disponible {
        background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%);
        color: #1b5e20;
        border: 3px solid #388e3c;
    }
    
    .dia-calendario.disponible:hover {
        background: linear-gradient(135deg, #c8e6c9 0%, #a5d6a7 100%);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(56, 142, 60, 0.3);
    }
    
    .dia-calendario.bloqueado-completo {
        background: linear-gradient(135deg, #ffebee 0%, #ffcdd2 100%);
        color: #b71c1c;
        border: 3px solid #d32f2f;
        cursor: default;
    }
    
    .dia-calendario.bloqueado-completo::after {
        content: '🚫';
        position: absolute;
        top: 2px;
        right: 2px;
        font-size: 10px;
    }
    
    .dia-calendario.bloqueado-parcial {
        background: linear-gradient(135deg, #fff3e0 0%, #ffe0b2 100%);
        color: #e65100;
        border: 3px solid #ff6f00;
    }
    
    .dia-calendario.bloqueado-parcial::after {
        content: '⚠️';
        position: absolute;
        top: 2px;
        right: 2px;
        font-size: 10px;
    }
    
    .dia-calendario.con-reserva {
        background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
        color: #0d47a1;
        border: 3px solid #1976d2;
    }
    
    .dia-calendario.con-reserva::before {
        content: '📅';
        position: absolute;
        top: 2px;
        left: 2px;
        font-size: 10px;
    }
    
    .dia-calendario.pasado {
        background: #e0e0e0;
        color: #9e9e9e;
        cursor: not-allowed;
        border: 1px solid #bdbdbd;
    }
    
    .dia-calendario.hoy {
        box-shadow: 0 0 0 3px #2196f3 !important;
    }
    
    .dia-calendario.vacio {
        background: transparent;
        cursor: default;
    }
    
    /* Leyenda */
    .leyenda-calendario {
        display: flex;
        justify-content: center;
        gap: 15px;
        flex-wrap: wrap;
        margin-top: 20px;
        padding: 15px;
        background: #f8f9fa;
        border-radius: 8px;
    }
    
    .leyenda-item {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 12px;
        color: var(--text-dark);
    }
    
    .indicador {
        width: 20px;
        height: 20px;
        border-radius: 4px;
        border: 2px solid transparent;
    }
    
    .indicador.disponible {
        background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%);
        border-color: #388e3c;
    }
    
    .indicador.bloqueado-completo {
        background: linear-gradient(135deg, #ffebee 0%, #ffcdd2 100%);
        border-color: #d32f2f;
    }
    
    .indicador.bloqueado-parcial {
        background: linear-gradient(135deg, #fff3e0 0%, #ffe0b2 100%);
        border-color: #ff6f00;
    }
    
    .indicador.con-reserva {
        background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
        border-color: #1976d2;
    }
    
    .indicador.pasado {
        background: #e0e0e0;
        border-color: #bdbdbd;
    }
    
    /* Panel de control */
    .bloqueo-rapido {
        background: #f8f9fa;
        padding: 20px;
        border-radius: 10px;
        margin-bottom: 20px;
    }
    
    .bloqueo-rapido h4 {
        margin: 0 0 15px 0;
        font-size: 16px;
        font-weight: 600;
        color: var(--text-dark);
    }
    
    .form-group {
        margin-bottom: 15px;
    }
    
    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-size: 14px;
        font-weight: 500;
        color: var(--text-dark);
    }
    
    .form-control {
        width: 100%;
        padding: 10px 15px;
        border: 2px solid #e0e0e0;
        border-radius: 8px;
        font-size: 14px;
        transition: all 0.3s;
    }
    
    .form-control:focus {
        outline: none;
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(233, 40, 40, 0.1);
    }
    
    .btn-bloquear {
        width: 100%;
        padding: 12px;
        background: var(--primary-color);
        color: white;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
    }
    
    .btn-bloquear:hover {
        background: var(--primary-dark);
        transform: translateY(-2px);
    }
    
    /* Lista de bloqueos */
    .lista-bloqueos {
        max-height: 400px;
        overflow-y: auto;
    }
    
    .bloqueo-item {
        background: #f8f9fa;
        padding: 15px;
        border-radius: 8px;
        margin-bottom: 10px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        transition: all 0.3s;
    }
    
    .bloqueo-item:hover {
        background: #e9ecef;
    }
    
    .bloqueo-info h5 {
        margin: 0 0 5px 0;
        font-size: 14px;
        font-weight: 600;
        color: var(--text-dark);
    }
    
    .bloqueo-info p {
        margin: 0;
        font-size: 12px;
        color: var(--text-light);
    }
    
    .btn-eliminar {
        width: 32px;
        height: 32px;
        border: none;
        background: #e92828;
        color: white;
        border-radius: 6px;
        cursor: pointer;
        font-size: 16px;
        transition: all 0.3s;
    }
    
    .btn-eliminar:hover {
        background: #c62828;
        transform: scale(1.1);
    }
    
    /* Modal para franjas horarias */
    .modal-overlay {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.5);
        z-index: 9999;
        align-items: center;
        justify-content: center;
    }
    
    .modal-overlay.active {
        display: flex;
    }
    
    .modal-container {
        background: white;
        border-radius: 15px;
        padding: 30px;
        max-width: 500px;
        width: 90%;
        max-height: 80vh;
        overflow-y: auto;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
    }
    
    .modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }
    
    .modal-header h3 {
        margin: 0;
        font-size: 20px;
        font-weight: 600;
        color: var(--text-dark);
    }
    
    .btn-cerrar-modal {
        width: 32px;
        height: 32px;
        border: none;
        background: #f0f0f0;
        border-radius: 6px;
        cursor: pointer;
        font-size: 18px;
        color: var(--text-dark);
    }
    
    .btn-cerrar-modal:hover {
        background: #e0e0e0;
    }
    
    .franjas-grid {
        display: grid;
        gap: 10px;
        margin-bottom: 20px;
    }
    
    .franja-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px;
        background: #f8f9fa;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.3s;
        border: 2px solid transparent;
    }
    
    .franja-item:hover {
        background: #e9ecef;
    }
    
    .franja-item.selected {
        background: linear-gradient(135deg, #fff3e0 0%, #ffe0b2 100%);
        border-color: #ff6f00;
    }
    
    .franja-item.con-reserva {
        background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
        border-color: #1976d2;
        cursor: not-allowed;
    }
    
    .franja-item.con-reserva input[type="checkbox"] {
        cursor: not-allowed;
    }
    
    .franja-item input[type="checkbox"] {
        width: 20px;
        height: 20px;
        cursor: pointer;
    }
    
    .franja-label {
        font-size: 14px;
        font-weight: 500;
        color: var(--text-dark);
        flex: 1;
    }
    
    .btn-guardar-modal {
        width: 100%;
        padding: 12px;
        background: var(--primary-color);
        color: white;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        font-size: 15px;
        cursor: pointer;
        transition: all 0.3s;
    }
    
    .btn-guardar-modal:hover {
        background: var(--primary-dark);
    }
    
    /* Notificaciones */
    .notificacion {
        position: fixed;
        top: 90px;
        right: 20px;
        padding: 15px 20px;
        border-radius: 10px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        z-index: 10000;
        display: none;
        align-items: center;
        gap: 10px;
        animation: slideIn 0.3s ease;
    }
    
    @keyframes slideIn {
        from {
            transform: translateX(400px);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    
    .notificacion.success {
        background: #27ae60;
        color: white;
    }
    
    .notificacion.error {
        background: #e92828;
        color: white;
    }
    
    .notificacion.info {
        background: #3498db;
        color: white;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .stats-grid {
            grid-template-columns: 1fr;
        }
        
        .calendario-grid {
            gap: 4px;
        }
        
        .dia-calendario {
            font-size: 12px;
        }
    }
</style>

<div class="main-content" id="mainContent">
    <!-- Header -->
    <div class="content-header">
        <div>
            <h1 class="page-title">📅 Gestión de Disponibilidad</h1>
            <p class="page-subtitle">Controla los días y horarios en los que no estás disponible</p>
        </div>
    </div>
    
    <!-- Stats -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon red">
                <span>🚫</span>
            </div>
            <div class="stat-details">
                <div class="stat-value"><?php echo $total_bloqueados; ?></div>
                <div class="stat-label">Días bloqueados</div>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon orange">
                <span>⚠️</span>
            </div>
            <div class="stat-details">
                <div class="stat-value"><?php echo $total_franjas; ?></div>
                <div class="stat-label">Franjas bloqueadas este mes</div>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon blue">
                <span>📆</span>
            </div>
            <div class="stat-details">
                <div class="stat-value"><?php echo $proximos_bloqueados; ?></div>
                <div class="stat-label">Próximos bloqueos (7 días)</div>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon green">
                <span>✅</span>
            </div>
            <div class="stat-details">
                <div class="stat-value"><?php echo $total_completos; ?></div>
                <div class="stat-label">Días completos bloqueados</div>
            </div>
        </div>
    </div>
    
    <!-- Layout principal -->
    <div class="disponibilidad-layout">
        <!-- Columna izquierda: Calendario -->
        <div class="panel-card">
            <div class="panel-header">
                <h3>📆 Calendario de Disponibilidad</h3>
            </div>
            <div class="panel-body">
                <div class="calendario-controles">
                    <button class="btn-mes" onclick="cambiarMes(-1)">‹</button>
                    <h3 id="mesActual"></h3>
                    <button class="btn-mes" onclick="cambiarMes(1)">›</button>
                </div>
                
                <div class="calendario-grid" id="calendarioGrid">
                    <!-- El calendario se genera con JavaScript -->
                </div>
                
                <div class="leyenda-calendario">
                    <div class="leyenda-item">
                        <span class="indicador disponible"></span>
                        <span>Disponible</span>
                    </div>
                    <div class="leyenda-item">
                        <span class="indicador bloqueado-parcial"></span>
                        <span>Bloq. Parcial</span>
                    </div>
                    <div class="leyenda-item">
                        <span class="indicador bloqueado-completo"></span>
                        <span>Bloq. Completo</span>
                    </div>
                    <div class="leyenda-item">
                        <span class="indicador con-reserva"></span>
                        <span>Con Reserva</span>
                    </div>
                    <div class="leyenda-item">
                        <span class="indicador pasado"></span>
                        <span>Pasado</span>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Columna derecha: Panel de control -->
        <div class="panel-card">
            <div class="panel-header">
                <h3>⚙️ Panel de Control</h3>
            </div>
            <div class="panel-body">
                <!-- Bloqueo rápido -->
                <div class="bloqueo-rapido">
                    <h4>🚫 Bloqueo Rápido - Día Completo</h4>
                    <form id="formBloqueoRapido">
                        <div class="form-group">
                            <label>Fecha</label>
                            <input type="date" class="form-control" id="fechaBloqueo" required>
                        </div>
                        <div class="form-group">
                            <label>Motivo</label>
                            <select class="form-control" id="motivoBloqueo">
                                <option value="Festivo">Festivo</option>
                                <option value="Vacaciones">Vacaciones</option>
                                <option value="Mantenimiento">Mantenimiento</option>
                                <option value="Compromiso Personal">Compromiso Personal</option>
                                <option value="Otro">Otro</option>
                            </select>
                        </div>
                        <button type="submit" class="btn-bloquear">
                            Bloquear Día Completo
                        </button>
                    </form>
                </div>
                
                <!-- Lista de bloqueos activos -->
                <div>
                    <h4 style="margin-bottom: 15px; font-size: 16px; font-weight: 600;">📋 Bloqueos Activos</h4>
                    <div class="lista-bloqueos" id="listaBloqueos">
                        <!-- Se llena con JavaScript -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal para seleccionar franjas horarias -->
<div class="modal-overlay" id="modalFranjas">
    <div class="modal-container">
        <div class="modal-header">
            <h3>⏰ Seleccionar Franjas Horarias</h3>
            <button class="btn-cerrar-modal" onclick="cerrarModal()">✕</button>
        </div>
        
        <p style="margin-bottom: 15px; color: var(--text-light); font-size: 14px;">
            Selecciona las franjas horarias que deseas bloquear para el día <strong id="fechaModal"></strong>
        </p>
        
        <div class="form-group">
            <label>Motivo del bloqueo</label>
            <select class="form-control" id="motivoFranja">
                <option value="Compromiso Personal">Compromiso Personal</option>
                <option value="Mantenimiento">Mantenimiento</option>
                <option value="Ocupado">Ocupado</option>
                <option value="Otro">Otro</option>
            </select>
        </div>
        
        <div class="franjas-grid" id="franjasGrid">
            <label class="franja-item">
                <input type="checkbox" value="08:00">
                <span class="franja-label">🌅 Mañana - 8:00 a 10:00</span>
            </label>
            <label class="franja-item">
                <input type="checkbox" value="10:00">
                <span class="franja-label">☕ Media mañana - 10:00 a 12:00</span>
            </label>
            <label class="franja-item">
                <input type="checkbox" value="12:00">
                <span class="franja-label">🌞 Mediodía - 12:00 a 14:00</span>
            </label>
            <label class="franja-item">
                <input type="checkbox" value="14:00">
                <span class="franja-label">🍽️ Tarde - 14:00 a 16:00</span>
            </label>
            <label class="franja-item">
                <input type="checkbox" value="16:00">
                <span class="franja-label">☀️ Media tarde - 16:00 a 18:00</span>
            </label>
            <label class="franja-item">
                <input type="checkbox" value="18:00">
                <span class="franja-label">🌆 Noche - 18:00 a 20:00</span>
            </label>
        </div>
        
        <button class="btn-guardar-modal" onclick="guardarFranjas()">
            Guardar Bloqueos
        </button>
    </div>
</div>

<!-- Notificación -->
<div class="notificacion" id="notificacion">
    <span id="notificacionTexto"></span>
</div>

<script>
// Prueba de carga
console.log('🔵 Script cargando...');
</script>
<script src="assets/disponibilidad.js"></script>

<?php include 'footer.php'; ?>
