@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h1 class="h4 fw-bold mb-0">Bonjour, {{ $user->prenom }}</h1>
        <div class="text-muted small">{{ now()->format('d/m/Y') }}</div>
    </div>
    @if($user->role === 'patient')
        <a href="{{ route('rdv.create') }}" class="btn btn-primary">Nouveau rendez-vous</a>
    @endif
</div>

@if($ticket)
    <div class="card shadow-sm mb-4 border-start border-primary border-4" id="ticket">
        <div class="card-body">
            <div class="text-muted small">Votre numéro aujourd'hui</div>
            <div class="display-5 fw-bold text-primary">{{ $ticket['rdv']->numero_ticket }}</div>
            @if($ticket['rdv']->appele_le)
                <div class="fw-bold text-success">C'est votre tour.</div>
            @else
                <div>{{ $ticket['avant'] }} personne(s) avant vous.</div>
            @endif
            <div class="small text-muted">Mise à jour toutes les 20 secondes.</div>
        </div>
    </div>
    <script>setTimeout(() => location.reload(), 20000);</script>
@endif

@if($demarrage)
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h2 class="h6 fw-bold">Pour démarrer votre clinique</h2>
            <ol class="mb-0">
                @foreach($demarrage as [$etape, $faite, $lien])
                    <li class="py-1">
                        @if($faite) <span class="text-success">✓ {{ $etape }}</span>
                        @elseif($lien) <a href="{{ $lien }}">{{ $etape }}</a>
                        @else {{ $etape }} : partagez l'adresse de l'application à vos patients
                        @endif
                    </li>
                @endforeach
            </ol>
        </div>
    </div>
@endif

@php
    $factures = $rendezVous->pluck('consultation.facture')->filter();
    $impayees = $factures->where('statut_paiement', 'impayee');
    $fcfa = fn ($montant) => number_format($montant, 0, ',', ' ') . ' FCFA';

    $aVenir = $rendezVous->filter(fn ($r) => $r->date_heure_debut->isFuture() && in_array($r->statut, ['en_attente', 'confirme']));

    $cartes = $user->role === 'patient'
        ? [
            'Rendez-vous à venir' => $aVenir->count(),
            'Factures à payer' => $impayees->count(),
            'Montant à payer' => $fcfa($impayees->sum('montant_fcfa')),
        ]
        : [
            "Rendez-vous aujourd'hui" => $rendezVous->filter(fn ($r) => $r->date_heure_debut->isToday() && $r->statut !== 'annule')->count(),
            'En attente' => $rendezVous->where('statut', 'en_attente')->filter(fn ($r) => $r->date_heure_debut->gte(today()))->count(),
            'À encaisser' => $fcfa($impayees->sum('montant_fcfa')),
            'Encaissé' => $fcfa($factures->where('statut_paiement', 'payee')->sum('montant_fcfa')),
        ];
@endphp

@php
    // Chaque carte mène à la liste qu'elle résume
    $liste_de = fn ($statut = null) => route('dashboard', $statut ? ['statut' => $statut] : []) . '#liste';
    $liens = [
        'Rendez-vous à venir' => $liste_de(), 'Factures à payer' => $liste_de('termine'), 'Montant à payer' => $liste_de('termine'),
        'En attente' => $liste_de('en_attente'), 'À encaisser' => $liste_de('termine'), 'Encaissé' => $liste_de('termine'),
    ];
    if ($user->role !== 'patient') {
        $liens["Rendez-vous aujourd'hui"] = route('agenda');
    }
@endphp

<div class="row g-3 mb-4">
    @foreach($cartes as $libelle => $valeur)
        <div class="col-6 col-md">
            <a href="{{ $liens[$libelle] }}" class="card cf-carte cf-carte-lien h-100">
                <div class="card-body">
                    <div class="text-muted small">{{ $libelle }}</div>
                    <div class="fs-4 fw-bold text-primary">{{ $valeur }}</div>
                </div>
            </a>
        </div>
    @endforeach
</div>

