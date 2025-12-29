<?php
error_log("actualizar_perfil.php: Script iniciado.");

// Se asegura de configurar las cookies de sesión correctamente para el path /barberia
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(0, '/barberia/');
    session_start();
} else {
    session_start();
}

require_once "../includes/conexion.php";
require_once "../includes/funciones.php";

header('Content-Type: application/json');

$response = ['success' => false, 'message' => 'Error desconocido.'];

if (!isset($_SESSION['id_usuario']) || !isset($_SESSION['rol'])) {
    error_log("actualizar_perfil.php: Acceso denegado. Sesión no iniciada o rol no definido.");
    $response['message'] = 'Acceso denegado.';
    echo json_encode($response);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    error_log("actualizar_perfil.php: Solicitud POST recibida.");
    error_log("actualizar_perfil.php: POST data: " . print_r($_POST, true));
    error_log("actualizar_perfil.php: FILES data: " . print_r($_FILES, true));
    
    // Procesar datos del formulario
    $id_usuario = $_SESSION['id_usuario'];
    $rol_usuario = $_SESSION['rol'];

    $nombre = trim($_POST['nombre'] ?? '');
    if (empty($nombre)) {
        $nombre = $_SESSION['nombre'] ?? '';
    }

    $email = trim($_POST['email'] ?? '');
    if (empty($email)) {
        $email = $_SESSION['email'] ?? '';
    }

    $telefono = trim($_POST['telefono'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // Validaciones
    // Se permite actualizar de forma parcial; se validan solo los datos proporcionados.
    if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        error_log("actualizar_perfil.php: Validación fallida - Formato de email inválido.");
        $response['message'] = 'Formato de email inválido.';
        echo json_encode($response);
        exit;
    }

    // Comprobar si el email ya existe para otro usuario
    try {
        $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE email = :email AND id != :id_usuario");
        $stmt->execute(['email' => $email, 'id_usuario' => $id_usuario]);
        if ($stmt->fetch()) {
            error_log("actualizar_perfil.php: Validación fallida - El email ya está registrado.");
            $response['message'] = 'El email ya está registrado por otro usuario.';
            echo json_encode($response);
            exit;
        }
    } catch (PDOException $e) {
        error_log("actualizar_perfil.php: Error al comprobar email existente: " . $e->getMessage());
        $response['message'] = 'Error interno al verificar email.';
        echo json_encode($response);
        exit;
    }

    // --- Bloque modificado para actualización parcial ---
    // Se permite actualizar solo los campos que el usuario envía en el formulario
    $updates = [];
    $params = ['id_usuario' => $id_usuario];

    if (!empty($nombre)) {
        $updates[] = "nombre = :nombre";
        $params['nombre'] = $nombre;
    }

    if (!empty($email)) {
        // Validar formato del email
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            error_log("actualizar_perfil.php: Validación fallida - Formato de email inválido.");
            $response['message'] = 'Formato de email inválido.';
            echo json_encode($response);
            exit;
        }
        // Verificar si el email ya existe para otro usuario
        try {
            $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE email = :email AND id != :id_usuario");
            $stmt->execute(['email' => $email, 'id_usuario' => $id_usuario]);
            if ($stmt->fetch()) {
                error_log("actualizar_perfil.php: Validación fallida - El email ya está registrado.");
                $response['message'] = 'El email ya está registrado por otro usuario.';
                echo json_encode($response);
                exit;
            }
        } catch (PDOException $e) {
            error_log("actualizar_perfil.php: Error al comprobar email existente: " . $e->getMessage());
            $response['message'] = 'Error interno al verificar email.';
            echo json_encode($response);
            exit;
        }
        $updates[] = "email = :email";
        $params['email'] = $email;
    }

    if (isset($_POST['telefono']) && $_POST['telefono'] !== '') {
        $updates[] = "telefono = :telefono";
        $params['telefono'] = $telefono;
    }

    if (empty($updates)) {
        error_log("actualizar_perfil.php: No hay datos para actualizar.");
        $response['message'] = 'No hay datos para actualizar.';
        echo json_encode($response);
        exit;
    }
    // --- Fin del bloque modificado ---

    // Actualizar contraseña si se proporciona
    if (!empty($password)) {
        if ($password !== $confirm_password) {
            error_log("actualizar_perfil.php: Validación fallida - Las contraseñas no coinciden.");
            $response['message'] = 'Las contraseñas no coinciden.';
            echo json_encode($response);
            exit;
        }
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $updates[] = "password = :password";
        $params['password'] = $hashed_password;
    }

    // Manejo de la foto de perfil
    if (isset($_FILES['foto_perfil']) && $_FILES['foto_perfil']['error'] === UPLOAD_ERR_OK) {
        error_log("actualizar_perfil.php: Procesando subida de foto de perfil.");
        $upload_dir_base = '../uploads/';
        $role_subdir = '';
        switch ($rol_usuario) {
            case 'cliente': $role_subdir = 'clientes/'; break;
            case 'barbero': $role_subdir = 'barberos/'; break;
            case 'admin': $role_subdir = 'admin/'; break;
            default:
                error_log("actualizar_perfil.php: Rol de usuario desconocido para subir la foto: " . $rol_usuario);
                $response['message'] = 'Rol de usuario desconocido para subir la foto.';
                echo json_encode($response);
                exit;
        }
        $upload_dir = $upload_dir_base . $role_subdir;

        $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
        $max_size = 5 * 1024 * 1024; // 5 MB

        $file_name = $_FILES['foto_perfil']['name'];
        $file_tmp = $_FILES['foto_perfil']['tmp_name'];
        $file_size = $_FILES['foto_perfil']['size'];
        $file_type = $_FILES['foto_perfil']['type'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        if (!in_array($file_type, $allowed_types)) {
            error_log("actualizar_perfil.php: Tipo de archivo no permitido: " . $file_type);
            $response['message'] = 'Tipo de archivo no permitido. Solo JPG, PNG, GIF.';
            echo json_encode($response);
            exit;
        }

        if ($file_size > $max_size) {
            error_log("actualizar_perfil.php: Imagen demasiado grande: " . $file_size . " bytes.");
            $response['message'] = 'La imagen es demasiado grande. Máximo 5 MB.';
            echo json_encode($response);
            exit;
        }

        $new_file_name = $id_usuario . '_' . uniqid() . '.' . $file_ext;
        $target_file = $upload_dir . $new_file_name;

        if (move_uploaded_file($file_tmp, $target_file)) {
            error_log("actualizar_perfil.php: Archivo subido exitosamente a " . $target_file);
            // Eliminar foto antigua si no es la por defecto
            $stmt = $pdo->prepare("SELECT foto_perfil FROM usuarios WHERE id = :id_usuario");
            $stmt->execute(['id_usuario' => $id_usuario]);
            $old_photo = $stmt->fetchColumn();

            if ($old_photo && $old_photo !== 'default_profile.png' && file_exists($upload_dir . $old_photo)) {
                unlink($upload_dir . $old_photo);
                error_log("actualizar_perfil.php: Foto antigua eliminada: " . $upload_dir . $old_photo);
            }

            $updates[] = "foto_perfil = :foto_perfil";
            $params['foto_perfil'] = $new_file_name;
        } else {
            error_log("actualizar_perfil.php: Error al mover el archivo subido.");
            $response['message'] = 'Error al subir la imagen.';
            echo json_encode($response);
            exit;
        }
    }

    if (!empty($updates)) {
        error_log("actualizar_perfil.php: Realizando actualización en la base de datos.");
        $sql = "UPDATE usuarios SET " . implode(", ", $updates) . " WHERE id = :id_usuario";
        $stmt = $pdo->prepare($sql);

        try {
            $stmt->execute($params);

            // Actualizar la sesión con los nuevos datos
            $_SESSION['nombre'] = $nombre;
            $_SESSION['email'] = $email;
            $_SESSION['telefono'] = $telefono;
            if (isset($params['foto_perfil'])) {
                $_SESSION['foto_perfil'] = $params['foto_perfil'];
            }

            $response['success'] = true;
            $response['message'] = 'Perfil actualizado correctamente.';
            $response['nombre'] = $nombre; // Add updated nombre to response
            $response['email'] = $email;   // Add updated email to response
            $response['telefono'] = $telefono; // Add updated telefono to response
            if (isset($params['foto_perfil'])) {
                $_SESSION['foto_perfil'] = $params['foto_perfil'];
                $response['new_photo'] = $upload_dir_base . $role_subdir . $params['foto_perfil'];
            }
            error_log("actualizar_perfil.php: Perfil actualizado exitosamente. Respuesta: " . json_encode($response));
        } catch (PDOException $e) {
            error_log("actualizar_perfil.php: Excepción PDO al actualizar perfil: " . $e->getMessage());
            $response['message'] = 'Error al actualizar el perfil en la base de datos.';
        }
    } else {
        error_log("actualizar_perfil.php: No hay datos para actualizar.");
        $response['message'] = 'No hay datos para actualizar.';
    }
} else {
    error_log("actualizar_perfil.php: Método de solicitud no permitido: " . $_SERVER['REQUEST_METHOD']);
    $response['message'] = 'Método de solicitud no permitido.';
}

error_log("actualizar_perfil.php: Script finalizado. Respondiendo con: " . json_encode($response));
echo json_encode($response);
?>
