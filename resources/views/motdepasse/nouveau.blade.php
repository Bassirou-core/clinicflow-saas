@extends('layouts.app')

@section('content')
<div class="mx-auto mt-4" style="max-width: 480px">
    <h4 class="fw-bold mb-3">Choisir un nouveau mot de passe</h4>
    <form method="POST" action="{{ route('password.update') }}" class="card shadow-sm border-0">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <div class="card-body">
            <div class="mb-3"><label class="form-label" for="email">Adresse e-mail</label><input class="form-control" type="email" id="email" name="email" value="{{ old('email', $email) }}" required></div>
            <div class="mb-3"><label class="form-label" for="password">Nouveau mot de passe (8 caractères min., lettres et chiffres)</label><input class="form-control" type="password" id="password" name="password" required minlength="8" autocomplete="new-password"></div>
            <div class="mb-3"><label class="form-label" for="password_confirmation">Confirmer</label><input class="form-control" type="password" id="password_confirmation" name="password_confirmation" required autocomplete="new-password"></div>
            <button class="btn btn-primary">Changer le mot de passe</button>
        </div>
    </form>
</div>
@endsection
