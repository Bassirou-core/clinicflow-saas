<?php

return [
    'required' => 'Le champ :attribute est obligatoire.',
    'string' => 'Le champ :attribute doit être un texte.',
    'email' => "Le champ :attribute doit être une adresse e-mail valide.",
    'date' => 'Le champ :attribute doit être une date valide.',
    'after' => 'Le champ :attribute doit être dans le futur.',
    'numeric' => 'Le champ :attribute doit être un nombre.',
    'in' => 'La valeur choisie pour :attribute est invalide.',
    'exists' => 'La valeur choisie pour :attribute est invalide.',
    'accepted' => 'Vous devez cocher la case :attribute.',
    'max' => [
        'string' => 'Le champ :attribute ne doit pas dépasser :max caractères.',
        'numeric' => 'Le champ :attribute ne doit pas dépasser :max.',
    ],
    'min' => [
        'numeric' => 'Le champ :attribute doit être au moins égal à :min.',
    ],
    'attributes' => [
        'email' => 'adresse e-mail',
        'password' => 'mot de passe',
        'medecin_id' => 'médecin',
        'date_heure_debut' => 'date et heure',
        'medicaments' => 'médicaments',
        'mode_paiement' => 'mode de paiement',
        'groupe_sanguin' => 'groupe sanguin',
    ],
];
