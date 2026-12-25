@extends('layouts.app')

@section('content')
<h4 class="fw-bold mb-3">Mon équipe</h4>

<div class="card shadow-sm border-0 mb-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th>Nom</th><th>Rôle</th><th>E-mail</th><th>État</th><th class="text-end">Action</th></tr></thead>
            <tbody>
                @foreach($membres as $membre)
                    <tr>
                        <td>{{ $membre->prenom }} {{ $membre->nom }}</td>
                        <td>
                            {{ ['admin_clinique' => 'Admin', 'medecin' => 'Médecin', 'secretaire' => 'Secrétaire'][$membre->role] }}
                            @if($membre->specialite) · {{ $membre->specialite->libelle }} @endif
                        </td>
                        <td>{{ $membre->email }}</td>
                        <td><span class="badge {{ $membre->actif ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $membre->actif ? 'Actif' : 'Désactivé' }}</span></td>
                        <td class="text-end">
                            @if($membre->role !== 'admin_clinique')
                                <form method="POST" action="{{ route('equipe.basculer', $membre) }}" class="m-0"
                                      @if($membre->actif) onsubmit="return confirm('Désactiver ce compte ?')" @endif>
                                    @csrf @method('PATCH')
                                    <button class="btn btn-sm {{ $membre->actif ? 'btn-outline-danger' : 'btn-outline-success' }}">{{ $membre->actif ? 'Désactiver' : 'Réactiver' }}</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<form method="POST" action="{{ route('equipe.store') }}" class="card shadow-sm border-0">
    @csrf
    <div class="card-body row g-3">
        <h6 class="fw-bold mb-0">Ajouter un membre</h6>
        <div class="col-md-4">
            <label class="form-label" for="role">Rôle</label>
            <select class="form-select" id="role" name="role">
                <option value="medecin" @selected(old('role') === 'medecin')>Médecin</option>
                <option value="secretaire" @selected(old('role') === 'secretaire')>Secrétaire</option>
            </select>
        </div>
        <div class="col-md-4"><label class="form-label" for="prenom">Prénom</label><input class="form-control" id="prenom" name="prenom" value="{{ old('prenom') }}" required></div>
        <div class="col-md-4"><label class="form-label" for="nom">Nom</label><input class="form-control" id="nom" name="nom" value="{{ old('nom') }}" required></div>
        <div class="col-md-4"><label class="form-label" for="email">E-mail</label><input class="form-control" type="email" id="email" name="email" value="{{ old('email') }}" required></div>
        <div class="col-md-4"><label class="form-label" for="telephone">Téléphone</label><input class="form-control" id="telephone" name="telephone" value="{{ old('telephone') }}"></div>
        <div class="col-md-4"><label class="form-label" for="password">Mot de passe provisoire</label><input class="form-control" type="password" id="password" name="password" required minlength="8" autocomplete="new-password"></div>

        <div class="col-md-4 champ-medecin">
            <label class="form-label" for="specialite_id">Spécialité</label>
            <select class="form-select" id="specialite_id" name="specialite_id">
                @foreach($specialites as $specialite)
                    <option value="{{ $specialite->id }}" @selected(old('specialite_id') == $specialite->id)>{{ $specialite->libelle }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4 champ-medecin"><label class="form-label" for="tarif_consultation">Tarif de consultation (FCFA)</label><input class="form-control" type="number" min="0" id="tarif_consultation" name="tarif_consultation" value="{{ old('tarif_consultation') }}"></div>
        <div class="col-md-4 champ-medecin"><label class="form-label" for="numero_ordre">Numéro d'ordre</label><input class="form-control" id="numero_ordre" name="numero_ordre" value="{{ old('numero_ordre') }}"></div>

        <div class="col-12"><button class="btn btn-primary">Ajouter</button></div>
    </div>
</form>

<script>
    const role = document.getElementById('role');
    const afficher = () => document.querySelectorAll('.champ-medecin').forEach(c => c.hidden = role.value !== 'medecin');
    role.addEventListener('change', afficher);
    afficher();
</script>
@endsection
