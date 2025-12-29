<?php
include '../includes/conexion.php';

header('Content-Type: application/json');

$response = ['success' => false, 'message' => ''];

// Get the POST data
$data = json_decode(file_get_contents('php://input'), true);

$barber_id = $data['barber_id'] ?? null;
$appointment_date = $data['appointment_date'] ?? null;
$appointment_time = $data['appointment_time'] ?? null;
$cliente_id = 1; // Assuming a logged-in client with ID 1 for now. You should get this from session or authentication.

if (!$barber_id || !$appointment_date || !$appointment_time) {
    $response['message'] = 'Todos los campos son obligatorios.';
    echo json_encode($response);
    exit();
}

try {
    // Check for existing appointment at the same time for the same barber
    $check_query = "SELECT COUNT(*) FROM citas WHERE id_barbero = :barber_id AND fecha_cita = :appointment_date AND hora_cita = :appointment_time";
    $check_stmt = $pdo->prepare($check_query);
    $check_stmt->execute([
        ':barber_id' => $barber_id,
        ':appointment_date' => $appointment_date,
        ':appointment_time' => $appointment_time
    ]);
    if ($check_stmt->fetchColumn() > 0) {
        $response['message'] = 'Este horario ya está reservado para el barbero seleccionado.';
        echo json_encode($response);
        exit();
    }

    // Insert the new appointment
    $insert_query = "INSERT INTO citas (id_cliente, id_barbero, fecha_cita, hora_cita, estado) VALUES (:id_cliente, :id_barbero, :fecha_cita, :hora_cita, 'pendiente')";
    $insert_stmt = $pdo->prepare($insert_query);
    $insert_stmt->execute([
        ':id_cliente' => $cliente_id,
        ':id_barbero' => $barber_id,
        ':fecha_cita' => $appointment_date,
        ':hora_cita' => $appointment_time
    ]);

    $response['success'] = true;
    $response['message'] = 'Cita reservada con éxito.';

} catch (PDOException $e) {
    $response['message'] = 'Error al reservar la cita: ' . $e->getMessage();
}

echo json_encode($response);
?>
