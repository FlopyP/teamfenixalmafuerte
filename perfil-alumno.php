<?php
session_start();
include 'db.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: index.php");
    exit;
}
$id_usuario = $_SESSION['usuario_id'];

// --- 0. DICCIONARIO DE MESES (Para Eventos y Pagos) ---
$meses_es = [
    "January" => "Enero", "February" => "Febrero", "March" => "Marzo", "April" => "Abril",
    "May" => "Mayo", "June" => "Junio", "July" => "Julio", "August" => "Agosto",
    "September" => "Septiembre", "October" => "Octubre", "November" => "Noviembre", "December" => "Diciembre",
    1 => "Enero", 2 => "Febrero", 3 => "Marzo", 4 => "Abril", 5 => "Mayo", 6 => "Junio",
    7 => "Julio", 8 => "Agosto", 9 => "Septiembre", 10 => "Octubre", 11 => "Noviembre", 12 => "Diciembre"
];

// --- 1. OBTENER DATOS DEL ALUMNO ---
$sql = "SELECT u.*, r.nombre_rango 
        FROM usuarios u 
        LEFT JOIN rangos r ON u.id_rango = r.id_rango 
        WHERE u.id_usuario = :id";
$stmt = $conexion->prepare($sql);
$stmt->execute([':id' => $id_usuario]);
$alumno = $stmt->fetch(PDO::FETCH_ASSOC);

// --- 2. CONSULTA DE EVENTOS FUTUROS (NUEVO) ---
try {
    $stmt_eventos = $conexion->prepare("SELECT * FROM eventos WHERE fecha >= CURRENT_DATE ORDER BY fecha ASC");
    $stmt_eventos->execute();
    $lista_eventos = $stmt_eventos->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $lista_eventos = [];
}

