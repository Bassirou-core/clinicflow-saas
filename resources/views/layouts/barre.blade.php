@php
    // Page parente de l'écran affiché, pour le bouton de retour
    $route = request()->route()?->getName();
    $retour = match (true) {
        $route === 'dashboard' => null,
        $route === 'patient.show' && Auth::user()->role === 'medecin' => ['Mes patients', route('patient.index')],
        $route === 'consultation.edit' => ['Carnet de santé', route('patient.show', request()->route('consultation')->rendezVous->patient_id)],
        default => ['Tableau de bord', route('dashboard')],
    };
    $roles = ['super_admin' => 'Super admin', 'admin_clinique' => 'Admin de clinique', 'medecin' => 'Médecin', 'secretaire' => 'Secrétaire', 'patient' => 'Patient'];
@endphp
<header class="cf-barre-haut">
    <div>
        @if($retour)
            <a href="{{ $retour[1] }}" class="btn btn-sm btn-outline-secondary">&larr; {{ $retour[0] }}</a>
        @else
            <span class="text-muted small">{{ Auth::user()->clinique?->nom }}</span>
        @endif
    </div>
    <div class="dropdown">
        <button class="btn btn-light dropdown-toggle d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
            <span class="cf-initiales">{{ mb_strtoupper(mb_substr(Str::of(Auth::user()->prenom)->after('Dr. '), 0, 1) . mb_substr(Auth::user()->nom, 0, 1)) }}</span>
            <span class="d-none d-sm-inline">{{ Auth::user()->prenom }} {{ Auth::user()->nom }}</span>
        </button>
        <ul class="dropdown-menu dropdown-menu-end shadow">
            <li class="px-3 py-2 small text-muted">{{ $roles[Auth::user()->role] }}@if(Auth::user()->clinique)<br>{{ Auth::user()->clinique->nom }}@endif</li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="{{ route('motdepasse.edit') }}">Changer mon mot de passe</a></li>
            <li>
                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="dropdown-item text-danger">Se déconnecter</button>
                </form>
            </li>
        </ul>
    </div>
</header>
