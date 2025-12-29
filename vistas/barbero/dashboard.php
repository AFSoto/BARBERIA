<?php
require_once "../../includes/header.php";
require_once "../../includes/navbar.php";

// Proteger acceso
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'barbero') {
    header("Location: /barberia/index.php");
    exit;
}
?>

<div class="flex-grow-1">
    <div class="container mt-4">
        <h1 class="mb-4">Bienvenido, <?php echo htmlspecialchars($_SESSION['nombre']); ?> 👋</h1>

        <div class="row">
            <!-- Mis Citas -->
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm">
                    <img src="/barberia/uploads/servicios/citas.jpg" class="card-img-top" alt="Mis Citas">
                    <div class="card-body">
                        <h5 class="card-title">Mis Citas</h5>
                        <p class="card-text">Gestiona y consulta tus citas programadas.</p>
                        <a href="citas.php" class="btn btn-success w-100">Ver mis citas</a>
                    </div>
                </div>
            </div>

            <!-- Mi Perfil -->
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm">
                    <img src="<?php echo isset($_SESSION['foto_perfil']) && $_SESSION['foto_perfil'] !== null ? $_SESSION['foto_perfil'] : '/barberia/uploads/barberos/default.png'; ?>" class="card-img-top" alt="Mi Perfil">
                    <div class="card-body">
                        <h5 class="card-title">Mi Perfil</h5>
                        <p class="card-text">Actualiza tu información personal y foto de perfil.</p>
                        <a href="perfil.php" class="btn btn-warning w-100">Ver perfil</a>
                    </div>
                </div>
            </div>

            <!-- Gestionar Servicios -->
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm">
                    <img src="/barberia/uploads/servicios/gestion_servicios.jpg" class="card-img-top" alt="Gestionar Servicios">
                    <div class="card-body">
                        <h5 class="card-title">Gestionar Servicios</h5>
                        <p class="card-text">Administra los servicios que ofreces.</p>
                        <a href="/barberia/vistas/adm/gestionar_servicios.php" class="btn btn-info w-100">Gestionar</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require_once "../../includes/footer.php"; ?>
