<?php
session_start();
include 'db.php';

// Verificamos que sea administrador
if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] != 1) {
    header("Location: index.php");
    exit;
}

if (isset($_GET['id'])) {
    $id_pago = $_GET['id'];

    try {
        $sql = "DELETE FROM pagos WHERE id_pago = ?";
        $stmt = $conexion->prepare($sql);
        $stmt->execute([$id_pago]);

        // Redirigir con éxito
        header("Location: pagos.php?delete=success");
    } catch (PDOException $e) {
        die("Error al eliminar el pago: " . $e->getMessage());
    }
} else {
    header("Location: pagos.php");
}
exit;
?>