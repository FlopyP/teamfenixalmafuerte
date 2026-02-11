<?php
session_start();
include 'db.php';

// 1. Verificación de sesión: Usamos el nombre que tenías originalmente
if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] != 1) {
    header("Location: index.php");
    exit;
}

// 2. Consulta SQL Limpia: 
// Traemos todo de usuarios (u.*) y solo el nombre del rango (r.nombre_rango)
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
    // Si hay un error, lo mostramos para saber qué columna falta
    die("Error en la base de datos: " . $e->getMessage());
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

        /* Sidebar */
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
            width: calc(100% - 240px);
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

        /* Badges de Rango y Estado */
        .badge-rango {
            background: #edf2f7;
            color: #4a5568;
            padding: 4px 8px;
            border-radius: 6px;
            font-size: 0.8rem;
            font-weight: 600;
            border: 1px solid #e2e8f0;
        }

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
            background: var(--info-blue);
        }

        .btn-rango {
            background: #6b46c1;
        }

        /* Color púrpura para rangos */

        .btn-action:hover {
            transform: scale(1.1);
            filter: brightness(1.1);
        }

        .contact-info {
            font-size: 0.8rem;
            color: #666;
            display: block;
            margin-top: 4px;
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
                        <th>Alumno</th>
                        <th>Rango / Cinturón</th>
                        <th>DNI / Email</th>
                        <th>Estado</th>
                        <th>Acciones Rápidas</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($alumnos as $alumno):
                        $st = strtolower($alumno['estado']);
                        $clase_estado = ($st == 'activo') ? 'activo' : 'baja';
                        $proximo_estado = ($st == 'activo') ? 'baja' : 'activo';
                        $icono_estado = ($st == 'activo') ? 'fa-user-slash' : 'fa-user-check';
                        $color_estado = ($st == 'activo') ? '#e63946' : '#38a169';
                    ?>
                        <tr>
                            <td>
                                <strong><?php echo htmlspecialchars($alumno['apellido'] . ", " . $alumno['nombre']); ?></strong>
                                <span class="contact-info"><i class="fab fa-whatsapp"></i> <?php echo htmlspecialchars($alumno['telefono']); ?></span>
                            </td>
                            <td>
                                <span class="badge-rango">
                                    <i class="fas fa-medal"></i>
                                    <?php echo htmlspecialchars($alumno['nombre_rango'] ?? 'Blanco (Inicial)'); ?>
                                </span>
                            </td>
                            <td>
                                <span class="contact-info"><i class="fas fa-id-card"></i> <?php echo htmlspecialchars($alumno['dni']); ?></span>
                                <span class="contact-info"><i class="fas fa-envelope"></i> <?php echo htmlspecialchars($alumno['email']); ?></span>
                            </td>
                            <td>
                                <span class="status-badge <?php echo $clase_estado; ?>">
                                    <?php echo ($st == 'activo') ? 'Activo' : 'De Baja'; ?>
                                </span>
                            </td>
                            <td>
                                <a href="editar-rango.php?id=<?php echo $alumno['id_usuario']; ?>" class="btn-action btn-rango" title="Cambiar Cinturón">
                                    <i class="fas fa-trophy"></i>
                                </a>

                                <a href="editar.php?id=<?php echo $alumno['id_usuario']; ?>" class="btn-action btn-edit" title="Editar Datos">
                                    <i class="fas fa-edit"></i>
                                </a>

                                <a href="cambiar-estado.php?id=<?php echo $alumno['id_usuario']; ?>&nuevo_estado=<?php echo $proximo_estado; ?>"
                                    style="background: <?php echo $color_estado; ?>;"
                                    class="btn-action"
                                    onclick="return confirm('¿Cambiar estado del alumno?');"
                                    title="Activar/Desactivar">
                                    <i class="fas <?php echo $icono_estado; ?>"></i>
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