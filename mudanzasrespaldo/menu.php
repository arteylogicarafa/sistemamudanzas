<?php
session_start();
require_once 'db.php';

$usuarioNivel = isset($_SESSION['nivel']) ? $_SESSION['nivel'] : 'Invitado';

$db = getConnection();

// --- Añadir Usuario ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_usuario'])) {
    $usuario = trim($_POST['usuario']);
    $correo = trim($_POST['correo']);
    $nivel = $_POST['nivel'];
    $status = $_POST['status'];
    $password = trim($_POST['password']); // sin encriptar según tu pedido
    $telefono = trim($_POST['telefono']);
    $direccion = trim($_POST['direccion']);

    $stmt = $db->prepare("
        INSERT INTO usuarios 
        (usuario, correo, nivel, status, password, telefono, direccion)
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ");
    if(!$stmt){
        die("Error en prepare: " . $db->error);
    }
    $stmt->bind_param("sssssss", $usuario, $correo, $nivel, $status, $password, $telefono, $direccion);
    $stmt->execute();
    $stmt->close();

    header("Location: usuarios.php");
    exit;
}

// --- Editar Usuario ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_usuario'])) {
    $id_usuario = $_POST['id_usuario'];
    $usuario = trim($_POST['usuario']);
    $correo = trim($_POST['correo']);
    $nivel = $_POST['nivel'];
    $status = $_POST['status'];
    $password = trim($_POST['password']);
    $telefono = trim($_POST['telefono']);
    $direccion = trim($_POST['direccion']);

    $stmt = $db->prepare("
        UPDATE usuarios 
        SET usuario=?, correo=?, nivel=?, status=?, password=?, telefono=?, direccion=? 
        WHERE id=?
    ");
    if(!$stmt){
        die("Error en prepare: " . $db->error);
    }
    $stmt->bind_param("sssssssi", $usuario, $correo, $nivel, $status, $password, $telefono, $direccion, $id_usuario);
    $stmt->execute();
    $stmt->close();

    header("Location: usuarios.php");
    exit;
}

// --- Eliminar Usuario ---
if (isset($_GET['delete'])) {
    $id_usuario = intval($_GET['delete']);
    $stmt = $db->prepare("DELETE FROM usuarios WHERE id=?");
    if(!$stmt){
        die("Error en prepare: " . $db->error);
    }
    $stmt->bind_param("i", $id_usuario);
    $stmt->execute();
    $stmt->close();

    header("Location: usuarios.php");
    exit;
}

// --- Traer todos los usuarios ---
$sql = "SELECT * FROM usuarios ORDER BY id DESC";
$resultado = $db->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Usuarios - Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<style>
body { min-height:100vh; overflow-x:hidden; }
.sidebar { min-width:220px; max-width:220px; background:#f8f9fa; color:#212529; height:100vh; position:fixed; padding:1rem; border-right:1px solid #dee2e6; }
.sidebar .nav-link { color:#212529; margin-bottom:0.5rem; }
.sidebar .nav-link:hover { background:#e9ecef; border-radius:5px; }
.sidebar .nav-link i { margin-right:10px; }
.content { margin-left:220px; padding:20px; }
.topbar { height:60px; background:#fff; padding:0 20px; display:flex; align-items:center; justify-content:flex-end; position:fixed; width:calc(100% - 220px); left:220px; top:0; z-index:1000; border-bottom:1px solid #dee2e6; }
.logo-sidebar { display:block; margin:0 auto 20px auto; max-width:120px; }
  
  .card {
    height: 100%;
  }
  .header {
    background: #ffffff;
    border-bottom: 1px solid #dee2e6;
    padding: 0.75rem 1rem;
    display: flex;
    justify-content: flex-end;
    align-items: center;
  }
  @media (max-width: 992px) {
    .sidebar {
      position: fixed;
      top: 0;
      left: -250px;
      width: 250px;
      height: 100%;
      transition: left 0.3s;
      z-index: 1030;
    }
    .sidebar.show {
      left: 0;
    }
    .content {
      margin-left: 0 !important;
    }
    .overlay {
      display: none;
      position: fixed;
      top: 0;
      left: 0;
      height: 100%;
      width: 100%;
      background: rgba(0,0,0,0.5);
      z-index: 1020;
    }
    .overlay.show {
      display: block;
    }
  }
</style>
</style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar d-flex flex-column">
    <a href="#" class="d-flex align-items-center mb-3 text-decoration-none">
        <img src="img/logo.png" alt="Logo" class="logo-sidebar">
    </a>
    <hr>
    <ul class="nav flex-column">
        <li class="nav-item">
            <a href="usuarios.php" class="nav-link active"><i class="bi bi-people"></i> Usuarios</a>
        </li>
        <li class="nav-item">
            <a href="proformas.php" class="nav-link"><i class="bi bi-file-earmark-text"></i> Proformas</a>
        </li>
        <li class="nav-item">
            <a href="clientes.php" class="nav-link"><i class="bi bi-people-fill"></i> Clientes</a>
        </li>
    </ul>

</div>

<!-- Topbar -->
<div class="topbar">
    <div class="d-flex align-items-center">
        <span class="me-3">Usuario: <?= htmlspecialchars($usuarioNivel) ?></span>
        <a href="logout.php" class="btn btn-danger btn-sm">Cerrar sesión</a>
    </div>
</div>

<!-- Contenido -->
<div class="content mt-5 pt-3">
<div class="container-fluid mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="mb-0">Menú</h2>
    </div>
  <div class="container-fluid mt-4">
      <div class="row g-3">
        <div class="col-md-4 col-sm-6">
          <div class="card shadow-sm">
            <div class="card-body">
              <h5 class="card-title">Usuarios</h5>
              <p class="card-text">Gestión de usuarios registrados en el sistema.</p>
              <a href="#" class="btn btn-primary btn-sm">Ver más</a>
            </div>
          </div>
        </div>
        <div class="col-md-4 col-sm-6">
          <div class="card shadow-sm">
            <div class="card-body">
              <h5 class="card-title">Reportes</h5>
              <p class="card-text">Visualiza los reportes de mudanzas realizadas.</p>
              <a href="#" class="btn btn-primary btn-sm">Ver más</a>
            </div>
          </div>
        </div>
        <div class="col-md-4 col-sm-6">
          <div class="card shadow-sm">
            <div class="card-body">
              <h5 class="card-title">Configuración</h5>
              <p class="card-text">Opciones de personalización y ajustes del sistema.</p>
              <a href="#" class="btn btn-primary btn-sm">Ver más</a>
            </div>
          </div>
        </div>
      </div>
    </div>

</div>
</div>


</div>

<script>
// Pasar datos al modal de edición
document.querySelectorAll('.editBtn').forEach(btn => {
    btn.addEventListener('click', () => {
        document.getElementById('edit_id').value = btn.dataset.id;
        document.getElementById('edit_usuario').value = btn.dataset.usuario;
        document.getElementById('edit_correo').value = btn.dataset.correo;
        document.getElementById('edit_nivel').value = btn.dataset.nivel;
        document.getElementById('edit_status').value = btn.dataset.status;
        document.getElementById('edit_password').value = btn.dataset.password;
        document.getElementById('edit_telefono').value = btn.dataset.telefono;
        document.getElementById('edit_direccion').value = btn.dataset.direccion;
    });
});
</script>

</body>
</html>