// --- 3. PROCESAR FORMULARIO FICHA MÉDICA ---
$mensaje_exito = "";
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['actualizar_ficha'])) {

    $enlace_archivo = "No se adjuntó archivo";
    if (isset($_FILES['apto_file']) && $_FILES['apto_file']['error'] === UPLOAD_ERR_OK) {
        $extension = pathinfo($_FILES['apto_file']['name'], PATHINFO_EXTENSION);
        $nombre_archivo = "apto_" . $id_usuario . "_" . time() . "." . $extension;
        $ruta_destino = "uploads/" . $nombre_archivo;

        if (move_uploaded_file($_FILES['apto_file']['tmp_name'], $ruta_destino)) {
            $enlace_archivo = "https://tuweb.com/sistema/" . $ruta_destino;
        }
    }

    $sql_update = "UPDATE usuarios SET 
        obra_social = :os, n_socio = :ns, tel_emergencia_os = :tel_os, cardiopatias = :card,
        asma = :asma, epilepsia = :epi, diabetes = :diab, luxaciones = :lux, vih = :vih,
        otras_condiciones = :otras, grupo_sanguineo = :gs, presion_arterial = :pres,
        toma_medicacion = :toma, detalle_medicacion = :det, emergencia_nombre = :e_nom, 
        emergencia_tel = :e_tel WHERE id_usuario = :id";

    $stmt_up = $conexion->prepare($sql_update);
    $stmt_up->execute([
        ':os' => $_POST['obra_social'] ?? '',
        ':ns' => $_POST['n_socio'] ?? '',
        ':tel_os' => $_POST['tel_emergencia_os'] ?? '',
        ':card' => $_POST['cardiopatias'] ?? 'No',
        ':asma' => $_POST['asma'] ?? 'No',
        ':epi' => $_POST['epilepsia'] ?? 'No',
        ':diab' => $_POST['diabetes'] ?? 'No',
        ':lux' => $_POST['luxaciones'] ?? 'No',
        ':vih' => $_POST['vih'] ?? 'No',
        ':otras' => $_POST['otras_condiciones'] ?? '',
        ':gs' => $_POST['grupo_sanguineo'] ?? '',
        ':pres' => $_POST['presion_arterial'] ?? '',
        ':toma' => $_POST['toma_medicacion'] ?? 'No',
        ':det' => $_POST['detalle_medicacion'] ?? '',
        ':e_nom' => $_POST['emergencia_nombre'] ?? '',
        ':e_tel' => $_POST['emergencia_tel'] ?? '',
        ':id' => $id_usuario
    ]);

    // ENVÍO DE MAIL
    $para = "contacto@teamfenixalmafuerte.com.ar";
    $asunto = "Ficha Medica Actualizada - " . ($alumno['nombre'] ?? 'Alumno');
    $archivo_adjunto = $_FILES['apto_file']['tmp_name'];
    $archivo_nombre = $_FILES['apto_file']['name'];
    $separador = md5(time());

    $headers = "MIME-Version: 1.0\r\n";
    $headers .= "From: sistema@teamfenixalmafuerte.com.ar\r\n";
    $headers .= "Content-Type: multipart/mixed; boundary=\"" . $separador . "\"\r\n";

    $mensaje_body = "--" . $separador . "\r\n";
    $mensaje_body .= "Content-Type: text/html; charset=UTF-8\r\n";
    $mensaje_body .= "Content-Transfer-Encoding: 8bit\r\n\r\n";
    $mensaje_body .= "<html><body style='font-family: Arial, sans-serif; color: #333;'>
        <div style='max-width: 600px; border: 1px solid #eee; border-radius: 10px; overflow: hidden;'>
            <div style='background: #e63946; color: white; padding: 15px; text-align: center;'><h2 style='margin:0;'>Datos Actualizados</h2></div>
            <div style='padding: 20px;'>
                <p><strong>Alumno:</strong> " . ($alumno['nombre'] ?? 'N/A') . "</p>
                <p><strong>Obra Social:</strong> " . ($_POST['obra_social'] ?? 'N/A') . "</p>
                <p><strong>Emergencia:</strong> " . ($_POST['emergencia_nombre'] ?? 'N/A') . " (" . ($_POST['emergencia_tel'] ?? 'N/A') . ")</p>
                <p style='font-size: 11px; color: #888;'>Archivo físico adjunto.</p>
            </div>
        </div></body></html>\r\n";

    if (is_uploaded_file($archivo_adjunto)) {
        $contenido = file_get_contents($archivo_adjunto);
        $encoded_content = chunk_split(base64_encode($contenido));
        $mensaje_body .= "--" . $separador . "\r\n";
        $mensaje_body .= "Content-Type: application/octet-stream; name=\"" . $archivo_nombre . "\"\r\n";
        $mensaje_body .= "Content-Transfer-Encoding: base64\r\n";
        $mensaje_body .= "Content-Disposition: attachment; filename=\"" . $archivo_nombre . "\"\r\n\r\n";
        $mensaje_body .= $encoded_content . "\r\n";
    }
    $mensaje_body .= "--" . $separador . "--";

    mail($para, $asunto, $mensaje_body, $headers);
    $mensaje_exito = "¡Ficha médica actualizada y enviada!";
    
    // Recargar datos actualizados
    $stmt->execute([':id' => $id_usuario]);
    $alumno = $stmt->fetch(PDO::FETCH_ASSOC);
}

// --- 4. VARIABLES DE PROGRESO ---
$rango_actual = $alumno['nombre_rango'] ?? 'Sin Rango';
$p_formas   = (int)($alumno['progreso_formas'] ?? 0);
$p_patadas  = (int)($alumno['progreso_patadas'] ?? 0);
$p_sparring = (int)($alumno['progreso_sparring'] ?? 0);
$p_defensa  = (int)($alumno['progreso_defensa'] ?? 0);
$progreso_examen = ($p_formas + $p_patadas + $p_sparring + $p_defensa) / 4;

// --- 5. LÓGICA DE PAGOS ---
$mes_actual_num = (int)date('m');
$mes_actual_nombre = $meses_es[$mes_actual_num] . " " . date('Y');

