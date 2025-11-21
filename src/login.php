<?php
session_start();

if (isset($_SESSION['user_id'])) {
    header('Location: vendedor.php');
    exit;
}
$error = isset($_GET['error']) ? $_GET['error'] : null;

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="assets/css/login.css">
</head>

<body>
    <div class="form-container">
        <h1>Iniciar Sesión</h1>
        <form id="login" action="assets/models/auth.php" method="POST">
            <label for="nombre">Usuario:</label>
            <input type="text" id="nombre" name="nombre" required>

            <label for="password">Contraseña:</label>
            <input type="password" id="password" name="password" required>

            <button type="submit">Ingresar</button>
        </form>
    </div>


    <?php if ($error): ?>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            Swal.fire({
                position: "center",
                icon: "error",
                title: "Usuario o contraseña incorrectos",
                text: "Por favor, verifica tus credenciales.",
                didOpen: () => {
                    document.body.style.overflow = "auto"; // Restaurar el scroll
                },
                didClose: () => {
                    document.body.style.overflow = "auto"; // Asegurar que el scroll vuelva a la normalidad
                },
                showConfirmButton: false,
                timer: 2500,
            });
        </script>
    <?php endif; ?>
</body>

</html>