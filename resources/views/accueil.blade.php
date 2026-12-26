<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ClinicFlow — Gestion de cliniques au Sénégal</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" href="{{ asset('css/clinicflow.css') }}">
</head>
<body class="cf-sombre">
    <div class="container py-4">
        <header class="d-flex justify-content-between align-items-center mb-5">
            <div class="fs-4 fw-bold">ClinicFlow</div>
            <a href="{{ route('login') }}" class="btn btn-outline-light">Se connecter</a>
        </header>

        <main>
            <div class="py-4 mb-5" style="max-width: 720px">
                <h1 class="display-5 fw-bold">Votre clinique, du rendez-vous à l'encaissement</h1>
                <p class="lead my-4" style="color: #cbd5e1">La plateforme des cliniques sénégalaises : agenda sans conflit, ordonnances vérifiables par QR code et facturation en FCFA.</p>
                <a href="{{ route('login') }}" class="btn btn-primary btn-lg">Accéder à mon espace</a>
                <a href="{{ route('clinique.inscription') }}" class="btn btn-outline-light btn-lg">Inscrire ma clinique</a>
                <div class="mt-3">Vous êtes patient ? <a class="link-light" href="{{ route('patient.inscription') }}">Créez votre compte</a></div>
            </div>

            <div class="row g-3">
                <div class="col-md-4"><div class="cf-bloc"><h2>Rendez-vous</h2>Le patient réserve un créneau de 30 minutes, sans doublon.</div></div>
                <div class="col-md-4"><div class="cf-bloc"><h2>Ordonnance sécurisée</h2>Un QR code permet de vérifier qu'elle est authentique.</div></div>
                <div class="col-md-4"><div class="cf-bloc"><h2>Facturation FCFA</h2>Espèces, Wave, Orange Money ou carte bancaire.</div></div>
            </div>
        </main>
    </div>
</body>
</html>
