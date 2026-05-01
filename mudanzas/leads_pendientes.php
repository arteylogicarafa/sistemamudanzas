<?php
// leads_pendientes.php
session_start();
require_once 'db.php';

// Verificar si está logueado
if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}

$page_title = "Leads Pendientes";

// Procesar eliminación de lead
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['eliminar_lead'])) {
    $lead_id = intval($_POST['lead_id']);
    
    $conn_temp = getConnection();
    $stmt = $conn_temp->prepare("DELETE FROM leads_contacto WHERE id = ?");
    $stmt->bind_param("i", $lead_id);
    
    if ($stmt->execute()) {
        $mensaje_exito = "Lead eliminado correctamente";
    } else {
        $mensaje_error = "Error al eliminar el lead";
    }
    
    $stmt->close();
    $conn_temp->close();
}

// Obtener leads
$conn = getConnection();

// Total de leads no completados
$sql_count_leads = "SELECT COUNT(*) as total FROM leads_contacto WHERE completado = 0";
$result_count_leads = $conn->query($sql_count_leads);
$total_leads_pendientes = $result_count_leads ? $result_count_leads->fetch_assoc()['total'] : 0;

// Obtener todos los leads pendientes
$sql_leads = "SELECT 
    id,
    nombre,
    apellidos,
    email,
    telefono,
    telefono_alternativo,
    notas,
    origen_direccion,
    origen_localidad,
    origen_codigo_postal,
    destino_direccion,
    destino_localidad,
    destino_codigo_postal,
    fecha_mudanza,
    hora_mudanza,
    sin_fecha,
    items_seleccionados,
    fecha_registro,
    ip_address,
    completado
FROM leads_contacto
WHERE completado = 0
ORDER BY fecha_registro DESC";
$result_leads = $conn->query($sql_leads);
$leads_pendientes = [];
if ($result_leads && $result_leads->num_rows > 0) {
    while ($row = $result_leads->fetch_assoc()) {
        $leads_pendientes[] = $row;
    }
}

$conn->close();

