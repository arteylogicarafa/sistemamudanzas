<?php
// diagnostico.php
require_once 'db.php';

echo "<!DOCTYPE html>";
echo "<html><head><meta charset='UTF-8'><title>Diagnóstico Login</title>";
echo "<style>body{font-family:Arial;padding:20px;} .ok{color:green;} .error{color:red;} .warning{color:orange;} pre{background:#f4f4f4;padding:10px;}</style>";
echo "</head><body>";

echo "<h1>🔍 Diagnóstico del Sistema de Login</h1>";

// TEST 1: Conexión a la base de datos
echo "<h2>1. Conexión a Base de Datos</h2>";
try {
    $conn = getConnection();
    echo "<p class='ok'>✓ Conexión exitosa a MySQL</p>";
    echo "<p>Base de datos: mudanzas</p>";
} catch (Exception $e) {
    echo "<p class='error'>✗ Error de conexión: " . $e->getMessage() . "</p>";
    die("</body></html>");
}

// TEST 2: Verificar que la tabla usuarios existe
echo "<h2>2. Verificar Tabla Usuarios</h2>";
$result = $conn->query("SHOW TABLES LIKE 'usuarios'");
if ($result->num_rows > 0) {
    echo "<p class='ok'>✓ Tabla 'usuarios' existe</p>";
} else {
    echo "<p class='error'>✗ La tabla 'usuarios' NO existe. Debes crearla primero.</p>";
    die("</body></html>");
}

// TEST 3: Ver estructura de la tabla
echo "<h2>3. Estructura de la Tabla</h2>";
$result = $conn->query("DESCRIBE usuarios");
echo "<pre>";
while ($row = $result->fetch_assoc()) {
    echo $row['Field'] . " | " . $row['Type'] . " | " . $row['Null'] . " | " . $row['Key'] . "\n";
}
echo "</pre>";

// TEST 4: Contar usuarios
echo "<h2>4. Usuarios en la Base de Datos</h2>";
$result = $conn->query("SELECT COUNT(*) as total FROM usuarios");
$row = $result->fetch_assoc();
$total = $row['total'];

if ($total > 0) {
    echo "<p class='ok'>✓ Hay $total usuario(s) en la base de datos</p>";
    
    // Mostrar usuarios
    $result = $conn->query("SELECT id, usuario, email, rol, estado, LENGTH(password) as pass_length FROM usuarios");
    echo "<table border='1' cellpadding='5' style='border-collapse:collapse;'>";
    echo "<tr><th>ID</th><th>Usuario</th><th>Email</th><th>Rol</th><th>Estado</th><th>Long. Password</th></tr>";
    
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['id'] . "</td>";
        echo "<td>" . $row['usuario'] . "</td>";
        echo "<td>" . $row['email'] . "</td>";
        echo "<td>" . $row['rol'] . "</td>";
        echo "<td>" . $row['estado'] . "</td>";
        echo "<td>" . $row['pass_length'] . " caracteres</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p class='error'>✗ NO hay usuarios en la base de datos</p>";
    echo "<p class='warning'>Necesitas insertar usuarios primero.</p>";
}

// TEST 5: Generar hash correcto para password "123456"
echo "<h2>5. Generar Hash de Password</h2>";
$password_prueba = "123456";
$hash_nuevo = password_hash($password_prueba, PASSWORD_DEFAULT);
echo "<p>Password de prueba: <strong>$password_prueba</strong></p>";
echo "<p>Hash generado:</p>";
echo "<pre style='word-wrap:break-word;'>$hash_nuevo</pre>";

// TEST 6: Verificar password del usuario admin
echo "<h2>6. Test de Verificación de Password (usuario: admin)</h2>";
$sql = "SELECT id, usuario, password FROM usuarios WHERE usuario = 'admin'";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    $user = $result->fetch_assoc();
    echo "<p>Usuario encontrado: <strong>" . $user['usuario'] . "</strong></p>";
    echo "<p>Hash en BD (primeros 60 caracteres):</p>";
    echo "<pre>" . substr($user['password'], 0, 60) . "...</pre>";
    
    // Probar verificación
    if (password_verify($password_prueba, $user['password'])) {
        echo "<p class='ok'>✓ ¡Password CORRECTO! El login debería funcionar.</p>";
    } else {
        echo "<p class='error'>✗ Password INCORRECTO. El hash en la BD no coincide.</p>";
        echo "<p class='warning'><strong>SOLUCIÓN:</strong> Necesitas actualizar el password en la base de datos.</p>";
        echo "<p>Ejecuta este SQL:</p>";
        echo "<pre>";
        echo "UPDATE usuarios SET password = '$hash_nuevo' WHERE usuario = 'admin';";
        echo "</pre>";
    }
} else {
    echo "<p class='error'>✗ Usuario 'admin' no encontrado en la base de datos</p>";
}

// TEST 7: Verificar extensiones PHP
echo "<h2>7. Extensiones PHP</h2>";
echo "<p>Versión PHP: " . phpversion() . "</p>";
echo "<p>mysqli: " . (extension_loaded('mysqli') ? '<span class="ok">✓ Habilitado</span>' : '<span class="error">✗ No disponible</span>') . "</p>";
echo "<p>password_hash: " . (function_exists('password_hash') ? '<span class="ok">✓ Disponible</span>' : '<span class="error">✗ No disponible</span>') . "</p>";

// TEST 8: Verificar sesiones
echo "<h2>8. Sesiones PHP</h2>";
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
echo "<p>Estado de sesión: " . session_status() . " (2 = activa)</p>";
echo "<p>Session ID: " . session_id() . "</p>";

$conn->close();

echo "<hr>";
echo "<h2>📋 Resumen y Próximos Pasos</h2>";
echo "<ol>";
echo "<li>Si el password está INCORRECTO, copia el SQL que aparece arriba y ejecútalo en phpMyAdmin</li>";
echo "<li>Si todo está OK, prueba el login con: <strong>admin / 123456</strong></li>";
echo "<li>Si aún no funciona, revisa los errores PHP en tu servidor</li>";
echo "</ol>";

echo "</body></html>";
?>