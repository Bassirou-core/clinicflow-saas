@extends('layouts.app')

@section('content')
<h1 class="h4 fw-bold mb-3">Carnet de santé · {{ $patient->prenom }} {{ $patient->nom }}</h1>

@if($patient->allergies)
    <div class="alert alert-danger"><strong>Allergies :</strong> {{ $patient->allergies }}</div>
@endif

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-4"><div class="text-muted small">Sexe</div>{{ $patient->sexe ?? 'Non renseigné' }}</div>
            <div class="col-md-4"><div class="text-muted small">Date de naissance</div>{{ $patient->date_naissance ? \Carbon\Carbon::parse($patient->date_naissance)->format('d/m/Y') : 'Non renseignée' }}</div>
            <div class="col-md-4"><div class="text-muted small">Groupe sanguin</div>{{ $patient->groupe_sanguin ?? 'Non renseigné' }}</div>
        </div>

        @can('modifierCarnet', $patient)
            <form action="{{ route('patient.update', $patient) }}" method="POST" class="row g-2 mt-3 border-top pt-3">
                @csrf
                @method('PATCH')
                <div class="col-md-3">
                    <label for="groupe_sanguin" class="form-label small">Groupe sanguin</label>
                    <select id="groupe_sanguin" name="groupe_sanguin" class="form-select">
                        <option value="">Inconnu</option>
                        @foreach(['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'] as $groupe)
                            <option @selected(old('groupe_sanguin', $patient->groupe_sanguin) === $groupe)>{{ $groupe }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-7">
                    <label for="allergies" class="form-label small">Allergies (séparées par des virgules)</label>
                    <input type="text" id="allergies" name="allergies" class="form-control" value="{{ old('allergies', $patient->allergies) }}" placeholder="Pénicilline, aspirine">
                </div>
                <div class="col-md-2 d-flex align-items-end"><button class="btn btn-primary w-100">Enregistrer</button></div>
            </form>
        @endcan
    </div>
</div>

@if($acces->isNotEmpty())
    <details class="card shadow-sm mb-4">
        <summary class="card-body fw-bold">Qui a consulté mon dossier</summary>
        <div class="card-body pt-0 small">
            @foreach($acces as $trace)
                <div class="border-top py-1">{{ $trace->created_at->format('d/m/Y à H:i') }} · {{ $trace->auteur->prenom }} {{ $trace->auteur->nom }}@if($trace->auteur->clinique) ({{ $trace->auteur->clinique->nom }})@endif · {{ $trace->action }}</div>
            @endforeach
        </div>
    </details>
@endif

<h2 class="h6 fw-bold">Historique des consultations</h2>
@forelse($consultations as $consultation)
    <div class="card shadow-sm mb-3">
        <div class="card-body">
            <div class="d-flex flex-wrap justify-content-between gap-2 mb-2">
                <strong>{{ $consultation->date_consultation->format('d/m/Y') }} · {{ $consultation->rendezVous->medecin->prenom }} {{ $consultation->rendezVous->medecin->nom }}</strong>
                <span class="text-muted small">{{ $consultation->rendezVous->clinique->nom }}</span>
            </div>
            <div><strong>Diagnostic :</strong> {{ $consultation->diagnostic }}</div>
            <div class="text-muted small">Tension : {{ $consultation->tension ?? '—' }} · Poids : {{ $consultation->poids ? $consultation->poids . ' kg' : '—' }}</div>
            @if($consultation->observations && auth()->user()->role === 'medecin')
                <div class="small mt-1"><strong>Observations :</strong> {{ $consultation->observations }}</div>
            @endif
            @php($corrections = \App\Models\Correction::with('auteur')->where('type', 'consultation')->where('sujet_id', $consultation->id)->latest('id')->get())
            @if($corrections->isNotEmpty())
                <div class="small text-muted mt-1">Corrigée le {{ $corrections->first()->created_at->format('d/m/Y à H:i') }} par {{ $corrections->first()->auteur->prenom }} {{ $corrections->first()->auteur->nom }} : {{ $corrections->first()->motif }}</div>
            @endif
            @can('corriger', $consultation)
                <a href="{{ route('consultation.edit', $consultation) }}" class="btn btn-outline-secondary btn-sm mt-2">Corriger</a>
            @endcan
            @if($consultation->ordonnance)
                <div class="mt-2">{!! nl2br(e($consultation->ordonnance->contenu_medicaments)) !!}</div>
                @can('telecharger', $consultation->ordonnance)
                    <a href="{{ route('ordonnance.pdf', $consultation->ordonnance) }}" class="btn btn-outline-primary btn-sm mt-2">Ordonnance PDF</a>
                @endcan
            @endif
        </div>
    </div>
@empty
    <p class="text-muted">Aucune consultation.</p>
@endforelse
@endsection
