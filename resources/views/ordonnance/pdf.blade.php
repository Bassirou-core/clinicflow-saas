<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #222; }
        h1 { color: #0d6efd; font-size: 20px; margin: 0; }
        h2 { text-align: center; letter-spacing: 2px; margin: 30px 0; }
        .entete { border-bottom: 2px solid #0d6efd; padding-bottom: 10px; }
        .medicaments { min-height: 300px; line-height: 2; font-size: 13px; }
        .pied { border-top: 1px solid #ccc; padding-top: 10px; font-size: 10px; }
    </style>
</head>
<body>
    <div class="entete">
        <h1>{{ $rdv->clinique->nom }}</h1>
        {{ $rdv->clinique->adresse }} · {{ $rdv->clinique->telephone }}
    </div>

    <p>
        <strong>{{ $rdv->medecin->prenom }} {{ $rdv->medecin->nom }}</strong><br>
        {{ $rdv->medecin->specialite?->libelle }}<br>
        N° d'ordre : {{ $rdv->medecin->numero_ordre }}
    </p>

    <p>
        Patient : <strong>{{ $rdv->patient->prenom }} {{ $rdv->patient->nom }}</strong><br>
        Date : {{ $ordonnance->date_emission->format('d/m/Y') }}
    </p>

    <h2>ORDONNANCE</h2>

    <div class="medicaments">{!! nl2br(e($ordonnance->contenu_medicaments)) !!}</div>

    <table class="pied" width="100%">
        <tr>
            <td width="150"><img src="data:image/svg+xml;base64,{{ $qr }}" width="130" height="130"></td>
            <td>
                Scannez ce code pour vérifier l'authenticité de l'ordonnance.<br>
                {{ $url }}
            </td>
        </tr>
    </table>
</body>
</html>
