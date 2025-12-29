<?php
include '../../includes/header.php';
include '../../includes/navbar.php';
?>

<div class="container mt-5">
    <h2 class="mb-4">Reservar Cita</h2>
    <div class="appointment-form-container">
        <form id="citaForm">
            <div class="form-group">
                <label for="barberSelect">Seleccionar Barbero:</label>
                <select class="form-control" id="barberSelect" name="barber_id">
                    <option value="">-- Seleccionar --</option>
                    <!-- Barbers will be loaded here dynamically via PHP or JavaScript -->
                    <option value="1">Barbero 1</option>
                    <option value="2">Barbero 2</option>
                </select>
            </div>

            <div class="form-group">
                <label for="dateSelect">Seleccionar Fecha:</label>
                <input type="date" class="form-control" id="dateSelect" name="appointment_date" disabled>
                <!-- Available dates will be loaded here dynamically via JavaScript -->
            </div>

            <div class="form-group">
                <label for="timeSelect">Seleccionar Hora:</label>
                <select class="form-control" id="timeSelect" name="appointment_time" disabled>
                    <option value="">-- Seleccionar --</option>
                    <!-- Available times will be loaded here dynamically via JavaScript -->
                </select>
            </div>

            <button type="submit" class="btn btn-primary mt-3">Reservar Cita</button>
        </form>
    </div>
</div>

<script src="../../js/reservar_cita.js"></script>

<?php
include '../../includes/footer.php';
?>
