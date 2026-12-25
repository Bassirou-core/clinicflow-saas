<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Session expirée</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/clinicflow.css') }}">
</head>
<body class="cf-sombre d-flex align-items-center justify-content-center text-center">
    <main class="p-4">
        <div class="display-4 fw-bold">419</div>
        <h1 class="h4">Session expirée</h1>
        <p>Rechargez la page puis recommencez.</p>
        <a href="{{ url('/') }}" class="btn btn-primary">Retour à l'accueil</a>
    </main>
</body>
</html>
