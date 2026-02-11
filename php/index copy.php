<?php
session_start(); // Iniciamos la sesión para recordar quién entró
include 'db.php'; // Conectamos a la base de datos

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Buscamos al usuario por su email
    $sql = "SELECT * FROM usuarios WHERE email = :email AND estado = 'activo'";
    $stmt = $conexion->prepare($sql);
    $stmt->execute([':email' => $email]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    // Si el usuario existe, verificamos la contraseña encriptada
    if ($usuario && password_verify($password, $usuario['password'])) {
        $_SESSION['usuario_id'] = $usuario['id_usuario'];
        $_SESSION['nombre'] = $usuario['nombre'];
        $_SESSION['rol'] = $usuario['id_rol'];

        // Si es admin (1), lo mandamos al panel
        if ($usuario['id_rol'] == 1) {
            header("Location: panel-admin.php");
        } else {
            header("Location: perfil-alumno.php");
        }
        exit;
    } else {
        $error = "Email o contraseña incorrectos.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Team Fenix Almafuerte - Login</title>
    <style>
        body { font-family: Arial; display: flex; justify-content: center; align-items: center; height: 100vh; background: #f0f0f0; }
        .login-box { background: white; padding: 20px; border-radius: 8px; shadow: 0px 0px 10px rgba(0,0,0,0.1); }
        input { display: block; width: 100%; margin: 10px 0; padding: 10px; }
        button { width: 100%; padding: 10px; background: #007bff; color: white; border: none; cursor: pointer; }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>Ingreso Team Fenix Almafuerte</h2>
        <?php if($error) echo "<p style='color:red'>$error</p>"; ?>
        <form method="POST">
            <input type="email" name="email" placeholder="Tu Email" required>
            <input type="password" name="password" placeholder="Tu Contraseña" required>
            <button type="submit">Entrar</button>
        </form>
    </div>
</body>
</html>

