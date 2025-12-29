<?php


function validarSesion($rol) {
    if (!isset($_SESSION['usuario'])) {
        header("Location: ../index.php?error=sesion");
        exit();
    }

    if ($_SESSION['rol'] !== $rol) {
        header("Location: ../index.php?error=permiso");
        exit();
    }
}