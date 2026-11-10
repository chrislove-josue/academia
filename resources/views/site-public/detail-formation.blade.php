@extends('layouts.master', ['title' => 'Formations | ' . $formation->nom])

@section('style')
    <link href="{{ asset('css/bootstrap.min.css ') }}" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet">

    <style>
        #header {
            box-shadow: 0 0 20px 6px gray
        }

        .bread-header {
            text-decoration: none;
            color: #05b17a;
        }

        h2 {
            color: #05b17a;
        }

        .bread-header:hover {
            color: #253036;
        }

        nav ol li {
            font-size: 18px;
        }

        .nav-link {
            color: #05b17a !important;
            font-weight: bold;
        }

        .nav-tabs .nav-item.show .nav-link,
        .nav-tabs .nav-link.active {
            color: #253036 !important;
        }

        p {
            text-align: justify;
        }
    </style>
@endsection

@section('formation')
    <section id="services" class="pt-2">
        <div class="container">
            <nav style="--bs-breadcrumb-divider: url(&#34;data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='8' height='8'%3E%3Cpath d='M2.5 0L1 1.5 3.5 4 1 6.5 2.5 8l4-4-4-4z' fill='currentColor'/%3E%3C/svg%3E&#34;);"
                aria-label="breadcrumb">
                <ol class="breadcrumb" style="background: #f7f7f7">
                    <li class="breadcrumb-item"><a class="bread-header" href="{{ route('root_accueil_site') }}">Accueil</a>
                    </li>
                    <li class="breadcrumb-item"><a class="bread-header"
                            href="{{ route('root_formations') }}">{{ $formation->categorie->nom }}</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $formation->nom }}</li>
                </ol>
            </nav>
            <div class="row">
                <h2>{{ $formation->nom }}</h2>
                <div class="col-md-8">
                    {{-- <div class="col-md-8"> --}}
                    <p class="text-justify">
                        {!! $formation->description !!}
                    </p>
                    <div class="mt-3">
                        <ul class="nav nav-tabs">
                            <li class="nav-item">
                                <a class="nav-link active" data-bs-toggle="tab" href="#objectif">Objectifs</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-bs-toggle="tab" href="#public">Public</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-bs-toggle="tab" href="#prerequis">Prérequis</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-bs-toggle="tab" href="#programme">Programmes</a>
                            </li>
                            @if ($formation->acquis != '')
                                <li class="nav-item">
                                    <a class="nav-link" data-bs-toggle="tab" href="#acquis">Acquis</a>
                                </li>
                            @endif
                            @if ($formation->certification != '')
                                <li class="nav-item">
                                    <a class="nav-link" data-bs-toggle="tab" href="#certification">Certification</a>
                                </li>
                            @endif
                        </ul>
                        <!-- Tab panes -->
                        <div class="tab-content p-3 bg-white">
                            <div class="tab-pane container active" style="text-align: justify" id="objectif">
                                {!! $formation->objectif !!}
                            </div>
                            <div class="tab-pane container fade text-justify" id="public">
                                {!! $formation->public !!}
                            </div>
                            <div class="tab-pane container fade text-justify" id="prerequis">
                                {!! $formation->prerequis !!}
                            </div>
                            <div class="tab-pane container fade text-justify" id="programme">
                                {!! $formation->programme !!}
                            </div>
                            @if ($formation->acquis != '')
                                <div class="tab-pane container fade text-justify" id="acquis">
                                    {!! $formation->acquis !!}
                                </div>
                            @endif
                            @if ($formation->certification != '')
                                <div class="tab-pane container fade text-justify" id="certification">
                                    {!! $formation->certification !!}
                                </div>
                            @endif
                        </div>
                    </div>
                    {{-- </div> --}}
                </div>

                <div class="col-md-4">
                    <div class="row border p-1">
                        <ul class="list-unstyled ">
                            <li><strong class="d-inline-block">Référence : </strong> {{ $formation->reference }}</li>
                            <li><strong class="d-inline-block">Durée : </strong> {{ $formation->duree }}</li>
                            <li><strong class="d-inline-block">Lieu : </strong> {{ $formation->lieu }}</li>
                        </ul>
                        <div class="d-grid gap-2">
                            <a href="{{ route('root_devis_formation', $formation->slug) }}">
                                <button type="button" class="btn m-1 w-100" style="background: #05b17a; color:#fff">Demande
                                    de devis</button>
                            </a>
                            <button type="button" class="btn m-1 w-100" style="background: #05b17a; color:#fff"
                                data-bs-toggle="modal" data-bs-target="#priceRequestModal">
                                Demander le prix
                            </button>
                        </div>
                        <p class="my-3">
                            <strong> Type de formation : </strong>{{ $formation->type_formation }}
                        </p>
                        <a href="{{ route('root_delocalisation') }}">
                            <button type="button" class="btn m-1 w-100" style="background: #05b17a; color:#fff">Contacter
                                notre service académique</button>
                        </a>
                        @if (session('success'))
                            <script>
                                document.addEventListener('DOMContentLoaded', function() {
                                    toastr.options = {
                                        "closeButton": true,
                                        "progressBar": true,
                                        "positionClass": "toast-bottom-right",
                                        "timeOut": "5000"
                                    };
                                    toastr.success("{{ session('success') }}");
                                });
                            </script>
                        @endif
                    </div>

                    <div class="row border p-1 my-4">
                        <h4>Des questions ?</h4>
                        <p>
                            Contactez notre service pédagogique et technique au
                        </p>
                        <h4 style="color: #253036;"><i class="fa fa-phone"> +229 91 43 55 55</i></h4>
                        <h4 style="color: #253036;"><i class="fa fa-phone"> +229 99 20 06 06</i></h4>
                    </div>
                </div>
            </div>
            <!-- Modal -->
            <div class="modal fade" id="priceRequestModal" tabindex="-1" aria-labelledby="priceRequestModalLabel"
                aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="priceRequestModalLabel">Demande de prix</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form action="{{ route('send_price_request') }}" method="POST">
                            @csrf
                            <div class="modal-body">
                                <input type="hidden" name="formation_name" value="{{ $formation->nom }}">
                                <input type="hidden" name="formation_details" value="{{ $formation->description }}">
                                <div class="mb-3">
                                    <label for="email" class="form-label">Votre Email</label>
                                    <input type="email" class="form-control" id="email" name="email" required>
                                </div>
                                <p class="text-muted mt-3" style="font-size: 0.9em;">
                                    Recevez votre devis personnalisé par email rapidement et sur mesure !
                                </p>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                                <button type="submit" class="btn btn-primary"
                                    style="background: #05b17a">Envoyer</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script src="{{ asset('js/bootstrap.min.js ') }}"></script>
    <script>
        $(document).ready(function() {
            $("#ex1 a").click(function(e) {
                e.preventDefault();
                $(this).tab("show");
            });
        });
    </script>
@endsection
