# 🏥 ClinicFlow SaaS — Gestion de cliniques au Sénégal

Application web multi-tenant : plusieurs cliniques partagent la plateforme, chacune ne voit que ses propres données.

## Fonctionnalités

**Cliniques**
- Inscription d'une clinique avec 14 jours d'essai, puis abonnement de 25 000 FCFA par mois (paiement déclaré, vérifié par le super admin)
- Gestion de l'équipe (médecins et secrétaires)
- Horaires d'ouverture, agenda et statistiques

**Rendez-vous**
- Inscription des patients en ligne
- Réservation de créneaux libres de 30 minutes, jusqu'à 90 jours à l'avance (3 rendez-vous à venir au maximum par patient)
- File d'attente avec tickets et écran de salle d'attente (des numéros, jamais de noms)
- Rappel WhatsApp envoyé à la main (lien wa.me)

**Suivi médical**
- Consultation : diagnostic, tension, poids, médicaments prescrits
- Correction d'une consultation par son médecin, avec motif et trace
- Ordonnance PDF avec QR code de vérification, que la pharmacie peut marquer comme servie
- Carnet de santé : allergies, groupe sanguin, historique
- Alerte à la prescription pour les allergies (aide limitée, elle ne remplace pas le médecin)
- Carte d'urgence avec QR code, activée par le patient

**Facturation**
- Facture en FCFA créée à la clôture de la consultation
- Encaissement : espèces, Wave, Orange Money, carte (le mode est enregistré, aucun paiement en ligne n'est déclenché)
- Annulation d'un encaissement par l'administrateur de la clinique

## Rôles

| Rôle | Ce qu'il peut faire |
|---|---|
| Super admin | Voir les cliniques, vérifier les paiements d'abonnement, sans données de patient |
| Admin de clinique | Équipe, horaires, abonnement, statistiques, agenda, file d'attente, encaissements |
| Secrétaire | Confirmer ou annuler les rendez-vous, agenda, file d'attente, encaisser |
| Médecin | Confirmer, consulter, tenir le carnet de ses patients, encaisser |
| Patient | Réserver, annuler, voir son carnet et ses factures, télécharger ses ordonnances, gérer sa carte d'urgence |

## Sécurité

- Règles d'accès centralisées dans `app/Policies`
- Connexion limitée après plusieurs essais ratés, comptes désactivés refusés
- Mot de passe d'au moins 8 caractères avec lettres et chiffres, mot de passe provisoire à changer
- Le patient voit qui a ouvert son dossier
- La page publique de vérification affiche les initiales du patient et les médicaments, jamais le diagnostic

## Limites connues

- Les adresses e-mail ne sont pas vérifiées, pas de double authentification
- Les diagnostics ne sont pas chiffrés dans la base
- Sans serveur SMTP, les e-mails sont écrits dans `storage/logs/laravel.log`
- Les horaires sont les mêmes pour tous les médecins d'une clinique (ni pause ni jours fériés)

## Avant une mise en ligne

- `APP_ENV=production`, `APP_DEBUG=false`, HTTPS
- Un serveur SMTP pour les e-mails et des sauvegardes de la base
- Aucun compte de démonstration
- Autorisation de la CDP (loi sénégalaise 2008-12) avant d'enregistrer de vrais patients

## Technologies

PHP 8.2+, Laravel 12, MySQL, Blade, Bootstrap 5, DomPDF, Simple QrCode

## Installation

Prérequis : PHP avec l'extension `gd`, Composer, MySQL (XAMPP par exemple).

```bash
git clone https://github.com/Bassirou-core/clinicflow-saas.git
cd clinicflow-saas
composer install
cp .env.example .env
php artisan key:generate
```

Créez la base `clinicflow_saas`, puis dans `.env` :

```ini
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=clinicflow_saas
DB_USERNAME=root
DB_PASSWORD=
```

```bash
php artisan migrate --seed
php artisan db:seed --class=DemoSeeder
php artisan serve
```

## Comptes de démonstration

Mot de passe : `password` (données fictives, à ne pas utiliser en production).

| Rôle | E-mail |
|---|---|
| Super admin | superadmin@clinicflow.sn |
| Médecin | moussa.ndiaye@clinicflow.sn |
| Secrétaire | secretaire.almadies@clinicflow.sn |
| Admin de clinique | admin.almadies@clinicflow.sn |
| Patient | patient@clinicflow.sn |

## Tests

```bash
php artisan config:clear
php artisan test
```

Les tests utilisent une base SQLite temporaire (extension `pdo_sqlite`).

## Modélisation

Le diagramme de classes est dans [`docs/`](docs/).
