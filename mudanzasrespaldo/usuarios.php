<?php
// usuarios.php
session_start();
require_once 'db.php';

// Verificar si está logueado y es admin
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_rol'] !== 'admin') {
    header('Location: dashboard.php');
    exit;
}

$page_title = "Gestión de Usuarios";
$mensaje = '';
$tipo_mensaje = '';

// Procesar acciones
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $conn = getConnection();
    
    // Crear nuevo usuario
    if (isset($_POST['crear_usuario'])) {
        $nombre = trim($_POST['nombre']);
        $apellidos = trim($_POST['apellidos']);
        $email = trim($_POST['email']);
        $usuario = trim($_POST['usuario']);
        $password = trim($_POST['password']);
        $rol = $_POST['rol'];
        $estado = $_POST['estado'];
        $telefono = trim($_POST['telefono']);
        
        if (empty($nombre) || empty($email) || empty($usuario) || empty($password)) {
            $mensaje = 'Por favor complete todos los campos obligatorios';
            $tipo_mensaje = 'error';
        } else {
            // Verificar si el email o usuario ya existe
            $sql_check = "SELECT id FROM usuarios WHERE email = ? OR usuario = ?";
            $stmt_check = $conn->prepare($sql_check);
            $stmt_check->bind_param("ss", $email, $usuario);
            $stmt_check->execute();
            $result_check = $stmt_check->get_result();
            
            if ($result_check->num_rows > 0) {
                $mensaje = 'El email o nombre de usuario ya está registrado';
                $tipo_mensaje = 'error';
            } else {
                // Hash del password
                $password_hash = password_hash($password, PASSWORD_DEFAULT);
                
                $sql = "INSERT INTO usuarios (nombre, apellidos, email, usuario, password, rol, estado, telefono) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("ssssssss", $nombre, $apellidos, $email, $usuario, $password_hash, $rol, $estado, $telefono);
                
                if ($stmt->execute()) {
                    $mensaje = 'Usuario creado exitosamente';
                    $tipo_mensaje = 'success';
                } else {
                    $mensaje = 'Error al crear el usuario: ' . $conn->error;
                    $tipo_mensaje = 'error';
                }
                $stmt->close();
            }
            $stmt_check->close();
        }
    }
    
    // Editar usuario
    if (isset($_POST['editar_usuario'])) {
        $id = $_POST['usuario_id'];
        $nombre = trim($_POST['nombre']);
        $apellidos = trim($_POST['apellidos']);
        $email = trim($_POST['email']);
        $usuario = trim($_POST['usuario']);
        $rol = $_POST['rol'];
        $estado = $_POST['estado'];
        $telefono = trim($_POST['telefono']);
        $password = trim($_POST['password']);
        
        if (empty($nombre) || empty($email) || empty($usuario)) {
            $mensaje = 'Por favor complete todos los campos obligatorios';
            $tipo_mensaje = 'error';
        } else {
            // Si se proporciona nueva contraseña
            if (!empty($password)) {
                $password_hash = password_hash($password, PASSWORD_DEFAULT);
                $sql = "UPDATE usuarios SET nombre=?, apellidos=?, email=?, usuario=?, password=?, rol=?, estado=?, telefono=? WHERE id=?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("ssssssssi", $nombre, $apellidos, $email, $usuario, $password_hash, $rol, $estado, $telefono, $id);
            } else {
                $sql = "UPDATE usuarios SET nombre=?, apellidos=?, email=?, usuario=?, rol=?, estado=?, telefono=? WHERE id=?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("sssssssi", $nombre, $apellidos, $email, $usuario, $rol, $estado, $telefono, $id);
            }
            
            if ($stmt->execute()) {
                $mensaje = 'Usuario actualizado exitosamente';
                $tipo_mensaje = 'success';
            } else {
                $mensaje = 'Error al actualizar el usuario: ' . $conn->error;
                $tipo_mensaje = 'error';
            }
            $stmt->close();
        }
    }
    
    // Eliminar usuario
    if (isset($_POST['eliminar_usuario'])) {
        $id = $_POST['usuario_id'];
        
        // No permitir eliminar al usuario actual
        if ($id == $_SESSION['usuario_id']) {
            $mensaje = 'No puedes eliminar tu propio usuario';
            $tipo_mensaje = 'error';
        } else {
            $sql = "DELETE FROM usuarios WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $id);
            
            if ($stmt->execute()) {
                $mensaje = 'Usuario eliminado exitosamente';
                $tipo_mensaje = 'success';
            } else {
                $mensaje = 'Error al eliminar el usuario';
                $tipo_mensaje = 'error';
            }
            $stmt->close();
        }
    }
    
    $conn->close();
}

