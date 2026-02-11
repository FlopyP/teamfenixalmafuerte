<?php
session_start();
include 'db.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] != 2) {
    header("Location: index.php");
    exit;
}

$id_usuario = $_SESSION['usuario_id'];

// 1. Obtener datos del alumno + EL NOMBRE DEL RANGO (Relacionando tablas)
$sql = "SELECT u.*, r.nombre_rango 
        FROM usuarios u 
        LEFT JOIN rangos r ON u.id_rango = r.id_rango 
        WHERE u.id_usuario = :id";
$stmt = $conexion->prepare($sql);
$stmt->execute([':id' => $id_usuario]);
$alumno = $stmt->fetch(PDO::FETCH_ASSOC);

// Definimos el rango actual basado en la base de datos
// Si por alguna razón no tiene, por defecto será "Cinturón Blanco"
$rango_actual = $alumno['nombre_rango'] ?? "Cinturón Blanco";

// 2. LÓGICA DE DEUDA: Verificar si pagó el mes actual
$anio_actual = date('Y');
$sql_check = "SELECT fecha_pago FROM pagos WHERE id_usuario = :id AND mes_pagado LIKE :mes_anio LIMIT 1";
$stmt_check = $conexion->prepare($sql_check);
$stmt_check->execute([
    ':id' => $id_usuario,
    ':mes_anio' => "%$anio_actual%"
]);
$ultimo_pago_registro = $stmt_check->fetch(PDO::FETCH_ASSOC);

// 3. Obtener historial de pagos
$sql_historial = "SELECT * FROM pagos WHERE id_usuario = :id ORDER BY fecha_pago DESC LIMIT 4";
$stmt_h = $conexion->prepare($sql_historial);
$stmt_h->execute([':id' => $id_usuario]);
$historial_pagos = $stmt_h->fetchAll(PDO::FETCH_ASSOC);

