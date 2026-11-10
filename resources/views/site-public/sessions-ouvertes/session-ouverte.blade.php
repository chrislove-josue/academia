@extends('layouts.master', ['title' => 'Nos sessions ouvertes'])

@section('style')
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <style>
        /* Base variables */
        :root {
            --primary-color: #05b17a;
            --secondary-color: #253036;
            --transition-speed: 0.3s;
            --box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        /* Hero Section */
        .hero-section {
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)),
                url('img/03.png') no-repeat center center;
            background-size: cover;
            min-height: 80vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .hero-content {
            text-align: center;
            color: white;
            max-width: 800px;
            padding: 2rem;
            z-index: 2;
        }

        .hero-title {
            font-size: clamp(2.5rem, 5vw, 4rem);
            font-weight: 700;
            margin-bottom: 1.5rem;
            opacity: 0;
            animation: slideInDown 1s ease forwards;
        }

        .hero-subtitle {
            font-size: clamp(1.1rem, 2vw, 1.5rem);
            margin-bottom: 2rem;
            opacity: 0;
            animation: slideInUp 1s ease forwards 0.5s;
        }

        .hero-stats {
            display: flex;
            justify-content: center;
            gap: 2rem;
            margin-top: 3rem;
            opacity: 0;
            animation: fadeIn 1s ease forwards 1s;
        }

        .stat-item {
            text-align: center;
            padding: 1rem;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 10px;
            transition: transform 0.3s ease;
        }

        .stat-item:hover {
            transform: translateY(-5px);
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--primary-color);
        }

        .stat-label {
            font-size: 0.9rem;
            opacity: 0.9;
        }

        /* Sessions Grid */
        .sessions-container {
            padding: 4rem 0;
            background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
        }

        .section-title {
            position: relative;
            color: var(--secondary-color);
            margin-bottom: 3rem;
            padding-left: 1rem;
            border-left: 4px solid var(--primary-color);
            opacity: 0;
            transform: translateY(20px);
            animation: fadeInUp 0.8s ease forwards;
        }

        .session-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: var(--box-shadow);
            transition: all var(--transition-speed);
            opacity: 0;
            transform: translateY(30px);
        }

        .session-card.visible {
            animation: fadeInUp 0.6s ease forwards;
        }

        .session-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }

        .session-header {
            height: 200px;
            position: relative;
            overflow: hidden;
        }

        .session-header img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .session-card:hover .session-header img {
            transform: scale(1.1);
        }

        .session-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(rgba(5, 177, 122, 0.4), rgba(5, 177, 122, 0.8));
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
        }

        .session-title {
            color: white;
            text-align: center;
            font-size: 1.2rem;
            font-weight: 600;
            text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.3);
        }

        .session-body {
            padding: 1.5rem;
        }

        .session-category {
            display: inline-block;
            padding: 0.5rem 1rem;
            background: var(--primary-color);
            color: white;
            border-radius: 25px;
            font-size: 0.9rem;
            margin-bottom: 1rem;
            transition: background 0.3s ease;
        }

        .session-category:hover {
            background: var(--secondary-color);
            color: white;
            text-decoration: none;
        }

        .session-name {
            color: var(--secondary-color);
            font-size: 1.1rem;
            margin-bottom: 1rem;
            transition: color 0.3s ease;
        }

        .session-name:hover {
            color: var(--primary-color);
            text-decoration: none;
        }

        .session-footer {
            padding: 1rem 1.5rem;
            background: #f8f9fa;
            border-top: 1px solid #eee;
        }

        .closing-date {
            color: #666;
            font-size: 0.9rem;
        }

        /* Animations */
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

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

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

        /* Responsive Design */
        @media (max-width: 992px) {
            .hero-section {
                min-height: 60vh;
            }

            .hero-stats {
                flex-wrap: wrap;
                gap: 1rem;
            }

            .stat-item {
                flex: 0 0 calc(50% - 1rem);
            }
        }

        @media (max-width: 768px) {
            .hero-section {
                min-height: 50vh;
            }

            .hero-content {
                padding: 1rem;
            }

            .stat-item {
                flex: 0 0 100%;
            }

            .sessions-container {
                padding: 2rem 0;
            }
        }

        @media (max-width: 576px) {
            .hero-section {
                min-height: 40vh;
            }

            .hero-title {
                font-size: 2rem;
            }

            .hero-subtitle {
                font-size: 1rem;
            }
        }
    </style>
@endsection

