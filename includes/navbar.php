<?php
/*
  NAVBAR.PHP
  -----------------------
  Este archivo controla la barra de navegación del sitio.

  Comentarios generales:
  - Se inicia configurando la sesión y determinando el estado de autenticación del usuario.
  - Se muestra el logo del sitio y enlaces a diferentes secciones.
  - Si el usuario está autenticado, se pueden mostrar enlaces adicionales (por ejemplo, perfil, cerrar sesión).
  - Se emplea HTML y, en algunos casos, PHP para condicionar la visualización de ciertos elementos.
  - Se utiliza CSS para el estilo y puede depender de frameworks como Bootstrap.
*/

// Solo incluir la barra de navegación si la sesión está iniciada
if (isset($_SESSION['rol'])):
    $base_path = "/barberia/vistas/";
    $dashboard_path = "";
    $profile_link = "";
    $default_profile_image = "/barberia/uploads/default_profile.png"; // Icono por defecto universal
    $current_role_default_image = null; // Imagen por defecto específica del rol (si se carga de la BD)

    switch ($_SESSION['rol']) {
        case 'cliente':
            $dashboard_path = $base_path . "cliente/dashboard.php";
            $profile_link = $base_path . "cliente/perfil.php";
            $current_role_default_image = "/barberia/uploads/clientes/default.png";
            break;
        case 'barbero':
            $dashboard_path = $base_path . "barbero/dashboard.php";
            $profile_link = $base_path . "barbero/perfil.php";
            $current_role_default_image = "/barberia/uploads/barberos/default.png";
            break;
        case 'admin':
            $dashboard_path = $base_path . "adm/dashboar.php";
            $profile_link = $base_path . "adm/perfil.php"; // Asumiendo que hay un perfil para admin
            $current_role_default_image = "/barberia/uploads/admin/default.png"; // Necesitamos una imagen por defecto para admin
            break;
        default:
            // Si el rol no es reconocido, redirigir al inicio o mostrar un error
            header("Location: /barberia/index.php");
            exit;
    }

    // Lógica para determinar la imagen de perfil a mostrar
    $profile_image_src = $default_profile_image; // Empezar con el icono universal por defecto

    $base_upload_url = "/barberia/uploads/";
    $role_upload_subdir_path = "";
    switch ($_SESSION['rol']) {
        case 'cliente': $role_upload_subdir_path = "clientes/"; break;
        case 'barbero': $role_upload_subdir_path = "barberos/"; break;
        case 'admin':   $role_upload_subdir_path = "admin/"; break;
    }

    if (isset($_SESSION['foto_perfil']) && !empty($_SESSION['foto_perfil'])) {
        $filename_from_session = $_SESSION['foto_perfil'];
        if ($filename_from_session !== 'default_profile.png') {
            $profile_image_src = $base_upload_url . $role_upload_subdir_path . $filename_from_session;
        }
    } else if ($current_role_default_image !== null) {
        $profile_image_src = $current_role_default_image;
    }

    $profile_name = isset($_SESSION['nombre']) ? htmlspecialchars($_SESSION['nombre']) : 'Usuario';
?>
    <!-- Inicio de la barra de navegación -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="<?php echo $dashboard_path; ?>">Barbería Shop</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo $dashboard_path; ?>">Inicio</a>
                    </li>
                    <?php if ($_SESSION['rol'] === 'cliente'): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo $base_path; ?>cliente/citas.php">Mis Citas</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo $base_path; ?>cliente/reservar_cita.php">Reservar</a>
                        </li>
                    <?php elseif ($_SESSION['rol'] === 'barbero'): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo $base_path; ?>barbero/citas.php">Mis Citas</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo $base_path; ?>barbero/perfil.php">Mi Perfil</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo $base_path; ?>adm/gestionar_servicios.php">Gestionar Servicios</a>
                        </li>
                    <?php elseif ($_SESSION['rol'] === 'admin'): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo $base_path; ?>adm/gestionar_barberos.php">Gestionar Barberos</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo $base_path; ?>adm/gestionar_clientes.php">Gestionar Clientes</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo $base_path; ?>adm/gestionar_servicios.php">Gestionar Servicios</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo $base_path; ?>adm/reportes.php">Reportes</a>
                        </li>
                    <?php endif; ?>
                    
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item d-flex align-items-center">
                        <a class="nav-link d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#editProfileModal">
                            <img src="<?php echo $profile_image_src; ?>" id="profile-pic-nav" alt="Foto de Perfil" class="rounded-circle" width="30" height="30" style="object-fit: cover; margin-right: 8px;">
                            <span class="navbar-text text-white me-3">
                                Bienvenido, <?php echo $profile_name; ?>
                            </span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-outline-light" href="/barberia/logout.php">Cerrar sesión</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <!-- Fin de la barra de navegación -->
<?php endif; ?>