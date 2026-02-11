const catalogo = {
    remeras: {
        talles: ['8', '10', '12', '14', 'XS', 'S', 'M', 'L', 'XL', 'XXL'],
        items: [
            { nombre: "Remera Negra", img: "img/merch/remeranegra.png" },
            { nombre: "Remera Blanca", img: "img/merch/remerablanca.png" },
            { nombre: "Musculosa Entrenamiento", img: "img/merch/musculosa.png" }
        ]
    },
    pantalones: {
        talles: ['6', '8', '10', '14', 'XS', 'S', 'M', 'L', 'XL', 'XXL'],
        items: [
            { nombre: "Pantalón de Algodon", img: "img/merch/pantalonlargo.png" },
            { nombre: "Pantalón de Frizza", img: "img/merch/pantalonFrizza1.png" },
            { nombre: "Bermuda", img: "img/merch/bermuda.png" }
        ]
    },
    abrigos: {
        talles: ['8', '10', '12', '14', 'XS', 'S', 'M', 'L', 'XL', 'XXL'],
        items: [
            { nombre: "Buzo Negro", img: "img/merch/buzonegro.png" },
            { nombre: "Buzo Rojo-Negro", img: "img/merch/buzorojonegro.png" },
            { nombre: "Campera Roja", img: "img/merch/camperaroja.png" },
            { nombre: "Campera Negra", img: "img/merch/camperainstructores1.png" }
        ]
    },
    lycras: {
        talles: ['S', 'M', 'L', 'XL'],
        items: [
            { nombre: "Lycra Manga Corta", img: "img/merch/lycra2.png" },
            { nombre: "Lycra Manga Larga", img: "img/merch/calzalycra.png" },
            { nombre: "Lycra Manga Larga", img: "img/merch/bermudalycra2.png" }
            // { nombre: "Lycra Manga Larga", img: "img/merch/lycra3.png" }
        ]
    },
    tops: {
        talles: ['1', '2', '3'],
        items: [
            { nombre: "Top Femenino", img: "img/merch/topmma.png" }, 
            { nombre: "Top Femenino", img: "img/merch/topmma1.png" } 
        ]
    },
    bolsos: {
        talles: null, // No necesita talles
        items: [
            { nombre: "Bolso Chico", img: "img/merch/bolsochi.png" },
            { nombre: "Bolso Mediano", img: "img/merch/bolsomed.png" },
            { nombre: "Bolso Grande", img: "img/merch/bolsotf.png" },
            { nombre: "Matera", img: "img/merch/matera.png" }
        ]
    },
    protecciones: {
        talles: null, // No necesita talles
        items: [
            { nombre: "Bucales", img: "img/merch/bucal1.png" },
            { nombre: "Vendas", img: "img/merch/vendas.png" }
        ]
    },
    accesorios: {
        talles: null,
        items: [
            { nombre: "Gorra Camuflada", img: "img/merch/gorraCamuflada.png" },
            { nombre: "Gorra MMA", img: "img/merch/gorraMMA.png" },
            { nombre: "Gorra Negra", img: "img/merch/gorraNegra.png" },
            { nombre: "Mate Team Fenix", img: "img/merch/mates.png" }
        ]
    }
};

let productoSeleccionado = "";
let talleSeleccionado = "";

function cargarSeccion(id, boton) {
    const data = catalogo[id];
    
    // 1. Marcar botón activo
    document.querySelectorAll('.cat-btn').forEach(btn => btn.classList.remove('active'));
    if(boton) boton.classList.add('active');

    // 2. Cargar imagen principal (la primera de la lista)
    const primerItem = data.items[0];
    cambiarVista(primerItem.img, primerItem.nombre);

    // 3. Generar miniaturas
    const grid = document.getElementById('options-grid');
    grid.innerHTML = "";
    data.items.forEach(item => {
        const img = document.createElement('img');
        img.src = item.img;
        img.onclick = () => cambiarVista(item.img, item.nombre);
        grid.appendChild(img);
    });

    // 4. Generar botones de talles
    const sizeArea = document.getElementById('size-area');
    const sizeButtons = document.getElementById('size-buttons');
    sizeButtons.innerHTML = "";
    
    if (data.talles) {
        sizeArea.style.display = "block";
        data.talles.forEach(t => {
            const btn = document.createElement('button');
            btn.innerText = t;
            btn.onclick = function() {
                document.querySelectorAll('.size-btn').forEach(b => b.classList.remove('selected'));
                this.classList.add('selected');
                talleSeleccionado = t;
            };
            btn.className = "size-btn";
            sizeButtons.appendChild(btn);
        });
    } else {
        sizeArea.style.display = "none";
        talleSeleccionado = "N/A";
    }
}

function cambiarVista(img, nombre) {
    document.getElementById('main-img').src = img;
    document.getElementById('product-name').innerText = nombre;
    productoSeleccionado = nombre;
}

function enviarReserva() {
    if (talleSeleccionado === "" && document.getElementById('size-area').style.display !== "none") {
        alert("Por favor selecciona un talle");
        return;
    }
    const tel = "5491135884154";
    const msg = `Hola, quiero reservar *${productoSeleccionado}* talle *${talleSeleccionado}*. ¿Cuanto cuesta?. ¿Cómo puedo pagarlo?. Gracias`;
    window.open(`https://wa.me/${tel}?text=${encodeURIComponent(msg)}`);
}

// Cargar Remeras por defecto al iniciar
window.onload = () => cargarSeccion('remeras');