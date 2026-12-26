@extends('layouts.app')

@section('content')
<h1 class="h4 fw-bold mb-1">Statistiques</h1>
<p class="text-muted">Depuis le {{ $debut->format('d/m/Y') }}</p>

<div class="row g-3 mb-4">
    @foreach($chiffres as $libelle => $valeur)
        <div class="col-6 col-md-3"><div class="card shadow-sm h-100"><div class="card-body"><div class="text-muted small">{{ $libelle }}</div><div class="fs-3 fw-bold text-primary">{{ $valeur }}</div></div></div></div>
    @endforeach
</div>

<div class="row g-3 mb-4">
    <div class="col-lg-6">
        <div class="card shadow-sm h-100"><div class="card-body">
            <h2 class="h6 fw-bold mb-3">Encaissé par mois de consultation</h2>
            @foreach($mois as $nom => $montant)
                <div class="small mb-3">
                    <div class="d-flex justify-content-between"><span>{{ $nom }}</span><strong>{{ number_format($montant, 0, ',', ' ') }} FCFA</strong></div>
                    <div class="cf-barre"><div style="width: {{ round($montant / max(1, $mois->max()) * 100) }}%; background: var(--cf-bleu)"></div></div>
                </div>
            @endforeach
        </div></div>
    </div>
    <div class="col-lg-6">
        <div class="card shadow-sm h-100"><div class="card-body">
            <h2 class="h6 fw-bold mb-3">Heures les plus demandées</h2>
            @forelse($heures as $heure => $total)
                <div class="small mb-2">{{ $heure }} h · {{ $total }}
                    <div class="cf-barre"><div style="width: {{ round($total / max(1, $heures->max()) * 100) }}%; background: var(--cf-bleu)"></div></div>
                </div>
            @empty
                <p class="text-muted small">Pas encore de données.</p>
            @endforelse
        </div></div>
    </div>
</div>

<div class="card shadow-sm"><div class="table-responsive">
    <table class="table align-middle mb-0">
        <thead><tr><th>Médecin</th><th class="text-end">Consultations</th><th class="text-end">Encaissé</th></tr></thead>
        <tbody>
            @forelse($medecins as $medecin)
                <tr><td>{{ $medecin['nom'] }}</td><td class="text-end">{{ $medecin['consultations'] }}</td><td class="text-end text-nowrap">{{ number_format($medecin['encaisse'], 0, ',', ' ') }} FCFA</td></tr>
            @empty
                <tr><td colspan="3" class="text-center text-muted py-4">Pas encore de données.</td></tr>
            @endforelse
        </tbody>
    </table>
</div></div>
@endsection
