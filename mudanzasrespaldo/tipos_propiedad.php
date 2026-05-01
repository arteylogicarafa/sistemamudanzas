<?php
// tipos_propiedad.php
session_start();
require_once 'db.php';

// Verificar si está logueado
if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}

$page_title = "Tipos de Propiedad";
$mensaje = '';
$tipo_mensaje = '';

// Procesar acciones
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $conn = getConnection();
    
    // Crear nuevo tipo
    if (isset($_POST['crear_tipo'])) {
        $nombre = trim($_POST['nombre']);
        $descripcion = trim($_POST['descripcion']);
        $activo = isset($_POST['activo']) ? 1 : 0;
        $orden = $_POST['orden'];
        $numero_piso = $_POST['numero_piso'];
        
        if (empty($nombre)) {
            $mensaje = 'El nombre es obligatorio';
            $tipo_mensaje = 'error';
        } else {
            $sql = "INSERT INTO tipos_propiedad (nombre, descripcion, activo, orden, numero_piso) VALUES (?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssiii", $nombre, $descripcion, $activo, $orden, $numero_piso);
            
            if ($stmt->execute()) {
                $mensaje = 'Tipo de propiedad creado exitosamente';
                $tipo_mensaje = 'success';
            } else {
                $mensaje = 'Error al crear: ' . $conn->error;
                $tipo_mensaje = 'error';
            }
            $stmt->close();
        }
    }
    
    // Editar tipo
    if (isset($_POST['editar_tipo'])) {
        $id = $_POST['tipo_id'];
        $nombre = trim($_POST['nombre']);
        $descripcion = trim($_POST['descripcion']);
        $activo = isset($_POST['activo']) ? 1 : 0;
        $orden = $_POST['orden'];
        $numero_piso = $_POST['numero_piso'];
        
        if (empty($nombre)) {
            $mensaje = 'El nombre es obligatorio';
            $tipo_mensaje = 'error';
        } else {
            $sql = "UPDATE tipos_propiedad SET nombre=?, descripcion=?, activo=?, orden=?, numero_piso=? WHERE id=?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssiiii", $nombre, $descripcion, $activo, $orden, $numero_piso, $id);
            
            if ($stmt->execute()) {
                $mensaje = 'Tipo de propiedad actualizado exitosamente';
                $tipo_mensaje = 'success';
            } else {
                $mensaje = 'Error al actualizar: ' . $conn->error;
                $tipo_mensaje = 'error';
            }
            $stmt->close();
        }
    }
    
    // Eliminar tipo
    if (isset($_POST['eliminar_tipo'])) {
        $id = $_POST['tipo_id'];
        
        // Verificar si está en uso
        $sql_check = "SELECT COUNT(*) as total FROM cotizaciones WHERE recogida_tipo_propiedad_id = ? OR entrega_tipo_propiedad_id = ?";
        $stmt_check = $conn->prepare($sql_check);
        $stmt_check->bind_param("ii", $id, $id);
        $stmt_check->execute();
        $result_check = $stmt_check->get_result();
        $row = $result_check->fetch_assoc();
        
        if ($row['total'] > 0) {
            $mensaje = 'No se puede eliminar. Este tipo está siendo usado en ' . $row['total'] . ' cotizaciones';
            $tipo_mensaje = 'error';
        } else {
            $sql = "DELETE FROM tipos_propiedad WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $id);
            
            if ($stmt->execute()) {
                $mensaje = 'Tipo eliminado exitosamente';
                $tipo_mensaje = 'success';
            } else {
                $mensaje = 'Error al eliminar';
                $tipo_mensaje = 'error';
            }
            $stmt->close();
        }
        $stmt_check->close();
    }
    
    $conn->close();
}

// Obtener lista de tipos
$conn = getConnection();
$sql = "SELECT t.*, 
        (SELECT COUNT(*) FROM cotizaciones WHERE recogida_tipo_propiedad_id = t.id OR entrega_tipo_propiedad_id = t.id) as uso_count
        FROM tipos_propiedad t 
        ORDER BY t.orden ASC, t.nombre ASC";
