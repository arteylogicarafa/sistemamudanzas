<?php
// clientes.php
session_start();
require_once 'db.php';

// Verificar si está logueado
if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}

$page_title = "Gestión de Clientes";
$mensaje = '';
$tipo_mensaje = '';

// Procesar acciones
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $conn = getConnection();
    
    // Crear nuevo cliente
    if (isset($_POST['crear_cliente'])) {
        $nombre = trim($_POST['nombre']);
        $apellidos = trim($_POST['apellidos']);
        $email = trim($_POST['email']);
        $telefono = trim($_POST['telefono']);
        $telefono_alternativo = trim($_POST['telefono_alternativo']);
        $direccion_actual = trim($_POST['direccion_actual']);
        $notas = trim($_POST['notas']);
        
        if (empty($nombre) || empty($email)) {
            $mensaje = 'Por favor complete los campos obligatorios (Nombre y Email)';
            $tipo_mensaje = 'error';
        } else {
            // Verificar si el email ya existe
            $sql_check = "SELECT id FROM clientes WHERE email = ?";
            $stmt_check = $conn->prepare($sql_check);
            $stmt_check->bind_param("s", $email);
            $stmt_check->execute();
            $result_check = $stmt_check->get_result();
            
            if ($result_check->num_rows > 0) {
                $mensaje = 'El email ya está registrado';
                $tipo_mensaje = 'error';
            } else {
                $sql = "INSERT INTO clientes (nombre, apellidos, email, telefono, telefono_alternativo, direccion_actual, notas) 
                        VALUES (?, ?, ?, ?, ?, ?, ?)";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("sssssss", $nombre, $apellidos, $email, $telefono, $telefono_alternativo, $direccion_actual, $notas);
                
                if ($stmt->execute()) {
                    $mensaje = 'Cliente creado exitosamente';
                    $tipo_mensaje = 'success';
                } else {
                    $mensaje = 'Error al crear el cliente: ' . $conn->error;
                    $tipo_mensaje = 'error';
                }
                $stmt->close();
            }
            $stmt_check->close();
        }
    }
    
    // Editar cliente
    if (isset($_POST['editar_cliente'])) {
        $id = $_POST['cliente_id'];
        $nombre = trim($_POST['nombre']);
        $apellidos = trim($_POST['apellidos']);
        $email = trim($_POST['email']);
        $telefono = trim($_POST['telefono']);
        $telefono_alternativo = trim($_POST['telefono_alternativo']);
        $direccion_actual = trim($_POST['direccion_actual']);
        $notas = trim($_POST['notas']);
        
        if (empty($nombre) || empty($email)) {
            $mensaje = 'Por favor complete los campos obligatorios';
            $tipo_mensaje = 'error';
        } else {
            $sql = "UPDATE clientes SET nombre=?, apellidos=?, email=?, telefono=?, telefono_alternativo=?, direccion_actual=?, notas=? WHERE id=?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sssssssi", $nombre, $apellidos, $email, $telefono, $telefono_alternativo, $direccion_actual, $notas, $id);
            
            if ($stmt->execute()) {
                $mensaje = 'Cliente actualizado exitosamente';
                $tipo_mensaje = 'success';
            } else {
                $mensaje = 'Error al actualizar el cliente: ' . $conn->error;
                $tipo_mensaje = 'error';
            }
            $stmt->close();
        }
    }
    
    // Eliminar cliente
    if (isset($_POST['eliminar_cliente'])) {
        $id = $_POST['cliente_id'];
        
        // Verificar si tiene cotizaciones asociadas
        $sql_check = "SELECT COUNT(*) as total FROM cotizaciones WHERE cliente_id = ?";
        $stmt_check = $conn->prepare($sql_check);
        $stmt_check->bind_param("i", $id);
        $stmt_check->execute();
        $result_check = $stmt_check->get_result();
        $row = $result_check->fetch_assoc();
        
        if ($row['total'] > 0) {
            $mensaje = 'No se puede eliminar el cliente porque tiene cotizaciones asociadas';
            $tipo_mensaje = 'error';
        } else {
            $sql = "DELETE FROM clientes WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $id);
            
            if ($stmt->execute()) {
                $mensaje = 'Cliente eliminado exitosamente';
                $tipo_mensaje = 'success';
            } else {
                $mensaje = 'Error al eliminar el cliente';
                $tipo_mensaje = 'error';
            }
            $stmt->close();
        }
        $stmt_check->close();
    }
    
    $conn->close();
}

