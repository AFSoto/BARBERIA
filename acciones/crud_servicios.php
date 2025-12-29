<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start(); // Iniciar sesión al principio del script si no está activa
}
require_once __DIR__ . "/../includes/conexion.php";

// Directorio para guardar las fotos de servicios
$upload_dir = __DIR__ . "/../uploads/servicios/";
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

// Función para obtener la lista de servicios
function getServicios() {
    global $pdo; // Acceder a la conexión PDO global
    $stmt = $pdo->prepare("SELECT id_servicio AS id, nombre AS nombre, precio, duracion AS duracion, foto_servicio AS foto, CASE WHEN estado = 'activo' THEN 1 ELSE 0 END AS estado FROM servicios");
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Lógica para manejar acciones AJAX (add, edit, toggle_status)
if (isset($_REQUEST['action'])) {
    $action = $_REQUEST['action'];
    $message = '';
    $success = false;

    try {
        switch ($action) {
            case 'load_servicios':
                $response['success'] = true;
                $response['message'] = 'Servicios obtenidos correctamente.';
                $response['data'] = getServicios();
                header('Content-Type: application/json'); // Enviar como JSON solo para esta acción
                echo json_encode($response);
                exit();
            case 'add':
                $nombre = $_POST['nombre'] ?? '';
                $precio = $_POST['precio'] ?? '';
                $duracion = $_POST['duracion'] ?? '';
                $foto_servicio = 'default.png'; // Nombre de foto por defecto

                if (empty($nombre) || empty($precio) || empty($duracion)) {
                    throw new Exception('Todos los campos obligatorios (nombre, precio, duración) deben ser llenados.');
                }
                
                // Validación del precio
                if (!is_numeric($precio) || $precio < 0) {
                    throw new Exception('El precio debe ser un número válido y no negativo.');
                }

                // Validación de la duración
                if (!is_numeric($duracion) || $duracion <= 0) {
                    throw new Exception('La duración debe ser un número entero positivo.');
                }

                // Manejo de la subida de la foto
                if (isset($_FILES['foto']['name']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
                    $file_name = $_FILES['foto']['name'];
                    $file_tmp = $_FILES['foto']['tmp_name'];
                    $file_size = $_FILES['foto']['size'];
                    $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

                    $allowed_extensions = ['jpeg', 'jpg', 'png', 'gif'];
                    if (!in_array($file_ext, $allowed_extensions)) {
                        throw new Exception('Solo se permiten archivos JPG, JPEG, PNG y GIF.');
                    }
                    if ($file_size > 5 * 1024 * 1024) { // 5MB
                        throw new Exception('El archivo de imagen es demasiado grande. Máximo 5MB.');
                    }

                    $new_file_name = uniqid() . '.' . $file_ext;
                    $destination = $upload_dir . $new_file_name;

                    if (move_uploaded_file($file_tmp, $destination)) {
                        $foto_servicio = $new_file_name;
                    } else {
                        throw new Exception('Error al subir la imagen.');
                    }
                }

                $stmt = $pdo->prepare("INSERT INTO servicios (nombre, precio, duracion, foto_servicio, estado) VALUES (:nombre, :precio, :duracion, :foto, 'activo')");
                $stmt->execute([
                    'nombre' => $nombre,
                    'precio' => $precio,
                    'duracion' => $duracion,
                    'foto' => $foto_servicio
                ]);

                $success = true;
                $message = 'Servicio agregado exitosamente.';
                break;

            case 'edit':
                $id_servicio = $_POST['id_servicio'] ?? '';
                $nombre = $_POST['nombre'] ?? '';
                $precio = $_POST['precio'] ?? '';
                $duracion = $_POST['duracion'] ?? '';
                $estado_num = $_POST['estado'] ?? '1';
                $estado = ($estado_num == 1) ? 'activo' : 'inactivo';
                $current_foto = $_POST['current_foto'] ?? 'default.png'; // Foto actual para posible eliminación

                if (empty($id_servicio) || empty($nombre) || empty($precio) || empty($duracion)) {
                    throw new Exception('ID, nombre, precio y duración son obligatorios para editar.');
                }
                
                // Validación del precio
                if (!is_numeric($precio) || $precio < 0) {
                    throw new Exception('El precio debe ser un número válido y no negativo.');
                }

                // Validación de la duración
                if (!is_numeric($duracion) || $duracion <= 0) {
                    throw new Exception('La duración debe ser un número entero positivo.');
                }

                $sql_update_service = "UPDATE servicios SET nombre = :nombre, precio = :precio, duracion = :duracion, estado = :estado";
                $params_update_service = [
                    'nombre' => $nombre,
                    'precio' => $precio,
                    'duracion' => $duracion,
                    'estado' => $estado,
                    'id_servicio' => $id_servicio
                ];

                // Manejo de la subida de una nueva foto
                if (isset($_FILES['foto']['name']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
                    $file_name = $_FILES['foto']['name'];
                    $file_tmp = $_FILES['foto']['tmp_name'];
                    $file_size = $_FILES['foto']['size'];
                    $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

                    $allowed_extensions = ['jpeg', 'jpg', 'png', 'gif'];
                    if (!in_array($file_ext, $allowed_extensions)) {
                        throw new Exception('Solo se permiten archivos JPG, JPEG, PNG y GIF.');
                    }
                    if ($file_size > 5 * 1024 * 1024) { // 5MB
                        throw new Exception('El archivo de imagen es demasiado grande. Máximo 5MB.');
                    }

                    $new_file_name = uniqid() . '.' . $file_ext;
                    $destination = $upload_dir . $new_file_name;

                    if (move_uploaded_file($file_tmp, $destination)) {
                        $sql_update_service .= ", foto_servicio = :foto";
                        $params_update_service['foto'] = $new_file_name;

                        // Eliminar la foto anterior si no es la por defecto
                        if ($current_foto !== 'default.png' && file_exists($upload_dir . $current_foto)) {
                            unlink($upload_dir . $current_foto);
                        }
                    } else {
                        throw new Exception('Error al subir la nueva imagen.');
                    }
                }

                $sql_update_service .= " WHERE id_servicio = :id_servicio";
                $stmt = $pdo->prepare($sql_update_service);
                $stmt->execute($params_update_service);

                $success = true;
                $message = 'Servicio actualizado exitosamente.';
                break;

            case 'toggle_status':
                $id_servicio = $_POST['id_servicio'] ?? '';
                $estado_num = $_POST['estado'] ?? '';
                $estado = ($estado_num == 1) ? 'activo' : 'inactivo';

                if (empty($id_servicio) || !isset($_POST['estado'])) {
                    throw new Exception('ID del servicio y estado son obligatorios para cambiar el estado.');
                }

                $stmt = $pdo->prepare("UPDATE servicios SET estado = :estado WHERE id_servicio = :id_servicio");
                $stmt->execute([
                    'estado' => $estado,
                    'id_servicio' => $id_servicio
                ]);

                $success = true;
                $message = 'Estado del servicio actualizado exitosamente.';
                break;

            default:
                $message = 'Acción no válida.';
                break;
        }
    } catch (Exception $e) {
        $message = 'Error en la operación: ' . $e->getMessage();
    } finally {
        $_SESSION['message'] = $message;
        $_SESSION['message_type'] = $success ? 'success' : 'danger';
        header("Location: ../vistas/adm/gestionar_servicios.php");
        exit();
    }
}
?>
