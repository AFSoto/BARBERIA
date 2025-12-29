<?php
session_start();

require_once "../../includes/header.php";
require_once "../../includes/navbar.php";
require_once "../../acciones/crud_servicios.php"; // Incluir las funciones CRUD para servicios

// Proteger acceso
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
    header("Location: /barberia/index.php");
    exit;
}

$base_url_uploads = "/BARBERIA/uploads/servicios/"; // URL base para las imágenes
?>

<div class="flex-grow-1">
    <div class="container mt-4">
        <h1 class="mb-4">Gestionar Servicios</h1>

        <?php if (isset($_SESSION['message'])): ?>
            <div class="alert alert-<?php echo $_SESSION['message_type']; ?> alert-dismissible fade show" role="alert">
                <?php echo $_SESSION['message']; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php
            unset($_SESSION['message']);
            unset($_SESSION['message_type']);
            ?>
        <?php endif; ?>

        <button type="button" class="btn btn-success mb-3" data-bs-toggle="modal" data-bs-target="#addServicioModal">
            Agregar Nuevo Servicio
        </button>

        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Precio</th>
                        <th>Duración (minutos)</th>
                        <th>Foto</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody id="serviciosTableBody">
                    <?php
                    $servicios = getServicios(); // Llamar a la función para obtener los servicios
                    foreach ($servicios as $servicio) {
                        $estado_badge_class = $servicio['estado'] == 1 ? 'success' : 'danger';
                        $estado_text = $servicio['estado'] == 1 ? 'Activo' : 'Inactivo';
                        $toggle_button_class = $servicio['estado'] == 1 ? 'danger' : 'success';
                        $toggle_button_text = $servicio['estado'] == 1 ? 'Ocultar' : 'Activar';
                        $new_status_for_form = $servicio['estado'] == 1 ? 0 : 1; // Definir el nuevo estado para el formulario
                        ?>
                        <tr>
                            <td><?php echo htmlspecialchars($servicio['id']); ?></td>
                            <td><?php echo htmlspecialchars($servicio['nombre']); ?></td>
                            <td><?php echo htmlspecialchars(number_format($servicio['precio'], 2, ',', '.')); ?></td>
                            <td><?php echo htmlspecialchars($servicio['duracion']); ?> minutos</td>
                            <td>
                                <img src="<?php echo $base_url_uploads . htmlspecialchars($servicio['foto']); ?>" alt="Foto Servicio" style="width: 50px; height: 50px; object-fit: cover;">
                            </td>
                            <td>
                                <span class="badge bg-<?php echo $estado_badge_class; ?>">
                                    <?php echo $estado_text; ?>
                                </span>
                            </td>
                            <td>
                                <button type="button" class="btn btn-sm btn-warning edit-servicio-btn" data-id="<?php echo htmlspecialchars($servicio['id']); ?>"
                                    data-nombre="<?php echo htmlspecialchars($servicio['nombre']); ?>" data-precio="<?php echo htmlspecialchars($servicio['precio']); ?>" data-duracion="<?php echo htmlspecialchars($servicio['duracion']); ?>"
                                    data-foto="<?php echo htmlspecialchars($servicio['foto']); ?>" data-estado="<?php echo htmlspecialchars($servicio['estado']); ?>" data-bs-toggle="modal" data-bs-target="#editServicioModal">
                                    Editar
                                </button>
                                <form action="../../acciones/crud_servicios.php" method="POST" style="display:inline;">
                                    <input type="hidden" name="action" value="toggle_status">
                                    <input type="hidden" name="id_servicio" value="<?php echo htmlspecialchars($servicio['id']); ?>">
                                    <input type="hidden" name="estado" value="<?php echo htmlspecialchars($new_status_for_form); ?>">
                                    <button type="submit" class="btn btn-sm btn-<?php echo $toggle_button_class; ?>" onclick="return confirm('¿Estás seguro de que quieres <?php echo $new_status_for_form == 1 ? 'activar' : 'ocultar'; ?> este servicio?');">
                                        <?php echo $toggle_button_text; ?>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal para Agregar Servicio -->
<div class="modal fade" id="addServicioModal" tabindex="-1" aria-labelledby="addServicioModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addServicioModalLabel">Agregar Nuevo Servicio</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="addServicioForm" action="../../acciones/crud_servicios.php" method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="addNombre" class="form-label">Nombre del Servicio</label>
                        <input type="text" class="form-control" id="addNombre" name="nombre" placeholder="Nombre del servicio" required>
                    </div>
                    <div class="mb-3">
                        <label for="addPrecio" class="form-label">Precio</label>
                        <input type="number" step="0.01" class="form-control" id="addPrecio" name="precio" placeholder="Precio del servicio" required>
                    </div>
                    <div class="mb-3">
                        <label for="addDuracion" class="form-label">Duración (minutos)</label>
                        <input type="number" class="form-control" id="addDuracion" name="duracion" placeholder="Duración en minutos" required>
                    </div>
                    <div class="mb-3">
                        <label for="addFoto" class="form-label">Foto del Servicio</label>
                        <input type="file" class="form-control" id="addFoto" name="foto" accept="image/jpeg, image/png, image/gif">
                    </div>
                    <input type="hidden" name="action" value="add">
                    <button type="submit" class="btn btn-primary w-100">Guardar Servicio</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal para Editar Servicio -->
<div class="modal fade" id="editServicioModal" tabindex="-1" aria-labelledby="editServicioModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editServicioModalLabel">Editar Servicio</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="editServicioForm" action="../../acciones/crud_servicios.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" id="editServicioId" name="id_servicio">
                    <input type="hidden" id="editCurrentFoto" name="current_foto">
                    <div class="mb-3">
                        <label for="editNombre" class="form-label">Nombre del Servicio</label>
                        <input type="text" class="form-control" id="editNombre" name="nombre" required>
                    </div>
                    <div class="mb-3">
                        <label for="editPrecio" class="form-label">Precio</label>
                        <input type="number" step="0.01" class="form-control" id="editPrecio" name="precio" required>
                    </div>
                    <div class="mb-3">
                        <label for="editDuracion" class="form-label">Duración (minutos)</label>
                        <input type="number" class="form-control" id="editDuracion" name="duracion" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Foto Actual</label><br>
                        <img id="editFotoPreview" src="" alt="Foto Servicio" style="width: 100px; height: 100px; object-fit: cover; margin-bottom: 10px;">
                        <label for="editFoto" class="form-label">Cambiar Foto (opcional)</label>
                        <input type="file" class="form-control" id="editFoto" name="foto" accept="image/jpeg, image/png, image/gif">
                    </div>
                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="editEstado" name="estado" value="1">
                        <label class="form-check-label" for="editEstado">Activo</label>
                    </div>
                    <input type="hidden" name="action" value="edit">
                    <button type="submit" class="btn btn-primary w-100">Guardar Cambios</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        function resetValidationMessages() {
            document.querySelectorAll('.invalid-feedback').forEach(el => el.textContent = '');
            document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
        }

        const serviciosTableBody = document.getElementById('serviciosTableBody');
        const baseUploadsUrl = "<?php echo $base_url_uploads; ?>";

        if (serviciosTableBody) {
            serviciosTableBody.addEventListener('click', function(e) {
                if (e.target.classList.contains('edit-servicio-btn')) {
                    resetValidationMessages();
                    const button = e.target;
                    const id = button.dataset.id;
                    const nombre = button.dataset.nombre;
                    const precio = button.dataset.precio;
                    const duracion = button.dataset.duracion; // Nuevo campo duracion
                    const foto = button.dataset.foto;
                    const estado = button.dataset.estado;

                    document.getElementById('editServicioId').value = id;
                    document.getElementById('editNombre').value = nombre;
                    document.getElementById('editPrecio').value = precio;
                    document.getElementById('editDuracion').value = duracion; // Asignar al nuevo campo de duracion
                    document.getElementById('editCurrentFoto').value = foto; // Guardar la foto actual en un campo oculto
                    document.getElementById('editFotoPreview').src = baseUploadsUrl + foto; // Mostrar la foto actual
                    document.getElementById('editEstado').checked = (estado == 1);

                    // Limpiar el campo de selección de archivo al abrir el modal de edición
                    document.getElementById('editFoto').value = '';
                }
            });
        }

    });
</script>
<?php require_once "../../includes/footer.php"; ?>
