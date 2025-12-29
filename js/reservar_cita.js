document.addEventListener('DOMContentLoaded', () => {
    const barberSelect = document.getElementById('barberSelect');
    const dateSelect = document.getElementById('dateSelect');
    const timeSelect = document.getElementById('timeSelect');
    const citaForm = document.getElementById('citaForm');

    // Function to fetch barbers
    async function fetchBarbers() {
        try {
            barberSelect.innerHTML = '<option value="">-- Seleccionar --</option>';
            const response = await fetch('../../acciones/get_barberos.php');
            const result = await response.json();
            if (result.success) {
                result.barbers.forEach(barber => {
                    const option = document.createElement('option');
                    option.value = barber.id_barbero;
                    option.textContent = barber.nombre;
                    barberSelect.appendChild(option);
                });
            } else {
                console.error('Error from backend:', result.message);
            }
        } catch (error) {
            console.error('Error fetching barbers:', error);
        }
    }

    // Function to fetch available dates
    async function fetchAvailableDates(barberId) {
        if (!barberId) {
            dateSelect.disabled = true;
            dateSelect.value = '';
            timeSelect.disabled = true;
            timeSelect.innerHTML = '<option value="">-- Seleccionar --</option>';
            return;
        }

        try {
            dateSelect.disabled = false;
            // This is a placeholder for a backend API call
            const response = await fetch(`../../acciones/get_disponibilidad.php?barber_id=${barberId}`);
            const result = await response.json();
            if (result.success) {
                dateSelect.innerHTML = '<option value="">-- Seleccionar --</option>';
                result.data.forEach(date => {
                    const option = document.createElement('option');
                    option.value = date;
                    option.textContent = date;
                    dateSelect.appendChild(option);
                });
            } else {
                console.error('Error from backend:', result.message);
            }

        } catch (error) {
            console.error('Error fetching available dates:', error);
        }
    }

    // Function to fetch available times
    async function fetchAvailableTimes(barberId, date) {
        if (!barberId || !date) {
            timeSelect.disabled = true;
            timeSelect.innerHTML = '<option value="">-- Seleccionar --</option>';
            return;
        }

        try {
            timeSelect.disabled = false;
            timeSelect.innerHTML = '<option value="">-- Seleccionar --</option>'; // Clear previous times
            // This is a placeholder for a backend API call
            const response = await fetch(`../../acciones/get_disponibilidad.php?barber_id=${barberId}&date=${date}`);
            const result = await response.json();
            if (result.success) {
                result.data.forEach(time => {
                    const option = document.createElement('option');
                    option.value = time;
                    option.textContent = time;
                    timeSelect.appendChild(option);
                });
            } else {
                console.error('Error from backend:', result.message);
            }
            // For testing purposes, add some dummy times
            // ['09:00', '10:00', '11:00', '14:00', '15:00', '16:00'].forEach(time => {
            //     const option = document.createElement('option');
            //     option.value = time;
            //     option.textContent = time;
            //     timeSelect.appendChild(option);
            // });

        } catch (error) {
            console.error('Error fetching available times:', error);
        }
    }

    // Event Listeners
    barberSelect.addEventListener('change', () => {
        const barberId = barberSelect.value;
        fetchAvailableDates(barberId);
    });

    dateSelect.addEventListener('change', () => {
        const barberId = barberSelect.value;
        const date = dateSelect.value;
        fetchAvailableTimes(barberId, date);
    });

    citaForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const barberId = barberSelect.value;
        const appointmentDate = dateSelect.value;
        const appointmentTime = timeSelect.value;

        if (!barberId || !appointmentDate || !appointmentTime) {
            alert('Por favor, selecciona un barbero, una fecha y una hora.');
            return;
        }

        try {
            // This is where you would send the data to the backend to book the appointment
            console.log('Booking appointment:', { barberId, appointmentDate, appointmentTime });
            const response = await fetch('../../acciones/crear_cita.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ barber_id: barberId, appointment_date: appointmentDate, appointment_time: appointmentTime }),
            });
            const result = await response.json();
            if (result.success) {
                alert('Cita reservada con éxito!');
                citaForm.reset();
                dateSelect.disabled = true;
                timeSelect.disabled = true;
            } else {
                alert('Error al reservar la cita: ' + result.message);
            }
            // alert('Cita simulada reservada con éxito!'); // For testing
            // citaForm.reset();
            // dateSelect.disabled = true;
            // timeSelect.disabled = true;

        } catch (error) {
            console.error('Error booking appointment:', error);
            alert('Ocurrió un error al intentar reservar la cita.');
        }
    });

    // Initial load
    fetchBarbers();
});
