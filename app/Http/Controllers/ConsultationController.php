<?php

namespace App\Http\Controllers;

use App\Models\RendezVous;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ConsultationController extends Controller
{
    public function create(RendezVous $rdv)
    {
        $this->verifierAcces($rdv);

        return view('consultation.create', ['rdv' => $rdv->load('patient')]);
    }

    public function store(Request $request, RendezVous $rdv)
    {
        $this->verifierAcces($rdv);

        $data = $request->validate([
            'diagnostic' => 'required|string|max:5000',
            'observations' => 'nullable|string|max:5000',
            'tension' => 'nullable|string|max:20',
            'poids' => 'nullable|numeric|min:0.5|max:500',
            'medicaments' => 'nullable|string|max:5000',
        ]);

        DB::transaction(function () use ($rdv, $data) {
            // Verrou : évite deux clôtures du même rendez-vous (double clic)
            $rdv = RendezVous::lockForUpdate()->findOrFail($rdv->id);
            $this->verifierAcces($rdv);

            $consultation = $rdv->consultation()->create([
                'date_consultation' => now(),
                'diagnostic' => $data['diagnostic'],
                'observations' => $data['observations'] ?? null,
                'tension' => $data['tension'] ?? null,
                'poids' => $data['poids'] ?? null,
            ]);

            if (! empty($data['medicaments'])) {
                $consultation->ordonnance()->create([
                    'date_emission' => now(),
                    'contenu_medicaments' => $data['medicaments'],
                ]);
            }

            $consultation->genererFacture();

            $rdv->update(['statut' => 'termine']);
        });

        return redirect()->route('dashboard')->with('success', 'Consultation enregistrée.');
    }

    private function verifierAcces(RendezVous $rdv): void
    {
        $user = Auth::user();

        abort_unless($user->role === 'medecin' && $rdv->medecin_id == $user->id, 403);
        abort_unless($rdv->statut === 'confirme', 403, "Ce rendez-vous n'est pas confirmé.");
    }
}
