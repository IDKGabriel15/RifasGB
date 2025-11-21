<?php
// Configuración de la conexión a la base de datos en el host
$host = "localhost";
$base_datos = "basededatos";
$usuario = "usuario";

try {
    $conexion = new PDO("mysql:host=$host;dbname=$base_datos;charset=utf8", $usuario, $contrasena);
    // Configura el modo de error de PDO a excepción
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conexion->exec("SET time_zone = '-07:00'");
} catch (PDOException $e) {
    echo "Conexión fallida: " . $e->getMessage();
}
    
?>