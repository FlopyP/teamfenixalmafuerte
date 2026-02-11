<?php
session_start();
include 'db.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] != 1) {
    exit("Acceso denegado");
}

if (isset($_GET['id']) && isset($_GET['nuevo_estado'])) {
    $id = $_GET['id'];
    $nuevo = $_GET['nuevo_estado']; // Recibe 'activo' o 'baja'

    $sql = "UPDATE usuarios SET estado = :nuevo WHERE id_usuario = :id";
    $stmt = $conexion->prepare($sql);
    $stmt->execute([':nuevo' => $nuevo, ':id' => $id]);
}

header("Location: panel-admin.php");
exit;