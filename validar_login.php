<?php
session_start();
require_once "conexion.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: login.php");
    exit;
}

$email    = trim($_POST['email']    ?? '');
$password = $_POST['password'] ?? '';
$errores  = [];

if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errores[] = "Ingresa un correo electrónico válido.";
}
if (empty($password)) {
    $errores[] = "La contraseña es obligatoria.";
}

if (!empty($errores)) {
    $_SESSION['errores']   = $errores;
    $_SESSION['form_data'] = ['email' => $email];
    header("Location: login.php");
    exit;
}


$stmt = $conexion->prepare(
    "SELECT id, nombre, apellido, telefono, fecha_nacimiento, genero, password
     FROM usuarios WHERE email = ?"
);
$stmt->bind_param("s", $email);
$stmt->execute();

$id = $nombre = $apellido = $telefono = $fecha = $genero = $hash = null;
$stmt->bind_result($id, $nombre, $apellido, $telefono, $fecha, $genero, $hash);
$stmt->fetch();
$stmt->close();
$conexion->close();

if ($id && password_verify($password, $hash ?? '')) {

    session_regenerate_id(true);

    $_SESSION['usuario_id']       = $id;
    $_SESSION['usuario_nombre']   = $nombre;
    $_SESSION['usuario_apellido'] = $apellido;
    $_SESSION['usuario_email']    = $email;
    $_SESSION['usuario_telefono'] = $telefono;
    $_SESSION['usuario_fecha']    = $fecha;
    $_SESSION['usuario_genero']   = $genero;

    header("Location: dashboard.php");
    exit;

} else {
    $_SESSION['errores']   = ["Correo o contraseña incorrectos."];
    $_SESSION['form_data'] = ['email' => $email];
    header("Location: login.php");
    exit;
}
?>
