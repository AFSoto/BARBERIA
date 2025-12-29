<?php
require_once "../../config.php";
require_once (BASE_PATH . '/includes/header.php');
require_once (BASE_PATH . '/includes/navbar.php');

// Proteger acceso
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
    header("Location: /barberia/index.php");
    exit;
}
?>

<div class="flex-grow-1">
    <div class="container mt-4">
        <h1 class="mb-4">Bienvenido, Administrador <?php echo htmlspecialchars($_SESSION['nombre']); ?> 👋</h1>

        <div class="row">
            <!-- Gestionar Barberos -->
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm">
                    <img src="/barberia/uploads/barberos/default.png" class="card-img-top" alt="Gestionar Barberos">
                    <div class="card-body">
                        <h5 class="card-title">Gestionar Barberos</h5>
                        <p class="card-text">Añade, edita o elimina barberos del sistema.</p>
                        <a href="gestionar_barberos.php" class="btn btn-primary w-100">Gestionar</a>
                    </div>
                </div>
            </div>

            <!-- Gestionar Clientes -->
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm">
                    <img src="/barberia/uploads/clientes/default.png" class="card-img-top" alt="Gestionar Clientes">
                    <div class="card-body">
                        <h5 class="card-title">Gestionar Clientes</h5>
                        <p class="card-text">Administra la información de los clientes.</p>
                        <a href="gestionar_clientes.php" class="btn btn-success w-100">Gestionar</a>
                    </div>
                </div>
            </div>

            <!-- Gestionar Servicios -->
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm">
                    <img src="../../uploads/servicios/servicios.jpeg" class="card-img-top" alt="Gestionar Servicios">
                    <div class="card-body">
                        <h5 class="card-title">Gestionar Servicios</h5>
                        <p class="card-text">Añade, edita o elimina los servicios ofrecidos.</p>
                        <a href="gestionar_servicios.php" class="btn btn-info w-100">Gestionar</a>
                    </div>
                </div>
            </div>

            <!-- Reportes -->
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm">
                    <img src="/barberia/uploads/reportes/default.png" class="card-img-top" alt="Reportes">
                    <div class="card-body">
                        <h5 class="card-title">Reportes</h5>
                        <p class="card-text">Visualiza estadísticas y reportes del negocio.</p>
                        <a href="reportes.php" class="btn btn-secondary w-100">Ver Reportes</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require_once "../../includes/footer.php"; ?>
