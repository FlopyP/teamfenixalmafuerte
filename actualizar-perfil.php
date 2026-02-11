<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_usuario = $_SESSION['id_usuario'];
    $nombre = trim($_POST['nombre']);
    $email = trim($_POST['email']);
    $nueva_password = $_POST['nueva_password'];

    // 1. Actualizar datos básicos
    $sql = "UPDATE usuarios SET nombre = ?, email = ? WHERE id_usuario = ?";
    $stmt = $conexion->prepare($sql);
    $stmt->execute([$nombre, $email, $id_usuario]);

    // 2. Si escribió una contraseña, la encriptamos y actualizamos
    if (!empty($nueva_password)) {
        $pass_hash = password_hash($nueva_password, PASSWORD_DEFAULT);
        $stmt_pass = $conexion->prepare("UPDATE usuarios SET password = ? WHERE id_usuario = ?");
        $stmt_pass->execute([$pass_hash, $id_usuario]);
    }

    echo "<script>alert('Datos actualizados correctamente'); window.location='configuracion.php';</script>";
}