<?php
session_start();
include 'db.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] != 1) {
    header("Location: index.php");
    exit;
}

$id_seleccionado = isset($_GET['id_alumno']) ? $_GET['id_alumno'] : '';

try {
    // 1. Obtener historial de pagos
    $sql_pagos = "SELECT p.*, u.nombre, u.apellido 
                  FROM pagos p 
                  JOIN usuarios u ON p.id_usuario = u.id_usuario 
                  ORDER BY p.fecha_pago DESC LIMIT 8";
    $stmt_pagos = $conexion->prepare($sql_pagos);
    $stmt_pagos->execute();
    $pagos = $stmt_pagos->fetchAll(PDO::FETCH_ASSOC);

    // 2. Obtener alumnos (Corregido: id_rol en lugar de rol)
    $sql_alumnos = "SELECT id_usuario, nombre, apellido FROM usuarios WHERE id_rol = 2 AND estado = 'activo' ORDER BY nombre ASC";
    $stmt_alumnos = $conexion->prepare($sql_alumnos);
    $stmt_alumnos->execute();
    $lista_alumnos = $stmt_alumnos->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("<div style='color:white; background:red; padding:20px;'>Error de base de datos: " . $e->getMessage() . "</div>");
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Pagos - Team Fenix</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --dark-bg: #1a1c1e;
            --card-bg: #2c3034;
            --active-red: #e63946;
            --text-main: #ffffff;
            --text-gray: #adb5bd;
            --success-green: #00a884;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: var(--dark-bg);
            color: var(--text-main);
            margin: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            min-height: 100vh;
            padding: 40px 20px;
        }

        .container { width: 100%; max-width: 600px; }

        .card {
            background: var(--card-bg);
            padding: 30px;
            border-radius: 15px;
            border: 1px solid #3f4448;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
            margin-bottom: 25px;
        }

        h2 { text-align: center; margin-bottom: 25px; font-weight: 600; }

        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; color: var(--text-gray); font-size: 0.9rem; }

        select, input {
            width: 100%;
            padding: 12px;
            border-radius: 8px;
            background: #1a1c1e;
            color: white;
            border: 1px solid #444;
            font-size: 1rem;
            box-sizing: border-box;
            outline: none;
        }

        select:focus, input:focus { border-color: var(--active-red); }

        .btn-submit {
            width: 100%;
            padding: 15px;
            background: var(--success-green);
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            font-size: 1rem;
            transition: 0.3s;
            text-transform: uppercase;
        }

        .btn-submit:hover { background: #008f70; transform: translateY(-2px); }

        /* Tabla minimalista */
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { text-align: left; color: var(--text-gray); font-size: 0.75rem; padding: 10px; border-bottom: 1px solid #444; }
        td { padding: 12px 10px; border-bottom: 1px solid #383c40; font-size: 0.85rem; }
        .monto { color: var(--success-green); font-weight: bold; }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: var(--text-gray);
            text-decoration: none;
            font-size: 0.9rem;
        }

        .back-link:hover { color: var(--active-red); }
    </style>
</head>
<body>

<div class="container">
    <div class="card">
        <h2><i class="fas fa-money-bill-wave" style="color: var(--active-red);"></i> Registrar Pago</h2>
        
        <form action="guardar-pago.php" method="POST">
            <div class="form-group">
                <label>Alumno</label>
                <select name="id_usuario" required>
                    <option value="">Seleccionar alumno...</option>
                    <?php foreach($lista_alumnos as $al): ?>
                        <option value="<?php echo $al['id_usuario']; ?>" <?php echo ($id_seleccionado == $al['id_usuario']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($al['nombre'] . " " . $al['apellido']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Monto a Cobrar</label>
                <input type="number" name="monto" placeholder="Ej: 5000" required>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                <div class="form-group">
                    <label>Mes</label>
                    <select name="mes_pagado">
                        <option>Enero 2026</option>
                        <option selected>Febrero 2026</option>
                        <option>Marzo 2026</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Método</label>
                    <select name="metodo_pago">
                        <option value="Efectivo">Efectivo</option>
                        <option value="Transferencia">Transferencia</option>
                    </select>
                </div>
            </div>

            <button type="submit" class="btn-submit">Registrar Ahora</button>
        </form>
    </div>

    <div class="card" style="padding: 20px;">
        <h3 style="margin-top:0; font-size: 1rem;"><i class="fas fa-history"></i> Últimos Pagos</h3>
        <table>
            <thead>
                <tr>
                    <th>Alumno</th>
                    <th>Mes</th>
                    <th>Monto</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($pagos as $p): ?>
                <tr>
                    <td><?php echo htmlspecialchars($p['nombre']); ?></td>
                    <td><?php echo htmlspecialchars($p['mes_pagado']); ?></td>
                    <td class="monto">$<?php echo number_format($p['monto'], 0, ',', '.'); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <a href="panel-admin.php" class="back-link">
        <i class="fas fa-arrow-left"></i> Volver a Alumnos
    </a>
</div>

</body>
</html>