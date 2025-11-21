<?php
// Configuración segura de la sesión
ini_set('session.cookie_httponly', 1);
ini_set('session.use_strict_mode', 1);

session_start();

require 'conexion.php';  // crea $conexion con PDO y utf8

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'];
    $pass = $_POST['password'];

    // Consulta por usuario
    $stmt = $conexion->prepare("SELECT esAdmin, id_vendedor, nombre, contrasenia FROM vendedores WHERE usuario = ?");
    $stmt->execute([$nombre]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($pass, $user['contrasenia'])) {
        // Login exitoso
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id_vendedor'];
        $_SESSION['nombre'] = $user['nombre'];
        $_SESSION['esAdmin'] = $user['esAdmin'];
        $_SESSION['last_activity'] = time();

        header('Location: ../../vendedor.php');
        exit;
    } else {
        header('Location: ../../login.php?error=1');
        exit;
    }
}
