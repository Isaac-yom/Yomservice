<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">

        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Yom Service</title>

        <link href="https://fonts.googleapis.com/css2?family=Lora:wght@400;500&family=Merriweather:wght@300;400;700&family=Gentium+Plus:wght@400;700&display=swap" rel="stylesheet">

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">


        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">


        <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    </head>
    <body>

        <!------- HEADER ------->

        <nav>

            <a href="{{ route('home') }}" class="logo">
                <img src="{{ asset('images/class-removebg-preview.png') }}" alt="">
            </a>


            <ul>
                <li><a href="{{ route('home') }}" class="active">accueil</a></li>

                <li class="dropdown">
                    <a href="{{ route('louer') }}">a louer</a>
                    <div class="dropdown-menu">
                        <a href="{{ route('maison') }}"><i class="fas fa-house-user"></i> Maison à louer</a>
                        <a href="{{ route('appartement') }}"><i class="fas fa-building"></i> Appartement à louer</a>
                        <a href="{{ route('villa') }}"><i class="fas fa-store"></i> Villa, Bureaux et Boutiques à louer</a>
                    </div>
                </li>

                <li class="dropdown">
                    <a href="{{ route('vendre') }}">a vendre</a>
                    <div class="dropdown-menu">
                        <a href="{{ route('homs') }}"><i class="fas fa-home"></i> Maison à vendre</a>
                        <a href="{{ route('appartment') }}"><i class="fas fa-city"></i> Appartement à vendre</a>
                        <a href="{{ route('terrain') }}"><i class="fas fa-map-marked-alt"></i> Terrains à vendre</a>
                    </div>
                </li>

                <li class="dropdown">
                    <a href="{{ route('meuble') }}">meubles</a>
                    <div class="dropdown-menu">
                        <a href="{{ route('villa_meuble') }}"><i class="fas fa-couch"></i> Villa meublées</a>
                        <a href="{{ route('appartement_meuble') }}"><i class="fas fa-bed"></i> Appartement meublées</a>
                    </div>
                </li>

                <li class="dropdown">
                    <a href="{{ route('vendre_louer') }}">vendre/louer</a>
                    <div class="dropdown-menu">
                        <a href="{{ route('mettre_en_vente') }}"><i class="fas fa-hand-holding-usd"></i> Mettre en vente</a>
                        <a href="{{ route('mettre_en_location') }}"><i class="fas fa-file-contract"></i> Mettre en location</a>
                        <a href="{{ route('gestion_bien') }}"><i class="fas fa-warehouse"></i> Gestion des biens</a>
                    </div>
                </li>

                <li class="dropdown">
                    <a href="{{ route('agence') }}">l'agence</a>
                    <div class="dropdown-menu">
                        <a href="{{ route('marche') }}"><i class="fas fa-chart-line"></i> Le marché de l'immobilier</a>
                        <a href="{{ route('conseil') }}"><i class="fas fa-newspaper"></i> Conseils et actualité immobilier</a>
                    </div>
                </li>

                <li><a href="{{ route('contact') }}">contact</a></li>
            </ul>

            <div class="button">
                <a href="{{ route('demande') }}"><i class="fas fa-edit"></i> Faire une demande</a>
            </div>    
        </nav>

        <!------ BIENVENUE ------->

        <div class="hero">
            <div class="hero-content">
                <h2 class="titre">Bienvenue chez Yom Service</h2>
                <p class="paragraphe">Nous vous offrons les meilleures offres immobilières</p>
            </div>
            
            <!------ FROMULAIRE ------>

            <div class="container">
                <div class="form-container">
                    <h3 class="title-form">Rechercher un bien</h3>

                    <form action="">
                        <div class="form-group">
                            <div class="input-box">
                                <select>
                                    <option selected disabled value="type de bien">Type de bien</option>
                                    <option value="appartement">Appartement</option>
                                    <option value="maison">Maison</option>
                                    <option value="terrain">Terrain</option>
                                </select>
                                <i class="fas fa-home"></i>
                            </div>

                            <div class="input-box">
                                <select>
                                    <option selected disabled value="ville/quartier">Ville/Quartier</option>
                                    <option value="cotonou">Cotonou</option>
                                    <option value="abomey-calavi">Abomey-Calavi</option>
                                    <option value="porto-novo">Porto-Novo</option>
                                </select>
                                <i class="fas fa-map-marker-alt"></i>
                            </div>

                            <div class="input-box">
                                <select>
                                    <option selected disabled value="budget">Budget</option>
                                    <option value="moins de 50M">Moins de 50M</option>
                                    <option value="50M-20M">20M-50M</option>
                                    <option value="plus de 50M">Plus de 50M</option>
                                </select>
                                <i class="fas fa-dollar-sign"></i>
                            </div>

                            <div class="input-box">
                                <select>
                                    <option selected disabled value="offre">Offre</option>
                                    <option value="achat">Achat</option>
                                    <option value="location">Location</option>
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
            <div class="card-container">
                <div class="corner-blue"></div>
                <div class="image">
                    <img src="{{ asset('images/1713480417691.jpg') }}" alt="Maison moderne">
                </div>
            </div>

            <div class="text-section">
                <h2><span class="blue-bar-title"></span> <strong>YS</strong> - Votre Partenaire Immobilier de Confiance.</h2>

                <p><strong>Yom Service</strong> est une agence immobilière spécialisée dans la
                    <a href="#">vente</a>, la <a href="#">location</a> et la <a href="#">gestion de biens immobilier</a>.
                    Grâce à une équipe compétente, et expérimentée, nous nous distinguons par notre professionnalisme,
                    notre engagement envers nos clients et notre parfaite connaissance du marché immobilier local.
                </p>

                <p>Que vous souhaitiez <a href="#">acheter</a>, <a href="#">louer</a>, ou gérer votre
                    patrimoine immoblier, <strong>Yom Service</strong> vous accompagne avec 
                    éfficacité, transparence et expertise pour concrétiser vos projets en toutes sérénité,
                    en vous offrant un service personnalisé, un accompagnement sur mesure et des conseils avisés à chaque étape.
                    Grâce à notre réseau étendu et notre connaissance approfondie du marché, nous mettons tout en oeuvre
                    pour vous proposer les meilleures opportunités.
                </p>
            </div>
        </div>

        <div class="title-container">
            <div class="line"></div>
            <div class="title">BIENS</div>
            <div class="line"></div>
        </div>

        <!------- CATALOGUE DES BIENS ------->

        <div class="property-container">
            <h2>Trouvez vos biens en un clic</h2>

            <div class="property-carousel-wrapper">
                <div class="property-carousel">
                    <!----- Première annonce ---->

                    <div class="property-item">
                        <span class="property-badge">A louer</span>
                        <div class="property-favorite"><i class="fa-regular fa-heart"></i></div>
                        <a href="#">
                            <img src="{{ ('images/WhatsApp Image 2025-03-14 at 11.27.44.jpeg') }}" alt="Maison 1">
                            <div class="property-card-content">
                                <h3><i class="fa-solid fa-location-dot"></i>Calavi Tokan AHOSSOUGBETA</h3>
                                <p>Location à Calavi Tokan non loin du carrefour chez Bern...</p>
                                <p class="price"><i class="fa-solid fa-tag"></i> Prix : <span class="bold">150 mil</span></p>
                                <div class="property-icons">
                                    <span><i class="fa-solid fa-car"></i> 3</span>
                                    <span><i class="fa-solid fa-bed"></i> 5</span>
                                </div>
                            </div>
                        </a>
                    </div>

                    

                    <!-- Deuxième annonce -->
                    <div class="property-item">
                        <span class="property-badge">A louer</span>
                        <div class="property-favorite"><i class="fa-regular fa-heart"></i></div>
                        <a href="#">
                            <img src="{{ asset('images/WhatsApp Image 2025-03-14 at 11.27.21.jpeg') }}" alt="Maison 2">
                            <div class="property-card-content">
                                <h3><i class="fa-solid fa-location-dot"></i>Calavi PARANA</h3>
                                <p>Location à Calavi PARANA, un appartement duplex de 2 chambre...</p>
                                <p class="price"><i class="fa-solid fa-tag"></i> Prix : <span class="bold">250 mil</span></p>
                                <div class="property-icons">
                                    <span><i class="fa-solid fa-car"></i> 2</span>
                                    <span><i class="fa-solid fa-bed"></i> 3</span>
                                </div>
                            </div>
                        </a>
                    </div>
                   


                    <!----- Troisième annonce ----->
                    <div class="property-item">
                        <span class="property-badge">A louer</span>
                        <div class="property-favorite"><i class="fa-regular fa-heart"></i></div>
                        <a href="#">
                            <img src="{{ asset('images/WhatsApp Image 2025-03-14 at 11.27.09.jpeg') }}" alt="">
                            <div class="property-card-content">
                                <h3><i class="fa-solid fa-location-dot"></i>Calavi TOGBA à 300 mettre du goudron</h3>
                                <p>Disponible à Calavi TOGBA non loin des logements sociaux...</p>
                                <p class="price"><i class="fa-solid fa-tag"></i> Prix : <span class="bold"> 120 mil</span></p>
                                <div class="property-icons">
                                    <span><i class="fa-solid fa-car"></i> 3</span>
                                    <span><i class="fa-solid fa-bed"></i> 4</span>
                                </div>    
                            </div>
                        </a>                        
                    </div>



                    

                    <!----- Troisième annonce ----->
                    <div class="property-item">
                        <span class="property-badge">A louer</span>
                        <div class="property-favorite"><i class="fa-regular fa-heart"></i></div>
                        <a href="#">
                            <img src="{{ asset('images/WhatsApp Image 2025-03-14 at 11.27.09.jpeg') }}" alt="">
                            <div class="property-card-content">
                                <h3><i class="fa-solid fa-location-dot"></i>Calavi TOGBA à 300 mettre du goudron</h3>
                                <p>Disponible à Calavi TOGBA non loin des logements sociaux...</p>
                                <p class="price"><i class="fa-solid fa-tag"></i> Prix : <span class="bold"> 120 mil</span></p>
                                <div class="property-icons">
                                    <span><i class="fa-solid fa-car"></i> 3</span>
                                    <span><i class="fa-solid fa-bed"></i> 4</span>
                                </div>    
                            </div>
                        </a>                        
                    </div>


                    

                    <!----- Troisième annonce ----->
                    <div class="property-item">
                        <span class="property-badge">A louer</span>
                        <div class="property-favorite"><i class="fa-regular fa-heart"></i></div>
                        <a href="#">
                            <img src="{{ asset('images/WhatsApp Image 2025-03-14 at 11.27.09.jpeg') }}" alt="">
                            <div class="property-card-content">
                                <h3><i class="fa-solid fa-location-dot"></i>Calavi TOGBA à 300 mettre du goudron</h3>
                                <p>Disponible à Calavi TOGBA non loin des logements sociaux...</p>
                                <p class="price"><i class="fa-solid fa-tag"></i> Prix : <span class="bold"> 120 mil</span></p>
                                <div class="property-icons">
                                    <span><i class="fa-solid fa-car"></i> 3</span>
                                    <span><i class="fa-solid fa-bed"></i> 4</span>
                                </div>    
                            </div>
                        </a>                        
                    </div>



                    

                    <!----- Troisième annonce ----->
                    <div class="property-item">
                        <span class="property-badge">A louer</span>
                        <div class="property-favorite"><i class="fa-regular fa-heart"></i></div>
                        <a href="#">
                            <img src="{{ asset('images/WhatsApp Image 2025-03-14 at 11.27.09.jpeg') }}" alt="">
                            <div class="property-card-content">
                                <h3><i class="fa-solid fa-location-dot"></i>Calavi TOGBA à 300 mettre du goudron</h3>
                                <p>Disponible à Calavi TOGBA non loin des logements sociaux...</p>
                                <p class="price"><i class="fa-solid fa-tag"></i> Prix : <span class="bold"> 120 mil</span></p>
                                <div class="property-icons">
                                    <span><i class="fa-solid fa-car"></i> 3</span>
                                    <span><i class="fa-solid fa-bed"></i> 4</span>
                                </div>    
                            </div>
                        </a>                        
                    </div>



                    

                    <!----- Troisième annonce ----->
                    <div class="property-item">
                        <span class="property-badge">A louer</span>
                        <div class="property-favorite"><i class="fa-regular fa-heart"></i></div>
                        <a href="#">
                            <img src="{{ asset('images/WhatsApp Image 2025-03-14 at 11.27.09.jpeg') }}" alt="">
                            <div class="property-card-content">
                                <h3><i class="fa-solid fa-location-dot"></i>Calavi TOGBA à 300 mettre du goudron</h3>
                                <p>Disponible à Calavi TOGBA non loin des logements sociaux...</p>
                                <p class="price"><i class="fa-solid fa-tag"></i> Prix : <span class="bold"> 120 mil</span></p>
                                <div class="property-icons">
                                    <span><i class="fa-solid fa-car"></i> 3</span>
                                    <span><i class="fa-solid fa-bed"></i> 4</span>
                                </div>    
                            </div>
                        </a>                        
                    </div>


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
            <div class="content">
                <div class="box">
                    <div class="title">
                        <h2><div class="bar"></div><span>Yom Service</span>, votre partenaire pour des parcelles uniques.</h2>
                    </div>
                    <p>
                        Chez <strong>Yom Service</strong>, nous transformons vos rêves de parcelle en réalité. 
                        Avec une expertise inégalée sur le marché, nous vous offrons des solutions clés en main 
                        pour des investissements sûrs et rentables. Faites confiance à <strong>Yom Service</strong> 
                        pour des parcelles qui répondent à vos attentes et dépassent vos espérances.
                    </p>
                    <a href="#" class="btn">Découvrez nos parcelles</a>
                </div>
            </div>
        </div>

        <!------- BLOG ------->

        <div class="titles-container">
            <div class="lines"></div>
            <div class="titles">BLOG</div>
            <div class="lines"></div>
        </div>

        <div class="blog-title">
            <h2>Nos derniers articles de blog</h2>
            <p class="paragraphe-blog">Découvrez les conseils et tendances de <strong>Yom Service</strong>
                pour vous guider dans vos<br> projets immobiliers
            </p>
        </div>

        <div class="property-blog-wrapper">
            <div class="property-blog">
                <!----- Premier blog ----->
                <div class="blog-item">
                    <img src="{{ asset('images/home.jpeg') }}" alt="">
                    <div class="blog-card-content">
                        <h2>Comment choisir la parcelle idéale ?</h2>
                        <p>Découvrez les critères éssentiel pour faire le bon choix...</p>
                        <a href="#">Lire la suite <i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                </div>


                <!----- Deuxième  blog ----->
                <div class="blog-item">
                    <img src="{{ asset('images/home1.jpeg') }}" alt="">
                    <div class="blog-card-content">
                        <h2>Les Avantages d'Investir dans une parcelle.</h2>
                        <p>Apprenez pourquoi l'immobilier terrain est un investissement rentable...</p>
                        <a href="#">Lire la suite <i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                </div>


                <!----- Troisième  blog ----->
                <div class="blog-item">
                    <img src="{{ asset('images/home2.jpeg') }}" alt="">
                    <div class="blog-card-content">
                        <h2>Les Tendances du Marché des Parcelles en 2025.</h2>
                        <p>Restez informé dess derniers évolutions pour investir en toute confiance...</p>
                        <a href="#">Lire la suite <i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>
        </div>

        <!----- FOOTER ----->
        <footer>
          
            <div class="footer-container">
                <div class="footer-section">
                    <h2>Agence Immobilière YS</h2>
                    <img src="{{ asset('images/logo.jpg') }}" alt="">
                    <div class="social-link">
                        <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
                        <a href="#"><i class="fa-brands fa-tiktok"></i></a>
                        <a href="#"><i class="fa-brands fa-linkedin-in"></i></a>
                    </div>
                    <a href="#">Mention légale</a>
                </div>

                <div class="footer-section">
                    <h2>À Propos de Nous</h2>
                    <p>
                        Notre équipe expérimentée est à votre disposition pour répondre à toutes vos questions et vous aider à
                        concrétiser votre projet immobilier en toute sérénité.
                    </p>
                </div>

                <div class="footer-section">
                    <h2>Localisation & Contact</h2>
                    <h6><i class="fa-solid fa-location-dot"></i> Calavi-Bénin Bakitha en face de l'école FINANFA</h6>
                    <h6><i class="fa-solid fa-phone"></i> (+229) 01 61 52 45 82</h6>
                </div>
            </div>
        </footer>    
     

        <!---- FOOTER BOTTOM ---->

        <div class="footer-bottom">
            <h3>Copyright &copy; 2025 Yom Service-Tous Droits Réservés</h3>
            <h3><a href="#">Terme & Condition d'Utilisation</a></h3>

            <div class="social" id="scrollToTop">
                <i class="fas fa-long-arrow-alt-up"></i>
            </div>
        </div>
        @yield('content')

        <script src="{{ asset('Js/script.js') }}"></script>
    </body>
</html>        












