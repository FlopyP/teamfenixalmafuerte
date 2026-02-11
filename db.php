<?php
$host = "localhost";
$db_name = "a0060449_portal"; 
$user = "a0060449_portal"; 
$pass = "65NIwuvuro"; 

try {
    // La conexión incluye el charset utf8 para evitar problemas con tildes y eñes
    $conexion = new PDO("mysql:host=$host;dbname=$db_name;charset=utf8", $user, $pass);
    
    // Configuramos el manejo de errores
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
} catch(PDOException $e) {
    // Si hay un error, lo muestra en pantalla para que sepas qué falló
    die("Error crítico de conexión: " . $e->getMessage());
}
?>