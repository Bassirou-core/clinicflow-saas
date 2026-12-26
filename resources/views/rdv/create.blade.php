@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <h4 class="text-primary fw-bold mb-4">Prendre un rendez-vous</h4>

                <form method="GET" action="{{ route('rdv.create') }}" class="row g-2 mb-4">
                    <div class="col-md-7">
                        <label for="medecin_id" class="form-label">Médecin</label>
                        <select id="medecin_id" name="medecin_id" class="form-select" required>
                            <option value="">Choisir un médecin</option>
                            @foreach($medecins->groupBy('clinique.nom') as $clinique => $liste)
                                <optgroup label="{{ $clinique }}">
                                    @foreach($liste as $m)
                                        <option value="{{ $m->id }}" @selected($medecin?->id === $m->id)>
                                            {{ $m->prenom }} {{ $m->nom }} · {{ $m->specialite?->libelle }} · {{ number_format($m->tarif_consultation ?? 0, 0, ',', ' ') }} FCFA
                                        </option>
                                    @endforeach
                                </optgroup>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="jour" class="form-label">Jour</label>
                        <input type="date" id="jour" name="jour" class="form-control" min="{{ today()->format('Y-m-d') }}" max="{{ \App\Support\Agenda::dernierJour()->format('Y-m-d') }}" value="{{ $jour?->format('Y-m-d') }}" required>
                    </div>
                    <div class="col-md-2 d-flex align-items-end"><button class="btn btn-outline-primary w-100">Voir</button></div>
                </form>

                @if($medecin && $jour)
                    @if(! $creneaux)
                        <p class="text-muted">Aucun créneau libre le {{ $jour->format('d/m/Y') }}. Essayez un autre jour.</p>
                    @else
                        <form action="{{ route('rdv.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="medecin_id" value="{{ $medecin->id }}">
                            <div class="mb-2">Créneaux libres le {{ $jour->format('d/m/Y') }} (30 min)</div>
                            <div class="d-flex flex-wrap gap-2 mb-3">
                                @foreach($creneaux as $creneau)
                                    @php($valeur = $creneau->format('Y-m-d\TH:i'))
                                    <input type="radio" class="btn-check" name="date_heure_debut" id="c{{ $loop->index }}" value="{{ $valeur }}" required @checked(old('date_heure_debut') === $valeur)>
                                    <label class="btn btn-outline-primary" for="c{{ $loop->index }}">{{ $creneau->format('H:i') }}</label>
                                @endforeach
                            </div>
                            <div class="mb-3">
                                <label for="motif" class="form-label">Motif</label>
                                <input type="text" id="motif" name="motif" class="form-control" maxlength="255" value="{{ old('motif') }}" required>
                            </div>
                            <button type="submit" class="btn btn-primary">Réserver</button>
                        </form>
                    @endif
                @endif
                <a href="{{ route('dashboard') }}" class="d-inline-block mt-3">Retour au tableau de bord</a>
            </div>
        </div>
    </div>
</div>
@endsection
