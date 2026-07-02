<?php
session_start();

if (isset($_SESSION['usuario_id'])) {
    header("Location: dashboard.php");
    exit;
}

$errores = $_SESSION['errores'] ?? [];
$exito   = $_SESSION['exito']   ?? '';
$datos   = $_SESSION['form_data'] ?? [];
unset($_SESSION['errores'], $_SESSION['exito'], $_SESSION['form_data']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style-login.css">
</head>
<body>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5 col-lg-4">
            <div class="card p-4">

                <h4 class="mb-1 fw-bold">Iniciar sesión</h4>
                <p class="text-muted mb-4" style="font-size:0.9rem;">Ingresa tus datos para continuar</p>

                <?php if ($exito): ?>
                <div class="alert alert-success py-2">
                    <?= htmlspecialchars($exito) ?>
                </div>
                <?php endif; ?>

                <?php if (!empty($errores)): ?>
                <div class="alert alert-danger py-2">
                    <?= htmlspecialchars($errores[0]) ?>
                </div>
                <?php endif; ?>

                <form method="POST" action="validar_login.php">

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Correo electrónico</label>
                        <input type="email" name="email" class="form-control"
                               placeholder="correo@ejemplo.com"
                               value="<?= htmlspecialchars($datos['email'] ?? '') ?>" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Contraseña</label>
                
                        <div class="input-group">
                            <input type="password" name="password" id="inputPassword"
                                   class="form-control" placeholder="Tu contraseña" required>
                            <button type="button" class="btn-ver" onclick="verPassword()">
                                <span id="iconoOjo">👁️</span>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        Iniciar sesión
                    </button>

                </form>

                <p class="text-center text-muted mt-3 mb-0" style="font-size:0.9rem;">
                    ¿No tienes cuenta?
                    <a href="register.php" class="text-decoration-none fw-semibold" style="color:#4f46e5;">
                        Regístrate
                    </a>
                </p>

            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/script-login.js"></script>

</body>
</html>
