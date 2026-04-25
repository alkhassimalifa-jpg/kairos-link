# ⚡ Kairos Link

**Connecter les étudiants aux opportunités professionnelles**

Module intégré à l'ERP Kairos qui met en relation les compétences des étudiants avec les offres de stage et d'emploi publiées par l'administration.

---

## 🪟 Installation sur Windows (VS Code)

### Prérequis

| Outil | Lien | Notes |
|-------|------|-------|
| **PHP 8.1+** | https://windows.php.net/download | Choisir "VS16 x64 Thread Safe" |
| **Composer** | https://getcomposer.org/Composer-Setup.exe | Installateur Windows |

**Activer les extensions PHP** (ouvrir `C:\php\php.ini`) :
```ini
extension=pdo_sqlite
extension=sqlite3
extension=mbstring
extension=openssl
extension=fileinfo
extension=curl
extension=zip
```

### Installation en 2 étapes

**Étape 1** — Extraire le ZIP dans un dossier, ouvrir ce dossier dans VS Code.

**Étape 2** — Ouvrir le terminal VS Code (`Ctrl+`` ` ``) et exécuter :

```bat
setup.bat
```

> Le script installe tout automatiquement et vous demande si vous souhaitez lancer le serveur.

### Ou manuellement étape par étape

```bat
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve
```

Ouvrir → **http://localhost:8000**

---

## 🔑 Comptes de démonstration

| Rôle | Email | Mot de passe |
|------|-------|-------------|
| Administrateur | `admin@kairos.com` | `password` |
| Étudiant | `amina@etudiant.com` | `password` |
| Étudiant | `sara@etudiant.com` | `password` |
| Étudiant | `karim@etudiant.com` | `password` |

---

## 📁 Structure du projet

```
kairos-link/
├── app/
│   ├── Console/Kernel.php
│   ├── Exceptions/Handler.php
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AuthController.php
│   │   │   ├── AdminController.php
│   │   │   ├── StudentController.php
│   │   │   ├── OfferController.php
│   │   │   └── ApplicationController.php
│   │   ├── Kernel.php
│   │   └── Middleware/
│   │       ├── AdminMiddleware.php
│   │       └── StudentMiddleware.php
│   ├── Models/
│   │   ├── User.php
│   │   ├── StudentProfile.php
│   │   ├── Offer.php
│   │   └── Application.php
│   └── Providers/
├── bootstrap/app.php
├── config/
│   ├── app.php, auth.php, cache.php
│   ├── database.php, filesystems.php
│   ├── logging.php, mail.php
│   ├── queue.php, session.php
├── database/
│   ├── migrations/
│   │   └── 2024_01_01_000001_create_kairos_tables.php
│   ├── seeders/DatabaseSeeder.php
│   └── kairos_link.sqlite
├── public/index.php
├── resources/views/
│   ├── layouts/app.blade.php
│   ├── landing.blade.php
│   ├── auth/login.blade.php
│   ├── auth/register.blade.php
│   ├── admin/
│   │   ├── dashboard.blade.php
│   │   ├── students.blade.php
│   │   ├── student-detail.blade.php
│   │   ├── applications.blade.php
│   │   ├── analytics.blade.php
│   │   └── offers/ (index, create, edit, show, _form)
│   └── student/
│       ├── dashboard.blade.php
│       ├── offers.blade.php
│       ├── offer-detail.blade.php
│       ├── profile.blade.php
│       └── applications.blade.php
├── routes/web.php
├── artisan
├── composer.json
├── .env.example
├── setup.bat          ← Script Windows
└── README.md
```

---

## ✨ Fonctionnalités

### 👨‍💼 Espace Administrateur
- Tableau de bord avec stats globales
- CRUD complet des offres (stage, emploi, alternance, freelance)
- Ciblage des offres par filière et niveau
- Liste et détail de tous les profils étudiants
- Gestion des candidatures (changement de statut)
- Analytiques (répartition par filière, type, statut)

### 🎓 Espace Étudiant
- Profil enrichi avec score d'attractivité (0-100%)
- Offres recommandées et triées par score de matching
- Recherche et filtrage des offres
- Candidature en 1 clic + lettre de motivation
- Suivi des candidatures avec timeline visuelle

### 🧠 Algorithme de Matching
- **60%** — Compétences communes
- **25%** — Filière correspondante
- **15%** — Niveau d'étude correspondant

---

## 🛠️ Commandes utiles

```bat
php artisan serve                     # Lancer le serveur
php artisan migrate:fresh --seed      # Réinitialiser la BDD
php artisan cache:clear               # Vider le cache
php artisan config:clear              # Vider la config
php artisan route:list                # Lister les routes
```

---

## 🎨 Stack technique

| Couche | Technologie |
|--------|-------------|
| Backend | Laravel 10 (PHP 8.1+) |
| Base de données | SQLite (zéro configuration) |
| Frontend | Blade + CSS natif |
| Typographies | Syne + DM Sans (Google Fonts) |
| Icônes | Font Awesome 6 |
