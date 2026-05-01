<?php
// aside.php
$current_page = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <style>
        :root {
            --primary-color: #e92828;
            --primary-dark: #c41e1e;
            --primary-light: #ff4444;
            --sidebar-width: 260px;
            --header-height: 70px;
            --bg-color: #f8f9fa;
            --white: #ffffff;
            --text-dark: #2c3e50;
            --text-light: #7f8c8d;
            --border-color: #e9ecef;
            --shadow: 0 2px 10px rgba(0,0,0,0.08);
            --shadow-lg: 0 4px 20px rgba(0,0,0,0.12);
        }
        
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: var(--white);
            box-shadow: var(--shadow);
            display: flex;
            flex-direction: column;
            transition: all 0.3s ease;
            z-index: 101;
            overflow-y: auto;
        }
        
        .sidebar.collapsed {
            width: 80px;
        }
        
        .sidebar::-webkit-scrollbar {
            width: 6px;
        }
        
        .sidebar::-webkit-scrollbar-track {
            background: transparent;
        }
        
        .sidebar::-webkit-scrollbar-thumb {
            background: var(--border-color);
            border-radius: 10px;
        }
        
        .sidebar-header {
            padding: 20px;
            border-bottom: 1px solid var(--border-color);
        }
        
        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            transition: all 0.3s;
        }
        
        .logo-icon {
            width: 45px;
            height: 45px;
            background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white);
            font-size: 22px;
            flex-shrink: 0;
        }
        
        .logo-text {
            font-size: 20px;
            font-weight: 700;
            color: var(--text-dark);
            white-space: nowrap;
            transition: opacity 0.3s;
        }
        
        .sidebar.collapsed .logo-text {
            opacity: 0;
            width: 0;
        }
        
        .sidebar-nav {
            flex: 1;
            padding: 20px 15px;
            overflow-y: auto;
        }
        
        .nav-section {
            margin-bottom: 25px;
        }
        
        .nav-section-title {
            display: block;
            padding: 0 15px 10px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            color: var(--text-light);
            letter-spacing: 1px;
            transition: opacity 0.3s;
        }
        
        .sidebar.collapsed .nav-section-title {
            opacity: 0;
            height: 0;
            padding: 0;
            margin: 0;
        }
        
        .nav-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 12px 15px;
            margin-bottom: 5px;
            color: var(--text-dark);
            text-decoration: none;
            border-radius: 10px;
            transition: all 0.3s;
            position: relative;
            font-size: 14px;
        }
        
        .nav-item i {
            width: 20px;
            font-size: 18px;
            text-align: center;
            flex-shrink: 0;
        }
        
        .nav-text {
            flex: 1;
            white-space: nowrap;
            transition: opacity 0.3s;
        }
        
        .sidebar.collapsed .nav-text {
            opacity: 0;
            width: 0;
        }
        
        .nav-item .badge {
            background: var(--primary-color);
            color: var(--white);
            padding: 2px 8px;
            border-radius: 10px;
            font-size: 11px;
            font-weight: 600;
            transition: opacity 0.3s;
        }
        
        .sidebar.collapsed .nav-item .badge {
            opacity: 0;
            width: 0;
        }
        
        .nav-item:hover {
            background: rgba(233, 40, 40, 0.08);
            color: var(--primary-color);
            padding-left: 20px;
        }
        
        .nav-item.active {
            background: var(--primary-color);
            color: var(--white);
        }
        
        .nav-item.active::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 4px;
            height: 60%;
            background: var(--white);
            border-radius: 0 10px 10px 0;
        }
        
        .sidebar-footer {
            padding: 20px;
            border-top: 1px solid var(--border-color);
        }
        
        .user-card {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px;
            background: var(--bg-color);
            border-radius: 12px;
            transition: all 0.3s;
        }
        
        .user-card-avatar {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white);
            font-weight: bold;
            font-size: 16px;
            flex-shrink: 0;
        }
        
        .user-card-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 10px;
        }
        
        .user-card-info {
            flex: 1;
            overflow: hidden;
            transition: opacity 0.3s;
        }
        
        .sidebar.collapsed .user-card-info {
            opacity: 0;
            width: 0;
        }
        
        .user-card-name {
            font-size: 14px;
            font-weight: 600;
            color: var(--text-dark);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        
        .user-card-status {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 12px;
            color: var(--text-light);
        }
        
        .status-dot {
            width: 8px;
            height: 8px;
            background: #27ae60;
            border-radius: 50%;
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0%, 100% {
                opacity: 1;
            }
            50% {
                opacity: 0.5;
            }
        }
        
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }
            
            .sidebar.show {
                transform: translateX(0);
            }
        }
    </style>
</head>
<body>

<aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <div class="logo">
            <div class="">
                <img src="img/logo.png" width="50">
            </div>
            <span class="logo-text">Mudanzas Pro</span>
        </div>
    </div>
    
    <nav class="sidebar-nav">
        <div class="nav-section">
            <span class="nav-section-title">Principal</span>
            
            <a href="dashboard.php" class="nav-item <?php echo $current_page === 'dashboard' ? 'active' : ''; ?>">
                <i class="fas fa-home"></i>
                <span class="nav-text">Dashboard</span>
            </a>
            
            <a href="calendario_mudanzas.php" class="nav-item <?php echo $current_page === 'calendario' ? 'active' : ''; ?>">
                <i class="fas fa-calendar-alt"></i>
                <span class="nav-text">Calendario</span>
                <span class="badge">2</span>
            </a>
        </div>
        
        <div class="nav-section">
            <span class="nav-section-title">Gestión</span>
            
            <a href="lista_cotizaciones.php" class="nav-item <?php echo $current_page === 'lista_cotizaciones' ? 'active' : ''; ?>">
                <i class="fas fa-file-invoice"></i>
                <span class="nav-text">Cotizaciones</span>
            </a>
            
            <a href="leads_pendientes.php" class="nav-item <?php echo $current_page === 'leads_pendientes' ? 'active' : ''; ?>">
                <i class="fas fa-user-clock"></i>
                <span class="nav-text">Leads Pendientes</span>
            </a>
            
            <a href="disponibilidad.php" class="nav-item <?php echo $current_page === 'disponibilidad' ? 'active' : ''; ?>">
                <i class="far fa-calendar-times"></i>
                <span class="nav-text">Disponibilidad</span>
            </a>
            
            <a href="clientes.php" class="nav-item <?php echo $current_page === 'clientes' ? 'active' : ''; ?>">
                <i class="fas fa-users"></i>
                <span class="nav-text">Clientes</span>
            </a>
            

            
            <a href="vehiculos.php" class="nav-item <?php echo $current_page === 'vehiculos' ? 'active' : ''; ?>">
                <i class="fas fa-truck"></i>
                <span class="nav-text">Vehículos</span>
            </a>
        </div>
        
        <div class="nav-section">
            <span class="nav-section-title">Finanzas</span>
            

            

            
            <a href="reportes.php" class="nav-item <?php echo $current_page === 'reportes' ? 'active' : ''; ?>">
                <i class="fas fa-chart-line"></i>
                <span class="nav-text">Reportes</span>
            </a>
        </div>
        
      <?php if ($_SESSION['usuario_rol'] === 'admin'): ?>
<div class="nav-section">
    <span class="nav-section-title">Configuración</span>
    
    <a href="tipos_propiedad.php" class="nav-item <?php echo $current_page === 'tipos_propiedad' ? 'active' : ''; ?>">
        <i class="fas fa-home"></i>
        <span class="nav-text">Tipos de Propiedad</span>
    </a>
    
    <a href="categorias_items.php" class="nav-item <?php echo $current_page === 'categorias_items' ? 'active' : ''; ?>">
        <i class="fas fa-folder"></i>
        <span class="nav-text">Categorías</span>
    </a>
    
    <a href="items_mudanza.php" class="nav-item <?php echo $current_page === 'items_mudanza' ? 'active' : ''; ?>">
        <i class="fas fa-boxes"></i>
        <span class="nav-text">Items de Mudanza</span>
    </a>
    
    <a href="usuarios.php" class="nav-item <?php echo $current_page === 'usuarios' ? 'active' : ''; ?>">
        <i class="fas fa-user-shield"></i>
        <span class="nav-text">Usuarios</span>
    </a>
    
    <a href="configuracion.php" class="nav-item <?php echo $current_page === 'configuracion' ? 'active' : ''; ?>">
        <i class="fas fa-cog"></i>
        <span class="nav-text">Configuración</span>
    </a>
</div>
<?php endif; ?>
    </nav>
    
    <div class="sidebar-footer">
        <div class="user-card">
            <div class="user-card-avatar">
                <?php if (!empty($_SESSION['usuario_foto'])): ?>
                    <img src="<?php echo htmlspecialchars($_SESSION['usuario_foto']); ?>" alt="Usuario">
                <?php else: ?>
                    <?php echo strtoupper(substr($_SESSION['usuario_nombre'], 0, 1)); ?>
                <?php endif; ?>
            </div>
            <div class="user-card-info">
                <div class="user-card-name"><?php echo htmlspecialchars($_SESSION['usuario_nombre']); ?></div>
                <div class="user-card-status">
                    <span class="status-dot"></span>
                    En línea
                </div>
            </div>
        </div>
    </div>
</aside>

<script>
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        const header = document.getElementById('header');
        const mainContent = document.getElementById('main-content');
        const footer = document.querySelector('.footer');
        
        sidebar.classList.toggle('collapsed');
        
        if (header) {
            header.classList.toggle('sidebar-collapsed');
        }
        
        if (mainContent) {
            mainContent.classList.toggle('sidebar-collapsed');
        }
        
        if (footer) {
            footer.classList.toggle('sidebar-collapsed');
        }
    }
    
    // Mobile menu
    if (window.innerWidth <= 768) {
        document.addEventListener('DOMContentLoaded', function() {
            const menuToggle = document.querySelector('.menu-toggle');
            if (menuToggle) {
                menuToggle.addEventListener('click', function() {
                    document.getElementById('sidebar').classList.toggle('show');
                });
            }
        });
    }
</script>

</body>
</html>