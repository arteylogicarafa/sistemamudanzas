<?php
// categorias_items.php
session_start();
require_once 'db.php';

if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}

$page_title = "Categorías de Items";
$mensaje = '';
$tipo_mensaje = '';

// Procesar acciones
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $conn = getConnection();
    
    // Crear categoría
    if (isset($_POST['crear_categoria'])) {
        $nombre = trim($_POST['nombre']);
        $icono = trim($_POST['icono']);
        $activo = isset($_POST['activo']) ? 1 : 0;
        $orden = $_POST['orden'];
        
        if (empty($nombre)) {
            $mensaje = 'El nombre es obligatorio';
            $tipo_mensaje = 'error';
        } else {
            $sql = "INSERT INTO categorias_items (nombre, icono, activo, orden) VALUES (?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssii", $nombre, $icono, $activo, $orden);
            
            if ($stmt->execute()) {
                $mensaje = 'Categoría creada exitosamente';
                $tipo_mensaje = 'success';
            } else {
                $mensaje = 'Error al crear: ' . $conn->error;
                $tipo_mensaje = 'error';
            }
            $stmt->close();
        }
    }
    
    // Editar categoría
    if (isset($_POST['editar_categoria'])) {
        $id = $_POST['categoria_id'];
        $nombre = trim($_POST['nombre']);
        $icono = trim($_POST['icono']);
        $activo = isset($_POST['activo']) ? 1 : 0;
        $orden = $_POST['orden'];
        
        if (empty($nombre)) {
            $mensaje = 'El nombre es obligatorio';
            $tipo_mensaje = 'error';
        } else {
            $sql = "UPDATE categorias_items SET nombre=?, icono=?, activo=?, orden=? WHERE id=?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssiii", $nombre, $icono, $activo, $orden, $id);
            
            if ($stmt->execute()) {
                $mensaje = 'Categoría actualizada exitosamente';
                $tipo_mensaje = 'success';
            } else {
                $mensaje = 'Error al actualizar: ' . $conn->error;
                $tipo_mensaje = 'error';
            }
            $stmt->close();
        }
    }
    
    // Eliminar categoría
    if (isset($_POST['eliminar_categoria'])) {
        $id = $_POST['categoria_id'];
        
        // Verificar si tiene items asociados
        $sql_check = "SELECT COUNT(*) as total FROM items_mudanza WHERE categoria_id = ?";
        $stmt_check = $conn->prepare($sql_check);
        $stmt_check->bind_param("i", $id);
        $stmt_check->execute();
        $result_check = $stmt_check->get_result();
        $row = $result_check->fetch_assoc();
        
        if ($row['total'] > 0) {
            $mensaje = 'No se puede eliminar. Esta categoría tiene ' . $row['total'] . ' items asociados';
            $tipo_mensaje = 'error';
        } else {
            $sql = "DELETE FROM categorias_items WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $id);
            
            if ($stmt->execute()) {
                $mensaje = 'Categoría eliminada exitosamente';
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

// Obtener categorías
$conn = getConnection();
$sql = "SELECT c.*, 
        (SELECT COUNT(*) FROM items_mudanza WHERE categoria_id = c.id) as items_count
        FROM categorias_items c 
        ORDER BY c.orden ASC, c.nombre ASC";
$result = $conn->query($sql);
$categorias = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $categorias[] = $row;
    }
}
$conn->close();

// Iconos disponibles para las categorías
$iconos_disponibles = [
    'salon' => 'fa-couch',
    'comedor' => 'fa-utensils',
    'cocina' => 'fa-blender',
    'oficina' => 'fa-briefcase',
    'dormitorios' => 'fa-bed',
    'banos' => 'fa-bath',
    'jardin' => 'fa-tree',
    'cajas' => 'fa-box',
    'habitacion_infantil' => 'fa-baby',
    'terraza' => 'fa-umbrella-beach',
    'garaje' => 'fa-warehouse',
    'electrodomesticos' => 'fa-plug'
];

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
    
    .categorias-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 20px;
    }
    
    .categoria-card {
        background: var(--white);
        border: 2px solid var(--border-color);
        border-radius: 12px;
        padding: 20px;
        transition: all 0.3s;
        position: relative;
    }
    
    .categoria-card:hover {
        transform: translateY(-3px);
        box-shadow: var(--shadow-lg);
        border-color: var(--primary-color);
    }
    
    .categoria-card.inactive {
        opacity: 0.6;
        background: var(--bg-color);
    }
    
    .categoria-header {
        display: flex;
        justify-content: space-between;
        align-items: start;
        margin-bottom: 15px;
    }
    
    .categoria-icon {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--white);
        font-size: 22px;
    }
    
    .categoria-orden {
        background: var(--bg-color);
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        color: var(--text-light);
    }
    
    .categoria-nombre {
        font-size: 18px;
        font-weight: 600;
        color: var(--text-dark);
        margin-bottom: 12px;
    }
    
    .categoria-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-top: 12px;
        border-top: 1px solid var(--border-color);
    }
    
    .categoria-items {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 13px;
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
    
    /* Icon selector */
    .icon-selector {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 10px;
        margin-top: 10px;
    }
    
    .icon-option {
        padding: 15px;
        border: 2px solid var(--border-color);
        border-radius: 8px;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s;
        font-size: 24px;
        color: var(--text-dark);
    }
    
    .icon-option:hover {
        border-color: var(--primary-color);
        background: rgba(233, 40, 40, 0.05);
    }
    
    .icon-option.selected {
        border-color: var(--primary-color);
        background: rgba(233, 40, 40, 0.1);
        color: var(--primary-color);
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
        
        .categorias-grid {
            grid-template-columns: 1fr;
        }
        
        .form-row {
            grid-template-columns: 1fr;
        }
        
        .icon-selector {
            grid-template-columns: repeat(3, 1fr);
        }
    }
</style>

<div class="main-content" id="main-content">
    <div class="content-header">
        <div>
            <h1 class="page-title">Categorías de Items</h1>
            <p class="page-subtitle">Gestiona las categorías de items para mudanzas</p>
        </div>
        <button class="btn-primary" onclick="openModalCrear()">
            <i class="fas fa-plus"></i>
            Nueva Categoría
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
            <h3>Lista de Categorías</h3>
            <span style="color: var(--text-light); font-size: 14px;">
                Total: <?php echo count($categorias); ?> categorías
            </span>
        </div>
        <div class="card-body">
            <?php if (count($categorias) > 0): ?>
            <div class="categorias-grid">
                <?php foreach ($categorias as $cat): 
                    $icon_class = isset($iconos_disponibles[$cat['icono']]) ? $iconos_disponibles[$cat['icono']] : 'fa-folder';
                ?>
                <div class="categoria-card <?php echo $cat['activo'] ? '' : 'inactive'; ?>">
                    <div class="categoria-header">
                        <div class="categoria-icon">
                            <i class="fas <?php echo $icon_class; ?>"></i>
                        </div>
                        <div class="categoria-orden">#<?php echo $cat['orden']; ?></div>
                    </div>
                    
                    <div class="categoria-nombre"><?php echo htmlspecialchars($cat['nombre']); ?></div>
                    
                    <div class="categoria-footer">
                        <div>
                            <span class="badge badge-<?php echo $cat['activo'] ? 'activo' : 'inactivo'; ?>">
                                <?php echo $cat['activo'] ? 'Activo' : 'Inactivo'; ?>
                            </span>
                            <div class="categoria-items" style="margin-top: 8px;">
                                <i class="fas fa-box"></i>
                                <?php echo $cat['items_count']; ?> items
                            </div>
                        </div>
                        <div class="action-buttons">
                            <button class="btn-icon btn-view" title="Ver items" onclick="window.location.href='items_mudanza.php?categoria_id=<?php echo $cat['id']; ?>'">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="btn-icon btn-edit" title="Editar" onclick='openModalEditar(<?php echo json_encode($cat); ?>)'>
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn-icon btn-delete" title="Eliminar" onclick="openModalEliminar(<?php echo $cat['id']; ?>, '<?php echo htmlspecialchars($cat['nombre']); ?>')">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php else: ?>
            <div style="text-align: center; padding: 40px; color: var(--text-light);">
                <i class="fas fa-folder-open" style="font-size: 48px; opacity: 0.3; margin-bottom: 15px; display: block;"></i>
                No hay categorías registradas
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
                <h3>Crear Categoría</h3>
                <button type="button" class="modal-close" onclick="closeModal('modalCrear')">&times;</button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label>Nombre <span class="required">*</span></label>
                    <input type="text" name="nombre" class="form-control" required placeholder="Ej: Salón">
                </div>
                
                <div class="form-group">
                    <label>Icono</label>
                    <input type="hidden" name="icono" id="crear_icono_value" value="salon">
                    <div class="icon-selector">
                        <?php foreach ($iconos_disponibles as $key => $icon): ?>
                        <div class="icon-option <?php echo $key === 'salon' ? 'selected' : ''; ?>" 
                             onclick="selectIcon(this, '<?php echo $key; ?>', 'crear')">
                            <i class="fas <?php echo $icon; ?>"></i>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Orden</label>
                        <input type="number" name="orden" class="form-control" value="0" min="0">
                    </div>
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
                <button type="submit" name="crear_categoria" class="btn-primary">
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
            <input type="hidden" name="categoria_id" id="edit_id">
            <div class="modal-header">
                <h3>Editar Categoría</h3>
                <button type="button" class="modal-close" onclick="closeModal('modalEditar')">&times;</button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label>Nombre <span class="required">*</span></label>
                    <input type="text" name="nombre" id="edit_nombre" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label>Icono</label>
                    <input type="hidden" name="icono" id="edit_icono_value">
                    <div class="icon-selector" id="edit_icon_selector">
                        <?php foreach ($iconos_disponibles as $key => $icon): ?>
                        <div class="icon-option" onclick="selectIcon(this, '<?php echo $key; ?>', 'edit')">
                            <i class="fas <?php echo $icon; ?>"></i>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Orden</label>
                        <input type="number" name="orden" id="edit_orden" class="form-control" min="0">
                    </div>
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
                <button type="submit" name="editar_categoria" class="btn-primary">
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
            <input type="hidden" name="categoria_id" id="delete_id">
            <div class="modal-header">
                <h3>Eliminar Categoría</h3>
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
                <button type="submit" name="eliminar_categoria" class="btn-danger">
                    <i class="fas fa-trash"></i>
                    Eliminar
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function selectIcon(element, iconKey, mode) {
        // Remover selección previa
        const container = element.parentElement;
        container.querySelectorAll('.icon-option').forEach(opt => {
            opt.classList.remove('selected');
        });
        
        // Seleccionar nuevo icono
        element.classList.add('selected');
        document.getElementById(mode + '_icono_value').value = iconKey;
    }
    
    function openModalCrear() {
        document.getElementById('modalCrear').classList.add('active');
    }
    
    function openModalEditar(categoria) {
        document.getElementById('edit_id').value = categoria.id;
        document.getElementById('edit_nombre').value = categoria.nombre;
        document.getElementById('edit_icono_value').value = categoria.icono;
        document.getElementById('edit_orden').value = categoria.orden;
        document.getElementById('edit_activo').checked = categoria.activo == 1;
        
        // Seleccionar icono actual
        const iconOptions = document.querySelectorAll('#edit_icon_selector .icon-option');
        iconOptions.forEach((opt, index) => {
            opt.classList.remove('selected');
            const iconKeys = <?php echo json_encode(array_keys($iconos_disponibles)); ?>;
            if (iconKeys[index] === categoria.icono) {
                opt.classList.add('selected');
            }
        });
        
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