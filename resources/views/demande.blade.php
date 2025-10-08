<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">

        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>@yield('title', 'Formulaire de demande')</title>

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

        <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    
        <style>
            body {
              background-color: #324A5F;
            }
        </style>
    </head>
    <body>
        <div class="history">
            <i class="fa-solid fa-xmark" onclick="window.history.back()"></i>
        </div>    
    

        <!---- FORMULAIRE ----->

        <form data-aos="fade-right" data-aos-delay="400" data-aos-duration="1000"  class="form-flottant" action="{{ route('property.store') }}" method="post">

            @csrf

            <div class="input-floating">
                <input type="text" name="name" id="name" placeholder="" required>
                <label for="nom">Nom</label>
            </div>

            <div class="input-floating">
                <input type="text" name="prenom" id="prenom" placeholder="" required>
                <label for="prenom">Prénom</label>
            </div>

            <div class="input-floating">
                <input type="tel" name="tel" id="tel" placeholder="" required>
                <label for="tel">Téléphone</label>
            </div>

            <div class="input-floating">
                <input type="text" name="type_demande" id="type" placeholder="" required>
                <label for="type">Type de demande</label>
            </div>

            <div class="input-floating">
                <textarea name="message" rows="4" id="message" placeholder="" required></textarea>
                <label for="message">Message</label>
            </div>

            <button type="submit" class="form-btn">Envoyer</button>
        </form>

        <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
        <script>
            AOS.init();
        </script>
    </body>
</html>


