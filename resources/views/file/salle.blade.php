<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="refresh" content="10">
    <meta name="robots" content="noindex">
    <title>Salle d'attente · {{ $clinique->nom }}</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/clinicflow.css') }}">
</head>
<body class="cf-sombre">
    <main class="container py-4 text-center">
        <h1 class="h3 mb-4">{{ $clinique->nom }}</h1>

        @forelse($appeles->take(3) as $rdv)
            <div class="cf-bloc mb-3">
                <div class="display-1 fw-bold text-white">{{ $rdv->numero_ticket }}</div>
                <div class="fs-4">{{ $rdv->medecin->prenom }} {{ $rdv->medecin->nom }}</div>
            </div>
        @empty
            <p class="fs-4">Aucun numéro appelé pour le moment.</p>
        @endforelse

        <h2 class="h5 mt-5">En attente</h2>
        <div class="d-flex flex-wrap justify-content-center gap-3 fs-2 fw-bold">
            @foreach($attente as $rdv)
                <span class="badge text-bg-light">{{ $rdv->numero_ticket }}</span>
            @endforeach
        </div>
    </main>
</body>
</html>
