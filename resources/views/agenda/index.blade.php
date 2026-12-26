@extends('layouts.app')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="h4 fw-bold mb-0">Agenda · {{ \App\Support\Agenda::JOURS[$jour->dayOfWeekIso] }} {{ $jour->format('d/m/Y') }}</h1>
    <form method="GET" class="d-flex gap-2">
        <a class="btn btn-outline-secondary" href="{{ route('agenda', ['jour' => $jour->copy()->subDay()->format('Y-m-d')]) }}" aria-label="Jour précédent">&larr;</a>
        <input type="date" name="jour" class="form-control" value="{{ $jour->format('Y-m-d') }}" onchange="this.form.submit()" aria-label="Jour">
        <a class="btn btn-outline-secondary" href="{{ route('agenda', ['jour' => $jour->copy()->addDay()->format('Y-m-d')]) }}" aria-label="Jour suivant">&rarr;</a>
    </form>
</div>

@if(! $creneaux)
    <div class="alert alert-secondary">La clinique est fermée ce jour.</div>
@endif

<div class="row g-3">
    @forelse($medecins as $medecin)
        @php($liste = $rendezVous->get($medecin->id, collect()))
        <div class="col-lg-6">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h2 class="h6 fw-bold">{{ $medecin->prenom }} {{ $medecin->nom }}</h2>
                    @foreach($creneaux as $creneau)
                        @php($rdv = $liste->first(fn ($r) => $r->date_heure_debut->lt($creneau->copy()->addMinutes(30)) && $r->date_heure_fin->gt($creneau)))
                        <div class="d-flex gap-3 border-top py-1 small">
                            <strong>{{ $creneau->format('H:i') }}</strong>
                            @if($rdv)
                                <span>{{ $rdv->patient->prenom }} {{ $rdv->patient->nom }}</span>
                                <span class="ms-auto text-muted">{{ ['en_attente' => 'En attente', 'confirme' => 'Confirmé', 'termine' => 'Terminé'][$rdv->statut] }}</span>
                            @else
                                <span class="text-success">Libre</span>
                            @endif
                        </div>
                    @endforeach
                    {{-- Rendez-vous pris avant un changement d'horaires --}}
                    @foreach($liste->reject(fn ($r) => collect($creneaux)->contains(fn ($c) => $r->date_heure_debut->equalTo($c))) as $rdv)
                        <div class="border-top py-1 small text-warning-emphasis">{{ $rdv->date_heure_debut->format('H:i') }} · {{ $rdv->patient->prenom }} {{ $rdv->patient->nom }} (hors créneaux)</div>
                    @endforeach
                </div>
            </div>
        </div>
    @empty
        <p class="text-muted">Aucun médecin actif.</p>
    @endforelse
</div>
@endsection
