<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $title ?? 'TDS TRAINING' }}</title>
    <meta name="description"
        content="Avec TDS TRAINING, Découvrez nos formations pour
        apprendre, progresser et réussir">
    <meta name="keywords"
        content="Formation en ligne, Ateliers pratiques, Offensive Security & Pentest, Sécurité Défensive, Forensics & Incident Handler, Management de la sécurité SI, Administration de bases de données, Administration des services, Cloud Computing, Gestion des Projet et Programme, Génie Logiciel, Gestion des services IT, Gouvernance et Architecteur d'Entreprise">
    <meta name="robots" content="index,follow">
    <link rel="canonical" href="https://training.technodatasolutions.bj">
    <meta http-equiv="window-target" content="_top">
    <meta name="language" content="fr">
    <meta name="revisit-after" content="1 days">
    <meta name="copyright" content="Copyright © 2024 TDS TRAINING. Tous droits réservés.">
    <meta name="distribution" content="global">
    <meta name="rating" content="general">
    <meta name="audience" content="all">
    <meta name="classification" content="Formations professionnelles, Formations en ligne, Ateliers pratiques">
    <meta name="coverage" content="Worldwide">
    <meta name="author" content="TDS TRAINING">
    <meta name="publisher" content="TDS TRAINING">
    <meta name="category" content="Formations professionnelles, Formations en ligne, Ateliers pratiques">
    <meta name="format-detection" content="telephone=no">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black">
    <meta name="apple-mobile-web-app-title" content="TDS TRAINING">
    <meta name="apple-mobile-web-app-startup-image" content="{{ asset('img/Fichier16.png') }}">
    <link rel="apple-touch-startup-image" href="{{ asset('img/Fichier16.png') }}">
    <script src="https://kit.fontawesome.com/4817dfcfa6.js" crossorigin="anonymous" defer></script>
    <meta name="x:app:name:ipad"
        content="training.technodatasolutions.bj, Formations professionnelles, Ateliers pratiques">
    <meta name="x:app:id:ipad" content="YOUR_VERIFICATION_CODE">
    <meta name="x:app:url:ipad" content="#">
    <meta name="google-site-verification" content="YOUR_VERIFICATION_CODE">
    <meta name="yandex-verification" content="YOUR_VERIFICATION_CODE">
    <meta name="msvalidate.01" content="YOUR_VERIFICATION_CODE">
    <meta name="baidu-site-verification" content="YOUR_VERIFICATION_CODE">
    <meta name="majestic-site-verification" content="VOTRE_IDENTIFIANT_MAJESTIC">
    <meta name="norton-safeweb-verification" content="YOUR_VERIFICATION_CODE">
    <meta name="pinterest-site-verification" content="YOUR_VERIFICATION_CODE">
    <meta name="sanfrancisco-site-verification" content="YOUR_VERIFICATION_CODE">
    <meta name="sanfrancisco-site-verification" content="YOUR_VERIFICATION_CODE">
    <meta name="seznam-wmt" content="YOUR_VERIFICATION_CODE">
    <meta name="naver-site-verification" content="YOUR_VERIFICATION_CODE">
    <meta property="wb:webmaster" content="YOUR_VERIFICATION_CODE">
    <meta property="og:type" content="company">
    <meta property="og:image" content="{{ asset('img/Fichier16.png') }}">
    <meta property="og:image:secure_url" content="{{ asset('img/Fichier16.png') }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="TDS TRAINING">
    <meta property="og:locale" content="fr_FR">
    <meta property="og:locale:alternate" content="en_US">
    <meta property="og:description"
        content="Découvrez des services sur mesure : Offensive Security & Pentest, Sécurité Défensive, Génie Logiciel, Forensics & Incident Handler, Management de la sécurité SI, Administration de bases de données, Administration des services, Cloud Computing, Gestion des Projet et Programme, Gestion des services IT, Gouvernance et Architecteur d'Entreprise. Chez nous, l'excellence est à prix garanti.">
    <meta property="og:title"
        content="training.technodatasolutions.bj: Formations professionnelles, Ateliers pratiques">
    <meta property="og:url" content="https://training.technodatasolutions.bj">
    <meta property="og:site_name" content="training.technodatasolutions.bj">
    <meta property="fb:app_id" content="YOUR_VERIFICATION_CODE">
    <link rel="apple-touch-icon" href="{{ asset('img/Fichier16.png') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/remixicon/fonts/remixicon.css">
    <link href="{{ asset('img/Fichier16.png') }}" rel="apple-touch-icon">

    <!-- reCaptcha -->
    <script src="https://www.google.com/recaptcha/api.js" defer></script>
    <!-- Favicons -->
    <link href="{{ asset('img/Fichier16.png') }}" rel="icon">
    <link href="{{ asset('img/Fichier16.png') }}" rel="apple-touch-icon">

    <!-- Bootstrap CSS File -->
    <link href="{{ asset('lib/bootstrap/css/bootstrap.min.css ') }}" rel="stylesheet">

    <!-- Libraries CSS Files -->
    <link href="{{ asset('lib/font-awesome/css/font-awesome.min.css ') }}" rel="stylesheet">
    <link href="{{ asset('lib/animate/animate.min.css ') }}" rel="stylesheet">
    <link href="https://fonts.cdnfonts.com/css/ghino" rel="stylesheet">
    <link href="{{ asset('lib/ionicons/css/ionicons.min.css ') }}" rel="stylesheet">
    <link href="{{ asset('lib/owlcarousel/assets/owl.carousel.min.css ') }}" rel="stylesheet">
    <link href="{{ asset('lib/lightbox/css/lightbox.min.css ') }}" rel="stylesheet">

    <!-- Main Stylesheet File -->
    <link href="{{ asset('css/style.css ') }}" rel="stylesheet">
    <link href="{{ asset('css/typed.scss ') }}" rel="stylesheet">

    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-JT7J7WK22D"></script>
    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }
        gtag('js', new Date());

        gtag('config', 'G-JT7J7WK22D');
    </script>

    @livewireStyles
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    @yield('style')


    <style>
        #mobile-nav-toggle i {
            color: #05b17a;
        }

        .page-item.active .page-link {
            background-color: #05b17a !important;
            border-color: #05b17a !important;
            color: #fff !important;
        }

        .page-link {
            color: #05b17a !important;
        }
    </style>

