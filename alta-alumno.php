<?php
session_start();
include 'db.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] != 1) {
    header("Location: index.php");
    exit;
}

// OBTENER LOS RANGOS PARA EL SELECT de forma dinámica
$sql_rangos = "SELECT * FROM rangos ORDER BY id_rango ASC";
try {
    $res_rangos = $conexion->query($sql_rangos);
    $lista_rangos = $res_rangos->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    $lista_rangos = []; 
}

$link_invitacion = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $id_rango = $_POST['id_rango'];
    
    // LIMPIEZA DEL NÚMERO
    $telefono = preg_replace('/[^0-9]/', '', $_POST['telefono']);
    $token = bin2hex(random_bytes(10));

    try {
        $sql = "INSERT INTO usuarios (nombre, apellido, telefono, email, dni, id_rol, estado, token_registro, id_rango) 
                VALUES (:nom, :ape, :tel, :email, :dni, 2, 'pendiente', :tok, :rango)";
        
        $stmt = $conexion->prepare($sql);
        $stmt->execute([
            ':nom' => $nombre, 
            ':ape' => $apellido, 
            ':tel' => $telefono,
            ':email' => "temp_".$token."@gmail.com",
            ':dni' => "TEMP-".$token,
            ':tok' => $token,
            ':rango' => $id_rango
        ]);

        $url = "https://teamfenixalmafuerte.com.ar/completar-registro.php?token=" . $token;
        $mensaje_ws = "¡Hola $nombre! Bienvenida/o a Team Fenix Almafuerte. Por favor, completa tu ficha de inscripción aquí: " . $url;
        $link_invitacion = "https://wa.me/$telefono?text=" . urlencode($mensaje_ws);

    } catch(PDOException $e) {
        $error = "Error: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alta Alumno - Team Fenix</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --dark-bg: #1a1c1e;
            --active-red: #e63946;
            --light-bg: #f0f2f5;
            --success-green: #25D366;
        }

        body {
            font-family: 'Segoe UI', Roboto, sans-serif;
            margin: 0;
            background-color: var(--light-bg);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .container {
            width: 100%;
            max-width: 500px;
            padding: 20px;
            box-sizing: border-box;
        }

        .logo-container {
            text-align: center;
            margin-bottom: 20px;
        }

        .logo-container h1 {
            color: var(--active-red);
            margin: 0;
            letter-spacing: 2px;
            font-size: 1.8rem;
        }

        /* CARD FORMULARIO */
        .card-form {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        }

        .card-form h2 { 
            margin-top: 0; 
            color: #333; 
            font-size: 1.4rem;
            text-align: center;
        }

        .form-group { margin-bottom: 18px; }
        .form-group label { 
            display: block; 
            margin-bottom: 7px; 
            color: #555; 
            font-size: 0.9rem; 
            font-weight: 600;
        }
        
        input, select {
            width: 100%; 
            padding: 12px; 
            border: 1px solid #ddd;
            border-radius: 8px; 
            font-size: 1rem; 
            box-sizing: border-box;
            background-color: #f9f9f9;
            transition: 0.3s;
        }

        input:focus, select:focus {
            outline: none;
            border-color: var(--active-red);
            background-color: #fff;
        }

        .btn-save {
            width: 100%; 
            padding: 15px; 
            background: var(--active-red);
            color: white; 
            border: none; 
            border-radius: 8px;
            font-weight: bold; 
            font-size: 1rem; 
            cursor: pointer; 
            transition: 0.3s;
            margin-top: 10px;
        }
        .btn-save:hover { background: #c32f3a; transform: translateY(-2px); }

        .btn-whatsapp {
            display: flex; align-items: center; justify-content: center;
            background: var(--success-green); color: white;
            padding: 15px; text-decoration: none; border-radius: 8px;
            font-weight: bold; gap: 10px; margin-top: 20px;
            transition: 0.3s;
        }
        .btn-whatsapp:hover { opacity: 0.9; transform: translateY(-2px); }

        .footer-links {
            text-align: center;
            margin-top: 25px;
        }

        .link-back {
            display: inline-block; 
            color: #666; 
            text-decoration: none;
            font-size: 0.95rem;
            transition: 0.3s;
        }
        .link-back:hover { color: var(--active-red); }

        .link-back i { margin-right: 5px; }

        @media (max-width: 480px) {
            .card-form { padding: 20px; }
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="logo-container">
            <h1>TEAM FENIX</h1>
        </div>

        <div class="card-form">
            <?php if ($link_invitacion == ""): ?>
                <h2><i class="fas fa-user-plus" style="color: var(--active-red);"></i> Nuevo Alumno</h2>
                <p style="color: #888; font-size: 0.85rem; text-align: center; margin-bottom: 25px;">
                    Registra los datos para generar el enlace de WhatsApp.
                </p>
                
                <form method="POST">
                    <div class="form-group">
                        <label>Nombre</label>
                        <input type="text" name="nombre" placeholder="Nombre del alumno" required>
                    </div>
                    <div class="form-group">
                        <label>Apellido</label>
                        <input type="text" name="apellido" placeholder="Apellido del alumno" required>
                    </div>
                    <div class="form-group">
                        <label>WhatsApp</label>
                        <input type="text" name="telefono" placeholder="Ej: 5493571000000" required>
                    </div>
                    <div class="form-group">
                        <label>Rango Inicial</label>
                        <select name="id_rango" required>
                            <?php if (!empty($lista_rangos)): ?>
                                <?php foreach($lista_rangos as $r): ?>
                                    <option value="<?php echo $r['id_rango']; ?>">
                                        <?php echo htmlspecialchars($r['nombre_rango']); ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <option value="1">Cinturón Blanco</option>
                            <?php endif; ?>
                        </select>
                    </div>
                    <button type="submit" class="btn-save">GENERAR INVITACIÓN</button>
                </form>
            <?php else: ?>
                <div style="text-align: center; padding: 10px 0;">
                    <div style="font-size: 3.5rem; color: var(--success-green); margin-bottom: 15px;">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <h3>¡Pre-registro Exitoso!</h3>
                    <p style="color: #666;">El alumno ha sido guardado. Ahora envía el link de inscripción:</p>
                    
                    <a href="<?php echo $link_invitacion; ?>" target="_blank" class="btn-whatsapp">
                        <i class="fab fa-whatsapp"></i> ENVIAR POR WHATSAPP
                    </a>
                    
                    <div style="margin-top: 30px; border-top: 1px solid #eee; padding-top: 20px;">
                        <a href="alta-alumno.php" style="color: var(--active-red); font-weight: bold; text-decoration: none;">
                            <i class="fas fa-plus"></i> Registrar otro alumno
                        </a>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <div class="footer-links">
            <a href="panel-admin.php" class="link-back">
                <i class="fas fa-arrow-left"></i> Volver a Alumnos
            </a>
        </div>
    </div>

</body>
</html>