// Abrir nueva conexión para obtener catálogo de items con precios
$conn2 = getConnection();
$sql_items = "SELECT id, nombre, precio_base FROM items_mudanza WHERE activo = 1";
$result_items = $conn2->query($sql_items);
$catalogo_items = [];
if ($result_items && $result_items->num_rows > 0) {
    while ($item = $result_items->fetch_assoc()) {
        $catalogo_items[$item['id']] = $item;
    }
}
$conn2->close();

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
        display: flex;
        align-items: center;
        gap: 15px;
    }
    
    .page-subtitle {
        font-size: 14px;
        color: var(--text-light);
    }
    
    .stat-badge {
        background: linear-gradient(135deg, #f39c12, #e67e22);
        color: white;
        padding: 12px 24px;
        border-radius: 25px;
        font-weight: 600;
        font-size: 18px;
    }
    
    .dashboard-card {
        background: var(--white);
        border-radius: 15px;
        box-shadow: var(--shadow);
        overflow: hidden;
    }
    
    .card-header {
        padding: 25px 30px;
        border-bottom: 1px solid var(--border-color);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .card-header h3 {
        margin: 0;
        color: var(--text-dark);
        font-size: 20px;
    }
    
    .card-body {
        padding: 0;
    }
    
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
        padding: 15px 20px;
        text-align: left;
        font-size: 12px;
        font-weight: 700;
        color: #7f8c8d;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 2px solid #ecf0f1;
    }
    
    .data-table td {
        padding: 20px;
        border-bottom: 1px solid #ecf0f1;
    }
    
    .data-table tbody tr {
        transition: all 0.3s;
    }
    
    .data-table tbody tr:hover {
        background: #f8f9fa;
    }
    
    .client-info {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    
    .client-avatar {
        width: 45px;
        height: 45px;
        border-radius: 50%;
        background: linear-gradient(135deg, #3498db, #2980b9);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: bold;
        font-size: 18px;
        flex-shrink: 0;
    }
    
    .client-name {
        font-weight: 600;
        color: #2c3e50;
        font-size: 15px;
    }
    
    .client-email {
        font-size: 13px;
        color: #95a5a6;
    }
    
    .action-buttons {
        display: flex;
        gap: 8px;
    }
    
    .btn-icon {
        padding: 8px 12px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.3s;
        background: #3498db;
        color: white;
        font-size: 14px;
    }
    
    .btn-icon:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(52, 152, 219, 0.3);
    }
    
    .btn-icon.btn-success {
        background: #27ae60;
    }
    
    .btn-icon.btn-success:hover {
        box-shadow: 0 4px 12px rgba(39, 174, 96, 0.3);
    }
    
    .btn-icon.btn-danger {
        background: #e74c3c;
    }
    
    .btn-icon.btn-danger:hover {
        box-shadow: 0 4px 12px rgba(231, 76, 60, 0.3);
    }
    
    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: #95a5a6;
    }
    
    .empty-state i {
        font-size: 64px;
        margin-bottom: 20px;
        opacity: 0.5;
    }
    
    .empty-state p {
        font-size: 16px;
        margin: 10px 0;
    }
    
    .badge {
        padding: 6px 12px;
        border-radius: 12px;
        font-size: 12px;
        font-weight: 600;
    }
    
    .contact-info {
        font-size: 13px;
        line-height: 1.8;
    }
    
    .contact-info i {
        width: 18px;
        text-align: center;
        margin-right: 8px;
    }
    
    .contact-info a {
        text-decoration: none;
        transition: all 0.3s;
    }
    
    .contact-info a:hover {
        text-decoration: underline;
    }
    
    /* Notas badge */
    .notas-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        background: #fff8e1;
        border: 1px solid #ffe082;
        color: #f57f17;
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        max-width: 180px;
    }
    .notas-badge span {
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .notas-empty {
        color: #bdc3c7;
        font-size: 12px;
        font-style: italic;
    }
    
    /* Botón ver detalle */
    .btn-icon.btn-detail {
        background: #2c3e50;
    }
    .btn-icon.btn-detail:hover {
        box-shadow: 0 4px 12px rgba(44, 62, 80, 0.4);
    }
    
    /* Modal overlay */
    .modal-overlay {
        display: none;
        position: fixed;
        top: 0; left: 0; right: 0; bottom: 0;
        background: rgba(0,0,0,0.5);
        z-index: 10000;
        justify-content: center;
        align-items: center;
        padding: 20px;
    }
    .modal-overlay.active {
        display: flex;
    }
    .modal-content {
        background: white;
        border-radius: 16px;
        width: 100%;
        max-width: 750px;
        max-height: 90vh;
        overflow-y: auto;
        box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        animation: modalIn 0.3s ease;
    }
    @keyframes modalIn {
        from { transform: scale(0.95); opacity: 0; }
        to { transform: scale(1); opacity: 1; }
    }
    .modal-header {
        padding: 25px 30px;
        border-bottom: 1px solid #ecf0f1;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .modal-header h2 {
        margin: 0;
        font-size: 20px;
        color: #2c3e50;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .modal-close {
        background: #ecf0f1;
        border: none;
        width: 36px;
        height: 36px;
        border-radius: 50%;
        font-size: 18px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s;
        color: #7f8c8d;
    }
    .modal-close:hover {
        background: #e74c3c;
        color: white;
    }
    .modal-body {
        padding: 25px 30px;
    }
    .detail-section {
        margin-bottom: 25px;
    }
    .detail-section h3 {
        font-size: 15px;
        color: #7f8c8d;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 12px;
        display: flex;
        align-items: center;
        gap: 8px;
        border-bottom: 1px solid #f0f0f0;
        padding-bottom: 8px;
    }
    .detail-row {
        display: flex;
        padding: 6px 0;
    }
    .detail-label {
        font-weight: 600;
        color: #555;
        min-width: 160px;
        font-size: 14px;
    }
    .detail-value {
        color: #2c3e50;
        font-size: 14px;
    }
    .notas-box-modal {
        background: #fffbeb;
        border: 1px solid #f0e4b8;
        border-radius: 8px;
        padding: 15px;
        font-size: 14px;
        color: #665415;
        line-height: 1.6;
        white-space: pre-wrap;
    }
    .items-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 14px;
    }
    .items-table th {
        background: #f8f9fa;
        padding: 10px 15px;
        text-align: left;
        font-size: 12px;
        color: #7f8c8d;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 2px solid #ecf0f1;
    }
    .items-table td {
        padding: 10px 15px;
        border-bottom: 1px solid #f0f0f0;
        color: #2c3e50;
    }
    .items-table tr:last-child td {
        border-bottom: none;
    }
    .items-table .text-right {
        text-align: right;
    }
    .total-row {
        background: #f0faf0;
        border-top: 2px solid #27ae60;
    }
    .total-row td {
        font-weight: 700;
        font-size: 16px;
        color: #27ae60 !important;
        border-bottom: none !important;
    }
    .sin-items {
        text-align: center;
        padding: 20px;
        color: #95a5a6;
        font-style: italic;
    }
