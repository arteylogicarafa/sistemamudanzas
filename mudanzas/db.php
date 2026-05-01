<?php
// db.php
function getConnection() {
    $host = "localhost";      // usualmente localhost
    $user = "hwxgkocx_mudanzas";           // tu usuario de MySQL
    $pass = "=8r%Osz2vBXX";               // tu contraseña de MySQL
    $db   = "hwxgkocx_mudanzas";       // nombre de tu base de datos

    $mysqli = new mysqli($host, $user, $pass, $db);

    if ($mysqli->connect_error) {
        die("Error de conexión: " . $mysqli->connect_error);
    }

    // Establecer charset utf8mb4
    $mysqli->set_charset("utf8mb4");

    return $mysqli;
}
