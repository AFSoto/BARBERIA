<?php
require_once("../config.php");
require_once (BASE_PATH . '/includes/conexion.php');
session_start();

$correo   = $_POST['correo'];
$password = $_POST['password'];

try {
    $sql = "SELECT id_usuario, nombre, rol, password FROM usuarios WHERE correo = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$correo]);
    $fila = $stmt->fetch();

    if ($fila) {
        if (password_verify($password, $fila['password'])) {
            $_SESSION['usuario'] = $fila['id_usuario'];
            $_SESSION['rol'] = $fila['rol'];
            $_SESSION['nombre'] = $fila['nombre'];
            $_SESSION['correo'] = $correo;

            $foto_perfil = null;
            if ($fila['rol'] === 'cliente') {
                $sql_foto = "SELECT foto_perfil FROM clientes WHERE id_usuario = ?";
                $stmt_foto = $pdo->prepare($sql_foto);
                $stmt_foto->execute([$fila['id_usuario']]);
                $fila_foto = $stmt_foto->fetch();
                if ($fila_foto) {
                    $foto_perfil = $fila_foto['foto_perfil'];
                }
            } elseif ($fila['rol'] === 'barbero') {
                $sql_foto = "SELECT foto_barbero FROM barberos WHERE id_usuario = ?";
                $stmt_foto = $pdo->prepare($sql_foto);
                $stmt_foto->execute([$fila['id_usuario']]);
                $fila_foto = $stmt_foto->fetch();
                if ($fila_foto) {
                    $foto_perfil = $fila_foto['foto_barbero'];
                }
            }
            $_SESSION['foto_perfil'] = $foto_perfil;

            switch ($fila['rol']) {
                case 'cliente':
                    header("Location: ../vistas/cliente/dashboard.php");
                    break;
                case 'barbero':
                    header("Location: ../vistas/barbero/dashboard.php");
                    break;
                case 'admin':
                    header("Location: ../vistas/adm/dashboar.php");
                    break;
            }
        } else {
            header("Location: ../index.php?error=credenciales");
        }
    } else {
        header("Location: ../index.php?error=credenciales");
    }
} catch (PDOException $e) {
    // Log the error for debugging purposes
    error_log("Error en validar_login.php: " . $e->getMessage());
    header("Location: ../index.php?error=db_error");
}
exit();