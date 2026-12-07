<?php
// Configuración local (XAMPP / Laragon / WAMP)
$servidor = "localhost";
$usuario  = "root";
$password = "";
$base_datos = "revista_colegio";

$conn = new mysqli($servidor, $usuario, $password, $base_datos);

// Verificamos si hubo algún fallo al conectar
if ($conn->connect_error) {
    die("Error de conexión con la base de datos: " . $conn->connect_error);
}

// Aseguramos soporte para tildes y caracteres especiales
$conn->set_charset("utf8mb4");
?>
