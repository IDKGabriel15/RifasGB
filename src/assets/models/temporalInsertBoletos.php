<?php

require 'conexion.php'; // Asegúrate de tener tu archivo de conexión listo

// Ciclo para insertar 200 registros
for ($i = 1; $i <= 200; $i++) {
    $boleto = $i; // Boleto incrementa desde 1 hasta 200
    $vendido = 0; // Todos los boletos no vendidos (booleano 0)
    $id_rifa = 1; // Todos hacen referencia al id 1 en la tabla rifas

    // Preparar y ejecutar la inserción
    $stmt = $conexion->prepare("
        INSERT INTO boletos (boleto, vendido, id_rifa) 
        VALUES (:boleto, :vendido, :id_rifa)
    ");

    $stmt->execute([
        ':boleto' => $boleto,
        ':vendido' => $vendido,
        ':id_rifa' => $id_rifa
    ]);
}

echo "200 registros insertados en la tabla boletos exitosamente.";

?>
