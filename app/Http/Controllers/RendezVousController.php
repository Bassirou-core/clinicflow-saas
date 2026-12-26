<?php

namespace App\Http\Controllers;

use App\Models\Clinique;
use App\Models\RendezVous;
use App\Models\User;
use App\Support\Agenda;
use App\Support\Whatsapp;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class RendezVousController extends Controller
{
    public function create(Request $request)
    {
        Gate::authorize('create', RendezVous::class);

        $request->validate(['jour' => 'nullable|date_format:Y-m-d', 'medecin_id' => 'nullable|integer']);

        $medecins = $this->medecinsDisponibles()->with(['clinique', 'specialite'])->orderBy('nom')->get();
        $medecin = $medecins->firstWhere('id', (int) $request->medecin_id);
        $jour = $request->filled('jour') ? Carbon::parse($request->jour) : null;
        $creneaux = $medecin && $jour ? Agenda::libres($medecin, $jour, Auth::id()) : [];

        return view('rdv.create', compact('medecins', 'medecin', 'jour', 'creneaux'));
    }

    public function store(Request $request)
    {
        Gate::authorize('create', RendezVous::class);

        $data = $request->validate([
            'medecin_id' => 'required|exists:users,id',
            'date_heure_debut' => ['required', 'date', 'after:now', 'before_or_equal:' . Agenda::dernierJour()->toDateTimeString()],
            'motif' => 'required|string|max:255',
        ]);

        $medecin = $this->medecinsDisponibles()->findOrFail($data['medecin_id']);
        $debut = Carbon::parse($data['date_heure_debut']);
        $fin = $debut->copy()->addMinutes(Agenda::DUREE);

        $ouvert = collect(Agenda::creneaux($medecin->clinique, $debut->copy()->startOfDay()))->contains(fn ($c) => $c->equalTo($debut));

        if (! $ouvert) {
            return back()->withErrors(['date_heure_debut' => "Cette heure n'est pas un créneau d'ouverture de la clinique."])->withInput();
        }

        $refus = DB::transaction(function () use ($medecin, $debut, $fin, $data) {
            // Verrou sur le patient : la limite tient même avec deux onglets
            User::whereKey(Auth::id())->lockForUpdate()->first();

            $aVenir = RendezVous::where('patient_id', Auth::id())
                ->whereIn('statut', ['en_attente', 'confirme'])
                ->where('date_heure_debut', '>', now());

            if ((clone $aVenir)->count() >= config('clinicflow.reservation_max_en_cours')) {
                return 'Vous avez déjà ' . config('clinicflow.reservation_max_en_cours') . " rendez-vous à venir. Annulez-en un pour en prendre un autre.";
            }

            if ((clone $aVenir)->where('medecin_id', $medecin->id)->whereDate('date_heure_debut', $debut)->exists()) {
                return 'Vous avez déjà un rendez-vous avec ce médecin ce jour-là.';
            }

            // Verrou sur le médecin : deux réservations simultanées passent l'une après l'autre
            User::whereKey($medecin->id)->lockForUpdate()->first();

            // Deux créneaux se chevauchent si chacun commence avant la fin de l'autre
            $pris = RendezVous::where('statut', '!=', 'annule')
                ->where(fn ($q) => $q->where('medecin_id', $medecin->id)->orWhere('patient_id', Auth::id()))
                ->where('date_heure_debut', '<', $fin)
                ->where('date_heure_fin', '>', $debut)
                ->exists();

            if (! $pris) {
                RendezVous::create([
                    'clinique_id' => $medecin->clinique_id,
                    'patient_id' => Auth::id(),
                    'medecin_id' => $medecin->id,
                    'date_heure_debut' => $debut,
                    'date_heure_fin' => $fin,
                    'motif' => $data['motif'],
                    'statut' => 'en_attente',
                ]);
            }

            return $pris ? "Ce créneau n'est pas libre, pour ce médecin ou pour vous." : null;
        });

        if ($refus) {
            return back()->withErrors(['date_heure_debut' => $refus])->withInput();
        }

        return redirect()->route('dashboard')->with('success', 'Rendez-vous enregistré avec succès !');
    }

    // Ouvre WhatsApp avec le message prêt ; l'envoi reste fait à la main
    public function rappel(RendezVous $rdv)
    {
        Gate::authorize('rappeler', $rdv);

        $numero = Whatsapp::numero($rdv->patient->telephone);

        if (! $numero) {
            return back()->withErrors(['rappel' => "Le numéro du patient est absent ou invalide."]);
        }

        // Le motif n'est pas envoyé : c'est une information médicale
        $message = sprintf(
            "Bonjour %s, rappel de votre rendez-vous à %s le %s à %s avec %s %s. Merci de nous prévenir en cas d'empêchement.",
            $rdv->patient->prenom,
            $rdv->clinique->nom,
            $rdv->date_heure_debut->format('d/m/Y'),
            $rdv->date_heure_debut->format('H:i'),
            $rdv->medecin->prenom,
            $rdv->medecin->nom,
        );

        $rdv->update(['rappel_le' => now()]);

        return redirect()->away("https://wa.me/{$numero}?text=" . rawurlencode($message));
    }

    // Médecins actifs dont la clinique est en essai ou abonnée
    private function medecinsDisponibles()
    {
        return User::where('role', 'medecin')
            ->where('actif', true)
            ->whereIn('clinique_id', Clinique::valide()->select('id'));
    }

    public function updateStatut(Request $request, RendezVous $rdv)
    {
        Gate::authorize($request->input('statut') === 'annule' ? 'annuler' : 'changerStatut', $rdv);

        // « termine » passe uniquement par l'enregistrement d'une consultation
        $data = $request->validate(['statut' => 'required|in:confirme,annule']);

        if ($data['statut'] === 'confirme' && $rdv->date_heure_debut->copy()->endOfDay()->isPast()) {
            return back()->withErrors(['statut' => 'La date de ce rendez-vous est passée : il ne peut plus être confirmé.']);
        }
        if ($data['statut'] === 'annule') {
            $data['motif_annulation'] = $rdv->patient_id == Auth::id() ? 'Annulé par le patient' : 'Annulé par la clinique';
        }

        $rdv->update($data);

        return back()->with('success', 'Statut du rendez-vous mis à jour.');
    }
}
