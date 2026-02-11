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
    <title>Panel de Control - Team Fenix Almafuerte</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', sans-serif; margin: 0; display: flex; background-color: #f8f9fa; }
        
        /* Sidebar */
        .sidebar { width: 250px; height: 100vh; background: #212529; color: white; padding: 20px; position: fixed; }
        .sidebar h2 { color: #e63946; font-size: 1.2rem; text-align: center; }
        .sidebar a { display: block; color: #adb5bd; padding: 10px; text-decoration: none; transition: 0.3s; }
        .sidebar a:hover { color: white; background: #343a40; border-radius: 5px; }

        /* Contenido */
        .main-content { margin-left: 280px; padding: 40px; width: calc(100% - 320px); }
        h1 { color: #333; }
        
        .btn-alta { background: #e63946; color: white; padding: 12px 20px; text-decoration: none; border-radius: 5px; font-weight: bold; display: inline-block; margin-bottom: 20px; }
        
        /* Tabla */
        table { width: 100%; border-collapse: collapse; background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #dee2e6; }
        th { background-color: #343a40; color: white; font-size: 0.9rem; }
        
        /* Estados */
        .status-badge { padding: 4px 10px; border-radius: 20px; font-size: 0.8rem; font-weight: bold; }
        .activo { background: #d4edda; color: #155724; }
        .baja { background: #f8d7da; color: #721c24; }

        /* Botones de acción */
        .btn-action { text-decoration: none; padding: 5px 10px; border-radius: 4px; font-size: 0.9rem; color: white; }
        .btn-edit { background: #007bff; }
        .btn-status { background: #6c757d; }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>TEAM FENIX</h2>
    <p><i class="fas fa-user-circle"></i> <?php echo $_SESSION['nombre']; ?></p>
    <hr>
    <nav>
        <a href="panel-admin.php"><i class="fas fa-users"></i> Alumnos</a>
        <a href="#"><i class="fas fa-money-check-alt"></i> Pagos</a>
        <a href="logout.php" style="color: #e63946; margin-top: 20px;"><i class="fas fa-sign-out-alt"></i> Salir</a>
    </nav>
</div>

<div class="main-content">
    <h1>Gestión de Alumnos</h1>
    <a href="alta-alumno.php" class="btn-alta">+ Nuevo Alumno</a>

    <table>
        <thead>
            <tr>
                <th>Nombre</th>
                <th>DNI / Email</th>
                <th>Teléfono</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($alumnos as $alumno): 
                // Normalizar estado para evitar errores de mayúsculas
                $st = strtolower($alumno['estado']); 
                $clase_estado = ($st == 'activo') ? 'activo' : 'baja';
                $texto_estado = ($st == 'activo') ? 'Activo' : 'De Baja';
                
                // Definir qué hará el botón: si está activo, el botón ofrecerá dar de baja.
                $proximo_estado = ($st == 'activo') ? 'baja' : 'activo';
                $icono_boton = ($st == 'activo') ? 'fa-user-slash' : 'fa-user-check';
                $color_boton = ($st == 'activo') ? '#e63946' : '#28a745';
            ?>
            <tr>
                <td><strong><?php echo $alumno['nombre'] . " " . $alumno['apellido']; ?></strong></td>
                <td style="font-size: 0.8rem;"><?php echo $alumno['dni']; ?><br><?php echo $alumno['email']; ?></td>
                <td><?php echo $alumno['telefono']; ?></td>
                <td><span class="status-badge <?php echo $clase_estado; ?>"><?php echo $texto_estado; ?></span></td>
                <td>
                    <a href="editar.php?id=<?php echo $alumno['id_usuario']; ?>" class="btn-action btn-edit" title="Editar"><i class="fas fa-edit"></i></a>
                    
                    <a href="cambiar-estado.php?id=<?php echo $alumno['id_usuario']; ?>&nuevo_estado=<?php echo $proximo_estado; ?>" 
                       style="background: <?php echo $color_boton; ?>;" 
                       class="btn-action"
                       onclick="return confirm('¿Cambiar estado del alumno?');">
                       <i class="fas <?php echo $icono_boton; ?>"></i>
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

</body>
</html>