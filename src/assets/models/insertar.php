<?php
header("Content-Type: application/json"); // Importante

// Configuración segura de la sesión
ini_set('session.cookie_httponly', 1);
ini_set('session.use_strict_mode', 1);
session_start();

require 'conexion.php'; 

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Validar y capturar datos
    $required = ['nombre', 'apellido_pat', 'apellido_mat', 'telefono', 'correo', 'usuario', 'password', 'admin'];
    foreach ($required as $field) {
        if (!isset($_POST[$field]) || ($field !== 'admin' && empty($_POST[$field]))) {
            echo json_encode(['success' => false, 'message' => "Falta el campo: $field"]);
            exit;
        }
    }

    $nombre = $_POST['nombre'];
    $apellido_pat = $_POST['apellido_pat'];
    $apellido_mat = $_POST['apellido_mat'];
    $telefono = $_POST['telefono'];
    $correo = $_POST['correo'];
    $usuario = $_POST['usuario'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $admin = $_POST['admin'];

    try {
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

        echo json_encode(['success' => true, 'message' => 'Vendedor creado exitosamente.']);
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Error al insertar: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Método no permitido.']);
}
?>
