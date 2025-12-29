<?php
require_once "../includes/conexion.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombre   = trim($_POST["nombre"]);
    $correo   = trim($_POST["correo"]);
    $telefono = trim($_POST["telefono"]);
    $password = trim($_POST["password"]);
    $rol      = $_POST["rol"] ?? "cliente"; // por defecto cliente

    // Validar que no falten datos
    if (empty($nombre) || empty($correo) || empty($telefono) || empty($password)) {
        header("Location: ../registro.php?msg=error&tipo=faltan_datos");
        exit;
    }

    // Encriptar contraseña
    $passwordHash = password_hash($password, PASSWORD_BCRYPT);

    try {
        // Insertar en la tabla usuarios
        $sql_usuario = "INSERT INTO usuarios (nombre, correo, telefono, password, rol) 
                        VALUES (?, ?, ?, ?, ?)";
        $stmt_usuario = $pdo->prepare($sql_usuario);
        $stmt_usuario->bindParam(1, $nombre);
        $stmt_usuario->bindParam(2, $correo);
        $stmt_usuario->bindParam(3, $telefono);
        $stmt_usuario->bindParam(4, $passwordHash);
        $stmt_usuario->bindParam(5, $rol);

        if ($stmt_usuario->execute()) {
            $id_usuario = $pdo->lastInsertId(); // Obtener el ID del usuario recién insertado
            
            // Si es cliente, insertar en la tabla clientes con foto de perfil por defecto
            if ($rol === 'cliente') {
                $foto_perfil_default = '/barberia/uploads/clientes/default.png'; 
                $sql_cliente = "INSERT INTO clientes (id_usuario, foto_perfil) VALUES (?, ?)";
                $stmt_cliente = $pdo->prepare($sql_cliente);
                $stmt_cliente->bindParam(1, $id_usuario);
                $stmt_cliente->bindParam(2, $foto_perfil_default);
                
                if (!$stmt_cliente->execute()) {
                    // Si falla la inserción en clientes, puedes decidir qué hacer, por ahora redirijo a error.
                    header("Location: ../registro.php?msg=error&tipo=db_cliente");
                    $stmt_cliente->closeCursor(); // Cierra el cursor de la sentencia preparada
                    $stmt_usuario->closeCursor(); // Cierra el cursor de la sentencia preparada
                    // No es necesario cerrar $pdo, ya que PHP lo gestiona automáticamente.
                    exit;
                }
                $stmt_cliente->closeCursor(); // Cierra el cursor de la sentencia preparada
            }

            header("Location: ../index.php?msg=success");
        } else {
            header("Location: ../registro.php?msg=error&tipo=db_usuario");
        }

        $stmt_usuario->closeCursor(); // Cierra el cursor de la sentencia preparada
        // No es necesario cerrar $pdo, ya que PHP lo gestiona automáticamente.
    } catch (Exception $e) {
        header("Location: ../registro.php?msg=error&tipo=exception&details=" . urlencode($e->getMessage()));
        exit;
    }
} else {
    header("Location: ../registro.php");
    exit;
}