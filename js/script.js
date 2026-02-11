// Lógica de texto animado en el Hero
const animatedText = document.getElementById('animated-text');
const phrases = ["ARTES MARCIALES", "DEFENSA PERSONAL"];
let index = 0;

function rotateText() {
    // Efecto de desvanecimiento simple
    animatedText.style.opacity = 0;
    
    setTimeout(() => {
        index = (index + 1) % phrases.length;
        animatedText.innerText = phrases[index];
        animatedText.style.opacity = 1;
    }, 500); // Sincronizado con la transición de CSS
}

setInterval(rotateText, 10000); // Cada 10 segundos

// Lógica de carga de archivos médicos
function uploadFile() {
    const fileInput = document.getElementById('medicalFile');
    const file = fileInput.files[0];

    if (!file) {
        alert("Por favor, selecciona un archivo.");
        return;
    }

    // Validación de tipo
    const validTypes = ['application/pdf', 'image/jpeg', 'image/png'];
    if (!validTypes.includes(file.type)) {
        alert("Formato no válido. Sube un PDF o imagen.");
        return;
    }

    console.log("Archivo listo para subir:", file.name);
    alert("Archivo " + file.name + " procesado correctamente (Simulación).");
}