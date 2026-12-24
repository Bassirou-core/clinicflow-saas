@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0">Rendez-vous</h4>
    @if($user->role === 'patient')
        <a href="{{ route('rdv.create') }}" class="btn btn-primary">Nouveau rendez-vous</a>
    @endif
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
                        <td><span class="badge text-bg-secondary">{{ str_replace('_', ' ', $rdv->statut) }}</span></td>
                        <td class="text-end">
                            @php($facture = $rdv->consultation?->facture)
                            @if($facture && $user->role !== 'super_admin')
                                <a href="{{ route('facture.show', $facture) }}" class="btn btn-sm {{ $facture->statut_paiement === 'payee' ? 'btn-outline-success' : 'btn-warning' }}">
                                    Facture {{ $facture->statut_paiement === 'payee' ? 'payée' : 'à payer' }}
                                </a>
                            @endif
                            @if($rdv->consultation?->ordonnance && in_array($user->id, [$rdv->patient_id, $rdv->medecin_id]))
                                <a href="{{ route('ordonnance.pdf', $rdv->consultation->ordonnance) }}" class="btn btn-outline-primary btn-sm">Ordonnance PDF</a>
                            @endif
                            @if(in_array($user->role, ['medecin', 'secretaire', 'admin_clinique']) && in_array($rdv->statut, ['en_attente', 'confirme']))
                                @if($rdv->statut === 'en_attente')
                                    <form action="{{ route('rdv.statut', $rdv) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button name="statut" value="confirme" class="btn btn-success btn-sm">Confirmer</button>
                                    </form>
                                @elseif($user->role === 'medecin')
                                    <a href="{{ route('consultation.create', $rdv) }}" class="btn btn-primary btn-sm">Consulter</a>
                                @endif
                                <form action="{{ route('rdv.statut', $rdv) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button name="statut" value="annule" class="btn btn-outline-danger btn-sm">Annuler</button>
                                </form>
                            @endif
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
