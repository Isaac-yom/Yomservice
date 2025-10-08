<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Nous avons reçu votre message')</title>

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

    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">

    <style>
        body {
            background-color: #324A5F;
        }
    </style>
</head>
<body>
    <div class="confirmation-message">
        <div class="confirmation-content">
            <h4>Bonjour</h4>
            <p>
                Notre numéro WhatsApp
                <a class="text-white" href="tel:22961524582">
                    (+229) 61 52 45 82
                </a> - Contactez-nous directment sur WhatsApp. 
            </p>
            <div class="btn-confirmation">
                <a href="{{ route('home') }}">Retour à l'accueil</a>
            </div>    
        </div>    
    </div>  
</body>
</html>




