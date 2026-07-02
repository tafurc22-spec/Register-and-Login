<?php
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

$nombre   = htmlspecialchars($_SESSION['usuario_nombre']);
$apellido = htmlspecialchars($_SESSION['usuario_apellido'] ?? '');
$email    = htmlspecialchars($_SESSION['usuario_email']);
$telefono = htmlspecialchars($_SESSION['usuario_telefono'] ?? '');
$genero   = htmlspecialchars($_SESSION['usuario_genero'] ?? '');
$fecha    = htmlspecialchars($_SESSION['usuario_fecha'] ?? '');
$id       = $_SESSION['usuario_id'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="css/style-dash.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar px-4 py-3">
    <span class="text-white fw-bold fs-5">Bienvenido!!</span>
    <a href="logout.php" class="btn btn-outline-light btn-sm">Cerrar sesión</a>
</nav>

<div class="container py-4">

    <!-- Bienvenida -->
    <div class="card-bienvenida p-4 mb-4">
        <h5 class="fw-bold mb-1">¡Hola, <?= $nombre ?> <?= $apellido ?>! </h5>
        <p class="mb-2" style="opacity:0.85; font-size:0.9rem;">Iniciaste sesión correctamente.</p>
        <span class="badge-sesion">● Sesión activa</span>
    </div>

    <!-- Datos del usuario -->
    <h6 class="text-muted fw-semibold mb-3 text-uppercase" style="font-size:0.75rem; letter-spacing:0.05em;">
        Datos de tu cuenta
    </h6>

    <div class="row g-3">
        <div class="col-6 col-md-3">
            <div class="card p-3">
                <p class="dato-label">Nombre</p>
                <p class="dato-valor mb-0"><?= $nombre ?></p>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card p-3">
                <p class="dato-label">Apellido</p>
                <p class="dato-valor mb-0"><?= $apellido ?></p>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card p-3">
                <p class="dato-label">Teléfono</p>
                <p class="dato-valor mb-0"><?= $telefono ?: '—' ?></p>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card p-3">
                <p class="dato-label">Género</p>
                <p class="dato-valor mb-0"><?= ucfirst($genero) ?: '—' ?></p>
            </div>
        </div>
        <div class="col-12 col-md-5">
            <div class="card p-3">
                <p class="dato-label">Correo electrónico</p>
                <p class="dato-valor mb-0" style="font-size:0.88rem;"><?= $email ?></p>
            </div>
        </div>
        <div class="col-6 col-md-4">
            <div class="card p-3">
                <p class="dato-label">Fecha de nacimiento</p>
                <p class="dato-valor mb-0"><?= $fecha ?: '—' ?></p>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card p-3">
                <p class="dato-label">ID de usuario</p>
                <p class="dato-valor mb-0">#<?= $id ?></p>
            </div>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
