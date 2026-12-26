<?php

namespace Database\Seeders;

use App\Models\Clinique;
use App\Models\RendezVous;
use App\Models\User;
use Illuminate\Database\Seeder;

// Données fictives pour la présentation. S'ajoute à DatabaseSeeder, sans rien effacer.
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        // Ces comptes ont un mot de passe connu : jamais en ligne
        if (app()->isProduction()) {
            $this->command?->error('Données de démonstration refusées en production.');

            return;
        }

        if (User::where('email', 'secretaire.almadies@clinicflow.sn')->exists()) {
            $this->command?->warn('Les données de démonstration existent déjà.');

            return;
        }

        $cliniques = [
            'almadies' => [
                'email' => 'contact@clinique-almadies.sn',
                'medecin' => 'moussa.ndiaye@clinicflow.sn',
                'personnel' => [['secretaire', 'Awa', 'Diop'], ['admin_clinique', 'Ibrahima', 'Ba']],
                'patients' => [['Cheikh', 'Gueye'], ['Mariama', 'Sy'], ['Ousmane', 'Faye']],
            ],
            'plateau' => [
                'email' => 'contact@cm-plateau.sn',
                'medecin' => 'fatou.sow@clinicflow.sn',
                'personnel' => [['secretaire', 'Khady', 'Sarr'], ['admin_clinique', 'Modou', 'Mbaye']],
                'patients' => [['Adama', 'Cissé'], ['Ndeye', 'Thiam'], ['Pape', 'Diouf']],
            ],
        ];

        foreach ($cliniques as $code => $donnees) {
            $clinique = Clinique::where('email', $donnees['email'])->firstOrFail();
            $medecin = User::where('email', $donnees['medecin'])->firstOrFail();

            foreach ($donnees['personnel'] as [$role, $prenom, $nom]) {
                $prefixe = $role === 'admin_clinique' ? 'admin' : $role;
                $this->compte($clinique, $role, $prenom, $nom, "$prefixe.$code@clinicflow.sn");
            }

            $patients = [];
            foreach ($donnees['patients'] as $i => [$prenom, $nom]) {
                $patients[] = $this->compte($clinique, 'patient', $prenom, $nom, "patient$i.$code@clinicflow.sn");
            }

            // Deux consultations terminées : une facture payée, une à payer
            $this->consultation($medecin, $patients[0], -3, 'Syndrome grippal', 'wave');
            $this->consultation($medecin, $patients[1], -1, 'Douleurs abdominales', null);

            // Un rendez-vous confirmé et un en attente
            $this->rendezVous($medecin, $patients[2], 1, 'Contrôle annuel', 'confirme');
            $this->rendezVous($medecin, $patients[0], 2, 'Suivi', 'en_attente');
        }
    }

    private function compte(Clinique $clinique, string $role, string $prenom, string $nom, string $email): User
    {
        return User::create([
            'clinique_id' => $clinique->id,
            'role' => $role,
            'prenom' => $prenom,
            'nom' => $nom,
            'email' => $email,
            'password' => 'password',
        ]);
    }

    private function rendezVous(User $medecin, User $patient, int $jours, string $motif, string $statut): RendezVous
    {
        $debut = now()->addDays($jours)->setTime(10, 0);

        return RendezVous::create([
            'clinique_id' => $medecin->clinique_id,
            'patient_id' => $patient->id,
            'medecin_id' => $medecin->id,
            'date_heure_debut' => $debut,
            'date_heure_fin' => $debut->copy()->addMinutes(30),
            'motif' => $motif,
            'statut' => $statut,
        ]);
    }

    private function consultation(User $medecin, User $patient, int $jours, string $diagnostic, ?string $mode): void
    {
        $rdv = $this->rendezVous($medecin, $patient, $jours, 'Consultation', 'termine');

        $consultation = $rdv->consultation()->create([
            'date_consultation' => $rdv->date_heure_debut,
            'diagnostic' => $diagnostic,
            'tension' => '12/8',
            'poids' => 70,
        ]);

        $consultation->ordonnance()->create([
            'date_emission' => $rdv->date_heure_debut,
            'contenu_medicaments' => 'Paracétamol 500 mg : 1 comprimé 3 fois par jour pendant 3 jours',
        ]);

        $facture = $consultation->genererFacture();

        if ($mode) {
            $facture->update(['mode_paiement' => $mode, 'statut_paiement' => 'payee']);
        }
    }
}
