@extends('layouts.app')

@section('content')
<h4 class="fw-bold mb-3">Tableau de bord de la plateforme</h4>

<div class="row g-3 mb-4">
    @foreach([
        'Cliniques' => $cliniques->count(),
        'Médecins' => $cliniques->sum('medecins_count'),
        'Patients' => $cliniques->sum('patients_count'),
        'Rendez-vous' => $cliniques->sum('rendez_vous_count'),
    ] as $libelle => $total)
        <div class="col-6 col-md-3">
            <div class="card cf-carte text-center h-100">
                <div class="card-body">
                    <div class="fs-2 fw-bold text-primary">{{ $total }}</div>
                    <div class="text-muted">{{ $libelle }}</div>
                </div>
            </div>
        </div>
    @endforeach
</div>

@if($paiements->isNotEmpty())
<div class="card shadow-sm border-0 mb-4">
    <div class="card-body pb-0"><h6 class="fw-bold">Paiements à vérifier</h6></div>
    <div class="table-responsive">
        <table class="table align-middle mb-0 cf-empile">
            <thead><tr><th>Clinique</th><th>Montant</th><th>Mode</th><th>Référence</th><th class="text-end">Décision</th></tr></thead>
            <tbody>
                @foreach($paiements as $paiement)
                    <tr>
                        <td data-titre="Clinique">{{ $paiement->clinique->nom }}</td>
                        <td data-titre="Montant" class="text-nowrap">{{ number_format($paiement->montant, 0, ',', ' ') }} FCFA</td>
                        <td data-titre="Mode">{{ \App\Models\PaiementAbonnement::MODES[$paiement->mode] }}</td>
                        <td data-titre="Référence">{{ $paiement->reference }}</td>
                        <td>
                            <form method="POST" action="{{ route('abonnement.traiter', $paiement) }}" class="d-flex justify-content-end gap-2 m-0">
                                @csrf @method('PATCH')
                                <button name="decision" value="confirme" class="btn btn-sm btn-success">Confirmer</button>
                                <button name="decision" value="rejete" class="btn btn-sm btn-outline-danger">Rejeter</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif

<div class="card shadow-sm border-0">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 cf-empile">
            <thead>
                <tr>
                    <th>Clinique</th>
                    <th>Ville</th>
                    <th>Abonnement</th>
                    <th class="text-end">Médecins</th>
                    <th class="text-end">Patients</th>
                    <th class="text-end">Rendez-vous</th>
                </tr>
            </thead>
            <tbody>
                @forelse($cliniques as $clinique)
                    <tr>
                        <td data-titre="Clinique">{{ $clinique->nom }}</td>
                        <td data-titre="Ville">{{ $clinique->ville }}</td>
                        <td data-titre="Abonnement">
                            @if(! $clinique->abonnementValide() && $clinique->statut_abonnement !== 'suspendu')
                                <span class="badge text-bg-danger">expiré</span>
                            @else
                            <span class="badge {{ ['actif' => 'text-bg-success', 'essai' => 'text-bg-info', 'suspendu' => 'text-bg-danger'][$clinique->statut_abonnement] }}">
                                {{ $clinique->statut_abonnement }}
                            </span>
                            @endif
                        </td>
                        <td data-titre="Médecins" class="text-end">{{ $clinique->medecins_count }}</td>
                        <td data-titre="Patients" class="text-end">{{ $clinique->patients_count }}</td>
                        <td data-titre="Rendez-vous" class="text-end">{{ $clinique->rendez_vous_count }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Aucune clinique.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
