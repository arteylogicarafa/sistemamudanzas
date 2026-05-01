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
            $stmt->bind_param("isddiiii", $categoria_id, $nombre, $precio_base, $costo_inicial, $metros_cubicos, $orden, $activo, $id);
            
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
    'cajas' => 'fa-box'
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
    
    .btn-secondary {
        padding: 12px 24px;
        background: var(--light-gray);
        color: var(--text-dark);
        border: none;
        border-radius: 10px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
    }
    
    .btn-secondary:hover {
        background: #ddd;
    }
    
    .btn-danger {
        padding: 12px 24px;
        background: #e74c3c;
        color: var(--white);
        border: none;
        border-radius: 10px;
        font-weight: 600;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s;
    }
    
    .btn-danger:hover {
        background: #c0392b;
        transform: translateY(-2px);
    }
    
    .alert {
        padding: 15px 20px;
        border-radius: 10px;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
        animation: slideDown 0.3s ease;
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
    
    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .card {
        background: var(--white);
        border-radius: 15px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        margin-bottom: 30px;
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
        margin: 0;
    }
    
    .card-body {
        padding: 0;
    }
    
    .filters-bar {
        background: var(--white);
        padding: 20px 25px;
        border-radius: 15px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        margin-bottom: 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
    }
    
    .filter-group {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .filter-label {
        font-weight: 600;
        color: var(--text-dark);
        font-size: 14px;
    }
    
    .filter-select {
        padding: 10px 15px;
        border: 1px solid var(--border-color);
        border-radius: 8px;
        font-size: 14px;
        min-width: 200px;
        cursor: pointer;
        transition: all 0.3s;
    }
    
    .filter-select:focus {
        outline: none;
        border-color: var(--primary-color);
    }
    
    .search-box {
        position: relative;
        flex: 1;
        max-width: 400px;
    }
    
    .search-box i {
        position: absolute;
        left: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--text-light);
    }
    
    .search-box input {
        width: 100%;
        padding: 10px 15px 10px 45px;
        border: 1px solid var(--border-color);
        border-radius: 8px;
        font-size: 14px;
        transition: all 0.3s;
    }
    
    .search-box input:focus {
        outline: none;
        border-color: var(--primary-color);
    }
    
    .table-responsive {
        overflow-x: auto;
    }
    
    .data-table {
        width: 100%;
        border-collapse: collapse;
    }
    
    .data-table thead {
        background: var(--light-gray);
    }
    
    .data-table th {
        padding: 15px 20px;
        text-align: left;
        font-weight: 600;
        font-size: 13px;
        color: var(--text-dark);
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .data-table td {
        padding: 15px 20px;
        border-bottom: 1px solid var(--border-color);
        font-size: 14px;
        color: var(--text-dark);
    }
    
    .data-table tbody tr {
        transition: background 0.2s;
    }
    
    .data-table tbody tr:hover {
        background: var(--light-gray);
    }
    
    .item-info {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    
    .item-icon {
        width: 40px;
        height: 40px;
        background: var(--light-gray);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--primary-color);
        font-size: 18px;
    }
    
    .item-details {
        display: flex;
        flex-direction: column;
        gap: 2px;
    }
    
    .item-name {
        font-weight: 600;
        color: var(--text-dark);
    }
    
    .item-categoria {
        font-size: 12px;
        color: var(--text-light);
    }
    
    .precio-tag {
        display: inline-block;
        padding: 6px 12px;
        background: #e8f5e9;
        color: #2e7d32;
        border-radius: 6px;
        font-weight: 600;
        font-size: 13px;
    }
    
    .metros-tag {
        display: inline-block;
        padding: 6px 12px;
        background: #e3f2fd;
        color: #1565c0;
        border-radius: 6px;
        font-weight: 600;
        font-size: 13px;
    }
    
    .badge {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
    }
    
    .badge-activo {
        background: #d4edda;
        color: #155724;
    }
    
    .badge-inactivo {
        background: #f8d7da;
        color: #721c24;
    }
    
    .uso-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 6px 12px;
        background: var(--light-gray);
        border-radius: 6px;
        font-size: 13px;
        color: var(--text-dark);
    }
    
    .action-buttons {
        display: flex;
        gap: 8px;
    }
    
    .btn-icon {
        width: 35px;
        height: 35px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s;
        font-size: 14px;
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
        color: #d32f2f;
    }
    
    .btn-delete:hover {
        background: #d32f2f;
        color: white;
        transform: translateY(-2px);
    }
    
    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: var(--text-light);
    }
    
    /* Modal Styles */
    .modal {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.5);
        z-index: 10000;
        align-items: center;
        justify-content: center;
    }
    
    .modal.active {
        display: flex;
    }
    
    .modal-content {
        background: var(--white);
        border-radius: 15px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        width: 90%;
        max-width: 600px;
        max-height: 90vh;
        overflow-y: auto;
        animation: modalSlideIn 0.3s ease;
    }
    
    @keyframes modalSlideIn {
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
        padding: 20px 25px;
        border-bottom: 1px solid var(--border-color);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .modal-header h3 {
        font-size: 20px;
        font-weight: 600;
        color: var(--text-dark);
        margin: 0;
    }
    
    .modal-close {
        width: 35px;
        height: 35px;
        border: none;
        background: var(--light-gray);
        border-radius: 8px;
        cursor: pointer;
        font-size: 24px;
        color: var(--text-dark);
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s;
    }
    
    .modal-close:hover {
        background: #ddd;
        transform: rotate(90deg);
    }
    
    .modal-body {
        padding: 25px;
    }
    
    .modal-footer {
        padding: 20px 25px;
        border-top: 1px solid var(--border-color);
        display: flex;
        justify-content: flex-end;
        gap: 10px;
    }
    
    .form-group {
        margin-bottom: 20px;
    }
    
    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
        color: var(--text-dark);
        font-size: 14px;
    }
    
    .form-control {
        width: 100%;
        padding: 12px 15px;
        border: 1px solid var(--border-color);
        border-radius: 8px;
        font-size: 14px;
        transition: all 0.3s;
        box-sizing: border-box;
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
        gap: 8px;
    }
    
    .checkbox-group input[type="checkbox"] {
        width: 18px;
        height: 18px;
        cursor: pointer;
    }
    
    .required {
        color: #e74c3c;
    }
    
    @media (max-width: 768px) {
        .main-content {
            margin-left: 0;
            padding: 20px;
        }
        
        .filters-bar {
            flex-direction: column;
            align-items: stretch;
        }
        
        .search-box {
            max-width: 100%;
        }
        
        .form-row {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="main-content" id="main-content">
    <div class="content-header">
        <div>
            <h1 class="page-title">Items de Mudanza</h1>
            <p class="page-subtitle">Gestiona el catálogo de items para cotizaciones</p>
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
    
    <!-- Filtros -->
    <div class="filters-bar">
        <div class="filter-group">
            <span class="filter-label">Categoría:</span>
            <select class="filter-select" onchange="window.location.href='items_mudanza.php?categoria_id=' + this.value">
                <option value="0" <?php echo $categoria_filtro == 0 ? 'selected' : ''; ?>>Todas las categorías</option>
                <?php foreach ($categorias as $cat): ?>
                <option value="<?php echo $cat['id']; ?>" <?php echo $categoria_filtro == $cat['id'] ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($cat['nombre']); ?>
                </option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <div class="search-box">
            <i class="fas fa-search"></i>
            <input type="text" id="searchInput" placeholder="Buscar items..." onkeyup="filterTable()">
        </div>
    </div>
    
    <div class="card">
        <div class="card-header">
            <h3>Lista de Items</h3>
            <span style="color: var(--text-light); font-size: 14px;">
                Total: <?php echo count($items); ?> items
            </span>
        </div>
        <div class="card-body">
            <?php if (count($items) > 0): ?>
            <div class="table-responsive">
                <table class="data-table" id="itemsTable">
                    <thead>
                        <tr>
                            <th>Item</th>
                            <th>Costo Inicial</th>
                            <th>Metros Cúbicos</th>
                            <th>Precio Base</th>
                            <th>Orden</th>
                            <th>Estado</th>
                            <th>Uso</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($items as $item): 
                            $icon_class = isset($iconos_disponibles[$item['categoria_icono']]) ? 
                                         $iconos_disponibles[$item['categoria_icono']] : 'fa-box';
                        ?>
                        <tr>
                            <td>
                                <div class="item-info">
                                    <div class="item-icon">
                                        <i class="fas <?php echo $icon_class; ?>"></i>
                                    </div>
                                    <div class="item-details">
                                        <div class="item-name"><?php echo htmlspecialchars($item['nombre']); ?></div>
                                        <div class="item-categoria"><?php echo htmlspecialchars($item['categoria_nombre']); ?></div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="precio-tag" style="background: #fff3e0; color: #e65100;"><?php echo number_format($item['costo_inicial'], 2); ?>€/m³</span>
                            </td>
                            <td>
                                <span class="metros-tag"><?php echo number_format($item['metros_cubicos'], 2); ?> m³</span>
                            </td>
                            <td>
                                <span class="precio-tag"><?php echo number_format($item['precio_base'], 2); ?>€</span>
                            </td>
                            <td><?php echo $item['orden']; ?></td>
                            <td>
                                <span class="badge badge-<?php echo $item['activo'] ? 'activo' : 'inactivo'; ?>">
                                    <?php echo $item['activo'] ? 'Activo' : 'Inactivo'; ?>
                                </span>
                            </td>
                            <td>
                                <span class="uso-badge">
                                    <i class="fas fa-file-invoice"></i>
                                    <?php echo $item['uso_count']; ?>
                                </span>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn-icon btn-edit" title="Editar" onclick='openModalEditar(<?php echo json_encode($item); ?>)'>
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn-icon btn-delete" title="Eliminar" onclick="openModalEliminar(<?php echo $item['id']; ?>, '<?php echo htmlspecialchars($item['nombre']); ?>')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-box-open" style="font-size: 48px; opacity: 0.3; margin-bottom: 15px; display: block;"></i>
                <?php if ($categoria_filtro > 0): ?>
                    No hay items en esta categoría
                <?php else: ?>
                    No hay items registrados
                <?php endif; ?>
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
                <h3>Crear Item</h3>
                <button type="button" class="modal-close" onclick="closeModal('modalCrear')">&times;</button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label>Categoría <span class="required">*</span></label>
                    <select name="categoria_id" class="form-control" required>
                        <option value="">Seleccionar categoría</option>
                        <?php foreach ($categorias as $cat): ?>
                        <option value="<?php echo $cat['id']; ?>" <?php echo $categoria_filtro == $cat['id'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($cat['nombre']); ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Nombre del Item <span class="required">*</span></label>
                    <input type="text" name="nombre" class="form-control" required placeholder="Ej: Sofá de 3 plazas">
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Costo Inicial (€/m³)</label>
                        <input type="number" name="costo_inicial" id="crear_costo_inicial" class="form-control" value="0.00" step="0.01" min="0" onchange="calcularPrecioCrear()">
                    </div>
                    <div class="form-group">
                        <label>Metros Cúbicos (m³)</label>
                        <input type="number" name="metros_cubicos" id="crear_metros_cubicos" class="form-control" value="0.00" step="0.01" min="0" onchange="calcularPrecioCrear()">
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
                        <input type="number" name="costo_inicial" id="edit_costo_inicial" class="form-control" step="0.01" min="0" onchange="calcularPrecioEditar()">
                    </div>
                    <div class="form-group">
                        <label>Metros Cúbicos (m³)</label>
                        <input type="number" name="metros_cubicos" id="edit_metros_cubicos" class="form-control" step="0.01" min="0" onchange="calcularPrecioEditar()">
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
        document.getElementById('edit_costo_inicial').value = item.costo_inicial || 0;
        document.getElementById('edit_metros_cubicos').value = item.metros_cubicos || 0;
        document.getElementById('edit_precio_base').value = item.precio_base || 0;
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