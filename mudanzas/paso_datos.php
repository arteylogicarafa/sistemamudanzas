<?php
// paso_datos.php
require_once 'enviar_email_notificacion_datos.php';
session_start();

// Verificar que existen los pasos anteriores
if (!isset($_SESSION['paso1']) || !isset($_SESSION['paso2'])) {
    header('Location: paso1_mudanza.php');
    exit;
}

// Procesar formulario si se envía
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['siguiente'])) {
    // Validar campos obligatorios
    $errores = array();
    
    if (empty(trim($_POST['nombre']))) {
        $errores[] = 'El nombre es obligatorio';
    }
    if (empty(trim($_POST['apellidos']))) {
        $errores[] = 'Los apellidos son obligatorios';
    }
    if (empty(trim($_POST['email']))) {
        $errores[] = 'El email es obligatorio';
    } elseif (!filter_var(trim($_POST['email']), FILTER_VALIDATE_EMAIL)) {
        $errores[] = 'El email no es válido';
    }
    if (empty(trim($_POST['telefono']))) {
        $errores[] = 'El teléfono es obligatorio';
    }
    
    // Si no hay errores, guardar en sesión y enviar email
    if (empty($errores)) {
        $_SESSION['paso_datos'] = array(
            'nombre' => trim($_POST['nombre']),
            'apellidos' => trim($_POST['apellidos']),
            'email' => trim($_POST['email']),
            'telefono' => trim($_POST['telefono']),
            'telefono_alternativo' => trim($_POST['telefono_alternativo']),
            'notas' => trim($_POST['notas'])
        );
        
        // ========================================
        // ENVIAR EMAIL DE NOTIFICACIÓN A LA EMPRESA
        // ========================================
        try {
            $paso1 = $_SESSION['paso1'];
            $paso2 = $_SESSION['paso2'];
            
            // Preparar datos del cliente
            $datos_cliente = array(
                'nombre' => trim($_POST['nombre']),
                'apellidos' => trim($_POST['apellidos']),
                'email' => trim($_POST['email']),
                'telefono' => trim($_POST['telefono']),
                'telefono_alternativo' => trim($_POST['telefono_alternativo']),
                'notas' => trim($_POST['notas'])
            );
            
            // Preparar datos de la mudanza
            $datos_mudanza = array(
                'origen' => $paso1['recogida_direccion'] . ', ' . $paso1['recogida_localidad'] . ' (' . $paso1['recogida_codigo_postal'] . ')',
                'destino' => $paso1['entrega_direccion'] . ', ' . $paso1['entrega_localidad'] . ' (' . $paso1['entrega_codigo_postal'] . ')',
                'fecha' => $paso1['sin_fecha'] ? 'Sin fecha definida' : date('d/m/Y', strtotime($paso1['fecha_mudanza'])),
                'hora' => $paso1['hora_mudanza']
            );
            
            // ⭐ OBTENER ITEMS DEL PASO 2 PARA EMAIL
            $items_email = array();
            if (!empty($paso2['items'])) {
                require_once 'db.php';
                $conn = getConnection();
                
                foreach ($paso2['items'] as $item_id => $cantidad) {
                    if ($cantidad > 0) {
                        $stmt = $conn->prepare("SELECT nombre FROM items_mudanza WHERE id = ?");
                        $stmt->bind_param("i", $item_id);
                        $stmt->execute();
                        $result = $stmt->get_result();
                        
                        if ($row = $result->fetch_assoc()) {
                            $items_email[] = array(
                                'nombre' => $row['nombre'],
                                'cantidad' => $cantidad
                            );
                        }
                        $stmt->close();
                    }
                }
                $conn->close();
            }
            
            // Enviar email (solo a la empresa, NO al cliente)
            $email_enviado = enviarNotificacionDatosBasicos($datos_cliente, $datos_mudanza, $items_email);
            
            if ($email_enviado) {
                error_log("✅ Notificación de datos enviada correctamente");
            } else {
                error_log("⚠️ No se pudo enviar la notificación de datos");
            }
            
            // ========================================
            // GUARDAR LEAD EN BASE DE DATOS
            // ========================================
            try {
                require_once 'db.php';
                $conn = getConnection();
                
                // Convertir items a JSON para guardar
                $items_json = !empty($paso2['items']) ? json_encode($paso2['items']) : null;
                
                // Obtener IP del visitante
                $ip_address = $_SERVER['REMOTE_ADDR'] ?? null;
                
                // Preparar fecha de mudanza
                $fecha_mudanza_db = null;
                if (!$paso1['sin_fecha'] && !empty($paso1['fecha_mudanza'])) {
                    $fecha_mudanza_db = date('Y-m-d', strtotime($paso1['fecha_mudanza']));
                }
                
                // Insertar registro de lead
                $stmt = $conn->prepare("INSERT INTO leads_contacto (
                    nombre, apellidos, email, telefono, telefono_alternativo, notas,
                    origen_direccion, origen_localidad, origen_codigo_postal,
                    destino_direccion, destino_localidad, destino_codigo_postal,
                    fecha_mudanza, hora_mudanza, sin_fecha,
                    items_seleccionados, ip_address, completado
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 0)");
                
                $stmt->bind_param("sssssssssssssssss",
                    $datos_cliente['nombre'],
                    $datos_cliente['apellidos'],
                    $datos_cliente['email'],
                    $datos_cliente['telefono'],
                    $datos_cliente['telefono_alternativo'],
                    $datos_cliente['notas'],
                    $paso1['recogida_direccion'],
                    $paso1['recogida_localidad'],
                    $paso1['recogida_codigo_postal'],
                    $paso1['entrega_direccion'],
                    $paso1['entrega_localidad'],
                    $paso1['entrega_codigo_postal'],
                    $fecha_mudanza_db,
                    $paso1['hora_mudanza'],
                    $paso1['sin_fecha'],
                    $items_json,
                    $ip_address
                );
                
                if ($stmt->execute()) {
                    error_log("✅ Lead guardado en BD - ID: " . $conn->insert_id);
                } else {
                    error_log("⚠️ No se pudo guardar el lead en BD");
                }
                
                $stmt->close();
                $conn->close();
                
            } catch (Exception $e) {
                error_log("❌ Error al guardar lead: " . $e->getMessage());
                // Continuar aunque falle el guardado
            }
            
        } catch (Exception $e) {
            error_log("❌ Error al enviar notificación: " . $e->getMessage());
            // Continuar aunque falle el email
        }
        
        // Si tiene notas adicionales, redirigir a página de contacto/confirmación
        // Si no tiene notas, continuar flujo normal al paso 3
        if (!empty(trim($_POST['notas']))) {
            header('Location: confirmacion_contacto.php');
            exit;
        }
        
        // Continuar al siguiente paso (flujo normal sin notas)
        header('Location: paso3_mudanza.php');
        exit;
    }
}