// Progreso (Esto lo haremos dinámico más adelante)
$progreso_examen = 65;
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel del Alumno | Team Fenix Almafuerte</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary: #e63946;
            --dark-bg: #0f0f0f;
            --card-bg: #1a1a1a;
            --text: #ffffff;
        }

        body {
            background: var(--dark-bg);
            color: var(--text);
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            padding-bottom: 50px;
        }

        .top-bar {
            background: var(--card-bg);
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid var(--primary);
        }

        .container {
            padding: 20px;
            max-width: 1100px;
            margin: auto;
        }

        /* Grid System */
        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
        }

        /* Cards */
        .card {
            background: var(--card-bg);
            border-radius: 15px;
            padding: 20px;
            border: 1px solid #333;
        }

        .card-header {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
            border-bottom: 1px solid #333;
            padding-bottom: 10px;
        }

        .card-header i {
            color: var(--primary);
            margin-right: 10px;
            font-size: 1.2rem;
        }

        /* Sección Rango */
        .rank-box {
            text-align: center;
            background: linear-gradient(45deg, #1a1a1a, #2a2a2a);
            border: 2px solid #444;
        }

        .progress-bar {
            background: #333;
            border-radius: 10px;
            height: 10px;
            margin: 15px 0;
            overflow: hidden;
        }

        .progress-fill {
            background: var(--primary);
            height: 100%;
            width: <?php echo $progreso_examen; ?>;
            box-shadow: 0 0 10px var(--primary);
        }

        /* Estados de Pago */
        .status-pill {
            padding: 5px 15px;
            border-radius: 20px;
            font-weight: bold;
            font-size: 0.8rem;
        }

        .paid {
            background: rgba(40, 167, 69, 0.2);
            color: #28a745;
            border: 1px solid #28a745;
        }

        .pending {
            background: rgba(230, 57, 70, 0.2);
            color: var(--primary);
            border: 1px solid var(--primary);
        }

        /* Botones Rápidos */
        .btn-action {
            width: 100%;
            padding: 12px;
            background: #333;
            border: none;
            color: white;
            border-radius: 8px;
            margin-top: 10px;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-action:hover {
            background: var(--primary);
        }

        .event-item {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #222;
            font-size: 0.9rem;
        }

        .logout-link {
            color: #888;
            text-decoration: none;
            font-size: 0.9rem;
        }
    </style>
</head>

<body>

    <div class="top-bar">
        <div style="font-weight: bold; color: var(--primary);">Team Fenix Almafuerte</div>
        <a href="logout.php" class="logout-link"><i class="fas fa-sign-out-alt"></i> Salir</a>
    </div>

    <div class="container">
        <div style="margin-bottom: 30px;">
            <h1 style="margin:0;">Hola, <?php echo explode(' ', $alumno['nombre'])[0]; ?>! 👋</h1>
            <p style="color: #888;">Bienvenido de nuevo.</p>
        </div>

        <div class="dashboard-grid">

            <div class="card rank-box">
                <div class="card-header"><i class="fas fa-medal"></i> Mi Progreso</div>
                <div style="font-size: 1.5rem; font-weight: bold;"><?php echo $rango_actual; ?></div>
                <div class="progress-bar">
                    <div class="progress-fill" style="width: <?php echo $progreso_examen; ?>%;"></div>
                </div>
                <p style="font-size: 0.8rem; color: #aaa;">Camino a tu próximo nivel</p>
            </div>

            <div class="card">
                <div class="card-header"><i class="fas fa-wallet"></i> Estado de Cuota</div>
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <span><?php echo date('M Y'); ?></span>
                    <?php if ($ultimo_pago_registro): ?>
                        <span class="status-pill paid">AL DÍA</span>
                    <?php else: ?>
                        <span class="status-pill pending">PENDIENTE</span>
                    <?php endif; ?>
                </div>

                <p style="font-size: 0.8rem; color: #888; margin-top: 15px;">
                    <?php
                    echo $ultimo_pago_registro
                        ? "Último pago: " . date('d/m/Y', strtotime($ultimo_pago_registro['fecha_pago']))
                        : "No se registran pagos este mes.";
                    ?>
                </p>

                <button class="btn-action" onclick="toggleHistorial()">Ver Historial de Pagos</button>

                <div id="lista-historial" style="display: none; margin-top: 20px; border-top: 1px solid #333; padding-top: 15px;">
                    <h4 style="font-size: 0.8rem; color: var(--primary); margin-bottom: 10px;">ÚLTIMOS 4 MESES</h4>
                    <?php if (count($historial_pagos) > 0): ?>
                        <?php foreach ($historial_pagos as $p): ?>
                            <div style="display: flex; justify-content: space-between; font-size: 0.85rem; padding: 8px 0; border-bottom: 1px solid #222;">
                                <span><?php echo $p['mes_pagado']; ?></span>
                                <span style="color: #28a745;">$<?php echo number_format($p['monto'], 0, ',', '.'); ?></span>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p style="font-size: 0.8rem; color: #666;">Sin historial disponible.</p>
                    <?php endif; ?>
                </div>
            </div>

            <div class="card">
                <div class="card-header"><i class="fas fa-calendar-alt"></i> Próximos Eventos</div>
                <div class="event-item">
                    <span>1° Examen del 2026</span>
                    <span style="color: var(--primary);">28 Feb</span>
                </div>
                <div class="event-item">
                    <span>2° Examen del año</span>
                    <span style="color: var(--primary);">Abril</span>
                </div>
                <button class="btn-action">Ver Calendario Completo</button>
            </div>

            <div class="card">
                <div class="card-header"><i class="fas fa-shopping-bag"></i> Team Fenix Shop</div>
                <div style="display: flex; gap: 10px;">
                    <div style="flex:1; background:#222; border-radius:10px; padding:10px; text-align:center;">
                        <i class="fas fa-tshirt" style="font-size: 2rem; margin-bottom:5px;"></i>
                        <div style="font-size: 0.7rem;">Remera Oficial</div>
                    </div>
                    <div style="flex:1; background:#222; border-radius:10px; padding:10px; text-align:center;">
                        <i class="fas fa-hand-fist" style="font-size: 2rem; margin-bottom:5px;"></i>
                        <div style="font-size: 0.7rem;">Guantines</div>
                    </div>
                </div>
                <button class="btn-action" style="background: var(--primary);" href="tienda.html">Ir a la Tienda</button>
            </div>
        </div>
        <div id="modal-pagos" style="display:none; margin-top: 20px;" class="card">
            <div class="card-header">
                <i class="fas fa-history"></i> Mis Pagos Registrados
                <span onclick="this.parentElement.parentElement.style.display='none'" style="margin-left:auto; cursor:pointer;">&times;</span>
            </div>
            <table style="width: 100%; color: #888; font-size: 0.9rem; border-collapse: collapse;">
                <?php foreach ($historial_pagos as $p): ?>
                    <tr style="border-bottom: 1px solid #333;">
                        <td style="padding: 10px 0;"><?php echo date('d/m/Y', strtotime($p['fecha_pago'])); ?></td>
                        <td style="color: #fff;"><?php echo $p['mes_pagado']; ?></td>
                        <td style="color: #28a745; font-weight: bold;">$<?php echo number_format($p['monto'], 0); ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>
    </div>

    <script>
        function toggleHistorial() {
            var x = document.getElementById("lista-historial");
            if (x.style.display === "none") {
                x.style.display = "block";
            } else {
                x.style.display = "none";
            }
        }
    </script>

</body>

</html>