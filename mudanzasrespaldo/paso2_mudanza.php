<?php
// paso2_mudanza.php
require_once 'db.php';
session_start();

// Verificar que existe el paso 1
if (!isset($_SESSION['paso1'])) {
    header('Location: paso1_mudanza.php');
    exit;
}

$conn = getConnection();

// Obtener categorías e items
$categorias = array();
$query = "SELECT id, nombre, icono FROM categorias_items WHERE activo = 1 ORDER BY orden";
$result = $conn->query($query);
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $cat_id = $row['id'];
        $categorias[$cat_id] = array(
            'nombre' => $row['nombre'],
            'icono' => $row['icono'],
            'items' => array()
        );
        
        // Obtener items de esta categoría
        $query_items = "SELECT id, nombre, precio_base, metros_cubicos FROM items_mudanza 
                        WHERE categoria_id = ? AND activo = 1 ORDER BY orden";
        $stmt = $conn->prepare($query_items);
        $stmt->bind_param("i", $cat_id);
        $stmt->execute();
        $result_items = $stmt->get_result();
        
        while ($item = $result_items->fetch_assoc()) {
            $categorias[$cat_id]['items'][] = $item;
        }
        $stmt->close();
    }
}

// Procesar formulario si se envía
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['siguiente'])) {
    $items_seleccionados = array();
    
    foreach ($_POST as $key => $value) {
        if (strpos($key, 'item_') === 0 && $value > 0) {
            $item_id = str_replace('item_', '', $key);
            $items_seleccionados[$item_id] = intval($value);
        }
    }
    
    $_SESSION['paso2'] = array(
        'items' => $items_seleccionados,
        'total' => isset($_POST['total_general']) ? floatval($_POST['total_general']) : 0
    );
    
    // Redirigir al siguiente paso
    header('Location: paso3_mudanza.php');
    exit;
}

$conn->close();

