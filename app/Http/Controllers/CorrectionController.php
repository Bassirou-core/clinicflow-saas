<?php

namespace App\Http\Controllers;

use App\Models\AccesCarnet;
use App\Models\Consultation;
use App\Models\Correction;
use App\Models\Facture;
use App\Support\Allergies;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;

class CorrectionController extends Controller
{
    public function edit(Consultation $consultation)
    {
        Gate::authorize('corriger', $consultation);
        $consultation->load('rendezVous.patient', 'ordonnance');
        AccesCarnet::noter($consultation->rendezVous->patient_id, 'Correction ouverte');

        return view('consultation.edit', compact('consultation'));
    }

    public function update(Request $request, Consultation $consultation)
    {
        Gate::authorize('corriger', $consultation);
        $patient = $consultation->rendezVous->patient;

        $data = $request->validate([
            'diagnostic' => 'required|string|max:5000',
            'observations' => 'nullable|string|max:5000',
            'tension' => ['nullable', 'string', 'regex:/^\d{1,3}([.,]\d)?\s*\/\s*\d{1,3}([.,]\d)?$/'],
            'poids' => 'nullable|numeric|min:0.5|max:500',
            'medicaments' => 'nullable|string|max:5000',
            'motif' => 'required|string|max:255',
        ]);

        $alertes = Allergies::detecter($patient->allergies, $data['medicaments'] ?? null);

        if ($alertes && ! $request->boolean('confirmer_allergie')) {
            return back()->withInput()->withErrors([
                'medicaments' => 'ALERTE ALLERGIE : la prescription semble contenir un produit lié à « ' . implode(', ', $alertes) . ' ». Modifiez-la, ou cochez la confirmation.',
            ])->with('alerte_allergie', true);
        }

        if ($alertes) {
            AccesCarnet::noter($patient->id, 'Alerte allergie ignorée');
        }

        DB::transaction(function () use ($consultation, $data) {
            $consultation = Consultation::lockForUpdate()->findOrFail($consultation->id);
            $ordonnance = $consultation->ordonnance;
            $anciens = trim((string) $ordonnance?->contenu_medicaments);
            $nouveaux = trim((string) ($data['medicaments'] ?? ''));
            $change = str_replace("\r", '', $anciens) !== str_replace("\r", '', $nouveaux);

            Correction::create([
                'type' => 'consultation',
                'sujet_id' => $consultation->id,
                'user_id' => Auth::id(),
                'motif' => $data['motif'],
                'avant' => [
                    ...$consultation->only(['diagnostic', 'observations', 'tension', 'poids']),
                    'medicaments' => $anciens,
                ],
                'ancien_code' => $change ? $ordonnance?->code_verification : null,
            ]);

            $consultation->update([
                'diagnostic' => $data['diagnostic'],
                'observations' => $data['observations'] ?? null,
                'tension' => $data['tension'] ?? null,
                'poids' => $data['poids'] ?? null,
            ]);

            if (! $change) {
                return;
            }

            // Une ordonnance modifiée reçoit un nouveau code : l'ancien papier n'est plus valable
            if ($nouveaux === '') {
                $ordonnance->delete();
            } elseif ($ordonnance) {
                $ordonnance->update([
                    'contenu_medicaments' => $nouveaux,
                    'code_verification' => (string) Str::uuid(),
                    'date_emission' => now(),
                    'servie_le' => null,
                    'servie_par' => null,
                ]);
            } else {
                $consultation->ordonnance()->create(['date_emission' => now(), 'contenu_medicaments' => $nouveaux]);
            }
        });

        return redirect()->route('patient.show', $patient)->with('success', 'Correction enregistrée.');
    }

    public function annulerEncaissement(Request $request, Facture $facture)
    {
        Gate::authorize('annulerEncaissement', $facture);
        $data = $request->validate(['motif' => 'required|string|max:255']);

        DB::transaction(function () use ($facture, $data) {
            $facture = Facture::lockForUpdate()->findOrFail($facture->id);
            abort_unless($facture->statut_paiement === 'payee', 403);

            Correction::create([
                'type' => 'facture',
                'sujet_id' => $facture->id,
                'user_id' => Auth::id(),
                'motif' => $data['motif'],
                'avant' => ['mode_paiement' => $facture->mode_paiement],
            ]);

            $facture->update(['mode_paiement' => null, 'statut_paiement' => 'impayee']);
        });

        return back()->with('success', 'Encaissement annulé. La facture est de nouveau impayée.');
    }
}
