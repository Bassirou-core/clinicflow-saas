@extends('layouts.app')

@section('content')
<div class="mx-auto" style="max-width: 480px">
    <h4 class="fw-bold mb-3">Changer mon mot de passe</h4>
    <form method="POST" action="{{ route('motdepasse.update') }}" class="card shadow-sm border-0">
        @csrf @method('PATCH')
        <div class="card-body">
            <div class="mb-3"><label class="form-label" for="actuel">Mot de passe actuel</label><input class="form-control" type="password" id="actuel" name="actuel" required autocomplete="current-password"></div>
            <div class="mb-3"><label class="form-label" for="password">Nouveau mot de passe (8 caractères min., lettres et chiffres)</label><input class="form-control" type="password" id="password" name="password" required minlength="8" autocomplete="new-password"></div>
            <div class="mb-3"><label class="form-label" for="password_confirmation">Confirmer</label><input class="form-control" type="password" id="password_confirmation" name="password_confirmation" required autocomplete="new-password"></div>
            <button class="btn btn-primary">Enregistrer</button>
        </div>
    </form>
</div>
@endsection
