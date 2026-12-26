<?php

namespace App\Support;

use Illuminate\Support\Str;

class Recherche
{
    // Vrai si chaque mot cherché se trouve dans le texte, sans tenir compte des accents ni des majuscules
    public static function correspond(string $texte, ?string $recherche): bool
    {
        $texte = Str::lower(Str::ascii($texte));

        foreach (preg_split('/\s+/', Str::lower(Str::ascii((string) $recherche)), -1, PREG_SPLIT_NO_EMPTY) as $mot) {
            if (! str_contains($texte, $mot)) {
                return false;
            }
        }

        return true;
    }
}
