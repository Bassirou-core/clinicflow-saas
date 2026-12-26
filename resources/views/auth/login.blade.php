@extends('layouts.app')

@section('content')
<div class="row justify-content-center mt-5">
    <div class="col-md-5">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <h4 class="text-center text-primary fw-bold mb-4">Connexion à ClinicFlow</h4>
                <form action="{{ route('login.post') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Adresse e-mail</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Mot de passe</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 fw-semibold">Se connecter</button>
                    <div class="text-center mt-3"><a href="{{ route('password.request') }}">Mot de passe oublié ?</a></div>
                    <div class="text-center mt-2">Patient sans compte ? <a href="{{ route('patient.inscription') }}">Créer un compte</a></div>
                </form>

                @env('local')
                <hr class="my-4">
                <div class="small text-muted">
                    <p class="fw-bold mb-1">Comptes de test (mot de passe : <code>password</code>) :</p>
                    <ul class="mb-0 ps-3">
                        <li><strong>Super Admin :</strong> superadmin@clinicflow.sn</li>
                        <li><strong>Médecin :</strong> moussa.ndiaye@clinicflow.sn</li>
                        <li><strong>Patient :</strong> patient@clinicflow.sn</li>
                        <li><strong>Secrétaire :</strong> secretaire.almadies@clinicflow.sn</li>
                        <li><strong>Admin clinique :</strong> admin.almadies@clinicflow.sn</li>
                    </ul>
                </div>
                @endenv
            </div>
        </div>
    </div>
</div>
@endsection
