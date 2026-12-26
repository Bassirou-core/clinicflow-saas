@extends('layouts.app')

@section('content')
<div class="mx-auto" style="max-width: 720px">
    <h4 class="fw-bold mb-1">Inscrire ma clinique</h4>
    <p class="text-muted">{{ config('clinicflow.essai_jours') }} jours d'essai gratuit, puis {{ number_format(config('clinicflow.prix_mensuel'), 0, ',', ' ') }} FCFA par mois.</p>

    <form method="POST" action="{{ route('clinique.inscription.store') }}" class="card shadow-sm border-0">
        @csrf
        <div class="card-body row g-3">
            <h6 class="fw-bold mb-0">La clinique</h6>
            @foreach([
                ['clinique_nom', 'Nom de la clinique', 'text', 12, ''],
                ['adresse', 'Adresse', 'text', 8, ''],
                ['ville', 'Ville', 'text', 4, 'Dakar'],
                ['clinique_telephone', 'Téléphone', 'tel', 6, ''],
                ['clinique_email', 'E-mail de la clinique', 'email', 6, ''],
            ] as [$champ, $libelle, $type, $col, $defaut])
                <div class="col-md-{{ $col }}">
                    <label class="form-label" for="{{ $champ }}">{{ $libelle }}</label>
                    <input class="form-control" type="{{ $type }}" id="{{ $champ }}" name="{{ $champ }}" value="{{ old($champ, $defaut) }}" required>
                </div>
            @endforeach

            <h6 class="fw-bold mb-0 mt-4">Votre compte administrateur</h6>
            @foreach([
                ['prenom', 'Prénom', 'text'],
                ['nom', 'Nom', 'text'],
                ['email', 'Votre e-mail', 'email'],
            ] as [$champ, $libelle, $type])
                <div class="col-md-{{ $champ === 'email' ? 12 : 6 }}">
                    <label class="form-label" for="{{ $champ }}">{{ $libelle }}</label>
                    <input class="form-control" type="{{ $type }}" id="{{ $champ }}" name="{{ $champ }}" value="{{ old($champ) }}" required>
                </div>
            @endforeach
            <div class="col-md-6">
                <label class="form-label" for="password">Mot de passe (8 caractères min., lettres et chiffres)</label>
                <input class="form-control" type="password" id="password" name="password" required minlength="8">
            </div>
            <div class="col-md-6">
                <label class="form-label" for="password_confirmation">Confirmer le mot de passe</label>
                <input class="form-control" type="password" id="password_confirmation" name="password_confirmation" required>
            </div>
            <div class="col-12"><button class="btn btn-primary">Créer ma clinique</button></div>
        </div>
    </form>
</div>
@endsection
