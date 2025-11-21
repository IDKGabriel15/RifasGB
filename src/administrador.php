<?php
session_start();

$timeout = 10 * 60;

// Chequeo de login
if (!isset($_SESSION['user_id']) || !$_SESSION['esAdmin']) {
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
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/administrador.css">
    <link rel="stylesheet" href="assets/js/lib/bootstrap-5.0.2-dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets\js\lib\bootstrap-5.0.2-dist\bootstrap-icons-1.11.3\font\bootstrap-icons.css">
    <link rel="stylesheet" href="assets/js/lib/AdminLTE-3.2.0/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="assets/js/lib/AdminLTE-3.2.0/plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="assets/js/lib/AdminLTE-3.2.0/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="assets/js/lib/AdminLTE-3.2.0/plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
    <link rel="stylesheet" href="assets/js/lib/AdminLTE-3.2.0/plugins/datatables-buttons/css/buttons.bootstrap4.min.css">

    <title>Administrador</title>
</head>

<body>
    <div class="boton-admin">
        <a href="vendedor.php"><button>Pestaña Vendedor</button></a>
    </div>
    <div class="container-fluid">
        <!--Ventas-->
        <div class="card card-danger w-100">
            <div class="card-header">
                <h3 class="card-title">Ventas</h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="card-refresh">
                        <i class="fas fa-sync-alt"></i>
                    </button>
                    <button type="button" class="btn btn-tool" data-card-widget="maximize">
                        <i class="fas fa-expand"></i>
                    </button>
                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                        <i class="fas fa-minus"></i>
                    </button>
                    <button type="button" class="btn btn-tool" data-card-widget="remove">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="tabla-vw_ventas_detalle" class="table table-bordered table-striped">
                        <thead id="head-vw_ventas_detalle">

                        </thead>
                        <tbody id="body-vw_ventas_detalle">

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <!--Boletos-->
        <div class="card card-info w-100">
            <div class="card-header">
                <h3 class="card-title">Boletos</h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="card-refresh">
                        <i class="fas fa-sync-alt"></i>
                    </button>
                    <button type="button" class="btn btn-tool" data-card-widget="maximize">
                        <i class="fas fa-expand"></i>
                    </button>
                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                        <i class="fas fa-minus"></i>
                    </button>
                    <button type="button" class="btn btn-tool" data-card-widget="remove">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="tabla-boletos" class="table table-bordered table-striped">
                        <thead id="head-boletos">

                        </thead>
                        <tbody id="body-boletos">

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <!--Vendedores-->
        <div class="card card-success w-100">
            <div class="card-header">
                <h3 class="card-title">Vendedores</h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="card-refresh">
                        <i class="fas fa-sync-alt"></i>
                    </button>
                    <button type="button" class="btn btn-tool" data-card-widget="maximize">
                        <i class="fas fa-expand"></i>
                    </button>
                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                        <i class="fas fa-minus"></i>
                    </button>
                    <button type="button" class="btn btn-tool" data-card-widget="remove">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="tabla-vendedores" class="table table-bordered table-striped">
                        <thead id="head-vendedores">

                        </thead>
                        <tbody id="body-vendedores">

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <!--Clientes-->
        <div class="card card-warning w-100">
            <div class="card-header">
                <h3 class="card-title">Clientes</h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="card-refresh">
                        <i class="fas fa-sync-alt"></i>
                    </button>
                    <button type="button" class="btn btn-tool" data-card-widget="maximize">
                        <i class="fas fa-expand"></i>
                    </button>
                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                        <i class="fas fa-minus"></i>
                    </button>
                    <button type="button" class="btn btn-tool" data-card-widget="remove">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="tabla-clientes" class="table table-bordered table-striped">
                        <thead id="head-clientes">

                        </thead>
                        <tbody id="body-clientes">

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <!--Rifas-->
        <div class="card card-dark w-100">
            <div class="card-header">
                <h3 class="card-title">Rifas</h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="card-refresh">
                        <i class="fas fa-sync-alt"></i>
                    </button>
                    <button type="button" class="btn btn-tool" data-card-widget="maximize">
                        <i class="fas fa-expand"></i>
                    </button>
                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                        <i class="fas fa-minus"></i>
                    </button>
                    <button type="button" class="btn btn-tool" data-card-widget="remove">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="tabla-rifas" class="table table-bordered table-striped">
                        <thead id="head-rifas">

                        </thead>
                        <tbody id="body-rifas">

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="assets/js/lib/jquery/jquery-3.7.1.min.js"></script>
    <script src="assets/js/lib/bootstrap-5.0.2-dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/lib/AdminLTE-3.2.0/dist/js/adminlte.min.js"></script>
    <script src="assets/js/lib/AdminLTE-3.2.0/plugins/datatables/jquery.dataTables.min.js"></script>
    <script src="assets/js/lib/AdminLTE-3.2.0/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
    <script src="assets/js/lib/AdminLTE-3.2.0/plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
    <script src="assets/js/lib/AdminLTE-3.2.0/plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
    <script src="assets/js/lib/AdminLTE-3.2.0/plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
    <script src="assets/js/lib/AdminLTE-3.2.0/plugins/datatables-buttons/js/buttons.html5.min.js"></script>
    <script src="assets/js/lib/AdminLTE-3.2.0/plugins/datatables-buttons/js/buttons.print.min.js"></script>
    <script src="assets/js/lib/AdminLTE-3.2.0/plugins/jszip/jszip.min.js"></script>
    <script src="assets/js/lib/AdminLTE-3.2.0/plugins/pdfmake/pdfmake.min.js"></script>
    <script src="assets/js/lib/AdminLTE-3.2.0/plugins/pdfmake/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.7.1/js/buttons.colVis.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="assets/js/controllers/administrador.js"></script>
</body>

</html>