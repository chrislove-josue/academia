@extends('layouts.master', ['title' => 'Nos Formations'])

@section('style')
    <link href="{{ asset('css/bootstrap.min.css ') }}" rel="stylesheet">

    <style>
        .formations-grid {
            width: 100%;
            padding: 20px 0;
        }

        .cards-grid {
            display: grid;
            gap: 30px;
            padding: 25px;
        }

        /* Responsive grid adjustments */
        @media (min-width: 1200px) {
            .cards-grid {
                grid-template-columns: repeat(3, 1fr);
            }

            .card-formation {
                width: 100%;
            }
        }

        /* Tablet specific layouts */
        @media (min-width: 768px) and (max-width: 1199px) {
            .cards-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 25px;
                padding: 20px;
            }

            .card-formation {
                width: 100%;
                margin: 0;
                min-height: 360px;
            }

            .card-header {
                height: 160px;
            }

            .card-body {
                padding: 1.25rem;
            }

            .formation-details {
                padding: 0.5rem 0;
            }

            /* Ensure proper spacing in accordion */
            .accordion-body {
                padding: 1.5rem;
            }
        }

        /* Specific iPad adjustments */
        @media only screen and (min-device-width: 768px) and (max-device-width: 1024px) {
            .container {
                max-width: 95%;
                padding: 0 15px;
            }

            .cards-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 20px;
                padding: 15px;
            }

            .card-formation {
                width: 100%;
                margin: 0;
                min-height: 380px;
            }
        }

        /* Card Formation Styles */
        .card-formation {
            position: relative;
            background: #fff;
            border-radius: 12px;
            overflow: visible;
            /* Changed from hidden to allow badge overflow */
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            display: flex;
            flex-direction: column;
            margin-top: 25px;
            /* Add space for the badge */
            height: calc(100% - 25px);
        }

        .card-formation:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.15);
        }

        .card-header {
            position: relative;
            background: linear-gradient(rgba(5, 177, 122, 0.7), rgba(5, 177, 122, 0.7)),
                url('img/laureat.png') no-repeat center;
            background-size: cover;
            height: 200px;
            padding: 0;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px 12px 0 0;
        }

        .card-body {
            flex: 1;
            padding: 1.5rem;
            position: relative;
            background: #fff;
            border-radius: 0 0 12px 12px;
        }

        .formation-details {
            flex: 1;
        }

        .detail-item {
            margin-bottom: 0.8rem;
        }

        .detail-label {
            font-weight: 600;
            color: var(--secondary-color);
            display: inline-block;
            min-width: 100px;
        }

        .detail-value {
            color: #666;
        }

        .btn_plus {
            align-self: flex-end;
            margin-top: 1rem;
        }

        /* Fix for iOS Safari padding issues */
        @supports (-webkit-touch-callout: none) {
            .cards-grid {
                gap: 20px;
                padding: 15px;
            }
        }

        /* Base styles and variables */
        :root {
            --primary-color: #05b17a;
            --secondary-color: #253036;
            --transition-speed: 0.3s;
            --box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        /* Hero section */
        .bg-1 {
            background: linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.4)),
                url('img/04.png') no-repeat center center;
            background-size: cover;
            width: 100%;
            min-height: 80vh;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .intro-text {
            position: relative;
            text-align: center;
            width: 90%;
            max-width: 800px;
            opacity: 0;
            animation: fadeInUp 1.2s ease-out forwards;
        }

        .intro-text h1 {
            font-size: clamp(2rem, 6vw, 4rem);
            font-weight: 700;
            color: white;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
            margin-bottom: 1.5rem;
            opacity: 0;
            animation: slideInDown 1s ease forwards 0.5s;
        }

        .intro-text p {
            font-size: clamp(1rem, 3vw, 1.8rem);
            color: white;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.7);
            opacity: 0;
            animation: slideInUp 1s ease forwards 0.8s;
        }

        /* Presentation section */
        .presentation-text {
            padding: 3rem;
            background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
            border-radius: 15px;
            margin: 20px 20px 3rem;
            box-shadow: var(--box-shadow);
            position: relative;
            z-index: 10;
            opacity: 0;
            animation: fadeIn 1s ease-out forwards 1s;
        }

        .presentation-text h2 {
            color: var(--primary-color);
            position: relative;
            padding-bottom: 15px;
        }

        .presentation-text h2::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 60px;
            height: 3px;
            background: var(--primary-color);
            animation: widthGrow 0.8s ease-out forwards;
        }

        /* Cards section */
        .card-formation {
            transition: all var(--transition-speed) ease;
            opacity: 0;
            transform: translateY(30px);
        }

        .card-formation.visible {
            animation: fadeInUp 0.6s ease-out forwards;
        }

        .card-formation:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }

        /* Title Styling */
        .card-title-formation {
            color: #fff;
            text-align: center;
            font-size: 1.1rem;
            font-weight: 600;
            padding: 0 1.5rem;
            margin: 0;
            text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.3);
            line-height: 1.4;
        }

        /* Duration Badge Styling */

        /* Duration Badge */
        .duration-badge {
            position: absolute;
            top: -25px;
            left: 50%;
            transform: translateX(-50%);
            background: #253036;
            color: white;
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 500;
            font-size: 0.9rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
            border: 4px solid #fff;
            z-index: 10;
            text-align: center;
            padding: 5px;
            line-height: 1.2;
            transition: transform 0.3s ease;
        }

        .card-formation:hover .duration-badge {
            transform: translateX(-50%) scale(1.05);
        }

        .card-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(45deg, rgba(0, 0, 0, 0.3), transparent);
            transition: all var(--transition-speed);
        }

        .card-formation:hover .card-header::before {
            opacity: 0;
        }

        .card-title-formation {
            transform: translateY(20px);
            transition: transform var(--transition-speed);
        }

        .card-formation:hover .card-title-formation {
            transform: translateY(0);
        }

        /* Buttons and interactive elements */
        .btn_plus {
            background-color: var(--primary-color);
            color: white;
            font-size: 14px;
            padding: 8px 20px;
            border-radius: 25px;
            transition: all var(--transition-speed);
            position: relative;
            overflow: hidden;
        }

        .btn_plus::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }

        .btn_plus:hover {
            color: white;
            background-color: var(--secondary-color);
            transform: translateX(5px);
        }

        .btn_plus:hover::before {
            left: 100%;
        }

        /* Accordion styling */
        .accordion-item {
            border: none;
            margin-bottom: 1rem;
            border-radius: 10px;
            overflow: hidden;
        }

        .accordion-button {
            padding: 1.5rem;
            background: #fff;
            transition: all var(--transition-speed);
        }

        .accordion-button:not(.collapsed) {
            background: linear-gradient(90deg, rgba(5, 177, 122, 0.1), transparent);
        }

        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideInDown {
            from {
                opacity: 0;
                transform: translateY(-50px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideInUp {
            from {
                opacity: 0;
                transform: translateY(50px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes widthGrow {
            from {
                width: 0;
            }

            to {
                width: 60px;
            }
        }

        @media (max-width: 992px) {
            .presentation-text {
                margin: -30px 15px 2rem;
                padding: 2rem;
            }
        }

        @media (max-width: 768px) {
            .bg-1 {
                min-height: 50vh;
            }

            .card-formation {
                width: 100%;
            }

            .presentation-text {
                margin: -20px 10px 2rem;
                padding: 1.5rem;
            }
        }

        @media (max-width: 576px) {
            .bg-1 {
                min-height: 40vh;
            }

            .intro-text h1 {
                font-size: clamp(1.5rem, 5vw, 2.5rem);
            }

            .intro-text p {
                font-size: clamp(1rem, 2.5vw, 1.3rem);
            }
        }
        .accordion-button:not(.collapsed) {
            color: white;
            background-color: #253036;
            box-shadow: inset 0 -1px 0 rgba(255, 255, 255, 0.7);
        }
    </style>
@endsection

@section('slide')
    <section class="w-100">
        <div class="bg-1">
            <div class="intro-text">
                <h1>Nos Formations Professionnelles</h1>
                <p>Développez vos compétences avec des experts du domaine</p>
            </div>
        </div>
    </section>
@endsection

@section('formation')
    <section id="services" class="mt-5">
        <div class="container">
            <div class="presentation-text">
                <h2 class="mb-4">Excellence et Innovation en Formation Professionnelle</h2>
                <p class="text-justify">
                    TECHNODATA ACADEMIA, département formation de TECHNODATA, est votre partenaire privilégié pour
                    l'excellence en formation professionnelle. Notre engagement est de vous offrir des parcours de formation
                    adaptés aux exigences du marché actuel, avec :
                </p>
                <ul class="mt-3">
                    <li>Des formateurs experts certifiés dans leurs domaines</li>
                    <li>Des formations flexibles en présentiel, virtuel ou format hybride</li>
                    <li>Un accompagnement personnalisé jusqu'à la certification</li>
                    <li>Des programmes régulièrement mis à jour selon les évolutions technologiques</li>
                    <li>Des méthodes pédagogiques innovantes et interactives</li>
                </ul>
                <p class="mt-3">
                    Notre objectif est de vous permettre d'acquérir des compétences concrètes et immédiatement applicables
                    dans votre contexte professionnel.
                </p>
            </div>

            <div class="formations-grid">
                @foreach ($categories as $categorie)
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="heading-{{ $categorie->id }}">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapse-{{ $categorie->id }}" aria-expanded="false"
                                aria-controls="collapse-{{ $categorie->id }}">
                                <div class="category-header">
                                    <span class="category-title">{{ $categorie->nom }}</span>
                                    <p class="category-description">{{ Str::limit($categorie->description, 200) }}</p>
                                </div>
                            </button>
                        </h2>

                        <div id="collapse-{{ $categorie->id }}" class="accordion-collapse collapse"
                            aria-labelledby="heading-{{ $categorie->id }}">
                            <div class="accordion-body">
                                <div class="cards-grid">
                                    @foreach (formations($categorie->id) as $formation)
                                        <div class="card-formation">
                                            <div class="duration-badge">
                                                {{ $formation->duree }}
                                            </div>
                                            <div class="card-header">
                                                <h3 class="card-title-formation">
                                                    {!! Str::limit($formation->nom, 25) !!}
                                                </h3>
                                            </div>
                                            <div class="card-body">
                                                <div class="formation-details">
                                                    <p class="detail-item">
                                                        <span class="detail-label">Niveau :</span>
                                                        <span class="detail-value">{{ $formation->niveau }}</span>
                                                    </p>

                                                    @if ($formation->certification)
                                                        <p class="detail-item">
                                                            <span class="detail-label">Certification :</span>
                                                            <span
                                                                class="detail-value">{{ Str::limit($formation->certification, 23) }}</span>
                                                        </p>
                                                    @endif

                                                    <p class="detail-item">
                                                        <span class="detail-label">Référence :</span>
                                                        <span class="detail-value">{{ $formation->reference }}</span>
                                                    </p>
                                                </div>

                                                <a href="{{ route('root_detail_formations', [$categorie->slug, $formation->slug]) }}"
                                                    class="btn btn_plus">
                                                    En savoir plus <i class="fa fa-arrow-right"></i>
                                                </a>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <script src="{{ asset('js/bootstrap.min.js') }}"></script>
    <script>
        // Animation handler script here
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.card-formation');

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('visible');
                    }
                });
            }, {
                threshold: 0.1
            });

            cards.forEach(card => {
                observer.observe(card);
            });
        });
    </script>
@endsection
