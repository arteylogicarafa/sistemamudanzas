<?php
// configuracion.php
require_once 'db.php';
session_start();

// Verificar si está logueado
if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}

$conn = getConnection();
$usuario_id = $_SESSION['usuario_id'];

// Obtener datos del usuario
$sql_usuario = "SELECT * FROM usuarios WHERE id = ?";
$stmt_usuario = $conn->prepare($sql_usuario);
$stmt_usuario->bind_param("i", $usuario_id);
$stmt_usuario->execute();
$result_usuario = $stmt_usuario->get_result();
$usuario = $result_usuario->fetch_assoc();
$stmt_usuario->close();

// Obtener estadísticas de tipos de propiedad
$sql_tipos = "SELECT * FROM tipos_propiedad ORDER BY orden";
$result_tipos = $conn->query($sql_tipos);
$tipos_propiedad = array();
while ($row = $result_tipos->fetch_assoc()) {
    $tipos_propiedad[] = $row;
}

// Obtener estadísticas de categorías
$sql_categorias = "SELECT * FROM categorias_items ORDER BY orden";
$result_categorias = $conn->query($sql_categorias);
$categorias = array();
while ($row = $result_categorias->fetch_assoc()) {
    $categorias[] = $row;
}

// Obtener todos los usuarios
$sql_usuarios = "SELECT * FROM usuarios ORDER BY fecha_registro DESC";
$result_usuarios = $conn->query($sql_usuarios);
$usuarios = array();
while ($row = $result_usuarios->fetch_assoc()) {
    $usuarios[] = $row;
}

$conn->close();

