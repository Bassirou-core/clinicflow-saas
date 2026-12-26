<?php

namespace Database\Seeders;

use App\Models\Clinique;
use App\Models\Specialite;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Ces comptes ont un mot de passe connu : jamais en ligne
        if (app()->isProduction()) {
            $this->command?->error('Données de démonstration refusées en production.');

            return;
        }

        // 1. Création de 2 Cliniques (Multi-tenant)
        $cliniqueDakar = Clinique::create([
            'nom' => 'Clinique Médicale Les Almadies',
            'adresse' => 'Route des Almadies, Dakar',
            'ville' => 'Dakar',
            'telephone' => '+221 33 820 10 10',
            'email' => 'contact@clinique-almadies.sn',
            'statut_abonnement' => 'actif',
        ]);

        $cliniquePlateau = Clinique::create([
            'nom' => 'Centre Médical du Plateau',
            'adresse' => 'Avenue Léopold Sédar Senghor, Dakar',
            'ville' => 'Dakar',
            'telephone' => '+221 33 821 45 45',
            'email' => 'contact@cm-plateau.sn',
            'statut_abonnement' => 'actif',
        ]);

        // 2. Spécialités médicales
        $generaliste = Specialite::create(['libelle' => 'Médecine Générale', 'description' => 'Consultations générales et suivi']);
        $cardio = Specialite::create(['libelle' => 'Cardiologie', 'description' => 'Maladies cardiovasculaires']);
        $pediatrie = Specialite::create(['libelle' => 'Pédiatrie', 'description' => 'Soins des nourrissons et enfants']);

        // 3. Super Admin SaaS
        User::create([
            'nom' => 'Admin',
            'prenom' => 'SaaS',
            'email' => 'superadmin@clinicflow.sn',
            'password' => Hash::make('password'),
            'role' => 'super_admin',
        ]);

        // 4. Médecins
        User::create([
            'clinique_id' => $cliniqueDakar->id,
            'specialite_id' => $cardio->id,
            'nom' => 'Ndiaye',
            'prenom' => 'Dr. Moussa',
            'email' => 'moussa.ndiaye@clinicflow.sn',
            'telephone' => '+221 77 500 11 22',
            'password' => Hash::make('password'),
            'role' => 'medecin',
            'numero_ordre' => 'ONMS-2024-089',
            'tarif_consultation' => 25000,
        ]);

        User::create([
            'clinique_id' => $cliniquePlateau->id,
            'specialite_id' => $pediatrie->id,
            'nom' => 'Sow',
            'prenom' => 'Dr. Fatou',
            'email' => 'fatou.sow@clinicflow.sn',
            'telephone' => '+221 77 600 33 44',
            'password' => Hash::make('password'),
            'role' => 'medecin',
            'numero_ordre' => 'ONMS-2024-112',
            'tarif_consultation' => 20000,
        ]);

        // 5. Patient de test
        User::create([
            'clinique_id' => $cliniqueDakar->id,
            'nom' => 'Fall',
            'prenom' => 'Aminata',
            'email' => 'patient@clinicflow.sn',
            'telephone' => '+221 76 400 55 66',
            'password' => Hash::make('password'),
            'role' => 'patient',
            'date_naissance' => '1998-05-14',
            'sexe' => 'F',
            'groupe_sanguin' => 'O+',
            'adresse' => 'Dalifort, Dakar',
        ]);
    }
}
