<?php
session_start();

if (isset($_SESSION['usuario_id'])) {
    header("Location: dashboard.php");
    exit;
}

$errores = $_SESSION['errores']   ?? [];
$datos   = $_SESSION['form_data'] ?? [];
unset($_SESSION['errores'], $_SESSION['form_data']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style-register.css">
</head>
<body>

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6">
            <div class="card p-4">

                <h4 class="mb-1 fw-bold">Crear cuenta</h4>
                <p class="text-muted mb-3" style="font-size:0.9rem;">Completa el formulario para registrarte</p>

                <?php if (!empty($errores)): ?>
                <div class="alert alert-danger py-2">
                    <ul class="mb-0 ps-3">
                        <?php foreach ($errores as $error): ?>
                            <li><?= htmlspecialchars($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <?php endif; ?>

                <form method="POST" action="validar_register.php">

                    
                    <p class="seccion-titulo">Datos personales</p>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-semibold">Nombre</label>
                            <input type="text" name="nombre" class="form-control"
                                   placeholder="Juan"
                                   value="<?= htmlspecialchars($datos['nombre'] ?? '') ?>" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold">Apellido</label>
                            <input type="text" name="apellido" class="form-control"
                                   placeholder="Pérez"
                                   value="<?= htmlspecialchars($datos['apellido'] ?? '') ?>" required>
                        </div>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-semibold">Fecha de nacimiento</label>
                            <input type="date" name="fecha_nacimiento" class="form-control"
                                   value="<?= htmlspecialchars($datos['fecha_nacimiento'] ?? '') ?>" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold">Género</label>
                            <select name="genero" class="form-select" required>
                                <option value="">Seleccionar...</option>
                                <option value="masculino" <?= ($datos['genero'] ?? '') === 'masculino' ? 'selected' : '' ?>>Masculino</option>
                                <option value="femenino"  <?= ($datos['genero'] ?? '') === 'femenino'  ? 'selected' : '' ?>>Femenino</option>
                                <option value="otro"      <?= ($datos['genero'] ?? '') === 'otro'      ? 'selected' : '' ?>>Otro</option>
                            </select>
                        </div>
                    </div>

                    
                    <p class="seccion-titulo">Datos de contacto</p>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Correo electrónico</label>
                        <input type="email" name="email" class="form-control"
                               placeholder="correo@ejemplo.com"
                               value="<?= htmlspecialchars($datos['email'] ?? '') ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Teléfono</label>
                        <input type="tel" name="telefono" class="form-control"
                               placeholder="3001234567"
                               value="<?= htmlspecialchars($datos['telefono'] ?? '') ?>" required>
                    </div>

                    
                    <p class="seccion-titulo">Seguridad</p>

                    <div class="mb-1">
                        <label class="form-label fw-semibold">Contraseña</label>
                        <div class="input-group">
                            <input type="password" name="password" id="inputPassword"
                                   class="form-control" placeholder="Crea tu contraseña" required>
                            <button type="button" class="btn-ver" onclick="verPassword('inputPassword','ojo1')">
                                <span id="ojo1">👁️</span>
                            </button>
                        </div>
                    </div>

                
                    <div class="bg-light rounded mb-1" style="height:6px;">
                        <div id="barraFuerza"></div>
                    </div>
                    <p id="textoFuerza" class="text-muted mb-2" style="font-size:0.8rem;">Ingresa una contraseña</p>

                    
                    <ul class="lista-reglas mb-3">
                        <li id="regla-longitud">  <span class="icono">✗</span> Mínimo 8 caracteres  </li>
                        <li id="regla-mayuscula"> <span class="icono">✗</span> Una mayúscula (A-Z)  </li>
                        <li id="regla-minuscula"> <span class="icono">✗</span> Una minúscula (a-z)  </li>
                        <li id="regla-numero">    <span class="icono">✗</span> Un número (0-9)      </li>
                        <li id="regla-simbolo">   <span class="icono">✗</span> Un símbolo (!@#$...) </li>
                    </ul>

                    
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Confirmar contraseña</label>
                        <div class="input-group">
                            <input type="password" name="confirmar" id="inputConfirmar"
                                   class="form-control" placeholder="Repite la contraseña" required>
                            <button type="button" class="btn-ver" onclick="verPassword('inputConfirmar','ojo2')">
                                <span id="ojo2">👁️</span>
                            </button>
                        </div>
                        <p id="textoCoincide" style="font-size:0.8rem; margin-top:4px;"></p>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Crear cuenta</button>

                </form>

                <p class="text-center text-muted mt-3 mb-0" style="font-size:0.9rem;">
                    ¿Ya tienes cuenta?
                    <a href="login.php" class="text-decoration-none fw-semibold" style="color:#4f46e5;">Inicia sesión</a>
                </p>

            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/script-register.js"></script>
</body>
</html>
