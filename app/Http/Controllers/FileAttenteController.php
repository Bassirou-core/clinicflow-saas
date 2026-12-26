<?php

namespace App\Http\Controllers;

use App\Models\Clinique;
use App\Models\RendezVous;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;

class FileAttenteController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        abort_unless(in_array($user->role, ['medecin', 'secretaire', 'admin_clinique']) && $user->clinique, 403);

        if (! $user->clinique->jeton_salle) {
            $user->clinique->update(['jeton_salle' => Str::random(40)]);
        }

        $file = RendezVous::enAttenteAujourdhui($user->clinique_id)
            ->with(['patient', 'medecin'])
            ->when($user->role === 'medecin', fn ($q) => $q->where('medecin_id', $user->id))
            ->get();

        return view('file.index', ['file' => $file, 'jeton' => $user->clinique->jeton_salle]);
    }

    public function arriver(RendezVous $rdv)
    {
        Gate::authorize('accueillir', $rdv);

        DB::transaction(function () use ($rdv) {
            // Verrou sur la clinique : deux arrivées ne reçoivent pas le même numéro
            Clinique::whereKey($rdv->clinique_id)->lockForUpdate()->first();

            $dernier = RendezVous::where('clinique_id', $rdv->clinique_id)->whereDate('arrive_le', today())->max('numero_ticket');
            $rdv->update(['arrive_le' => now(), 'numero_ticket' => $dernier + 1]);
        });

        return back()->with('success', "Patient ajouté à la file : numéro {$rdv->numero_ticket}.");
    }

    public function appeler(RendezVous $rdv)
    {
        Gate::authorize('appeler', $rdv);
        $rdv->update(['appele_le' => now()]);

        return back()->with('success', "Numéro {$rdv->numero_ticket} appelé.");
    }

    // Écran public de la salle d'attente : des numéros, jamais de noms
    public function salle(string $jeton)
    {
        $clinique = Clinique::where('jeton_salle', $jeton)->firstOrFail();
        $file = RendezVous::enAttenteAujourdhui($clinique->id)->with('medecin')->get();

        return view('file.salle', [
            'clinique' => $clinique,
            'appeles' => $file->whereNotNull('appele_le')->sortByDesc('appele_le'),
            'attente' => $file->whereNull('appele_le'),
        ]);
    }
}
