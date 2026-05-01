<?php
// arreglar_login.php
require_once 'db.php';

$conn = getConnection();

// Generar hash correcto para "123456"
$password = "123456";
$hash = password_hash($password, PASSWORD_DEFAULT);

echo "<!DOCTYPE html>";
echo "<html><head><meta charset='UTF-8'><title>Arreglar Login</title>";
echo "<style>body{font-family:Arial;padding:20px;} .ok{color:green;font-size:18px;} .info{background:#e3f2fd;padding:15px;border-radius:5px;margin:20px 0;}</style>";
echo "</head><body>";

echo "<h1>🔧 Actualizando Passwords...</h1>";

// Actualizar todos los usuarios
$sql = "UPDATE usuarios SET password = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $hash);

if ($stmt->execute()) {
    $affected = $stmt->affected_rows;
    echo "<p class='ok'>✓ ¡Passwords actualizados correctamente!</p>";
    echo "<p>Se actualizaron <strong>$affected</strong> usuarios.</p>";
    
    echo "<div class='info'>";
    echo "<h3>Credenciales de acceso:</h3>";
    echo "<ul>";
    echo "<li><strong>Admin:</strong> usuario = <code>admin</code> | password = <code>123456</code></li>";
    echo "<li><strong>Operador:</strong> usuario = <code>juan</code> | password = <code>123456</code></li>";
    echo "<li><strong>Cliente:</strong> usuario = <code>maria</code> | password = <code>123456</code></li>";
    echo "</ul>";
    echo "</div>";
    
    echo "<p><a href='login.php' style='display:inline-block;padding:12px 24px;background:#4CAF50;color:white;text-decoration:none;border-radius:5px;font-weight:bold;'>Ir al Login</a></p>";
    
} else {
    echo "<p style='color:red;'>✗ Error al actualizar: " . $conn->error . "</p>";
}

$stmt->close();
$conn->close();

echo "</body></html>";
?>