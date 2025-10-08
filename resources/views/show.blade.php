<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">

        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>@yield('title', 'Détails sur les biens')</title>

        <!--- SEO pour Google--->

        <meta name="description" content="Yom Service est une agence immobilière locale basée à Abomey-Calavi. Nous vous aidons à louer, vendre ou acheter des biens en toute confiance.">

        <meta name="keywords" content="immobilier Abomey-Calavi, maison à louer, terrain à vendre, agence immobilière Bénin, location, vente, achat">

        <meta name="robots" content="index, follow">

        <!-- Réseau sociaux (Open Graph) -->

        <meta property="og:title" content="Yom Service Immobilier à Abomey-Calavi">

        <meta property="og:description" content="Louez, achetez ou vendez votre bien immobilier à Abomey-Calavi avec Yom Service.">

        <meta property="og:image" content="{{ asset('images/class1.jpg') }}">

        <meta property="og:url" content="https://yomservice.com">

        <meta property="og:type" content="website">

        <!-- FavIcon (Logo dans longlet) -->

        <link rel="icon" type="image/png" href="{{ asset('images/logo.jpg') }}">

        <link href="https://fonts.googleapis.com/css2?family=Lora:wght@400;500&family=Merriweather:wght@300;400;700&family=Gentium+Plus:wght@400;700&display=swap" rel="stylesheet">

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

        <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,wght@0,400;0,500;0,700;1,400&display=swap" rel="stylesheet">

        <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">

        <script src="https://unpkg.com/alpinejs" defer></script>

        <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    
        <style>
            body {
                background-color: #F4F1F8;
                font-family: 'Times New Roman', Times, serif;
            }
        </style>
    </head>
    <body>

        <!------- HEADER ------->

        <nav>
            <!-- LE MENU -->
            <i class="fa-solid fa-bars" id="menu-bar"></i>

            <a href="{{ route('home') }}" class="logo">
                <img src="{{ asset('images/class-removebg-preview.png') }}" alt="">
            </a>

            <ul>
                <li><a href="{{ route('home') }}" class="active">accueil</a></li>

                <li class="dropdown">
                    <a href="{{ route('rent') }}">à louer</a>
                    <div class="dropdown-menu">
                        <a href="{{ route('rent') }}" class="menu-title"><i class="fas fa-list"></i> Biens à louer</a>
                        <a href="{{ route('house') }}"><i class="fas fa-house-user"></i> Maison à louer</a>
                        <a href="{{ route('apartment') }}"><i class="fas fa-building"></i> Appartement à louer</a>
                        <a href="{{ route('villa') }}"><i class="fas fa-store"></i> Villa, Bureaux et Boutiques à louer</a>
                    </div>
                </li>

                <li class="dropdown">
                    <a href="{{ route('sell') }}">à vendre</a>
                    <div class="dropdown-menu">
                        <a href="{{ route('sell') }}" class="menu-title"><i class="fas fa-list"></i> Biens à vendre</a>
                        <a href="{{ route('homes') }}"><i class="fas fa-home"></i> Maison à vendre</a>
                        <a href="{{ route('appartment') }}"><i class="fas fa-city"></i> Appartement à vendre</a>
                        <a href="{{ route('land') }}"><i class="fas fa-map-marked-alt"></i> Terrains à vendre</a>
                    </div>
                </li>

                <li class="dropdown">
                    <a href="{{ route('furnished') }}">meublés</a>
                    <div class="dropdown-menu">
                        <a href="{{ route('furnished') }}" class="menu-title"><i class="fas fa-list"></i> Biens meublés</a>
                        <a href="{{ route('villa.furnished') }}"><i class="fas fa-couch"></i> Villas meublées</a>
                        <a href="{{ route('apartment.furnished') }}"><i class="fas fa-bed"></i> Appartements meublés</a>
                    </div>
                </li>

                <li class="dropdown">
                    <a href="{{ route('sell.rent') }}">vendre/louer</a>
                    <div class="dropdown-menu">
                        <a href="{{ route('sell.rent') }}" class="menu-title"><i class="fas fa-list"></i> Confier un bien</a>
                        <a href="{{ route('sell.submit') }}"><i class="fas fa-hand-holding-usd"></i> Mettre en vente</a>
                        <a href="{{ route('rent.submit') }}"><i class="fas fa-file-contract"></i> Mettre en location</a>
                        <a href="{{ route('property.management') }}"><i class="fas fa-warehouse"></i> Gestion des biens</a>
                    </div>
                </li>

                <li class="dropdown">
                    <a href="{{ route('agency') }}">l'agence</a>
                    <div class="dropdown-menu">
                        <a href="{{ route('agency') }}" class="menu-title"><i class="fas fa-building"></i> Présentation de l'agence</a>
                        <a href="{{ route('market') }}"><i class="fas fa-chart-line"></i> Le marché de l'immobilier</a>
                        <a href="{{ route('advice') }}"><i class="fas fa-newspaper"></i> Conseils et actualités</a>
                        <a href="{{ route('favoris') }}"><i class="fas fa-heart"></i> Voir mes favoris</a>
                    </div>
                </li>

                <li><a href="{{ route('contact') }}">contact</a></li>
            </ul>

            <div class="button">
                <a href="{{ route('request') }}"><i class="fas fa-edit"></i> Faire une demande</a>
            </div>
        </nav>
        <!----- DETAILS DE BIEN ----->

        <div class="container-fluid px-0">
            <div id="diaporama" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner">
                    {{-- Image principale --}}
                    <div class="carousel-item active">
                        <img src="{{ asset('images/' . $bien->image) }}" alt="" class="w-100 d-block">
                    </div>

                    {{-- Images supplémentaires --}}
                    @if(!empty($bien->images) && is_array($bien->images))
                        @foreach($bien->images as $img)
                            <div class="carousel-item">
                                <img src="{{ asset('images/' . $img) }}" alt="" class="w-100 d-block">
                            </div>
                        @endforeach
                    @endif
                </div>

                {{-- Boutons de navigation --}}
                <button type="button" class="carousel-bt carousel-control-prev" data-bs-target="#diaporama" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon"></span>
                </button>

                <button type="button" class="carousel-bt carousel-control-next" data-bs-target="#diaporama" data-bs-slide="next">
                    <span class="carousel-control-next-icon"></span>
                </button>
            </div>
        </div>

        <!-- La description -->
         
        <div class="description">
            <h4>Description du bien</h4>
            <p class="text-secondary">{{ $bien->description }}</p>
            <h5 class="text-dark">Loyer : {{ number_format($bien->price, 0, ',', ' ') }} mil</h5>
            <hr>
            <h5 class="text-center text-secondary">Êtes-vous intéressé par ce bien ?</h5>

            @if(session('success')) 
                <div class="alert alert-success">
                    {{ (session('success')) }}
                </div>
            @endif

            <div class="form-description">
                <h5 class="text-center text-primary">Entrer vos informations pour formuler une requête.</h5>
                <form action="{{ route('message.store') }}" method="post">
                    @csrf
                    <label for="nom">Nom</label>
                    <input type="text" id="nom" name="name" required>

                    <label for="prenom">Prénom</label>
                    <input type="text" id="prenom" name="prenom" required>

                    <label for="email">Email</label>
                    <input type="email" name="email" id="email" required>

                    <label for="numero">Numéro à contacter</label>
                    <input type="number" name="numero" id="numero" required>

                    <label for="message">Message</label>
                    <textarea name="message" id="message" required></textarea>

                    <input type="hidden" name="bien_id" value="{{ $bien->id }}">

                    <div class="demande-btn">
                        <button type="submit"><i class="fa-solid fa-envelope"></i> Envoyer</button>
                        <a href="https://api.whatsapp.com/send/?phone=%2B22961524582&text=Bonjour+monsieur/madame%0AJ%27esp%C3%A8re+que+vous+allez+tr%C3%A8s+bien" target="_blank"><i class="fa-brands fa-whatsapp"></i> WhatsApp</a>
                    </div>
                </form>
            </div>   
            <p class="retour" onclick="window.history.back()">Revenir à la page précédente ></p> 
        </div>

        <!----- FOOTER ----->
        
        <footer>
          
            <div data-aos="fade-left" data-aos-delay="400" data-aos-duration="1000" class="footer-container">
              <div class="footer-section">
                <h2>Agence Immobilière YS</h2>
                <img src="{{ asset('images/logo.jpg') }}" alt="">
                <div class="social-link">
                    <a href="https://vm.tiktok.com/ZMrHnpCWG/"><i class="fa-brands fa-tiktok"></i></a>
                    <a href="https://www.facebook.com/Zounpkin"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="https://www.linkedin.com/company/yom-service/"><i class="fa-brands fa-linkedin-in"></i></a>
                </div>
                <a href="{{ route('legal.notice') }}">Mention légale</a>
              </div>

                <div class="footer-section">
                 <h2>À Propos de Nous</h2>
                 <p>
                    Notre équipe expérimentée est à votre disposition pour répondre à toutes vos questions et vous aider à
                    concrétiser votre projet immobilier en toute sérénité.
                  </p>
                </div>

              <div class="footer-section">
                <h2>Adresse</h2>
                <h6><i class="fa-solid fa-location-dot"></i> Calavi Finafa, en face de l'Epp Finafa, Von clinique HOREB, à 5 secondes de l'Epp Bakhita.</h6>
                <h6 class="wrap"><i class="fa-solid fa-phone"></i> & <i class="fa-brands fa-whatsapp"></i> <a href="https://api.whatsapp.com/send/?phone=%2B22961524582&text=Bonjour+monsieur/madame%0AJ%27esp%C3%A8re+que+vous+allez+tr%C3%A8s+bien">(+229) 01 61 52 45 82</a></h6>
                <h6><i class="fa-solid fa-phone"></i> (+229) 01 41 73 73 49</h6>
              </div>
            </div>
        </footer>   

      <!---- FOOTER BOTTOM ---->

        <div x-data class="footer-bottom">
            <h3 data-aos="fade-up" data-aos-delay="400" data-aos-duration="1000">Copyright &copy; <span x-text="new Date().getFullYear()"></span> Yom Service-Tous Droits Réservés</h3>
            <h3 data-aos="fade-up" data-aos-delay="400" data-aos-duration="1000"><a href="{{ route('terms.conditions') }}">Terme & Condition d'Utilisation</a></h3>

            <div class="social" id="scrollToTop">
                <i class="fas fa-long-arrow-alt-up"></i>
            </div>
        </div>

        <script src="{{ asset('Js/script.js') }}"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
        <script>
            AOS.init();
        </script>
    </body>
</html>        