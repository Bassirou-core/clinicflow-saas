@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <h4 class="text-primary fw-bold mb-4">Prendre un rendez-vous</h4>

                <form action="{{ route('rdv.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="medecin_id" class="form-label">Médecin</label>
                        <select id="medecin_id" name="medecin_id" class="form-select" required>
                            <option value="">Choisir un médecin</option>
                            @foreach($medecins->groupBy('clinique.nom') as $clinique => $liste)
                                <optgroup label="{{ $clinique }}">
                                    @foreach($liste as $medecin)
                                        <option value="{{ $medecin->id }}" @selected(old('medecin_id') == $medecin->id)>
                                            {{ $medecin->prenom }} {{ $medecin->nom }} · {{ $medecin->specialite?->libelle }} · {{ number_format($medecin->tarif_consultation ?? 0, 0, ',', ' ') }} FCFA
                                        </option>
                                    @endforeach
                                </optgroup>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="date_heure_debut" class="form-label">Date et heure (durée : 30 min)</label>
                        <input type="datetime-local" id="date_heure_debut" name="date_heure_debut" class="form-control"
                               min="{{ now()->format('Y-m-d\TH:i') }}" value="{{ old('date_heure_debut') }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="motif" class="form-label">Motif</label>
                        <input type="text" id="motif" name="motif" class="form-control" maxlength="255" value="{{ old('motif') }}" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Réserver</button>
                    <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">Annuler</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
