<?php
// vehiculos.php
session_start();
require_once 'db.php';

// Verificar si está logueado
if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}

$page_title = "Gestión de Vehículos";
$mensaje = '';
$tipo_mensaje = '';

// Crear tabla de vehículos si no existe
$conn = getConnection();
$sql_create = "CREATE TABLE IF NOT EXISTS vehiculos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    marca VARCHAR(100) NOT NULL,
    modelo VARCHAR(100) NOT NULL,
    matricula VARCHAR(20) NOT NULL UNIQUE,
    tipo ENUM('furgoneta', 'camion', 'camion_grande') DEFAULT 'furgoneta',
    capacidad_m3 DECIMAL(10,2),
    capacidad_kg DECIMAL(10,2),
    ano_fabricacion INT,
    color VARCHAR(50),
    estado ENUM('disponible', 'en_uso', 'mantenimiento', 'inactivo') DEFAULT 'disponible',
    kilometraje INT DEFAULT 0,
    fecha_ultima_revision DATE,
    proxima_revision DATE,
    seguro_vencimiento DATE,
    itv_vencimiento DATE,
    notas TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_matricula (matricula),
    INDEX idx_estado (estado),
    INDEX idx_tipo (tipo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
$conn->query($sql_create);
$conn->close();

// Procesar acciones
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $conn = getConnection();
    
    // Crear nuevo vehículo
    if (isset($_POST['crear_vehiculo'])) {
        $marca = trim($_POST['marca']);
        $modelo = trim($_POST['modelo']);
        $matricula = strtoupper(trim($_POST['matricula']));
        $tipo = $_POST['tipo'];
        $capacidad_m3 = $_POST['capacidad_m3'];
        $capacidad_kg = $_POST['capacidad_kg'];
        $ano_fabricacion = $_POST['ano_fabricacion'];
        $color = trim($_POST['color']);
        $estado = $_POST['estado'];
        $kilometraje = $_POST['kilometraje'];
        $fecha_ultima_revision = $_POST['fecha_ultima_revision'] ?: null;
        $proxima_revision = $_POST['proxima_revision'] ?: null;
        $seguro_vencimiento = $_POST['seguro_vencimiento'] ?: null;
        $itv_vencimiento = $_POST['itv_vencimiento'] ?: null;
        $notas = trim($_POST['notas']);
        
        if (empty($marca) || empty($modelo) || empty($matricula)) {
            $mensaje = 'Por favor complete los campos obligatorios (Marca, Modelo y Matrícula)';
            $tipo_mensaje = 'error';
        } else {
            // Verificar si la matrícula ya existe
            $sql_check = "SELECT id FROM vehiculos WHERE matricula = ?";
            $stmt_check = $conn->prepare($sql_check);
            $stmt_check->bind_param("s", $matricula);
            $stmt_check->execute();
            $result_check = $stmt_check->get_result();
            
            if ($result_check->num_rows > 0) {
                $mensaje = 'La matrícula ya está registrada';
                $tipo_mensaje = 'error';
            } else {
                $sql = "INSERT INTO vehiculos (marca, modelo, matricula, tipo, capacidad_m3, capacidad_kg, ano_fabricacion, color, estado, kilometraje, fecha_ultima_revision, proxima_revision, seguro_vencimiento, itv_vencimiento, notas) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("ssssddsssssssss", $marca, $modelo, $matricula, $tipo, $capacidad_m3, $capacidad_kg, $ano_fabricacion, $color, $estado, $kilometraje, $fecha_ultima_revision, $proxima_revision, $seguro_vencimiento, $itv_vencimiento, $notas);
                
                if ($stmt->execute()) {
                    $mensaje = 'Vehículo creado exitosamente';
                    $tipo_mensaje = 'success';
                } else {
                    $mensaje = 'Error al crear el vehículo: ' . $conn->error;
                    $tipo_mensaje = 'error';
                }
                $stmt->close();
            }
            $stmt_check->close();
        }
    }
    
    // Editar vehículo
    if (isset($_POST['editar_vehiculo'])) {
        $id = $_POST['vehiculo_id'];
        $marca = trim($_POST['marca']);
        $modelo = trim($_POST['modelo']);
        $matricula = strtoupper(trim($_POST['matricula']));
        $tipo = $_POST['tipo'];
        $capacidad_m3 = $_POST['capacidad_m3'];
        $capacidad_kg = $_POST['capacidad_kg'];
        $ano_fabricacion = $_POST['ano_fabricacion'];
        $color = trim($_POST['color']);
        $estado = $_POST['estado'];
        $kilometraje = $_POST['kilometraje'];
        $fecha_ultima_revision = $_POST['fecha_ultima_revision'] ?: null;
        $proxima_revision = $_POST['proxima_revision'] ?: null;
        $seguro_vencimiento = $_POST['seguro_vencimiento'] ?: null;
        $itv_vencimiento = $_POST['itv_vencimiento'] ?: null;
        $notas = trim($_POST['notas']);
        
        if (empty($marca) || empty($modelo) || empty($matricula)) {
            $mensaje = 'Por favor complete los campos obligatorios';
            $tipo_mensaje = 'error';
        } else {
            $sql = "UPDATE vehiculos SET marca=?, modelo=?, matricula=?, tipo=?, capacidad_m3=?, capacidad_kg=?, ano_fabricacion=?, color=?, estado=?, kilometraje=?, fecha_ultima_revision=?, proxima_revision=?, seguro_vencimiento=?, itv_vencimiento=?, notas=? WHERE id=?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssssddsssisssssi", $marca, $modelo, $matricula, $tipo, $capacidad_m3, $capacidad_kg, $ano_fabricacion, $color, $estado, $kilometraje, $fecha_ultima_revision, $proxima_revision, $seguro_vencimiento, $itv_vencimiento, $notas, $id);
            
            if ($stmt->execute()) {
                $mensaje = 'Vehículo actualizado exitosamente';
                $tipo_mensaje = 'success';
            } else {
                $mensaje = 'Error al actualizar el vehículo: ' . $conn->error;
                $tipo_mensaje = 'error';
            }
            $stmt->close();
        }
    }
    
    // Eliminar vehículo
    if (isset($_POST['eliminar_vehiculo'])) {
        $id = $_POST['vehiculo_id'];
        
        $sql = "DELETE FROM vehiculos WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            $mensaje = 'Vehículo eliminado exitosamente';
            $tipo_mensaje = 'success';
        } else {
            $mensaje = 'Error al eliminar el vehículo';
            $tipo_mensaje = 'error';
        }
        $stmt->close();
    }
    
    $conn->close();
}