$result = $conn->query($sql);
$tipos = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $tipos[] = $row;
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
    
    .tipos-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 20px;
    }
    
    .tipo-card {
        background: var(--white);
        border: 2px solid var(--border-color);
        border-radius: 12px;
        padding: 20px;
        transition: all 0.3s;
        position: relative;
    }
    
    .tipo-card:hover {
        transform: translateY(-3px);
        box-shadow: var(--shadow-lg);
        border-color: var(--primary-color);
    }
    
    .tipo-card.inactive {
        opacity: 0.6;
        background: var(--bg-color);
    }
    
    .tipo-header {
        display: flex;
        justify-content: space-between;
        align-items: start;
        margin-bottom: 12px;
    }
    
    .tipo-icon {
        width: 45px;
        height: 45px;
        border-radius: 10px;
        background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--white);
        font-size: 20px;
    }
    
    .tipo-orden {
        background: var(--bg-color);
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        color: var(--text-light);
    }
    
    .tipo-nombre {
        font-size: 18px;
        font-weight: 600;
        color: var(--text-dark);
        margin-bottom: 8px;
    }
    
    .tipo-descripcion {
        font-size: 13px;
        color: var(--text-light);
        margin-bottom: 12px;
        line-height: 1.5;
    }
    
    .tipo-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-top: 12px;
        border-top: 1px solid var(--border-color);
    }
    
    .tipo-uso {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 12px;
        color: var(--text-light);
    }
    
    .badge {
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
    }
    
    .badge-activo {
        background: rgba(39, 174, 96, 0.1);
        color: #27ae60;
    }
    
    .badge-inactivo {
        background: rgba(149, 165, 166, 0.1);
        color: #95a5a6;
    }
    
    .action-buttons {
        display: flex;
        gap: 8px;
    }
    
    .btn-icon {
        width: 32px;
        height: 32px;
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
        max-width: 600px;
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
    
    .checkbox-group {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .checkbox-group input[type="checkbox"] {
        width: 20px;
        height: 20px;
        cursor: pointer;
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
        
        .tipos-grid {
            grid-template-columns: 1fr;
        }
        
        .form-row {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="main-content" id="main-content">
    <div class="content-header">
        <div>
            <h1 class="page-title">Tipos de Propiedad</h1>
            <p class="page-subtitle">Gestiona los tipos de propiedades para cotizaciones</p>
        </div>
        <button class="btn-primary" onclick="openModalCrear()">
            <i class="fas fa-plus"></i>
            Nuevo Tipo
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
            <h3>Lista de Tipos de Propiedad</h3>
            <span style="color: var(--text-light); font-size: 14px;">
                Total: <?php echo count($tipos); ?> tipos
            </span>
        </div>
        <div class="card-body">
            <?php if (count($tipos) > 0): ?>
            <div class="tipos-grid">
                <?php foreach ($tipos as $tipo): ?>
                <div class="tipo-card <?php echo $tipo['activo'] ? '' : 'inactive'; ?>">
                    <div class="tipo-header">
                        <div class="tipo-icon">
                            <i class="fas fa-home"></i>
                        </div>
                        <div class="tipo-orden">#<?php echo $tipo['orden']; ?></div>
                    </div>
                    
                    <div class="tipo-nombre"><?php echo htmlspecialchars($tipo['nombre']); ?></div>
                    <div class="tipo-descripcion">
                        <?php echo htmlspecialchars($tipo['descripcion'] ?: 'Sin descripción'); ?>
                    </div>
                    
                    <div class="tipo-footer">
                        <div>
                            <span class="badge badge-<?php echo $tipo['activo'] ? 'activo' : 'inactivo'; ?>">
                                <?php echo $tipo['activo'] ? 'Activo' : 'Inactivo'; ?>
                            </span>
                            <div class="tipo-uso" style="margin-top: 8px;">
                                <i class="fas fa-file-invoice"></i>
                                Usado en <?php echo $tipo['uso_count']; ?> cotizaciones
                            </div>
                        </div>
                        <div class="action-buttons">
                            <button class="btn-icon btn-edit" title="Editar" onclick='openModalEditar(<?php echo json_encode($tipo); ?>)'>
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn-icon btn-delete" title="Eliminar" onclick="openModalEliminar(<?php echo $tipo['id']; ?>, '<?php echo htmlspecialchars($tipo['nombre']); ?>')">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php else: ?>
            <div style="text-align: center; padding: 40px; color: var(--text-light);">
                <i class="fas fa-home" style="font-size: 48px; opacity: 0.3; margin-bottom: 15px; display: block;"></i>
                No hay tipos de propiedad registrados
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Modal Crear -->
<div class="modal" id="modalCrear">
    <div class="modal-content">
        <form method="POST" action="">
            <div class="modal-header">
                <h3>Crear Tipo de Propiedad</h3>
                <button type="button" class="modal-close" onclick="closeModal('modalCrear')">&times;</button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label>Nombre <span class="required">*</span></label>
                    <input type="text" name="nombre" class="form-control" required placeholder="Ej: 2 Bed House">
                </div>
                
                <div class="form-group">
                    <label>Descripción</label>
                    <textarea name="descripcion" class="form-control" placeholder="Descripción del tipo de propiedad"></textarea>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Número de Piso</label>
                        <select name="numero_piso" class="form-control">
                            <option value="0">Planta Baja</option>
                            <option value="1">Piso 1</option>
                            <option value="2">Piso 2</option>
                            <option value="3">Piso 3</option>
                            <option value="4">Piso 4</option>
                            <option value="5">Piso 5</option>
                            <option value="6">Piso 6</option>
                            <option value="7">Piso 7</option>
                            <option value="8">Piso 8</option>
                            <option value="9">Piso 9</option>
                            <option value="10">Piso 10</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Orden</label>
                        <input type="number" name="orden" class="form-control" value="0" min="0">
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Estado</label>
                        <div class="checkbox-group">
                            <input type="checkbox" name="activo" id="crear_activo" checked>
                            <label for="crear_activo" style="margin: 0;">Activo</label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-secondary" onclick="closeModal('modalCrear')">Cancelar</button>
                <button type="submit" name="crear_tipo" class="btn-primary">
                    <i class="fas fa-save"></i>
                    Crear
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Editar -->
<div class="modal" id="modalEditar">
    <div class="modal-content">
        <form method="POST" action="">
            <input type="hidden" name="tipo_id" id="edit_id">
            <div class="modal-header">
                <h3>Editar Tipo de Propiedad</h3>
                <button type="button" class="modal-close" onclick="closeModal('modalEditar')">&times;</button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label>Nombre <span class="required">*</span></label>
                    <input type="text" name="nombre" id="edit_nombre" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label>Descripción</label>
                    <textarea name="descripcion" id="edit_descripcion" class="form-control"></textarea>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Número de Piso</label>
                        <select name="numero_piso" id="edit_numero_piso" class="form-control">
                            <option value="0">Planta Baja</option>
                            <option value="1">Piso 1</option>
                            <option value="2">Piso 2</option>
                            <option value="3">Piso 3</option>
                            <option value="4">Piso 4</option>
                            <option value="5">Piso 5</option>
                            <option value="6">Piso 6</option>
                            <option value="7">Piso 7</option>
                            <option value="8">Piso 8</option>
                            <option value="9">Piso 9</option>
                            <option value="10">Piso 10</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Orden</label>
                        <input type="number" name="orden" id="edit_orden" class="form-control" min="0">
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Estado</label>
                        <div class="checkbox-group">
                            <input type="checkbox" name="activo" id="edit_activo">
                            <label for="edit_activo" style="margin: 0;">Activo</label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-secondary" onclick="closeModal('modalEditar')">Cancelar</button>
                <button type="submit" name="editar_tipo" class="btn-primary">
                    <i class="fas fa-save"></i>
                    Guardar
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Eliminar -->
<div class="modal" id="modalEliminar">
    <div class="modal-content" style="max-width: 400px;">
        <form method="POST" action="">
            <input type="hidden" name="tipo_id" id="delete_id">
            <div class="modal-header">
                <h3>Eliminar Tipo</h3>
                <button type="button" class="modal-close" onclick="closeModal('modalEliminar')">&times;</button>
            </div>
            <div class="modal-body">
                <p style="text-align: center; margin: 20px 0;">
                    <i class="fas fa-exclamation-triangle" style="font-size: 48px; color: #e74c3c;"></i>
                </p>
                <p style="text-align: center; font-size: 16px; color: var(--text-dark);">
                    ¿Eliminar <strong id="delete_nombre"></strong>?
                </p>
                <p style="text-align: center; font-size: 14px; color: var(--text-light); margin-top: 10px;">
                    Esta acción no se puede deshacer.
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-secondary" onclick="closeModal('modalEliminar')">Cancelar</button>
                <button type="submit" name="eliminar_tipo" class="btn-danger">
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
    
    function openModalEditar(tipo) {
        document.getElementById('edit_id').value = tipo.id;
        document.getElementById('edit_nombre').value = tipo.nombre;
        document.getElementById('edit_descripcion').value = tipo.descripcion || '';
        document.getElementById('edit_orden').value = tipo.orden;
        document.getElementById('edit_numero_piso').value = tipo.numero_piso || '0';
        document.getElementById('edit_activo').checked = tipo.activo == 1;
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
    
    window.onclick = function(event) {
        if (event.target.classList.contains('modal')) {
            event.target.classList.remove('active');
        }
    }
    
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            document.querySelectorAll('.modal.active').forEach(modal => {
                modal.classList.remove('active');
            });
        }
    });
</script>

<?php include 'footer.php'; ?>