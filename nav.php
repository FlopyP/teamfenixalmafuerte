<nav class="sidebar">
    <div class="logo">
        <img src="img/logos/logoestrellasrojo1.png" alt="Team Fenix" style="width: 90%; margin: 15px;">
    </div>
    <ul>
        <li><a href="perfil-alumno.php">💪 Mi Entrenamiento</a></li>
        <li><a href="pagos.php">💳 Mis Pagos</a></li>
        <li><a href="configuracion.php">⚙️ Configuración</a></li>
        <li><a href="logout.php" class="btn-salir">🚪 Cerrar Sesión</a></li>
    </ul>
</nav>

<style>
/* Diseño lateral para Team Fénix */
.sidebar {
    width: 220px;
    height: 100vh;
    background: #1a1a1a;
    color: white;
    padding: 25px 15px;
    position: fixed;
    top: 0;
    left: 0;
    border-right: 2px solid #e63946; /* Rojo Fénix */
}

.sidebar ul { list-style: none; padding: 0; margin-top: 30px; }
.sidebar li { margin-bottom: 15px; }
.sidebar a { 
    color: #ddd; 
    text-decoration: none; 
    font-size: 16px; 
    display: block;
    padding: 10px;
    border-radius: 5px;
    transition: 0.3s;
}
.sidebar a:hover { background: #e63946; color: white; }
.btn-salir:hover { background: #721c24 !important; }
</style>