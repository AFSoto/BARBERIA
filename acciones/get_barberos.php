<?php
include '../includes/conexion.php';

header('Content-Type: application/json');

$response = ['success' => false, 'barbers' => []];

try {
    $query = "SELECT b.id_barbero, u.nombre FROM barberos b JOIN usuarios u ON b.id_usuario = u.id_usuario WHERE b.estado = 1"; // Assuming 'estado = 1' means active barbers
    $stmt = $pdo->query($query);
    $barberos = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $response['success'] = true;
    $response['barbers'] = $barberos;

} catch (PDOException $e) {
    $response['message'] = 'Error fetching barbers: ' . $e->getMessage();
}

echo json_encode($response);
?>
