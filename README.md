# AutoParc — Gestion d'un concessionnaire automobile

Application web de gestion d'un parc automobile, développée en PHP et MySQL. Elle permet de consulter un catalogue de véhicules et de gérer les annonces depuis un espace réservé aux utilisateurs connectés et aux administrateurs.

## Fonctionnalités

### Catalogue public
- Affichage des véhicules enregistrés dans la base de données.
- Recherche d'un véhicule.
- Filtrage par marque.
- Consultation de la fiche détaillée d'un véhicule.
- Affichage du prix, de l'année, du carburant, du kilométrage et du statut.

### Espace utilisateur
- Connexion et déconnexion.
- Accès aux fonctionnalités selon le rôle attribué au compte.

### Administration
- Tableau de bord listant les véhicules.
- Ajout d'un véhicule.
- Modification des informations d'un véhicule.
- Suppression d'un véhicule.
- Gestion des statuts : disponible, réservé ou vendu.

## Technologies

- **PHP** — logique serveur et traitement des formulaires.
- **MySQL** — stockage des utilisateurs et des véhicules.
- **HTML / CSS** — structure et mise en forme de l'interface.
- **PDO** — accès à la base de données.
- **Bootstrap Icons** — icônes de l'interface.

## Arborescence

```text
projet-concessionnaire/
├── config/
│   ├── database.php
│   └── securite.php
├── includes/
│   ├── header.php
│   └── footer.php
├── public/
│   └── css/
│       └── style.css
├── index.php
├── fiche_vehicule.php
├── login.php
├── logout.php
├── admin.php
├── ajouter_vehicule.php
├── modifier_vehicule.php
├── supprimer_vehicule.php
├── BDD_concessionnaire.sql
└── README.md
```

## Prérequis

- PHP (avec les extensions PDO et PDO MySQL activées).
- MySQL ou MariaDB.
- Un serveur web local, par exemple XAMPP, WampServer ou MAMP.
- Un navigateur web.

## Installation en local

### 1. Récupérer le projet

Clonez le dépôt :

```bash
git clone https://github.com/VOTRE-PSEUDO/VOTRE-DEPOT.git
```

Placez ensuite le dossier `projet-concessionnaire` dans le répertoire web de votre environnement local :
- XAMPP : `htdocs/`
- WampServer : `www/`
- MAMP : `htdocs/`

### 2. Créer la base de données

1. Démarrez Apache et MySQL depuis votre environnement local.
2. Ouvrez phpMyAdmin (généralement `http://localhost/phpmyadmin`).
3. Importez le fichier `BDD_concessionnaire.sql`.

> **Attention :** le script SQL crée la base `concessionnaire` et exécute des `DROP TABLE IF EXISTS` sur les tables `utilisateurs` et `vehicules` avant de les recréer. Ne l'importez pas sur une base contenant des données à conserver.

Le script fournit également des données de démonstration.

### 3. Configurer la connexion MySQL

Ouvrez `config/database.php` et adaptez les paramètres à votre installation :

```php
$host = 'localhost';
$port = '3306';
$user = 'root';
$pass = '';
$dbname = 'concessionnaire';
```

Les valeurs présentes dans le fichier sont prévues pour un environnement local courant. MAMP sur macOS utilise généralement un port différent. Adaptez toujours ces paramètres à votre configuration.

Pour un déploiement, ne conservez pas les identifiants de développement dans le code : utilisez des variables d'environnement ou un fichier de configuration local non versionné.

### 4. Lancer l'application

Une fois Apache et MySQL démarrés, ouvrez :

```text
http://localhost/projet-concessionnaire/
```

## Sécurité et bonnes pratiques

Le projet comprend notamment :
- Des requêtes préparées avec PDO pour les accès à la base de données.
- Une vérification des rôles pour protéger l'administration.
- Une régénération de l'identifiant de session à la connexion.
- Des jetons CSRF sur les opérations de formulaire sensibles.
- L'échappement des données affichées dans les pages.

Avant toute publication ou mise en production :
- Vérifiez qu'aucun mot de passe, identifiant privé ou secret n'est versionné.
- Remplacez les identifiants MySQL de développement par une configuration locale non suivie par Git.
- Vérifiez les comptes et les données de démonstration présents dans `BDD_concessionnaire.sql`.
- Utilisez HTTPS et une configuration PHP adaptée à la production.

## Versionner le projet avec Git

Depuis le dossier parent contenant `projet-concessionnaire` :

```bash
cd projet-concessionnaire
git init
git add .
git commit -m "Initial commit - projet concessionnaire"
git branch -M main
git remote add origin https://github.com/VOTRE-PSEUDO/VOTRE-DEPOT.git
git push -u origin main
```

Remplacez `VOTRE-PSEUDO` et `VOTRE-DEPOT` par les informations de votre dépôt GitHub.

Si le dépôt GitHub contient déjà un commit (par exemple un README créé sur GitHub), récupérez d'abord son historique avant de pousser.

## Auteur

Projet de gestion de concessionnaire automobile — Groupe 04.
