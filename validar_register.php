<?php
session_start();
require_once "conexion.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: register.php");
    exit;
}


$nombre           = trim($_POST['nombre']           ?? '');
$apellido         = trim($_POST['apellido']         ?? '');
$email            = trim($_POST['email']            ?? '');
$telefono         = trim($_POST['telefono']         ?? '');
$fecha_nacimiento = trim($_POST['fecha_nacimiento'] ?? '');
$genero           = trim($_POST['genero']           ?? '');
$password         = $_POST['password']  ?? '';
$confirmar        = $_POST['confirmar'] ?? '';

$errores = [];


if (empty($nombre)) {
    $errores[] = "El nombre es obligatorio.";
} elseif (strlen($nombre) < 2 || strlen($nombre) > 50) {
    $errores[] = "El nombre debe tener entre 2 y 50 caracteres.";
} elseif (!preg_match('/^[a-zA-ZáéíóúÁÉÍÓÚüÜñÑ\s]+$/u', $nombre)) {
    $errores[] = "El nombre solo puede tener letras y espacios.";
}


if (empty($apellido)) {
    $errores[] = "El apellido es obligatorio.";
} elseif (strlen($apellido) < 2 || strlen($apellido) > 50) {
    $errores[] = "El apellido debe tener entre 2 y 50 caracteres.";
} elseif (!preg_match('/^[a-zA-ZáéíóúÁÉÍÓÚüÜñÑ\s]+$/u', $apellido)) {
    $errores[] = "El apellido solo puede tener letras y espacios.";
}


if (empty($email)) {
    $errores[] = "El correo electrónico es obligatorio.";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errores[] = "El correo electrónico no tiene un formato válido.";
}


if (empty($telefono)) {
    $errores[] = "El teléfono es obligatorio.";
} else {
    
    $telefonoLimpio = preg_replace('/[\s\-\(\)\+]/', '', $telefono);
    if (!ctype_digit($telefonoLimpio)) {
        $errores[] = "El teléfono solo puede contener números.";
    } elseif (strlen($telefonoLimpio) < 7 || strlen($telefonoLimpio) > 15) {
        $errores[] = "El teléfono debe tener entre 7 y 15 dígitos.";
    }
}


if (empty($fecha_nacimiento)) {
    $errores[] = "La fecha de nacimiento es obligatoria.";
} else {
    $fechaObj = DateTime::createFromFormat('Y-m-d', $fecha_nacimiento);
    $hoy      = new DateTime();

    if (!$fechaObj || $fechaObj > $hoy) {
        $errores[] = "La fecha de nacimiento no es válida.";
    } else {
        
        $edad = $hoy->diff($fechaObj)->y;
        if ($edad < 13) {
            $errores[] = "Debes tener al menos 13 años para registrarte.";
        } elseif ($edad > 120) {
            $errores[] = "La fecha de nacimiento no es válida.";
        }
    }
}


$generosValidos = ['masculino', 'femenino', 'otro'];
if (empty($genero) || !in_array($genero, $generosValidos)) {
    $errores[] = "Selecciona un género válido.";
}


if (empty($password)) {
    $errores[] = "La contraseña es obligatoria.";
} else {
    if (strlen($password) < 8) {
        $errores[] = "La contraseña debe tener mínimo 8 caracteres.";
    }
    if (!preg_match('/[A-Z]/', $password)) {
        $errores[] = "La contraseña debe tener al menos una mayúscula (A-Z).";
    }
    if (!preg_match('/[a-z]/', $password)) {
        $errores[] = "La contraseña debe tener al menos una minúscula (a-z).";
    }
    if (!preg_match('/[0-9]/', $password)) {
        $errores[] = "La contraseña debe tener al menos un número (0-9).";
    }
    if (!preg_match('/[^A-Za-z0-9]/', $password)) {
        $errores[] = "La contraseña debe tener al menos un símbolo (!@#\$...).";
    }
}


if ($password !== $confirmar) {
    $errores[] = "Las contraseñas no coinciden.";
}


if (!empty($errores)) {
    $_SESSION['errores']   = $errores;
    $_SESSION['form_data'] = [
        'nombre'           => $nombre,
        'apellido'         => $apellido,
        'email'            => $email,
        'telefono'         => $telefono,
        'fecha_nacimiento' => $fecha_nacimiento,
        'genero'           => $genero
    ];
    header("Location: register.php");
    exit;
}


$stmt = $conexion->prepare("SELECT id FROM usuarios WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    $_SESSION['errores']   = ["Ese correo ya está registrado. Intenta iniciar sesión."];
    $_SESSION['form_data'] = [
        'nombre' => $nombre, 'apellido' => $apellido,
        'email'  => $email,  'telefono' => $telefono,
        'fecha_nacimiento' => $fecha_nacimiento, 'genero' => $genero
    ];
    $stmt->close();
    $conexion->close();
    header("Location: register.php");
    exit;
}
$stmt->close();


$hash = password_hash($password, PASSWORD_BCRYPT);

$stmt = $conexion->prepare(
    "INSERT INTO usuarios (nombre, apellido, email, telefono, fecha_nacimiento, genero, password)
     VALUES (?, ?, ?, ?, ?, ?, ?)"
);
$stmt->bind_param("sssssss", $nombre, $apellido, $email, $telefono, $fecha_nacimiento, $genero, $hash);

if ($stmt->execute()) {
    $_SESSION['exito'] = "¡Cuenta creada con éxito! Ya puedes iniciar sesión.";
    $stmt->close();
    $conexion->close();
    header("Location: login.php");
    exit;
} else {
    $_SESSION['errores'] = ["Hubo un error al guardar. Intenta de nuevo."];
    $stmt->close();
    $conexion->close();
    header("Location: register.php");
    exit;
}
?>
