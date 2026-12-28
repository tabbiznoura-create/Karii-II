# Kari — Gestion de location de voitures

## 1. Présentation du projet

Kari est une application web de gestion de location de voitures développée avec PHP et MySQL dans le cadre de la formation YouCode Nador.

Elle permet de gérer les clients, les véhicules, les réservations, les paiements et les entretiens.

## 2. Architecture du projet

Le projet est organisé en plusieurs dossiers pour séparer les fonctionnalités :

Kari-II/
│
├── config/
│   └── db.php
│
├── images/
│   ├── image.png
│   ├── image-1.png
│   ├── image-2.png
│   ├── image-3.png
│   ├── image-4.png
│   └── image-5.png
│
├── data/
│   ├── queries.sql
│   ├── schema.sql
│   └── seed.sql
│
├── clients/
│   ├── create.php
│   ├── delete.php
│   ├── edit.php
│   └── index.php
│
├── vehicules/
│   ├── create.php
│   ├── delete.php
│   ├── edit.php
│   └── index.php
│
├── reservations/
│   ├── create.php
│   ├── delete.php
│   ├── edit.php
│   └── index.php
│
├── paiements/
│   ├── create.php
│   └── index.php
│
├── entretiens/
│   ├── create.php
│   └── index.php
│
├── includes/
│   └── (fichiers réutilisables)
│
├── css/
│   └── style.css
│
├── index.php
└── README.md

- config/ : connexion à la base de données.
- includes/ : fichiers réutilisables.
- clients/ : gestion des clients.
- vehicules/ : gestion des véhicules.
- reservations/ : gestion des réservations.
- paiements/ : gestion des paiements.
- entretiens/ : gestion des entretiens.
- css/ : styles de l'application.
- images/ : images de l'application.
- data/ : fichiers SQL.
- index.php : page d'accueil.
- README.md : documentation du projet.

## 3. Choix techniques

- **PHP procédural** : pour développer les fonctionnalités de l'application.
- **MySQL** : pour stocker les données.
- **PDO** : pour connecter PHP à MySQL et exécuter les requêtes préparées.
- **HTML / CSS** : pour créer les pages de l'application.
- **Git / GitHub** : pour suivre les modifications du projet.

### Choix de sécurité

- Les requêtes préparées protègent contre les injections SQL.
- `htmlspecialchars()` protège l'affichage des données contre les attaques XSS.
- `filter_var()` permet de valider certaines entrées.
- `try/catch` permet de gérer les erreurs sans afficher les informations sensibles.

## 4. Jeu d'essai

Des données fictives sont utilisées pour tester l'application.

Le jeu d'essai contient :

- Des clients avec leurs coordonnées.
- Des véhicules avec leurs immatriculations et prix journaliers.
- Des réservations liées aux clients et aux véhicules.
- Des paiements liés aux réservations.
- Des entretiens liés aux véhicules.

Ces données permettent de tester les opérations CRUD et les relations entre les différentes tables.

## 5. Difficultés rencontrées

Pendant le développement, j'ai rencontré plusieurs difficultés :

- La connexion à MySQL avec PDO.
- L'utilisation des clés étrangères entre les tables.
- La récupération et l'affichage des données avec PHP.
- La validation des formulaires.
- La gestion des erreurs SQL.
- La protection contre les injections SQL et les failles XSS.

Ces difficultés m'ont permis de mieux comprendre PHP, PDO et la gestion des bases de données relationnelles.

## 6. Captures d'écran

### Page d'accueil

![Page d'accueil]![alt text](image.png)

### Gestion des clients

![Gestion des clients]![alt text](image-1.png)

### Gestion des véhicules

![Gestion des véhicules]![alt text](image-2.png)

### Gestion des réservations

![Gestion des réservations]![alt text](image-3.png)

### Gestion des paiements

![Gestion des paiements]![alt text](image-4.png)

### Gestion des entretiens

![Gestion des entretiens]![alt text](image-5.png)

## 7. Installation et lancement

1. Installer XAMPP.
2. Démarrer Apache et MySQL.
3. Placer le projet dans `htdocs`.
4. Créer la base de données `kari`.
5. Importer le fichier SQL.
6. Vérifier les paramètres de connexion dans `config/db.php`.
7. Ouvrir le projet dans le navigateur.

## 8. Auteur

**Noura Tabbiz**  
YouCode Nador — Classe 2 A1  
Projet individuel — Kari Part II  
Année 2026/2027