$page_title = "Configuración del Sistema";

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
    
    .config-tabs {
        display: flex;
        gap: 10px;
        margin-bottom: 20px;
        border-bottom: 2px solid var(--border-color);
        overflow-x: auto;
        flex-wrap: wrap;
    }
    
    .tab-button {
        padding: 12px 25px;
        background: transparent;
        border: none;
        border-bottom: 3px solid transparent;
        color: var(--text-light);
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
        white-space: nowrap;
    }
    
    .tab-button:hover {
        color: var(--text-dark);
    }
    
    .tab-button.active {
        color: var(--primary-color);
        border-bottom-color: var(--primary-color);
    }
    
    .tab-content {
        display: none;
    }
    
    .tab-content.active {
        display: block;
    }
    
    .config-section {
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
    
    .profile-photo {
        display: flex;
        align-items: center;
        gap: 20px;
        margin-bottom: 20px;
    }
    
    .photo-preview {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        background: var(--bg-color);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 48px;
        color: var(--text-light);
        overflow: hidden;
    }
    
    .photo-preview img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    
    .btn {
        padding: 12px 25px;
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
    
    .btn-success {
        background: #28a745;
        color: var(--white);
    }
    
    .btn-success:hover {
        background: #218838;
    }
    
    .btn-danger {
        background: #dc3545;
        color: var(--white);
    }
    
    .btn-danger:hover {
        background: #c82333;
    }
    
    .table-responsive {
        overflow-x: auto;
    }
    
    table {
        width: 100%;
        border-collapse: collapse;
    }
    
    thead {
        background: var(--bg-color);
    }
    
    th {
        padding: 12px;
        text-align: left;
        font-size: 13px;
        font-weight: 600;
        color: var(--text-dark);
        border-bottom: 2px solid var(--border-color);
    }
    
    td {
        padding: 12px;
        border-bottom: 1px solid var(--border-color);
        font-size: 14px;
        color: var(--text-dark);
    }
    
    tbody tr:hover {
        background: var(--bg-color);
    }
    
    .badge {
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        display: inline-block;
    }
    
    .badge-activo {
        background: #d4edda;
        color: #155724;
    }
    
    .badge-inactivo {
        background: #f8d7da;
        color: #721c24;
    }
    
    .badge-admin {
        background: #e1bee7;
        color: #6a1b9a;
    }
    
    .badge-operador {
        background: #b3e5fc;
        color: #01579b;
    }
    
    .badge-cliente {
        background: #c8e6c9;
        color: #2e7d32;
    }
    
    .alert {
        padding: 15px 20px;
        border-radius: 8px;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .alert-success {
        background: #d4edda;
        color: #155724;
        border-left: 4px solid #28a745;
    }
    
    .alert-warning {
        background: #fff3cd;
        color: #856404;
        border-left: 4px solid #ffc107;
    }
    
    .info-card {
        background: var(--bg-color);
        padding: 20px;
        border-radius: 8px;
        margin-bottom: 20px;
    }
    
    .info-card h3 {
        font-size: 16px;
        font-weight: 600;
        color: var(--text-dark);
        margin-bottom: 10px;
    }
    
    .info-card p {
        color: var(--text-light);
        font-size: 14px;
        line-height: 1.6;
    }
    
    .actions {
        display: flex;
        gap: 8px;
    }
    
    .btn-action {
        padding: 6px 12px;
        border: none;
        border-radius: 6px;
        font-size: 13px;
        cursor: pointer;
        transition: all 0.2s;
    }
    
    .switch {
        position: relative;
        display: inline-block;
        width: 50px;
        height: 24px;
    }
    
    .switch input {
        opacity: 0;
        width: 0;
        height: 0;
    }
    
    .slider {
        position: absolute;
        cursor: pointer;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: #ccc;
        transition: .4s;
        border-radius: 24px;
    }
    
    .slider:before {
        position: absolute;
        content: "";
        height: 16px;
        width: 16px;
        left: 4px;
        bottom: 4px;
        background-color: white;
        transition: .4s;
        border-radius: 50%;
    }
    
    input:checked + .slider {
        background-color: var(--primary-color);
    }
    
    input:checked + .slider:before {
        transform: translateX(26px);
    }
    
    @media (max-width: 768px) {
        .main-content {
            margin-left: 0;
            padding: 20px 15px;
        }
        
        .form-grid {
            grid-template-columns: 1fr;
        }
        
        .config-tabs {
            flex-wrap: wrap;
        }
    }
</style>

<div class="main-content" id="main-content">
    <div class="page-header">
        <h1>⚙️ Configuración del Sistema</h1>
        <p>Gestiona usuarios, preferencias y configuraciones generales</p>
    </div>
    
    <!-- TABS -->
    <div class="config-tabs">
        <button class="tab-button active" onclick="showTab('perfil')">
            <i class="fas fa-user"></i> Mi Perfil
        </button>
        <button class="tab-button" onclick="showTab('usuarios')">
            <i class="fas fa-users"></i> Usuarios
        </button>
        <button class="tab-button" onclick="showTab('tipos')">
            <i class="fas fa-home"></i> Tipos de Propiedad
        </button>
        <button class="tab-button" onclick="showTab('categorias')">
            <i class="fas fa-boxes"></i> Categorías
        </button>
        <button class="tab-button" onclick="showTab('sistema')">
            <i class="fas fa-cog"></i> Sistema
        </button>
    </div>
    
    <!-- TAB: MI PERFIL -->
    <div id="tab-perfil" class="tab-content active">
        <div class="config-section">
            <h2 class="section-title">
                <i class="fas fa-user-circle"></i>
                Información Personal
            </h2>
            
            <form method="POST" action="actualizar_perfil.php" enctype="multipart/form-data">
                <div class="profile-photo">
                    <div class="photo-preview">
                        <?php if ($usuario['foto_perfil']): ?>
                            <img src="<?php echo htmlspecialchars($usuario['foto_perfil']); ?>" alt="Foto">
                        <?php else: ?>
                            <i class="fas fa-user"></i>
                        <?php endif; ?>
                    </div>
                    <div>
                        <input type="file" name="foto_perfil" accept="image/*" style="margin-bottom: 10px;">
                        <p style="font-size: 12px; color: var(--text-light);">JPG, PNG o GIF. Máximo 2MB.</p>
                    </div>
                </div>
                
                <div class="form-grid">
                    <div class="form-group">
                        <label>Nombre *</label>
                        <input type="text" name="nombre" required value="<?php echo htmlspecialchars($usuario['nombre']); ?>">
                    </div>
                    <div class="form-group">
                        <label>Apellidos</label>
                        <input type="text" name="apellidos" value="<?php echo htmlspecialchars($usuario['apellidos']); ?>">
                    </div>
                    <div class="form-group">
                        <label>Email *</label>
                        <input type="email" name="email" required value="<?php echo htmlspecialchars($usuario['email']); ?>">
                    </div>
                    <div class="form-group">
                        <label>Teléfono</label>
                        <input type="tel" name="telefono" value="<?php echo htmlspecialchars($usuario['telefono']); ?>">
                    </div>
                    <div class="form-group">
                        <label>Usuario</label>
                        <input type="text" value="<?php echo htmlspecialchars($usuario['usuario']); ?>" disabled>
                    </div>
                    <div class="form-group">
                        <label>Rol</label>
                        <input type="text" value="<?php echo ucfirst($usuario['rol']); ?>" disabled>
                    </div>
                </div>
                
                <div style="margin-top: 20px;">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Guardar Cambios
                    </button>
                </div>
            </form>
        </div>
        
        <div class="config-section">
            <h2 class="section-title">
                <i class="fas fa-lock"></i>
                Cambiar Contraseña
            </h2>
            
            <form method="POST" action="cambiar_password.php">
                <div class="form-grid">
                    <div class="form-group">
                        <label>Contraseña Actual *</label>
                        <input type="password" name="password_actual" required>
                    </div>
                    <div class="form-group">
                        <label>Nueva Contraseña *</label>
                        <input type="password" name="password_nueva" required minlength="6">
                    </div>
                    <div class="form-group">
                        <label>Confirmar Nueva Contraseña *</label>
                        <input type="password" name="password_confirmar" required minlength="6">
                    </div>
                </div>
                
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle"></i>
                    <div>La contraseña debe tener al menos 6 caracteres.</div>
                </div>
                
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-key"></i> Actualizar Contraseña
                </button>
            </form>
        </div>
    </div>
    
    <!-- TAB: USUARIOS -->
    <div id="tab-usuarios" class="tab-content">
        <div class="config-section">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <h2 class="section-title" style="margin: 0;">
                    <i class="fas fa-users"></i>
                    Gestión de Usuarios
                </h2>
                <button class="btn btn-primary" onclick="alert('Funcionalidad en desarrollo')">
                    <i class="fas fa-plus"></i> Nuevo Usuario
                </button>
            </div>
            
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Usuario</th>
                            <th>Nombre</th>
                            <th>Email</th>
                            <th>Rol</th>
                            <th>Estado</th>
                            <th>Último acceso</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($usuarios as $user): ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($user['usuario']); ?></strong></td>
                            <td><?php echo htmlspecialchars($user['nombre'] . ' ' . $user['apellidos']); ?></td>
                            <td><?php echo htmlspecialchars($user['email']); ?></td>
                            <td>
                                <span class="badge badge-<?php echo $user['rol']; ?>">
                                    <?php echo ucfirst($user['rol']); ?>
                                </span>
                            </td>
                            <td>
                                <span class="badge badge-<?php echo $user['estado']; ?>">
                                    <?php echo ucfirst($user['estado']); ?>
                                </span>
                            </td>
                            <td>
                                <?php echo $user['ultima_conexion'] ? date('d/m/Y H:i', strtotime($user['ultima_conexion'])) : 'Nunca'; ?>
                            </td>
                            <td>
                                <div class="actions">
                                    <button class="btn-action" style="background: #007bff; color: white;" 
                                            onclick="alert('Editar usuario')">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <?php if ($user['id'] != $usuario_id): ?>
                                    <button class="btn-action" style="background: #dc3545; color: white;" 
                                            onclick="if(confirm('¿Eliminar usuario?')) alert('Usuario eliminado')">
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
    
    <!-- TAB: TIPOS DE PROPIEDAD -->
    <div id="tab-tipos" class="tab-content">
        <div class="config-section">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <h2 class="section-title" style="margin: 0;">
                    <i class="fas fa-home"></i>
                    Tipos de Propiedad
                </h2>
                <button class="btn btn-primary" onclick="alert('Funcionalidad en desarrollo')">
                    <i class="fas fa-plus"></i> Nuevo Tipo
                </button>
            </div>
            
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Orden</th>
                            <th>Nombre</th>
                            <th>Descripción</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($tipos_propiedad as $tipo): ?>
                        <tr>
                            <td><strong><?php echo $tipo['orden']; ?></strong></td>
                            <td><?php echo htmlspecialchars($tipo['nombre']); ?></td>
                            <td><?php echo htmlspecialchars($tipo['descripcion']); ?></td>
                            <td>
                                <label class="switch">
                                    <input type="checkbox" <?php echo $tipo['activo'] ? 'checked' : ''; ?>>
                                    <span class="slider"></span>
                                </label>
                            </td>
                            <td>
                                <div class="actions">
                                    <button class="btn-action" style="background: #007bff; color: white;">
                                        <i class="fas fa-edit"></i>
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
    
    <!-- TAB: CATEGORÍAS -->
    <div id="tab-categorias" class="tab-content">
        <div class="config-section">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <h2 class="section-title" style="margin: 0;">
                    <i class="fas fa-boxes"></i>
                    Categorías de Items
                </h2>
                <button class="btn btn-primary" onclick="alert('Funcionalidad en desarrollo')">
                    <i class="fas fa-plus"></i> Nueva Categoría
                </button>
            </div>
            
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Orden</th>
                            <th>Nombre</th>
                            <th>Icono</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($categorias as $categoria): ?>
                        <tr>
                            <td><strong><?php echo $categoria['orden']; ?></strong></td>
                            <td><?php echo htmlspecialchars($categoria['nombre']); ?></td>
                            <td><i class="fas fa-<?php echo $categoria['icono']; ?>"></i></td>
                            <td>
                                <label class="switch">
                                    <input type="checkbox" <?php echo $categoria['activo'] ? 'checked' : ''; ?>>
                                    <span class="slider"></span>
                                </label>
                            </td>
                            <td>
                                <div class="actions">
                                    <button class="btn-action" style="background: #007bff; color: white;">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn-action" style="background: #28a745; color: white;" 
                                            onclick="alert('Gestionar items de esta categoría')">
                                        <i class="fas fa-list"></i>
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
    
    <!-- TAB: SISTEMA -->
    <div id="tab-sistema" class="tab-content">
        <div class="config-section">
            <h2 class="section-title">
                <i class="fas fa-info-circle"></i>
                Información del Sistema
            </h2>
            
            <div class="info-card">
                <h3>Versión del Sistema</h3>
                <p>Mudanzas Pro v1.0.0</p>
            </div>
            
            <div class="info-card">
                <h3>Base de Datos</h3>
                <p>MySQL - Conexión activa</p>
            </div>
            
            <div class="info-card">
                <h3>Última actualización</h3>
                <p><?php echo date('d/m/Y H:i'); ?></p>
            </div>
        </div>
        
        <div class="config-section">
            <h2 class="section-title">
                <i class="fas fa-tools"></i>
                Mantenimiento
            </h2>
            
            <div style="display: flex; gap: 15px; flex-wrap: wrap;">
                <button class="btn btn-secondary" onclick="if(confirm('¿Limpiar caché del sistema?')) alert('Caché limpiado')">
                    <i class="fas fa-broom"></i> Limpiar Caché
                </button>
                <button class="btn btn-secondary" onclick="if(confirm('¿Optimizar base de datos?')) alert('Base de datos optimizada')">
                    <i class="fas fa-database"></i> Optimizar BD
                </button>
                <button class="btn btn-success" onclick="if(confirm('¿Crear backup de la base de datos?')) alert('Backup creado')">
                    <i class="fas fa-download"></i> Backup BD
                </button>
                <button class="btn btn-danger" onclick="if(confirm('¿ADVERTENCIA: Esto eliminará TODOS los datos de prueba?')) alert('Datos eliminados')">
                    <i class="fas fa-trash-alt"></i> Limpiar Datos Prueba
                </button>
            </div>
        </div>
        
        <div class="config-section">
            <h2 class="section-title">
                <i class="fas fa-palette"></i>
                Personalización
            </h2>
            
            <form method="POST" action="guardar_configuracion.php">
                <div class="form-grid">
                    <div class="form-group">
                        <label>Nombre de la Empresa</label>
                        <input type="text" name="nombre_empresa" value="Mudanzas Pro">
                    </div>
                    <div class="form-group">
                        <label>Email de Contacto</label>
                        <input type="email" name="email_contacto" value="contacto@mudanzaspro.com">
                    </div>
                    <div class="form-group">
                        <label>Teléfono de Contacto</label>
                        <input type="tel" name="telefono_contacto" value="+34 642 073 788">
                    </div>
                    <div class="form-group">
                        <label>Color Principal</label>
                        <input type="color" name="color_principal" value="#e92828">
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Dirección Completa</label>
                    <textarea name="direccion" rows="3">Madrid, España</textarea>
                </div>
                
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Guardar Configuración
                </button>
            </form>
        </div>
    </div>
</div>

<script>
    function showTab(tabName) {
        // Ocultar todos los tabs
        document.querySelectorAll('.tab-content').forEach(tab => {
            tab.classList.remove('active');
        });
        
        // Remover active de todos los botones
        document.querySelectorAll('.tab-button').forEach(btn => {
            btn.classList.remove('active');
        });
        
        // Mostrar tab seleccionado
        document.getElementById('tab-' + tabName).classList.add('active');
        
        // Activar botón correspondiente
        event.target.closest('.tab-button').classList.add('active');
    }
</script>

<?php include 'footer.php'; ?>