$sql_pago_hoy = "SELECT id_pago FROM pagos WHERE id_usuario = :id AND mes_pagado = :mes_txt LIMIT 1";
$stmt_pago = $conexion->prepare($sql_pago_hoy);
$stmt_pago->execute([':id' => $id_usuario, ':mes_txt' => $mes_actual_nombre]);
$ultimo_pago_registro = $stmt_pago->fetch();

$sql_historial = "SELECT mes_pagado, monto, concepto, fecha_pago FROM pagos WHERE id_usuario = :id ORDER BY id_pago DESC";
$stmt_h = $conexion->prepare($sql_historial);
$stmt_h->execute([':id' => $id_usuario]);
$historial_pagos = $stmt_h->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel del Alumno | Team Fenix</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary: #e63946;
            --dark-bg: #0f0f0f;
            --card-bg: #1a1a1a;
            --text: #ffffff;
            --text-gray: #888;
        }

        body {
            background: var(--dark-bg);
            color: var(--text);
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            padding-bottom: 50px;
        }

        /* BARRA SUPERIOR */
        .top-bar {
            background: var(--card-bg);
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid var(--primary);
        }

        /* NAVEGACIÓN POR BOTONES */
        .profile-nav {
            display: flex;
            justify-content: flex-start;
            background: #151515;
            padding: 5px;
            overflow-x: auto;
            border-bottom: 1px solid #333;
            gap: 5px;
        }

        .nav-btn {
            background: none;
            border: none;
            color: var(--text-gray);
            padding: 12px 18px;
            cursor: pointer;
            font-size: 0.9rem;
            font-weight: 600;
            transition: 0.3s;
            white-space: nowrap;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .nav-btn i {
            font-size: 1rem;
        }

        .nav-btn:hover,
        .nav-btn.active {
            color: var(--primary);
        }

        .nav-btn.active {
            background: rgba(230, 57, 70, 0.1);
            border-radius: 8px;
        }

        .container {
            padding: 20px;
            max-width: 1100px;
            margin: auto;
        }

        /* TARJETAS Y GRID */
        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
        }

        .card {
            background: var(--card-bg);
            border-radius: 15px;
            padding: 20px;
            border: 1px solid #333;
            margin-bottom: 20px;
        }

        .card-header {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
            border-bottom: 1px solid #333;
            padding-bottom: 10px;
            font-weight: bold;
        }

        .card-header i {
            color: var(--primary);
            margin-right: 10px;
        }

        /* PROGRESO */
        .progress-bar {
            background: #333;
            border-radius: 10px;
            height: 12px;
            margin: 15px 0;
            overflow: hidden;
        }

        /* Busca tu clase .progress-fill y asegúrate de que tenga el transition */
        .progress-fill {
            background: var(--primary);
            height: 100%;
            /* Quitamos el width fijo de aquí para manejarlo dinámicamente en el HTML */
            box-shadow: 0 0 10px var(--primary);
            transition: width 0.8s ease-in-out;
        }

        /* PESTAÑAS OCULTAS */
        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
            animation: fadeIn 0.3s;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        /* BOTONES DE ACCIÓN */
        .btn-action {
            width: 100%;
            padding: 12px;
            background: #333;
            border: none;
            color: white;
            border-radius: 8px;
            cursor: pointer;
            transition: 0.3s;
            font-weight: bold;
        }

        .btn-action:hover {
            background: var(--primary);
        }

        .status-pill {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: bold;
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

        /* FORMULARIO */
        /* Estilos para el formulario responsive */
        .form-group-box {
            background: #222;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            border: 1px solid #333;
        }

        .form-subtitle {
            margin: 0 0 15px 0;
            color: var(--primary);
            font-size: 0.95rem;
            text-transform: uppercase;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .grid-form {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
        }

        .grid-checks {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            /* 2 columnas en móvil */
            gap: 10px;
        }

        /* En tablets/PC poner 3 columnas para los checks */
        @media (min-width: 600px) {
            .grid-checks {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        .field label {
            display: block;
            font-size: 0.75rem;
            color: #aaa;
            margin-bottom: 5px;
        }

        .check-item label {
            font-size: 0.8rem;
            margin-bottom: 3px;
            display: block;
        }

        select,
        input[type="text"],
        input[type="tel"],
        textarea {
            width: 100%;
            background: #111;
            border: 1px solid #444;
            color: white;
            padding: 10px;
            border-radius: 5px;
            box-sizing: border-box;
            /* Evita que el input se salga del borde */
        }

        .file-input {
            font-size: 0.8rem;
            color: #888;
        }
    </style>
</head>

<body>

    <div class="top-bar">
        <div style="font-weight: bold; color: var(--primary);">TEAM FENIX ALMAFUERTE</div>
        <a href="logout.php" style="color: var(--text-gray); text-decoration: none; font-size: 0.9rem;">
            <i class="fas fa-sign-out-alt"></i> Salir
        </a>
    </div>

    <nav class="profile-nav">
        <button class="nav-btn active" onclick="openTab(event, 'inicio')"><i class="fas fa-home"></i> Inicio</button>
        <button class="nav-btn" onclick="openTab(event, 'progreso')"><i class="fas fa-chart-line"></i> Progreso</button>
        <button class="nav-btn" onclick="openTab(event, 'pagos')"><i class="fas fa-wallet"></i> Pagos</button>
        <button class="nav-btn" onclick="openTab(event, 'informacion')"><i class="fas fa-file-medical"></i> Información</button>
        <button class="nav-btn" onclick="openTab(event, 'eventos')"><i class="fas fa-calendar-alt"></i> Eventos</button>
        <button class="nav-btn" onclick="openTab(event, 'tienda')"><i class="fas fa-shopping-bag"></i> Tienda</button>
    </nav>

    <div class="container">

        <div id="inicio" class="tab-content active">
            <div style="margin-bottom: 25px;">
                <h1 style="margin:0;">Hola, <?php echo explode(' ', $alumno['nombre'])[0]; ?>! 👋</h1>
                <p style="color: var(--text-gray);">Este es el resumen de tu actividad.</p>
            </div>

            <div class="dashboard-grid">
                <div class="card" style="text-align: center;">
                    <div class="card-header"><i class="fas fa-medal"></i> Mi Rango</div>
                    <div style="font-size: 1.5rem; font-weight: bold;"><?php echo $rango_actual; ?></div>

                    <div class="progress-bar" style="background: #222; height: 12px; border-radius: 6px; margin: 10px 0; overflow: hidden;">
                        <div class="progress-fill" style="background: var(--primary); height: 100%; width: <?php echo round($progreso_examen); ?>%; transition: width 0.5s;"></div>
                    </div>

                    <p style="font-size: 0.8rem; color: #aaa;"><?php echo round($progreso_examen); ?>% para el próximo examen</p>
                </div>
                <!-- <div class="card" style="text-align: center;">
                    <div class="card-header"><i class="fas fa-medal"></i> Mi Rango</div>
                    <div style="font-size: 1.5rem; font-weight: bold;"><?php echo $rango_actual; ?></div>
                    <div class="progress-bar">
                        <div class="progress-fill"></div>
                    </div>
                    <p style="font-size: 0.8rem; color: #aaa;"><?php echo round($progreso_examen); ?>% para el próximo examen</p>
                </div> -->

                <div class="card">
                    <div class="card-header"><i class="fas fa-wallet"></i> Estado de Cuota</div>
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <span><?php echo $mes_actual_nombre; ?></span>
                        <span class="status-pill <?php echo $ultimo_pago_registro ? 'paid' : 'pending'; ?>">
                            <?php echo $ultimo_pago_registro ? 'AL DÍA' : 'PENDIENTE'; ?>
                        </span>
                    </div>
                    <button class="btn-action" style="margin-top:20px;" onclick="openTab(null, 'pagos')">Ver historial</button>
                </div>
            </div>
        </div>

        <?php
        // Aseguramos que las variables existan para evitar el error de 0%
        $p_formas   = (int)($alumno['progreso_formas'] ?? 0);
        $p_patadas  = (int)($alumno['progreso_patadas'] ?? 0);
        $p_sparring = (int)($alumno['progreso_sparring'] ?? 0);
        $p_defensa  = (int)($alumno['progreso_defensa'] ?? 0);
        ?>
        <div id="progreso" class="tab-content">
            <div class="card">
                <div class="card-header"><i class="fas fa-tasks"></i> Detalle de Habilidades</div>
                <?php
                $habilidades = [
                    ['Formas', $p_formas],
                    ['Patadas', $p_patadas],
                    ['Sparring', $p_sparring],
                    ['Defensa', $p_defensa]
                ];
                foreach ($habilidades as $h): ?>
                    <div style="margin-bottom: 15px;">
                        <div style="display: flex; justify-content: space-between; font-size: 0.9rem; margin-bottom: 5px;">
                            <span><?php echo $h[0]; ?></span>
                            <span><?php echo $h[1]; ?>%</span>
                        </div>
                        <div style="background: #222; height: 8px; border-radius: 5px;">
                            <div style="background: var(--primary); height: 100%; width: <?php echo $h[1]; ?>%; border-radius: 5px;"></div>
                        </div>
                    </div>
                <?php endforeach; ?>
                <br>
                <a href="TU_LINK_DE_DRIVE" target="_blank" style="text-decoration: none;">
                    <button class="btn-action" style="background: #2b55cc;"><i class="fab fa-google-drive"></i> Ver Contenido de Estudio</button>
                </a>
            </div>
        </div>

        <div id="pagos" class="tab-content">
            <div class="card">
                <div class="card-header"><i class="fas fa-history"></i> Historial de Pagos</div>
                <?php if ($historial_pagos): ?>
                    <?php foreach ($historial_pagos as $p): ?>
                        <div style="display: flex; justify-content: space-between; align-items: center; padding: 12px 0; border-bottom: 1px solid #222;">
                            <div>
                                <span style="display: block; font-weight: bold; color: #fff;">
                                    <?php echo htmlspecialchars($p['concepto'] ?? 'Cuota'); ?>
                                </span>

                                <small style="color: #adb5bd; font-size: 0.8rem;">
                                    <?php echo ($p['mes_pagado'] !== 'N/A') ? htmlspecialchars($p['mes_pagado']) : ''; ?>
                                </small>
                            </div>

                            <div style="text-align: right;">
                                <span style="color: #28a745; font-weight: bold; display: block;">
                                    $<?php echo number_format($p['monto'], 0, ',', '.'); ?>
                                </span>
                                <small style="color: #555; font-size: 0.7rem;">
                                    <?php
                                    if (!empty($p['fecha_pago']) && $p['fecha_pago'] != '0000-00-00 00:00:00') {
                                        echo date('d/m/Y', strtotime($p['fecha_pago']));
                                    } else {
                                        echo "Fecha pendiente";
                                    }
                                    ?>
                                </small>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p style="color: var(--text-gray);">No hay pagos registrados.</p>
                <?php endif; ?>
            </div>
        </div>

        <div id="informacion" class="tab-content">
            <div class="card">
                <div class="card-header"><i class="fas fa-file-medical"></i> Ficha Médica Digital</div>

                <?php if (!empty($mensaje_exito)): ?>
                    <div style="background: #28a745; color: white; padding: 10px; text-align: center; margin: 10px; border-radius: 5px;">
                        <?php echo $mensaje_exito; ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="perfil-alumno.php" enctype="multipart/form-data" class="form-responsive">

                    <div class="form-group-box">
                        <h4 class="form-subtitle"><i class="fas fa-id-card"></i> Obra Social</h4>
                        <div class="grid-form">
                            <div class="field">
                                <label>Nombre Obra Social</label>
                                <input type="text" name="obra_social" placeholder="Ej: OSDE" value="<?php echo htmlspecialchars($alumno['obra_social'] ?? ''); ?>">
                            </div>
                            <div class="field">
                                <label>N° de Socio</label>
                                <input type="text" name="n_socio" placeholder="0000000000" value="<?php echo htmlspecialchars($alumno['n_socio'] ?? ''); ?>">
                            </div>
                            <div class="field">
                                <label>Tel. Emergencia OS</label>
                                <input type="tel" name="tel_emergencia_os" placeholder="0800..." value="<?php echo htmlspecialchars($alumno['tel_emergencia_os'] ?? ''); ?>">
                            </div>
                        </div>
                    </div>

                    <div class="form-group-box">
                        <h4 class="form-subtitle"><i class="fas fa-heartbeat"></i> Antecedentes Médicos</h4>
                        <div class="grid-checks">
                            <?php
                            $patologias = [
                                'cardiopatias' => 'Cardiopatias',
                                'asma' => 'Asma',
                                'epilepsia' => 'Epilepsia',
                                'diabetes' => 'Diabetes',
                                'luxaciones' => 'Luxaciones',
                                'vih' => 'VIH'
                            ];
                            foreach ($patologias as $key => $label):
                                $valor_actual = $alumno[$key] ?? 'No';
                            ?>
                                <div class="check-item">
                                    <label><?php echo $label; ?></label>
                                    <select name="<?php echo $key; ?>">
                                        <option value="No" <?php echo ($valor_actual == 'No') ? 'selected' : ''; ?>>No</option>
                                        <option value="Si" <?php echo ($valor_actual == 'Si') ? 'selected' : ''; ?>>Sí</option>
                                    </select>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <div class="field" style="margin-top:15px;">
                            <label>Otras condiciones</label>
                            <textarea name="otras_condiciones" rows="2" placeholder="Detalle cualquier otra condición..."><?php echo htmlspecialchars($alumno['otras_condiciones'] ?? ''); ?></textarea>
                        </div>
                    </div>

                    <div class="form-group-box">
                        <h4 class="form-subtitle"><i class="fas fa-stethoscope"></i> Salud General</h4>
                        <div class="grid-form">
                            <div class="field">
                                <label>Grupo Sanguíneo</label>
                                <input type="text" name="grupo_sanguineo" placeholder="Ej: A+" value="<?php echo htmlspecialchars($alumno['grupo_sanguineo'] ?? ''); ?>">
                            </div>
                            <div class="field">
                                <label>Presión Arterial</label>
                                <input type="text" name="presion_arterial" placeholder="Ej: 12/8" value="<?php echo htmlspecialchars($alumno['presion_arterial'] ?? ''); ?>">
                            </div>
                            <div class="field">
                                <label>¿Toma medicación?</label>
                                <select name="toma_medicacion" id="toma_medicacion" onchange="toggleMedicacion()">
                                    <option value="No" <?php echo ($alumno['toma_medicacion'] == 'No') ? 'selected' : ''; ?>>No</option>
                                    <option value="Si" <?php echo ($alumno['toma_medicacion'] == 'Si') ? 'selected' : ''; ?>>Sí</option>
                                </select>
                            </div>
                        </div>

                        <div id="campo_medicacion" class="field" style="<?php echo ($alumno['toma_medicacion'] == 'Si') ? 'display:block;' : 'display:none;'; ?> margin-top:10px;">
                            <label>Especifique la medicación y dosis:</label>
                            <textarea name="detalle_medicacion" rows="2"><?php echo htmlspecialchars($alumno['detalle_medicacion'] ?? ''); ?></textarea>
                        </div>
                    </div>

                    <div class="form-group-box">
                        <h4 class="form-subtitle"><i class="fas fa-phone-alt"></i> En caso de emergencia avisar a:</h4>
                        <div class="grid-form">
                            <div class="field">
                                <label>Nombre y Parentesco</label>
                                <input type="text" name="emergencia_nombre" placeholder="Ej: María (Madre)" value="<?php echo htmlspecialchars($alumno['emergencia_nombre'] ?? ''); ?>">
                            </div>
                            <div class="field">
                                <label>Teléfono de contacto</label>
                                <input type="tel" name="emergencia_tel" placeholder="2304..." value="<?php echo htmlspecialchars($alumno['emergencia_tel'] ?? ''); ?>">
                            </div>
                        </div>
                    </div>

                    <div class="form-group-box">
                        <h4 class="form-subtitle"><i class="fas fa-file-upload"></i> Apto Físico</h4>
                        <p style="font-size: 0.75rem; color: #888;">Sube una foto o PDF de tu certificado vigente.</p>
                        <input type="file" name="apto_file" class="file-input">
                    </div>

                    <button type="submit" name="actualizar_ficha" class="btn-action" style="background: #28a745;">
                        <i class="fas fa-save"></i> GUARDAR CAMBIOS
                    </button>
                </form>
            </div>
        </div>


        <div id="eventos" class="tab-content">
            <div class="card">
                <div class="card-header"><i class="fas fa-calendar-star"></i> Próximos Eventos</div>

                <?php if (empty($lista_eventos)): ?>
                    <p style="padding: 20px; text-align: center; color: #aaa;">No hay eventos programados por el momento.</p>
                <?php else: ?>
                    <?php foreach ($lista_eventos as $ev):
                        // Formateamos la fecha para que se vea más amigable (Ej: 28 de Febrero)
                        $fecha_formateada = date('d', strtotime($ev['fecha'])) . " de " . $meses_es[date('F', strtotime($ev['fecha']))];

                        // Preparamos el mensaje de WhatsApp automático
                        $mensaje_wa = urlencode("¡Hola! Me quiero anotar al evento: " . $ev['titulo'] . " del día " . $fecha_formateada);
                    ?>
                        <div style="padding: 15px; background: #222; border-radius: 10px; border-left: 4px solid var(--primary); margin-bottom: 15px;">
                            <span style="font-size: 0.7rem; color: var(--primary); font-weight: bold; text-transform: uppercase;">
                                <?php echo htmlspecialchars($ev['tipo']); ?>
                            </span>
                            <h4 style="margin: 5px 0;"><?php echo htmlspecialchars($ev['titulo']); ?></h4>
                            <p style="font-size: 0.8rem; color: #aaa; margin-bottom: 10px;">
                                <i class="fas fa-calendar-day"></i> Fecha: <?php echo $fecha_formateada; ?>
                                <?php if (!empty($ev['descripcion'])): ?>
                                    <br><i class="fas fa-info-circle"></i> <?php echo htmlspecialchars($ev['descripcion']); ?>
                                <?php endif; ?>
                            </p>

                            <button class="btn-action" style="width: auto; padding: 8px 15px; font-size: 0.8rem; background: #25d366; border:none; border-radius: 5px; color:white; cursor:pointer;"
                                onclick="window.location.href='https://wa.me/+5491135884154?text=<?php echo $mensaje_wa; ?>'">
                                <i class="fab fa-whatsapp"></i> Anotarme vía WhatsApp
                            </button>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>

            </div>
        </div>

        <div id="tienda" class="tab-content">
            <div class="card" style="text-align: center;">
                <div class="card-header"><i class="fas fa-shopping-bag"></i> Tienda Team Fenix</div>
                <p>Reserva tu mercancía oficial y retírala en el dojo.</p>
                <button class="btn-action" onclick="window.location.href='https://teamfenixalmafuerte.com.ar/tienda.html'">Ir a la Tienda Web</button>
            </div>
        </div>

    </div>

    <script>
        function openTab(evt, tabName) {
            var i, tabcontent, tablinks;
            tabcontent = document.getElementsByClassName("tab-content");
            for (i = 0; i < tabcontent.length; i++) {
                tabcontent[i].classList.remove("active");
            }
            tablinks = document.getElementsByClassName("nav-btn");
            for (i = 0; i < tablinks.length; i++) {
                tablinks[i].classList.remove("active");
            }
            document.getElementById(tabName).classList.add("active");

            if (evt) {
                evt.currentTarget.classList.add("active");
            } else {
                // Si llamamos a la función manualmente (ej. desde el botón "ver historial")
                document.querySelector(`button[onclick*='${tabName}']`).classList.add("active");
            }
        }
    </script>

    <script>
        function toggleMedicacion() {
            var select = document.getElementById("toma_medicacion");
            var campo = document.getElementById("campo_medicacion");
            campo.style.display = (select.value === "Si") ? "block" : "none";
        }
    </script>

</body>

</html>