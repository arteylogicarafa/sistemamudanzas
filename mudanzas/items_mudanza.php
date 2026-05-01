<?php
// items_mudanza.php
session_start();
require_once 'db.php';

if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}

$page_title = "Items de Mudanza";
$mensaje = '';
$tipo_mensaje = '';

// Filtro por categoría
$categoria_filtro = isset($_GET['categoria_id']) ? intval($_GET['categoria_id']) : 0;

// Procesar acciones
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $conn = getConnection();
    
    // Crear item
    if (isset($_POST['crear_item'])) {
        $categoria_id = $_POST['categoria_id'];
        $nombre = trim($_POST['nombre']);
        $costo_inicial = $_POST['costo_inicial'];
        $metros_cubicos = $_POST['metros_cubicos'];
        $precio_base = $costo_inicial * $metros_cubicos; // Cálculo automático
        $orden = $_POST['orden'];
        $activo = isset($_POST['activo']) ? 1 : 0;
        
        if (empty($nombre) || empty($categoria_id)) {
            $mensaje = 'El nombre y la categoría son obligatorios';
            $tipo_mensaje = 'error';
        } else {
            $sql = "INSERT INTO items_mudanza (categoria_id, nombre, precio_base, costo_inicial, metros_cubicos, orden, activo) VALUES (?, ?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("issddii", $categoria_id, $nombre, $precio_base, $costo_inicial, $metros_cubicos, $orden, $activo);
            
            if ($stmt->execute()) {
                $mensaje = 'Item creado exitosamente';
                $tipo_mensaje = 'success';
            } else {
                $mensaje = 'Error al crear: ' . $conn->error;
                $tipo_mensaje = 'error';
            }
            $stmt->close();
        }
    }
    
    // Editar item
    if (isset($_POST['editar_item'])) {
        $id = $_POST['item_id'];
        $categoria_id = $_POST['categoria_id'];
        $nombre = trim($_POST['nombre']);
        $costo_inicial = $_POST['costo_inicial'];
        $metros_cubicos = $_POST['metros_cubicos'];
        $precio_base = $costo_inicial * $metros_cubicos; // Cálculo automático
        $orden = $_POST['orden'];
        $activo = isset($_POST['activo']) ? 1 : 0;
        
        if (empty($nombre) || empty($categoria_id)) {
            $mensaje = 'El nombre y la categoría son obligatorios';
            $tipo_mensaje = 'error';
        } else {
            $sql = "UPDATE items_mudanza SET categoria_id=?, nombre=?, precio_base=?, costo_inicial=?, metros_cubicos=?, orden=?, activo=? WHERE id=?";
            $stmt = $conn->prepare($sql);
            // CORREGIDO: Cambié "isddiiii" por "isddddii" para que metros_cubicos sea double
            $stmt->bind_param("isddddii", $categoria_id, $nombre, $precio_base, $costo_inicial, $metros_cubicos, $orden, $activo, $id);
            
            if ($stmt->execute()) {
                $mensaje = 'Item actualizado exitosamente';
                $tipo_mensaje = 'success';
            } else {
                $mensaje = 'Error al actualizar: ' . $conn->error;
                $tipo_mensaje = 'error';
            }
            $stmt->close();
        }
    }
    
    // Eliminar item
    if (isset($_POST['eliminar_item'])) {
        $id = $_POST['item_id'];
        
        // Verificar si está en uso en cotizaciones
        $sql_check = "SELECT COUNT(*) as total FROM cotizacion_items WHERE item_id = ?";
        $stmt_check = $conn->prepare($sql_check);
        $stmt_check->bind_param("i", $id);
        $stmt_check->execute();
        $result_check = $stmt_check->get_result();
        $row = $result_check->fetch_assoc();
        
        if ($row['total'] > 0) {
            $mensaje = 'No se puede eliminar. Este item está siendo usado en ' . $row['total'] . ' cotizaciones';
            $tipo_mensaje = 'error';
        } else {
            $sql = "DELETE FROM items_mudanza WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $id);
            
            if ($stmt->execute()) {
                $mensaje = 'Item eliminado exitosamente';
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
$sql_cat = "SELECT * FROM categorias_items WHERE activo = 1 ORDER BY orden, nombre";
$result_cat = $conn->query($sql_cat);
$categorias = [];
if ($result_cat && $result_cat->num_rows > 0) {
    while ($row = $result_cat->fetch_assoc()) {
        $categorias[] = $row;
    }
}

// Obtener items
$sql_items = "SELECT i.*, c.nombre as categoria_nombre, c.icono as categoria_icono,
              (SELECT COUNT(*) FROM cotizacion_items WHERE item_id = i.id) as uso_count
              FROM items_mudanza i
              LEFT JOIN categorias_items c ON i.categoria_id = c.id";

if ($categoria_filtro > 0) {
    $sql_items .= " WHERE i.categoria_id = " . $categoria_filtro;
}

$sql_items .= " ORDER BY c.orden, i.orden, i.nombre";
$result_items = $conn->query($sql_items);
$items = [];
if ($result_items && $result_items->num_rows > 0) {
    while ($row = $result_items->fetch_assoc()) {
        $items[] = $row;
    }
}

$conn->close();

// Iconos disponibles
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
        border-radius: 8px;
        cursor: pointer;
        font-weight: 600;
        transition: all 0.3s;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    
    .btn-primary:hover {
        background: var(--primary-dark);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(42, 145, 157, 0.3);
    }
    
    .btn-secondary {
        padding: 12px 24px;
        background: var(--white);
        color: var(--text-dark);
        border: 2px solid var(--border-color);
        border-radius: 8px;
        cursor: pointer;
        font-weight: 600;
        transition: all 0.3s;
    }
    
    .btn-secondary:hover {
        background: var(--background);
        border-color: var(--primary-color);
        color: var(--primary-color);
    }
    
    .btn-danger {
        padding: 12px 24px;
        background: #e74c3c;
        color: var(--white);
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-weight: 600;
        transition: all 0.3s;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    
    .btn-danger:hover {
        background: #c0392b;
        transform: translateY(-2px);
    }
    
    .filters-card {
        background: var(--white);
        border-radius: 12px;
        padding: 24px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        margin-bottom: 24px;
    }
    
    .filter-row {
        display: flex;
        gap: 16px;
        align-items: center;
        flex-wrap: wrap;
    }
    
    .filter-group {
        flex: 1;
        min-width: 200px;
    }
    
    .filter-group label {
        display: block;
        font-size: 14px;
        font-weight: 600;
        color: var(--text-dark);
        margin-bottom: 8px;
    }
    
    .form-control {
        width: 100%;
        padding: 12px 16px;
        border: 2px solid var(--border-color);
        border-radius: 8px;
        font-size: 14px;
        transition: all 0.3s;
    }
    
    .form-control:focus {
        outline: none;
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(42, 145, 157, 0.1);
    }
    
    .card {
        background: var(--white);
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        overflow: hidden;
    }
    
    .table-container {
        overflow-x: auto;
    }
    
    table {
        width: 100%;
        border-collapse: collapse;
    }
    
    thead {
        background: var(--background);
    }
    
    th {
        padding: 16px;
        text-align: left;
        font-weight: 600;
        color: var(--text-dark);
        font-size: 14px;
        border-bottom: 2px solid var(--border-color);
    }
    
    td {
        padding: 16px;
        border-bottom: 1px solid var(--border-color);
        font-size: 14px;
    }
    
    tr:hover {
        background: var(--background);
    }
    
    .badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }
    
    .badge-success {
        background: #d4edda;
        color: #155724;
    }
    
    .badge-danger {
        background: #f8d7da;
        color: #721c24;
    }
    
    .badge-info {
        background: #d1ecf1;
        color: #0c5460;
    }
    
    .action-buttons {
        display: flex;
        gap: 8px;
    }
    
    .btn-icon {
        width: 36px;
        height: 36px;
        border-radius: 8px;
        border: none;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s;
    }
    
    .btn-edit {
        background: #e3f2fd;
        color: #1976d2;
    }
    
    .btn-edit:hover {
        background: #1976d2;
        color: white;
        transform: translateY(-2px);
    }
    
    .btn-delete {
        background: #ffebee;
        color: #c62828;
    }
    
    .btn-delete:hover {
        background: #c62828;
        color: white;
        transform: translateY(-2px);
    }
    
    .modal {
        display: none;
        position: fixed;
        z-index: 1000;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.5);
        backdrop-filter: blur(4px);
    }
    
    .modal.active {
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .modal-content {
        background: var(--white);
        border-radius: 16px;
        max-width: 600px;
        width: 90%;
        max-height: 90vh;
        overflow-y: auto;
        box-shadow: 0 8px 32px rgba(0,0,0,0.2);
        animation: modalSlideIn 0.3s ease;
    }
    
    @keyframes modalSlideIn {
        from {
            transform: translateY(-50px);
            opacity: 0;
        }
        to {
            transform: translateY(0);
            opacity: 1;
        }
    }
    
    .modal-header {
        padding: 24px;
        border-bottom: 1px solid var(--border-color);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .modal-header h3 {
        margin: 0;
        font-size: 20px;
        font-weight: 700;
        color: var(--text-dark);
    }
    
    .modal-close {
        background: none;
        border: none;
        font-size: 28px;
        color: var(--text-light);
        cursor: pointer;
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        transition: all 0.3s;
    }
    
    .modal-close:hover {
        background: var(--background);
        color: var(--text-dark);
    }
    
    .modal-body {
        padding: 24px;
    }
    
    .modal-footer {
        padding: 24px;
        border-top: 1px solid var(--border-color);
        display: flex;
        justify-content: flex-end;
        gap: 12px;
    }
    
    .form-group {
        margin-bottom: 20px;
    }
    
    .form-group label {
        display: block;
        font-size: 14px;
        font-weight: 600;
        color: var(--text-dark);
        margin-bottom: 8px;
    }
    
    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
    }
    
    .required {
        color: #e74c3c;
    }
    
    .checkbox-group {
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .checkbox-group input[type="checkbox"] {
        width: 20px;
        height: 20px;
        cursor: pointer;
    }
    
    .alert {
        padding: 16px 20px;
        border-radius: 8px;
        margin-bottom: 24px;
        display: flex;
        align-items: center;
        gap: 12px;
        animation: slideDown 0.3s ease;
    }
    
    @keyframes slideDown {
        from {
            transform: translateY(-20px);
            opacity: 0;
        }
        to {
            transform: translateY(0);
            opacity: 1;
        }
    }
    
    .alert-success {
        background: #d4edda;
        color: #155724;
        border-left: 4px solid #28a745;
    }
    
    .alert-error {
        background: #f8d7da;
        color: #721c24;
        border-left: 4px solid #dc3545;
    }
    
    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: var(--text-light);
    }
    
    .empty-state i {
        font-size: 64px;
        margin-bottom: 16px;
        opacity: 0.3;
    }
    
    .empty-state p {
        font-size: 16px;
        margin: 0;
    }
    
    .category-icon {
        width: 36px;
        height: 36px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--background);
        color: var(--primary-color);
        font-size: 18px;
    }
    
    .item-info {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    
    .stats-row {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-bottom: 24px;
    }
    
    .stat-card {
        background: var(--white);
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        border-left: 4px solid var(--primary-color);
    }
    
    .stat-value {
        font-size: 28px;
        font-weight: 700;
        color: var(--text-dark);
        margin-bottom: 4px;
    }
    
    .stat-label {
        font-size: 14px;
        color: var(--text-light);
    }
</style>

<div class="main-content">
    <div class="content-header">
        <div>
            <h1 class="page-title">Items de Mudanza</h1>
            <p class="page-subtitle">Gestiona el catálogo de items disponibles para cotizaciones</p>
        </div>
        <button class="btn-primary" onclick="openModalCrear()">
            <i class="fas fa-plus"></i>
            Nuevo Item
        </button>
    </div>
    
    <?php if ($mensaje): ?>
    <div class="alert alert-<?php echo $tipo_mensaje; ?>">
        <i class="fas fa-<?php echo $tipo_mensaje === 'success' ? 'check-circle' : 'exclamation-circle'; ?>"></i>
        <?php echo htmlspecialchars($mensaje); ?>
    </div>
    <?php endif; ?>
    
    <div class="stats-row">
        <div class="stat-card">
            <div class="stat-value"><?php echo count($items); ?></div>
            <div class="stat-label">Total Items</div>
        </div>
        <div class="stat-card">
            <div class="stat-value"><?php echo count(array_filter($items, function($i) { return $i['activo'] == 1; })); ?></div>
            <div class="stat-label">Items Activos</div>
        </div>
        <div class="stat-card">
            <div class="stat-value"><?php echo count($categorias); ?></div>
            <div class="stat-label">Categorías</div>
        </div>
    </div>
    
    <div class="filters-card">
        <div class="filter-row">
            <div class="filter-group">
                <label><i class="fas fa-search"></i> Buscar</label>
                <input type="text" id="searchInput" class="form-control" placeholder="Buscar por nombre..." onkeyup="filterTable()">
            </div>
            <div class="filter-group">
                <label><i class="fas fa-filter"></i> Categoría</label>
                <select class="form-control" onchange="window.location.href='?categoria_id=' + this.value">
                    <option value="0">Todas las categorías</option>
                    <?php foreach ($categorias as $cat): ?>
                    <option value="<?php echo $cat['id']; ?>" <?php echo $categoria_filtro == $cat['id'] ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($cat['nombre']); ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
    </div>
    
    <div class="card">
        <?php if (empty($items)): ?>
        <div class="empty-state">
            <i class="fas fa-box-open"></i>
            <p>No hay items registrados</p>
        </div>
        <?php else: ?>
        <div class="table-container">
            <table id="itemsTable">
                <thead>
                    <tr>
                        <th>Item</th>
                        <th>Categoría</th>
                        <th>Costo Inicial (€/m³)</th>
                        <th>Metros Cúbicos</th>
                        <th>Precio Base (€)</th>
                        <th>Orden</th>
                        <th>Estado</th>
                        <th>Uso</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $item): ?>
                    <tr>
                        <td>
                            <div class="item-info">
                                <strong><?php echo htmlspecialchars($item['nombre']); ?></strong>
                            </div>
                        </td>
                        <td>
                            <div class="item-info">
                                <div class="category-icon">
                                    <i class="fas <?php echo $iconos_disponibles[$item['categoria_icono']] ?? 'fa-box'; ?>"></i>
                                </div>
                                <?php echo htmlspecialchars($item['categoria_nombre']); ?>
                            </div>
                        </td>
                        <td><?php echo number_format($item['costo_inicial'], 3, '.', ''); ?></td>
                        <td><?php echo number_format($item['metros_cubicos'], 3, '.', ''); ?></td>
                        <td><strong><?php echo number_format($item['precio_base'], 2, '.', ''); ?></strong></td>
                        <td><?php echo $item['orden']; ?></td>
                        <td>
                            <?php if ($item['activo']): ?>
                            <span class="badge badge-success">
                                <i class="fas fa-check-circle"></i> Activo
                            </span>
                            <?php else: ?>
                            <span class="badge badge-danger">
                                <i class="fas fa-times-circle"></i> Inactivo
                            </span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($item['uso_count'] > 0): ?>
                            <span class="badge badge-info">
                                <i class="fas fa-file-invoice"></i> <?php echo $item['uso_count']; ?> cotizaciones
                            </span>
                            <?php else: ?>
                            <span style="color: var(--text-light);">Sin uso</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="action-buttons">
                                <button class="btn-icon btn-edit" 
                                        onclick='openModalEditar(<?php echo json_encode($item); ?>)' 
                                        title="Editar">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn-icon btn-delete" 
                                        onclick="openModalEliminar(<?php echo $item['id']; ?>, '<?php echo htmlspecialchars($item['nombre']); ?>')" 
                                        title="Eliminar">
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

<!-- Modal Crear -->
<div class="modal" id="modalCrear">
    <div class="modal-content">
        <form method="POST" action="">
            <div class="modal-header">
                <h3>Nuevo Item</h3>
                <button type="button" class="modal-close" onclick="closeModal('modalCrear')">&times;</button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label>Categoría <span class="required">*</span></label>
                    <select name="categoria_id" class="form-control" required>
                        <option value="">Seleccionar categoría</option>
                        <?php foreach ($categorias as $cat): ?>
                        <option value="<?php echo $cat['id']; ?>">
                            <?php echo htmlspecialchars($cat['nombre']); ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Nombre del Item <span class="required">*</span></label>
                    <input type="text" name="nombre" class="form-control" required>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Costo Inicial (€/m³)</label>
                        <input type="number" name="costo_inicial" id="crear_costo_inicial" class="form-control" value="0.000" step="0.001" min="0" oninput="calcularPrecioCrear()">
                    </div>
                    <div class="form-group">
                        <label>Metros Cúbicos (m³)</label>
                        <input type="number" name="metros_cubicos" id="crear_metros_cubicos" class="form-control" value="0.000" step="0.001" min="0" oninput="calcularPrecioCrear()">
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Precio Base (€) <small style="color: var(--text-light);">(Calculado automáticamente)</small></label>
                    <input type="number" name="precio_base" id="crear_precio_base" class="form-control" value="0.00" step="0.01" min="0" readonly style="background: #f5f5f5;">
                </div>
                
                <div class="form-group">
                    <label>Orden</label>
                    <input type="number" name="orden" class="form-control" value="0" min="0">
                </div>
                
                <div class="form-group">
                    <div class="checkbox-group">
                        <input type="checkbox" name="activo" id="crear_activo" checked>
                        <label for="crear_activo" style="margin: 0;">Activo</label>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-secondary" onclick="closeModal('modalCrear')">Cancelar</button>
                <button type="submit" name="crear_item" class="btn-primary">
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
            <input type="hidden" name="item_id" id="edit_id">
            <div class="modal-header">
                <h3>Editar Item</h3>
                <button type="button" class="modal-close" onclick="closeModal('modalEditar')">&times;</button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label>Categoría <span class="required">*</span></label>
                    <select name="categoria_id" id="edit_categoria_id" class="form-control" required>
                        <option value="">Seleccionar categoría</option>
                        <?php foreach ($categorias as $cat): ?>
                        <option value="<?php echo $cat['id']; ?>">
                            <?php echo htmlspecialchars($cat['nombre']); ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Nombre del Item <span class="required">*</span></label>
                    <input type="text" name="nombre" id="edit_nombre" class="form-control" required>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Costo Inicial (€/m³)</label>
                        <input type="number" name="costo_inicial" id="edit_costo_inicial" class="form-control" step="0.001" min="0" oninput="calcularPrecioEditar()">
                    </div>
                    <div class="form-group">
                        <label>Metros Cúbicos (m³)</label>
                        <input type="number" name="metros_cubicos" id="edit_metros_cubicos" class="form-control" step="0.001" min="0" oninput="calcularPrecioEditar()">
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Precio Base (€) <small style="color: var(--text-light);">(Calculado automáticamente)</small></label>
                    <input type="number" name="precio_base" id="edit_precio_base" class="form-control" step="0.01" min="0" readonly style="background: #f5f5f5;">
                </div>
                
                <div class="form-group">
                    <label>Orden</label>
                    <input type="number" name="orden" id="edit_orden" class="form-control" min="0">
                </div>
                
                <div class="form-group">
                    <div class="checkbox-group">
                        <input type="checkbox" name="activo" id="edit_activo">
                        <label for="edit_activo" style="margin: 0;">Activo</label>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-secondary" onclick="closeModal('modalEditar')">Cancelar</button>
                <button type="submit" name="editar_item" class="btn-primary">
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
            <input type="hidden" name="item_id" id="delete_id">
            <div class="modal-header">
                <h3>Eliminar Item</h3>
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
                <button type="submit" name="eliminar_item" class="btn-danger">
                    <i class="fas fa-trash"></i>
                    Eliminar
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    // Calcular precio base automáticamente en formulario de crear
    function calcularPrecioCrear() {
        const costoInicial = parseFloat(document.getElementById('crear_costo_inicial').value) || 0;
        const metrosCubicos = parseFloat(document.getElementById('crear_metros_cubicos').value) || 0;
        const precioBase = costoInicial * metrosCubicos;
        document.getElementById('crear_precio_base').value = precioBase.toFixed(2);
    }
    
    // Calcular precio base automáticamente en formulario de editar
    function calcularPrecioEditar() {
        const costoInicial = parseFloat(document.getElementById('edit_costo_inicial').value) || 0;
        const metrosCubicos = parseFloat(document.getElementById('edit_metros_cubicos').value) || 0;
        const precioBase = costoInicial * metrosCubicos;
        document.getElementById('edit_precio_base').value = precioBase.toFixed(2);
    }
    
    function openModalCrear() {
        document.getElementById('modalCrear').classList.add('active');
    }
    
    function openModalEditar(item) {
        document.getElementById('edit_id').value = item.id;
        document.getElementById('edit_categoria_id').value = item.categoria_id;
        document.getElementById('edit_nombre').value = item.nombre;
        // Mantener valores exactos sin redondeo forzado
        document.getElementById('edit_costo_inicial').value = item.costo_inicial || 0;
        document.getElementById('edit_metros_cubicos').value = item.metros_cubicos || 0;
        document.getElementById('edit_precio_base').value = parseFloat(item.precio_base || 0).toFixed(2);
        document.getElementById('edit_orden').value = item.orden;
        document.getElementById('edit_activo').checked = item.activo == 1;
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
    
    // Filtrar tabla
    function filterTable() {
        const input = document.getElementById('searchInput');
        const filter = input.value.toUpperCase();
        const table = document.getElementById('itemsTable');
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