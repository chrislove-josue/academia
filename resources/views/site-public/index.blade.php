@extends('layouts/master', ['title' => 'Bienvenue sur le site de formation de TDS'])

@section('style')
    <style>
        .bg-1 {
            background: url('img/home.png') no-repeat center center;
            background-size: cover;
            width: 100%;
            height: 80vh;
            max-height: 800px;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
        }

        .slide-text {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            z-index: 10;
            text-align: center;
            width: 90%;
            max-width: 800px;
            opacity: 0;
            animation: slideIn 1.5s ease-out forwards;
            padding: 0 15px;
        }

        .slide-text h1 {
            font-size: clamp(2rem, 5vw, 3.5rem);
            font-weight: bold;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
            margin-bottom: 20px;
            background: linear-gradient(45deg, #05b17a, #00ff87);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .slide-text p {
            font-size: clamp(1rem, 3vw, 1.5rem);
            margin-bottom: 30px;
            color: white;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.7);
        }

        .cta-button {
            display: inline-block;
            padding: clamp(10px, 3vw, 12px) clamp(20px, 5vw, 30px);
            background-color: #05b17a;
            color: white;
            text-decoration: none;
            border-radius: 50px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            font-size: clamp(0.8rem, 2.5vw, 1rem);
        }

        .cta-button:hover {
            background-color: #253036;
            color: white;
            transform: scale(1.05);
        }

        @keyframes slideIn {
            0% {
                opacity: 0;
                transform: translate(-50%, -50%) translateY(50px);
            }

            100% {
                opacity: 1;
                transform: translate(-50%, -50%) translateY(0);
            }
        }

        .about-cols {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
        }


        #action_p {
            flex: 0 0 calc(25% - 15px);
            margin-bottom: 30px;
            max-width: calc(25% - 15px);
        }

        /* Média queries pour différents appareils */
        @media (max-width: 1920px) {
            .bg-1 {
                height: 80vh;
                min-height: 400px;
            }
        }

        @media (max-width: 1280px) {
            .bg-1 {
                height: 70vh;
            }
        }

        @media (max-width: 1024px) {
            .bg-1 {
                height: 50vh;
            }

            #about {
                margin-top: -5rem !important;
            }
        }

        @media (max-width: 768px) {
            .bg-1 {
                height: 40vh;
                min-height: 250px;
            }

            #about {
                margin-top: -3rem !important;
            }

            .about-cols {
                display: flex;
                flex-wrap: wrap;
                justify-content: center;
            }

            #action_p {
                flex: 0 0 100%;
                max-width: 100%;
                margin-bottom: 1rem;
            }

            .slide-text {
                width: 95%;
                padding: 0 10px;
            }

            .slide-text h1 {
                margin-bottom: 15px;
            }

            .slide-text p {
                margin-bottom: 20px;
            }
        }

        @media (max-width: 576px) {
            .bg-1 {
                height: 30vh;
                min-height: 200px;
            }

            .slide-text {
                width: 100%;
                padding: 0 15px;
            }

            .slide-text h1 {
                margin-bottom: 10px;
            }

            .slide-text p {
                margin-bottom: 15px;
            }

            #about {
                margin-top: -2rem !important;
            }
        }

        /* Ajustements pour les cartes de formation */
        @media (max-width: 1199px) {
            #action_p {
                flex: 0 0 calc(33.333% - 15px);
                max-width: calc(33.333% - 15px);
            }
        }

        @media (max-width: 991px) {
            #action_p {
                flex: 0 0 calc(50% - 15px);
                max-width: calc(50% - 15px);
            }
        }

        @media (max-width: 767px) {
            #action_p {
                flex: 0 0 100%;
                max-width: 100%;
            }
        }

        /* Ajustements supplémentaires */
        #about {
            padding-top: 2rem;
        }

        .about-col {
            margin-bottom: 20px;
            height: auto;
            display: flex;
            flex-direction: column;
        }

        @media (max-width: 376px) {
            .slide-text h1 {
                font-size: clamp(1.5rem, 5vw, 2.5rem);
                margin-bottom: 10px;
            }

            .slide-text p {
                font-size: clamp(0.9rem, 3.5vw, 1.2rem);
                margin-bottom: 15px;
            }

            .cta-button {
                padding: 8px 18px;
                font-size: clamp(0.8rem, 3vw, 1rem);
            }
        }

        @media (max-width: 320px) {
            .slide-text h1 {
                font-size: clamp(1.3rem, 5vw, 2rem);
                margin-bottom: 8px;
            }

            .slide-text p {
                font-size: clamp(0.8rem, 3.5vw, 1rem);
                margin-bottom: 12px;
            }

            .cta-button {
                padding: 6px 15px;
                font-size: clamp(0.7rem, 3vw, 0.9rem);
            }
        }

        /* Styles pour très petits appareils */
        @media (max-width: 280px) {
            .bg-1 {
                height: 15vh;
                min-height: 100px;
            }

            .slide-text h1 {
                font-size: clamp(0.9rem, 5vw, 1.4rem);
                margin-bottom: 3px;
            }

            .slide-text p {
                font-size: clamp(0.65rem, 3.5vw, 0.85rem);
                margin-bottom: 5px;
            }

            .cta-button {
                padding: 3px 8px;
                font-size: clamp(0.55rem, 3vw, 0.75rem);
            }
        }
    </style>
@endsection
@section('slide')
    <section class="w-100">
        <div class="bg-1">
            <div class="slide-text">
                <h1>Se Former en Liberté</h1>
                <p>Développez vos compétences en Informatique, Cybersécurité et Gestion de Projets</p>
                <a href="{{ route('root_formations') }}" class="cta-button">
                    Découvrir nos Formations
                </a>
            </div>
        </div>
    </section>
