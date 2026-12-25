@extends('layouts.app')

@section('content')
<h1 class="h4 fw-bold mb-3">Mes patients</h1>

<div class="card shadow-sm">
    <div class="list-group list-group-flush">
        @forelse($patients as $patient)
            <a href="{{ route('patient.show', $patient) }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-3">
                <span>{{ $patient->prenom }} {{ $patient->nom }}</span>
                @if($patient->allergies)
                    <span class="badge text-bg-danger">Allergie</span>
                @endif
            </a>
        @empty
            <div class="list-group-item text-muted py-4 text-center">Aucun patient.</div>
        @endforelse
    </div>
</div>
@endsection
