<?php
session_start();
include 'db.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] != 1) {
    header("Location: index.php");
    exit;
}

$id_alumno = $_GET['id'] ?? null;

if (!$id_alumno) {
    header("Location: panel-admin.php");
    exit;
}

// 1. Obtener datos del alumno
try {
    $stmt = $conexion->prepare("SELECT nombre, apellido, id_rango FROM usuarios WHERE id_usuario = ?");
    $stmt->execute([$id_alumno]);
    $alumno = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$alumno) {
        die("Alumno no encontrado.");
    }

    // 2. Obtener todos los rangos disponibles
    $rangos = $conexion->query("SELECT * FROM rangos ORDER BY id_rango ASC")->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}

// 3. Procesar el cambio
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nuevo_rango = $_POST['id_rango'];
    try {
        $update = $conexion->prepare("UPDATE usuarios SET id_rango = ? WHERE id_usuario = ?");
        if ($update->execute([$nuevo_rango, $id_alumno])) {
            header("Location: panel-admin.php?res=ok");
            exit;
        }
    } catch (PDOException $e) {
        $error = "Error al actualizar: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Actualizar Rango - Team Fenix</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --dark-bg: #1a1c1e;
            --card-bg: #2c3034;
            --active-red: #e63946;
            --text-main: #ffffff;
            --text-gray: #adb5bd;
        }

        body {
            font-family: 'Segoe UI', Roboto, sans-serif;
            margin: 0;
            background-color: var(--dark-bg);
            color: var(--text-main);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 20px;
        }

        .card-form {
            background: var(--card-bg);
            width: 100%;
            max-width: 450px;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
            text-align: center;
            box-sizing: border-box;
            border: 1px solid #3f4448;
        }

        .icon-header {
            font-size: 3rem;
            color: var(--active-red);
            margin-bottom: 10px;
        }

        h2 {
            margin: 0 0 25px 0;
            font-size: 1.8rem;
            font-weight: 600;
        }

        .info-alumno {
            background: rgba(255, 255, 255, 0.05);
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-left: 4px solid var(--active-red);
        }

        .info-alumno p {
            margin: 0 10px;
            color: white;
            font-size: 0.9rem;
        }

        .info-alumno strong {
            color: white;
            font-size: 1.1rem;
            display: block;
            margin-top: 5px;
        }

        /* .info-alumno {
            background: rgba(255, 255, 255, 0.05);
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 25px;
            border: 1px dashed #555;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .info-alumno i { color: var(--text-gray); }
        .info-alumno strong { font-size: 1.1rem; color: #fff; } */

        .form-group {
            text-align: left;
            margin-bottom: 25px;
        }

        .form-group label {
            display: block;
            margin-bottom: 10px;
            color: var(--text-gray);
            font-size: 0.95rem;
        }

        select {
            width: 100%;
            padding: 12px;
            border: 1px solid #444;
            border-radius: 8px;
            font-size: 1rem;
            background-color: #1a1c1e;
            color: white;
            outline: none;
            transition: 0.3s;
        }

        select:focus {
            border-color: var(--active-red);
        }

        .btn-update {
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
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            text-transform: uppercase;
        }

        .btn-update:hover {
            background: #c32f3a;
            transform: translateY(-2px);
        }

        .cancel-link {
            margin-top: 25px;
            display: block;
            text-decoration: none;
            color: var(--text-gray);
            font-size: 0.9rem;
            transition: 0.3s;
        }

        .cancel-link:hover {
            color: var(--active-red);
        }

        @media (max-width: 480px) {
            .card-form {
                padding: 30px 20px;
            }
        }
    </style>
</head>

<body>

    <div class="card-form">
        <div class="icon-header">
            <i class="fas fa-medal"></i>
        </div>
        <h2>Actualizar Rango</h2>

        <div class="info-alumno">
                <p>Alumno seleccionado</p>
                <strong><?php echo htmlspecialchars($alumno['nombre'] . " " . $alumno['apellido']); ?></strong>
        </div>

        <form method="POST">
            <div class="form-group">
                <label>Selecciona el nuevo rango:</label>
                <select name="id_rango" required>
                    <?php foreach ($rangos as $r): ?>
                        <option value="<?php echo $r['id_rango']; ?>" <?php echo ($r['id_rango'] == $alumno['id_rango']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($r['nombre_rango']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <button type="submit" class="btn-update">
                <i class="fas fa-sync-alt"></i> ACTUALIZAR AHORA
            </button>
        </form>

        <a href="panel-admin.php" class="cancel-link">
            <i class="fas fa-times-circle"></i> Cancelar y Volver
        </a>
    </div>

</body>

</html>