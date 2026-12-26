<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ClinicFlow SaaS - E-Santé</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" href="{{ asset('css/clinicflow.css') }}">
</head>
<body>
    @auth
    <div class="cf-app">
        <nav class="cf-menu" aria-label="Menu principal">
            <div class="d-flex justify-content-between align-items-center">
                <div class="cf-marque">ClinicFlow</div>
                <button class="btn btn-outline-light btn-sm d-md-none" type="button" data-bs-toggle="collapse" data-bs-target="#cf-liens" aria-controls="cf-liens" aria-expanded="false">Menu</button>
            </div>
            <div class="collapse d-md-flex flex-column gap-1" id="cf-liens">
            <a href="{{ route('dashboard') }}" class="cf-lien {{ request()->routeIs('dashboard') ? 'actif' : '' }}">Tableau de bord</a>
            @if(in_array(Auth::user()->role, ['medecin', 'secretaire', 'admin_clinique']))
                <a href="{{ route('agenda') }}" class="cf-lien {{ request()->routeIs('agenda') ? 'actif' : '' }}">Agenda</a>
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
            <div class="cf-compte">
                <div class="text-white">{{ Auth::user()->prenom }} {{ Auth::user()->nom }}</div>
                <div class="mb-3">
                    {{ ['super_admin' => 'Super admin', 'admin_clinique' => 'Admin de clinique', 'medecin' => 'Médecin', 'secretaire' => 'Secrétaire', 'patient' => 'Patient'][Auth::user()->role] }}
                    @if(Auth::user()->clinique) · {{ Auth::user()->clinique->nom }} @endif
                </div>
                <a href="{{ route('motdepasse.edit') }}" class="d-block mb-2 link-light">Mot de passe</a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm">Déconnexion</button>
                </form>
            </div>
            </div>
        </nav>
        <main class="cf-contenu">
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
    @else
    <nav class="navbar navbar-dark" style="background: var(--cf-nuit)">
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
</body>
</html>
