<?php

namespace App\Http\Controllers;

use App\Rules\Nom;
use App\Rules\Telephone;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class UrgenceController extends Controller
{
    public function edit()
    {
        $patient = $this->patient();
        $url = $patient->urgence_jeton ? route('urgence.voir', $patient->urgence_jeton) : null;
        $qr = $url ? (string) QrCode::format('svg')->size(170)->margin(0)->generate($url) : null;

        return view('urgence.edit', compact('patient', 'url', 'qr'));
    }

    public function activer(Request $request)
    {
        $patient = $this->patient();

        $data = $request->validate([
            'urgence_contact_nom' => ['nullable', 'string', 'max:100', new Nom],
            'urgence_contact_telephone' => ['nullable', 'string', 'max:30', new Telephone],
            'accord' => 'accepted',
        ]);
        unset($data['accord']);

        $patient->update([...$data, 'urgence_jeton' => $patient->urgence_jeton ?? Str::random(40)]);

        return back()->with('success', 'Carte d’urgence enregistrée.');
    }

    public function desactiver()
    {
        $this->patient()->update(['urgence_jeton' => null]);

        return back()->with('success', 'Carte désactivée : l’ancien QR code ne fonctionne plus.');
    }

    // Page publique ouverte par le QR code
    public function voir(string $jeton)
    {
        $patient = User::where('urgence_jeton', $jeton)->where('actif', true)->firstOrFail();

        return response()->view('urgence.voir', compact('patient'))->header('X-Robots-Tag', 'noindex');
    }

    private function patient(): User
    {
        abort_unless(Auth::user()->role === 'patient', 403);

        return Auth::user();
    }
}
