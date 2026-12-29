@extends('layouts.app')

@section('content')
<h4 class="fw-bold mb-3">Abonnement</h4>

@php
    $essai = $clinique->statut_abonnement === 'essai';
    $fin = $essai ? $clinique->essai_fin : $clinique->abonnement_fin;
@endphp

<div class="card shadow-sm border-0 mb-4">
    <div class="card-body">
        @if($clinique->abonnementValide())
            <span class="badge {{ $essai ? 'text-bg-info' : 'text-bg-success' }}">{{ $essai ? 'Essai gratuit' : 'Abonnement actif' }}</span>
            @if($fin) <span class="ms-2">jusqu'au {{ $fin->format('d/m/Y') }}</span> @endif
        @else
            <span class="badge text-bg-danger">Terminé</span>
            <span class="ms-2">Les patients ne peuvent plus réserver chez vos médecins. Vos données restent accessibles.</span>
        @endif
        <div class="fs-4 fw-bold mt-3">{{ number_format(config('clinicflow.prix_mensuel'), 0, ',', ' ') }} FCFA <span class="fs-6 text-muted fw-normal">par mois</span></div>
    </div>
</div>

@if($paiements->where('statut', 'en_attente')->isEmpty())
<form method="POST" action="{{ route('abonnement.store') }}" class="card shadow-sm border-0 mb-4">
    @csrf
    <div class="card-body row g-3 align-items-end">
        <h6 class="fw-bold mb-0">Déclarer un paiement</h6>
        <div class="col-md-4">
            <label class="form-label" for="mode">Mode de paiement</label>
            <select class="form-select" id="mode" name="mode">
                @foreach(\App\Models\PaiementAbonnement::MODES as $valeur => $libelle)
                    <option value="{{ $valeur }}">{{ $libelle }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-5"><label class="form-label" for="reference">Référence de la transaction ou numéro de reçu</label><input class="form-control" id="reference" name="reference" required maxlength="100"></div>
        <div class="col-md-3"><button class="btn btn-primary w-100">Envoyer</button></div>
    </div>
</form>
@endif

<div class="card shadow-sm border-0">
    <div class="table-responsive">
        <table class="table align-middle mb-0 cf-empile">
            <thead><tr><th>Date</th><th>Montant</th><th>Mode</th><th>Référence</th><th>Statut</th></tr></thead>
            <tbody>
                @forelse($paiements as $paiement)
                    <tr>
                        <td data-titre="Date">{{ $paiement->created_at->format('d/m/Y') }}</td>
                        <td data-titre="Montant" class="text-nowrap">{{ number_format($paiement->montant, 0, ',', ' ') }} FCFA</td>
                        <td data-titre="Mode">{{ \App\Models\PaiementAbonnement::MODES[$paiement->mode] }}</td>
                        <td data-titre="Référence">{{ $paiement->reference }}</td>
                        <td data-titre="Statut"><span class="badge {{ ['en_attente' => 'text-bg-warning', 'confirme' => 'text-bg-success', 'rejete' => 'text-bg-danger'][$paiement->statut] }}">{{ ['en_attente' => 'En vérification', 'confirme' => 'Confirmé', 'rejete' => 'Rejeté'][$paiement->statut] }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">Aucun paiement.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
