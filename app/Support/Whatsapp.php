<?php

namespace App\Support;

class Whatsapp
{
    // Numéro au format international sans « + », ou null s'il est inutilisable
    public static function numero(?string $telephone): ?string
    {
        $telephone = trim((string) $telephone);
        $international = str_starts_with($telephone, '+') || str_starts_with($telephone, '00');
        $chiffres = preg_replace('/\D/', '', $telephone);

        if (str_starts_with($telephone, '00')) {
            $chiffres = substr($chiffres, 2);
        }

        if (! $international) {
            // Mobile sénégalais : 9 chiffres commençant par 7
            if (preg_match('/^7\d{8}$/', $chiffres)) {
                return '221' . $chiffres;
            }

            return preg_match('/^2217\d{8}$/', $chiffres) ? $chiffres : null;
        }

        return preg_match('/^\d{8,15}$/', $chiffres) ? $chiffres : null;
    }
}
