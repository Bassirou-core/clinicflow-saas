<?php

namespace App\Support;

use Illuminate\Support\Str;

// Aide à la prescription : compare les médicaments saisis aux allergies du patient.
// Elle ne remplace pas la vérification du médecin : la liste des familles est limitée.
class Allergies
{
    private const FAMILLES = [
        'penicilline' => ['penicilline', 'amoxicilline', 'ampicilline', 'cloxacilline', 'oxacilline', 'augmentin', 'clamoxyl', 'extencilline'],
        'aspirine' => ['aspirine', 'acetylsalicylique', 'aspegic', 'kardegic'],
    ];

    /** @return string[] allergies du patient retrouvées dans la prescription */
    public static function detecter(?string $allergies, ?string $medicaments): array
    {
        $texte = self::normaliser((string) $medicaments);
        $trouvees = [];

        foreach (preg_split('/[,;\n]+/', (string) $allergies) as $allergie) {
            $cle = self::normaliser($allergie);

            if (strlen($cle) < 3) {
                continue;
            }

            $termes = [$cle];
            foreach (self::FAMILLES as $famille) {
                if (array_filter($famille, fn ($membre) => str_contains($cle, $membre))) {
                    $termes = array_merge($termes, $famille);
                }
            }

            foreach ($termes as $terme) {
                if (str_contains($texte, $terme)) {
                    $trouvees[] = trim($allergie);
                    break;
                }
            }
        }

        return $trouvees;
    }

    private static function normaliser(string $texte): string
    {
        return trim(Str::lower(Str::ascii($texte)));
    }
}
