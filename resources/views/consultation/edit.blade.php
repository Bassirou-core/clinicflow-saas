@extends('layouts.app')

@section('content')
@php($patient = $consultation->rendezVous->patient)
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <h4 class="text-primary fw-bold">Corriger la consultation</h4>
                <p class="text-muted">{{ $patient->prenom }} {{ $patient->nom }} · {{ $consultation->date_consultation->format('d/m/Y') }}</p>
                @if($patient->allergies)
                    <div class="alert alert-danger"><strong>Allergies :</strong> {{ $patient->allergies }}</div>
                @endif
                <div class="alert alert-warning">L'ancienne version est conservée. Si vous modifiez les médicaments, l'ordonnance déjà imprimée ne sera plus valable.</div>

                <form action="{{ route('consultation.update', $consultation) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <div class="row">
                        <div class="col-md-6 mb-3"><label for="tension" class="form-label">Tension</label><input id="tension" name="tension" class="form-control" value="{{ old('tension', $consultation->tension) }}"></div>
                        <div class="col-md-6 mb-3"><label for="poids" class="form-label">Poids (kg)</label><input type="number" step="0.01" id="poids" name="poids" class="form-control" value="{{ old('poids', $consultation->poids) }}"></div>
                    </div>
                    <div class="mb-3"><label for="diagnostic" class="form-label">Diagnostic</label><textarea id="diagnostic" name="diagnostic" rows="3" class="form-control" required>{{ old('diagnostic', $consultation->diagnostic) }}</textarea></div>
                    <div class="mb-3"><label for="observations" class="form-label">Observations</label><textarea id="observations" name="observations" rows="2" class="form-control">{{ old('observations', $consultation->observations) }}</textarea></div>
                    <div class="mb-3"><label for="medicaments" class="form-label">Médicaments prescrits (un par ligne)</label><textarea id="medicaments" name="medicaments" rows="5" class="form-control">{{ old('medicaments', $consultation->ordonnance?->contenu_medicaments) }}</textarea></div>
                    <div class="mb-3"><label for="motif" class="form-label">Raison de la correction</label><input id="motif" name="motif" class="form-control" maxlength="255" value="{{ old('motif') }}" required></div>
                    @if(session('alerte_allergie'))
                        <div class="form-check mb-3">
                            <input type="checkbox" class="form-check-input" id="confirmer_allergie" name="confirmer_allergie" value="1">
                            <label class="form-check-label text-danger fw-bold" for="confirmer_allergie">Je confirme cette prescription malgré l'allergie</label>
                        </div>
                    @endif
                    <button class="btn btn-primary">Enregistrer la correction</button>
                    <a href="{{ route('patient.show', $patient) }}" class="btn btn-outline-secondary">Annuler</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
