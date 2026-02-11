<?php
include 'db.php';

$token = isset($_GET['token']) ? $_GET['token'] : '';

// 1. Validar que el token sea real y no haya vencido
$stmt = $conexion->prepare("SELECT * FROM usuarios WHERE reset_token = ?");
$stmt->execute([$token]);
$usuario = $stmt->fetch();

if (!$usuario) {
    die("<h2 style='text-align:center; font-family:sans-serif; margin-top:50px;'>El enlace es inválido o ha expirado. Por favor solicita uno nuevo.</h2>");
}

// 2. Procesar la nueva contraseña
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $pass1 = $_POST['pass1'];
    $pass2 = $_POST['pass2'];

    if ($pass1 !== $pass2) {
        $error = "Las contraseñas no coinciden.";
    } else {
        // Encriptar la nueva contraseña
        $password_hash = password_hash($pass1, PASSWORD_DEFAULT);

        // Actualizar DB y LIMPIAR el token para que no se use dos veces
        $update = $conexion->prepare("UPDATE usuarios SET password = ?, reset_token = NULL, token_expira = NULL WHERE reset_token = ?");
        $update->execute([$password_hash, $token]);

        echo "<script>alert('¡Contraseña actualizada con éxito!'); window.location='index.php';</script>";
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nueva Contraseña - Team Fenix</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #1a1d20; height: 100vh; display: flex; justify-content: center; align-items: center; margin: 0; }
        .card { background: #fff; padding: 40px; border-radius: 12px; width: 100%; max-width: 400px; text-align: center; }
        input { width: 100%; padding: 12px; margin-bottom: 15px; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; }
        button { background: #ff4d5a; color: white; border: none; padding: 12px; width: 100%; border-radius: 8px; cursor: pointer; font-weight: bold; }
        .error { color: #e63946; font-size: 14px; margin-bottom: 10px; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Nueva Contraseña</h2>
        <p>Hola <strong><?php echo $usuario['nombre']; ?></strong>, ingresa tu nueva clave.</p>
        
        <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>

        <form method="POST">
            <input type="password" name="pass1" placeholder="Nueva Contraseña" required minlength="6">
            <input type="password" name="pass2" placeholder="Repetir Contraseña" required minlength="6">
            <button type="submit">Cambiar Contraseña</button>
        </form>
    </div>
</body>
</html>