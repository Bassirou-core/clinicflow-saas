<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ClinicFlow SaaS - E-Santé</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/clinicflow.css') }}">
</head>
<body>
    @auth
    <div class="cf-app">
        <nav class="cf-menu" aria-label="Menu principal">
            <div class="d-flex justify-content-between align-items-center">
                <a href="{{ route('dashboard') }}" class="cf-marque text-decoration-none">ClinicFlow</a>
                <button class="btn btn-outline-light btn-sm d-md-none" type="button" data-bs-toggle="collapse" data-bs-target="#cf-liens" aria-controls="cf-liens" aria-expanded="false">Menu</button>
            </div>
            <div class="collapse d-md-flex flex-column gap-1" id="cf-liens">
            <a href="{{ route('dashboard') }}" class="cf-lien {{ request()->routeIs('dashboard') ? 'actif' : '' }}">Tableau de bord</a>
            @if(in_array(Auth::user()->role, ['medecin', 'secretaire', 'admin_clinique']))
                <a href="{{ route('agenda') }}" class="cf-lien {{ request()->routeIs('agenda') ? 'actif' : '' }}">Agenda</a>
            @endif
            @if(in_array(Auth::user()->role, ['medecin', 'secretaire', 'admin_clinique']))
                <a href="{{ route('file.index') }}" class="cf-lien {{ request()->routeIs('file.*') ? 'actif' : '' }}">File d'attente</a>
            @endif
            @if(Auth::user()->role === 'patient')
                <a href="{{ route('urgence.edit') }}" class="cf-lien {{ request()->routeIs('urgence.*') ? 'actif' : '' }}">Carte d'urgence</a>
            @endif
            @if(Auth::user()->role === 'admin_clinique')
                <a href="{{ route('statistiques') }}" class="cf-lien {{ request()->routeIs('statistiques') ? 'actif' : '' }}">Statistiques</a>
            @endif
            @if(Auth::user()->role === 'medecin')
                <a href="{{ route('patient.index') }}" class="cf-lien {{ request()->routeIs('patient.*') ? 'actif' : '' }}">Mes patients</a>
            @elseif(Auth::user()->role === 'patient')
                <a href="{{ route('patient.show', Auth::id()) }}" class="cf-lien {{ request()->routeIs('patient.*') ? 'actif' : '' }}">Mon carnet de santé</a>
            @endif
            @if(Auth::user()->role === 'admin_clinique')
                <a href="{{ route('equipe.index') }}" class="cf-lien {{ request()->routeIs('equipe.*') ? 'actif' : '' }}">Mon équipe</a>
                <a href="{{ route('abonnement.index') }}" class="cf-lien {{ request()->routeIs('abonnement.*') ? 'actif' : '' }}">Abonnement</a>
            @endif
            @can('create', \App\Models\RendezVous::class)
                <a href="{{ route('rdv.create') }}" class="cf-lien {{ request()->routeIs('rdv.create') ? 'actif' : '' }}">Nouveau rendez-vous</a>
            @endcan
            </div>
        </nav>
        <div class="cf-droite">
        @include('layouts.barre')
        <main class="cf-contenu">
        @if(\App\Support\Notifications::total(Auth::user()) !== null)
            <div class="alert alert-info d-flex justify-content-between align-items-center" id="cf-nouveau" role="status" hidden>
                <span>{{ Auth::user()->role === 'super_admin' ? 'Nouveau paiement à vérifier.' : 'Nouvelle demande de rendez-vous.' }}</span>
                <a href="{{ Auth::user()->role === 'super_admin' ? route('dashboard') : route('dashboard', ['statut' => 'en_attente']) }}#liste" class="btn btn-sm btn-primary">Voir</a>
            </div>
        @endif
        @if(Auth::user()->clinique && Auth::user()->role !== 'patient' && ! Auth::user()->clinique->abonnementValide())
            <div class="alert alert-warning">L'essai ou l'abonnement de la clinique est terminé : les nouvelles réservations sont fermées.</div>
        @endif
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
        </main>
        </div>
    </div>
    @else
    <nav class="navbar navbar-dark sticky-top" style="background: var(--cf-nuit)">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ url('/') }}">ClinicFlow</a>
        </div>
    </nav>
    <main class="container py-4">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
    @endauth

    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('js/clinicflow.js') }}"></script>
</body>
</html>
