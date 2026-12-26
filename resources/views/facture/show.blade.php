@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <h4 class="text-primary fw-bold mb-0">Facture {{ $facture->numero_facture }}</h4>
                        <div class="text-muted">{{ $rdv->clinique->nom }}</div>
                    </div>
                    <span class="badge {{ $facture->statut_paiement === 'payee' ? 'text-bg-success' : 'text-bg-warning' }}">
                        {{ $facture->statut_paiement === 'payee' ? 'Payée' : 'Impayée' }}
                    </span>
                </div>

                <p class="mb-1"><strong>Patient :</strong> {{ $rdv->patient->prenom }} {{ $rdv->patient->nom }}</p>
                <p class="mb-1"><strong>Médecin :</strong> {{ $rdv->medecin->prenom }} {{ $rdv->medecin->nom }}</p>
                <p class="mb-3"><strong>Date :</strong> {{ $facture->consultation->date_consultation->format('d/m/Y') }}</p>

                <div class="fs-4 fw-bold border-top border-bottom py-3 mb-3">
                    Consultation : {{ number_format($facture->montant_fcfa, 0, ',', ' ') }} FCFA
                </div>

                @if($facture->statut_paiement === 'payee')
                    <p class="mb-3"><strong>Mode de paiement :</strong> {{ \App\Models\Facture::MODES[$facture->mode_paiement] }}</p>
                    @can('annulerEncaissement', $facture)
                        <form action="{{ route('facture.annuler', $facture) }}" method="POST" class="d-flex gap-2 mb-3" onsubmit="return confirm('Annuler cet encaissement ?')">
                            @csrf @method('PATCH')
                            <input name="motif" class="form-control" placeholder="Raison de l'annulation" aria-label="Raison de l'annulation" required maxlength="255">
                            <button class="btn btn-outline-danger text-nowrap">Annuler l'encaissement</button>
                        </form>
                    @endcan
                @elseif($peutEncaisser)
                    <form action="{{ route('facture.encaisser', $facture) }}" method="POST" class="mb-3">
                        @csrf
                        @method('PATCH')
                        <div class="row g-2 mb-3">
                            @foreach(\App\Models\Facture::MODES as $valeur => $libelle)
                                <div class="col-6 col-md-3">
                                    <input type="radio" class="btn-check" name="mode_paiement" id="mode_{{ $valeur }}" value="{{ $valeur }}" required>
                                    <label class="btn btn-outline-primary w-100 p-2 d-flex align-items-center justify-content-center" style="height: 130px" for="mode_{{ $valeur }}">
                                        @if(file_exists(public_path("images/paiements/$valeur.png")))
                                            <img src="{{ asset("images/paiements/$valeur.png") }}" alt="{{ $libelle }}" title="{{ $libelle }}" class="w-100 h-100 object-fit-contain bg-white rounded">
                                        @else
                                            {{ $libelle }}
                                        @endif
                                    </label>
                                </div>
                            @endforeach
                        </div>
                        <button type="submit" class="btn btn-success">Encaisser</button>
                    </form>
                @endif

                <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">Retour</a>
            </div>
        </div>
    </div>
</div>
@endsection
