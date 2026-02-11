<?php
session_start();
include 'db.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] != 1) {
    exit("Acceso denegado");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Recibimos los datos del formulario (incluyendo el nuevo concepto)
    $id_u = $_POST['id_usuario'];
    $monto = $_POST['monto'];
    $mes = $_POST['mes_pagado'];
    $metodo = $_POST['metodo_pago'];
    $concepto = $_POST['concepto']; // <--- AGREGADO

    try {
        // Agregamos 'concepto' tanto en las columnas como en los valores (?)
        $sql = "INSERT INTO pagos (id_usuario, monto, mes_pagado, fecha_pago, metodo_pago, concepto) 
                VALUES (?, ?, ?, NOW(), ?, ?)";
        
        $stmt = $conexion->prepare($sql);
        
        // Pasamos la variable $concepto al array de ejecución
        $stmt->execute([$id_u, $monto, $mes, $metodo, $concepto]);

        // Volvemos a la página de pagos con un mensaje de éxito
        header("Location: pagos.php?status=success");
        exit; // Es buena práctica poner exit después de un header Location
    } catch (PDOException $e) {
        echo "Error al registrar pago: " . $e->getMessage();
    }
}
?>