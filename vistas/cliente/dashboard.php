<?php

require_once "../../config.php";
require_once __DIR__ . '/../../includes/header.php'; // Incluir el archivo header.php correctamente
require_once (BASE_PATH . '/includes/navbar.php');
require_once (BASE_PATH . '/includes/conexion.php');

// Proteger acceso
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'cliente') {
    header("Location: /barberia/index.php");
    exit;
}
?>

<div class="flex-grow-1">
    <div class="container mt-4">
        <h1 class="mb-4">Bienvenido, <?php echo htmlspecialchars($_SESSION['nombre']); ?> 👋</h1>

        <div class="row">
            <!-- Reservar cita -->
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm">
                    <img src="../../uploads/clientes/reservar_cita.jpg" class="card-img-top" alt="Reservar cita">
                    <div class="card-body">
                        <h5 class="card-title">Reservar Cita</h5>
                        <p class="card-text">Agenda una cita con tu barbero favorito de forma rápida.</p>
                        <a href="reservar_cita.php" class="btn btn-primary w-100">Reservar</a>
                    </div>
                </div>
            </div>

            <!-- Ver citas -->
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm">
                    <img src="../../uploads/clientes/ver_citas.jpg" class="card-img-top" alt="Ver citas">
                    <div class="card-body">
                        <h5 class="card-title">Mis Citas</h5>
                        <p class="card-text">Consulta tus citas programadas, canceladas o completadas.</p>
                        <a href="citas.php" class="btn btn-success w-100">Ver mis citas</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once (BASE_PATH. '/includes/footer.php') ?>