@endsection
@section('top-formation')
    <section id="about">
        <div class="container">
            <header class="section-header mt-5">
                <h3>Top formations</h3>
            </header>

            <div class="row about-cols mt-3">
                @foreach ($last_formations as $formation)
                    <div class="col-md-3 wow fadeInUp" id="action_p">
                        <div class="about-col" style="height: 400px">
                            <div class="img">
                                <img src="{{ asset('img/img-2.png') }}" alt="" class="img-fluid"
                                    style="object-fit:cover;">
                                <div class="icon"><span class="text-white">{{ $formation->duree }}</span></div>
                            </div>
                            <h2 class="title">
                                <a
                                    href="{{ route('root_detail_formations', [$formation->categorie->slug, $formation->slug]) }}">
                                    {{ Str::substr($formation->nom, 0, 30) }}
                                    {{ Str::length($formation->nom) > 30 ? '...' : '' }}
                                </a>
                            </h2>
                            <div class="hr-top-formation my-3"></div>
                            <p class="text-justify">
                                <span class="font-weight-bold h5">Niveau : </span> <span
                                    class="h6">{{ $formation->niveau }}
                                </span>
                                @if ($formation->certification)
                                    <br>
                                    <span class="font-weight-bold h6">Certification :</span>
                                    <span class="h6">{!! $formation->certification !!}</span>
                                @endif
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>

        </div>
    </section>
@endsection

@section('domaine-formation')
    <section id="services">
        <div class="container">

            <header class="section-header wow fadeInUp ">
                <h3>Domaines de formation</h3>
            </header>

            <div class="row mt-4">
                @php
                    $i = 1.4;
                @endphp
                @foreach ($categories as $categorie)
                    <div class="col-lg-3 col-md-6 box wow bounceInUp"
                        style="height: 87px; border-left: 8px solid #05b17a !important"
                        data-wow-duration="{{ $i }}s">
                        <h4 class="title"><a href="{{ route('root_formations') }}">{{ $categorie->nom }}</a></h4>
                        <p class="description">{{ Str::substr($categorie->description, 0, 70) }}
                            {{ Str::length($categorie->description) > 70 ? '...' : '' }} </p>
                    </div>
                    @php
                        $i = $i + 0.1;
                    @endphp
                @endforeach
            </div>
            <div class="row">
                <div class="m-auto">
                    {{ $categories->links() }}
                </div>
            </div>
        </div>
    </section>
@endsection

@section('call-to-action')
    <section id="call-to-action" class="wow fadeIn">
        <div class="container text-center h4">
            <p>Notre expertise s'appuie sur un catalogue assez vaste de formations dans les domaines du digital, de la
                gestion des SI, du management RH ou encore du marketing et des normes de qualité ISO. À défaut, nous pouvons
                faire appel à nos formateurs experts pour développer des formations personnalisées.</p>
            <a class="cta-btn" href="{{ route('root_devis') }}">Demander un devis <i class="fa fa-paper-plane-o"></i></a>
        </div>
    </section>
@endsection
@section('facts')
    <section id="facts" class="wow fadeIn">
        <div class="container">

            <div class="row counters mb-5">

                <div class="col-lg-3 col-6 text-center">
                    <span data-toggle="counter-up" class="d-inline-block">300</span>
                    <span class="d-inline-block">+</span>
                    <p>Formations Professionnelles </p>
                </div>

                <div class="col-lg-3 col-6 text-center">
                    <span data-toggle="counter-up" class="d-inline-block">500</span>
                    <span class="d-inline-block">+</span>
                    <p>Sessions déjà ouvertes</p>
                </div>

                <div class="col-lg-3 col-6 text-center">
                    <span data-toggle="counter-up" class="d-inline-block">100 </span>
                    <span class="d-inline-block">%</span>
                    <p>De participants satisfaits ou très satisfaits de nos formations</p>
                </div>

                <div class="col-lg-3 col-6 text-center">
                    <span data-toggle="counter-up" class="d-inline-block">100</span>
                    <span class="d-inline-block">+</span>
                    <p>Formateurs experts</p>
                </div>

            </div>

            <div class="owl-carousel clients-carousel">
                <img src="img/clients/soneb.jpg" alt="" style="width: 185px; height:100px">
                <img src="img/clients/segub.jpg" alt="" style="width: 185px; height:100px">
                <img src="img/clients/galerie.png" alt="" style="width: 185px; height:100px">
                <img src="img/clients/logo-Js-com.png" alt="" style="width: 185px; height:100px">
                <img src="img/clients/maep.png" alt="" style="width: 185px; height:100px; margin-left: 10px">
                <img src="img/clients/oti.jpg" alt="" style="width: 175px; height:100px; ">
                <img src="img/clients/plan.jpg" alt="" style="width: 185px; height:100px; margin-left: -25px">
                <img src="img/clients/Anlc.jpg" alt="" style="width: 185px; height:100px; margin-left: -10px">
                <img src="img/clients/dgtl-world.jpg" alt="" style="width: 170px; height:100px; margin-left: -10px">
                <img src="img/clients/poste.jpg" alt="" style="width: 185px; height:100px; margin-left: -50px">
                <img src="img/clients/nsia.jpg" alt="" style="width: 185px; height:100px; margin-left: -50px">
                <img src="img/clients/giz.png" alt="" style="width: 185px; height:100px; margin-left: -40px">
                <img src="img/clients/sodeco.png" alt="" style="width: 185px; height:100px; margin-left: -30px">
                <img src="img/clients/fhi360.png" alt="" style="width: 185px; height:100px; margin-left: -20px">
                <img src="img/clients/cmmb.png" alt="" style="width: 185px; height:100px;">

            </div>

        </div>
    </section>
@endsection
