@extends('layouts.master-dashboard', ['title' => 'Tableau de bord'])

@section('container')
    <div class="row">
        <div class="col-sm-12">
            <div class="float-right page-breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Tableau de bord</a></li>
                    <li class="breadcrumb-item active">Accueil</li>
                </ol>
            </div>
            <h5 class="page-title">Tableau de bord</h5>
        </div>
    </div>
    <div class="row">
        <div class="col-xl-3  col-md-6">
            <div class="card mini-stat m-b-30">
                <div class="p-3 text-white" style="{{ couleur() }}">
                    <div class="mini-stat-icon">
                        <i class="fa fa-shopping-bag float-right mb-0"></i>
                    </div>
                    <h6 class="text-uppercase mb-0">Formation</h6>
                </div>
                <div class="card-body">
                    <div class="border-bottom pb-4">
                    </div>
                    <div class="mt-4 text-muted">

                        <h5 class="m-0"><i class="mdi mdi-arrow-up ml-2" style="{{ couleur_text() }}"></i>
                            {{ $formations->count() }}
                        </h5>

                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card mini-stat m-b-30">
                <div class="p-3 text-white" style="{{ couleur() }}">
                    <div class="mini-stat-icon">
                        <i class="fa fa-address-book-o float-right mb-0"></i>
                    </div>
                    <h6 class="text-uppercase mb-0">Catégorie</h6>
                </div>
                <div class="card-body">
                    <div class="border-bottom pb-4">
                    </div>
                    <div class="mt-4 text-muted">
                        <h5 class="m-0"><i class="mdi mdi-arrow-up ml-2" style="{{ couleur_text() }}"></i>
                            {{ $categories->count() }}
                        </h5>

                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card mini-stat m-b-30">
                <div class="p-3 text-white" style="{{ couleur() }}">
                    <div class="mini-stat-icon">
                        <i class="fa fa-address-book-o float-right mb-0"></i>
                    </div>
                    <h6 class="text-uppercase mb-0">Session Ouverte</h6>
                </div>
                <div class="card-body">
                    <div class="border-bottom pb-4">
                    </div>
                    <div class="mt-4 text-muted">
                        <h5 class="m-0"><i class="mdi mdi-arrow-up ml-2" style="{{ couleur_text() }}"></i>
                            {{ $sessions->count() }}
                        </h5>

                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card mini-stat m-b-30">
                <div class="p-3 text-white" style="{{ couleur() }}">
                    <div class="mini-stat-icon">
                        <i class="fa fa-paper-plane-o float-right mb-0"></i>
                    </div>
                    <h6 class="text-uppercase mb-0">Newsletter</h6>
                </div>
                <div class="card-body">
                    <div class="border-bottom pb-4">
                    </div>
                    <div class="mt-4 text-muted">
                        <h5 class="m-0"> <i class="mdi mdi-arrow-up ml-2" style="{{ couleur_text() }}"></i>
                            {{ $newsletters->count() }}
                        </h5>

                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row">
        {{-- Consentements acceptés --}}
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Consentements acceptés</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $stats['consent_stats']['accept'] ?? 0 }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-check fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Consentements refusés --}}
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                Consentements refusés</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $stats['consent_stats']['reject'] ?? 0 }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-times fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Consentements personnalisés --}}
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Consentements personnalisés</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $stats['consent_stats']['custom'] ?? 0 }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-cog fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Taux d'acceptation --}}
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Taux d'acceptation</div>
                            @php
                                $total =
                                    ($stats['consent_stats']['accept'] ?? 0) +
                                    ($stats['consent_stats']['reject'] ?? 0) +
                                    ($stats['consent_stats']['custom'] ?? 0);
                                $acceptRate =
                                    $total > 0 ? round(($stats['consent_stats']['accept'] / $total) * 100) : 0;
                            @endphp
                            <div class="row no-gutters align-items-center">
                                <div class="col-auto">
                                    <div class="h5 mb-0 mr-3 font-weight-bold text-gray-800">{{ $acceptRate }}%</div>
                                </div>
                                <div class="col">
                                    <div class="progress progress-sm mr-2">
                                        <div class="progress-bar bg-info" role="progressbar"
                                            style="width: {{ $acceptRate }}%"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-percent fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Graphique des consentements --}}

    <div class="row">
        <div class="col-xl-8 col-lg-7">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Répartition des consentements</h6>
                </div>
                <div class="card-body">
                    <div class="chart-pie">
                        <canvas id="consentChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        {{-- Message si pas de données de visite --}}
        @if (empty($stats['most_visited_pages']) || $stats['total_visitors'] === 0)
            <div class="col-xl-4 col-lg-5">
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Information</h6>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle"></i>
                            <span>Aucune donnée de visite n'est disponible pour le moment. Les données seront affichées
                                dès que les visiteurs commenceront à naviguer sur le site.</span>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection

@section('cons')
<div class="container-fluid">
    {{-- En-tête --}}
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Détails des Consentements et Visites</h1>
    </div>

    {{-- Statistiques en temps réel --}}
    <div class="row">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Visiteurs actifs (5 min)</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $currentVisitors }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-users fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        {{-- Graphique des visiteurs par heure --}}
        <div class="col-xl-8 col-lg-7">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Visiteurs par heure (24h)</h6>
                </div>
                <div class="card-body">
                    <div class="chart-area">
                        <canvas id="visitorsByHourChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        {{-- Pages populaires --}}
        <div class="col-xl-4 col-lg-5">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Pages les plus visitées</h6>
                </div>
                <div class="card-body">
                    @if($popularPages->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Page</th>
                                        <th>Visites</th>
                                        <th>Temps</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($popularPages as $page)
                                    <tr>
                                        <td>{{ $page->page_title }}</td>
                                        <td>{{ $page->visits }}</td>
                                        <td>{{ $page->avg_time }}min</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="alert alert-info">
                            Aucune donnée disponible
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('js')
    <script src="{{ asset('dashboard/js/jquery.min.js ') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.7.0/chart.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Graphique des consentements
            const ctxConsent = document.getElementById('consentChart').getContext('2d');
            const consentData = {
                labels: ['Acceptés', 'Refusés', 'Personnalisés'],
                datasets: [{
                    data: [
                        {{ $stats['consent_stats']['accept'] ?? 0 }},
                        {{ $stats['consent_stats']['reject'] ?? 0 }},
                        {{ $stats['consent_stats']['custom'] ?? 0 }}
                    ],
                    backgroundColor: [
                        '#1cc88a', // vert pour accepté
                        '#e74a3b', // rouge pour refusé
                        '#f6c23e' // orange pour personnalisé
                    ],
                    borderWidth: 0
                }]
            };

            new Chart(ctxConsent, {
                type: 'doughnut',
                data: consentData,
                options: {
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    },
                    cutout: '60%'
                }
            });
        });
    </script>



<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('visitorsByHourChart').getContext('2d');
    const hourlyData = @json($visitorsByHour);
    
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: hourlyData.map(item => `${item.hour}h`),
            datasets: [{
                label: 'Visiteurs',
                data: hourlyData.map(item => item.visitors),
                borderColor: '#4e73df',
                backgroundColor: 'rgba(78, 115, 223, 0.05)',
                tension: 0.3,
                fill: true
            }]
        },
        options: {
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    }
                }
            }
        }
    });
});
</script>
@endsection
