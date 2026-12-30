@extends('layouts.app')

@section('content')
<div class="mx-auto" style="max-width: 460px">
    <form method="POST" action="{{ route('motdepasse.update') }}" class="card shadow-sm border-0" data-motdepasse>
        @csrf @method('PATCH')
        <div class="card-body p-4">
        <div class="text-center mb-4">
            <span class="cf-cadenas" aria-hidden="true"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="11" width="14" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg></span>
            <h1 class="h4 fw-bold mt-3 mb-1">Changer mon mot de passe</h1>
            <p class="text-muted small mb-0">Les autres appareils connectés à votre compte seront déconnectés.</p>
        </div>
            <label class="form-label fw-semibold small" for="actuel">Mot de passe actuel</label>
            <div class="cf-secret mb-3">
                <input class="form-control form-control-lg" type="password" id="actuel" name="actuel" required autocomplete="current-password">
                <button type="button" data-voir="actuel" aria-pressed="false">Afficher</button>
            </div>
            <label class="form-label fw-semibold small" for="password">Nouveau mot de passe</label>
            <div class="cf-secret mb-3">
                <input class="form-control form-control-lg" type="password" id="password" name="password" required autocomplete="new-password" minlength="8">
                <button type="button" data-voir="password" aria-pressed="false">Afficher</button>
            </div>
            <label class="form-label fw-semibold small" for="password_confirmation">Confirmer le nouveau mot de passe</label>
            <div class="cf-secret mb-3">
                <input class="form-control form-control-lg" type="password" id="password_confirmation" name="password_confirmation" required autocomplete="new-password">
                <button type="button" data-voir="password_confirmation" aria-pressed="false">Afficher</button>
            </div>
            <ul class="cf-regles" aria-live="polite">
                <li data-regle="longueur">8 caractères au moins</li>
                <li data-regle="lettre">Une lettre</li>
                <li data-regle="chiffre">Un chiffre</li>
                <li data-regle="pareil">Les deux saisies sont identiques</li>
            </ul>
            <button class="btn btn-primary btn-lg w-100">Enregistrer</button>
        </div>
    </form>
</div>
@endsection
