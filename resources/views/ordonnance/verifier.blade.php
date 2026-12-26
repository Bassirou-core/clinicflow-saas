@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        @if($ordonnance)
            @php($rdv = $ordonnance->consultation->rendezVous)
            <div class="card border-success shadow-sm">
                <div class="card-header text-bg-success fw-bold">Ordonnance authentique</div>
                <div class="card-body">
                    <p class="mb-1"><strong>Clinique :</strong> {{ $rdv->clinique->nom }}</p>
                    <p class="mb-1"><strong>Médecin :</strong> {{ $rdv->medecin->prenom }} {{ $rdv->medecin->nom }}</p>
                    <p class="mb-1"><strong>Patient :</strong> {{ mb_substr($rdv->patient->prenom, 0, 1) }}. {{ mb_substr($rdv->patient->nom, 0, 1) }}.</p>
                    <p class="mb-3"><strong>Émise le :</strong> {{ $ordonnance->date_emission->format('d/m/Y') }}</p>
                    <strong>Médicaments :</strong>
                    <div>{!! nl2br(e($ordonnance->contenu_medicaments)) !!}</div>

                    @if($ordonnance->servie_le)
                        <div class="alert alert-warning mt-3 mb-0"><strong>Déjà servie</strong> le {{ $ordonnance->servie_le->format('d/m/Y à H:i') }} par {{ $ordonnance->servie_par }}.</div>
                    @else
                        <form method="POST" action="{{ route('ordonnance.servir', $ordonnance->code_verification) }}" class="border-top pt-3 mt-3" onsubmit="return confirm('Marquer cette ordonnance comme servie ? Cette action est définitive.')">
                            @csrf
                            <label for="pharmacie" class="form-label small">Réservé à la pharmacie</label>
                            <div class="d-flex gap-2">
                                <input id="pharmacie" name="pharmacie" class="form-control" placeholder="Nom de la pharmacie" maxlength="100" required>
                                <button class="btn btn-outline-success text-nowrap">Marquer servie</button>
                            </div>
                        </form>
                    @endif
                </div>
            </div>
        @elseif($remplacee)
            <div class="alert alert-danger">
                <strong>Ordonnance annulée : ne pas servir.</strong> Le médecin l'a corrigée. Demandez la nouvelle version.
            </div>
        @else
            <div class="alert alert-danger">
                <strong>Ordonnance introuvable.</strong> Ce code ne correspond à aucune ordonnance émise par ClinicFlow.
            </div>
        @endif
    </div>
</div>
@endsection
