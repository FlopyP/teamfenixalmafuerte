<?php
session_start();
include 'db.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] != 1) {
    header("Location: index.php");
    exit;
}

// Procesar eliminación si llega un ID
if (isset($_GET['eliminar'])) {
    $id_del = $_GET['eliminar'];
    $stmt = $conexion->prepare("DELETE FROM eventos WHERE id_evento = ?");
    $stmt->execute([$id_del]);
    header("Location: eventos.php?status=deleted");
    exit;
}

// Obtener eventos futuros
$stmt = $conexion->query("SELECT * FROM eventos WHERE fecha >= CURRENT_DATE ORDER BY fecha ASC");
$eventos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Eventos - Team Fenix</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --dark-bg: #1a1c1e;
            --card-bg: #2c3034;
            --active-red: #e63946;
            --text-main: #ffffff;
            --text-gray: #adb5bd;
            --info-blue: #4299e1;
        }
        body { font-family: 'Segoe UI', sans-serif; background: var(--dark-bg); color: white; display: flex; justify-content: center; padding: 40px 20px; }
        .container { width: 100%; max-width: 800px; }
        .card { background: var(--card-bg); padding: 25px; border-radius: 15px; border: 1px solid #3f4448; margin-bottom: 20px; }
        
        .form-grid { display: grid; grid-template-columns: 2fr 1fr 1fr; gap: 15px; margin-bottom: 15px; }
        input, select, textarea { width: 100%; padding: 12px; background: #1a1c1e; color: white; border: 1px solid #444; border-radius: 8px; box-sizing: border-box; }
        
        .btn-add { background: var(--active-red); color: white; border: none; padding: 12px; border-radius: 8px; font-weight: bold; cursor: pointer; width: 100%; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { text-align: left; color: var(--text-gray); font-size: 0.8rem; padding: 10px; border-bottom: 1px solid #444; }
        td { padding: 15px 10px; border-bottom: 1px solid #383c40; }
        
        .badge-tipo { padding: 3px 8px; border-radius: 5px; font-size: 0.75rem; font-weight: bold; text-transform: uppercase; }
        .Examen { background: #6b46c1; }
        .Torneo { background: #d69e2e; }
        .Seminario { background: #3182ce; }
        
        .btn-delete { color: var(--active-red); text-decoration: none; font-size: 1.1rem; }
        .back-link { display: block; text-align: center; margin-top: 20px; color: var(--text-gray); text-decoration: none; }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <h2><i class="fas fa-calendar-plus" style="color: var(--active-red);"></i> Nuevo Evento / Examen</h2>
            <form action="guardar-evento.php" method="POST">
                <div class="form-grid">
                    <input type="text" name="titulo" placeholder="Nombre del evento (Ej: Examen de Cintos Negros)" required>
                    <select name="tipo">
                        <option value="Examen">Examen</option>
                        <option value="Torneo">Torneo</option>
                        <option value="Seminario">Seminario</option>
                        <option value="Otro">Otro</option>
                    </select>
                    <input type="date" name="fecha" required>
                </div>
                <textarea name="descripcion" placeholder="Detalles adicionales (opcional)" rows="2"></textarea>
                <button type="submit" class="btn-add" style="margin-top: 10px;">Publicar Evento</button>
            </form>
        </div>

        <div class="card">
            <h3><i class="fas fa-list"></i> Eventos Programados</h3>
            <table>
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Evento</th>
                        <th>Tipo</th>
                        <th style="text-align:center">Acción</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($eventos)): ?>
                        <tr><td colspan="4" style="text-align:center; color:var(--text-gray)">No hay eventos próximos</td></tr>
                    <?php endif; ?>
                    <?php foreach ($eventos as $e): ?>
                        <tr>
                            <td><strong><?php echo date('d/m', strtotime($e['fecha'])); ?></strong></td>
                            <td>
                                <?php echo htmlspecialchars($e['titulo']); ?>
                                <br><small style="color:var(--text-gray)"><?php echo htmlspecialchars($e['descripcion']); ?></small>
                            </td>
                            <td><span class="badge-tipo <?php echo $e['tipo']; ?>"><?php echo $e['tipo']; ?></span></td>
                            <td style="text-align:center">
                                <a href="eventos.php?eliminar=<?php echo $e['id_evento']; ?>" class="btn-delete" onclick="return confirm('¿Eliminar evento?')">
                                    <i class="fas fa-trash-alt"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <a href="panel-admin.php" class="back-link"><i class="fas fa-arrow-left"></i> Volver al Panel</a>
    </div>
</body>
</html>