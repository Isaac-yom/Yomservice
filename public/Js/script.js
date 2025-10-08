// Carousel //
document.addEventListener("DOMContentLoaded", function () {
    let currentIndex = 0;
    let visibleItems = window.innerWidth <= 768 ? 1 : 3; // Par défaut
    
    function updateVisibleItems() {
        visibleItems = window.innerWidth <= 768 ? 1 : 3; // Mise à jour
    }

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

        updateVisibleItems(); // Mets à jour le nombre d'éléments visibles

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
        document.querySelector('.property-carousel').style.transform = 'translateX(0)';
        updateVisibleItems();
        updateButtons();
    });

    updateButtons();
});



// ScrollToTop

const scrollBtn = document.getElementById('scrollToTop')

scrollBtn.addEventListener('click', function (e) {
    e.stopPropagation();
    e.preventDefault();
    window.scrollTo({
        top:0,
        behavior:"smooth"
    });
});

// MenuBar 

let menu = document.querySelector('#menu-bar')
let ul = document.querySelector('ul')

menu.addEventListener('click', () => {
    menu.classList.toggle('fa-close')
    ul.classList.toggle('active')
})


// Js pour eviter la redirection des liens principeaux au premier clique 
 
document.addEventListener('DOMContentLoaded', function () {
    const dropdownLinks = document.querySelectorAll('.dropdown > a');

    dropdownLinks.forEach(link => {
        let clickedOnce = false;

        link.addEventListener('click', function (e) {
            if (window.innerWidth <= 1187) {
                const menu = this.nextElementSibling;

                if (!menu.classList.contains('show')) {
                    e.preventDefault(); // Bloque la redirection
                    document.querySelectorAll('.dropdown-menu').forEach(m => m.classList.remove('show'));
                    menu.classList.add('show');
                    clickedOnce = true;
                } else if (clickedOnce) {
                    clickedOnce = false;
                }
            }
        });
    });

    // Fermer les menus si on clique ailleurs
    document.addEventListener('click', function (e) {
        if (!e.target.closest('.dropdown')) {
            document.querySelectorAll('.dropdown-menu').forEach(m => m.classList.remove('show'));
        }
    });
});
 

// JS POUR AJOUTER LES BIENS AUX FAVORIS 

document.addEventListener("DOMContentLoaded", function () {
    const favorites = JSON.parse(localStorage.getItem("favoris") || "[]");

    document.querySelectorAll(".property-favorite").forEach((favIcon) => {
        const id = favIcon.dataset.id;

        // Initialliser l'état visuel du coeur 
        if (favorites.includes(id)) {
            favIcon.querySelector("i").classList.remove("fa-regular");
            favIcon.querySelector("i").classList.add("fa-solid");
            favIcon.classList.add("favori-actif"); // Pour le style (couleur bleu)
            favIcon.setAttribute("title", "Retirer des favoris");
        }

        // Clique pour ajouter ou retirer aux favoris
        favIcon.addEventListener("click", function () {
            let updatedFavorites = JSON.parse(localStorage.getItem("favoris") || "[]");
            if (updatedFavorites.includes(id)) {
                // Supprimer l'id
                updatedFavorites = updatedFavorites.filter(item => item !== id);
                favIcon.querySelector("i").classList.remove("fa-solid");
                favIcon.querySelector("i").classList.add("fa-regular");
                favIcon.classList.remove("favori-actif"); // Pour le style
                favIcon.setAttribute("title", "Ajouter aux favoris");
            } else {
                // Ajouter l'id
                updatedFavorites.push(id);
                favIcon.querySelector("i").classList.remove("fa-regular");
                favIcon.querySelector("i").classList.add("fa-solid");
                favIcon.classList.add("favori-actif"); // Pour le style 
                favIcon.setAttribute("title", "Retirer des favoris");
            }

            localStorage.setItem("favoris", JSON.stringify(updatedFavorites));
            favorites = updatedFavorites; // Mise à jour pour le reste du clic 
        });
    });
}); 

