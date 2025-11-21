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
    header('Location: login.html');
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
    <title>Rifas GB Vendedor</title>
    <link rel="stylesheet" href="assets/css/vendedor.css">
    <link rel="stylesheet" href="assets/css/tabulador.css">
    <link rel="stylesheet" href="assets\js\lib\bootstrap-5.0.2-dist\bootstrap-icons-1.11.3\font\bootstrap-icons.css">
    <link rel="stylesheet" href="https://unpkg.com/tabulator-tables@6.2.1/dist/css/tabulator.min.css">
</head>

<body>
        <div class="boton-admin">
            <?php if ($_SESSION['esAdmin'] == '1'): ?>
                <a href="administrador.php"><button>Pestaña Admin</button></a>
            <?php endif; ?>
            <a href="vendidos.php"><button>Mis boletos vendidos</button></a>
        </div>
    <div class="container-wrapper">
        <div class="option-container">
            <h1>Hola <?php echo $_SESSION['nombre']; ?>!!</h1>
            <p class="subtext">¿Qué quieres hacer hoy?</p>
            <div class="button-container">
                <button class="option-button" id="crearBoton"><i class="bi bi-person-add"></i>Crear cliente</button>
                <button class="option-button" id="comprarBoton"><i class="bi bi-ticket-detailed"></i>Comprar
                    boleto</button>
                <?php if ($_SESSION['esAdmin'] == '1'): ?>
                    <button class="option-button" id="crearVendedorBoton"><i class="bi bi-coin"></i>Crear Vendedor</button>
                <?php endif; ?>
                <a href="assets/models/logout.php" class="logout-button">Cerrar sesión</a>
            </div>
        </div>

        <div class="crear-container">
            <button class="cerrar-boton">
                <i class="bi bi-x"></i>
            </button>
            <h1>Crea un nuevo cliente</h1>
            <form id="submitCrearBoton">
                <label for="nombre">Nombre:</label>
                <input type="text" id="nombre" name="nombre" required>

                <label for="apellido">Apellido:</label>
                <input type="text" id="apellido" name="apellido" required>

                <label for="telefono">Teléfono:</label>
                <input type="number" id="telefono" name="telefono" pattern="[0-9]{10}" required>

                <button type="submit">Crear cliente</button>
            </form>
        </div>

        <div class="comprar-container">
            <button class="cerrar-boton">
                <i class="bi bi-x"></i>
            </button>
            <h1>Compra de Boleto</h1>
            <form id="submitComprarBoton">

                <!-- Telefono -->
                <label for="telefonoCompra">Teléfono:</label>
                <input type="number" id="telefonoCompra" name="telefonoCompra" list="sugerenciasTelefono" required>
                <div id="sugerenciasTelefono" class="sugerencias-container"></div>
                <div id="cliente_info">
                    <ul>
                        <li><b>Nombre: </b><span id="nombreCliente"></span></li>
                        <li><b>Apellido: </b><span id="apellidoCliente"></span></li>
                    </ul>
                </div>

                <div class="container card">
                    <div id="tablero" class="grid-rifa"></div>
                </div>

                <!-- Checkbox -->
                <div class="checkbox-container">
                    <input type="checkbox" id="pagado" name="pagado" required>
                    <label for="pagado" id="condicion">Confirmo que cliente a pagado la totalidad del boleto por
                        <b>$<span id="monto"></span></b> pesos y yo <b><?php echo $_SESSION["nombre"]; ?> </b> soy
                        responsable de entregar el dinero a quien corresponde.</label>
                </div>
                <br>
                <button type="submit">Comprar</button>
            </form>
        </div>

        <div class="confirmarCompra-container">
        </div>
        <?php if ($_SESSION['esAdmin'] == '1'): ?>
            <div class="crearVendedor-container">
                <button class="cerrar-boton">
                    <i class="bi bi-x"></i>
                </button>
                <h1>Crear Vendedor</h1>
                <form id="submitCrearVendedor">
                    <label for="nombre">Nombre:</label>
                    <input type="text" id="nombreVen" name="nombre" required>

                    <label for="apellido">Apellido Paterno:</label>
                    <input type="text" id="apellido_pat" name="apellido_pat" required>

                    <label for="apellido">Apellido Materno: </label>
                    <input type="text" id="apellido_mat" name="apellido_mat" required>

                    <label for="telefono">Teléfono:</label>
                    <input type="number" id="telefonoVen" name="telefono" pattern="[0-9]{10}" required>

                    <label for="correo">Correo: </label>
                    <input type="email" id="correo" name="correo" required>

                    <label for="usuario">Usuario: </label>
                    <input type="text" id="usuario" name="usuario" required>

                    <label for="password">Contraseña: </label>
                    <input type="password" id="password" name="password" required>

                    <label for="admin">Es admin: </label>
                    <select id="admin" name="admin" required>
                        <option value="0">No</option>
                        <option value="1">Sí</option>
                    </select>

                    <button type="submit">Agregar</button>
                </form>
            </div>
        <?php endif; ?>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="assets/js/controllers/tabuladorVendedor.js"></script>
    <script src="assets/js/controllers/vendedor.js"></script>
</body>

</html>