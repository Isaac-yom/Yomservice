<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">

        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>@yield('title', 'Termes et Conditions Utilisation')</title>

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

        <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,wght@0,400;0,500;0,700;1,400&display=swap" rel="stylesheet">

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

        <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">

        <script src="https://unpkg.com/alpinejs" defer></script>

        <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    
        <style>
            body {
                background: linear-gradient(to right, #F2F8FC, white);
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

        <!-- Terme & condition d'utilisation -->
    
        <div class="termes">
            <h2>Termes & Conditions d’Utilisation</h2>
            <hr>
            <h4>1. Introduction</h4>
            <p>
                En accédant au site <strong>Yom Service</strong>, vous acceptez pleinement et sans réserve les présentes conditions générales d’utilisation.
                Si vous n’acceptez pas ces termes, veuillez ne pas utiliser ce site.
            </p>

            <h4>2. Accès au site</h4>
            <p>
                Le site est accessible gratuitement à tout utilisateur disposant d’un accès à Internet.
                Tous les frais liés à l’accès (connexion, équipement, etc.) sont à votre charge.
            </p>

            <h4>3. Contenu du site</h4>
            <p>
                Les informations diffusées sur le site sont fournies à titre indicatif.
                Malgré notre vigilance, nous ne garantissons pas l’exactitude ou l’actualité des contenus publiés.
            </p>

            <h4>4. Comportement de l’utilisateur</h4>
            <p>
                Vous vous engagez à utiliser ce site de manière responsable et légale,
                sans diffuser de contenu illicite, diffamatoire, ou portant atteinte aux droits d’autrui.
            </p>

            <h4>5. Propriété intellectuelle</h4>
            <p>
                Tous les contenus présents sur le site (textes, images, logo…) sont protégés par le droit d’auteur.
                Toute reproduction ou diffusion non autorisée est strictement interdite.
            </p>

            <h4>6. Liens hypertextes</h4>
            <p>
                Le site peut contenir des liens vers d’autres sites.
                <strong>Yom Service</strong> n'est pas responsable du contenu de ces sites externes.
            </p>

            <h4>7. Données personnelles</h4>
            <p>
                Pour plus d’informations sur la gestion de vos données, veuillez consulter notre
                <a href="{{ route('legal.notice') }}">page Mentions Légales</a>.
            </p>

            <h4>8. Modification des conditions</h4>
            <p>
                <strong>Yom Service</strong> se réserve le droit de modifier les présentes conditions à tout moment.
                L’utilisateur est invité à les consulter régulièrement.
            </p>

            <h4>9. Loi applicable</h4>
            <p>
                Les présentes conditions sont régies par le droit béninois.
                En cas de litige, les juridictions béninoises seront seules compétentes.
            </p>

            <h4>10. Dernière mise à jour</h4>
            <p class="last-update">Ces conditions ont été mises à jour pour la dernière fois le : <strong>10/06/2025</strong></p>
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