@extends('layouts.app')

@section('content')
<h4 class="fw-bold mb-3">Tableau de bord de la plateforme</h4>

<div class="row g-3 mb-4">
    @foreach([
        'Cliniques' => $cliniques->count(),
        'Médecins' => $cliniques->sum('medecins_count'),
        'Patients' => $cliniques->sum('patients_count'),
        'Rendez-vous' => $cliniques->sum('rendez_vous_count'),
    ] as $libelle => $total)
        <div class="col-6 col-md-3">
            <div class="card shadow-sm border-0 text-center">
                <div class="card-body">
                    <div class="fs-2 fw-bold text-primary">{{ $total }}</div>
                    <div class="text-muted">{{ $libelle }}</div>
                </div>
            </div>
        </div>
    @endforeach
</div>

<div class="card shadow-sm border-0">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Clinique</th>
                    <th>Ville</th>
                    <th>Abonnement</th>
                    <th class="text-end">Médecins</th>
                    <th class="text-end">Patients</th>
                    <th class="text-end">Rendez-vous</th>
                </tr>
            </thead>
            <tbody>
                @forelse($cliniques as $clinique)
                    <tr>
                        <td>{{ $clinique->nom }}</td>
                        <td>{{ $clinique->ville }}</td>
                        <td>
                            <span class="badge {{ ['actif' => 'text-bg-success', 'essai' => 'text-bg-info', 'suspendu' => 'text-bg-danger'][$clinique->statut_abonnement] }}">
                                {{ $clinique->statut_abonnement }}
                            </span>
                        </td>
                        <td class="text-end">{{ $clinique->medecins_count }}</td>
                        <td class="text-end">{{ $clinique->patients_count }}</td>
                        <td class="text-end">{{ $clinique->rendez_vous_count }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Aucune clinique.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
