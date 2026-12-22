# 🏥 ClinicFlow SaaS — Plateforme de Gestion de Cliniques & E-Santé

Application web multi-tenant développée avec **Laravel** et **MySQL** permettant de gérer plusieurs cliniques, la prise de rendez-vous sans conflit horaire, les consultations médicales et les ordonnances sécurisées par QR Code.

## 📐 Architecture & Modélisation UML

Le diagramme de classes complet (avec héritage des profils Utilisateurs et isolation Multi-tenant par clinique) est disponible dans le dossier [`/docs`](docs/).

## 🚀 Stack Technique

- **Backend :** PHP 8+ / Laravel
- **Base de données :** MySQL
- **Frontend :** Blade / Bootstrap 5

## ⚙️ Installation locale

```bash
git clone https://github.com
cd clinicflow-saas
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve
```

## 🔐 Comptes de démonstration (Seeders)

- **Super Admin :** `superadmin@clinicflow.sn` / `password`
- **Médecin (Cardiologue) :** `moussa.ndiaye@clinicflow.sn` / `password`
- **Patient :** `patient@clinicflow.sn` / `password`
