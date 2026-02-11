<?php
session_start();
include 'db.php';

// 1. Verificación de sesión
if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] != 1) {
    header("Location: index.php");
    exit;
}

// 2. Consulta SQL de Alumnos
$sql = "SELECT u.*, r.nombre_rango 
        FROM usuarios u 
        LEFT JOIN rangos r ON u.id_rango = r.id_rango 
        WHERE u.id_rol = 2 
        ORDER BY u.apellido ASC";

try {
    $stmt = $conexion->prepare($sql);
    $stmt->execute();
    $alumnos = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error en la base de datos: " . $e->getMessage());
}

// --- LÓGICA PARA PROCESAR EL PAGO RÁPIDO DESDE ESTE MISMO PANEL ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['registrar_pago_rapido'])) {
    $id_user = $_POST['id_usuario'];
    $monto = $_POST['monto'];
    $concepto = $_POST['concepto'];
    $cuota = $_POST['cuota_nro'];
    $mes = date('M Y'); // Opcional, para mantener compatibilidad con tu sistema anterior

    $sql_pago = "INSERT INTO pagos (id_usuario, monto, concepto, cuota_nro, mes_pagado, fecha_pago) 
                 VALUES (:id, :monto, :concepto, :cuota, :mes, NOW())";
    
    $stmt_pago = $conexion->prepare($sql_pago);
    $stmt_pago->execute([
        ':id' => $id_user,
        ':monto' => $monto,
        ':concepto' => $concepto,
        ':cuota' => $cuota,
        ':mes' => $mes
    ]);
    header("Location: panel-admin.php?pago_exitoso=1");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Control - Team Fenix</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --dark-bg: #1a1c1e;
            --active-red: #e63946;
            --text-gray: #adb5bd;
            --light-bg: #f0f2f5;
            --success-green: #00a884;
            --info-blue: #4299e1;
        }

        body {
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            margin: 0;
            display: flex;
            background-color: var(--light-bg);
            color: #333;
        }

        /* --- SIDEBAR --- */
        .sidebar {
            width: 240px;
            height: 100vh;
            background: var(--dark-bg);
            color: white;
            padding: 20px 0;
            position: fixed;
            transition: 0.3s;
            z-index: 1000;
            box-shadow: 4px 0 10px rgba(0, 0, 0, 0.1);
        }

        .sidebar h2 {
            color: var(--active-red);
            font-size: 1.4rem;
            text-align: center;
            letter-spacing: 1px;
            margin-bottom: 30px;
        }

        .user-info {
            padding: 0 20px 20px;
            border-bottom: 1px solid #343a40;
            margin-bottom: 20px;
            font-size: 0.9rem;
            color: var(--text-gray);
        }

        .sidebar nav a {
            display: flex;
            align-items: center;
            color: var(--text-gray);
            padding: 12px 25px;
            text-decoration: none;
            transition: all 0.3s;
            font-size: 0.95rem;
        }

        .sidebar nav a i {
            margin-right: 12px;
            width: 20px;
            text-align: center;
        }

        .sidebar nav a:hover,
        .sidebar nav a.active {
            color: white;
            background: #2c3034;
            border-left: 4px solid var(--active-red);
        }

        /* --- CONTENIDO PRINCIPAL --- */
        .main-content {
            margin-left: 240px;
            padding: 40px;
            width: calc(100% - 240px);
            transition: 0.3s;
        }

        .header-flex {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        /* --- TABLA / CARDS --- */
        .card-table {
            background: white;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            color: #888;
            font-size: 0.75rem;
            text-transform: uppercase;
            padding: 15px;
            border-bottom: 1px solid #eee;
            text-align: left;
        }

        td {
            padding: 18px 15px;
            border-bottom: 1px solid #f8f9fa;
            font-size: 0.9rem;
        }

        /* --- BOTONES Y BADGES --- */
        .btn-alta {
            background: var(--active-red);
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            box-shadow: 0 4px 15px rgba(230, 57, 70, 0.3);
        }

        .badge-rango {
            background: #edf2f7;
            padding: 4px 8px;
            border-radius: 6px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .status-badge {
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 0.75rem;
            font-weight: bold;
        }

        .activo { background: #e6fffa; color: #00a884; }
        .baja { background: #fff5f5; color: #e53e3e; }

        .btn-action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 35px;
            height: 35px;
            border-radius: 8px;
            color: white;
            text-decoration: none;
            margin: 2px;
            border: none;
            cursor: pointer;
        }

        .btn-edit { background: var(--info-blue); }
        .btn-rango { background: #6b46c1; }
        .btn-pay { background: var(--success-green); }

        /* --- MODAL DE PAGOS --- */
        .modal-pay {
            display: none;
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0,0,0,0.6);
            z-index: 2000;
            justify-content: center;
            align-items: center;
        }
        .modal-content {
            background: white;
            padding: 30px;
            border-radius: 15px;
            width: 90%;
            max-width: 400px;
        }
        .modal-content h3 { margin-top: 0; color: var(--dark-bg); }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; font-size: 0.8rem; margin-bottom: 5px; color: #666; }
        .form-group input, .form-group select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 6px;
            box-sizing: border-box;
        }
        .btn-submit {
            background: var(--success-green);
            color: white;
            border: none;
            padding: 12px;
            width: 100%;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
        }

        /* --- RESPONSIVE --- */
        @media (max-width: 768px) {
            .mobile-menu-btn { display: block; position: fixed; top: 15px; left: 15px; z-index: 1100; background: var(--active-red); color: white; border: none; padding: 10px 15px; border-radius: 5px; }
            .sidebar { left: -240px; }
            .sidebar.active { left: 0; }
            .main-content { margin-left: 0; width: 100%; padding: 70px 15px 20px; }
        }
    </style>
</head>

<body>

    <button class="mobile-menu-btn" onclick="toggleSidebar()">
        <i class="fas fa-bars"></i>
    </button>

    <div class="sidebar">
        <h2>TEAM FENIX</h2>
        <div class="user-info">
            <i class="fas fa-user-shield"></i> Administrador:<br>
            <strong><?php echo htmlspecialchars($_SESSION['nombre']); ?></strong>
        </div>

        <nav>
            <a href="panel-admin.php" class="active"><i class="fas fa-users"></i> Alumnos</a>
            <a href="pagos.php"><i class="fas fa-wallet"></i> Gestión de Pagos</a>
            <a href="#"><i class="fas fa-graduation-cap"></i> Exámenes / Eventos</a>
            <a href="#"><i class="fas fa-shopping-cart"></i> Tienda Pro-Fondos</a>
            <a href="#"><i class="fas fa-cog"></i> Configuración</a>
            <a href="logout.php" style="color: var(--active-red); margin-top: 40px;">
                <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
            </a>
        </nav>
    </div>

    <div class="main-content">
        <div class="header-flex">
            <h1>Gestión de Alumnos</h1>
            <a href="alta-alumno.php" class="btn-alta"><i class="fas fa-user-plus"></i> Nuevo</a>
        </div>

        <?php if(isset($_GET['pago_exitoso'])): ?>
            <div style="background: #c6f6d5; color: #22543d; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                <i class="fas fa-check-circle"></i> Pago registrado correctamente.
            </div>
        <?php endif; ?>

        <div class="card-table">
            <table>
                <thead>
                    <tr>
                        <th>Alumno</th>
                        <th>Rango</th>
                        <th>Contacto</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($alumnos as $alumno): 
                        $st = strtolower($alumno['estado']);
                        $clase_estado = ($st == 'activo') ? 'activo' : 'baja';
                    ?>
                        <tr>
                            <td>
                                <strong><?php echo htmlspecialchars($alumno['apellido'] . ", " . $alumno['nombre']); ?></strong><br>
                                <small><i class="fab fa-whatsapp"></i> <?php echo htmlspecialchars($alumno['telefono']); ?></small>
                            </td>
                            <td>
                                <span class="badge-rango">
                                    <i class="fas fa-medal"></i> <?php echo htmlspecialchars($alumno['nombre_rango'] ?? 'Inicial'); ?>
                                </span>
                            </td>
                            <td>
                                <small><i class="fas fa-id-card"></i> <?php echo htmlspecialchars($alumno['dni']); ?></small>
                            </td>
                            <td>
                                <span class="status-badge <?php echo $clase_estado; ?>">
                                    <?php echo ucfirst($st); ?>
                                </span>
                            </td>
                            <td style="white-space: nowrap;">
                                <button onclick="openPayModal('<?php echo $alumno['id_usuario']; ?>', '<?php echo $alumno['nombre'].' '.$alumno['apellido']; ?>')" 
                                        class="btn-action btn-pay" title="Registrar Pago">
                                    <i class="fas fa-dollar-sign"></i>
                                </button>

                                <a href="editar-rango.php?id=<?php echo $alumno['id_usuario']; ?>" class="btn-action btn-rango" title="Rango">
                                    <i class="fas fa-trophy"></i>
                                </a>
                                <a href="editar.php?id=<?php echo $alumno['id_usuario']; ?>" class="btn-action btn-edit" title="Editar">
                                    <i class="fas fa-edit"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div id="payModal" class="modal-pay">
        <div class="modal-content">
            <h3>Registrar Pago</h3>
            <p id="alumnoNombre" style="font-weight: bold; color: var(--active-red);"></p>
            
            <form method="POST">
                <input type="hidden" name="id_usuario" id="modal_id_usuario">
                
                <div class="form-group">
                    <label>Concepto:</label>
                    <select name="concepto" required>
                        <option value="Cuota Mensual">Cuota Mensual</option>
                        <option value="Indumentaria">Indumentaria</option>
                        <option value="Examen">Examen</option>
                        <option value="Evento/Torneo">Evento / Torneo</option>
                        <option value="Otro">Otro</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Monto ($):</label>
                    <input type="number" name="monto" placeholder="Ej: 15000" required>
                </div>

                <div class="form-group">
                    <label>Cuota (opcional):</label>
                    <input type="text" name="cuota_nro" placeholder="Ej: 1/3 o Única">
                </div>

                <button type="submit" name="registrar_pago_rapido" class="btn-submit">GUARDAR PAGO</button>
                <button type="button" onclick="closePayModal()" style="background:none; border:none; color: #888; width:100%; margin-top:10px; cursor:pointer;">Cancelar</button>
            </form>
        </div>
    </div>

    <script>
        function toggleSidebar() {
            document.querySelector('.sidebar').classList.toggle('active');
        }

        function openPayModal(id, nombre) {
            document.getElementById('modal_id_usuario').value = id;
            document.getElementById('alumnoNombre').innerText = nombre;
            document.getElementById('payModal').style.display = 'flex';
        }

        function closePayModal() {
            document.getElementById('payModal').style.display = 'none';
        }

        // Cerrar modal si se hace clic fuera
        window.onclick = function(event) {
            if (event.target == document.getElementById('payModal')) {
                closePayModal();
            }
        }
    </script>
</body>
</html>