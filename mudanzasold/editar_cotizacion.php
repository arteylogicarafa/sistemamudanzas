<?php
// editar_cotizacion.php
require_once 'db.php';
session_start();

// Verificar si está logueado
if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}

if (!isset($_GET['id'])) {
    header('Location: lista_cotizaciones.php');
    exit;
}

$cotizacion_id = intval($_GET['id']);
$conn = getConnection();

// Obtener datos de la cotización
$sql = "SELECT c.* FROM cotizaciones c WHERE c.id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $cotizacion_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("Cotización no encontrada");
}

$cotizacion = $result->fetch_assoc();
$stmt->close();

// Obtener datos del cliente
$sql_cliente = "SELECT * FROM clientes WHERE id = ?";
$stmt_cliente = $conn->prepare($sql_cliente);
$stmt_cliente->bind_param("i", $cotizacion['cliente_id']);
$stmt_cliente->execute();
$result_cliente = $stmt_cliente->get_result();
$cliente = $result_cliente->fetch_assoc();
$stmt_cliente->close();

// Obtener tipos de propiedad
$sql_tipos = "SELECT * FROM tipos_propiedad WHERE activo = 1 ORDER BY orden";
$result_tipos = $conn->query($sql_tipos);
$tipos_propiedad = array();
while ($row = $result_tipos->fetch_assoc()) {
    $tipos_propiedad[] = $row;
}

// Obtener categorías e items
$sql_categorias = "SELECT * FROM categorias_items WHERE activo = 1 ORDER BY orden";
$result_categorias = $conn->query($sql_categorias);
$categorias = array();
while ($row = $result_categorias->fetch_assoc()) {
    $categorias[] = $row;
}

$sql_items = "SELECT * FROM items_mudanza WHERE activo = 1 ORDER BY categoria_id, orden";
$result_items = $conn->query($sql_items);
$items_mudanza = array();
while ($row = $result_items->fetch_assoc()) {
    $items_mudanza[$row['categoria_id']][] = $row;
}

// Obtener items actuales de la cotización
$sql_items_cot = "SELECT * FROM cotizacion_items WHERE cotizacion_id = ?";
$stmt_items_cot = $conn->prepare($sql_items_cot);
$stmt_items_cot->bind_param("i", $cotizacion_id);
$stmt_items_cot->execute();
$result_items_cot = $stmt_items_cot->get_result();
$items_seleccionados = array();
while ($row = $result_items_cot->fetch_assoc()) {
    $items_seleccionados[$row['item_id']] = $row['cantidad'];
}
$stmt_items_cot->close();

$conn->close();

