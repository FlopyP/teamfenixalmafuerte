const hamburger = document.getElementById('hamburger');
const navLinks = document.getElementById('nav-links');

hamburger.addEventListener('click', () => {
    // Alternamos la clase active para mostrar/esconder el menú
    navLinks.classList.toggle('active');
    // Alternamos la animación de la hamburguesa para que se vuelva una X
    hamburger.classList.toggle('active');
});

// Opcional: Cerrar el menú automáticamente al hacer clic en un enlace
document.querySelectorAll('.nav-links a').forEach(link => {
    link.addEventListener('click', () => {
        navLinks.classList.remove('active');
        hamburger.classList.remove('active');
    });
});