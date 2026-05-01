<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

// Verificar que existe paso1
if (!isset($_SESSION['paso1'])) {
    header('Location: paso1_mudanza.php');
    exit;
}

require_once 'db.php';
$conn = getConnection();

// Obtener habitaciones
$habitaciones = [];
$query = "SELECT id, nombre, icono FROM habitaciones WHERE activo = 1 ORDER BY orden";
$result = $conn->query($query);

if (!$result) {
    die("Error al cargar habitaciones: " . $conn->error . "<br>Verifica que la tabla 'habitaciones' exista en tu base de datos.");
}

while ($row = $result->fetch_assoc()) {
    $habitaciones[] = $row;
}

// Obtener objetos agrupados por habitación
$objetos_por_habitacion = [];
$query = "SELECT o.id, o.habitacion_id, o.nombre, o.volumen_m3, o.icono, h.nombre as habitacion_nombre 
          FROM objetos o 
          INNER JOIN habitaciones h ON o.habitacion_id = h.id 
          WHERE o.activo = 1 
          ORDER BY h.orden, o.nombre";
$result = $conn->query($query);

if (!$result) {
    die("Error al cargar objetos: " . $conn->error);
}

while ($row = $result->fetch_assoc()) {
    if (!isset($objetos_por_habitacion[$row['habitacion_id']])) {
        $objetos_por_habitacion[$row['habitacion_id']] = [];
    }
    $objetos_por_habitacion[$row['habitacion_id']][] = $row;
}

// Procesar formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['siguiente'])) {
    $objetos_seleccionados = json_decode($_POST['objetos_seleccionados'] ?? '[]', true);
    
    $total_volumen = 0;
    $total_objetos = count($objetos_seleccionados);
    
    foreach ($objetos_seleccionados as $objeto) {
        $total_volumen += floatval($objeto['volumen']);
    }
    
    $precio_por_m3 = 40;
    $total_costo = $total_volumen * $precio_por_m3;
    
    $_SESSION['paso2'] = [
        'objetos_seleccionados' => $objetos_seleccionados,
        'total_volumen' => $total_volumen,
        'total_objetos' => $total_objetos,
        'total_costo' => $total_costo
    ];
    
    header('Location: paso3_mudanza.php');
    exit;
}

$referencia = $_SESSION['referencia_cotizacion'] ?? '';
$conn->close();

