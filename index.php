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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Alumnos | Team Fenix Almafuerte</title>
    <style>
        :root { --primary: #e63946; --dark: #121212; --card: #1e1e1e; }
        body { margin: 0; font-family: 'Inter', sans-serif; background-color: var(--dark); color: white; display: flex; justify-content: center; align-items: center; min-height: 100vh; }
        
        .portal-container { width: 90%; max-width: 400px; text-align: center; }
        .logo-area { margin-bottom: 30px; }
        .logo-area h1 { font-size: 2.5rem; margin: 0; color: var(--primary); text-transform: uppercase; letter-spacing: 2px; }
        .logo-area p { color: #888; margin-top: 5px; }

        .login-card { background: var(--card); padding: 30px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.5); border: 1px solid #333; }
        
        .input-group { text-align: left; margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; color: #bbb; font-size: 0.9rem; }
        input { width: 100%; padding: 12px; border-radius: 10px; border: 1px solid #333; background: #2a2a2a; color: white; box-sizing: border-box; outline: none; transition: 0.3s; }
        input:focus { border-color: var(--primary); box-shadow: 0 0 8px rgba(230, 57, 70, 0.3); }

        .btn-login { width: 100%; padding: 15px; background: var(--primary); color: white; border: none; border-radius: 10px; font-weight: bold; font-size: 1rem; cursor: pointer; transition: 0.3s; text-transform: uppercase; }
        .btn-login:hover { background: #ff4d5a; transform: translateY(-2px); }

        .error-msg { background: rgba(230, 57, 70, 0.1); color: var(--primary); padding: 10px; border-radius: 8px; margin-bottom: 20px; font-size: 0.9rem; border: 1px solid var(--primary); }
        
        .footer-links { margin-top: 25px; font-size: 0.85rem; color: #666; }
        .footer-links a { color: #888; text-decoration: none; }
    </style>
</head>
<body>

<div class="portal-container">
    <div class="logo-area">
        <h1>Team Fenix Almafuerte</h1>
        <p>Portal de Alumnos</p>
    </div>

    <div class="login-card">
        <?php if($error): ?>
            <div class="error-msg"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="input-group">
                <label>Email o Usuario</label>
                <input type="email" name="email" placeholder="ejemplo@correo.com" required>
            </div>
            
            <div class="input-group">
                <label>Contraseña</label>
                <input type="password" name="password" placeholder="••••••••" required>
            </div>

            <button type="submit" class="btn-login">Ingresar al Dojo</button>
        </form>
    </div>

    <div class="footer-links">
        <p>&copy; 2024 Team Fenix Almafuerte</p>
        <p><a href="olvide.php">¿Olvidaste tu contraseña?</a></p>
    </div>
</div>

</body>
</html>