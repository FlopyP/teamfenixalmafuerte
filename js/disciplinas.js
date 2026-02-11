/**
 * Cambia la imagen principal dentro del grupo actual
 */
function changeImage(element, title, desc) {
    // Buscamos el contenedor padre que agrupa este carrusel específico
    const group = element.closest('.gallery-group');
    
    // Buscamos la imagen y textos SOLO dentro de ese grupo
    const mainImg = group.querySelector('.current-img');
    const titleElem = group.querySelector('.photo-title');
    const descElem = group.querySelector('.photo-desc');

    // Actualizamos el contenido
    mainImg.src = element.src;
    titleElem.innerText = title;
    descElem.innerText = desc;

    // Actualizamos la clase active en las miniaturas de este grupo
    group.querySelectorAll('.thumb').forEach(t => t.classList.remove('active'));
    element.classList.add('active');
}

/**
 * Mueve el scroll de las miniaturas
 */
function moveScroll(button, direction) {
    // Buscamos el contenedor de miniaturas hermano del botón presionado
    const container = button.parentElement.querySelector('.thumbnails-container');
    const scrollStep = 200; // Píxeles a mover
    
    container.scrollBy({
        left: direction * scrollStep,
        behavior: 'smooth'
    });
}

/**
 * OPCIONAL: Autoplay cada 10 segundos para cada carrusel
 */
// document.querySelectorAll('.gallery-group').forEach(group => {
//     setInterval(() => {
//         const thumbs = group.querySelectorAll('.thumb');
//         const activeThumb = group.querySelector('.thumb.active');
//         let nextIndex = Array.from(thumbs).indexOf(activeThumb) + 1;

//         if (nextIndex >= thumbs.length) nextIndex = 0;
        
//         // Llamamos a la función de cambio con la siguiente miniatura
//         const nextThumb = thumbs[nextIndex];
//         changeImage(nextThumb, nextThumb.alt, ""); // Puedes personalizar el texto aquí
        
//         // Scroll automático suave hacia la miniatura activa
//         nextThumb.scrollIntoView({ behavior: 'smooth', inline: 'center', block: 'nearest' });
//     }, 10000);
// });