require_once 'header.php';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventario de Mudanza - Paso 2</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/dragula/3.7.3/dragula.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background-color: #f5f5f5;
            padding: 20px;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            padding: 30px;
        }

        .header {
            text-align: center;
            margin-bottom: 40px;
        }

        .header h1 {
            color: #333;
            font-size: 32px;
            margin-bottom: 10px;
        }

        .header p {
            color: #666;
            font-size: 16px;
        }

        .referencia {
            text-align: center;
            color: #999;
            font-size: 14px;
            margin-bottom: 30px;
        }

        .main-layout {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 30px;
        }

        .habitaciones-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 20px;
        }

        .habitacion-card {
            background: #fafafa;
            border-radius: 8px;
            padding: 20px;
            border: 2px solid #e0e0e0;
        }

        .habitacion-header {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 2px solid #e0e0e0;
        }

        .habitacion-icon {
            font-size: 28px;
        }

        .habitacion-nombre {
            font-size: 18px;
            font-weight: 600;
            color: #333;
        }

        .objetos-disponibles {
            min-height: 100px;
            padding: 10px;
            background: white;
            border-radius: 6px;
            border: 2px dashed #ddd;
        }

        .objeto-item {
            background: white;
            border: 1px solid #e0e0e0;
            border-radius: 6px;
            padding: 12px;
            margin-bottom: 8px;
            cursor: move;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s;
        }

        .objeto-item:hover {
            border-color: #e92828;
            box-shadow: 0 2px 8px rgba(233, 40, 40, 0.2);
            transform: translateY(-2px);
        }

        .objeto-item.gu-mirror {
            opacity: 0.8;
            cursor: grabbing;
        }

        .objeto-icon {
            font-size: 24px;
        }

        .objeto-info {
            flex: 1;
        }

        .objeto-nombre {
            font-weight: 600;
            color: #333;
            font-size: 14px;
        }

        .objeto-volumen {
            font-size: 12px;
            color: #999;
        }

        .sidebar {
            position: sticky;
            top: 20px;
            height: fit-content;
        }

        .zona-seleccionados {
            background: linear-gradient(135deg, #e92828 0%, #b61818 100%);
            border-radius: 12px;
            padding: 20px;
            color: white;
            margin-bottom: 20px;
        }

        .zona-seleccionados h3 {
            margin-bottom: 15px;
            font-size: 20px;
        }

        .objetos-seleccionados {
            min-height: 200px;
            max-height: 400px;
            overflow-y: auto;
            padding: 10px;
            background: rgba(255,255,255,0.1);
            border-radius: 8px;
            border: 2px dashed rgba(255,255,255,0.3);
        }

        .objetos-seleccionados .objeto-item {
            background: white;
            color: #333;
        }

        .resumen-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .resumen-card h3 {
            color: #333;
            margin-bottom: 15px;
            font-size: 18px;
        }

        .resumen-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 12px;
            padding-bottom: 12px;
            border-bottom: 1px solid #f0f0f0;
        }

        .resumen-item:last-child {
            border-bottom: none;
        }

        .resumen-total {
            display: flex;
            justify-content: space-between;
            font-size: 20px;
            font-weight: 700;
            color: #e92828;
            margin-top: 15px;
            padding-top: 15px;
            border-top: 2px solid #e0e0e0;
        }

        .btn-container {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }

        .btn {
            flex: 1;
            padding: 15px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-primary {
            background: linear-gradient(135deg, #e92828 0%, #b61818 100%);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(233, 40, 40, 0.4);
        }

        .btn-secondary {
            background: #6c757d;
            color: white;
        }

        .gu-transit {
            opacity: 0.5;
        }

        @media (max-width: 1024px) {
            .main-layout {
                grid-template-columns: 1fr;
            }

            .sidebar {
                position: static;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📦 Selecciona tus objetos</h1>
            <p>Arrastra los objetos que vas a mudar a la zona de seleccionados</p>
        </div>

        <div class="referencia">Referencia: <?php echo htmlspecialchars($referencia); ?></div>

        <form method="POST" id="formInventario">
            <div class="main-layout">
                <div class="habitaciones-container">
                    <?php if (empty($habitaciones)): ?>
                        <div style="grid-column: 1/-1; padding: 40px; text-align: center; color: #999;">
                            <h2>⚠️ No hay habitaciones configuradas</h2>
                            <p>Por favor, contacta al administrador para configurar el inventario.</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($habitaciones as $habitacion): ?>
                            <div class="habitacion-card">
                                <div class="habitacion-header">
                                    <span class="habitacion-icon"><?php echo $habitacion['icono'] ?? '🏠'; ?></span>
                                    <span class="habitacion-nombre"><?php echo htmlspecialchars($habitacion['nombre']); ?></span>
                                </div>

                                <div class="objetos-disponibles" data-habitacion="<?php echo $habitacion['id']; ?>">
                                    <?php 
                                    $habitacion_id = $habitacion['id'];
                                    if (isset($objetos_por_habitacion[$habitacion_id])): 
                                        foreach ($objetos_por_habitacion[$habitacion_id] as $objeto):
                                    ?>
                                        <div class="objeto-item" 
                                             data-id="<?php echo $objeto['id']; ?>"
                                             data-nombre="<?php echo htmlspecialchars($objeto['nombre']); ?>"
                                             data-volumen="<?php echo $objeto['volumen_m3']; ?>">
                                            <span class="objeto-icon"><?php echo $objeto['icono'] ?? '📦'; ?></span>
                                            <div class="objeto-info">
                                                <div class="objeto-nombre"><?php echo htmlspecialchars($objeto['nombre']); ?></div>
                                                <div class="objeto-volumen"><?php echo number_format($objeto['volumen_m3'], 2); ?> m³</div>
                                            </div>
                                        </div>
                                    <?php 
                                        endforeach;
                                    else:
                                    ?>
                                        <div style="padding: 20px; text-align: center; color: #999; font-size: 13px;">
                                            Sin objetos disponibles
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <div class="sidebar">
                    <div class="zona-seleccionados">
                        <h3>🎯 Objetos seleccionados</h3>
                        <div class="objetos-seleccionados" id="objetos-seleccionados">
                            <div style="padding: 20px; text-align: center; color: rgba(255,255,255,0.7); font-size: 14px;">
                                Arrastra aquí los objetos que vas a mudar
                            </div>
                        </div>
                    </div>

                    <div class="resumen-card">
                        <h3>📊 Resumen</h3>
                        <div class="resumen-item">
                            <span>Total objetos:</span>
                            <span id="total-objetos">0</span>
                        </div>
                        <div class="resumen-item">
                            <span>Volumen total:</span>
                            <span id="total-volumen">0.00 m³</span>
                        </div>
                        <div class="resumen-item">
                            <span>Costo por distancia:</span>
                            <span><?php echo number_format($_SESSION['paso1']['costo_distancia'] ?? 0, 2); ?> €</span>
                        </div>
                        <div class="resumen-item">
                            <span>Costo por volumen:</span>
                            <span id="costo-volumen">0.00 €</span>
                        </div>
                        <div class="resumen-total">
                            <span>TOTAL</span>
                            <span id="total-final"><?php echo number_format($_SESSION['paso1']['costo_distancia'] ?? 0, 2); ?> €</span>
                        </div>
                    </div>

                    <div class="btn-container">
                        <button type="button" class="btn btn-secondary" onclick="window.location.href='paso1_mudanza.php'">
                            ← Volver
                        </button>
                        <button type="submit" name="siguiente" class="btn btn-primary">
                            Continuar →
                        </button>
                    </div>
                </div>
            </div>

            <input type="hidden" name="objetos_seleccionados" id="objetos_seleccionados_input">
        </form>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/dragula/3.7.3/dragula.min.js"></script>
    <script>
        const PRECIO_POR_M3 = 40;
        const costoDistancia = <?php echo floatval($_SESSION['paso1']['costo_distancia'] ?? 0); ?>;
        let objetosSeleccionados = [];

        // Obtener todos los contenedores
        const contenedores = [
            ...document.querySelectorAll('.objetos-disponibles'),
            document.getElementById('objetos-seleccionados')
        ];

        // Inicializar Dragula
        const drake = dragula(contenedores, {
            copy: function(el, source) {
                return source.classList.contains('objetos-disponibles');
            },
            accepts: function(el, target) {
                return target.id === 'objetos-seleccionados';
            }
        });

        drake.on('drop', function(el, target, source) {
            if (target && target.id === 'objetos-seleccionados') {
                actualizarResumen();
            }
        });

        drake.on('remove', function(el, container) {
            if (container && container.id === 'objetos-seleccionados') {
                actualizarResumen();
            }
        });

        function actualizarResumen() {
            const contenedor = document.getElementById('objetos-seleccionados');
            const objetos = contenedor.querySelectorAll('.objeto-item');
            
            let totalObjetos = 0;
            let totalVolumen = 0;
            objetosSeleccionados = [];

            objetos.forEach(objeto => {
                const id = objeto.dataset.id;
                const nombre = objeto.dataset.nombre;
                const volumen = parseFloat(objeto.dataset.volumen);

                if (id) {
                    totalObjetos++;
                    totalVolumen += volumen;
                    objetosSeleccionados.push({
                        id: id,
                        nombre: nombre,
                        volumen: volumen
                    });
                }
            });

            const costoVolumen = totalVolumen * PRECIO_POR_M3;
            const totalFinal = costoDistancia + costoVolumen;

            document.getElementById('total-objetos').textContent = totalObjetos;
            document.getElementById('total-volumen').textContent = totalVolumen.toFixed(2) + ' m³';
            document.getElementById('costo-volumen').textContent = costoVolumen.toFixed(2) + ' €';
            document.getElementById('total-final').textContent = totalFinal.toFixed(2) + ' €';
            document.getElementById('objetos_seleccionados_input').value = JSON.stringify(objetosSeleccionados);
        }

        document.getElementById('formInventario').addEventListener('submit', function(e) {
            if (objetosSeleccionados.length === 0) {
                e.preventDefault();
                alert('Por favor, arrastra al menos un objeto a la zona de seleccionados');
                return false;
            }
            return true;
        });
    </script>
</body>
</html>