<?php
// Definición de las credenciales de la base de datos
$host = "localhost"; // La dirección del servidor de la base de datos.
$user = "root";     // El nombre de usuario para acceder a la base de datos.
$pass = "1234567";         // La contraseña para el usuario de la base de datos (vacía en este caso).
$db   = "barberia"; // El nombre de la base de datos a la que nos queremos conectar.
$port = 3307;  
// Bloque try-catch para manejar errores de conexión a la base de datos.
try {
    // Crear una nueva instancia de PDO (PHP Data Objects) para conectarse a la base de datos.
    // PDO es una interfaz ligera y consistente para acceder a bases de datos en PHP.
    // Se especifica el tipo de base de datos (mysql), el host, el nombre de la base de datos (dbname) y el charset.
    $pdo = new PDO("mysql:host={$host};port={$port};dbname={$db};charset=utf8", $user, $pass);
    
    // Establecer el modo de error de PDO a EXCEPTION.
    // Esto significa que PDO lanzará excepciones (errores) si ocurre algún problema con las consultas SQL,
    // lo que facilita la detección y el manejo de errores.
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Establecer el modo de fetch predeterminado a asociativo.
    // Esto significa que cuando recuperes resultados de la base de datos, se devolverán como arrays asociativos,
    // donde las claves son los nombres de las columnas de la tabla.
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // Si ocurre un error durante la conexión (por ejemplo, credenciales incorrectas o base de datos no encontrada),
    // se captura la excepción PDOException y se termina la ejecución del script, mostrando un mensaje de error.
    die("Error de conexión a la base de datos: " . $e->getMessage());
}

// Ya no necesitamos la variable $conexion antigua, ya que estamos usando PDO.
// Si en algún otro archivo se hacía referencia a $conexion, deberá ser cambiado a $pdo.
?>