<?php

namespace App\Http\Controllers;

use App\Models\Ordonnance;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;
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

        abort_unless(in_array(Auth::id(), [$rdv->patient_id, $rdv->medecin_id]), 403);

        $url = route('ordonnance.verifier', $ordonnance->code_verification);
        $qr = base64_encode((string) QrCode::format('svg')->size(130)->margin(0)->generate($url));

        return Pdf::loadView('ordonnance.pdf', compact('ordonnance', 'rdv', 'qr', 'url'))
            ->download("ordonnance-{$ordonnance->id}.pdf");
    }

    // Page publique ouverte par le QR code
    public function verifier(string $code)
    {
        $ordonnance = Ordonnance::with(self::RELATIONS)->where('code_verification', $code)->first();

        return response()->view('ordonnance.verifier', compact('ordonnance'), $ordonnance ? 200 : 404);
    }
}