function obtenerIcono($tipo) {
    $iconos = array(
        'salon' => '🛋️',
        'comedor' => '🍽️',
        'cocina' => '🍳',
        'oficina' => '💼',
        'dormitorios' => '🛏️',
        'banos' => '🚿',
        'jardin' => '🌳',
        'cajas' => '📦',
        'habitacion_infantil' => '👶',
        'terraza' => '🏖️',
        'garaje' => '🚗',
        'electrodomesticos' => '🔌'
    );
    
    return isset($iconos[$tipo]) ? $iconos[$tipo] : '📦';
}
require_once 'header.php';

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventario - Paso 2</title>
    <style>
        .item-metros {
            display: none;
        }
        .item-price {
            display: none;
        }
        span#total_general {
            display: none;
        }
        span.total-label {
            display: none;
        }
        .item-subtotal {
            min-width: 80px;
            text-align: right;
            font-size: 16px;
            font-weight: 600;
            display: none !important;
            color: #00a8e1;
        }
        .total-display {
            display: none;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background-color: #f5f5f5;
            padding: 20px;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            padding: 30px;
        }
        
        .header {
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #f0f0f0;
        }
        
        h1 {
            color: #333;
            font-size: 24px;
            margin-bottom: 10px;
        }
        
        .tabs-container {
            border-bottom: 2px solid #e0e0e0;
            margin-bottom: 30px;
            overflow-x: auto;
            white-space: nowrap;
        }
        
        .tabs {
            display: inline-flex;
            gap: 5px;
        }
        
        .tab {
            padding: 15px 20px;
            background: transparent;
            border: none;
            cursor: pointer;
            font-size: 14px;
            color: #666;
            transition: all 0.3s;
            border-bottom: 3px solid transparent;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 5px;
            min-width: 100px;
        }
        
        .tab:hover {
            color: #333;
            background: #f9f9f9;
        }
        
        .tab.active {
            color: #00a8e1;
            border-bottom-color: #00a8e1;
            font-weight: 600;
        }
        
        .tab-icon {
            font-size: 24px;
        }
        
        .tab-content {
            display: none;
            animation: fadeIn 0.3s;
        }
        
        .tab-content.active {
            display: block;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .item-list {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        
        .item-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 20px;
            background: #fafafa;
            border-radius: 8px;
            border: 1px solid #e0e0e0;
            transition: all 0.3s;
        }
        
        .item-row:hover {
            background: #f0f0f0;
            border-color: #00a8e1;
        }
        
        .item-info {
            flex: 1;
        }
        
        .item-name {
            font-size: 15px;
            color: #333;
            font-weight: 500;
        }
        
        .item-price {
            font-size: 13px;
            color: #666;
            margin-top: 3px;
        }
        
        .item-controls {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .quantity-control {
            display: flex;
            align-items: center;
            gap: 10px;
            background: white;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 5px;
        }
        
        .quantity-btn {
            width: 32px;
            height: 32px;
            border: none;
            background: #00a8e1;
            color: white;
            border-radius: 6px;
            cursor: pointer;
            font-size: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
        }
        
        .quantity-btn:hover {
            background: #0096cc;
            transform: scale(1.05);
        }
        
        .quantity-btn:disabled {
            background: #ccc;
            cursor: not-allowed;
            transform: scale(1);
        }
        
        .quantity-input {
            width: 60px;
            text-align: center;
            border: none;
            font-size: 16px;
            font-weight: 600;
            color: #333;
        }
        
        .item-subtotal {
            min-width: 80px;
            text-align: right;
            font-size: 16px;
            font-weight: 600;
            color: #00a8e1;
        }
        
        .add-custom {
            margin-top: 20px;
            padding: 15px;
            background: #fff9e6;
            border-radius: 8px;
            border-left: 4px solid #ffc107;
        }
        
        .add-custom input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 6px;
            margin-top: 10px;
        }
        
        .add-custom textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 6px;
            margin-top: 10px;
            resize: vertical;
            min-height: 80px;
        }
        
        .total-section {
            position: sticky;
            bottom: 0;
            background: white;
            padding: 20px;
            margin: 30px -30px -30px -30px;
            border-top: 2px solid #e0e0e0;
            border-radius: 0 0 12px 12px;
        }
        
        .total-display {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .total-label {
            font-size: 20px;
            font-weight: 600;
            color: #333;
        }
        
        .total-amount {
            font-size: 32px;
            font-weight: 700;
            color: #00a8e1;
        }
        
        .navigation-buttons {
            display: flex;
            justify-content: space-between;
            gap: 15px;
        }
        
        .btn {
            padding: 15px 30px;
            border: none;
            border-radius: 50px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .btn-volver {
            background: #f0f0f0;
            color: #666;
        }
        
        .btn-volver:hover {
            background: #e0e0e0;
            color: #333;
        }
        
        .btn-siguiente {
            background: linear-gradient(135deg, #e92828 0%, #970d0dff 100%);
            color: white;
            flex: 1;
            justify-content: center;
        }
        
        .btn-siguiente:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(233, 30, 99, 0.4);
        }
        
        @media (max-width: 768px) {
            .tabs {
                flex-wrap: wrap;
            }
            
            .tab {
                min-width: 80px;
                padding: 10px;
                font-size: 12px;
            }
            
            .tab-icon {
                font-size: 20px;
            }
            
            .item-row {
                flex-direction: column;
                gap: 15px;
                align-items: flex-start;
            }
            
            .item-controls {
                width: 100%;
                justify-content: space-between;
            }
        }
        
        /* Modal de advertencia */
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 9999;
            animation: fadeIn 0.3s;
        }
        
        .modal-overlay.show {
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .modal-content {
            background: white;
            border-radius: 16px;
            padding: 30px;
            max-width: 400px;
            width: 90%;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
            animation: slideUp 0.3s;
            text-align: center;
        }
        
        .modal-icon {
            font-size: 60px;
            margin-bottom: 20px;
        }
        
        .modal-title {
            font-size: 20px;
            font-weight: 600;
            color: #333;
            margin-bottom: 10px;
        }
        
        .modal-message {
            font-size: 15px;
            color: #666;
            margin-bottom: 25px;
            line-height: 1.5;
        }
        
        .modal-button {
            background: linear-gradient(135deg, #e92828 0%, #970d0dff 100%);
            color: white;
            border: none;
            padding: 12px 40px;
            border-radius: 50px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .modal-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(233, 40, 40, 0.4);
        }
        
        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Inventario</h1>
            <p style="color: #666;">Seleccione los artículos que desea mudar</p>
        </div>
        
        <form method="POST" id="formInventario">
            <!-- TABS -->
            <div class="tabs-container">
                <div class="tabs">
                    <?php $first = true; foreach ($categorias as $cat_id => $categoria): ?>
                        <button type="button" class="tab <?php echo $first ? 'active' : ''; ?>" 
                                onclick="cambiarTab(<?php echo $cat_id; ?>)">
                            <span class="tab-icon"><?php echo obtenerIcono($categoria['icono']); ?></span>
                            <span><?php echo htmlspecialchars($categoria['nombre']); ?></span>
                        </button>
                    <?php $first = false; endforeach; ?>
                </div>
            </div>
            
            <!-- CONTENIDO DE TABS -->
            <?php $first = true; foreach ($categorias as $cat_id => $categoria): ?>
                <div class="tab-content <?php echo $first ? 'active' : ''; ?>" id="tab-<?php echo $cat_id; ?>">
                    <div class="item-list">
                        <?php foreach ($categoria['items'] as $item): ?>
                            <div class="item-row">
                                <div class="item-info">
                                    <div class="item-name"><?php echo htmlspecialchars($item['nombre']); ?></div>
                                    <div class="item-metros"><?php echo number_format($item['metros_cubicos'], 2); ?> m³</div>
                                    <div class="item-price">€<?php echo number_format($item['precio_base'], 2); ?> por unidad</div>
                                </div>
                                <div class="item-controls">
                                    <div class="quantity-control">
                                        <button type="button" class="quantity-btn" 
                                                onclick="cambiarCantidad(<?php echo $item['id']; ?>, -1)">−</button>
                                        <input type="number" 
                                               class="quantity-input" 
                                               id="item_<?php echo $item['id']; ?>" 
                                               name="item_<?php echo $item['id']; ?>"
                                               value="0" 
                                               min="0" 
                                               max="999"
                                               data-precio="<?php echo $item['precio_base']; ?>"
                                               onchange="calcularTotal()">
                                        <button type="button" class="quantity-btn" 
                                                onclick="cambiarCantidad(<?php echo $item['id']; ?>, 1)">+</button>
                                    </div>
                                    <div class="item-subtotal" id="subtotal_<?php echo $item['id']; ?>">€0.00</div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <div class="add-custom">
                        <strong>¿No encuentra el artículo?</strong>
                        <input type="text" placeholder="Añada más objetos aquí">
                        <textarea placeholder="Si no encuentra el artículo, añádalo aquí"></textarea>
                    </div>
                </div>
            <?php $first = false; endforeach; ?>
            
            <!-- TOTAL Y NAVEGACIÓN -->
            <div class="total-section">
                <div class="total-display">
                    <span class="total-label">Total:</span>
                    <span class="total-amount" id="total_general">€0.00</span>
                </div>
                <input type="hidden" name="total_general" id="total_general_hidden" value="0">
                
                <div class="navigation-buttons">
                    <button type="button" class="btn btn-volver" onclick="window.location.href='paso1_mudanza.php'">
                        <span>←</span> Volver
                    </button>
                    <button type="submit" name="siguiente" class="btn btn-siguiente">
                        Siguiente Paso <span>→</span>
                    </button>
                </div>
            </div>
        </form>
   
    </div>
    
    <!-- Modal de advertencia -->
    <div class="modal-overlay" id="modalAdvertencia">
        <div class="modal-content">
            <div class="modal-icon">⚠️</div>
            <div class="modal-title">Seleccione al menos un artículo</div>
            <div class="modal-message">Para continuar con su presupuesto de mudanza, debe seleccionar al menos un artículo del inventario.</div>
            <button class="modal-button" onclick="cerrarModal()">Entendido</button>
        </div>
    </div>
    
    <footer style="background: #e92828; color: white !important; text-align: center; padding: 20px 0; margin-top: 50px;">
           <p style="margin: 0; font-size: 14px;">Copyright © Todos los derechos reservados.</p>
        </footer>
    <script>
        // Cambiar entre tabs
        function cambiarTab(catId) {
            // Ocultar todos los tabs
            var tabs = document.querySelectorAll('.tab');
            var contents = document.querySelectorAll('.tab-content');
            
            tabs.forEach(function(tab) {
                tab.classList.remove('active');
            });
            
            contents.forEach(function(content) {
                content.classList.remove('active');
            });
            
            // Mostrar el tab seleccionado
            event.target.closest('.tab').classList.add('active');
            document.getElementById('tab-' + catId).classList.add('active');
        }
        
        // Cambiar cantidad
        function cambiarCantidad(itemId, cambio) {
            var input = document.getElementById('item_' + itemId);
            var valorActual = parseInt(input.value) || 0;
            var nuevoValor = Math.max(0, valorActual + cambio);
            
            input.value = nuevoValor;
            calcularTotal();
        }
        
        // Calcular total
        function calcularTotal() {
            var total = 0;
            var inputs = document.querySelectorAll('.quantity-input');
            
            inputs.forEach(function(input) {
                var cantidad = parseInt(input.value) || 0;
                var precio = parseFloat(input.getAttribute('data-precio')) || 0;
                var subtotal = cantidad * precio;
                
                // Actualizar subtotal del item
                var itemId = input.id.replace('item_', '');
                var subtotalElement = document.getElementById('subtotal_' + itemId);
                if (subtotalElement) {
                    subtotalElement.textContent = '€' + subtotal.toFixed(2);
                }
                
                total += subtotal;
            });
            
            // Actualizar total general
            document.getElementById('total_general').textContent = '€' + total.toFixed(2);
            document.getElementById('total_general_hidden').value = total.toFixed(2);
        }
        
        // Validar que se seleccione al menos un producto
        document.getElementById('formInventario').addEventListener('submit', function(e) {
            var inputs = document.querySelectorAll('.quantity-input');
            var haySeleccion = false;
            
            inputs.forEach(function(input) {
                var cantidad = parseInt(input.value) || 0;
                if (cantidad > 0) {
                    haySeleccion = true;
                }
            });
            
            if (!haySeleccion) {
                e.preventDefault();
                mostrarModal();
                return false;
            }
        });
        
        // Mostrar modal
        function mostrarModal() {
            document.getElementById('modalAdvertencia').classList.add('show');
        }
        
        // Cerrar modal
        function cerrarModal() {
            document.getElementById('modalAdvertencia').classList.remove('show');
        }
        
        // Cerrar modal al hacer clic fuera
        document.getElementById('modalAdvertencia').addEventListener('click', function(e) {
            if (e.target === this) {
                cerrarModal();
            }
        });
        
        // Inicializar
        calcularTotal();
    </script>
</body>
</html>