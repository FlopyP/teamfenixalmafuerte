<?php
include 'db.php';

$mensaje = "";
$usuario_encontrado = false;
$nombre_alumno = "";

// 1. Verificamos si hay un token en la URL
if (isset($_GET['token'])) {
    $token_url = trim($_GET['token']); 

    $sql = "SELECT * FROM usuarios WHERE token_registro = :tok";
    $stmt = $conexion->prepare($sql);
    $stmt->execute([':tok' => $token_url]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($usuario) {
        $usuario_encontrado = true;
        $nombre_alumno = $usuario['nombre'];
    } else {
        $mensaje = "<div style='color:#ff4d5a; background:rgba(255,77,90,0.1); padding:15px; border-radius:5px; border:1px solid #ff4d5a;'>
                    <strong>Error de validación:</strong><br> 
                    El sistema no encontró a ningún alumno con el código: <br>
                    <small style='color:#bbb;'>$token_url</small>
                    </div>";
    }
}

// 2. Procesamos el formulario cuando el alumno lo envía
if ($_SERVER["REQUEST_METHOD"] == "POST" && $usuario_encontrado) {
    $dni = $_POST['dni'];
    $email = $_POST['email'];
    $direccion = $_POST['direccion'];
    $fecha_nac = $_POST['fecha_nacimiento'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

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

        // ========================================================
        // INICIO BLOQUE ENVÍO DE MAIL A TEAM FENIX
        // ========================================================
        $para = "contacto@teamfenixalmafuerte.com.ar";
        $asunto = "Informacion " . $nombre_alumno;
        
        $cuerpo_mail = "
        <html>
        <head><title>Nuevo Alumno Registrado</title></head>
        <body style='font-family: Arial; line-height: 1.6;'>
            <h2 style='color: #e63946;'>¡Nuevo Registro Completado!</h2>
            <p>El alumno <strong>$nombre_alumno</strong> ha completado su registro inicial.</p>
            <hr>
            <p><strong>DNI:</strong> $dni</p>
            <p><strong>Email:</strong> $email</p>
            <p><strong>Dirección:</strong> $direccion</p>
            <p><strong>Fecha de Nacimiento:</strong> $fecha_nac</p>
            <br>
            <p style='font-size: 12px; color: #666;'>Este es un mensaje automático del sistema Team Fenix.</p>
        </body>
        </html>";

        $headers = "MIME-Version: 1.0" . "\r\n";
        $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
        $headers .= "From: sistema@teamfenixalmafuerte.com.ar" . "\r\n";

        mail($para, $asunto, $cuerpo_mail, $headers);
        // ========================================================
        // FIN BLOQUE ENVÍO DE MAIL
        // ========================================================

        $mensaje = "<p style='color:#ccc; font-size:20px; text-align:center;'>¡Registro completado!<br>Ya puedes ingresar con tu email y contraseña.<br> <a href='index.php' style='color:#ff4d5a'>Ingresar a mi cuenta</a></p>";
        $usuario_encontrado = false;
    } catch (PDOException $e) {
        $mensaje = "<p style='color:red;'>Error al guardar: " . $e->getMessage() . "</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Completar Registro | Team Fenix Almafuerte</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #121212;
            color: white;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
        }

        .container {
            background: #1e1e1e;
            padding: 40px;
            border-radius: 15px;
            width: 100%;
            max-width: 450px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
            border: 1px solid #333;
            box-sizing: border-box;
        }

        h2 {
            color: #e63946;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-top: 0;
            text-align: center;
        }

        input {
            width: 100%;
            padding: 12px;
            margin: 12px 0;
            border-radius: 8px;
            border: 1px solid #333;
            background: #2a2a2a;
            color: white;
            box-sizing: border-box;
            outline: none;
        }

        input:focus {
            border-color: #e63946;
        }

        button {
            width: 100%;
            padding: 15px;
            background: #e63946;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
            margin-top: 15px;
            transition: 0.3s;
        }

        button:hover {
            background: #ff4d5a;
        }

        label {
            font-size: 14px;
            color: #888;
            display: block;
            margin-top: 10px;
        }

        .welcome {
            text-align: center;
            margin-bottom: 25px;
            color: #ccc;
        }
    </style>
</head>

<body>

    <div class="container">
        <h2>Team Fenix Almafuerte</h2>

        <?php echo $mensaje; ?>

        <?php if ($usuario_encontrado): ?>
            <div class="welcome">
                ¡Hola <strong><?php echo htmlspecialchars($nombre_alumno); ?></strong>!<br>
                Completa tu perfil para activar tu cuenta.
            </div>

            <form method="POST">
                <label>DNI / Documento</label>
                <input type="text"
                    name="dni"
                    id="dni"
                    placeholder="Ej: 123456789"
                    inputmode="numeric"
                    pattern="[0-9]{7,9}"
                    maxlength="9"
                    title="el DNI debe tener entre 7 y 9 numeros, sin puntos ni letras"
                    required>

                <label>Email personal</label>
                <input type="email"
                    name="email"
                    id="email"
                    placeholder="ejemplo@correo.com"
                    required
                    oninvalid="this.setCustomValidity('Cuenta inválida')"
                    oninput="this.setCustomValidity('')">

                <label>Dirección de residencia</label>
                <input type="text"
                    name="direccion"
                    placeholder="Calle, N°, Ciudad"
                    required>

                <label>Fecha de Nacimiento</label>
                <input type="date"
                    name="fecha_nacimiento"
                    required>

                <label>Crea tu contraseña de acceso</label>
                <input type="password"
                    name="password"
                    id="password"
                    placeholder="Mínimo 8 caracteres"
                    pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}"
                    title="Debe contener al menos una mayúscula, una minúscula, un número y tener 8 o más caracteres."
                    required>

                <button type="submit">ACTIVAR MI CUENTA</button>
            </form>
        <?php endif; ?>
    </div>

    <script>
        const dniInput = document.getElementById('dni');
        const emailInput = document.getElementById('email');

        // 1. Bloqueo físico de letras y signos en el DNI mientras escribe
        dniInput.addEventListener('keypress', function(e) {
            if (!/[0-9]/.test(e.key)) {
                e.preventDefault(); // Si no es número, no escribe nada
            }
        });

        // Cuando el usuario sale del campo (blur)
    emailInput.addEventListener('blur', function() {
        // Expresión regular para validar un email de forma estricta (usuario@dominio.com)
        const patronEmail = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        if (this.value !== "") { // Si el campo no está vacío
            if (!patronEmail.test(this.value)) {
                // Si NO es válido, forzamos el mensaje personalizado
                this.setCustomValidity("Cuenta inválida");
                this.reportValidity();
                this.style.border = "2px solid #e63946";
            } else {
                // Si ES válido, limpiamos el error
                this.setCustomValidity("");
                this.style.border = "1px solid #ddd";
            }
        }
    });

    // Para que mientras escriba de nuevo, el error se limpie
    emailInput.addEventListener('input', function() {
        this.setCustomValidity("");
    });
    </script>

</body>

</html>