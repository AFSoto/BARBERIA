<?php require_once 'config.php'; ?>
<?php require_once BASE_PATH . '/includes/header.php';  ?>

<div class="flex-grow-1">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-4">
                <h2 class="text-center mb-4">Iniciar Sesión</h2>

                <!-- Mensajes -->
                <?php if (isset($_GET["msg"]) && $_GET["msg"] === "success"): ?>
                    <div class="alert alert-success text-center">
                        ✅ Usuario registrado correctamente
                    </div>
                <?php elseif (isset($_GET["msg"]) && $_GET["msg"] === "error"): ?>
                    <div class="alert alert-danger text-center">
                        ❌ Error al registrar usuario
                    </div>
                <?php elseif (isset($_GET["error"]) && $_GET["error"] === "credenciales"): ?>
                    <div class="alert alert-danger text-center">
                        ❌ Correo o contraseña incorrecta
                    </div>
                <?php endif; ?>

                    <!-- Formulario de inicio de sesión -->
                    <!-- Cambiado a uso de BASE_URL para mayor flexibilidad -->
                <form action="<?php echo  BASE_URL. '/acciones/validar_login.php' ?>" method="POST">
                    <div class="mb-3">
                        <label for="correo" class="form-label">Correo electrónico</label>
                        <input type="email" class="form-control" id="correo" name="correo" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Contraseña</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>
                    <button type="submit" class="btn btn-dark w-100">Iniciar Sesión</button>
                </form>

                <div class="text-center mt-3">
                    <a href="<?php echo BASE_URL.'/registro.php' ?>">¿No tienes cuenta? Regístrate aquí</a>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require_once BASE_PATH . '/includes/footer.php'; ?>