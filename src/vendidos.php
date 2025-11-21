<?php
session_start();

$timeout = 10 * 60;

// Chequeo de login
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
// Chequeo de timeout
if (time() - $_SESSION['last_activity'] > $timeout) {
    session_unset();
    session_destroy();
    header('Location: login.php');
    exit;
}

// Actualiza actividad
$_SESSION['last_activity'] = time();

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis Boletos Vendidos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/js/lib/bootstrap-5.0.2-dist/bootstrap-icons-1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/css/vendidos.css">
</head>
<body class="bg-light">
    <div class="boton-admin">
        <a href="vendedor.php"><button>Pestaña Vendedor</button></a>
    </div>
    <div class="container">
        
        <div class="card shadow-lg mb-4">
            <div class="card-body">
                <h3 class="card-title text-center mb-4">Buscar Boletos Vendidos</h3>
                <form id="submitMisBoletosVendidos" class="row g-3 justify-content-center">
                    <div class="col-md-4">
                        <input type="date" name="fechaBoletosVendidos" id="fechaBoletosVendidos" class="form-control">
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-success w-100">
                            <i class="bi bi-search"></i> Buscar
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div id="misBoletosVendidos">
            <div class="card shadow-lg">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="bi bi-ticket-perforated"></i> Boletos Vendidos</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-success text-dark">
                                <tr>
                                    <th>Vendedor</th>
                                    <th>Teléfono Vendedor</th>
                                    <th>Boleto</th>
                                    <th>Cliente</th>
                                    <th>Teléfono Cliente</th>
                                    <th>Fecha Venta</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <script src="assets/js/controllers/vendidos.js"></script>
</body>
</html>