</style>

<div class="main-content" id="main-content">
    <!-- Header -->
    <div class="content-header">
        <div>
            <h1 class="page-title">
                <i class="fas fa-user-clock" style="color: #f39c12;"></i>
                Leads Pendientes
            </h1>
            <p class="page-subtitle">Personas que completaron datos de contacto pero no finalizaron el proceso</p>
        </div>
        <div class="stat-badge">
            <?php echo $total_leads_pendientes; ?> pendientes
        </div>
    </div>
    
    <!-- Mensajes de éxito/error -->
    <?php if (isset($mensaje_exito)): ?>
    <div style="background: #d4edda; border: 1px solid #c3e6cb; color: #155724; padding: 15px 20px; border-radius: 8px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
        <i class="fas fa-check-circle" style="font-size: 20px;"></i>
        <span><?php echo htmlspecialchars($mensaje_exito); ?></span>
    </div>
    <?php endif; ?>
    
    <?php if (isset($mensaje_error)): ?>
    <div style="background: #f8d7da; border: 1px solid #f5c6cb; color: #721c24; padding: 15px 20px; border-radius: 8px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
        <i class="fas fa-exclamation-circle" style="font-size: 20px;"></i>
        <span><?php echo htmlspecialchars($mensaje_error); ?></span>
    </div>
    <?php endif; ?>
    
    <!-- Tabla de Leads -->
    <div class="dashboard-card">
        <div class="card-body">
            <?php if (empty($leads_pendientes)): ?>
                <div class="empty-state">
                    <i class="fas fa-inbox"></i>
                    <p style="font-size: 18px; font-weight: 600; color: #2c3e50;">No hay leads pendientes</p>
                    <p>Cuando alguien complete el formulario de contacto sin finalizar, aparecerá aquí</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th style="min-width: 200px;">Cliente</th>
                                <th style="min-width: 220px;">Contacto</th>
                                <th style="min-width: 180px;">Origen</th>
                                <th style="min-width: 180px;">Destino</th>
                                <th style="min-width: 140px;">Fecha Mudanza</th>
                                <th style="min-width: 130px;">Notas</th>
                                <th style="min-width: 150px;">Registrado</th>
                                <th style="min-width: 120px; text-align: center;">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($leads_pendientes as $lead): ?>
                            <tr>
                                <td>
                                    <div class="client-info">
                                        <div class="client-avatar">
                                            <?php echo strtoupper(substr($lead['nombre'], 0, 1)); ?>
                                        </div>
                                        <div>
                                            <div class="client-name">
                                                <?php echo htmlspecialchars($lead['nombre'] . ' ' . $lead['apellidos']); ?>
                                            </div>
                                            <div class="client-email">
                                                Lead #<?php echo $lead['id']; ?>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="contact-info">
                                        <div>
                                            <i class="fas fa-envelope" style="color: #3498db;"></i>
                                            <a href="mailto:<?php echo htmlspecialchars($lead['email']); ?>" style="color: #3498db;">
                                                <?php echo htmlspecialchars($lead['email']); ?>
                                            </a>
                                        </div>
                                        <div>
                                            <i class="fas fa-phone" style="color: #27ae60;"></i>
                                            <a href="tel:<?php echo htmlspecialchars($lead['telefono']); ?>" style="color: #27ae60;">
                                                <?php echo htmlspecialchars($lead['telefono']); ?>
                                            </a>
                                        </div>
                                        <?php if (!empty($lead['telefono_alternativo'])): ?>
                                        <div>
                                            <i class="fas fa-phone-alt" style="color: #95a5a6;"></i>
                                            <span style="color: #7f8c8d;"><?php echo htmlspecialchars($lead['telefono_alternativo']); ?></span>
                                        </div>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td>
                                    <div style="font-size: 14px;">
                                        <div style="font-weight: 600; color: #2c3e50; margin-bottom: 4px;">
                                            <?php echo htmlspecialchars($lead['origen_localidad']); ?>
                                        </div>
                                        <div style="color: #7f8c8d; font-size: 13px;">
                                            <?php echo htmlspecialchars($lead['origen_direccion']); ?>
                                        </div>
                                        <div style="color: #95a5a6; font-size: 12px;">
                                            CP: <?php echo htmlspecialchars($lead['origen_codigo_postal']); ?>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div style="font-size: 14px;">
                                        <div style="font-weight: 600; color: #2c3e50; margin-bottom: 4px;">
                                            <?php echo htmlspecialchars($lead['destino_localidad']); ?>
                                        </div>
                                        <div style="color: #7f8c8d; font-size: 13px;">
                                            <?php echo htmlspecialchars($lead['destino_direccion']); ?>
                                        </div>
                                        <div style="color: #95a5a6; font-size: 12px;">
                                            CP: <?php echo htmlspecialchars($lead['destino_codigo_postal']); ?>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <?php if (!empty($lead['fecha_mudanza']) && !$lead['sin_fecha']): ?>
                                        <div style="font-size: 14px;">
                                            <div style="font-weight: 600; color: #2c3e50;">
                                                <?php echo date('d/m/Y', strtotime($lead['fecha_mudanza'])); ?>
                                            </div>
                                            <div style="color: #7f8c8d; font-size: 13px;">
                                                <?php echo htmlspecialchars($lead['hora_mudanza']); ?>
                                            </div>
                                        </div>
                                    <?php else: ?>
                                        <span class="badge" style="background: #ecf0f1; color: #7f8c8d;">Sin fecha</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if (!empty($lead['notas'])): ?>
                                        <div class="notas-badge" title="<?php echo htmlspecialchars($lead['notas']); ?>">
                                            <i class="fas fa-sticky-note"></i>
                                            <span><?php echo htmlspecialchars(mb_strimwidth($lead['notas'], 0, 30, '...')); ?></span>
                                        </div>
                                    <?php else: ?>
                                        <span class="notas-empty">Sin notas</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div style="font-size: 14px;">
                                        <div style="font-weight: 600; color: #2c3e50;">
                                            <?php echo date('d/m/Y', strtotime($lead['fecha_registro'])); ?>
                                        </div>
                                        <div style="color: #7f8c8d; font-size: 13px;">
                                            <?php echo date('H:i', strtotime($lead['fecha_registro'])); ?>
                                        </div>
                                        <div style="color: #95a5a6; font-size: 12px;">
                                            <?php 
                                            $diff = time() - strtotime($lead['fecha_registro']);
                                            if ($diff < 3600) {
                                                echo 'Hace ' . floor($diff / 60) . ' min';
                                            } elseif ($diff < 86400) {
                                                echo 'Hace ' . floor($diff / 3600) . ' horas';
                                            } else {
                                                echo 'Hace ' . floor($diff / 86400) . ' días';
                                            }
                                            ?>
                                        </div>
                                    </div>
                                </td>
                                <td style="text-align: center;">
                                    <div class="action-buttons" style="justify-content: center;">
                                        <?php
                                        // Preparar datos de items para el modal
                                        $items_lead = [];
                                        $monto_total = 0;
                                        if (!empty($lead['items_seleccionados'])) {
                                            $items_json = json_decode($lead['items_seleccionados'], true);
                                            if (is_array($items_json)) {
                                                foreach ($items_json as $item_id => $cantidad) {
                                                    if ($cantidad > 0 && isset($catalogo_items[$item_id])) {
                                                        $nombre_item = $catalogo_items[$item_id]['nombre'];
                                                        $precio = floatval($catalogo_items[$item_id]['precio_base']);
                                                        $subtotal = $precio * $cantidad;
                                                        $monto_total += $subtotal;
                                                        $items_lead[] = [
                                                            'nombre' => $nombre_item,
                                                            'cantidad' => $cantidad,
                                                            'precio' => $precio,
                                                            'subtotal' => $subtotal
                                                        ];
                                                    }
                                                }
                                            }
                                        }
                                        ?>
                                        <button onclick='verDetalle(<?php echo json_encode([
                                            "id" => $lead["id"],
                                            "nombre" => $lead["nombre"] . " " . $lead["apellidos"],
                                            "email" => $lead["email"],
                                            "telefono" => $lead["telefono"],
                                            "telefono_alt" => $lead["telefono_alternativo"],
                                            "notas" => $lead["notas"],
                                            "origen" => $lead["origen_direccion"] . ", " . $lead["origen_localidad"] . " (" . $lead["origen_codigo_postal"] . ")",
                                            "destino" => $lead["destino_direccion"] . ", " . $lead["destino_localidad"] . " (" . $lead["destino_codigo_postal"] . ")",
                                            "fecha" => (!empty($lead["fecha_mudanza"]) && !$lead["sin_fecha"]) ? date("d/m/Y", strtotime($lead["fecha_mudanza"])) . " - " . $lead["hora_mudanza"] : "Sin fecha definida",
                                            "items" => $items_lead,
                                            "monto_total" => $monto_total,
                                            "fecha_registro" => date("d/m/Y H:i", strtotime($lead["fecha_registro"]))
                                        ], JSON_HEX_APOS | JSON_HEX_QUOT); ?>)'
                                                class="btn-icon btn-detail" 
                                                title="Ver detalle completo"
                                                style="border: none; cursor: pointer;">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <a href="mailto:<?php echo htmlspecialchars($lead['email']); ?>" 
                                           class="btn-icon" 
                                           title="Enviar email"
                                           style="text-decoration: none;">
                                            <i class="fas fa-envelope"></i>
                                        </a>
                                        <a href="tel:<?php echo htmlspecialchars($lead['telefono']); ?>" 
                                           class="btn-icon btn-success" 
                                           title="Llamar"
                                           style="text-decoration: none;">
                                            <i class="fas fa-phone"></i>
                                        </a>
                                        <button onclick="confirmarEliminacion(<?php echo $lead['id']; ?>, '<?php echo htmlspecialchars($lead['nombre'] . ' ' . $lead['apellidos'], ENT_QUOTES); ?>')" 
                                                class="btn-icon btn-danger" 
                                                title="Eliminar lead"
                                                style="border: none; cursor: pointer;">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Formulario oculto para eliminar -->
