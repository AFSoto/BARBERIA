<?php
include '../includes/conexion.php';

header('Content-Type: application/json');

$response = ['success' => false, 'data' => []];

$barber_id = $_GET['barber_id'] ?? null;
$date = $_GET['date'] ?? null;

if (!$barber_id) {
    $response['message'] = 'Barber ID is required.';
    echo json_encode($response);
    exit();
}

try {
    if ($date) {
        // Logic to fetch available times for a specific barber and date
        // This is a placeholder. In a real app, you would query your database
        // to find available time slots for the given barber and date.
        $availableTimes = ['09:00', '10:00', '11:00', '14:00', '15:00', '16:00'];
        $response['success'] = true;
        $response['data'] = $availableTimes;
    } else {
        // Logic to fetch available dates for a specific barber
        // This is a placeholder. In a real app, you would query your database
        // to find available dates for the given barber.
        $availableDates = [];
        $today = new DateTime();
        for ($i = 0; $i < 7; $i++) {
            $availableDates[] = $today->format('Y-m-d');
            $today->modify('+1 day');
        }
        $response['success'] = true;
        $response['data'] = $availableDates;
    }
} catch (PDOException $e) {
    $response['message'] = 'Error fetching availability: ' . $e->getMessage();
}

echo json_encode($response);
?>




