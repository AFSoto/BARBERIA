<!-- Pie de página -->
<!-- Footer -->
<footer class="footer bg-dark text-white pt-5">
    <div class="container">
        <div class="row">

            <!-- Columna 1 -->
            <div class="col-md-3 mb-4">
                <h5 class="text-uppercase fw-bold text-highlight">Elite Barber Shop</h5>
                <p>La barbería más exclusiva de la ciudad. Tradición, estilo y excelencia en cada corte.</p>
                <div class="d-flex gap-3">
                    <a href="#" class="text-white"><i class="fab fa-instagram fa-lg"></i></a>
                    <a href="#" class="text-white"><i class="fab fa-facebook fa-lg"></i></a>
                    <a href="#" class="text-white"><i class="fab fa-twitter fa-lg"></i></a>
                </div>
            </div>

            <!-- Columna 2 -->
            <div class="col-md-3 mb-4">
                <h5 class="text-uppercase fw-bold text-highlight">Contacto</h5>
                <p><i class="fas fa-map-marker-alt me-2"></i>Calle Principal 123, Centro Histórico</p>
                <p><i class="fas fa-phone me-2"></i>+57 300 123 4567</p>
                <p><i class="fas fa-envelope me-2"></i>info@elitebarbershop.com</p>
            </div>

            <!-- Columna 3 -->
            <div class="col-md-3 mb-4">
                <h5 class="text-uppercase fw-bold text-highlight">Horarios</h5>
                <p>Lun - Vie <span class="float-end">9:00 - 20:00</span></p>
                <p>Sábado <span class="float-end">8:00 - 18:00</span></p>
                <p>Domingo <span class="float-end">10:00 - 16:00</span></p>
                <p class="text-warning"><i class="fas fa-clock me-2"></i> Abierto ahora</p>
            </div>

            <!-- Columna 4 -->
            <div class="col-md-3 mb-4">
                <h5 class="text-uppercase fw-bold text-highlight">Enlaces</h5>
                <ul class="list-unstyled">
                    <li><a href="#" class="text-white text-decoration-none">Nuestros Barberos</a></li>
                    <li><a href="#" class="text-white text-decoration-none">Servicios</a></li>
                    <li><a href="#" class="text-white text-decoration-none">Agendar Cita</a></li>
                    <li><a href="#" class="text-white text-decoration-none">Registrarse</a></li>
                    <li><a href="#" class="text-white text-decoration-none">Iniciar Sesión</a></li>
                </ul>
            </div>
        </div>

        <!-- Línea inferior -->
        <div class="row mt-4 pt-3 border-top border-secondary">
            <div class="col-md-6">
                <p class="mb-0">&copy; 2025 Elite Barber Shop. Todos los derechos reservados.</p>
            </div>
            <div class="col-md-6 text-md-end">
                <a href="#" class="text-white text-decoration-none me-3">Términos y Condiciones</a>
                <a href="#" class="text-white text-decoration-none">Política de Privacidad</a>
            </div>
        </div>
    </div>
</footer>

<!-- Modal para editar el perfil -->
<div class="modal fade" id="editProfileModal" tabindex="-1" aria-labelledby="editProfileModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">

            <!-- Cabecera del modal -->
            <div class="modal-header">
                <h5 class="modal-title" id="editProfileModalLabel">Editar Perfil</h5>
                <!-- Botón de cierre -->
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <!-- Cuerpo del modal -->
            <div class="modal-body">
                <!-- Formulario para editar perfil -->
                <form id="editProfileForm" enctype="multipart/form-data">

                    <!-- Campo nombre -->
                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre</label>
                        <!-- Se muestra el nombre desde la sesión, o vacío si no existe -->
                        <input type="text" class="form-control" id="nombre" name="nombre"
                            value="<?php echo htmlspecialchars($_SESSION['nombre'] ?? ''); ?>"
                            placeholder="Tu nombre" onfocus="this.select()">
                    </div>

                    <!-- Campo email -->
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email"
                            value="<?php echo htmlspecialchars($_SESSION['email'] ?? ''); ?>"
                            placeholder="tu@email.com" onfocus="this.select()">
                    </div>

                    <!-- Campo teléfono -->
                    <div class="mb-3">
                        <label for="telefono" class="form-label">Teléfono</label>
                        <input type="text" class="form-control" id="telefono" name="telefono"
                            value="<?php echo htmlspecialchars($_SESSION['telefono'] ?? ''); ?>"
                            placeholder="Ej: 1234567890" onfocus="this.select()">
                    </div>

                    <!-- Campo nueva contraseña -->
                    <div class="mb-3">
                        <label for="password" class="form-label">Nueva Contraseña (dejar en blanco para no cambiar)</label>
                        <input type="password" class="form-control" id="password" name="password">
                    </div>

                    <!-- Confirmación de nueva contraseña -->
                    <div class="mb-3">
                        <label for="confirm_password" class="form-label">Confirmar Nueva Contraseña</label>
                        <input type="password" class="form-control" id="confirm_password" name="confirm_password">
                    </div>

                    <!-- Campo foto de perfil -->
                    <div class="mb-3">
                        <label for="foto_perfil" class="form-label">Foto de Perfil</label>
                        <!-- Solo acepta imágenes -->
                        <input type="file" class="form-control" id="foto_perfil" name="foto_perfil" accept="image/*">
                    </div>

                    <!-- Botón enviar -->
                    <button type="submit" class="btn btn-primary w-100">Guardar Cambios</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Script JS para manejar el envío del formulario -->
<script>
    // Cuando el formulario se envía
    document.getElementById('editProfileForm').addEventListener('submit', function(e) {
        e.preventDefault(); // Evita que la página se recargue

        // Crea un objeto con los datos del formulario (incluye archivos)
        const formData = new FormData(this);

        // Llamada al archivo PHP que actualiza el perfil
        fetch(window.location.origin + "/barberia/acciones/actualizar_perfil.php", {
                method: 'POST',
                credentials: 'include', // Incluye cookies de sesión
                body: formData
            })
            .then(response => response.json()) // Convierte la respuesta en JSON
            .then(data => {
                if (data.success) {
                    // Si todo salió bien
                    alert(data.message);

                    // Actualiza el saludo en el dashboard si existe el <h1>
                    if (document.querySelector('h1.mb-4')) {
                        document.querySelector('h1.mb-4').innerHTML = `Bienvenido, ${data.nombre} 👋`;
                    }

                    // Actualiza los valores del formulario en el modal
                    document.getElementById('nombre').value = data.nombre;
                    document.getElementById('email').value = data.email;
                    document.getElementById('telefono').value = data.telefono;

                    // Si se subió nueva foto, actualiza la imagen en la navbar
                    if (data.new_photo) {
                        let newPhoto = data.new_photo;
                        if (!newPhoto.startsWith('http')) {
                            newPhoto = window.location.origin + "/barberia/uploads/" + newPhoto;
                        }
                        document.getElementById('profile-pic-nav').src = newPhoto;
                    }

                    // Cierra el modal
                    var myModalEl = document.getElementById('editProfileModal');
                    var modal = bootstrap.Modal.getInstance(myModalEl);
                    modal.hide();

                } else {
                    // Si hubo error, muestra el mensaje que mandó PHP
                    alert(data.message);
                }
            })
            .catch(error => {
                // Si ocurre un error en la petición fetch
                console.error('Error:', error);
                alert('Ocurrió un error al intentar actualizar el perfil.');
            });
    });
</script>

<!-- Scripts de Bootstrap -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>