$page_title = "Editar Cotización " . $cotizacion['referencia'];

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
    
    .form-container {
        max-width: 1400px;
        margin: 0 auto;
    }
    
    .btn-volver {
        background: var(--bg-color);
        color: var(--text-dark);
        padding: 10px 20px;
        border-radius: 8px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 20px;
        transition: all 0.3s;
        font-weight: 600;
    }
    
    .btn-volver:hover {
        background: var(--border-color);
        transform: translateX(-3px);
    }
    
    .page-header {
        background: var(--white);
        padding: 25px 30px;
        border-radius: 12px;
        box-shadow: var(--shadow);
        margin-bottom: 30px;
    }
    
    .page-header h1 {
        font-size: 28px;
        font-weight: 700;
        color: var(--text-dark);
        margin-bottom: 5px;
    }
    
    .page-header p {
        color: var(--text-light);
        font-size: 14px;
    }
    
    .form-section {
        background: var(--white);
        padding: 30px;
        border-radius: 12px;
        box-shadow: var(--shadow);
        margin-bottom: 20px;
    }
    
    .section-title {
        font-size: 20px;
        font-weight: 700;
        color: var(--text-dark);
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .form-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 20px;
    }
    
    .form-group {
        margin-bottom: 20px;
    }
    
    .form-group label {
        display: block;
        font-weight: 600;
        color: var(--text-dark);
        margin-bottom: 8px;
        font-size: 14px;
    }
    
    .form-group input,
    .form-group select,
    .form-group textarea {
        width: 100%;
        padding: 12px 15px;
        border: 1px solid var(--border-color);
        border-radius: 8px;
        font-size: 14px;
        transition: all 0.3s;
    }
    
    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
        outline: none;
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(233, 40, 40, 0.1);
    }
    
    .form-group textarea {
        min-height: 100px;
        resize: vertical;
    }
    
    .checkbox-group {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 15px;
        background: var(--bg-color);
        border-radius: 8px;
    }
    
    .checkbox-group input[type="checkbox"] {
        width: auto;
        margin: 0;
    }
    
    .items-selector {
        background: var(--white);
        padding: 30px;
        border-radius: 12px;
        box-shadow: var(--shadow);
        margin-bottom: 20px;
    }
    
    .categoria-grupo {
        margin-bottom: 30px;
        border: 1px solid var(--border-color);
        border-radius: 12px;
        overflow: hidden;
    }
    
    .categoria-header {
        background: var(--bg-color);
        padding: 15px 20px;
        font-weight: 700;
        font-size: 16px;
        color: var(--text-dark);
        cursor: pointer;
        display: flex;
        justify-content: space-between;
        align-items: center;
        transition: all 0.3s;
    }
    
    .categoria-header:hover {
        background: var(--border-color);
    }
    
    .categoria-items {
        padding: 20px;
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 15px;
    }
    
    .item-card {
        border: 1px solid var(--border-color);
        border-radius: 8px;
        padding: 15px;
        transition: all 0.3s;
    }
    
    .item-card.selected {
        border-color: var(--primary-color);
        background: rgba(233, 40, 40, 0.05);
    }
    
    .item-card:hover {
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    
    .item-header {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 10px;
    }
    
    .item-checkbox {
        width: 20px;
        height: 20px;
        cursor: pointer;
    }
    
    .item-nombre {
        font-weight: 600;
        color: var(--text-dark);
        flex: 1;
    }
    
    .item-precio {
        color: var(--primary-color);
        font-weight: 700;
    }
    
    .item-cantidad {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-top: 10px;
    }
    
    .item-cantidad input {
        width: 80px;
        padding: 8px;
        border: 1px solid var(--border-color);
        border-radius: 6px;
        text-align: center;
    }
    
    .resumen-cotizacion {
        background: var(--white);
        padding: 30px;
        border-radius: 12px;
        box-shadow: var(--shadow);
        margin-bottom: 20px;
        position: sticky;
        top: 100px;
    }
    
    .resumen-row {
        display: flex;
        justify-content: space-between;
        padding: 10px 0;
        border-bottom: 1px solid var(--border-color);
    }
    
    .resumen-row:last-child {
        border-bottom: none;
        padding-top: 15px;
        margin-top: 10px;
        border-top: 2px solid var(--border-color);
    }
    
    .resumen-label {
        color: var(--text-light);
        font-size: 14px;
    }
    
    .resumen-value {
        font-weight: 600;
        color: var(--text-dark);
    }
    
    .resumen-total {
        font-size: 24px;
        font-weight: 700;
        color: var(--primary-color);
    }
    
    .form-actions {
        display: flex;
        gap: 15px;
        justify-content: center;
        margin-top: 30px;
        flex-wrap: wrap;
    }
    
    .btn {
        padding: 12px 30px;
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
    
    .alert {
        padding: 15px 20px;
        border-radius: 8px;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .alert-info {
        background: #d1ecf1;
        color: #0c5460;
        border-left: 4px solid #17a2b8;
    }
    
    @media (max-width: 768px) {
        .main-content {
            margin-left: 0;
            padding: 20px 15px;
        }
        
        .form-grid {
            grid-template-columns: 1fr;
        }
        
        .categoria-items {
            grid-template-columns: 1fr;
        }
        
        .resumen-cotizacion {
            position: static;
        }
        
        .form-actions {
            flex-direction: column;
        }
        
        .btn {
            width: 100%;
            justify-content: center;
        }
    }
</style>

<div class="main-content" id="main-content">
    <div class="form-container">
        <a href="ver_cotizacion.php?id=<?php echo $cotizacion_id; ?>" class="btn-volver">
            <i class="fas fa-arrow-left"></i> Volver a la cotización
        </a>
        
        <div class="page-header">
            <h1>✏️ Editar Cotización #<?php echo htmlspecialchars($cotizacion['referencia']); ?></h1>
            <p>Modifica los datos de la cotización existente</p>
        </div>
        
        <div class="alert alert-info">
            <i class="fas fa-info-circle" style="font-size: 20px;"></i>
            <div>
                <strong>Importante:</strong> Los cambios se guardarán inmediatamente al actualizar la cotización.
            </div>
        </div>
        
        <form id="formEditarCotizacion" method="POST" action="procesar_editar_cotizacion.php">
            <input type="hidden" name="cotizacion_id" value="<?php echo $cotizacion_id; ?>">
            
            <!-- DATOS DEL CLIENTE -->
            <div class="form-section">
                <h2 class="section-title">👤 Datos del Cliente</h2>
                <div class="form-grid">
                    <div class="form-group">
                        <label>Nombre *</label>
                        <input type="text" name="nombre" required 
                               value="<?php echo htmlspecialchars($cliente['nombre']); ?>">
                    </div>
                    <div class="form-group">
                        <label>Apellidos</label>
                        <input type="text" name="apellidos" 
                               value="<?php echo htmlspecialchars($cliente['apellidos']); ?>">
                    </div>
                    <div class="form-group">
                        <label>Email *</label>
                        <input type="email" name="email" required 
                               value="<?php echo htmlspecialchars($cliente['email']); ?>">
                    </div>
                    <div class="form-group">
                        <label>Teléfono *</label>
                        <input type="tel" name="telefono" required 
                               value="<?php echo htmlspecialchars($cliente['telefono']); ?>">
                    </div>
                    <div class="form-group">
                        <label>Teléfono Alternativo</label>
                        <input type="tel" name="telefono_alternativo" 
                               value="<?php echo htmlspecialchars($cliente['telefono_alternativo']); ?>">
                    </div>
                </div>
                <div class="form-group">
                    <label>Notas del Cliente</label>
                    <textarea name="notas_cliente"><?php echo htmlspecialchars($cliente['notas']); ?></textarea>
                </div>
            </div>
            
            <!-- ORIGEN -->
            <div class="form-section">
                <h2 class="section-title">📤 Dirección de Origen</h2>
                <div class="form-grid">
                    <div class="form-group">
                        <label>Código Postal *</label>
                        <input type="text" name="recogida_codigo_postal" required 
                               value="<?php echo htmlspecialchars($cotizacion['recogida_codigo_postal']); ?>">
                    </div>
                    <div class="form-group">
                        <label>Localidad *</label>
                        <input type="text" name="recogida_localidad" required 
                               value="<?php echo htmlspecialchars($cotizacion['recogida_localidad']); ?>">
                    </div>
                    <div class="form-group">
                        <label>Provincia *</label>
                        <input type="text" name="recogida_provincia" required 
                               value="<?php echo htmlspecialchars($cotizacion['recogida_provincia']); ?>">
                    </div>
                    <div class="form-group">
                        <label>Tipo de Propiedad *</label>
                        <select name="recogida_tipo_propiedad_id" required>
                            <?php foreach ($tipos_propiedad as $tipo): ?>
                                <option value="<?php echo $tipo['id']; ?>" 
                                        <?php echo $tipo['id'] == $cotizacion['recogida_tipo_propiedad_id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($tipo['nombre']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label>Dirección Completa *</label>
                    <input type="text" name="recogida_direccion" required 
                           value="<?php echo htmlspecialchars($cotizacion['recogida_direccion']); ?>">
                </div>
            </div>
            
            <!-- DESTINO -->
            <div class="form-section">
                <h2 class="section-title">📥 Dirección de Destino</h2>
                <div class="form-grid">
                    <div class="form-group">
                        <label>Código Postal *</label>
                        <input type="text" name="entrega_codigo_postal" required 
                               value="<?php echo htmlspecialchars($cotizacion['entrega_codigo_postal']); ?>">
                    </div>
                    <div class="form-group">
                        <label>Localidad *</label>
                        <input type="text" name="entrega_localidad" required 
                               value="<?php echo htmlspecialchars($cotizacion['entrega_localidad']); ?>">
                    </div>
                    <div class="form-group">
                        <label>Provincia *</label>
                        <input type="text" name="entrega_provincia" required 
                               value="<?php echo htmlspecialchars($cotizacion['entrega_provincia']); ?>">
                    </div>
                    <div class="form-group">
                        <label>Tipo de Propiedad *</label>
                        <select name="entrega_tipo_propiedad_id" required>
                            <?php foreach ($tipos_propiedad as $tipo): ?>
                                <option value="<?php echo $tipo['id']; ?>" 
                                        <?php echo $tipo['id'] == $cotizacion['entrega_tipo_propiedad_id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($tipo['nombre']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label>Dirección Completa *</label>
                    <input type="text" name="entrega_direccion" required 
                           value="<?php echo htmlspecialchars($cotizacion['entrega_direccion']); ?>">
                </div>
            </div>
            
            <!-- FECHA Y ESTADO -->
            <div class="form-section">
                <h2 class="section-title">📅 Fecha y Estado</h2>
                <div class="form-grid">
                    <div class="form-group">
                        <label>Fecha de Mudanza</label>
                        <input type="date" name="fecha_mudanza" id="fecha_mudanza" 
                               value="<?php echo $cotizacion['fecha_mudanza']; ?>"
                               <?php echo $cotizacion['sin_fecha'] ? 'disabled' : ''; ?>>
                    </div>
                    <div class="form-group">
                        <label>Estado</label>
                        <select name="estado">
                            <option value="borrador" <?php echo $cotizacion['estado'] == 'borrador' ? 'selected' : ''; ?>>Borrador</option>
                            <option value="pendiente" <?php echo $cotizacion['estado'] == 'pendiente' ? 'selected' : ''; ?>>Pendiente</option>
                            <option value="confirmada" <?php echo $cotizacion['estado'] == 'confirmada' ? 'selected' : ''; ?>>Confirmada</option>
                            <option value="completada" <?php echo $cotizacion['estado'] == 'completada' ? 'selected' : ''; ?>>Completada</option>
                            <option value="cancelada" <?php echo $cotizacion['estado'] == 'cancelada' ? 'selected' : ''; ?>>Cancelada</option>
                        </select>
                    </div>
                </div>
                <div class="checkbox-group">
                    <input type="checkbox" name="sin_fecha" id="sin_fecha" value="1" 
                           <?php echo $cotizacion['sin_fecha'] ? 'checked' : ''; ?>
                           onchange="toggleFecha()">
                    <label for="sin_fecha" style="margin: 0;">Sin fecha definida</label>
                </div>
            </div>
            
            <!-- SELECCIÓN DE ITEMS -->
            <div class="items-selector">
                <h2 class="section-title">📦 Seleccionar Artículos</h2>
                
                <?php foreach ($categorias as $categoria): ?>
                    <?php if (isset($items_mudanza[$categoria['id']])): ?>
                    <div class="categoria-grupo">
                        <div class="categoria-header" onclick="toggleCategoria(<?php echo $categoria['id']; ?>)">
                            <span><?php echo htmlspecialchars($categoria['nombre']); ?></span>
                            <i class="fas fa-chevron-down" id="icon-<?php echo $categoria['id']; ?>"></i>
                        </div>
                        <div class="categoria-items" id="cat-<?php echo $categoria['id']; ?>">
                            <?php foreach ($items_mudanza[$categoria['id']] as $item): ?>
                                <?php $cantidad = isset($items_seleccionados[$item['id']]) ? $items_seleccionados[$item['id']] : 0; ?>
                                <div class="item-card <?php echo $cantidad > 0 ? 'selected' : ''; ?>" id="card-<?php echo $item['id']; ?>">
                                    <div class="item-header">
                                        <input type="checkbox" 
                                               class="item-checkbox" 
                                               id="item-<?php echo $item['id']; ?>" 
                                               value="<?php echo $item['id']; ?>"
                                               data-precio="<?php echo $item['precio_base']; ?>"
                                               onchange="toggleItem(<?php echo $item['id']; ?>)"
                                               <?php echo $cantidad > 0 ? 'checked' : ''; ?>>
                                        <label for="item-<?php echo $item['id']; ?>" class="item-nombre">
                                            <?php echo htmlspecialchars($item['nombre']); ?>
                                        </label>
                                        <span class="item-precio">€<?php echo number_format($item['precio_base'], 2); ?></span>
                                    </div>
                                    <div class="item-cantidad" id="cantidad-<?php echo $item['id']; ?>" 
                                         style="display: <?php echo $cantidad > 0 ? 'flex' : 'none'; ?>;">
                                        <label>Cantidad:</label>
                                        <input type="number" 
                                               name="items[<?php echo $item['id']; ?>]" 
                                               min="1" 
                                               value="<?php echo $cantidad > 0 ? $cantidad : 1; ?>"
                                               onchange="calcularTotal()">
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
            
            <!-- RESUMEN -->
            <div class="resumen-cotizacion">
                <h2 class="section-title">💰 Resumen</h2>
                <div class="resumen-row">
                    <span class="resumen-label">Items seleccionados:</span>
                    <span class="resumen-value" id="total-items">0</span>
                </div>
                <div class="resumen-row">
                    <span class="resumen-label">Subtotal:</span>
                    <span class="resumen-value" id="subtotal">€0.00</span>
                </div>
                <div class="resumen-row">
                    <span class="resumen-label">TOTAL:</span>
                    <span class="resumen-total" id="total">€0.00</span>
                </div>
            </div>
            
            <!-- ACCIONES -->
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Guardar Cambios
                </button>
                <a href="ver_cotizacion.php?id=<?php echo $cotizacion_id; ?>" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Cancelar
                </a>
            </div>
        </form>
    </div>
</div>

<script>
    function toggleFecha() {
        const sinFecha = document.getElementById('sin_fecha').checked;
        const fechaInput = document.getElementById('fecha_mudanza');
        fechaInput.disabled = sinFecha;
        if (sinFecha) {
            fechaInput.value = '';
        }
    }
    
    function toggleCategoria(catId) {
        const catItems = document.getElementById('cat-' + catId);
        const icon = document.getElementById('icon-' + catId);
        
        if (catItems.style.display === 'none') {
            catItems.style.display = 'grid';
            icon.style.transform = 'rotate(0deg)';
        } else {
            catItems.style.display = 'none';
            icon.style.transform = 'rotate(-90deg)';
        }
    }
    
    function toggleItem(itemId) {
        const checkbox = document.getElementById('item-' + itemId);
        const cantidadDiv = document.getElementById('cantidad-' + itemId);
        const card = document.getElementById('card-' + itemId);
        
        if (checkbox.checked) {
            cantidadDiv.style.display = 'flex';
            card.classList.add('selected');
        } else {
            cantidadDiv.style.display = 'none';
            card.classList.remove('selected');
        }
        
        calcularTotal();
    }
    
    function calcularTotal() {
        let totalItems = 0;
        let subtotal = 0;
        
        document.querySelectorAll('.item-checkbox:checked').forEach(checkbox => {
            const itemId = checkbox.value;
            const precio = parseFloat(checkbox.dataset.precio);
            const cantidad = parseInt(document.querySelector(`input[name="items[${itemId}]"]`).value) || 1;
            
            totalItems += cantidad;
            subtotal += precio * cantidad;
        });
        
        document.getElementById('total-items').textContent = totalItems;
        document.getElementById('subtotal').textContent = '€' + subtotal.toFixed(2);
        document.getElementById('total').textContent = '€' + subtotal.toFixed(2);
    }
    
    // Calcular total inicial
    document.addEventListener('DOMContentLoaded', function() {
        calcularTotal();
    });
</script>

<?php include 'footer.php'; ?>