<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex">
    <title>Carte d'urgence</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/clinicflow.css') }}">
</head>
<body>
    <main class="container py-4" style="max-width: 520px">
        <div class="card shadow-sm border-danger">
            <div class="card-header text-bg-danger fw-bold">Carte d'urgence médicale</div>
            <div class="card-body">
                <div class="fs-4 fw-bold">{{ $patient->prenom }} {{ $patient->nom }}</div>
                <p class="mt-3 mb-1 text-muted">Groupe sanguin</p>
                <div class="fs-2 fw-bold">{{ $patient->groupe_sanguin ?? 'Non renseigné' }}</div>
                <p class="mt-3 mb-1 text-muted">Allergies</p>
                <div class="fs-5">{{ $patient->allergies ?: 'Aucune enregistrée' }}</div>
                @if($patient->urgence_contact_telephone)
                    <a class="btn btn-danger w-100 mt-4" href="tel:{{ preg_replace('/[^0-9+]/', '', $patient->urgence_contact_telephone) }}">Appeler {{ $patient->urgence_contact_nom ?: 'la personne à prévenir' }}</a>
                @endif
                <p class="small text-muted mt-3 mb-0">Informations à vérifier avant tout soin : elles peuvent être incomplètes.</p>
            </div>
        </div>
    </main>
</body>
</html>
