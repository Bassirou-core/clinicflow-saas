<?php

namespace App\Http\Controllers;

use Illuminate\Validation\Rules\Password;
use App\Rules\Nom;
use App\Rules\Telephone;
use App\Models\Specialite;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class EquipeController extends Controller
{
    private const INDISPONIBLE = 'Médecin indisponible';

    public function index()
    {
        $clinique = $this->clinique();
        $membres = $clinique->utilisateurs()->with('specialite')
            ->whereIn('role', ['admin_clinique', 'medecin', 'secretaire'])
            ->orderBy('role')->orderBy('nom')->get();
        $specialites = Specialite::orderBy('libelle')->get();
        // Patients dont le rendez-vous a été annulé par la désactivation d'un médecin
        $aPrevenir = $clinique->rendezVous()->with(['patient', 'medecin'])
            ->where('motif_annulation', self::INDISPONIBLE)
            ->where('date_heure_debut', '>', now())
            ->orderBy('date_heure_debut')->get();

        return view('equipe.index', compact('clinique', 'membres', 'specialites', 'aPrevenir'));
    }

    public function store(Request $request)
    {
        $clinique = $this->clinique();

        if (! $clinique->abonnementValide()) {
            return back()->withErrors(['role' => "Votre essai ou abonnement est terminé : renouvelez-le pour ajouter un membre."]);
        }

        $data = $request->validate([
            'role' => 'required|in:medecin,secretaire',
            'prenom' => ['required', 'string', 'max:100', new Nom],
            'nom' => ['required', 'string', 'max:100', new Nom],
            'email' => 'required|email|max:255|unique:users,email',
            'telephone' => ['nullable', 'string', 'max:30', new Telephone],
            'password' => ['required', 'string', Password::defaults()],
            'specialite_id' => 'required_if:role,medecin|nullable|exists:specialites,id',
            'tarif_consultation' => 'required_if:role,medecin|nullable|integer|min:500|max:1000000',
            'numero_ordre' => 'nullable|string|max:50',
        ]);

        if ($data['role'] === 'secretaire') {
            unset($data['specialite_id'], $data['tarif_consultation'], $data['numero_ordre']);
        }

        User::create([...$data, 'clinique_id' => $clinique->id, 'mot_de_passe_provisoire' => true]);

        return redirect()->route('equipe.index')->with('success', 'Membre ajouté. Transmettez-lui son e-mail et son mot de passe.');
    }

    public function basculer(User $membre)
    {
        // Uniquement les médecins et secrétaires de sa propre clinique
        abort_unless(
            $membre->clinique_id === $this->clinique()->id && in_array($membre->role, ['medecin', 'secretaire']),
            403
        );

        $annules = DB::transaction(function () use ($membre) {
            $membre->update(['actif' => ! $membre->actif]);

            if ($membre->actif || $membre->role !== 'medecin') {
                return 0;
            }

            return $membre->rendezVousMedecin()
                ->whereIn('statut', ['en_attente', 'confirme'])
                ->where('date_heure_debut', '>', now())
                ->update(['statut' => 'annule', 'motif_annulation' => self::INDISPONIBLE]);
        });

        $message = $membre->actif ? 'Compte réactivé.' : 'Compte désactivé.';

        if ($annules) {
            $message .= " Rendez-vous annulés : {$annules}. Prévenez les patients listés ci-dessous.";
        }

        return back()->with('success', $message);
    }

    private function clinique()
    {
        abort_unless(Auth::user()->role === 'admin_clinique' && Auth::user()->clinique, 403);

        return Auth::user()->clinique;
    }
}
