@php
    // Page parente de l'écran affiché, pour le bouton de retour
    $route = request()->route()?->getName();
    $retour = match (true) {
        $route === 'dashboard' && ! request()->hasAny(['q', 'statut', 'page']) => null,
        $route === 'patient.show' && Auth::user()->role === 'medecin' => ['Mes patients', route('patient.index')],
        $route === 'consultation.edit' => ['Carnet de santé', route('patient.show', request()->route('consultation')->rendezVous->patient_id)],
        default => ['Tableau de bord', route('dashboard')],
    };
    $total = \App\Support\Notifications::total(Auth::user());
    $superAdmin = Auth::user()->role === 'super_admin';
    $roles = ['super_admin' => 'Super admin', 'admin_clinique' => 'Admin de clinique', 'medecin' => 'Médecin', 'secretaire' => 'Secrétaire', 'patient' => 'Patient'];
@endphp
<header class="cf-barre-haut">
    <div>
        @if($retour)
            <a href="{{ $retour[1] }}" class="cf-retour" id="cf-retour" title="Revenir à la page précédente">&larr; Retour</a>
        @else
            <span class="text-muted small">{{ Auth::user()->clinique?->nom }}</span>
        @endif
    </div>
    <div class="d-flex align-items-center gap-2">
    @if($total !== null)
        <a href="{{ $superAdmin ? route('dashboard') : route('dashboard', ['statut' => 'en_attente']) }}#liste" class="cf-cloche" id="cf-cloche"
           data-url="{{ route('notifications') }}" data-total="{{ $total }}"
           aria-label="{{ $superAdmin ? 'Paiements à vérifier' : 'Demandes à confirmer' }} : {{ $total }}" title="{{ $superAdmin ? 'Paiements à vérifier' : 'Demandes à confirmer' }}">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 9a6 6 0 0 1 12 0c0 6 2 7 2 7H4s2-1 2-7"/><path d="M10 20a2 2 0 0 0 4 0"/></svg>
            <span class="cf-pastille" id="cf-pastille" @if(! $total) hidden @endif>{{ $total }}</span>
        </a>
    @endif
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
    </div>
</header>
