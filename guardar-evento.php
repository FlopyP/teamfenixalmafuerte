<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_SESSION['rol']) && $_SESSION['rol'] == 1) {
    $titulo = $_POST['titulo'];
    $tipo = $_POST['tipo'];
    $fecha = $_POST['fecha'];
    $descripcion = $_POST['descripcion'];

    try {
        $sql = "INSERT INTO eventos (titulo, tipo, fecha, descripcion) VALUES (?, ?, ?, ?)";
        $stmt = $conexion->prepare($sql);
        $stmt->execute([$titulo, $tipo, $fecha, $descripcion]);
        
        header("Location: eventos.php?status=success");
    } catch (PDOException $e) {
        die("Error al guardar: " . $e->getMessage());
    }
}
?>