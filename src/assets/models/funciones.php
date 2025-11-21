<?php
header("Content-Type: application/json"); // Importante

// Configuración segura de la sesión
ini_set('session.cookie_httponly', 1);
ini_set('session.use_strict_mode', 1);
session_start();

switch ($_GET['opc']) {
    case 'crearVendedor':
        crearVendedor();
        break;
    case 'crearCliente':
        crearCliente();
        break;
    case 'cargarTelefonos':
        cargarTelefonos();
        break;
    case 'coincidenciaTelefono':
        coincidenciaTelefono();
        break;
    case 'traerBoletos':
        traerBoletos();
        break;
    case 'comprarBoletos':
        comprarBoletos();
        break;
    case 'traerTablas':
        traerTablas();
        break;
    case 'traerVistas':
        traerVistas();
        break;
    case 'borrarRegistro':
        borrarRegistro();
        break;
    case 'misBoletosVendidos':
        misBoletosVendidos();
        break;
    default:
        break;
}

function misBoletosVendidos() {
    require 'conexion.php';
    $fecha = $_POST['fechaBoletosVendidos'];
    $id_vendedor = $_SESSION['user_id']; // <- Así obtenemos el ID de la sesión

    try {
        if (!empty($fecha)) {
            // Si seleccionó fecha
            $stmt = $conexion->prepare("
                SELECT * FROM vista_mis_boletos_vendidos 
                WHERE DATE(fechaVenta) = :fecha 
                AND id_vendedor = :id_vendedor;
            ");
            $stmt->execute([
                ':fecha' => $fecha,
                ':id_vendedor' => $id_vendedor
            ]);
        } else {
            // Si NO seleccionó fecha
            $stmt = $conexion->prepare("
                SELECT * FROM vista_mis_boletos_vendidos 
                WHERE id_vendedor = :id_vendedor;
            ");
            $stmt->execute([
                ':id_vendedor' => $id_vendedor
            ]);
        }

        $ventas = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode($ventas);
    } 
    catch (PDOException $e) {
        echo json_encode([
            'success' => false,
            'message' => 'Error al buscar: ' . $e->getMessage()
        ]);
    }
}

function comprarBoletos()
{
    require 'conexion.php';
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $errores = "";
        $id_vendedor = $_SESSION['user_id'];
        $id_rifa = 1;
        $telefono = $_POST['telefonoCompra'];
        $id_cliente = Null;
        //Obtener id_cliente a partir del numero telefonico
        try {
            $stmt = $conexion->prepare("
                SELECT * FROM clientes WHERE telefono = :telefono
            ");
            $stmt->execute([
                ':telefono' => $telefono,
            ]);
            $cliente = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($cliente) {
                $id_cliente = $cliente['id_cliente'];
            }
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Error encontrar id_cliente: ' . $e->getMessage()]);
        }

        $boletosAComprar = isset($_POST['boletosAComprar']) ? json_decode($_POST['boletosAComprar'], true) : [];
        foreach ($boletosAComprar as $boleto) {
            try {
                //Obtener id_boleto
                $stmt = $conexion->prepare("
                    SELECT * FROM boletos WHERE boleto = :boleto AND id_rifa = :id_rifa;
                ");
                $stmt->execute([
                    ':boleto' => $boleto,
                    ':id_rifa' => $id_rifa,
                ]);
                $id_boleto = $stmt->fetch(PDO::FETCH_ASSOC)['id_boleto'];

                //Hacer insercion de la venta en BD
                $stmt = $conexion->prepare("
                    INSERT INTO ventas (id_boleto, id_cliente, id_rifa, id_vendedor) VALUES (:id_boleto, :id_cliente, :id_rifa, :id_vendedor);
                    UPDATE boletos SET vendido = 1 WHERE boletos.id_boleto = :id_boleto;
                ");
                $stmt->execute([
                    ':id_boleto' => $id_boleto,
                    ':id_cliente' => $id_cliente,
                    ':id_rifa' => $id_rifa,
                    ':id_vendedor' => $id_vendedor,
                ]);
            } catch (PDOException $e) {
                $errores = $errores . "\n" . $e->getMessage();
            }
        }
        if ($errores) {
            echo json_encode(['success' => false, 'message' => 'Error encontrar id_cliente: ' . $errores]);
        } else {
            echo json_encode(['success' => true, 'message' => 'Compra exitosa']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Metedo no permitido']);
    }
}

function traerBoletos()
{
    require 'conexion.php';
    $id_rifa = 1; //variabale manual 
    try {
        $stmt = $conexion->prepare("
            SELECT * FROM boletos WHERE id_rifa = :id_rifa
            ");
        $stmt->execute([
            ':id_rifa' => $id_rifa,
        ]);
        $boletos = $stmt->fetchAll(PDO::FETCH_ASSOC);
        if ($boletos) {
            echo json_encode($boletos);
            exit;
        } else {
            echo json_encode(['success' => false]);
            exit;
        }
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Error al traer los boletos: ' . $e->getMessage()]);
    }
}

function coincidenciaTelefono()
{
    require 'conexion.php';
    $telefono = $_GET['telefono']; // Obtener el teléfono

    try {
        $stmt = $conexion->prepare("
            SELECT * FROM clientes WHERE telefono = :telefono
        ");
        $stmt->execute([
            ':telefono' => $telefono,
        ]);
        $cliente = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($cliente) {
            echo json_encode(['success' => true, $cliente]);
            exit;
        } else {
            echo json_encode(['success' => false]);
            exit;
        }
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Error al crear cliente: ' . $e->getMessage()]);
    }
}

function cargarTelefonos()
{
    require 'conexion.php';

    try {
        if (isset($_GET['telefono'])) {
            $telefono = $_GET['telefono'];

            // Preparamos la consulta para evitar inyección SQL
            $stmt = $conexion->prepare("SELECT * FROM clientes WHERE telefono LIKE :telefono LIMIT 5");
            $stmt->execute(['telefono' => $telefono . "%"]);

            $resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode($resultados);
        } else {
            echo json_encode(["error" => "No se proporcionó un número de teléfono"]);
        }
    } catch (PDOException $e) {
        echo json_encode(["error" => "Conexión fallida: " . $e->getMessage()]);
    }
}

function crearCliente()
{
    require 'conexion.php';
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $required = ['nombre', 'apellido', 'telefono'];
        foreach ($required as $field) {
            if (!isset($_POST[$field]) || empty($_POST[$field])) {
                echo json_encode(['succes' => false, 'message' => "Falta el campo: $field"]);
                exit;
            }
        }

        $nombre = $_POST['nombre'];
        $apellido = $_POST['apellido'];
        $telefono = $_POST['telefono'];

        try {
            $stmt = $conexion->prepare("
                SELECT * FROM clientes WHERE telefono = :telefono
            ");
            $stmt->execute([
                ':telefono' => $telefono,
            ]);
            $cliente = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($cliente) {
                echo json_encode(['success' => false, 'message' => 'Ya existe un cliente con este número']);
                exit;
            }
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Error al crear cliente: ' . $e->getMessage()]);
        }
        try {
            $stmt = $conexion->prepare("
                INSERT INTO clientes (nombre, apellido, telefono) 
                VALUES (:nombre, :apellido, :telefono)
            ");

            $stmt->execute([
                ':nombre' => $nombre,
                ':apellido' => $apellido,
                ':telefono' => $telefono,
            ]);
            echo json_encode(['success' => true, 'message' => 'Cliente creado exitosamente.']);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Error al crear cliente: ' . $e->getMessage()]);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Método no permitido.']);
    }
}


function crearVendedor()
{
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
                SELECT * FROM vendedores WHERE telefono = :telefono
            ");
            $stmt->execute([
                ':telefono' => $telefono,
            ]);
            $vendedor = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($vendedor) {
                echo json_encode(['success' => false, 'message' => 'Ya existe un vendedor con este número']);
                exit;
            }
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Error al crear vendedor: ' . $e->getMessage()]);
        }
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
}

function traerTablas()
{
    require 'conexion.php';
    $tabla = $_GET['tabla'];
    try {
        $stmt = $conexion->prepare("
            SELECT * FROM $tabla
        ");
        $stmt->execute();
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        if ($data) {
            echo json_encode($data);
            exit;
        } else {
            echo json_encode(['success' => false]);
            exit;
        }
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Error al traer la tabla: ' . $tabla . ' Error: ' . $e->getMessage()]);
    }
}

function traerVistas(){
    require 'conexion.php';
    $vista = $_GET['vista'];
    try{
        $stmt = $conexion->prepare("
        SELECT * FROM $vista
        ");
        $stmt->execute();
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        if ($data) {
            echo json_encode($data);
            exit;
        } else {
            echo json_encode(['success' => false]);
            exit;
        }
    }catch(PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Error al traer la vista: ' . $vista . ' Error: ' . $e->getMessage()]);
    }
}

function borrarRegistro(){
    require 'conexion.php';
    $tabla = $_GET['tabla'];
    $id = $_GET['id'];
    $columnaId = null;
    try{
        $stmt = $conexion->prepare("
            SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = '$tabla' ORDER BY ORDINAL_POSITION LIMIT 1; 
        ");
        $stmt->execute();
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$data) {
            echo json_encode(['success' => false, 'message' => 'Error al traer columna de id']);
            exit;
        }
        $columnaId = $data['COLUMN_NAME'];
    }
    catch(PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Error al eliminar registro: ' . $id . ' Error: ' . $e->getMessage()]);
    }

    try{
        $stmt = $conexion->prepare("
            DELETE FROM $tabla WHERE $columnaId = $id
        ");
        if ($stmt->execute()) {
            echo json_encode(['success' => true]);
            exit;
        } else {
            echo json_encode(['success' => false , 'message' => 'Error al intentar borrar.'] );
            exit;
        }
    }catch(PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Error al eliminar registro: ' . $id . ' Error: ' . $e->getMessage()]);
    }
}


?>