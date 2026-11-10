<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>

    <meta charset="utf-8">
    <title>{{ $title ?? 'TECHNODATASOLUTIONS ACADEMIA' }}</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="shortcut icon" href="{{ asset('img/logo1.png') }}" type="image/png">
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,700,700i|Montserrat:300,400,500,700"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
</head>

<body style="background: url('{{ asset('img/slide-3.jpg') }}'); background-size: cover;">
    <header class="row m-0 col-md-12 py-2 bg-white ">
        <div class="container-fluid ">
            <a class="navbar-brand">
                <a href="https://training.technodatasolutions.bj/" target="_blank" rel="noopener noreferrer"> <img
                        src="{{ asset('img/logo1.png') }}" class="logo" height="30"></a>
            </a>
        </div>
    </header>
    @php
        $exist_admin = Auth::user()->role == 'admin';
        if ($exist_admin) {
            return redirect()->to('/tableau-de-bord')->send();
        }
    @endphp

    <div class="container" style="margin-top: 11rem;">
        <div class="card shadow-sm d-flex justify-content-center align-items-center"
            style="max-width: 500px; margin: auto; background: rgba(255, 255, 255, 0.8); background-size: cover;">
            <div class="card-body text-center">
                <h5 class="card-title d-flex align-items-center justify-content-center">
                    <span class="badge bg-danger me-2">!</span> Accès Refusé
                </h5>
                <p class="card-text">Vous n'êtes pas autorisé à effectuer cette action. Veuillez contacter
                    l'administrateur du site pour plus d'informations.</p>
                <a href="mailto:info@technodatasolutions.bj" class="btn btn text-white" style="background: #05B17A">
                    <i class="fas fa-headset me-2"></i> Contacter l'Administrateur
                </a>
            </div>
        </div>
    </div>
</body>

</html>
