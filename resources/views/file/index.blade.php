@extends('layouts.app')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="h4 fw-bold mb-0">File d'attente du jour</h1>
    <a class="btn btn-outline-primary" href="{{ route('salle', $jeton) }}" target="_blank">Ouvrir l'écran de salle d'attente</a>
</div>

<div class="card shadow-sm">
    <div class="list-group list-group-flush">
        @forelse($file as $rdv)
            <div class="list-group-item d-flex flex-wrap align-items-center gap-3 py-3">
                <span class="fs-3 fw-bold text-primary">{{ $rdv->numero_ticket }}</span>
                <div>
                    <div class="fw-bold">{{ $rdv->patient->prenom }} {{ $rdv->patient->nom }}</div>
                    <div class="small text-muted">{{ $rdv->medecin->prenom }} {{ $rdv->medecin->nom }} · rendez-vous à {{ $rdv->date_heure_debut->format('H:i') }} · arrivé à {{ $rdv->arrive_le->format('H:i') }}</div>
                </div>
                <div class="d-flex gap-2 ms-auto">
                    <form method="POST" action="{{ route('file.appeler', $rdv) }}" class="m-0">
                        @csrf
                        <button class="btn btn-sm {{ $rdv->appele_le ? 'btn-outline-primary' : 'btn-primary' }}">{{ $rdv->appele_le ? 'Rappeler' : 'Appeler' }}</button>
                    </form>
                    @can('consulter', $rdv)
                        <a class="btn btn-success btn-sm" href="{{ route('consultation.create', $rdv) }}">Consulter</a>
                    @endcan
                </div>
            </div>
        @empty
            <div class="list-group-item text-muted text-center py-4">Personne en attente. Marquez un patient « Arrivé » depuis le tableau de bord.</div>
        @endforelse
    </div>
</div>
@endsection
