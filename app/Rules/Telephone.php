<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

// Fixe ou mobile : chiffres, espaces et « + » initial, de 9 à 15 chiffres
class Telephone implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $texte = is_string($value) ? $value : '';
        $chiffres = preg_replace('/\D/', '', $texte);

        if (! preg_match('/^\+?[0-9 .()-]+$/', $texte) || strlen($chiffres) < 9 || strlen($chiffres) > 15) {
            $fail('Le numéro de téléphone est invalide. Exemple : 33 820 10 10.');
        }
    }
}
