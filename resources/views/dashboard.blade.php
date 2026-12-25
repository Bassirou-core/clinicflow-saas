@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0">Rendez-vous</h4>
    @if($user->role === 'patient')
        <a href="{{ route('rdv.create') }}" class="btn btn-primary">Nouveau rendez-vous</a>
    @endif
</div>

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
            'En attente' => $rendezVous->where('statut', 'en_attente')->count(),
            'À encaisser' => $fcfa($impayees->sum('montant_fcfa')),
            'Encaissé' => $fcfa($factures->where('statut_paiement', 'payee')->sum('montant_fcfa')),
        ];
@endphp

<div class="row g-3 mb-4">
    @foreach($cartes as $libelle => $valeur)
        <div class="col-6 col-md">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <div class="text-muted small">{{ $libelle }}</div>
                    <div class="fs-4 fw-bold text-primary">{{ $valeur }}</div>
                </div>
            </div>
        </div>
    @endforeach
</div>

<div class="card shadow-sm border-0">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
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
                @forelse($rendezVous as $rdv)
                    <tr>
                        <td>{{ $rdv->date_heure_debut->format('d/m/Y H:i') }}</td>
                        <td>{{ $rdv->patient?->prenom }} {{ $rdv->patient?->nom }}</td>
                        <td>{{ $rdv->medecin?->prenom }} {{ $rdv->medecin?->nom }}</td>
                        <td>{{ $rdv->motif }}</td>
                        <td>
                            @php([$libelle, $couleur] = [
                                'en_attente' => ['En attente', 'warning'],
                                'confirme' => ['Confirmé', 'primary'],
                                'termine' => ['Terminé', 'success'],
                                'annule' => ['Annulé', 'secondary'],
                            ][$rdv->statut])
                            <span class="badge text-bg-{{ $couleur }}">{{ $libelle }}</span>
                        </td>
                        <td class="text-end">
                            @php($facture = $rdv->consultation?->facture)
                            @if($facture && $user->can('view', $facture))
                                <a href="{{ route('facture.show', $facture) }}" class="btn btn-sm {{ $facture->statut_paiement === 'payee' ? 'btn-outline-success' : 'btn-warning' }}">
                                    Facture {{ $facture->statut_paiement === 'payee' ? 'payée' : 'à payer' }}
                                </a>
                            @endif
                            @if($rdv->consultation?->ordonnance && $user->can('telecharger', $rdv->consultation->ordonnance))
                                <a href="{{ route('ordonnance.pdf', $rdv->consultation->ordonnance) }}" class="btn btn-outline-primary btn-sm">Ordonnance PDF</a>
                            @endif
                            @can('consulter', $rdv)
                                <a href="{{ route('consultation.create', $rdv) }}" class="btn btn-primary btn-sm">Consulter</a>
                            @endcan
                            @can('changerStatut', $rdv)
                                @if($rdv->statut === 'en_attente')
                                    <form action="{{ route('rdv.statut', $rdv) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button name="statut" value="confirme" class="btn btn-success btn-sm">Confirmer</button>
                                    </form>
                                @endif
                                <form action="{{ route('rdv.statut', $rdv) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button name="statut" value="annule" class="btn btn-outline-danger btn-sm">Annuler</button>
                                </form>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Aucun rendez-vous.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
