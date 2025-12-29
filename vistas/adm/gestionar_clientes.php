<?php
session_start();

require_once "../../includes/header.php";
require_once "../../includes/navbar.php";
require_once "../../acciones/crud_clientes.php"; // Include the new CRUD functions

// Proteger acceso
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
    header("Location: /barberia/index.php");
    exit;
}
?>

<div class="flex-grow-1">
    <div class="container mt-4">
        <h1 class="mb-4">Gestionar Clientes</h1>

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

        <button type="button" class="btn btn-success mb-3" data-bs-toggle="modal" data-bs-target="#addClienteModal">
            Agregar Nuevo Cliente
        </button>

        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Email</th>
                        <th>Teléfono</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody id="clientesTableBody">
                    <?php
                    $clientes = getClientes(); // Call the function to get clients
                    foreach ($clientes as $cliente) {
                        $estado_badge_class = $cliente['estado'] == 1 ? 'success' : 'danger';
                        $estado_text = $cliente['estado'] == 1 ? 'Activo' : 'Inactivo';
                        $toggle_button_class = $cliente['estado'] == 1 ? 'danger' : 'success';
                        $toggle_button_text = $cliente['estado'] == 1 ? 'Ocultar' : 'Activar';
                        $new_status_for_form = $cliente['estado'] == 1 ? 0 : 1; // Definir el nuevo estado para el formulario
                        ?>
                        <tr>
                            <td><?php echo htmlspecialchars($cliente['id']); ?></td>
                            <td><?php echo htmlspecialchars($cliente['nombre']); ?></td>
                            <td><?php echo htmlspecialchars($cliente['email']); ?></td>
                            <td><?php echo htmlspecialchars($cliente['telefono'] ?? 'N/A'); ?></td>
                            <td>
                                <span class="badge bg-<?php echo $estado_badge_class; ?>">
                                    <?php echo $estado_text; ?>
                                </span>
                            </td>
                            <td>
                                <button type="button" class="btn btn-sm btn-warning edit-cliente-btn" data-id="<?php echo htmlspecialchars($cliente['id']); ?>"
                                    data-nombre="<?php echo htmlspecialchars($cliente['nombre']); ?>" data-email="<?php echo htmlspecialchars($cliente['email']); ?>" data-telefono="<?php echo htmlspecialchars($cliente['telefono'] ?? ''); ?>"
                                    data-estado="<?php echo htmlspecialchars($cliente['estado']); ?>" data-bs-toggle="modal" data-bs-target="#editClienteModal">
                                    Editar
                                </button>
                                <form action="../../acciones/crud_clientes.php" method="POST" style="display:inline;">
                                    <input type="hidden" name="action" value="toggle_status">
                                    <input type="hidden" name="id_cliente" value="<?php echo htmlspecialchars($cliente['id']); ?>">
                                    <input type="hidden" name="estado" value="<?php echo htmlspecialchars($new_status_for_form); ?>">
                                    <button type="submit" class="btn btn-sm btn-<?php echo $toggle_button_class; ?>" onclick="return confirm('¿Estás seguro de que quieres <?php echo $new_status_for_form == 1 ? 'activar' : 'ocultar'; ?> a este cliente?');">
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

<!-- Modal para Agregar Cliente -->
<div class="modal fade" id="addClienteModal" tabindex="-1" aria-labelledby="addClienteModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addClienteModalLabel">Agregar Nuevo Cliente</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="addClienteForm" action="../../acciones/crud_clientes.php" method="POST">
                    <div class="mb-3">
                        <label for="addNombre" class="form-label">Nombre</label>
                        <input type="text" class="form-control" id="addNombre" name="nombre" placeholder="Nombre del cliente" required>
                    </div>
                    <div class="mb-3">
                        <label for="addEmail" class="form-label">Email</label>
                        <input type="email" class="form-control" id="addEmail" name="email" placeholder="Email del cliente" required>
                    </div>
                    <div class="mb-3">
                        <label for="addTelefono" class="form-label">Teléfono</label>
                        <input type="text" class="form-control" id="addTelefono" name="telefono" placeholder="Teléfono del cliente">
                    </div>
                    <div class="mb-3">
                        <label for="addPassword" class="form-label">Contraseña</label>
                        <input type="password" class="form-control" id="addPassword" name="password" required>
                    </div>
                    <div class="mb-3">
                        <label for="addConfirmPassword" class="form-label">Confirmar Contraseña</label>
                        <input type="password" class="form-control" id="addConfirmPassword" name="confirm_password" required>
                    </div>
                    <input type="hidden" name="action" value="add">
                    <button type="submit" class="btn btn-primary w-100">Guardar Cliente</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal para Editar Cliente -->
<div class="modal fade" id="editClienteModal" tabindex="-1" aria-labelledby="editClienteModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editClienteModalLabel">Editar Cliente</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="editClienteForm" action="../../acciones/crud_clientes.php" method="POST">
                    <input type="hidden" id="editClienteId" name="id_cliente">
                    <div class="mb-3">
                        <label for="editNombre" class="form-label">Nombre</label>
                        <input type="text" class="form-control" id="editNombre" name="nombre" required>
                    </div>
                    <div class="mb-3">
                        <label for="editEmail" class="form-label">Email</label>
                        <input type="email" class="form-control" id="editEmail" name="email" required>
                    </div>
                    <div class="mb-3">
                        <label for="editTelefono" class="form-label">Teléfono</label>
                        <input type="text" class="form-control" id="editTelefono" name="telefono">
                    </div>
                    <div class="mb-3">
                        <label for="editPassword" class="form-label">Nueva Contraseña (dejar en blanco para no cambiar)</label>
                        <input type="password" class="form-control" id="editPassword" name="password">
                    </div>
                    <div class="mb-3">
                        <label for="editConfirmPassword" class="form-label">Confirmar Nueva Contraseña</label>
                        <input type="password" class="form-control" id="editConfirmPassword" name="confirm_password">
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
        // Esta función se ejecuta una vez que todo el DOM (estructura de la página HTML) ha sido completamente cargado y parseado.
        // Es un buen lugar para iniciar la lógica de JavaScript que interactúa con elementos HTML.

        // Función para resetear y ocultar los mensajes de validación de formularios.
        function resetValidationMessages() {
            // Selecciona todos los elementos con la clase 'invalid-feedback', que se usan para mostrar mensajes de error.
            document.querySelectorAll('.invalid-feedback').forEach(el => el.textContent = '');
            // Selecciona todos los elementos con la clase 'is-invalid', que se usa para marcar campos con errores.
            document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
        }

        // Escucha eventos de clic en el cuerpo de la tabla de clientes (clientesTableBody).
        // Esto es un patrón de 'delegación de eventos': en lugar de adjuntar un listener a cada botón individualmente,
        // se adjunta uno al contenedor padre. Cuando se hace clic en un botón, el evento 'burbujea' hasta el padre,
        // y podemos identificar qué botón fue clickeado.
        const clientesTableBody = document.getElementById('clientesTableBody');
        if (clientesTableBody) {
            clientesTableBody.addEventListener('click', function(e) {
                // Verifica si el elemento clickeado (e.target) o uno de sus ancestros contiene la clase 'edit-cliente-btn'.
                // Esto nos dice si se hizo clic en un botón de edición de cliente.
                if (e.target.classList.contains('edit-cliente-btn')) {
                    // Si es un botón de edición, primero resetea cualquier mensaje de validación previo.
                    resetValidationMessages();
                    // Obtiene una referencia al botón que fue clickeado.
                    const button = e.target;
                    // Extrae los datos del cliente de los atributos 'data-*'.
                    // Estos atributos suelen usarse para almacenar pequeños fragmentos de información personalizada directamente en el HTML.
                    const id = button.dataset.id;
                    const nombre = button.dataset.nombre;
                    const email = button.dataset.email;
                    const telefono = button.dataset.telefono;
                    const estado = button.dataset.estado;

                    // Rellena los campos del formulario de edición con los datos extraídos.
                    // Se accede a los elementos del formulario por su ID y se establece su valor (value).
                    document.getElementById('editClienteId').value = id;
                    document.getElementById('editNombre').value = nombre;
                    document.getElementById('editEmail').value = email;
                    document.getElementById('editTelefono').value = telefono;
                    // El checkbox de estado se marca (checked = true) si el valor del estado es 1 (activo), de lo contrario, se desmarca.
                    document.getElementById('editEstado').checked = (estado == 1);
                }
            });
        }

    });
</script>
<?php require_once "../../includes/footer.php"; ?>