<form id="formEliminar" method="POST" style="display: none;">
    <input type="hidden" name="eliminar_lead" value="1">
    <input type="hidden" name="lead_id" id="lead_id_eliminar">
</form>

<!-- Modal de detalle del lead -->
<div class="modal-overlay" id="modalDetalle" onclick="if(event.target===this)cerrarModal()">
    <div class="modal-content">
        <div class="modal-header">
            <h2><i class="fas fa-user-circle" style="color: #2c3e50;"></i> <span id="modal-nombre"></span></h2>
            <button class="modal-close" onclick="cerrarModal()">&times;</button>
        </div>
        <div class="modal-body">
            <!-- Datos de contacto -->
            <div class="detail-section">
                <h3><i class="fas fa-address-card" style="color: #3498db;"></i> Datos de Contacto</h3>
                <div class="detail-row">
                    <span class="detail-label">Email:</span>
                    <span class="detail-value" id="modal-email"></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Teléfono:</span>
                    <span class="detail-value" id="modal-telefono"></span>
                </div>
                <div class="detail-row" id="modal-tel-alt-row">
                    <span class="detail-label">Tel. Alternativo:</span>
                    <span class="detail-value" id="modal-telefono-alt"></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Fecha registro:</span>
                    <span class="detail-value" id="modal-fecha-registro"></span>
                </div>
            </div>
            
            <!-- Datos de mudanza -->
            <div class="detail-section">
                <h3><i class="fas fa-truck-moving" style="color: #e67e22;"></i> Datos de la Mudanza</h3>
                <div class="detail-row">
                    <span class="detail-label">Origen:</span>
                    <span class="detail-value" id="modal-origen"></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Destino:</span>
                    <span class="detail-value" id="modal-destino"></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Fecha mudanza:</span>
                    <span class="detail-value" id="modal-fecha"></span>
                </div>
            </div>
            
            <!-- Notas -->
            <div class="detail-section" id="modal-notas-section">
                <h3><i class="fas fa-sticky-note" style="color: #f39c12;"></i> Notas del Cliente</h3>
                <div class="notas-box-modal" id="modal-notas"></div>
            </div>
            
            <!-- Items seleccionados -->
            <div class="detail-section" id="modal-items-section">
                <h3><i class="fas fa-boxes" style="color: #27ae60;"></i> Artículos Seleccionados</h3>
                <div id="modal-items-container"></div>
            </div>
        </div>
    </div>
