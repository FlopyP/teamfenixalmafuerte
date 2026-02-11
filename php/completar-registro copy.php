<?php
include 'db.php';

$mensaje = "";
$usuario_encontrado = false;
$nombre_alumno = "";

// 1. Verificamos si hay un token en la URL
if (isset($_GET['token'])) {
    $token = $_GET['token'];

    // Buscamos al alumno con ese token
    $sql = "SELECT * FROM usuarios WHERE token_registro = :tok AND estado = 'pendiente'";
    $stmt = $conexion->prepare($sql);
    $stmt->execute([':tok' => $token]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($usuario) {
        $usuario_encontrado = true;
        $nombre_alumno = $usuario['nombre'];
    } else {
        $mensaje = "<p style='color:red;'>El enlace ha expirado o es inválido.</p>";
    }
}

// 2. Procesamos el formulario cuando el alumno lo envía
if ($_SERVER["REQUEST_METHOD"] == "POST" && $usuario_encontrado) {
    $dni = $_POST['dni'];
    $email = $_POST['email'];
    $direccion = $_POST['direccion'];
    $fecha_nac = $_POST['fecha_nacimiento'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Encriptamos su clave

    try {
        $sql = "UPDATE usuarios SET 
                dni = :dni, 
                email = :email, 
                direccion = :dir, 
                fecha_nacimiento = :fec, 
                password = :pass, 
                estado = 'activo', 
                token_registro = NULL 
                WHERE id_usuario = :id";
        
        $stmt = $conexion->prepare($sql);
        $stmt->execute([
            ':dni' => $dni,
            ':email' => $email,
            ':dir' => $direccion,
            ':fec' => $fecha_nac,
            ':pass' => $password,
            ':id' => $usuario['id_usuario']
        ]);

        $mensaje = "<p style='color:green; font-size:20px;'>¡Registro completado con éxito! Ya puedes ingresar con tu email y contraseña.</p>";
        $usuario_encontrado = false; // Ocultamos el formulario
    } catch(PDOException $e) {
        $mensaje = "<p style='color:red;'>Error: " . $e->getMessage() . "</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Completar Registro - Team Fenix Almafuerte</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body { font-family: sans-serif; background: #1a1a1a; color: white; display: flex; justify-content: center; padding: 20px; }
        .container { background: #2a2a2a; padding: 30px; border-radius: 10px; width: 100%; max-width: 400px; box-shadow: 0 5px 15px rgba(0,0,0,0.5); }
        input { width: 100%; padding: 12px; margin: 10px 0; border-radius: 5px; border: 1px solid #444; background: #333; color: white; box-sizing: border-box;}
        button { width: 100%; padding: 15px; background: #007bff; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; font-weight: bold; margin-top: 10px;}
        label { font-size: 14px; color: #bbb; }
    </style>
</head>
<body>

<div class="container">
    <h2>Team Fenix Almafuerte</h2>
    <?php echo $mensaje; ?>

    <?php if ($usuario_encontrado): ?>
        <p>¡Hola <strong><?php echo $nombre_alumno; ?></strong>! Por favor, completa tus datos para terminar tu inscripción.</p>
        <form method="POST">
            <label>DNI:</label>
            <input type="text" name="dni" placeholder="Tu número de documento" required>
            
            <label>Email real:</label>
            <input type="email" name="email" placeholder="correo@ejemplo.com" required>
            
            <label>Dirección:</label>
            <input type="text" name="direccion" placeholder="Calle, Ciudad" required>
            
            <label>Fecha de Nacimiento:</label>
            <input type="date" name="fecha_nacimiento" required>
            
            <label>Crea tu contraseña:</label>
            <input type="password" name="password" placeholder="Mínimo 6 caracteres" required>
            
            <button type="submit">FINALIZAR REGISTRO</button>
        </form>
    <?php endif; ?>
</div>

</body>
</html>