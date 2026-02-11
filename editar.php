<?php
session_start();
include 'db.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] != 1) {
    header("Location: index.php");
    exit;
}

$id_alumno = $_GET['id'] ?? null;
if (!$id_alumno) { header("Location: panel-admin.php"); exit; }

// Obtener datos actuales del alumno
$stmt = $conexion->prepare("SELECT * FROM usuarios WHERE id_usuario = ?");
$stmt->execute([$id_alumno]);
$u = $stmt->fetch(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $dni = $_POST['dni'];
    $telefono = $_POST['telefono'];
    $email = $_POST['email'];
    
    // Nuevos campos de progreso
    $p_formas = $_POST['progreso_formas'] ?? 0;
    $p_patadas = $_POST['progreso_patadas'] ?? 0;
    $p_sparring = $_POST['progreso_sparring'] ?? 0;
    $p_defensa = $_POST['progreso_defensa'] ?? 0;

    $sql = "UPDATE usuarios SET nombre=?, apellido=?, dni=?, telefono=?, email=?, 
            progreso_formas=?, progreso_patadas=?, progreso_sparring=?, progreso_defensa=? 
            WHERE id_usuario=?";
    $stmt = $conexion->prepare($sql);
    
    if ($stmt->execute([$nombre, $apellido, $dni, $telefono, $email, $p_formas, $p_patadas, $p_sparring, $p_defensa, $id_alumno])) {
        header("Location: panel-admin.php?msj=editado");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Alumno | Team Fenix</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary: #e63946;
            --dark-bg: #121212;
            --card-bg: #1e1e1e;
            --text-light: #e0e0e0;
            --input-bg: #2a2a2a;
        }

        body {
            background-color: var(--dark-bg);
            color: var(--text-light);
            font-family: 'Segoe UI', Roboto, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            padding: 20px 0;
        }

        .container {
            width: 100%;
            max-width: 500px;
            padding: 20px;
        }

        .edit-card {
            background: var(--card-bg);
            border-radius: 15px;
            padding: 35px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
            border-top: 4px solid var(--primary);
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        .header i {
            font-size: 3rem;
            color: var(--primary);
            margin-bottom: 10px;
        }

        .header h2 {
            margin: 0;
            text-transform: uppercase;
            letter-spacing: 2px;
            font-size: 1.5rem;
        }

        h3 {
            color: var(--primary);
            font-size: 1rem;
            text-transform: uppercase;
            border-bottom: 1px solid #333;
            padding-bottom: 8px;
            margin: 30px 0 20px;
        }

        .form-group {
            margin-bottom: 20px;
            position: relative;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-size: 0.85rem;
            color: #888;
            text-transform: uppercase;
        }

        .form-group i {
            position: absolute;
            left: 12px;
            top: 36px;
            color: var(--primary);
        }

        .form-group input:not([type="range"]) {
            width: 100%;
            background: var(--input-bg);
            border: 1px solid #333;
            padding: 12px 12px 12px 40px;
            border-radius: 8px;
            color: white;
            font-size: 1rem;
            transition: all 0.3s ease;
            box-sizing: border-box;
        }

        .form-group input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 8px rgba(230, 57, 70, 0.3);
        }

        /* Estilos para los Sliders de Progreso */
        .range-container {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        input[type="range"] {
            flex-grow: 1;
            accent-color: var(--primary);
            cursor: pointer;
        }

        .range-val {
            min-width: 35px;
            font-weight: bold;
            color: var(--primary);
        }

        .btn-container {
            margin-top: 30px;
        }

        .btn-save {
            width: 100%;
            background: var(--primary);
            color: white;
            border: none;
            padding: 14px;
            border-radius: 8px;
            font-weight: bold;
            text-transform: uppercase;
            cursor: pointer;
            transition: transform 0.2s, background 0.3s;
            font-size: 1rem;
        }

        .btn-save:hover {
            background: #c12e3a;
            transform: translateY(-2px);
        }

        .btn-cancel {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #666;
            text-decoration: none;
            font-size: 0.9rem;
        }

        .required::after {
            content: " *";
            color: var(--primary);
        }
    </style>
</head>
<body>

<div class="container">
    <div class="edit-card">
        <div class="header">
            <i class="fas fa-user-edit"></i>
            <h2>Perfil del Alumno</h2>
        </div>

        <form method="POST">
            <div class="form-group">
                <label class="required">Nombre</label>
                <i class="fas fa-user"></i>
                <input type="text" name="nombre" value="<?php echo htmlspecialchars($u['nombre']); ?>" required>
            </div>

            <div class="form-group">
                <label class="required">Apellido</label>
                <i class="fas fa-id-card-alt"></i>
                <input type="text" name="apellido" value="<?php echo htmlspecialchars($u['apellido']); ?>" required>
            </div>

            <div class="form-group">
                <label>DNI / Documento</label>
                <i class="fas fa-fingerprint"></i>
                <input type="text" name="dni" value="<?php echo htmlspecialchars($u['dni']); ?>">
            </div>

            <div class="form-group">
                <label>WhatsApp / Teléfono</label>
                <i class="fab fa-whatsapp"></i>
                <input type="text" name="telefono" value="<?php echo htmlspecialchars($u['telefono']); ?>">
            </div>

            <div class="form-group">
                <label>Correo Electrónico</label>
                <i class="fas fa-envelope"></i>
                <input type="email" name="email" value="<?php echo htmlspecialchars($u['email']); ?>">
            </div>

            <h3>Habilidades de Taekwondo</h3>

            <?php
            $habilidades = [
                'progreso_formas' => ['Formas', 'fas fa-khanda'],
                'progreso_patadas' => ['Patadas', 'fas fa-shoe-prints'],
                'progreso_sparring' => ['Sparring', 'fas fa-bolt'],
                'progreso_defensa' => ['Defensa Personal', 'fas fa-shield-alt']
            ];

            foreach ($habilidades as $campo => $info): ?>
                <div class="form-group">
                    <label><?php echo $info[0]; ?></label>
                    <div class="range-container">
                        <input type="range" name="<?php echo $campo; ?>" min="0" max="100" 
                               value="<?php echo $u[$campo] ?? 0; ?>" 
                               oninput="document.getElementById('val_<?php echo $campo; ?>').innerText = this.value">
                        <span class="range-val"><span id="val_<?php echo $campo; ?>"><?php echo $u[$campo] ?? 0; ?></span>%</span>
                    </div>
                </div>
            <?php endforeach; ?>

            <div class="btn-container">
                <button type="submit" class="btn-save">Actualizar Datos</button>
                <a href="panel-admin.php" class="btn-cancel">Volver al Panel Administrativo</a>
            </div>
        </form>
    </div>
</div>

</body>
</html>