@if($user->role !== 'patient')
    @php
        // Rendez-vous non annulés de la semaine en cours, du lundi au dimanche
        $jours = collect(['Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam', 'Dim'])->mapWithKeys(function ($nom, $i) use ($rendezVous) {
            $date = now()->startOfWeek()->addDays($i);

            return [$nom => $rendezVous->filter(fn ($r) => $r->statut !== 'annule' && $r->date_heure_debut->isSameDay($date))->count()];
        });
        $maximum = max(1, $jours->max());

        $payees = $factures->where('statut_paiement', 'payee');
        $couleurs = ['wave' => '#2563eb', 'orange_money' => '#ea580c', 'especes' => '#0f172a', 'carte' => '#64748b'];
    @endphp

    <div class="row g-3 mb-4">
        <div class="col-lg-8">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h2 class="h6 fw-bold mb-3">Rendez-vous de la semaine</h2>
                    <div class="d-flex align-items-end gap-3" style="height: 190px">
                        @foreach($jours as $jour => $total)
                            <div class="flex-fill text-center small text-muted">
                                <div>{{ $total }}</div>
                                <div class="rounded-2 mx-auto" style="height: {{ round($total / $maximum * 140) }}px; max-width: 44px; background: var(--cf-bleu)"></div>
                                <div class="mt-1">{{ $jour }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h2 class="h6 fw-bold mb-3">Modes de paiement</h2>
                    @if($payees->isEmpty())
                        <p class="text-muted small mb-0">Aucun paiement enregistré.</p>
                    @else
                        @foreach(\App\Models\Facture::MODES as $mode => $libelle)
                            @php($part = round($payees->where('mode_paiement', $mode)->count() / $payees->count() * 100))
                            <div class="small mb-3">
                                {{ $libelle }} · {{ $part }} %
                                <div class="cf-barre"><div style="width: {{ $part }}%; background: {{ $couleurs[$mode] }}"></div></div>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>
    </div>
@endif

<form method="GET" class="row g-2 mb-3" id="liste" style="scroll-margin-top: 140px">
    <div class="col-12 col-md-6"><input type="search" name="q" class="form-control" value="{{ is_string(request('q')) ? request('q') : '' }}" placeholder="Patient, médecin ou motif" aria-label="Rechercher"></div>
    <div class="col-8 col-md-3">
        <select name="statut" class="form-select" aria-label="Statut">
            <option value="">Tous les statuts</option>
            @foreach(['en_attente' => 'En attente', 'confirme' => 'Confirmé', 'termine' => 'Terminé', 'annule' => 'Annulé'] as $valeur => $nom)
                <option value="{{ $valeur }}" @selected(request('statut') === $valeur)>{{ $nom }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-4 col-md-3 d-flex gap-2">
        <button class="btn btn-primary">Filtrer</button>
        @if(request('q') || request('statut'))
            <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">Effacer</a>
        @endif
    </div>
</form>

<div class="card shadow-sm border-0">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 cf-empile">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Patient</th>
                    <th>Médecin</th>
                    <th>Motif</th>
                    <th>Statut</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($liste as $rdv)
                    <tr>
                        <td class="text-nowrap" data-titre="Date">{{ $rdv->date_heure_debut->format('d/m/Y H:i') }}</td>
                        <td data-titre="Patient">
                            @if($user->role === 'medecin' && $rdv->patient && $suivis->has($rdv->patient_id))
                                <a href="{{ route('patient.show', $rdv->patient) }}">{{ $rdv->patient->prenom }} {{ $rdv->patient->nom }}</a>
                            @else
                                {{ $rdv->patient?->prenom }} {{ $rdv->patient?->nom }}
                            @endif
                        </td>
                        <td data-titre="Médecin">{{ $rdv->medecin?->prenom }} {{ $rdv->medecin?->nom }}</td>
                        <td data-titre="Motif">{{ $rdv->motif }}</td>
                        <td>
                            @php([$libelle, $couleur] = [
                                'en_attente' => ['En attente', 'warning'],
                                'confirme' => ['Confirmé', 'primary'],
                                'termine' => ['Terminé', 'success'],
                                'annule' => ['Annulé', 'secondary'],
                            ][$rdv->statut])
                            <span class="badge text-bg-{{ $couleur }}">{{ $libelle }}</span>
                            @if($rdv->statut === 'annule' && $rdv->motif_annulation)
                                <div class="small text-muted">{{ $rdv->motif_annulation }}</div>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex justify-content-end gap-2 text-nowrap">
                            @php($facture = $rdv->consultation?->facture)
                            @if($facture && $user->can('view', $facture))
                                <a href="{{ route('facture.show', $facture) }}" class="btn btn-sm {{ $facture->statut_paiement === 'payee' ? 'btn-outline-success' : 'btn-warning' }}">
                                    Facture {{ $facture->statut_paiement === 'payee' ? 'payée' : 'à payer' }}
                                </a>
                            @endif
                            @if($rdv->consultation?->ordonnance && $user->can('telecharger', $rdv->consultation->ordonnance))
                                <a href="{{ route('ordonnance.pdf', $rdv->consultation->ordonnance) }}" class="btn btn-outline-primary btn-sm">Ordonnance PDF</a>
                            @endif
                            @can('accueillir', $rdv)
                                <form action="{{ route('file.arriver', $rdv) }}" method="POST" class="m-0">
                                    @csrf
                                    <button class="btn btn-dark btn-sm">Arrivé</button>
                                </form>
                            @endcan
                            @can('rappeler', $rdv)
                                @if(\App\Support\Whatsapp::numero($rdv->patient?->telephone))
                                    <form action="{{ route('rdv.rappel', $rdv) }}" method="POST" target="_blank" class="m-0">
                                        @csrf
                                        <button class="btn btn-outline-success btn-sm" @if($rdv->rappel_le) title="Rappel préparé le {{ $rdv->rappel_le->format('d/m/Y à H:i') }}" @endif>
                                            {{ $rdv->rappel_le ? 'Rappeler à nouveau' : 'Rappel WhatsApp' }}
                                        </button>
                                    </form>
                                @else
                                    <span class="small text-muted align-self-center">Numéro manquant</span>
                                @endif
                            @endcan
                            @can('consulter', $rdv)
                                <a href="{{ route('consultation.create', $rdv) }}" class="btn btn-primary btn-sm">Consulter</a>
                            @endcan
                            @can('changerStatut', $rdv)
                                @if($rdv->statut === 'en_attente')
                                    <form action="{{ route('rdv.statut', $rdv) }}" method="POST" class="m-0">
                                        @csrf
                                        @method('PATCH')
                                        <button name="statut" value="confirme" class="btn btn-success btn-sm">Confirmer</button>
                                    </form>
                                @endif
                            @endcan
                            @can('annuler', $rdv)
                                <form action="{{ route('rdv.statut', $rdv) }}" method="POST" class="m-0">
                                    @csrf
                                    @method('PATCH')
                                    <button name="statut" value="annule" class="btn btn-outline-danger btn-sm" onclick="return confirm('Annuler ce rendez-vous ?')">Annuler</button>
                                </form>
                            @endcan
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">{{ $rendezVous->isEmpty() ? 'Aucun rendez-vous.' : 'Aucun résultat pour cette recherche.' }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($liste->hasPages())
        <div class="card-footer bg-white">{{ $liste->links('pagination::bootstrap-5') }}</div>
    @endif
</div>
@endsection
