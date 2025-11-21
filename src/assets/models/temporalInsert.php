<?php

require 'conexion.php';

$nombre = "Juan";
$apellido_pat = "marquez";
$apellido_mat = "perez";
$telefono = "6647688631";
$correo = "juan@gmail.com";
$usuario = "juan";
$password = password_hash("juan", PASSWORD_BCRYPT);
$admin = 0;

$stmt = $conexion->prepare("
    INSERT INTO vendedores (nombre, apellido_paterno, apellido_materno, telefono, correo, usuario, contrasenia, esAdmin) 
    VALUES (:nombre, :apellido_pat, :apellido_mat, :telefono, :correo, :usuario, :contrasenia, :admin)
");

$stmt->execute([
    ':nombre' => $nombre,
    ':apellido_pat' => $apellido_pat,
    ':apellido_mat' => $apellido_mat,
    ':telefono' => $telefono,
    ':correo' => $correo,
    ':usuario' => $usuario,
    ':contrasenia' => $password,
    ':admin' => $admin
]);
?>