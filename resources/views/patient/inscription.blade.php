@extends('layouts.app')

@section('content')
<div class="mx-auto" style="max-width: 640px">
    <h4 class="fw-bold mb-1">Créer mon compte patient</h4>
    <p class="text-muted">Pour réserver vos rendez-vous et retrouver vos ordonnances.</p>

    <form method="POST" action="{{ route('patient.inscription.store') }}" class="card shadow-sm border-0">
        @csrf
        <div class="card-body row g-3">
            <div class="col-md-6"><label class="form-label" for="prenom">Prénom</label><input class="form-control" id="prenom" name="prenom" value="{{ old('prenom') }}" required autocomplete="given-name"></div>
            <div class="col-md-6"><label class="form-label" for="nom">Nom</label><input class="form-control" id="nom" name="nom" value="{{ old('nom') }}" required autocomplete="family-name"></div>
            <div class="col-md-6"><label class="form-label" for="telephone">Téléphone (WhatsApp)</label><input class="form-control" type="tel" id="telephone" name="telephone" value="{{ old('telephone') }}" placeholder="77 123 45 67" required autocomplete="tel"></div>
            <div class="col-md-6"><label class="form-label" for="email">Adresse e-mail</label><input class="form-control" type="email" id="email" name="email" value="{{ old('email') }}" required autocomplete="email"></div>
            <div class="col-md-6"><label class="form-label" for="date_naissance">Date de naissance</label><input class="form-control" type="date" min="1900-01-02" max="{{ today()->subDay()->format('Y-m-d') }}" id="date_naissance" name="date_naissance" value="{{ old('date_naissance') }}"></div>
            <div class="col-md-6">
                <label class="form-label" for="sexe">Sexe</label>
                <select class="form-select" id="sexe" name="sexe">
                    <option value="">Non précisé</option>
                    <option value="F" @selected(old('sexe') === 'F')>Femme</option>
                    <option value="M" @selected(old('sexe') === 'M')>Homme</option>
                </select>
            </div>
            <div class="col-md-6"><label class="form-label" for="password">Mot de passe (8 caractères min., lettres et chiffres)</label><input class="form-control" type="password" id="password" name="password" required minlength="8" autocomplete="new-password"></div>
            <div class="col-md-6"><label class="form-label" for="password_confirmation">Confirmer</label><input class="form-control" type="password" id="password_confirmation" name="password_confirmation" required autocomplete="new-password"></div>
            <div class="col-12"><button class="btn btn-primary">Créer mon compte</button> <a class="btn btn-link" href="{{ route('login') }}">J'ai déjà un compte</a></div>
        </div>
    </form>
</div>
@endsection