// Obtener lista de clientes
$conn = getConnection();
$sql = "SELECT c.*, 
        (SELECT COUNT(*) FROM cotizaciones WHERE cliente_id = c.id) as total_cotizaciones
        FROM clientes c 
        ORDER BY c.created_at DESC";
$result = $conn->query($sql);
$clientes = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $clientes[] = $row;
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
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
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
    
    .client-details {
        flex: 1;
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
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 600;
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
        transform: translateY(-2px);
    }
    
    .btn-icon.btn-view:hover {
        background: #3498db;
        color: var(--white);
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
        max-width: 700px;
        max-height: 90vh;
        overflow-y: auto;
        animation: modalSlide 0.3s ease;
    }
    
    @keyframes modalSlide {
        from {
            opacity: 0;
            transform: translateY(-50px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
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
        
        .form-row {
            grid-template-columns: 1fr;
        }
        
        .search-box input {
            max-width: 100%;
        }
    }
</style>

<div class="main-content" id="main-content">
    <div class="content-header">
        <div>
            <h1 class="page-title">Gestión de Clientes</h1>
            <p class="page-subtitle">Administra la base de datos de clientes</p>
        </div>
        <button class="btn-primary" onclick="openModalCrear()">
            <i class="fas fa-user-plus"></i>
            Nuevo Cliente
        </button>
    </div>
    
    <?php if ($mensaje): ?>
    <div class="alert alert-<?php echo $tipo_mensaje; ?>">
        <i class="fas fa-<?php echo $tipo_mensaje === 'success' ? 'check-circle' : 'exclamation-circle'; ?>"></i>
        <?php echo htmlspecialchars($mensaje); ?>
    </div>
    <?php endif; ?>
    
    <div class="card">
        <div class="card-header">
            <h3>Lista de Clientes</h3>
            <span style="color: var(--text-light); font-size: 14px;">
                Total: <?php echo count($clientes); ?> clientes
            </span>
        </div>
        <div class="card-body">
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" id="searchInput" placeholder="Buscar por nombre, email o teléfono..." onkeyup="filterTable()">
            </div>
            
            <div class="table-responsive">
                <table class="data-table" id="clientesTable">
                    <thead>
                        <tr>
                            <th>Cliente</th>
                            <th>Teléfonos</th>
                            <th>Dirección</th>
                            <th>Cotizaciones</th>
                            <th>Registro</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($clientes as $cliente): 
                            $iniciales = strtoupper(substr($cliente['nombre'], 0, 1));
                            if ($cliente['apellidos']) {
                                $iniciales .= strtoupper(substr($cliente['apellidos'], 0, 1));
                            }
                        ?>
                        <tr>
                            <td>
                                <div class="client-info">
                                    <div class="client-avatar"><?php echo $iniciales; ?></div>
                                    <div class="client-details">
                                        <div class="client-name">
                                            <?php echo htmlspecialchars($cliente['nombre'] . ' ' . $cliente['apellidos']); ?>
                                        </div>
                                        <div class="client-email"><?php echo htmlspecialchars($cliente['email']); ?></div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div><?php echo htmlspecialchars($cliente['telefono'] ?: '-'); ?></div>
                                <?php if ($cliente['telefono_alternativo']): ?>
                                <div style="font-size: 12px; color: var(--text-light);">
                                    Alt: <?php echo htmlspecialchars($cliente['telefono_alternativo']); ?>
                                </div>
                                <?php endif; ?>
                            </td>
                            <td style="max-width: 200px;">
                                <?php echo htmlspecialchars($cliente['direccion_actual'] ?: '-'); ?>
                            </td>
                            <td>
                                <span class="badge">
                                    <i class="fas fa-file-invoice"></i>
                                    <?php echo $cliente['total_cotizaciones']; ?>
                                </span>
                            </td>
                            <td><?php echo date('d/m/Y', strtotime($cliente['created_at'])); ?></td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn-icon btn-view" title="Ver cotizaciones" onclick="window.location.href='lista_cotizaciones.php?cliente_id=<?php echo $cliente['id']; ?>'">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="btn-icon btn-edit" title="Editar" onclick='openModalEditar(<?php echo json_encode($cliente); ?>)'>
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn-icon btn-delete" title="Eliminar" onclick="openModalEliminar(<?php echo $cliente['id']; ?>, '<?php echo htmlspecialchars($cliente['nombre'] . ' ' . $cliente['apellidos']); ?>')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Crear Cliente -->
<div class="modal" id="modalCrear">
    <div class="modal-content">
        <form method="POST" action="">
            <div class="modal-header">
                <h3>Crear Nuevo Cliente</h3>
                <button type="button" class="modal-close" onclick="closeModal('modalCrear')">&times;</button>
            </div>
            <div class="modal-body">
                <div class="form-row">
                    <div class="form-group">
                        <label>Nombre <span class="required">*</span></label>
                        <input type="text" name="nombre" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Apellidos</label>
                        <input type="text" name="apellidos" class="form-control">
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Email <span class="required">*</span></label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Teléfono Principal</label>
                        <input type="text" name="telefono" class="form-control" placeholder="+34 600 000 000">
                    </div>
                    <div class="form-group">
                        <label>Teléfono Alternativo</label>
                        <input type="text" name="telefono_alternativo" class="form-control" placeholder="+34 600 000 000">
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Dirección Actual</label>
                    <textarea name="direccion_actual" class="form-control" placeholder="Dirección completa del cliente"></textarea>
                </div>
                
                <div class="form-group">
                    <label>Notas</label>
                    <textarea name="notas" class="form-control" placeholder="Información adicional del cliente"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-secondary" onclick="closeModal('modalCrear')">Cancelar</button>
                <button type="submit" name="crear_cliente" class="btn-primary">
                    <i class="fas fa-save"></i>
                    Crear Cliente
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Editar Cliente -->
<div class="modal" id="modalEditar">
    <div class="modal-content">
        <form method="POST" action="">
            <input type="hidden" name="cliente_id" id="edit_id">
            <div class="modal-header">
                <h3>Editar Cliente</h3>
                <button type="button" class="modal-close" onclick="closeModal('modalEditar')">&times;</button>
            </div>
            <div class="modal-body">
                <div class="form-row">
                    <div class="form-group">
                        <label>Nombre <span class="required">*</span></label>
                        <input type="text" name="nombre" id="edit_nombre" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Apellidos</label>
                        <input type="text" name="apellidos" id="edit_apellidos" class="form-control">
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Email <span class="required">*</span></label>
                    <input type="email" name="email" id="edit_email" class="form-control" required>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Teléfono Principal</label>
                        <input type="text" name="telefono" id="edit_telefono" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Teléfono Alternativo</label>
                        <input type="text" name="telefono_alternativo" id="edit_telefono_alternativo" class="form-control">
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Dirección Actual</label>
                    <textarea name="direccion_actual" id="edit_direccion_actual" class="form-control"></textarea>
                </div>
                
                <div class="form-group">
                    <label>Notas</label>
                    <textarea name="notas" id="edit_notas" class="form-control"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-secondary" onclick="closeModal('modalEditar')">Cancelar</button>
                <button type="submit" name="editar_cliente" class="btn-primary">
                    <i class="fas fa-save"></i>
                    Guardar Cambios
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Eliminar Cliente -->
<div class="modal" id="modalEliminar">
    <div class="modal-content" style="max-width: 400px;">
        <form method="POST" action="">
            <input type="hidden" name="cliente_id" id="delete_id">
            <div class="modal-header">
                <h3>Eliminar Cliente</h3>
                <button type="button" class="modal-close" onclick="closeModal('modalEliminar')">&times;</button>
            </div>
            <div class="modal-body">
                <p style="text-align: center; margin: 20px 0;">
                    <i class="fas fa-exclamation-triangle" style="font-size: 48px; color: #e74c3c;"></i>
                </p>
                <p style="text-align: center; font-size: 16px; color: var(--text-dark);">
                    ¿Estás seguro de que deseas eliminar a <strong id="delete_nombre"></strong>?
                </p>
                <p style="text-align: center; font-size: 14px; color: var(--text-light); margin-top: 10px;">
                    Esta acción no se puede deshacer.
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-secondary" onclick="closeModal('modalEliminar')">Cancelar</button>
                <button type="submit" name="eliminar_cliente" class="btn-danger">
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
    
    function openModalEditar(cliente) {
        document.getElementById('edit_id').value = cliente.id;
        document.getElementById('edit_nombre').value = cliente.nombre;
        document.getElementById('edit_apellidos').value = cliente.apellidos || '';
        document.getElementById('edit_email').value = cliente.email;
        document.getElementById('edit_telefono').value = cliente.telefono || '';
        document.getElementById('edit_telefono_alternativo').value = cliente.telefono_alternativo || '';
        document.getElementById('edit_direccion_actual').value = cliente.direccion_actual || '';
        document.getElementById('edit_notas').value = cliente.notas || '';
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
        const table = document.getElementById('clientesTable');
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