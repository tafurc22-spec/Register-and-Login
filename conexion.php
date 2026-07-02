<?php
$host     = "localhost";
$usuario  = "root";
$password = "";
$base     = "auth_db";

$conexion = new mysqli($host, $usuario, $password, $base);

if ($conexion->connect_error) {
    die("Error al conectar: " . $conexion->connect_error);
}

$conexion->set_charset("utf8mb4");
?>
