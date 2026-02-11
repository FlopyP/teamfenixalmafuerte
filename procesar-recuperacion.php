<?php
include 'db.php';
date_default_timezone_set('America/Argentina/Buenos_Aires');

// Cargar archivos de PHPMailer
require 'PHPMailer/Exception.php';
require 'PHPMailer/PHPMailer.php';
require 'PHPMailer/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);

    $stmt = $conexion->prepare("SELECT id_usuario, nombre FROM usuarios WHERE email = ?");
    $stmt->execute([$email]);
    $usuario = $stmt->fetch();

    if ($usuario) {
        $token = bin2hex(random_bytes(32));
        $expira = date("Y-m-d H:i:s", strtotime('+1 hour'));

        $update = $conexion->prepare("UPDATE usuarios SET reset_token = ?, token_expira = ? WHERE email = ?");
        $update->execute([$token, $expira, $email]);

        $url = "https://www.teamfenixalmafuerte.com.ar/restablecer.php?token=" . $token;

        // --- ENVÍO DE MAIL REAL ---
        $mail = new PHPMailer(true);

        try {
            // Configuración del servidor
            $mail->isSMTP();
            $mail->Host       = 'a0060449.ferozo.com'; // Servidor SMTP de tu hosting
            $mail->SMTPAuth   = true;
            $mail->Username   = 'contacto@teamfenixalmafuerte.com.ar'; // Tu cuenta
            $mail->Password   = 'PZC86*N6qK'; // La clave que creaste para el mail
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS; // O usa 'tls' si tu hosting lo pide
            $mail->Port       = 465; // O 587 si usas TLS

            // Destinatarios
            $mail->setFrom('contacto@teamfenixalmafuerte.com.ar', 'Team Fenix Almafuerte');
            $mail->addAddress($email);

            // Contenido
            $mail->isHTML(true);
            $mail->CharSet = 'UTF-8';
            $mail->Subject = 'Recuperación de Contraseña - Team Fenix';
            $mail->Body    = "
                <h3>Hola {$usuario['nombre']},</h3>
                <p>Recibimos una solicitud para restablecer tu contraseña en el sistema de <strong>Team Fenix</strong>.</p>
                <p>Para continuar, hacé clic en el siguiente botón:</p>
                <p><a href='$url' style='background:#e63946; color:white; padding:10px 20px; text-decoration:none; border-radius:5px;'>Restablecer Contraseña</a></p>
                <p>Si no solicitaste este cambio, podés ignorar este correo.</p>
                <br>
                <p><em>Este enlace vencerá en 1 hora.</em></p>
            ";

            $mail->send();
            echo "<script>alert('¡Listo! Revisá tu casilla de correo (y la carpeta de spam).'); window.location='index.php';</script>";

        } catch (Exception $e) {
            echo "Error al enviar el correo: {$mail->ErrorInfo}";
        }
    } else {
        echo "<script>alert('El correo no existe en nuestra base de datos.'); window.location='olvide.php';</script>";
    }
}