// Recuperar datos si ya existen en sesión
$datos = isset($_SESSION['paso_datos']) ? $_SESSION['paso_datos'] : array(
    'nombre' => '',
    'apellidos' => '',
    'email' => '',
    'telefono' => '',
    'telefono_alternativo' => '',
    'notas' => ''
);

require_once 'header.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Datos de contacto - Paso 3</title>
    <style>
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
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            padding: 40px;
        }
        
        .header {
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #f0f0f0;
        }
        
        h1 {
            color: #333;
            font-size: 28px;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .header p {
            color: #666;
            font-size: 16px;
            line-height: 1.5;
        }
        
        .form-section {
            margin-bottom: 30px;
        }
        
        .form-section h2 {
            color: #333;
            font-size: 20px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            color: #333;
            font-weight: 600;
            margin-bottom: 8px;
            font-size: 14px;
        }
        
        label .required {
            color: #e92828;
            margin-left: 3px;
        }
        
        input[type="text"],
        input[type="email"],
        input[type="tel"],
        textarea {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 15px;
            font-family: inherit;
            transition: all 0.3s;
            background: #fafafa;
        }
        
        input[type="text"]:focus,
        input[type="email"]:focus,
        input[type="tel"]:focus,
        textarea:focus {
            outline: none;
            border-color: #00a8e1;
            background: white;
            box-shadow: 0 0 0 3px rgba(0, 168, 225, 0.1);
        }
        
        textarea {
            min-height: 100px;
            resize: vertical;
        }
        
        .input-hint {
            color: #999;
            font-size: 13px;
            margin-top: 5px;
            font-style: italic;
        }
        
        .error-messages {
            background: #fff5f5;
            border: 2px solid #e92828;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
        }
        
        .error-messages ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        
        .error-messages li {
            color: #e92828;
            padding: 5px 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .error-messages li:before {
            content: '⚠️';
        }
        
        .navigation-buttons {
            display: flex;
            gap: 15px;
            justify-content: space-between;
            margin-top: 40px;
            padding-top: 30px;
            border-top: 2px solid #f0f0f0;
        }
        
        .btn {
            padding: 15px 40px;
            border: none;
            border-radius: 50px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }
        
        .btn-volver {
            background: #f5f5f5;
            color: #666;
        }
        
        .btn-volver:hover {
            background: #e0e0e0;
            color: #333;
            transform: translateX(-5px);
        }
        
        .btn-siguiente {
            background: linear-gradient(135deg, #e92828 0%, #970d0d 100%);
            color: white;
            margin-left: auto;
        }
        
        .btn-siguiente:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(233, 40, 40, 0.4);
        }
        
        @media (max-width: 768px) {
            .container {
                padding: 20px;
            }
            
            .navigation-buttons {
                flex-direction: column;
            }
            
            .btn {
                width: 100%;
                justify-content: center;
            }
            
            .btn-siguiente {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>👤 Datos de contacto</h1>
            <p>Complete sus datos para continuar con el presupuesto de mudanza</p>
        </div>
        
        <?php if (!empty($errores)): ?>
        <div class="error-messages">
            <ul>
                <?php foreach ($errores as $error): ?>
                    <li><?php echo htmlspecialchars($error); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php endif; ?>
        
        <form method="POST" id="formDatos">
            <div class="form-section">
                <div class="form-group">
                    <label for="nombre">
                        Nombre
                        <span class="required">*</span>
                    </label>
                    <input 
                        type="text" 
                        id="nombre" 
                        name="nombre" 
                        placeholder="Ej: Juan"
                        value="<?php echo htmlspecialchars($datos['nombre']); ?>"
                        required
                    >
                </div>
                
                <div class="form-group">
                    <label for="apellidos">
                        Apellidos
                        <span class="required">*</span>
                    </label>
                    <input 
                        type="text" 
                        id="apellidos" 
                        name="apellidos" 
                        placeholder="Ej: García Pérez"
                        value="<?php echo htmlspecialchars($datos['apellidos']); ?>"
                        required
                    >
                </div>
                
                <div class="form-group">
                    <label for="email">
                        Email
                        <span class="required">*</span>
                    </label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        placeholder="ejemplo@correo.com"
                        value="<?php echo htmlspecialchars($datos['email']); ?>"
                        required
                    >
                </div>
                
                <div class="form-group">
                    <label for="telefono">
                        Teléfono
                        <span class="required">*</span>
                    </label>
                    <input 
                        type="tel" 
                        id="telefono" 
                        name="telefono" 
                        placeholder="600 123 456"
                        value="<?php echo htmlspecialchars($datos['telefono']); ?>"
                        required
                    >
                </div>
                
                <div class="form-group">
                    <label for="telefono_alternativo">
                        Teléfono alternativo
                    </label>
                    <input 
                        type="tel" 
                        id="telefono_alternativo" 
                        name="telefono_alternativo" 
                        placeholder="600 654 321"
                        value="<?php echo htmlspecialchars($datos['telefono_alternativo']); ?>"
                    >
                </div>
                
                <div class="form-group">
                    <label for="notas">
                        Notas adicionales
                    </label>
                    <textarea 
                        id="notas" 
                        name="notas" 
                        placeholder="Información adicional sobre la mudanza, accesos especiales, horarios preferidos, etc."
                    ><?php echo htmlspecialchars($datos['notas']); ?></textarea>
                    <div class="input-hint">
                        Puede incluir detalles sobre accesos, restricciones horarias, o cualquier información relevante
                    </div>
                </div>
            </div>
            
            <div class="navigation-buttons">
                <button type="button" class="btn btn-volver" onclick="window.location.href='paso2_mudanza.php'">
                    <span>←</span> Volver
                </button>
                <button type="submit" name="siguiente" class="btn btn-siguiente">
                    Siguiente Paso <span>→</span>
                </button>
            </div>
        </form>
    </div>
    
    <footer style="background: #e92828; color: white !important; text-align: center; padding: 20px 0; margin-top: 50px;">
        <p style="margin: 0; font-size: 14px;">Copyright © Todos los derechos reservados.</p>
    </footer>
    
    <script>
        // Validación básica del formulario
        document.getElementById('formDatos').addEventListener('submit', function(e) {
            var nombre = document.getElementById('nombre').value.trim();
            var apellidos = document.getElementById('apellidos').value.trim();
            var email = document.getElementById('email').value.trim();
            var telefono = document.getElementById('telefono').value.trim();
            
            if (!nombre || !apellidos || !email || !telefono) {
                e.preventDefault();
                alert('Por favor, complete todos los campos obligatorios (*)');
                return false;
            }
            
            // Validar email básico
            var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                e.preventDefault();
                alert('Por favor, ingrese un email válido');
                return false;
            }
        });
    </script>
</body>
</html>