<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">

        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>@yield('title', 'Rechercher un bien')</title>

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

        <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">

        <script src="https://unpkg.com/alpinejs" defer></script>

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

        <h2 class="title-search">
            🏡 Trouvez la maison qui vous convient avec <span style="color: #007bff;">Yom Service</span>
        </h2>

        <div data-aos="fade-up" data-aos-delay="400" data-aos-duration="1000" class="search-container">
            <div class="search-form-box">
                <h3 class="title-form">Rechercher un bien</h3>

                <form action="{{ route('recherche.rechercher') }}" method="GET">
                    <div class="form-group">
                        <div class="input-box">
                            <select name="type">
                                <option value="Tous les biens" {{ request('type') == 'Tous les biens' ? 'selected' : '' }}>Tous les biens</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->name }}" {{ request('type') == $category->name ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach 
                            </select>
                            <i class="fas fa-home"></i>
                        </div>

                        <div class="input-box">
                            <select name="localisation">
                                @php
                                    $villes = [
                                        'adjagbo', 'tokan', 'agassa-godomey', 'ahossougbéta', 'aithédji', 'arconville',
                                        'cocokodji', 'cocotomey', 'dèkounbgé', 'glo', 'godomey', 'hêvié', 'houèto',
                                        'maria gléta', 'mènontin', 'ouèdo', 'tankpè', 'togbin', 'womey', 'zinvié',
                                        'zoca', 'zogbadjè', 'zopah', 'zoundja'
                                    ];
                                @endphp

                                <option disabled {{ request('localisation') ? '' : 'selected' }}>Ville/Quartier</option>
                                @foreach($villes as $ville)
                                    <option value="{{ $ville }}" {{ request('localisation') == $ville ? 'selected' : '' }}>
                                        {{ ucfirst($ville) }}
                                    </option>
                                @endforeach
                            </select>
                            <i class="fas fa-map-marker-alt"></i>
                        </div>

                        <div class="input-box">
                            <select name="budget">
                                <option disabled {{ request('budget') ? '' : 'selected' }}>Budget</option>
                                <option value="moins de 50M" {{ request('budget') == 'moins de 50M' ? 'selected' : '' }}>Moins de 50 mil</option>
                                <option value="50M-20M" {{ request('budget') == '50M-20M' ? 'selected' : '' }}>20 mil - 50 mil</option>
                                <option value="plus de 50M" {{ request('budget') == 'plus de 50M' ? 'selected' : '' }}>Plus de 50 mil</option>
                            </select>
                            <i class="fas fa-dollar-sign"></i>
                        </div>

                        <div class="input-box">
                            <select name="offre">
                                <option disabled {{ request('offre') ? '' : 'selected' }}>Offre</option>
                                <option value="Tous" {{ request('offre') == 'Tous' ? 'selected' : '' }}>Tous</option>
                                <option value="A louer" {{ request('offre') == 'A louer' ? 'selected' : '' }}>Location</option>
                                <option value="A vendre" {{ request('offre') == 'A vendre' ? 'selected' : '' }}>Vente</option>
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

        <P class="paragraphe-search text-secondary">
            🔍 Voici les résultats correspondant à vos critères, des biens confortables soigneusement sélectionnés pour vous:
        </P>


        <div data-aos="fade-up" data-aos-delay="400" data-aos-duration="1000" class="louer-container-wrapper">
            <div class="louer-property">
                @if($biens->count() > 0)                    
                    @foreach($biens as $bien)
                        <div data-aos="fade-up" data-aos-delay="400" data-aos-duration="1000" class="louer-item">
                            <!--- 9ème annonce --->
                            <span class="louer-badge">{{ $bien->status }}</span>
                            <div class="louer-favorite"><i class="fa-regular fa-heart"></i></div>
                            <a href="{{ route('biens.show', $bien->id) }}">
                                <img src="{{ asset('images/' . $bien->image) }}" alt="">
                                <div class="louer-card-content">
                                    <h3><i class="fa-solid fa-location-dot"></i> {{ $bien->localisation }}</h3>
                                    <p>{{ Str::limit($bien->description, 50) }}</p>
                                    <p class="budget"><i class="fa-solid fa-tag"></i> Prix : <span class="bol">{{ number_format($bien->price,0, ',', ' ') }} fcfa</span></p>
                                    <div class="louer-icons">
                                        <span><i class="fa-solid fa-vector-square"></i> {{ $bien->area }} m²</span>
                                        <span><i class="fa-solid fa-bed"></i> {{ $bien->rooms }}</span>
                                    </div>
                                </div>
                            </a>
                        </div>
                    @endforeach  
                @else
                    <p style="font-size: 16px;" class="text-danger">Aucun bien ne correspond à votre recherche.</p>
                @endif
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
    </body>
</html>        