<?php
include 'db.php'; // Conectamos con la base de datos

// Configura tus datos aquí
$nombre = "Florencia";
$apellido = "Paez";
$dni = "36170641";
$email = "flopypaez@hotmail.com";
$password_plana = "instructoraTFA17"; // La que usarás para entrar
$id_rol = 1; // 1 es Instructor, según lo que definimos

// Encriptamos la contraseña
$password_encriptada = password_hash($password_plana, PASSWORD_DEFAULT);

try {
    $sql = "INSERT INTO usuarios (nombre, apellido, dni, email, password, id_rol, estado) 
            VALUES (:nom, :ape, :dni, :email, :pass, :rol, 'activo')";
    
    $stmt = $conexion->prepare($sql);
    $stmt->execute([
        ':nom' => $nombre,
        ':ape' => $apellido,
        ':dni' => $dni,
        ':email' => $email,
        ':pass' => $password_encriptada,
        ':rol' => $id_rol
    ]);

    echo "¡Usuario Instructor creado con éxito!";
} catch(PDOException $e) {
    echo "Error al crear usuario: " . $e->getMessage();
}
?>