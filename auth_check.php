<?php
session_start();

// Verificamos que exista el ID que creaste en index.php
if (!isset($_SESSION['usuario_id'])) {
    header("Location: index.html");
    exit();
}

// Función para proteger áreas de admin (Instructor)
function verificarAdmin() {
    // Usamos 'rol' porque así lo definiste en tu index.php
    if (!isset($_SESSION['rol']) || $_SESSION['rol'] != 1) { 
        header("Location: perfil-alumno.php?error=acceso_denegado");
        exit();
    }
}
?>