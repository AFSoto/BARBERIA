<?php require_once 'config.php'; ?>
<?php require_once BASE_PATH . '/includes/header.php'; ?>

<?php
if(isset($_GET['msg']) && $_GET['msg'] === 'error') {
    $tipo = $_GET['tipo'] ?? '';
    $mensaje = '';
    switch($tipo) {
        case 'faltan_datos':
            $mensaje = 'Faltan datos. Por favor, complete todos los campos.';
            break;
        case 'db_usuario':
            $mensaje = 'Error al registrar el usuario en la base de datos.';
            break;
        case 'db_cliente':
            $mensaje = 'Error al registrar el cliente en la base de datos.';
            break;
        case 'exception':
            $details = isset($_GET['details']) ? urldecode($_GET['details']) : '';
            $mensaje = "Se produjo una excepción: {$details}";
            break;
        default:
            $mensaje = 'Se ha producido un error.';
    }
    echo "<div class='alert alert-danger'>{$mensaje}</div>";
}
?>

<body class="d-flex flex-column min-vh-100">
    <main class="flex-grow-1">
        <div class="container mt-5">
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <h2 class="text-center mb-4">Registro de Usuario</h2>
                    

                    <form action="acciones/registrar_usuario.php" method="POST">
                        <div class="mb-3">
                            <label for="nombre" class="form-label">Nombre completo</label>
                            <input type="text" class="form-control" id="nombre" name="nombre" required>
                        </div>
                        <div class="mb-3">
                            <label for="correo" class="form-label">Correo electrónico</label>
                            <input type="email" class="form-control" id="correo" name="correo" required>
                        </div>
                        <div class="mb-3">
                            <label for="telefono" class="form-label">Teléfono</label>
                            <input type="text" class="form-control" id="telefono" name="telefono" required>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Contraseña</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>

                        <!-- El rol siempre será cliente por defecto -->
                        <input type="hidden" name="rol" value="cliente">

                        <button type="submit" class="btn btn-primary w-100">Registrarse</button>
                    </form>
                </div>
            </div>
        </div>
    </main>
<?php require_once BASE_PATH . '/includes/footer.php'; ?>