<?php
session_start();
include 'db.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] != 1) {
    header("Location: index.php");
    exit;
}

$id_seleccionado = isset($_GET['id_alumno']) ? $_GET['id_alumno'] : '';

try {
    // 1. Obtener historial de pagos (Corregido para evitar errores de fecha)
    $sql_pagos = "SELECT p.*, u.nombre, u.apellido 
                  FROM pagos p 
                  JOIN usuarios u ON p.id_usuario = u.id_usuario 
                  ORDER BY p.fecha_pago DESC, p.id_pago DESC LIMIT 8";
    $stmt_pagos = $conexion->prepare($sql_pagos);
    $stmt_pagos->execute();
    $pagos = $stmt_pagos->fetchAll(PDO::FETCH_ASSOC);

    // 2. Obtener alumnos activos
    $sql_alumnos = "SELECT id_usuario, nombre, apellido FROM usuarios WHERE id_rol = 2 AND estado = 'activo' ORDER BY nombre ASC";
    $stmt_alumnos = $conexion->prepare($sql_alumnos);
    $stmt_alumnos->execute();
    $lista_alumnos = $stmt_alumnos->fetchAll(PDO::FETCH_ASSOC);

    // 3. Calcular el total recaudado del mes actual (Solo fechas válidas)
    $sql_total = "SELECT SUM(monto) as total_mes FROM pagos 
                  WHERE MONTH(fecha_pago) = MONTH(CURRENT_DATE()) 
                  AND YEAR(fecha_pago) = YEAR(CURRENT_DATE())
                  AND (fecha_pago IS NOT NULL AND fecha_pago != '0000-00-00 00:00:00')";
    $stmt_total = $conexion->prepare($sql_total);
    $stmt_total->execute();
    $resultado_total = $stmt_total->fetch(PDO::FETCH_ASSOC);
    $total_recaudado = $resultado_total['total_mes'] ?? 0;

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
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
            margin-bottom: 25px;
        }

        h2 { text-align: center; margin-bottom: 25px; font-weight: 600; }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; color: var(--text-gray); font-size: 0.9rem; }

        select, input {
            width: 100%; padding: 12px; border-radius: 8px; background: #1a1c1e;
            color: white; border: 1px solid #444; font-size: 1rem; box-sizing: border-box; outline: none;
        }

        select:focus, input:focus { border-color: var(--active-red); }

        .btn-submit {
            width: 100%; padding: 15px; background: var(--success-green); color: white;
            border: none; border-radius: 8px; font-weight: bold; cursor: pointer;
            font-size: 1rem; transition: 0.3s; text-transform: uppercase;
        }

        .btn-submit:hover { background: #008f70; transform: translateY(-2px); }

        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { text-align: left; color: var(--text-gray); font-size: 0.75rem; padding: 10px; border-bottom: 1px solid #444; }
        td { padding: 12px 10px; border-bottom: 1px solid #383c40; font-size: 0.85rem; }

        .monto { color: var(--success-green); font-weight: bold; }
        .badge-concepto {
            font-size: 0.7rem; background: #444; padding: 2px 6px; border-radius: 4px;
            color: var(--text-gray); margin-right: 5px;
        }

        .alert { padding: 15px; border-radius: 8px; margin-bottom: 20px; text-align: center; font-weight: bold; }
        .alert-success { background: var(--success-green); color: white; }
        .alert-delete { background: var(--active-red); color: white; }
        .back-link { display: block; text-align: center; margin-top: 20px; color: var(--text-gray); text-decoration: none; font-size: 0.9rem; }
        .back-link:hover { color: var(--active-red); }
    </style>
</head>

<body>
    <div class="container">
        <?php if (isset($_GET['status']) && $_GET['status'] == 'success'): ?>
            <div class="alert alert-success">¡Pago registrado con éxito!</div>
        <?php endif; ?>

        <?php if (isset($_GET['delete']) && $_GET['delete'] == 'success'): ?>
            <div class="alert alert-delete">Pago eliminado correctamente.</div>
        <?php endif; ?>

        <div class="card">
            <h2><i class="fas fa-money-bill-wave" style="color: var(--active-red);"></i> Registrar Pago</h2>
            <form action="guardar-pago.php" method="POST">
                <div class="form-group">
                    <label>Alumno</label>
                    <select name="id_usuario" required>
                        <option value="">Seleccionar alumno...</option>
                        <?php foreach ($lista_alumnos as $al): ?>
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

                <div class="form-group">
                    <label>Mes Correspondiente (Solo para Cuotas)</label>
                    <select name="mes_pagado">
                        <option value="N/A">No aplica (Otro concepto)</option>
                        <?php
                        $meses_nombres = [1=>"Enero", 2=>"Febrero", 3=>"Marzo", 4=>"Abril", 5=>"Mayo", 6=>"Junio", 7=>"Julio", 8=>"Agosto", 9=>"Septiembre", 10=>"Octubre", 11=>"Noviembre", 12=>"Diciembre"];
                        for ($i = -1; $i <= 2; $i++) {
                            $tiempo = strtotime("$i month");
                            $nombre_completo = $meses_nombres[(int)date('m', $tiempo)] . " " . date('Y', $tiempo);
                            $selected = ($i == 0) ? 'selected' : '';
                            echo "<option value='$nombre_completo' $selected>$nombre_completo</option>";
                        }
                        ?>
                    </select>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div class="form-group">
                        <label>Concepto</label>
                        <select name="concepto">
                            <option value="Cuota">Cuota Mensual</option>
                            <option value="Indumentaria">Indumentaria</option>
                            <option value="Eventos">Eventos</option>
                            <option value="Protecciones">Protecciones</option>
                            <option value="Accesorios">Accesorios</option>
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
            <div style="background: rgba(0, 168, 132, 0.1); border: 1px solid var(--success-green); padding: 15px; border-radius: 10px; margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <?php 
                    $meses_es = ["January"=>"Enero", "February"=>"Febrero", "March"=>"Marzo", "April"=>"Abril", "May"=>"Mayo", "June"=>"Junio", "July"=>"Julio", "August"=>"Agosto", "September"=>"Septiembre", "October"=>"Octubre", "November"=>"Noviembre", "December"=>"Diciembre"];
                    $mes_nombre = $meses_es[date('F')];
                    ?>
                    <span style="color: var(--text-gray); font-size: 0.75rem; text-transform: uppercase; font-weight: bold;">Recaudación de <?php echo $mes_nombre; ?></span>
                    <h2 style="margin: 5px 0 0 0; color: var(--success-green); font-size: 1.8rem; text-align: left;">$<?php echo number_format($total_recaudado, 0, ',', '.'); ?></h2>
                </div>
                <i class="fas fa-wallet" style="font-size: 2rem; color: var(--success-green); opacity: 0.5;"></i>
            </div>

            <div style="text-align: right; margin-bottom: 10px;">
                <a href="exportar-pagos.php" class="btn-submit" style="background: #1d6f42; text-decoration: none; padding: 8px 15px; font-size: 0.8rem; display: inline-block; width: auto;">
                    <i class="fas fa-file-excel"></i> Descargar Reporte
                </a>
            </div>

            <h3 style="margin-top:0; font-size: 1rem;"><i class="fas fa-history"></i> Últimos Movimientos</h3>
            <table>
                <thead>
                    <tr>
                        <th>Alumno</th>
                        <th>Concepto / Detalle</th>
                        <th>Monto</th>
                        <th style="text-align: center;">Acción</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($pagos as $p): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($p['nombre']); ?></td>
                            <td>
                                <span class="badge-concepto"><?php echo htmlspecialchars($p['concepto'] ?? 'Cuota'); ?></span>
                                <br><small style="color:var(--text-gray)">
                                    <?php 
                                    // Evitar la fecha de 1969 si es inválida
                                    if (!empty($p['fecha_pago']) && $p['fecha_pago'] != '0000-00-00 00:00:00') {
                                        echo date('d/m/Y', strtotime($p['fecha_pago']));
                                    } else {
                                        echo $p['mes_pagado']; 
                                    }
                                    ?>
                                </small>
                            </td>
                            <td class="monto">$<?php echo number_format($p['monto'], 0, ',', '.'); ?></td>
                            <td style="text-align: center;">
                                <a href="eliminar-pago.php?id=<?php echo $p['id_pago']; ?>" style="color: var(--active-red); font-size: 1.1rem;" onclick="return confirm('¿Estás seguro de eliminar este pago?')">
                                    <i class="fas fa-trash-alt"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <a href="panel-admin.php" class="back-link"><i class="fas fa-arrow-left"></i> Volver a Alumnos</a>
    </div>
</body>
</html>