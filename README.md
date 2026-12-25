# 🏥 ClinicFlow SaaS — Gestion de cliniques au Sénégal

Application web multi-tenant : plusieurs cliniques partagent la plateforme, chacune ne voit que ses propres données.

## Fonctionnalités

- Prise de rendez-vous de 30 minutes, sans conflit d'horaire
- Consultation : diagnostic, tension, poids, médicaments prescrits
- Ordonnance PDF avec QR code de vérification
- Facture en FCFA créée à la clôture de la consultation
- Encaissement : espèces, Wave, Orange Money, carte (le mode est enregistré, aucun paiement en ligne n'est déclenché)
- Tableaux de bord selon le rôle
- Carnet de santé du patient : allergies, groupe sanguin, historique
- Alerte à la prescription pour les allergies (aide limitée, elle ne remplace pas le médecin)

## Rôles

| Rôle | Ce qu'il peut faire |
|---|---|
| Super admin | Voir les cliniques et les statistiques, sans données de patient |
| Admin de clinique / Secrétaire | Confirmer ou annuler les rendez-vous, encaisser |
| Médecin | Confirmer, consulter, télécharger ses ordonnances, encaisser |
| Patient | Réserver, télécharger ses ordonnances, voir ses factures |

## Sécurité

- Règles d'accès centralisées dans `app/Policies`
- Connexion bloquée une minute après 5 essais, comptes désactivés refusés
- La page publique de vérification affiche les initiales du patient et les médicaments, jamais le diagnostic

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
