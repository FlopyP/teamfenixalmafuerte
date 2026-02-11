<?php
session_start();
include 'db.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] != 1) {
    header("Location: index.php");
    exit;
}

$sql = "SELECT * FROM usuarios WHERE id_rol = 2";
$stmt = $conexion->prepare($sql);
$stmt->execute();
$alumnos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Control - Team Fenix</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* Estilos Base inspirados en la imagen */
        :root {
            --dark-bg: #1a1c1e;
            --active-red: #e63946;
            --text-gray: #adb5bd;
            --light-bg: #f0f2f5;
        }

        body {
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            margin: 0;
            display: flex;
            background-color: var(--light-bg);
            color: #333;
        }

        /* Sidebar mejorada */
        .sidebar {
            width: 240px;
            height: 100vh;
            background: var(--dark-bg);
            color: white;
            padding: 20px 0;
            position: fixed;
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

        /* Contenido Principal */
        .main-content {
            margin-left: 240px;
            padding: 40px;
            width: 100%;
        }

        .header-flex {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .btn-alta {
            background: var(--active-red);
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            box-shadow: 0 4px 15px rgba(230, 57, 70, 0.3);
            transition: 0.3s;
        }

        .btn-alta:hover {
            transform: translateY(-2px);
            opacity: 0.9;
        }

        /* Tabla Estilo Card */
        .card-table {
            background: white;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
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
        }

        td {
            padding: 18px 15px;
            border-bottom: 1px solid #f8f9fa;
            font-size: 0.9rem;
        }

        .contact-info {
            font-size: 0.8rem;
            color: #666;
            display: block;
            margin-top: 4px;
        }

        .contact-info i {
            color: #888;
            margin-right: 5px;
            width: 12px;
        }

        /* Estados */
        .status-badge {
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 0.75rem;
            font-weight: bold;
            text-transform: uppercase;
        }

        .activo {
            background: #e6fffa;
            color: #00a884;
        }

        .baja {
            background: #fff5f5;
            color: #e53e3e;
        }

        /* Botones de acción redondos */
        .btn-action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 35px;
            height: 35px;
            border-radius: 8px;
            color: white;
            text-decoration: none;
            margin-right: 5px;
            transition: 0.2s;
        }

        .btn-edit {
            background: #4299e1;
        }

        .btn-status {
            transition: 0.2s;
        }

        .btn-action:hover {
            transform: scale(1.1);
        }
    </style>
</head>

<body>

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
            <a href="alta-alumno.php" class="btn-alta"><i class="fas fa-user-plus"></i> Nuevo Alumno</a>
        </div>

        <div class="card-table">
            <table>
                <thead>
                    <tr>
                        <th>Nombre y Apellido</th>
                        <th>DNI / Datos de Contacto</th>
                        <th>Teléfono</th>
                        <th>Estado</th>
                        <th>Acciones Rápidas</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($alumnos as $alumno):
                        $st = strtolower($alumno['estado']);
                        $clase_estado = ($st == 'activo') ? 'activo' : 'baja';
                        $texto_estado = ($st == 'activo') ? 'Activo' : 'De Baja';
                        $proximo_estado = ($st == 'activo') ? 'baja' : 'activo';
                        $icono_boton = ($st == 'activo') ? 'fa-user-slash' : 'fa-user-check';
                        $color_boton = ($st == 'activo') ? '#e63946' : '#38a169';
                    ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($alumno['nombre'] . " " . $alumno['apellido']); ?></strong></td>
                            <td>
                                <span class="contact-info"><i class="fas fa-id-card"></i> <?php echo htmlspecialchars($alumno['dni']); ?></span>
                                <span class="contact-info"><i class="fas fa-envelope"></i> <?php echo htmlspecialchars($alumno['email']); ?></span>
                            </td>
                            <td>
                                <span style="color: #38a169;"><i class="fab fa-whatsapp"></i> <?php echo htmlspecialchars($alumno['telefono']); ?></span>
                            </td>
                            <td>
                                <span class="status-badge <?php echo $clase_estado; ?>">
                                    <?php echo $texto_estado; ?>
                                </span>
                            </td>
                            <td>
                                <a href="editar.php?id=<?php echo $alumno['id_usuario']; ?>" class="btn-action btn-edit" title="Editar">
                                    <i class="fas fa-edit"></i>
                                </a>

                                <a href="cambiar-estado.php?id=<?php echo $alumno['id_usuario']; ?>&nuevo_estado=<?php echo $proximo_estado; ?>"
                                    style="background: <?php echo $color_boton; ?>;"
                                    class="btn-action"
                                    onclick="return confirm('¿Cambiar estado del alumno?');"
                                    title="<?php echo ($st == 'activo') ? 'Dar de Baja' : 'Dar de Alta'; ?>">
                                    <i class="fas <?php echo $icono_boton; ?>"></i>
                                </a>

                                <a href="pagos.php?id_alumno=<?php echo $alumno['id_usuario']; ?>"
                                    class="btn-action"
                                    style="background: #00a884;"
                                    title="Registrar Pago">
                                    <i class="fas fa-dollar-sign"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>

</html>