</div>

<script>
function confirmarEliminacion(leadId, nombreCompleto) {
    if (confirm('¿Estás seguro de que quieres eliminar el lead de "' + nombreCompleto + '"?\n\nEsta acción no se puede deshacer.')) {
        document.getElementById('lead_id_eliminar').value = leadId;
        document.getElementById('formEliminar').submit();
    }
}

function verDetalle(data) {
    document.getElementById('modal-nombre').textContent = data.nombre + ' (Lead #' + data.id + ')';
    document.getElementById('modal-email').innerHTML = '<a href="mailto:' + data.email + '" style="color:#3498db;">' + data.email + '</a>';
    document.getElementById('modal-telefono').innerHTML = '<a href="tel:' + data.telefono + '" style="color:#27ae60;">' + data.telefono + '</a>';
    document.getElementById('modal-fecha-registro').textContent = data.fecha_registro;
    
    // Tel alternativo
    var telAltRow = document.getElementById('modal-tel-alt-row');
    if (data.telefono_alt && data.telefono_alt.trim() !== '') {
        telAltRow.style.display = 'flex';
        document.getElementById('modal-telefono-alt').textContent = data.telefono_alt;
    } else {
        telAltRow.style.display = 'none';
    }
    
    // Mudanza
    document.getElementById('modal-origen').textContent = data.origen;
    document.getElementById('modal-destino').textContent = data.destino;
    document.getElementById('modal-fecha').textContent = data.fecha;
    
    // Notas
    var notasSection = document.getElementById('modal-notas-section');
    if (data.notas && data.notas.trim() !== '') {
        notasSection.style.display = 'block';
        document.getElementById('modal-notas').textContent = data.notas;
    } else {
        notasSection.style.display = 'none';
    }
    
    // Items
    var itemsSection = document.getElementById('modal-items-section');
    var itemsContainer = document.getElementById('modal-items-container');
    
    if (data.items && data.items.length > 0) {
        itemsSection.style.display = 'block';
        var html = '<table class="items-table">';
        html += '<thead><tr><th>Artículo</th><th class="text-right">Cant.</th><th class="text-right">Precio Unit.</th><th class="text-right">Subtotal</th></tr></thead>';
        html += '<tbody>';
        
        for (var i = 0; i < data.items.length; i++) {
            var item = data.items[i];
            html += '<tr>';
            html += '<td>' + item.nombre + '</td>';
            html += '<td class="text-right">' + item.cantidad + '</td>';
            html += '<td class="text-right">' + parseFloat(item.precio).toFixed(2) + ' €</td>';
            html += '<td class="text-right">' + parseFloat(item.subtotal).toFixed(2) + ' €</td>';
            html += '</tr>';
        }
        
        html += '<tr class="total-row">';
        html += '<td colspan="3" style="text-align: right;">TOTAL ESTIMADO:</td>';
        html += '<td class="text-right">' + parseFloat(data.monto_total).toFixed(2) + ' €</td>';
        html += '</tr>';
        
        html += '</tbody></table>';
        itemsContainer.innerHTML = html;
    } else {
        itemsSection.style.display = 'block';
        itemsContainer.innerHTML = '<div class="sin-items">No se seleccionaron artículos en el inventario</div>';
    }
    
    document.getElementById('modalDetalle').classList.add('active');
    document.body.style.overflow = 'hidden';
}

function cerrarModal() {
    document.getElementById('modalDetalle').classList.remove('active');
    document.body.style.overflow = '';
}

// Cerrar modal con Escape
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') cerrarModal();
});
</script>

<?php include 'footer.php'; ?>