</head>

<body>

    @include('layouts.partials.header')
    @yield('intro')

    <main id="main">
        @yield('slide')
        @yield('top-formation')
        @yield('domaine-formation')
        @yield('formation')
        @yield('cookies')
        @yield('politique')
        @yield('cgu')
        @yield('about')
        @yield('services')
        @yield('call-to-action')
        @yield('facts')
        @yield('contact')
        @yield('logs')
        @yield('register')
    </main>
    @include('layouts.partials.footer')
    <a href="#" class="back-to-top"><i class="fa fa-chevron-up"></i></a>
    <div id="preloader"></div>

    <!-- JavaScript Libraries -->
    <script src="{{ asset('lib/jquery/jquery.min.js ') }}"></script>
    <script src="{{ asset('lib/jquery/jquery-migrate.min.js ') }}"></script>
    <script src="{{ asset('lib/bootstrap/js/bootstrap.bundle.min.js ') }}"></script>
    <script src="{{ asset('lib/easing/easing.min.js ') }}"></script>
    <script src="{{ asset('lib/superfish/hoverIntent.js ') }}"></script>
    <script src="{{ asset('lib/superfish/superfish.min.js ') }}"></script>
    <script src="{{ asset('lib/wow/wow.min.js ') }}"></script>
    <script src="{{ asset('lib/waypoints/waypoints.min.js ') }}"></script>
    <script src="{{ asset('lib/counterup/counterup.min.js ') }}"></script>
    <script src="{{ asset('lib/owlcarousel/owl.carousel.min.js ') }}"></script>
    <script src="{{ asset('lib/isotope/isotope.pkgd.min.js ') }}"></script>
    <script src="{{ asset('lib/lightbox/js/lightbox.min.js ') }}"></script>
    <script src="{{ asset('lib/touchSwipe/jquery.touchSwipe.min.js ') }}"></script>
    <!-- Contact Form JavaScript File -->
    <script src="{{ asset('contactform/contactform.js ') }}"></script>
    <!-- Template Main Javascript File -->
    <script src="{{ asset('js/main.js ') }}"></script>
    <script src="//code.tidio.co/cnwpeajt1kmshejsm0t9jaqm4ukfx1xk.js" async></script>
    @livewireScripts
    @include('flashy::message')
</body>

</html>
