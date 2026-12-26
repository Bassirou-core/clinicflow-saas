<?php

namespace App\Http\Controllers;

use App\Models\AccesCarnet;
use App\Models\RendezVous;
use App\Support\Allergies;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class ConsultationController extends Controller
{
    public function create(RendezVous $rdv)
    {
        Gate::authorize('consulter', $rdv);
        AccesCarnet::noter($rdv->patient_id, 'Consultation ouverte');

        return view('consultation.create', ['rdv' => $rdv->load('patient')]);
    }

    public function store(Request $request, RendezVous $rdv)
    {
        Gate::authorize('consulter', $rdv);

        $data = $request->validate([
            'diagnostic' => 'required|string|max:5000',
            'observations' => 'nullable|string|max:5000',
            'tension' => ['nullable', 'string', 'regex:/^\d{1,3}([.,]\d)?\s*\/\s*\d{1,3}([.,]\d)?$/'],
            'poids' => 'nullable|numeric|min:0.5|max:500',
            'medicaments' => 'nullable|string|max:5000',
        ]);

        $alertes = Allergies::detecter($rdv->patient->allergies, $data['medicaments'] ?? null);

        if ($alertes && ! $request->boolean('confirmer_allergie')) {
            return back()->withInput()->withErrors([
                'medicaments' => 'ALERTE ALLERGIE : la prescription semble contenir un produit lié à « ' . implode(', ', $alertes) . ' ». Modifiez-la, ou cochez la confirmation.',
            ])->with('alerte_allergie', true);
        }

        if ($alertes) {
            AccesCarnet::noter($rdv->patient_id, 'Alerte allergie ignorée');
        }

        DB::transaction(function () use ($rdv, $data) {
            // Verrou : évite deux clôtures du même rendez-vous (double clic)
            $rdv = RendezVous::lockForUpdate()->findOrFail($rdv->id);
            Gate::authorize('consulter', $rdv);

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
}
