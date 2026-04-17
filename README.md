#  College Manager

Système de gestion scolaire pour établissements secondaires privés — développé avec **Laravel 12**, **Blade**, **Livewire** et **Tailwind CSS**.

---

##  Prérequis

- PHP >= 8.2
- Composer
- MySQL >= 8.0
- Node.js >= 18

---

## Installation

```bash
# 1. Cloner le projet
git clone https://github.com/Houngue15/Colleger-manager.git
cd college-manager

# 2. Installer les dépendances PHP
composer install

# 3. Installer les dépendances JS
npm install && npm run build

# 4. Configurer l'environnement
cp .env.example .env
php artisan key:generate

# 5. Configurer la base de données dans .env
DB_DATABASE=college-privee
DB_USERNAME=root
DB_PASSWORD=

# 6. Migrer et seeder
php artisan migrate
php artisan db:seed
php artisan db:seed --class=TrimestreSeeder

# 7. Lien de stockage (photos)
php artisan storage:link

# 8. Lancer le serveur
php artisan serve
```

---

##  Packages utilisés

```bash
composer require barryvdh/laravel-dompdf
composer require phpoffice/phpspreadsheet
```

---

##  Modules

###  Élèves
- Fiche complète avec photo
- Recherche et filtres avancés

###  Inscriptions
- Inscription individuelle avec recherche live
- Inscription en masse (sélection multiple)
- Suivi par statut : Inscrit / Transféré / Abandonné / Diplômé

###  Professeurs
- Fiche professeur avec matière assignée

### Évaluations & Notes
- Création d'évaluations par classe, matière et trimestre
- Saisie des notes avec barème configurable
- Relevé de notes par élève

###  Bulletins PDF
- Génération individuelle ou ZIP par classe entière
- Moyenne pondérée par coefficient, rang, mention, appréciation automatique
- 3 zones de signature

###  Performances
- Comparaison des classes par année
- Détail par classe : classement élèves, moyennes par matière
- Rapport annuel avec évolution par trimestre

###  Notes par trimestre
- Vue globale notes + classement par trimestre
- Distribution des mentions
- Filtrage par année / trimestre / classe

###  Années scolaires
- Création avec génération automatique des 3 trimestres
- Activation dynamique (une seule année active à la fois)

###  Emploi du temps
- Planning hebdomadaire par classe

###  Matières
- Gestion avec coefficient (utilisé dans les moyennes)

###  Comptabilité (élèves)
- Types de contribution configurables (frais scolarité, examen, APE...)
- Paiement par tranches avec numéro de reçu auto (REC-YYYY-XXXXX)
- Reçu PDF demi-page avec filigrane SOLDÉ
- Tableau de bord : total attendu / perçu / restant / taux de recouvrement

###  Salaires (professeurs)
- Grille de salaire mensuel + indemnités par année scolaire
- Suivi des 9 mois scolaires (sept → juin)
- Gestion avance et retenue par versement
- Fiche de paie PDF avec net à percevoir et zones de signature

###  Import / Export Excel
- Export élèves et professeurs (.xlsx)
- Import en masse avec validation ligne par ligne et rapport d'erreurs
- Modèles Excel téléchargeables

###  Utilisateurs & Rôles
- Rôles : Admin, Manager, Censeur, Directeur, Surveillant
- Accès restreint par rôle sur chaque module

---

##  Rôles et permissions

| Rôle | Accès |
|------|-------|
| **Admin** | Accès total |
| **Manager** | Élèves, inscriptions, évaluations, notes, comptabilité, salaires |
| **Censeur** | Professeurs, évaluations, emploi du temps |
| **Directeur** | Lecture seule sur tous les modules |
| **Surveillant** | Élèves et emploi du temps |

---

##  Structure de la base de données

| Table | Description |
|-------|-------------|
| `annees_scolaires` | Années scolaires avec statut actif |
| `trimestres` | 3 trimestres par année |
| `classes` | Classes (6e, 5e, ... Tle) |
| `series` | Séries (A, B, C, D...) |
| `matieres` | Matières avec coefficient |
| `eleves` | Fiches élèves |
| `inscriptions` | Élève × Classe × Année |
| `professeurs` | Fiches professeurs |
| `evaluations` | Évaluations par classe/matière/trimestre |
| `notes` | Notes des élèves |
| `emplois_temps` | Créneaux horaires |
| `roles` | Rôles utilisateurs |
| `users` | Comptes utilisateurs |
| `type_contributions` | Types de frais |
| `contributions` | Frais dus par élève |
| `paiements` | Tranches versées |
| `grilles_salaire` | Contrat salarial par professeur/année |
| `versements_salaire` | Salaires mensuels versés |

---

##  Structure des fichiers clés

```
app/
├── Http/Controllers/
│   ├── DashboardController.php
│   ├── EleveController.php
│   ├── InscriptionController.php
│   ├── ProfesseurController.php
│   ├── EvaluationController.php
│   ├── NoteController.php
│   ├── EmploiTempsController.php
│   ├── MatiereController.php
│   ├── AnneeScolaireController.php
│   ├── TrimestreController.php
│   ├── BulletinController.php
│   ├── PerformanceController.php
│   ├── ComptabiliteController.php
│   ├── SalaireController.php
│   ├── ImportExportController.php
│   └── UserController.php
├── Models/
│   ├── Eleve.php, Professeur.php, Inscription.php
│   ├── Evaluation.php, Note.php, Matiere.php
│   ├── AnneeScolaire.php, Trimestre.php, Classe.php
│   ├── Contribution.php, Paiement.php, TypeContribution.php
│   └── GrilleSalaire.php, VersementSalaire.php
resources/views/
├── layouts/app.blade.php
├── eleves/, professeurs/, inscriptions/
├── evaluations/, notes/, emplois-temps/
├── matieres/, annees-scolaires/, trimestres/
├── bulletins/, performances/
├── paiements/, recus/, salaires/
├── imports-exports/, users/
└── profile/
```

---

## 🚀 Compte administrateur par défaut

```
Email    : admin@college.bj
Password : password
```
 Changez le mot de passe dès la première connexion.

---

## 📄 Licence

Projet privé — tous droits réservés.
