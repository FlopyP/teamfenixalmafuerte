<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recuperar Contraseña - Team Fenix</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #1a1d20; height: 100vh; display: flex; justify-content: center; align-items: center; margin: 0; }
        .card { background: #fff; padding: 40px; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.3); width: 100%; max-width: 400px; text-align: center; }
        .icon { font-size: 50px; color: #e63946; margin-bottom: 20px; }
        h2 { margin-bottom: 10px; color: #333; }
        p { color: #666; font-size: 14px; margin-bottom: 25px; }
        input[type="email"] { width: 100%; padding: 12px; margin-bottom: 20px; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; outline: none; }
        button { background: #e63946; color: white; border: none; padding: 12px; width: 100%; border-radius: 8px; font-weight: bold; cursor: pointer; transition: 0.3s; }
        button:hover { background: #c82d3a; }
        .back { display: block; margin-top: 20px; text-decoration: none; color: #888; font-size: 13px; }
    </style>
</head>
<body>
    <div class="card">
        <i class="fas fa-lock-open icon"></i>
        <h2>¿Olvidaste tu contraseña?</h2>
        <p>Ingresa tu correo electrónico y te enviaremos un enlace para restablecerla.</p>
        
        <form action="procesar-recuperacion.php" method="POST">
            <input type="email" name="email" placeholder="Correo Electrónico" required>
            <button type="submit">Enviar Enlace</button>
        </form>
        
        <a href="index.php" class="back"><i class="fas fa-arrow-left"></i> Volver al Inicio</a>
    </div>
</body>
</html>