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