@section('slide')
    <section class="hero-section">
        <div class="hero-content">
            <h1 class="hero-title">Formations Professionnelles en Direct</h1>
            <p class="hero-subtitle">Rejoignez nos sessions ouvertes et bénéficiez d'une formation interactive avec nos
                experts. Développez vos compétences aux côtés d'autres professionnels passionnés.</p>
            <div class="hero-stats">
                <div class="stat-item">
                    <div class="stat-number">{{ $session_ouvertes_en_cours->count() }}</div>
                    <div class="stat-label">Sessions en cours</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">100%</div>
                    <div class="stat-label">Satisfaction client</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">24/7</div>
                    <div class="stat-label">Support disponible</div>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('formation')
    <section class="sessions-container">
        <div class="container">
            <h2 class="section-title">Sessions en cours</h2>
            <!-- g-4 pour le gutter et suppression de row-cols -->
            <div class="row g-4">
                @if ($session_ouvertes_en_cours->count() > 0)
                    @foreach ($session_ouvertes_en_cours as $session)
                        <div class="col-12 col-sm-6 col-lg-4">
                            <div class="session-card">
                                <div class="session-header">
                                    <!-- classe loading-image pour gérer le chargement -->
                                    <img src="{{ select_image($session->image_id) != null
                                        ? asset(image_path_session_ouverte() . select_image($session->image_id)->filename)
                                        : asset('img/formations.jpg') }}"
                                        alt="Session image" onerror="this.src='{{ asset('img/formations.jpg') }}'">

                                    <div class="session-overlay">
                                        <h3 class="session-title">Session #{{ $session->id }} |
                                            {{ $session->formation->categorie->nom }}</h3>
                                    </div>
                                </div>
                                <div class="session-body">
                                    <a href="{{ route('root_show_session_ouverte', [$session->id, $session->formation->slug]) }}"
                                        class="session-category text-decoration-none">
                                        {{ $session->formation->categorie->nom }}
                                    </a>
                                    <a href="{{ route('root_show_session_ouverte', [$session->id, $session->formation->slug]) }}"
                                        class="session-name d-block">
                                        {{ $session->formation->nom }}
                                    </a>
                                </div>
                                <div class="session-footer">
                                    <div class="closing-date">
                                        <i class="fas fa-calendar-alt me-2"></i>
                                        Date de clôture : {{ $session->date_fin }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="col-12">
                        <div class="alert alert-info text-center">
                            <h5 class="mb-0">Pas de session ouverte pour le moment !</h5>
                        </div>
                    </div>
                @endif
            </div>

            <div class="d-flex justify-content-center mt-4">
                {{ $session_ouvertes_en_cours->links() }}
            </div>

            <h2 class="section-title mt-5">Sessions terminées</h2>

            <div class="row g-4">
                @if ($session_ouvertes_termine->count() > 0)
                    @foreach ($session_ouvertes_termine as $session_ouverte_termine)
                        <div class="col-12 col-sm-6 col-lg-4">
                            <div class="session-card">
                                <div class="session-header">
                                    <!-- classe loading-image pour gérer le chargement -->
                                    <img src="{{ select_image($session_ouverte_termine->image_id) != null
                                        ? asset(image_path_session_ouverte() . select_image($session_ouverte_termine->image_id)->filename)
                                        : asset('img/formations.jpg') }}"
                                        alt="Session image" onerror="this.src='{{ asset('img/formations.jpg') }}'">
                                    <div class="session-overlay">
                                        <h3 class="session-title">Session #{{ $session_ouverte_termine->id }} |
                                            {{ $session_ouverte_termine->formation->categorie->nom }}</h3>
                                    </div>
                                </div>
                                <div class="session-body">
                                    <a href="{{ route('root_show_session_ouverte', [$session_ouverte_termine->id, $session_ouverte_termine->formation->slug]) }}"
                                        class="session-category text-decoration-none">
                                        {{ $session->formation->categorie->nom }}
                                    </a>
                                    <a href="{{ route('root_show_session_ouverte', [$session_ouverte_termine->id, $session_ouverte_termine->formation->slug]) }}"
                                        class="session-name d-block">
                                        {{ $session_ouverte_termine->formation->nom }}
                                    </a>
                                </div>
                                <div class="session-footer">
                                    <div class="closing-date">
                                        <i class="fas fa-calendar-alt me-2"></i>
                                        Date de clôture : {{ $session_ouverte_termine->date_fin }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="col-12">
                        <div class="alert alert-info text-center">
                            <h5 class="mb-0">Pas de session terminée pour le moment !</h5>
                        </div>
                    </div>
                @endif
            </div>

            <div class="d-flex justify-content-center mt-4">
                {{ $session_ouvertes_termine->links() }}
            </div>

        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            
            // Animation des cartes
            const cards = document.querySelectorAll('.session-card');
            const observerOptions = {
                root: null,
                threshold: 0.1,
                rootMargin: '20px'
            };

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('visible');
                        observer.unobserve(entry.target);
                    }
                });
            }, observerOptions);

            cards.forEach(card => observer.observe(card));
        });
    </script>
@endsection
