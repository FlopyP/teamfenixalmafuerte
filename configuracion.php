<?php
include 'auth-check.php';
include 'db.php';

// Verificamos que el alumno esté logueado
if (!isset($_SESSION['id_usuario'])) {
    header("Location: index.php");
    exit();
}

$id_usuario = $_SESSION['id_usuario'];

// Traemos los datos actuales del alumno
$stmt = $conexion->prepare("SELECT nombre, email FROM usuarios WHERE id_usuario = ?");
$stmt->execute([$id_usuario]);
$usuario = $stmt->fetch();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Configuración de Perfil - Team Fénix</title>
    <link rel="stylesheet" href="css/estilos.css"> </head>
<body>
    <?php include 'nav.php'; ?>
    <h2>Mi Perfil</h2>
    <form action="actualizar-perfil.php" method="POST">
        <label>Nombre Completo:</label>
        <input type="text" name="nombre" value="<?php echo $usuario['nombre']; ?>" required>

        <label>Correo Electrónico:</label>
        <input type="email" name="email" value="<?php echo $usuario['email']; ?>" required>

        <hr>
        <h3>Cambiar Contraseña (opcional)</h3>
        <p><small>Dejá en blanco si no querés cambiarla</small></p>
        
        <label>Nueva Contraseña:</label>
        <input type="password" name="nueva_password" placeholder="Mínimo 6 caracteres">

        <button type="submit">Guardar Cambios</button>
    </form>
</body>
</html>