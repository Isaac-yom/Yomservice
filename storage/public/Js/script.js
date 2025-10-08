// Carousel //

document.addEventListener("DOMContentLoaded", function () {
    let currentIndex = 0;
    const visibleItems = 3; // Fixer à 3 éléments visibles

    function updateButtons() {
        const items = document.querySelectorAll('.property-item');
        const maxIndex = Math.max(0, Math.ceil(items.length / visibleItems) - 1);
        
        document.querySelector(".carousel-btn-left").style.display = currentIndex === 0 ? "none" : "flex";
        document.querySelector(".carousel-btn-right").style.display = currentIndex >= maxIndex ? "none" : "flex";
    }

    function moveCarousel(direction) {
        const carousel = document.querySelector('.property-carousel');
        const items = document.querySelectorAll('.property-item');
        if (items.length === 0) return;

        // Calcul basé sur 3 éléments fixes
        const itemWidth = items[0].offsetWidth;
        const gap = 10;
        const step = (itemWidth + gap) * visibleItems;
        
        const maxIndex = Math.max(0, Math.ceil(items.length / visibleItems) - 1);
        currentIndex = Math.max(0, Math.min(currentIndex + direction, maxIndex));
        
        carousel.style.transform = `translateX(${-currentIndex * step}px)`;
        updateButtons();
    }

    // Gestionnaires d'événements
    document.querySelector(".carousel-btn-left").addEventListener("click", () => moveCarousel(-1));
    document.querySelector(".carousel-btn-right").addEventListener("click", () => moveCarousel(1));

    window.addEventListener("resize", () => {
        currentIndex = 0;
        carousel.style.transform = 'translateX(0)';
        updateButtons();
    });

    updateButtons();
});


// ScrollToTop //

document.getElementById("scrollToTop").addEventListener("click", function () {
    window.scrollTo({
        top:0,
        behavior:"smooth"
    });
});