// Obtener lista de vehículos
$conn = getConnection();
$sql = "SELECT * FROM vehiculos ORDER BY created_at DESC";
$result = $conn->query($sql);
$vehiculos = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $vehiculos[] = $row;
    }
}
$conn->close();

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
    }
    
    .btn-primary:hover {
        background: var(--primary-dark);
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(233, 40, 40, 0.3);
    }
    
    .alert {
        padding: 15px 20px;
        border-radius: 10px;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 12px;
        animation: slideDown 0.3s ease;
    }
    
    @keyframes slideDown {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    .alert-success {
        background: rgba(39, 174, 96, 0.1);
        color: #27ae60;
        border-left: 4px solid #27ae60;
    }
    
    .alert-error {
        background: rgba(231, 76, 60, 0.1);
        color: #e74c3c;
        border-left: 4px solid #e74c3c;
    }
    
    .alert i {
        font-size: 20px;
    }
    
    /* Stats Cards */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }
    
    .stat-mini-card {
        background: var(--white);
        padding: 20px;
        border-radius: 12px;
        box-shadow: var(--shadow);
        display: flex;
        align-items: center;
        gap: 15px;
        transition: all 0.3s;
    }
    
    .stat-mini-card:hover {
        transform: translateY(-3px);
        box-shadow: var(--shadow-lg);
    }
    
    .stat-mini-icon {
        width: 50px;
        height: 50px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        color: var(--white);
    }
    
    .stat-mini-icon.disponible { background: linear-gradient(135deg, #27ae60, #2ecc71); }
    .stat-mini-icon.en_uso { background: linear-gradient(135deg, #3498db, #5dade2); }
    .stat-mini-icon.mantenimiento { background: linear-gradient(135deg, #f39c12, #f8b739); }
    .stat-mini-icon.inactivo { background: linear-gradient(135deg, #95a5a6, #bdc3c7); }
    
    .stat-mini-details h4 {
        font-size: 24px;
        font-weight: 700;
        color: var(--text-dark);
        margin-bottom: 3px;
    }
    
    .stat-mini-details p {
        font-size: 13px;
        color: var(--text-light);
        margin: 0;
    }
    
    .card {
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
    
    .card-body {
        padding: 25px;
    }
    
    .search-box {
        position: relative;
        margin-bottom: 20px;
    }
    
    .search-box input {
        width: 100%;
        max-width: 400px;
        padding: 12px 15px 12px 45px;
        border: 2px solid var(--border-color);
        border-radius: 10px;
        font-size: 14px;
        transition: all 0.3s;
    }
    
    .search-box input:focus {
        outline: none;
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(233, 40, 40, 0.1);
    }
    
    .search-box i {
        position: absolute;
        left: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--text-light);
        font-size: 16px;
    }
    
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
    
    .vehicle-info {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    
    .vehicle-icon {
        width: 45px;
        height: 45px;
        border-radius: 10px;
        background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--white);
        font-size: 20px;
        flex-shrink: 0;
    }
    
    .vehicle-details {
        flex: 1;
    }
    
    .vehicle-name {
        font-weight: 600;
        color: var(--text-dark);
        margin-bottom: 2px;
    }
    
    .vehicle-plate {
        font-size: 12px;
        color: var(--text-light);
        font-family: monospace;
        background: var(--bg-color);
        padding: 2px 6px;
        border-radius: 4px;
        display: inline-block;
    }
    
    .badge {
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        text-transform: capitalize;
    }
    
    .badge-furgoneta {
        background: rgba(52, 152, 219, 0.1);
        color: #3498db;
    }
    
    .badge-camion {
        background: rgba(243, 156, 18, 0.1);
        color: #f39c12;
    }
    
    .badge-camion_grande {
        background: rgba(231, 76, 60, 0.1);
        color: #e74c3c;
    }
    
    .badge-disponible {
        background: rgba(39, 174, 96, 0.1);
        color: #27ae60;
    }
    
    .badge-en_uso {
        background: rgba(52, 152, 219, 0.1);
        color: #3498db;
    }
    
    .badge-mantenimiento {
        background: rgba(243, 156, 18, 0.1);
        color: #f39c12;
    }
    
    .badge-inactivo {
        background: rgba(149, 165, 166, 0.1);
        color: #95a5a6;
    }
    
    .alert-badge {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 4px 8px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 600;
        background: rgba(231, 76, 60, 0.1);
        color: #e74c3c;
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
        transform: translateY(-2px);
    }
    
    .btn-icon.btn-edit:hover {
        background: #27ae60;
        color: var(--white);
    }
    
    .btn-icon.btn-delete:hover {
        background: #e74c3c;
        color: var(--white);
    }
    
    /* Modal */
    .modal {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        z-index: 1000;
        align-items: center;
        justify-content: center;
    }
    
    .modal.active {
        display: flex;
    }
    
    .modal-content {
        background: var(--white);
        border-radius: 15px;
        width: 90%;
        max-width: 900px;
        max-height: 90vh;
        overflow-y: auto;
        animation: modalSlide 0.3s ease;
    }
    
    @keyframes modalSlide {
        from { opacity: 0; transform: translateY(-50px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    .modal-header {
        padding: 25px;
        border-bottom: 1px solid var(--border-color);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .modal-header h3 {
        font-size: 20px;
        font-weight: 700;
        color: var(--text-dark);
    }
    
    .modal-close {
        background: none;
        border: none;
        font-size: 24px;
        color: var(--text-light);
        cursor: pointer;
        transition: all 0.3s;
    }
    
    .modal-close:hover {
        color: var(--primary-color);
        transform: rotate(90deg);
    }
    
    .modal-body {
        padding: 25px;
    }
    
    .form-section {
        margin-bottom: 25px;
        padding-bottom: 20px;
        border-bottom: 1px solid var(--border-color);
    }
    
    .form-section:last-child {
        border-bottom: none;
        margin-bottom: 0;
    }
    
    .form-section-title {
        font-size: 16px;
        font-weight: 600;
        color: var(--text-dark);
        margin-bottom: 15px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .form-section-title i {
        color: var(--primary-color);
    }
    
    .form-group {
        margin-bottom: 20px;
    }
    
    .form-group label {
        display: block;
        margin-bottom: 8px;
        color: var(--text-dark);
        font-weight: 600;
        font-size: 14px;
    }
    
    .form-group label .required {
        color: var(--primary-color);
    }
    
    .form-control {
        width: 100%;
        padding: 12px 15px;
        border: 2px solid var(--border-color);
        border-radius: 10px;
        font-size: 14px;
        transition: all 0.3s;
    }
    
    .form-control:focus {
        outline: none;
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(233, 40, 40, 0.1);
    }
    
    textarea.form-control {
        resize: vertical;
        min-height: 80px;
    }
    
    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 15px;
    }
    
    .form-row-3 {
        display: grid;
        grid-template-columns: 1fr 1fr 1fr;
        gap: 15px;
    }
    
    .modal-footer {
        padding: 20px 25px;
        border-top: 1px solid var(--border-color);
        display: flex;
        justify-content: flex-end;
        gap: 10px;
    }
    
    .btn-secondary {
        padding: 10px 20px;
        background: var(--bg-color);
        color: var(--text-dark);
        border: none;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
    }
    
    .btn-secondary:hover {
        background: var(--border-color);
    }
    
    .btn-danger {
        padding: 10px 20px;
        background: #e74c3c;
        color: var(--white);
        border: none;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
    }
    
    .btn-danger:hover {
        background: #c0392b;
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
        
        .form-row, .form-row-3 {
            grid-template-columns: 1fr;
        }
        
        .stats-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="main-content" id="main-content">
    <div class="content-header">
        <div>
            <h1 class="page-title">Gestión de Vehículos</h1>
            <p class="page-subtitle">Administra la flota de vehículos</p>
        </div>
        <button class="btn-primary" onclick="openModalCrear()">
            <i class="fas fa-truck"></i>
            Nuevo Vehículo
        </button>
    </div>
    
    <?php if ($mensaje): ?>
    <div class="alert alert-<?php echo $tipo_mensaje; ?>">
        <i class="fas fa-<?php echo $tipo_mensaje === 'success' ? 'check-circle' : 'exclamation-circle'; ?>"></i>
        <?php echo htmlspecialchars($mensaje); ?>
    </div>
    <?php endif; ?>
    
    <!-- Stats Mini Cards -->
    <div class="stats-grid">
        <?php
        $disponible = count(array_filter($vehiculos, function($v) { return $v['estado'] === 'disponible'; }));
        $en_uso = count(array_filter($vehiculos, function($v) { return $v['estado'] === 'en_uso'; }));
        $mantenimiento = count(array_filter($vehiculos, function($v) { return $v['estado'] === 'mantenimiento'; }));
        $inactivo = count(array_filter($vehiculos, function($v) { return $v['estado'] === 'inactivo'; }));
        ?>
        <div class="stat-mini-card">
            <div class="stat-mini-icon disponible">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="stat-mini-details">
                <h4><?php echo $disponible; ?></h4>
                <p>Disponibles</p>
            </div>
        </div>
        
        <div class="stat-mini-card">
            <div class="stat-mini-icon en_uso">
                <i class="fas fa-truck-loading"></i>
            </div>
            <div class="stat-mini-details">
                <h4><?php echo $en_uso; ?></h4>
                <p>En Uso</p>
            </div>
        </div>
        
        <div class="stat-mini-card">
            <div class="stat-mini-icon mantenimiento">
                <i class="fas fa-tools"></i>
            </div>
            <div class="stat-mini-details">
                <h4><?php echo $mantenimiento; ?></h4>
                <p>Mantenimiento</p>
            </div>
        </div>
        
        <div class="stat-mini-card">
            <div class="stat-mini-icon inactivo">
                <i class="fas fa-ban"></i>
            </div>
            <div class="stat-mini-details">
                <h4><?php echo $inactivo; ?></h4>
                <p>Inactivos</p>
            </div>
        </div>
    </div>
    
    <div class="card">
        <div class="card-header">
            <h3>Lista de Vehículos</h3>
            <span style="color: var(--text-light); font-size: 14px;">
                Total: <?php echo count($vehiculos); ?> vehículos
            </span>
        </div>
        <div class="card-body">
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" id="searchInput" placeholder="Buscar por marca, modelo o matrícula..." onkeyup="filterTable()">
            </div>
            
            <div class="table-responsive">
                <table class="data-table" id="vehiculosTable">
                    <thead>
                        <tr>
                            <th>Vehículo</th>
                            <th>Tipo</th>
                            <th>Capacidad</th>
                            <th>Kilometraje</th>
                            <th>Estado</th>
                            <th>Alertas</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($vehiculos as $vehiculo): 
                            // Verificar alertas
                            $alertas = [];
                            $hoy = date('Y-m-d');
                            if ($vehiculo['seguro_vencimiento'] && $vehiculo['seguro_vencimiento'] <= date('Y-m-d', strtotime('+30 days'))) {
                                $alertas[] = 'Seguro';
                            }
                            if ($vehiculo['itv_vencimiento'] && $vehiculo['itv_vencimiento'] <= date('Y-m-d', strtotime('+30 days'))) {
                                $alertas[] = 'ITV';
                            }
                            if ($vehiculo['proxima_revision'] && $vehiculo['proxima_revision'] <= date('Y-m-d', strtotime('+15 days'))) {
                                $alertas[] = 'Revisión';
                            }
                        ?>
                        <tr>
                            <td>
                                <div class="vehicle-info">
                                    <div class="vehicle-icon">
                                        <i class="fas fa-<?php echo $vehiculo['tipo'] === 'furgoneta' ? 'shuttle-van' : 'truck'; ?>"></i>
                                    </div>
                                    <div class="vehicle-details">
                                        <div class="vehicle-name">
                                            <?php echo htmlspecialchars($vehiculo['marca'] . ' ' . $vehiculo['modelo']); ?>
                                        </div>
                                        <span class="vehicle-plate"><?php echo htmlspecialchars($vehiculo['matricula']); ?></span>
                                    </div>
                                </div>
                            </td>
                            <td><span class="badge badge-<?php echo $vehiculo['tipo']; ?>"><?php echo str_replace('_', ' ', ucfirst($vehiculo['tipo'])); ?></span></td>
                            <td>
                                <?php if ($vehiculo['capacidad_m3']): ?>
                                    <div><strong><?php echo $vehiculo['capacidad_m3']; ?> m³</strong></div>
                                <?php endif; ?>
                                <?php if ($vehiculo['capacidad_kg']): ?>
                                    <div style="font-size: 12px; color: var(--text-light);"><?php echo $vehiculo['capacidad_kg']; ?> kg</div>
                                <?php endif; ?>
                                <?php if (!$vehiculo['capacidad_m3'] && !$vehiculo['capacidad_kg']): ?>
                                    <span style="color: var(--text-light);">-</span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo number_format($vehiculo['kilometraje']); ?> km</td>
                            <td><span class="badge badge-<?php echo $vehiculo['estado']; ?>"><?php echo str_replace('_', ' ', ucfirst($vehiculo['estado'])); ?></span></td>
                            <td>
                                <?php if (count($alertas) > 0): ?>
                                    <span class="alert-badge">
                                        <i class="fas fa-exclamation-triangle"></i>
                                        <?php echo implode(', ', $alertas); ?>
                                    </span>
                                <?php else: ?>
                                    <span style="color: var(--text-light); font-size: 12px;">✓ OK</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn-icon btn-edit" title="Editar" onclick='openModalEditar(<?php echo json_encode($vehiculo); ?>)'>
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn-icon btn-delete" title="Eliminar" onclick="openModalEliminar(<?php echo $vehiculo['id']; ?>, '<?php echo htmlspecialchars($vehiculo['marca'] . ' ' . $vehiculo['modelo']); ?>')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        
                        <?php if (count($vehiculos) === 0): ?>
                        <tr>
                            <td colspan="7" style="text-align: center; padding: 40px; color: var(--text-light);">
                                <i class="fas fa-truck" style="font-size: 48px; opacity: 0.3; margin-bottom: 15px; display: block;"></i>
                                No hay vehículos registrados
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Crear Vehículo -->
<div class="modal" id="modalCrear">
    <div class="modal-content">
        <form method="POST" action="">
            <div class="modal-header">
                <h3>Crear Nuevo Vehículo</h3>
                <button type="button" class="modal-close" onclick="closeModal('modalCrear')">&times;</button>
            </div>
            <div class="modal-body">
                <!-- Información Básica -->
                <div class="form-section">
                    <div class="form-section-title">
                        <i class="fas fa-info-circle"></i>
                        Información Básica
                    </div>
                    <div class="form-row-3">
                        <div class="form-group">
                            <label>Marca <span class="required">*</span></label>
                            <input type="text" name="marca" class="form-control" required placeholder="Ej: Mercedes">
                        </div>
                        <div class="form-group">
                            <label>Modelo <span class="required">*</span></label>
                            <input type="text" name="modelo" class="form-control" required placeholder="Ej: Sprinter">
                        </div>
                        <div class="form-group">
                            <label>Matrícula <span class="required">*</span></label>
                            <input type="text" name="matricula" class="form-control" required placeholder="Ej: 1234ABC" style="text-transform: uppercase;">
                        </div>
                    </div>
                    
                    <div class="form-row-3">
                        <div class="form-group">
                            <label>Tipo</label>
                            <select name="tipo" class="form-control">
                                <option value="furgoneta">Furgoneta</option>
                                <option value="camion">Camión</option>
                                <option value="camion_grande">Camión Grande</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Año Fabricación</label>
                            <input type="number" name="ano_fabricacion" class="form-control" min="1900" max="2030" placeholder="2020">
                        </div>
                        <div class="form-group">
                            <label>Color</label>
                            <input type="text" name="color" class="form-control" placeholder="Blanco">
                        </div>
                    </div>
                </div>
                
                <!-- Capacidad -->
                <div class="form-section">
                    <div class="form-section-title">
                        <i class="fas fa-weight-hanging"></i>
                        Capacidad
                    </div>
                    <div class="form-row-3">
                        <div class="form-group">
                            <label>Capacidad (m³)</label>
                            <input type="number" name="capacidad_m3" class="form-control" step="0.01" placeholder="15.5">
                        </div>
                        <div class="form-group">
                            <label>Capacidad (kg)</label>
                            <input type="number" name="capacidad_kg" class="form-control" step="0.01" placeholder="1500">
                        </div>
                        <div class="form-group">
                            <label>Kilometraje Actual</label>
                            <input type="number" name="kilometraje" class="form-control" value="0" placeholder="50000">
                        </div>
                    </div>
                </div>
                
                <!-- Estado y Mantenimiento -->
                <div class="form-section">
                    <div class="form-section-title">
                        <i class="fas fa-wrench"></i>
                        Estado y Mantenimiento
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Estado</label>
                            <select name="estado" class="form-control">
                                <option value="disponible">Disponible</option>
                                <option value="en_uso">En Uso</option>
                                <option value="mantenimiento">Mantenimiento</option>
                                <option value="inactivo">Inactivo</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Última Revisión</label>
                            <input type="date" name="fecha_ultima_revision" class="form-control">
                        </div>
                    </div>
                    
                    <div class="form-row-3">
                        <div class="form-group">
                            <label>Próxima Revisión</label>
                            <input type="date" name="proxima_revision" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>Vencimiento Seguro</label>
                            <input type="date" name="seguro_vencimiento" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>Vencimiento ITV</label>
                            <input type="date" name="itv_vencimiento" class="form-control">
                        </div>
                    </div>
                </div>
                
                <!-- Notas -->
                <div class="form-section">
                    <div class="form-group">
                        <label>Notas</label>
                        <textarea name="notas" class="form-control" placeholder="Información adicional del vehículo"></textarea>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-secondary" onclick="closeModal('modalCrear')">Cancelar</button>
                <button type="submit" name="crear_vehiculo" class="btn-primary">
                    <i class="fas fa-save"></i>
                    Crear Vehículo
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Editar Vehículo -->
<div class="modal" id="modalEditar">
    <div class="modal-content">
        <form method="POST" action="">
            <input type="hidden" name="vehiculo_id" id="edit_id">
            <div class="modal-header">
                <h3>Editar Vehículo</h3>
                <button type="button" class="modal-close" onclick="closeModal('modalEditar')">&times;</button>
            </div>
            <div class="modal-body">
                <!-- Información Básica -->
                <div class="form-section">
                    <div class="form-section-title">
                        <i class="fas fa-info-circle"></i>
                        Información Básica
                    </div>
                    <div class="form-row-3">
                        <div class="form-group">
                            <label>Marca <span class="required">*</span></label>
                            <input type="text" name="marca" id="edit_marca" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Modelo <span class="required">*</span></label>
                            <input type="text" name="modelo" id="edit_modelo" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Matrícula <span class="required">*</span></label>
                            <input type="text" name="matricula" id="edit_matricula" class="form-control" required style="text-transform: uppercase;">
                        </div>
                    </div>
                    
                    <div class="form-row-3">
                        <div class="form-group">
                            <label>Tipo</label>
                            <select name="tipo" id="edit_tipo" class="form-control">
                                <option value="furgoneta">Furgoneta</option>
                                <option value="camion">Camión</option>
                                <option value="camion_grande">Camión Grande</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Año Fabricación</label>
                            <input type="number" name="ano_fabricacion" id="edit_ano_fabricacion" class="form-control" min="1900" max="2030">
                        </div>
                        <div class="form-group">
                            <label>Color</label>
                            <input type="text" name="color" id="edit_color" class="form-control">
                        </div>
                    </div>
                </div>
                
                <!-- Capacidad -->
                <div class="form-section">
                    <div class="form-section-title">
                        <i class="fas fa-weight-hanging"></i>
                        Capacidad
                    </div>
                    <div class="form-row-3">
                        <div class="form-group">
                            <label>Capacidad (m³)</label>
                            <input type="number" name="capacidad_m3" id="edit_capacidad_m3" class="form-control" step="0.01">
                        </div>
                        <div class="form-group">
                            <label>Capacidad (kg)</label>
                            <input type="number" name="capacidad_kg" id="edit_capacidad_kg" class="form-control" step="0.01">
                        </div>
                        <div class="form-group">
                            <label>Kilometraje Actual</label>
                            <input type="number" name="kilometraje" id="edit_kilometraje" class="form-control">
                        </div>
                    </div>
                </div>
                
                <!-- Estado y Mantenimiento -->
                <div class="form-section">
                    <div class="form-section-title">
                        <i class="fas fa-wrench"></i>
                        Estado y Mantenimiento
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Estado</label>
                            <select name="estado" id="edit_estado" class="form-control">
                                <option value="disponible">Disponible</option>
                                <option value="en_uso">En Uso</option>
                                <option value="mantenimiento">Mantenimiento</option>
                                <option value="inactivo">Inactivo</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Última Revisión</label>
                            <input type="date" name="fecha_ultima_revision" id="edit_fecha_ultima_revision" class="form-control">
                        </div>
                    </div>
                    
                    <div class="form-row-3">
                        <div class="form-group">
                            <label>Próxima Revisión</label>
                            <input type="date" name="proxima_revision" id="edit_proxima_revision" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>Vencimiento Seguro</label>
                            <input type="date" name="seguro_vencimiento" id="edit_seguro_vencimiento" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>Vencimiento ITV</label>
                            <input type="date" name="itv_vencimiento" id="edit_itv_vencimiento" class="form-control">
                        </div>
                    </div>
                </div>
                
                <!-- Notas -->
                <div class="form-section">
                    <div class="form-group">
                        <label>Notas</label>
                        <textarea name="notas" id="edit_notas" class="form-control"></textarea>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-secondary" onclick="closeModal('modalEditar')">Cancelar</button>
                <button type="submit" name="editar_vehiculo" class="btn-primary">
                    <i class="fas fa-save"></i>
                    Guardar Cambios
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Eliminar Vehículo -->
<div class="modal" id="modalEliminar">
    <div class="modal-content" style="max-width: 400px;">
        <form method="POST" action="">
            <input type="hidden" name="vehiculo_id" id="delete_id">
            <div class="modal-header">
                <h3>Eliminar Vehículo</h3>
                <button type="button" class="modal-close" onclick="closeModal('modalEliminar')">&times;</button>
            </div>
            <div class="modal-body">
                <p style="text-align: center; margin: 20px 0;">
                    <i class="fas fa-exclamation-triangle" style="font-size: 48px; color: #e74c3c;"></i>
                </p>
                <p style="text-align: center; font-size: 16px; color: var(--text-dark);">
                    ¿Estás seguro de que deseas eliminar <strong id="delete_nombre"></strong>?
                </p>
                <p style="text-align: center; font-size: 14px; color: var(--text-light); margin-top: 10px;">
                    Esta acción no se puede deshacer.
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-secondary" onclick="closeModal('modalEliminar')">Cancelar</button>
                <button type="submit" name="eliminar_vehiculo" class="btn-danger">
                    <i class="fas fa-trash"></i>
                    Eliminar
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openModalCrear() {
        document.getElementById('modalCrear').classList.add('active');
    }
    
    function openModalEditar(vehiculo) {
        document.getElementById('edit_id').value = vehiculo.id;
        document.getElementById('edit_marca').value = vehiculo.marca;
        document.getElementById('edit_modelo').value = vehiculo.modelo;
        document.getElementById('edit_matricula').value = vehiculo.matricula;
        document.getElementById('edit_tipo').value = vehiculo.tipo;
        document.getElementById('edit_capacidad_m3').value = vehiculo.capacidad_m3 || '';
        document.getElementById('edit_capacidad_kg').value = vehiculo.capacidad_kg || '';
        document.getElementById('edit_ano_fabricacion').value = vehiculo.ano_fabricacion || '';
        document.getElementById('edit_color').value = vehiculo.color || '';
        document.getElementById('edit_estado').value = vehiculo.estado;
        document.getElementById('edit_kilometraje').value = vehiculo.kilometraje || 0;
        document.getElementById('edit_fecha_ultima_revision').value = vehiculo.fecha_ultima_revision || '';
        document.getElementById('edit_proxima_revision').value = vehiculo.proxima_revision || '';
        document.getElementById('edit_seguro_vencimiento').value = vehiculo.seguro_vencimiento || '';
        document.getElementById('edit_itv_vencimiento').value = vehiculo.itv_vencimiento || '';
        document.getElementById('edit_notas').value = vehiculo.notas || '';
        document.getElementById('modalEditar').classList.add('active');
    }
    
    function openModalEliminar(id, nombre) {
        document.getElementById('delete_id').value = id;
        document.getElementById('delete_nombre').textContent = nombre;
        document.getElementById('modalEliminar').classList.add('active');
    }
    
    function closeModal(modalId) {
        document.getElementById(modalId).classList.remove('active');
    }
    
    // Cerrar modal al hacer clic fuera
    window.onclick = function(event) {
        if (event.target.classList.contains('modal')) {
            event.target.classList.remove('active');
        }
    }
    
    // Cerrar modal con ESC
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            document.querySelectorAll('.modal.active').forEach(modal => {
                modal.classList.remove('active');
            });
        }
    });
    
    // Filtrar tabla
    function filterTable() {
        const input = document.getElementById('searchInput');
        const filter = input.value.toUpperCase();
        const table = document.getElementById('vehiculosTable');
        const tr = table.getElementsByTagName('tr');
        
        for (let i = 1; i < tr.length; i++) {
            let txtValue = tr[i].textContent || tr[i].innerText;
            if (txtValue.toUpperCase().indexOf(filter) > -1) {
                tr[i].style.display = '';
            } else {
                tr[i].style.display = 'none';
            }
        }
    }
</script>

<?php include 'footer.php'; ?>