// Obtener lista de usuarios
$conn = getConnection();
$sql = "SELECT * FROM usuarios ORDER BY fecha_registro DESC";
$result = $conn->query($sql);
$usuarios = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $usuarios[] = $row;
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
    
    .user-info {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    
    .user-avatar {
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
    
    .user-details {
        flex: 1;
    }
    
    .user-name {
        font-weight: 600;
        color: var(--text-dark);
        margin-bottom: 2px;
    }
    
    .user-email {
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
    
    .badge-admin {
        background: rgba(233, 40, 40, 0.1);
        color: var(--primary-color);
    }
    
    .badge-operador {
        background: rgba(52, 152, 219, 0.1);
        color: #3498db;
    }
    
    .badge-cliente {
        background: rgba(149, 165, 166, 0.1);
        color: #95a5a6;
    }
    
    .badge-activo {
        background: rgba(39, 174, 96, 0.1);
        color: #27ae60;
    }
    
    .badge-inactivo {
        background: rgba(231, 76, 60, 0.1);
        color: #e74c3c;
    }
    
    .badge-suspendido {
        background: rgba(243, 156, 18, 0.1);
        color: #f39c12;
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
        background: #3498db;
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
        max-width: 600px;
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
    }
</style>

<div class="main-content" id="main-content">
    <div class="content-header">
        <div>
            <h1 class="page-title">Gestión de Usuarios</h1>
            <p class="page-subtitle">Administra los usuarios del sistema</p>
        </div>
        <button class="btn-primary" onclick="openModalCrear()">
            <i class="fas fa-user-plus"></i>
            Nuevo Usuario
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
            <h3>Lista de Usuarios</h3>
            <span style="color: var(--text-light); font-size: 14px;">
                Total: <?php echo count($usuarios); ?> usuarios
            </span>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Usuario</th>
                            <th>Email</th>
                            <th>Teléfono</th>
                            <th>Rol</th>
                            <th>Estado</th>
                            <th>Registro</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($usuarios as $user): 
                            $iniciales = strtoupper(substr($user['nombre'], 0, 1));
                            if ($user['apellidos']) {
                                $iniciales .= strtoupper(substr($user['apellidos'], 0, 1));
                            }
                        ?>
                        <tr>
                            <td>
                                <div class="user-info">
                                    <div class="user-avatar"><?php echo $iniciales; ?></div>
                                    <div class="user-details">
                                        <div class="user-name">
                                            <?php echo htmlspecialchars($user['nombre'] . ' ' . $user['apellidos']); ?>
                                        </div>
                                        <div class="user-email">@<?php echo htmlspecialchars($user['usuario']); ?></div>
                                    </div>
                                </div>
                            </td>
                            <td><?php echo htmlspecialchars($user['email']); ?></td>
                            <td><?php echo htmlspecialchars($user['telefono'] ?: '-'); ?></td>
                            <td><span class="badge badge-<?php echo $user['rol']; ?>"><?php echo ucfirst($user['rol']); ?></span></td>
                            <td><span class="badge badge-<?php echo $user['estado']; ?>"><?php echo ucfirst($user['estado']); ?></span></td>
                            <td><?php echo date('d/m/Y', strtotime($user['fecha_registro'])); ?></td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn-icon btn-edit" title="Editar" onclick='openModalEditar(<?php echo json_encode($user); ?>)'>
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <?php if ($user['id'] != $_SESSION['usuario_id']): ?>
                                    <button class="btn-icon btn-delete" title="Eliminar" onclick="openModalEliminar(<?php echo $user['id']; ?>, '<?php echo htmlspecialchars($user['nombre']); ?>')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                    <?php endif; ?>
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

<!-- Modal Crear Usuario -->
<div class="modal" id="modalCrear">
    <div class="modal-content">
        <form method="POST" action="">
            <div class="modal-header">
                <h3>Crear Nuevo Usuario</h3>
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
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Email <span class="required">*</span></label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Teléfono</label>
                        <input type="text" name="telefono" class="form-control">
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Usuario <span class="required">*</span></label>
                        <input type="text" name="usuario" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Contraseña <span class="required">*</span></label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Rol <span class="required">*</span></label>
                        <select name="rol" class="form-control" required>
                            <option value="cliente">Cliente</option>
                            <option value="operador">Operador</option>
                            <option value="admin">Administrador</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Estado <span class="required">*</span></label>
                        <select name="estado" class="form-control" required>
                            <option value="activo">Activo</option>
                            <option value="inactivo">Inactivo</option>
                            <option value="suspendido">Suspendido</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-secondary" onclick="closeModal('modalCrear')">Cancelar</button>
                <button type="submit" name="crear_usuario" class="btn-primary">
                    <i class="fas fa-save"></i>
                    Crear Usuario
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Editar Usuario -->
<div class="modal" id="modalEditar">
    <div class="modal-content">
        <form method="POST" action="">
            <input type="hidden" name="usuario_id" id="edit_id">
            <div class="modal-header">
                <h3>Editar Usuario</h3>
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
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Email <span class="required">*</span></label>
                        <input type="email" name="email" id="edit_email" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Teléfono</label>
                        <input type="text" name="telefono" id="edit_telefono" class="form-control">
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Usuario <span class="required">*</span></label>
                        <input type="text" name="usuario" id="edit_usuario" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Nueva Contraseña (opcional)</label>
                        <input type="password" name="password" class="form-control" placeholder="Dejar vacío para mantener">
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Rol <span class="required">*</span></label>
                        <select name="rol" id="edit_rol" class="form-control" required>
                            <option value="cliente">Cliente</option>
                            <option value="operador">Operador</option>
                            <option value="admin">Administrador</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Estado <span class="required">*</span></label>
                        <select name="estado" id="edit_estado" class="form-control" required>
                            <option value="activo">Activo</option>
                            <option value="inactivo">Inactivo</option>
                            <option value="suspendido">Suspendido</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-secondary" onclick="closeModal('modalEditar')">Cancelar</button>
                <button type="submit" name="editar_usuario" class="btn-primary">
                    <i class="fas fa-save"></i>
                    Guardar Cambios
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Eliminar Usuario -->
<div class="modal" id="modalEliminar">
    <div class="modal-content" style="max-width: 400px;">
        <form method="POST" action="">
            <input type="hidden" name="usuario_id" id="delete_id">
            <div class="modal-header">
                <h3>Eliminar Usuario</h3>
                <button type="button" class="modal-close" onclick="closeModal('modalEliminar')">&times;</button>
            </div>
            <div class="modal-body">
                <p style="text-align: center; margin: 20px 0;">
                    <i class="fas fa-exclamation-triangle" style="font-size: 48px; color: #e74c3c;"></i>
                </p>
                <p style="text-align: center; font-size: 16px; color: var(--text-dark);">
                    ¿Estás seguro de que deseas eliminar al usuario <strong id="delete_nombre"></strong>?
                </p>
                <p style="text-align: center; font-size: 14px; color: var(--text-light); margin-top: 10px;">
                    Esta acción no se puede deshacer.
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-secondary" onclick="closeModal('modalEliminar')">Cancelar</button>
                <button type="submit" name="eliminar_usuario" class="btn-danger">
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
    
    function openModalEditar(user) {
        document.getElementById('edit_id').value = user.id;
        document.getElementById('edit_nombre').value = user.nombre;
        document.getElementById('edit_apellidos').value = user.apellidos || '';
        document.getElementById('edit_email').value = user.email;
        document.getElementById('edit_telefono').value = user.telefono || '';
        document.getElementById('edit_usuario').value = user.usuario;
        document.getElementById('edit_rol').value = user.rol;
        document.getElementById('edit_estado').value = user.estado;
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
</script>

<?php include 'footer.php'; ?>