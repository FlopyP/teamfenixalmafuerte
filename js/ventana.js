// Información que aparecerá en cada detalle
const infoDisciplinas = {
    taekwondo: {
        titulo: "TAEKWONDO",
        desc: "Para todas las edades.",
        puntos: ["Superacion - Autoconfianza","Mejora la flexibilidad, la coordinación y la disciplina mental", "Exámenes oficiales: graduacion con cinturones"],
        img: "./img/taekwondo10.jpg"
    },
    kickboxing: {
        titulo: "KICKBOXING",
        desc: "Combate dinámico que combina boxeo con patadas potentes. Ideal para descargar estrés y ganar potencia.",
        puntos: ["Entrenamiento de alta intensidad", "Técnica de golpeo", "Mejora cardiovascular"],
        img: "./img/kickboxing1.jpg"
    },
    defensapersonal: {
        titulo: "DEFENSA PERSONAL",
        desc: "En nuestra academia, la defensa personal es el núcleo de todo. Entendemos que el propósito final de las artes marciales es brindar herramientas reales de protección.",
        puntos: [
            "Aplicación real de técnicas de Taekwondo y Kickboxing",
            "Enfoque en la efectividad y prevención",
            "Desarrollo de la confianza ante situaciones críticas"
        ],
        img: "./img/defensa-detalle.jpg"
    },
    armas: {
        titulo: "MANEJO DE ARMAS",
        desc: "El entrenamiento con armas tradicionales es una extensión del cuerpo y una parte fundamental en el camino de los cinturones avanzados.",
        puntos: [
            "Complemento técnico para Taekwondo",
            "Mejora de la coordinación y disciplina",
            "Requisito clave para niveles superiores"
        ],
        img: "./img/armas-detalle.jpg"
    },
    entrenamiento: {
        titulo: "ENTRENAMIENTO FÍSICO",
        desc: "Buscamos que el alumno supere sus propios límites. Preparamos el cuerpo para cualquier desafío, sin importar la disciplina que se practique.",
        puntos: [
            "Acondicionamiento específico para combate",
            "Superación de obstáculos y mejora del estado físico",
            "Entrenamiento adaptable a todos los niveles"
        ],
        img: "./img/entrenamiento.jpg"
    }
};

function verDetalles(disciplina) {
    const data = infoDisciplinas[disciplina];
    
    document.getElementById('modal-titulo').innerText = data.titulo;
    document.getElementById('modal-descripcion').innerText = data.desc;
    document.getElementById('modal-img').src = data.img;
    
    // Llenar la lista de puntos
    const lista = document.getElementById('modal-puntos');
    lista.innerHTML = "";
    data.puntos.forEach(p => {
        let li = document.createElement('li');
        li.innerText = p;
        lista.appendChild(li);
    });

    document.getElementById('modal-disciplina').style.display = 'flex';
}

function cerrarDetalles() {
    document.getElementById('modal-disciplina').style.display = 'none';
}