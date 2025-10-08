<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">

        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>@yield('title', 'Yom Service Immobilier à Abomey-Calavi, spécialiste en location, vente et gestion.')</title>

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

        <!--- Police d'écriture --->

        <link href="https://fonts.googleapis.com/css2?family=Lora:wght@400;500&family=Merriweather:wght@300;400;700&family=Gentium+Plus:wght@400;700&display=swap" rel="stylesheet">

        <!--- Font awesome for Icons --->

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

        <!--- Bootstrap --->

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

        <!--- Librairie aos pour l'animation d'entrée --->

        <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">

        <!--- Link AlpineJs --->

        <script src="https://unpkg.com/alpinejs" defer></script>

        <!--- CSS --->

        <link rel="stylesheet" href="{{ asset('css/style.css') }}">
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


        <!------ BIENVENUE ------->

        <div class="hero">
            <div data-aos="fade-up" data-aos-delay="400" data-aos-duration="1000" class="hero-content">
                <h2 class="titre">Bienvenue chez Yom Service</h2>
                <p class="paragraphe">Découvrez les meilleures offres immobilières du moment !</p>
            </div>
            
            <!------ FROMULAIRE ------>

            <div data-aos="fade-up" data-aos-delay="400" data-aos-duration="1000" class="containers">
                <div class="form-containers">
                    <h3 class="title-form">Rechercher un bien</h3>

                    <form action="{{ route('recherche.rechercher') }}" method="GET">
                        <div class="form-group">
                            <div class="input-box">
                                <select name="type">
                                    <option selected disabled value="type de bien">Type de bien</option>
                                    <option value="Tous les biens">Tous les biens</option>
                                    <option value="Appartement à louer">Appartement à louer</option>
                                    <option value="Appartement à vendre">Appartement à vendre</option>
                                    <option value="Appartements meublés">Appartements meublés</option>
                                    <option value="Maison à louer">Maison à louer</option>
                                    <option value="Terrain à vendre">Terrain à vendre</option>
                                    <option value="Villa, Bureaux et Boutiques">Villa, Bureaux et Boutiques</option>
                                    <option value="Villas meublées">Villas meublées</option>
                                </select>
                                <i class="fas fa-home"></i>
                            </div>

                            <div class="input-box">
                                <select name="localisation">
                                    <option selected disabled value="ville/quartier">Ville/Quartier</option>
                                    <option value="adjagbo">Ajagbo</option>
                                    <option value="tokan">Tokan</option>
                                    <option value="agassa-godomey">Agassa-Godomey</option>
                                    <option value="ahossougbéta">Ahossougbéta</option>
                                    <option value="aithédji">Aithédji</option>
                                    <option value="arconville">Arconville</option>
                                    <option value="cocokodji">Cocokodji</option>
                                    <option value="cocotomey">Cocotomey</option>
                                    <option value="dèkounbgé">Dèkoungbé</option>
                                    <option value="glo">Glo</option>
                                    <option value="godomey">Godomey</option>
                                    <option value="hêvié">Hêvié</option>
                                    <option value="houèto">Houèto</option>
                                    <option value="maria gléta">Maria Gléta</option>
                                    <option value="mènontin">Mènontin</option>
                                    <option value="ouèdo">Ouèdo</option>
                                    <option value="tankpè">Tankpè</option>
                                    <option value="togbin">Togin</option>
                                    <option value="womey">Womey</option>
                                    <option value="zinvié">Zinvié</option>
                                    <option value="zoca">Zoca</option>
                                    <option value="zogbadjè">Zogbadjè</option>
                                    <option value="zopah">Zopah</option>
                                    <option value="zoundja">Zoundja</option>
                                </select>
                                <i class="fas fa-map-marker-alt"></i>
                            </div>

                            <div class="input-box">
                                <select name="budget">
                                    <option selected disabled value="budget">Budget</option>
                                    <option value="moins de 50M">Moins de 50 mil</option>
                                    <option value="50M-20M">20 mil-50 mil</option>
                                    <option value="plus de 50M">Plus de 50 mil</option>
                                </select>
                                <i class="fas fa-dollar-sign"></i>
                            </div>

                            <div class="input-box">
                                <select name="offre">
                                    <option selected disabled value="offre">Offre</option>
                                    <option value="Tous">Tous</option>
                                    <option value="A louer">Location</option>
                                    <option value="A vendre">Vendre</option>
                                </select>
                                <i class="fas fa-building"></i>
                            </div>
                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn-rechercher">Rechercher</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!------- PRESENTATION ------->

        <div class="container">
            <div data-aos="fade-right" data-aos-delay="400" data-aos-duration="1000" class="card-container">
                <div class="corner-blue"></div>
                <div class="image">
                    <img src="{{ asset('images/partenaire.jpeg') }}" alt="Maison moderne">
                </div>
            </div>

            <div data-aos="fade-left" data-aos-delay="400" data-aos-duration="1000" class="text-section">
                <h2><span class="blue-bar-title"></span> YS - Votre Partenaire Immobilier de Confiance.</h2>

                <p><strong>Yom Service</strong> est une agence immobilière spécialisée dans la
                    <a href=" {{ route('sell.rent') }} ">vente</a>, la <a href=" {{ route('rent') }} ">location</a> et la <a href="{{ route('property.management') }}">gestion de biens immobiliers</a>.
                    Grâce à une équipe compétente, et expérimentée, nous nous distinguons par notre professionnalisme,
                    notre engagement envers nos clients et notre parfaite connaissance du marché immobilier local.
                </p>

                <p>Que vous souhaitiez <a href="{{ route('sell.rent') }}">acheter</a>, <a href=" {{ route('rent') }} ">louer</a>, ou gérer votre
                    patrimoine immoblier, <strong>Yom Service</strong> vous accompagne avec 
                    éfficacité, transparence et expertise pour concrétiser vos projets en toutes sérénité,
                    en vous offrant un service personnalisé, un accompagnement sur mesure et des conseils avisés à chaque étape.
                </p>
            </div>
        </div>

        <div data-aos="fade-up" data-aos-delay="400" data-aos-duration="1000" class="title-container">
            <div class="line"></div>
            <div class="title">BIENS</div>
            <div class="line"></div>
        </div>

        <!------- CATALOGUE DES BIENS ------->

        <div data-aos="fade-up" data-aos-delay="400" data-aos-duration="1000" class="property-container">
            <h2>Trouvez vos biens en un clic</h2>

            <div class="property-carousel-wrapper">
                <div class="property-carousel">
                    <!----- Troisième annonce ----->
                    @foreach($biens as $bien)
                    <div class="property-item">
                        <span class="property-badge">{{ $bien->status }}</span>
                        <div class="property-favorite" data-id="{{ $bien->id }}"><i class="fa-regular fa-heart"></i></div>
                        <a href="{{ route('biens.show', $bien->id) }}">
                            <img src="{{ asset('images/' . $bien->image) }}" alt="">
                            <div class="property-card-content">                 
                                <h3><i class="fa-solid fa-location-dot"></i> {{ $bien->localisation }}</h3>
                                <p>{{ Str::limit($bien->description, 50) }}</p>
                                <p class="price"><i class="fa-solid fa-tag"></i> Prix : <span class="bold">{{ number_format($bien->price,0, ',', ' ') }} fcfa</span></p>
                                <div class="property-icons">
                                    <span><i class="fa-solid fa-vector-square"></i>{{ $bien->area }} m²</span>
                                    <span><i class="fa-solid fa-bed"></i> {{ $bien->rooms }} </span>
                                </div>    
                            </div>
                        </a>                        
                    </div>
                    @endforeach
                </div>


                <!---- Chevron ---->
                <div class="carousel-btn carousel-btn-left" onclick="moveCarousel(-1)">
                    <i class="fa-solid fa-chevron-left"></i>
                </div>

                <div class="carousel-btn carousel-btn-right" onclick="moveCarousel(1)">
                    <i class="fa-solid fa-chevron-right"></i>
                </div>
            </div>    
        </div>
        
        <!------ CATALOGE PARCELLES ------>

        <div class="parcel-container">
            <div data-aos="fade-right" data-aos-delay="400" data-aos-duration="1000" class="content">
                <div class="box">
                    <div class="title">
                        <div class="bar"></div>
                        <h2><span>Yom Service</span>, votre partenaire pour des parcelles sécurisées.</h2>
                    </div>
                    <p> 
                        Chez <strong>Yom Service</strong>, nous transformons vos rêves de parcelle en réalité. 
                        Avec une expertise inégalée sur le marché, nous vous offrons des solutions clés en main 
                        pour des investissements sûrs et rentables. Faites confiance à <strong>Yom Service</strong> 
                        pour des parcelles qui répondent à vos attentes et dépassent vos espérances.
                    </p>
                    <a href=" {{ route('land') }} " class="btn">Découvrez nos parcelles</a>
                </div>
            </div>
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
            <h3 data-aos="fade-up" data-aos-delay="400" data-aos-duration="1000" >Copyright &copy; <span x-text="new Date().getFullYear()"></span> Yom Service-Tous Droits Réservés</h3>
            <h3 data-aos="fade-up" data-aos-delay="400" data-aos-duration="1000" ><a href="{{ route('terms.conditions') }}">Terme & Condition d'Utilisation</a></h3>

            <div class="social" id="scrollToTop">
                <i class="fas fa-long-arrow-alt-up"></i>
            </div>
        </div>
        
        <script src="{{ asset('Js/script.js') }}"></script>

        <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
        <script>
            AOS.init();
        </script>


        <script>
            $(document).ready(function() {
                $('.select2').select2();
            }); 
        </script>
    </body>
</html>        












       












