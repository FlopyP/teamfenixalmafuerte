<?php
session_start();
include 'db.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] != 1) {
    header("Location: index.php");
    exit;
}
// 1. OBTENER LOS RANGOS PARA EL SELECT (Opcional si quieres que sea dinámico)
$sql_rangos = "SELECT * FROM rangos ORDER BY id_rango ASC";
$res_rangos = $conexion->query($sql_rangos);

$link_invitacion = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $id_rango = $_POST['id_rango'];
    
    // LIMPIEZA DEL NÚMERO: Quitamos espacios, guiones y el símbolo +
    $telefono = preg_replace('/[^0-9]/', '', $_POST['telefono']);
    
    $token = bin2hex(random_bytes(10));

    try {
        $sql = "INSERT INTO usuarios (nombre, apellido, telefono, email, dni, id_rol, estado, token_registro, id_rango) 
        VALUES (:nom, :ape, :tel, :email, :dni, 2, 'pendiente', :tok, :rango)";
        
        $stmt = $conexion->prepare($sql);
        $stmt->execute([
            ':nom' => $nombre, 
            ':ape' => $apellido, 
            ':tel' => $telefono,
            ':email' => "temp_".$token."@gmail.com", // Email temporal único
            ':dni' => "TEMP-".$token,
            ':tok' => $token,
            ':rango' => $id_rango
        ]);

        // URL de tu sitio
        $url = "https://teamfenixalmafuerte.com.ar/completar-registro.php?token=" . $token;
        
        $mensaje_ws = "¡Hola $nombre! Bienvenida/o a Team Fenix Almafuerte. Por favor, completa tu ficha de inscripción aquí: " . $url;
        
        // Generamos el link de WhatsApp (usamos wa.me que es más moderno)
        $link_invitacion = "https://wa.me/$telefono?text=" . urlencode($mensaje_ws);

    } catch(PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Alta Rápida - Team Fenix Almafuerte</title>
    <style>
        body { font-family: sans-serif; background: #f4f4f4; display: flex; justify-content: center; padding-top: 50px; }
        .card { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); width: 400px; }
        input { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; }
        .btn-save { width: 100%; padding: 12px; background: #28a745; color: white; border: none; border-radius: 5px; cursor: pointer; }
        .btn-whatsapp { display: block; text-align: center; background: #25D366; color: white; padding: 15px; margin-top: 20px; text-decoration: none; border-radius: 5px; font-weight: bold; }
    </style>
</head>
<body>

<div class="card">
    <h2>Alta Rápida de Alumno</h2>
    
    <?php if ($link_invitacion == ""): ?>
        <form method="POST">
            <input type="text" name="nombre" placeholder="Nombre del Alumno" required>
            <input type="text" name="apellido" placeholder="Apellido" required>
            <input type="text" name="telefono" placeholder="WhatsApp (Ej: 5493571556677)" required>
            <label style="font-size: 0.8rem; color: #666;">Rango Actual:</label>
            <select name="id_rango" required style="width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px;">
                <option value="1">Cinturón Blanco</option>
                <option value="2">Cinturón Naranja</option>
                <option value="3">Cinturón Amarillo</option>
                <option value="4">Cinturón Camuflado</option>
                <option value="5">Cinturón Verde</option>
                <option value="6">Cinturón Violeta</option>
                <option value="7">Cinturón Azul R.</option>
                <option value="8">Cinturón Azul D.</option>
                <option value="9">Cinturón Marrón R.</option>
                <option value="10">Cinturón Marrón D.</option>
                <option value="11">Cinturón Rojo R.</option>
                <option value="12">Cinturón Rojo D.</option>
                <option value="13">Cinturón Rojo-Negro</option>
                <option value="14">Cinturón Rojo-Negro 1P</option>
                <option value="15">Cinturón Rojo-Negro 2P</option>
                <option value="16">Cinturón 1 BD</option>
                <option value="17">Cinturón 2 BD</option>
                <option value="18">Cinturón 3 BD</option>
            </select>
            <button type="submit" class="btn-save">Generar Invitación</button>
        </form>
    <?php else: ?>
        <div style="text-align: center;">
            <p style="color: green;">¡Alumno pre-registrado!</p>
            <p>Haz clic abajo para enviarle el link:</p>
            <a href="<?php echo $link_invitacion; ?>" target="_blank" class="btn-whatsapp">ENVIAR POR WHATSAPP</a>
            <br>
            <a href="panel-admin.php">Volver al Panel</a>
        </div>
    <?php endif; ?>
</div>

</body>
</html>