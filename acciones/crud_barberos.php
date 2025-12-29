<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start(); // Iniciar sesión al principio del script si no está activa
}
// Incluye el archivo de conexión a la base de datos
require_once __DIR__ . "/../includes/conexion.php";

// Función para obtener la lista de barberos
function getBarberos() {
    global $pdo; // Acceder a la conexión PDO global
    $stmt = $pdo->prepare("SELECT id_usuario AS id, nombre, correo AS email, telefono, CASE WHEN estado = 'activo' THEN 1 ELSE 0 END AS estado FROM usuarios WHERE rol = 'barbero'");
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Lógica para manejar acciones AJAX (add, edit, toggle_status)
if (isset($_REQUEST['action'])) {
    // No establecer header('Content-Type: application/json') aquí, ya que vamos a redirigir
    $action = $_REQUEST['action'];
    $message = '';
    $success = false;

    try {
        switch ($action) {
            case 'load_barberos':
                $response['success'] = true;
                $response['message'] = 'Barberos obtenidos correctamente.';
                $response['data'] = getBarberos(); // Usar la función para obtener los barberos
                break;
            case 'add':
                // Recupera los datos enviados por POST, usando el operador de fusión de null (??) para evitar errores si la clave no existe
                $nombre = $_POST['nombre'] ?? '';
                $correo = $_POST['email'] ?? ''; 
                $telefono = $_POST['telefono'] ?? '';
                $password = $_POST['password'] ?? '';
                $confirm_password = $_POST['confirm_password'] ?? '';

                // Validación básica de campos obligatorios
                if (empty($nombre) || empty($correo) || empty($password) || empty($confirm_password)) {
                    throw new Exception('Todos los campos obligatorios deben ser llenados.');
                }

                // Verifica que las contraseñas coincidan
                if ($password !== $confirm_password) {
                    throw new Exception('Las contraseñas no coinciden.');
                }

                // Verifica si el correo ya existe en la base de datos para evitar duplicados
                $stmt = $pdo->prepare("SELECT COUNT(*) FROM usuarios WHERE correo = :correo");
                $stmt->execute(['correo' => $correo]);
                if ($stmt->fetchColumn() > 0) {
                    throw new Exception('El correo electrónico ya está registrado.');
                }

                // Hashea la contraseña antes de almacenarla por seguridad
                $password_hash = password_hash($password, PASSWORD_DEFAULT);

                // Inserta los datos del nuevo barbero en la tabla 'usuarios' con el rol 'barbero'
                $stmt = $pdo->prepare("INSERT INTO usuarios (nombre, correo, telefono, password, rol) VALUES (:nombre, :correo, :telefono, :password, 'barbero')");
                $stmt->execute([
                    'nombre' => $nombre,
                    'correo' => $correo,
                    'telefono' => $telefono,
                    'password' => $password_hash
                ]);
                // Obtiene el ID del usuario recién insertado
                $id_usuario = $pdo->lastInsertId();

                // Inserta una entrada en la tabla 'barberos' vinculada al nuevo usuario, con una foto por defecto
                $stmt = $pdo->prepare("INSERT INTO barberos (id_usuario, foto_barbero) VALUES (:id_usuario, :foto_barbero)");
                // Los dos puntos (:) antes de los nombres de los campos son marcadores de posición con nombre (named placeholders).
                // Estos marcadores se utilizan en sentencias preparadas de PDO para asociar de forma segura los valores
                // a los campos correspondientes, evitando la inyección SQL.
                // Luego, en el método execute(), se proporciona un array asociativo donde la clave coincide con el marcador de posición (ej. ':id_usuario')
                // y el valor es la variable que contiene los datos (ej. $id_usuario).
                $stmt->execute([
                    'id_usuario' => $id_usuario,
                    'foto_barbero' => 'default.png' 
                ]);

                // Configura la respuesta como exitosa
                $success = true;
                $message = 'Barbero agregado exitosamente.';
                break;

            case 'edit':
                // Recupera los datos para la edición de un barbero
                $id_barbero = $_POST['id_barbero'] ?? ''; 
                $nombre = $_POST['nombre'] ?? '';
                $correo = $_POST['email'] ?? '';
                $telefono = $_POST['telefono'] ?? '';
                $password = $_POST['password'] ?? '';
                // Determina el estado (activo/inactivo) basado en el valor numérico recibido
                $estado_num = $_POST['estado'] ?? '1';
                $estado = ($estado_num == 1) ? 'activo' : 'inactivo';

                // Validación de campos obligatorios para la edición
                if (empty($id_barbero) || empty($nombre) || empty($correo)) {
                    throw new Exception('ID, nombre y correo son obligatorios para editar.');
                }

                // Construye la consulta SQL para actualizar los datos del usuario
                $sql_update_user = "UPDATE usuarios SET nombre = :nombre, correo = :correo, telefono = :telefono";
                $params_update_user = [
                    'nombre' => $nombre,
                    'correo' => $correo,
                    'telefono' => $telefono,
                    'id_usuario' => $id_barbero
                ];

                // Si se proporciona una nueva contraseña, la hashea y la añade a la consulta de actualización
                if (!empty($password)) {
                    $password_hash = password_hash($password, PASSWORD_DEFAULT);
                    $sql_update_user .= ", password = :password";
                    $params_update_user['password'] = $password_hash;
                }
                // Siempre actualiza el estado del barbero
                $sql_update_user .= ", estado = :estado";
                $params_update_user['estado'] = $estado;

                // Completa la consulta SQL con la cláusula WHERE
                $sql_update_user .= " WHERE id_usuario = :id_usuario";
                $stmt = $pdo->prepare($sql_update_user);
                // Ejecuta la consulta con los parámetros
                $stmt->execute($params_update_user);

                // Configura la respuesta como exitosa
                $success = true;
                $message = 'Barbero actualizado exitosamente.';
                break;

            case 'toggle_status':
                // Recupera el ID del barbero y el estado deseado
                $id_barbero = $_POST['id_barbero'] ?? '';
                $estado_num = $_POST['estado'] ?? '';
                // Convierte el estado numérico a 'activo' o 'inactivo'
                $estado = ($estado_num == 1) ? 'activo' : 'inactivo';

                // Validación de campos obligatorios para el cambio de estado
                if (empty($id_barbero) || !isset($_POST['estado'])) {
                    throw new Exception('ID del barbero y estado son obligatorios para cambiar el estado.');
                }

                // Actualiza el estado del barbero en la tabla 'usuarios'
                $stmt = $pdo->prepare("UPDATE usuarios SET estado = :estado WHERE id_usuario = :id_usuario");
                $stmt->execute([
                    'estado' => $estado,
                    'id_usuario' => $id_barbero
                ]);

                // Configura la respuesta como exitosa
                $success = true;
                $message = 'Estado del barbero actualizado exitosamente.';
                break;

            default:
                // Si la acción no es reconocida, configura un mensaje de error
                $message = 'Acción no válida.';
                break;
        }
    } catch (Exception $e) {
        // Captura cualquier excepción que ocurra y configura un mensaje de error
        $message = 'Error en la base de datos: ' . $e->getMessage();
    } finally {
        // Configura el mensaje de sesión y redirige
        $_SESSION['message'] = $message;
        $_SESSION['message_type'] = $success ? 'success' : 'danger';
        // Redirige de vuelta a la página de gestión de barberos
        header("Location: ../vistas/adm/gestionar_barberos.php");
        exit();
    }
}
?>
