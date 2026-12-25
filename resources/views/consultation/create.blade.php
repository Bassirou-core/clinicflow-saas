@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <h4 class="text-primary fw-bold">Consultation</h4>
                <p class="text-muted">
                    {{ $rdv->patient->prenom }} {{ $rdv->patient->nom }}
                    · {{ $rdv->date_heure_debut->format('d/m/Y H:i') }}
                    · {{ $rdv->motif }}
                </p>

                @if($rdv->patient->allergies)
                    <div class="alert alert-danger">
                        <strong>Allergies :</strong> {{ $rdv->patient->allergies }}
                        <div class="small">La vérification automatique ne couvre pas tous les médicaments.</div>
                    </div>
                @endif
                <a href="{{ route('patient.show', $rdv->patient) }}" class="d-inline-block mb-3">Voir le carnet de santé</a>

                <form action="{{ route('consultation.store', $rdv) }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="tension" class="form-label">Tension</label>
                            <input type="text" id="tension" name="tension" class="form-control" placeholder="12/8" value="{{ old('tension') }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="poids" class="form-label">Poids (kg)</label>
                            <input type="number" id="poids" name="poids" step="0.01" class="form-control" value="{{ old('poids') }}">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="diagnostic" class="form-label">Diagnostic</label>
                        <textarea id="diagnostic" name="diagnostic" rows="3" class="form-control" required>{{ old('diagnostic') }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label for="observations" class="form-label">Observations</label>
                        <textarea id="observations" name="observations" rows="2" class="form-control">{{ old('observations') }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label for="medicaments" class="form-label">Médicaments prescrits (un par ligne)</label>
                        <textarea id="medicaments" name="medicaments" rows="5" class="form-control">{{ old('medicaments') }}</textarea>
                    </div>
                    @if(session('alerte_allergie'))
                        <div class="form-check mb-3">
                            <input type="checkbox" class="form-check-input" id="confirmer_allergie" name="confirmer_allergie" value="1">
                            <label class="form-check-label text-danger fw-bold" for="confirmer_allergie">Je confirme cette prescription malgré l'allergie</label>
                        </div>
                    @endif
                    <button type="submit" class="btn btn-primary">Clôturer la consultation</button>
                    <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">Annuler</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
