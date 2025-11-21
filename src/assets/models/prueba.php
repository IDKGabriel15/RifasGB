<?php
// Supongamos que $conexion es tu objeto mysqli ya conectado
include 'conexion.php';

$sql = "SELECT * FROM boletos;";

if ($resultado = $conn->query($sql)) {
    // Recorremos los resultados
    while ($fila = $resultado->fetch_assoc()) {
        echo "id_rifa: " . $fila['id_rifa']
           . " id_cliente: " . $fila['id_cliente']
           . " numero_boleto: " . $fila['numero_boleto']
           . "<br>";
    }
    $resultado->free();  // liberamos memoria
} else {
    echo "Error en la consulta: " . $conn->error;
}
?>