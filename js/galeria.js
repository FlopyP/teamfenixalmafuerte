let scrollAmount = 0;

function changeImage(carouselId, imageSrc) {
    const mainImage = document.querySelector(`#${carouselId} .main-image img`);
    mainImage.src = imageSrc;
}

function scrollCarousel(carouselId, direction) {
    const carousel = document.querySelector(`#${carouselId} .thumbnail-row`);
    const scrollStep = 100; // Distancia de desplazamiento
    const maxScroll = carousel.scrollWidth - document.querySelector(`#${carouselId} .carousel`).clientWidth;

    // Accedemos al scrollAmount único para este carrusel
    let scrollAmount = parseInt(carousel.getAttribute('data-scroll')) || 0;
    scrollAmount += direction * scrollStep;

    // Limitar el scrollAmount para que no salga de los límites
    if (scrollAmount < 0) {
        scrollAmount = 0;
    } else if (scrollAmount > maxScroll) {
        scrollAmount = maxScroll;
    }

    // Aplicar la transformación de desplazamiento
    carousel.style.transform = `translateX(-${scrollAmount}px)`;
    carousel.setAttribute('data-scroll', scrollAmount); // Guardar la posición de scroll
}



