# PawMy Back

## Présentation

PawMy est une application destinée aux propriétaires d'animaux de compagnie. L'objectif du projet est de centraliser toutes les informations importantes concernant leurs animaux dans une seule application afin de faciliter leur suivi au quotidien.

L'application permet notamment de gérer :

* les profils des animaux ;
* les informations importantes ;
* les rappels ;
* les évènements ;
* les documents ;
* les photos ;
* les notifications ;
* les profils pet-sitter ;
* les demandes de garde ;
* les avis.

Ce dépôt contient uniquement le backend de l'application sous forme d'une API REST développée avec CakePHP.

---

## Contexte du projet

Projet réalisé dans le cadre du Bachelor 3 Développeur Web de My Digital School Paris.

Ce projet constitue le My Digital Project présenté dans le cadre de la validation du titre professionnel :

**Concepteur Développeur d'Applications (CDA)**

---

## Objectifs du projet

* Centraliser les informations relatives aux animaux de compagnie.
* Faciliter le suivi administratif et médical des animaux.
* Concevoir une API REST réutilisable par un frontend web ou mobile.
* Développer une architecture simple, maintenable et évolutive.
* Mettre en œuvre les bonnes pratiques de développement backend avec CakePHP.

---

## Stack technique

* PHP 8.4
* CakePHP 5
* MySQL
* REST API
* JWT (JSON Web Token)
* Postman
* Git / GitHub

---

## Architecture globale

L'application est conçue selon une architecture découplée.

```text
pawmy_front
        ↓
     REST API
        ↓
pawmy_back
        ↓
      MySQL
```

Le frontend consomme l'API via des requêtes HTTP et récupère les données au format JSON.

---

## Architecture du projet

```text
pawmy_back
├── config
│   ├── app.php
│   ├── app_local.php
│   └── .env
│
├── src
│   ├── Controller
│   │   └── Api
│   ├── Middleware
│   ├── Model
│   │   ├── Entity
│   │   └── Table
│   └── Application.php
│
├── templates
├── tests
├── webroot
├── vendor
└── README.md
```

---

## Installation du projet

### 1. Cloner le projet

```bash
git clone <url-du-repository>
cd pawmy_back
```

### 2. Installer les dépendances

```bash
composer install
```

### 3. Créer la base de données

```sql
CREATE DATABASE pawmy_db
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;
```

### 4. Importer le schéma SQL

```bash
mysql -u root -p pawmy_db < pawmy_schema.sql
```

### 5. Configurer la connexion MySQL

Modifier le fichier :

```text
config/app_local.php
```

Exemple :

```php
'Datasources' => [
    'default' => [
        'host' => 'localhost',
        'username' => 'root',
        'password' => 'votre_mot_de_passe',
        'database' => 'pawmy_db',
    ],
],
```

### 6. Configurer les variables d'environnement

Créer le fichier :

```text
config/.env
```

Exemple :

```env
JWT_SECRET=ma_cle_jwt_ultra_secrete
JWT_EXPIRE=86400
```

---

## Lancer le projet

Démarrer le serveur CakePHP :

```bash
bin/cake server
```

API accessible à l'adresse :

```text
http://localhost:8765
```

---

## Authentification

L'API utilise une authentification basée sur JWT.

Fonctionnement :

1. Création d'un compte utilisateur.
2. Connexion avec email et mot de passe.
3. Génération d'un token JWT.
4. Transmission du token dans le header Authorization.
5. Vérification du token avant l'accès aux routes protégées.

Exemple :

```text
Authorization: Bearer VOTRE_TOKEN
```

---

## Fonctionnalités développées

### Authentification

* Inscription
* Connexion
* Génération du token JWT
* Récupération de l'utilisateur connecté

### Gestion des animaux

* Liste des animaux
* Consultation d'un animal
* Création
* Modification
* Suppression logique (Soft Delete)

### Informations importantes

* Consultation
* Création
* Modification
* Suppression

### Rappels

* Consultation
* Création
* Modification
* Suppression

### Évènements

* Consultation
* Création
* Modification
* Suppression

### Documents

* Consultation
* Création
* Suppression

### Photos d'animaux

* Consultation
* Création
* Suppression

### Notifications

* Consultation
* Marquage comme lu

### Profils Pet-Sitter

* Consultation
* Création
* Mise à jour

### Demandes de garde

* Consultation
* Création
* Réponse à une demande

### Avis

* Création d'avis

---

## Base de données

Nom de la base :

```text
pawmy_db
```

Principales entités :

* users
* animals
* animal_infos
* reminders
* events
* documents
* notifications
* pet_sitter_profiles
* care_requests
* reviews
* animal_photos
* user_photos
* roles
* user_roles
* species
* breeds

---

## Sécurité

Le backend met en œuvre plusieurs mécanismes de sécurité :

* Authentification JWT
* Variables sensibles externalisées dans un fichier `.env`
* Gestion du CORS pour le frontend
* Désactivation du CSRF uniquement pour les routes API
* Vérification de la propriété des ressources avant certaines opérations
* Suppression logique des animaux afin de conserver l'historique des données

---

## Tests de l'API

L'ensemble des endpoints de l'API a été testé avec Postman.

Une collection Postman est disponible pour :

* Auth
* Animals
* Animal Infos
* Reminders
* Events
* Documents
* Photos
* Notifications
* Pet-Sitter
* Care Requests
* Reviews

---

## Évolutions envisagées

* Upload réel des fichiers
* Authentification Google
* Notifications push
* Gestion avancée des rôles et permissions
* Système de partage entre propriétaires
* Déploiement sur VPS avec domaine personnalisé
* Développement du frontend responsive orienté mobile

---

## Auteur

Mandela Kepseu

Bachelor 3 Développeur Web
My Digital School Paris

Projet réalisé dans le cadre du titre professionnel :

**Concepteur Développeur d'Applications (CDA)**
