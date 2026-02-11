<?php
session_start(); // Localiza la sesión actual
session_unset(); // Borra las variables de la sesión
session_destroy(); // Destruye la sesión por completo

// Redirige al usuario a la página de inicio (Login)
header("Location: index.html");
exit();
?>