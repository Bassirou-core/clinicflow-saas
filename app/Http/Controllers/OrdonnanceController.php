<?php

namespace App\Http\Controllers;

use App\Models\AccesCarnet;
use App\Models\Correction;
use App\Models\Ordonnance;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class OrdonnanceController extends Controller
{
    private const RELATIONS = [
        'consultation.rendezVous.patient',
        'consultation.rendezVous.medecin.specialite',
        'consultation.rendezVous.clinique',
    ];

    // Téléchargement : réservé au patient et au médecin du rendez-vous
    public function pdf(Ordonnance $ordonnance)
    {
        $ordonnance->load(self::RELATIONS);
        $rdv = $ordonnance->consultation->rendezVous;

        Gate::authorize('telecharger', $ordonnance);
        AccesCarnet::noter($rdv->patient_id, 'Ordonnance téléchargée');

        $url = route('ordonnance.verifier', $ordonnance->code_verification);
        $qr = base64_encode((string) QrCode::format('svg')->size(130)->margin(0)->generate($url));

        return Pdf::loadView('ordonnance.pdf', compact('ordonnance', 'rdv', 'qr', 'url'))
            ->download("ordonnance-{$ordonnance->id}.pdf");
    }

    // Déclaration de la pharmacie : enregistrée une seule fois
    public function servir(Request $request, string $code)
    {
        $data = $request->validate(['pharmacie' => 'required|string|max:100']);

        Ordonnance::where('code_verification', $code)->whereNull('servie_le')
            ->update(['servie_le' => now(), 'servie_par' => $data['pharmacie']]);

        return redirect()->route('ordonnance.verifier', $code);
    }

    // Page publique ouverte par le QR code
    public function verifier(string $code)
    {
        $ordonnance = Ordonnance::with(self::RELATIONS)->where('code_verification', $code)->first();

        $remplacee = ! $ordonnance && Correction::where('ancien_code', $code)->exists();

        return response()->view('ordonnance.verifier', compact('ordonnance', 'remplacee'), $ordonnance ? 200 : ($remplacee ? 410 : 404));
    }
}
