<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

// Un nom de personne : des lettres, espaces, tirets, apostrophes et points
class Nom implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $texte = is_string($value) ? $value : '';
        if (! preg_match("/^\p{L}[\p{L}\p{M} .'’-]*$/u", $texte)) {
            $fail('Un nom ne peut pas contenir de chiffres ni de symboles.');
        }
    }
}
