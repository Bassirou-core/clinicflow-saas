@extends('layouts.app')

@section('content')
<div class="mx-auto mt-4" style="max-width: 480px">
    <h4 class="fw-bold mb-3">Mot de passe oublié</h4>
    <form method="POST" action="{{ route('password.email') }}" class="card shadow-sm border-0">
        @csrf
        <div class="card-body">
            <div class="mb-3"><label class="form-label" for="email">Adresse e-mail</label><input class="form-control" type="email" id="email" name="email" value="{{ old('email') }}" required></div>
            <button class="btn btn-primary">Recevoir un lien</button>
            <a href="{{ route('login') }}" class="btn btn-link">Retour</a>
        </div>
    </form>
</div>
@endsection
