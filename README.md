# 🏥 Application de Gestion de Rendez-vous Médicaux

Application Symfony pour la gestion des rendez-vous dans un cabinet médical.

## 📋 Fonctionnalités

### Patient
- ✅ Créer un compte (inscription)
- ✅ Se connecter
- ✅ Demander un rendez-vous
- ✅ Consulter la liste de ses rendez-vous
- ✅ Valider ou refuser un rendez-vous proposé

### Secrétaire
- ✅ Se connecter
- ✅ Voir les demandes de RDV en attente
- ✅ Enregistrer un rendez-vous (affecter date, heure, médecin)
- ✅ Créer un nouveau rendez-vous pour un patient
- ✅ Consulter tous les rendez-vous
- ✅ Gérer les patients

## 🔄 Cycle de vie d'un Rendez-vous

```
Patient → Demande RDV (statut: EN_ATTENTE)
        ↓
Secrétaire → Enregistre RDV (statut: EN_ATTENTE_VALIDATION_PATIENT)
        ↓
Patient → Valide ou Refuse
        ↓
Statut final: VALIDE ou REFUSE
```

## 🏗️ Architecture

L'application respecte l'architecture MVC avec les principes SOLID :

```
src/
├── Controller/           # Contrôleurs (routing et logique HTTP)
│   ├── HomeController.php
│   ├── PatientController.php
│   ├── SecretaireController.php
│   ├── RegistrationController.php
│   └── SecurityController.php
│
├── Entity/               # Entités Doctrine (modèle de données)
│   ├── Patient.php
│   ├── Secretaire.php
│   ├── RendezVous.php
│   ├── TypeRendezVous.php    (enum)
│   └── StatutRendezVous.php  (enum)
│
├── Repository/           # Repositories (accès aux données)
│   ├── PatientRepository.php
│   ├── SecretaireRepository.php
│   └── RendezVousRepository.php
│
├── Service/              # Services métier (logique applicative)
│   ├── PatientService.php
│   └── RendezVousService.php
│
├── Form/                 # Formulaires
│   ├── PatientRegistrationType.php
│   ├── RendezVousDemandeType.php
│   ├── RendezVousSecretaireType.php
│   └── RendezVousEnregistrementType.php
│
└── DataFixtures/         # Données de test
    └── AppFixtures.php

templates/
├── base.html.twig            # Template de base
├── home/                     # Page d'accueil
├── security/                 # Connexion
├── registration/             # Inscription
├── patient/                  # Espace patient
└── secretaire/               # Espace secrétaire
```

## 🚀 Installation

### 1. Configurer la base de données

Modifiez le fichier `.env.local` avec vos identifiants de base de données :

```env
# PostgreSQL
DATABASE_URL="postgresql://user:password@127.0.0.1:5432/cabinet_medical?serverVersion=15"

# OU MySQL
DATABASE_URL="mysql://user:password@127.0.0.1:3306/cabinet_medical?serverVersion=8.0"
```

### 2. Créer la base de données et les tables

```bash
php bin/console doctrine:database:create
php bin/console doctrine:schema:create
```

### 3. Charger les données de test (fixtures)

```bash
php bin/console doctrine:fixtures:load
```

### 4. Lancer le serveur

```bash
symfony server:start
# OU
php -S localhost:8000 -t public
```

## 👥 Comptes de test (après chargement des fixtures)

| Rôle | Login | Mot de passe |
|------|-------|--------------|
| Secrétaire | `secretaire` | `secretaire123` |
| Patient | `marieme` | `patient123` |
| Patient | `moussa` | `patient123` |
| Patient | `awa` | `patient123` |

## 📱 Maquettes (Wireframes)

### Secrétaire - Enregistrer un RDV

```
-------------------------------------------------
      GESTION DES RENDEZ-VOUS - SECRETAIRE
-------------------------------------------------

Patient : Marieme BEYE
Téléphone : 77 123 45 67

Date du rendez-vous : [ 15/01/2026 ]
Heure : [ 10:30 ]

Type de rendez-vous :
(1) Analyse
(2) Echographie
(3) Consultation générale
(4) Ophtalmologue
(5) Cardiologue

Médecin : Dr FALL
Statut : EN_ATTENTE_VALIDATION_PATIENT

[ ENREGISTRER LE RENDEZ-VOUS ]
```

### Patient - Validation du RDV

```
-------------------------------------------------
           MES RENDEZ-VOUS
-------------------------------------------------

ID : 1
Date : 15/01/2026
Heure : 10:30
Type : Ophtalmologue
Médecin : Dr FALL
Statut : EN_ATTENTE_VALIDATION

---------------------------------
(1) VALIDER LE RENDEZ-VOUS
(2) REFUSER LE RENDEZ-VOUS
(0) RETOUR
```

## 📊 Types de Rendez-vous

- **Analyse** - Analyse médicale
- **Echographie** - Echographie
- **Consultation** - Consultation générale
- **Généraliste** - Médecin généraliste
- **Ophtalmologue** - Ophtalmologue
- **Cardiologue** - Cardiologue

## 📈 Statuts de Rendez-vous

| Statut | Description |
|--------|-------------|
| `EN_ATTENTE` | Demande initiale du patient |
| `EN_ATTENTE_VALIDATION_PATIENT` | Enregistré par la secrétaire, en attente de validation |
| `VALIDE` | Validé par le patient |
| `REFUSE` | Refusé par le patient |
| `ANNULE` | Annulé |

## 🛡️ Sécurité

- Authentification par login/password
- Hashage des mots de passe avec bcrypt
- Contrôle d'accès par rôle (ROLE_PATIENT, ROLE_SECRETAIRE)
- Protection CSRF sur les formulaires

## 📝 Diagramme de Classes UML

```
+-------------------+       +-------------------+
|     Patient       |       |    Secretaire     |
+-------------------+       +-------------------+
| - id: int         |       | - id: int         |
| - nom: string     |       | - nom: string     |
| - prenom: string  |       | - prenom: string  |
| - adresse: string |       | - login: string   |
| - telephone: str  |       | - password: string|
| - login: string   |       +-------------------+
| - password: string|
+-------------------+
         |
         | 1..*
         v
+-------------------+
|   RendezVous      |
+-------------------+
| - id: int         |
| - date: DateTime  |
| - heure: Time     |
| - type: enum      |
| - statut: enum    |
| - medecin: string |
| - notes: text     |
+-------------------+
```

## 🎓 Réponse orale (examen)

> "Nous avons conçu une application de gestion de rendez-vous médicaux en respectant une architecture par couches MVC.
> Le patient peut créer un compte, demander un rendez-vous et consulter la liste de ses rendez-vous.
> La secrétaire enregistre le rendez-vous à partir de la demande du patient, en assignant une date, une heure et un médecin.
> Le rendez-vous est ensuite soumis à la validation du patient avant d'être confirmé.
> Chaque couche a une responsabilité unique conformément aux principes SOLID."
