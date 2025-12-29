<?php
// logout.php

// Iniciar la sesión
session_start();

// Destruir todas las variables de sesión
$_SESSION = [];

// Destruir la sesión completamente
session_destroy();

// Redirigir al login (index.php)
header("Location: index.php?msg=logout");
exit;
?>