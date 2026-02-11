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

// Obtener datos del alumno
$stmt = $conexion->prepare("SELECT nombre, apellido, id_rango FROM usuarios WHERE id_usuario = ?");
$stmt->execute([$id_alumno]);
$alumno = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$alumno) {
    die("Alumno no encontrado.");
}

// Obtener todos los rangos disponibles para el menú desplegable
$rangos = $conexion->query("SELECT * FROM rangos ORDER BY id_rango ASC")->fetchAll();

// Procesar el cambio cuando se presiona "Guardar"
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nuevo_rango = $_POST['id_rango'];
    $update = $conexion->prepare("UPDATE usuarios SET id_rango = ? WHERE id_usuario = ?");
    if ($update->execute([$nuevo_rango, $id_alumno])) {
        header("Location: panel-admin.php?res=ok");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Cambiar Rango - Team Fenix</title>
    <style>
        body { background: #1a1c1e; color: white; font-family: sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .card { background: #2c3034; padding: 30px; border-radius: 12px; box-shadow: 0 10px 20px rgba(0,0,0,0.3); text-align: center; border: 1px solid #e63946; }
        select { padding: 10px; width: 100%; margin: 20px 0; border-radius: 5px; background: #1a1c1e; color: white; border: 1px solid #444; }
        button { background: #e63946; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; font-weight: bold; width: 100%; }
        a { color: #adb5bd; text-decoration: none; display: block; margin-top: 15px; font-size: 0.9rem; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Cambiar Cinturón</h2>
        <p>Alumno: <strong><?php echo $alumno['nombre'] . " " . $alumno['apellido']; ?></strong></p>
        
        <form method="POST">
            <select name="id_rango">
                <?php foreach ($rangos as $r): ?>
                    <option value="<?php echo $r['id_rango']; ?>" <?php echo ($r['id_rango'] == $alumno['id_rango']) ? 'selected' : ''; ?>>
                        <?php echo $r['nombre_rango']; ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <button type="submit">Actualizar Rango</button>
        </form>
        <a href="panel-admin.php">Volver al panel</a>
    </div>
</body>
</html>