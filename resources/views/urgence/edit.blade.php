@extends('layouts.app')

@section('content')
<div class="mx-auto" style="max-width: 640px">
    <h1 class="h4 fw-bold">Ma carte d'urgence</h1>
    <p class="text-muted">En cas d'accident, un soignant scanne le QR code et voit votre nom, votre groupe sanguin, vos allergies et la personne à prévenir. Toute personne qui possède ce code peut les lire.</p>

    @if($qr)
        <div class="card shadow-sm mb-4 cf-carte">
            <div class="card-body text-center">
                <div class="fw-bold fs-5">URGENCE · {{ $patient->prenom }} {{ $patient->nom }}</div>
                <div class="my-3">{!! $qr !!}</div>
                <div class="small text-muted">Scannez pour voir les informations médicales</div>
            </div>
        </div>
        <div class="d-flex gap-2 mb-4 cf-sans-impression">
            <button class="btn btn-primary" onclick="window.print()">Imprimer la carte</button>
            <a class="btn btn-outline-primary" href="{{ $url }}" target="_blank">Voir ce que le soignant verra</a>
            <form method="POST" action="{{ route('urgence.desactiver') }}" class="m-0" onsubmit="return confirm('Désactiver la carte ?')">
                @csrf @method('DELETE')
                <button class="btn btn-outline-danger">Désactiver</button>
            </form>
        </div>
    @endif

    <form method="POST" action="{{ route('urgence.activer') }}" class="card shadow-sm cf-sans-impression">
        @csrf
        <div class="card-body row g-3">
            <div class="col-md-6"><label class="form-label" for="urgence_contact_nom">Personne à prévenir</label><input class="form-control" id="urgence_contact_nom" name="urgence_contact_nom" value="{{ old('urgence_contact_nom', $patient->urgence_contact_nom) }}"></div>
            <div class="col-md-6"><label class="form-label" for="urgence_contact_telephone">Son téléphone</label><input class="form-control" type="tel" id="urgence_contact_telephone" name="urgence_contact_telephone" value="{{ old('urgence_contact_telephone', $patient->urgence_contact_telephone) }}"></div>
            <div class="col-12 form-check ms-2">
                <input class="form-check-input" type="checkbox" id="accord" name="accord" value="1" required>
                <label class="form-check-label" for="accord">J'accepte que ces informations soient lisibles avec mon QR code.</label>
            </div>
            <div class="col-12"><button class="btn btn-primary">{{ $qr ? 'Enregistrer' : 'Activer ma carte' }}</button></div>
        </div>
    </form>
</div>
@endsection
