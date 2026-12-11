# Clinique vétérinaire

Application web de gestion d'une clinique vétérinaire développée avec **PHP**, **FlightPHP** et **SQLite**.

## 1. Technologies utilisées

- **PHP** : langage de programmation côté serveur.
- **FlightPHP** : micro-framework PHP utilisé pour gérer les routes et les contrôleurs.
- **SQLite** : système de gestion de base de données.
- **PDO** : interface utilisée pour communiquer avec la base de données.
- **Composer** : gestionnaire de dépendances PHP.

## 2. Prérequis

Avant d'installer le projet, assurez-vous de disposer des éléments suivants :

- PHP 8 ou une version compatible avec les dépendances du projet.
- Composer.
- SQLite3.
- Les extensions PHP `pdo_sqlite` et `sqlite3`.

Pour vérifier les installations :

```bash
php -v
composer --version
sqlite3 --version
```

Pour vérifier les extensions PHP :

```bash
php -m | grep -E 'PDO|pdo_sqlite|sqlite3'
```

## 3. Récupération du projet

Cloner le dépôt GitHub :

```bash
git clone URL_DU_DEPOT
```

Accéder au dossier du projet :

```bash
cd clinique_veterinaire
```

## 4. Installation des dépendances

Le projet utilise Composer pour gérer les dépendances PHP, notamment FlightPHP.

Exécuter :

```bash
composer install
```

Cette commande installe les dépendances déclarées dans `composer.json` et génère le dossier `vendor/`.

## 5. Création de la base de données SQLite

La structure et les données initiales de la base sont définies dans deux scripts SQL :

- `database/schema.sql` : création des tables, clés primaires, clés étrangères et contraintes.
- `database/seed.sql` : insertion des données initiales et des données de démonstration.

### 5.1. Création de la base

À la racine du projet, exécuter :

```bash
sqlite3 database/clinique.db < database/schema.sql
```

Cette commande crée le fichier `clinique.db` et exécute le script de création des tables.

### 5.2. Insertion des données initiales

Exécuter ensuite :

```bash
sqlite3 database/clinique.db < database/seed.sql
```

### 5.3. Vérification de la base

Pour afficher les tables créées :

```bash
sqlite3 database/clinique.db ".tables"
```

Pour vérifier les contraintes de clés étrangères :

```bash
sqlite3 database/clinique.db "PRAGMA foreign_key_check;"
```

Si aucune anomalie n'est détectée, cette dernière commande ne retourne aucun résultat.

**Attention :** ces commandes d'initialisation sont destinées à une première création de la base. Ne les exécutez pas à nouveau sur une base déjà initialisée sans avoir prévu une réinitialisation, car les tables et les données peuvent déjà exister.

## 6. Configuration de la connexion à la base de données

La connexion SQLite est configurée dans :

`app/config/database.php`

Nous utilisons PDO à travers une classe `SQLiteDatabase` qui hérite de `PDO`.

Le chemin de la base est déterminé automatiquement à partir de l'emplacement du fichier PHP :

```php
$databasePath = dirname(__DIR__, 2) . '/database/clinique.db';
```

La connexion active également les exceptions PDO et les clés étrangères SQLite.

Dans `app/bootstrap.php`, la connexion est enregistrée dans Flight :

```php
Flight::register('db', SQLiteDatabase::class);
```

Elle peut ensuite être récupérée dans les contrôleurs avec :

```php
$pdo = Flight::db();
```

### Vérification de la connexion PDO

Exécuter depuis la racine du projet :

```bash
php -r 'require "app/config/database.php"; $db = new SQLiteDatabase(); echo "Connexion PDO réussie.\n";'
```

Pour vérifier également son intégration avec FlightPHP :

```bash
php -r 'require "vendor/autoload.php"; require "app/bootstrap.php"; echo $pdo = Flight::db() ? "Connexion Flight/PDO réussie.\n" : "Échec de connexion.\n";'
```

## 7. Lancement du projet

Le serveur web intégré de PHP permet de lancer l'application localement sans installer Apache.

Depuis la racine du projet, exécuter :

```bash
php -S localhost:8000 -t public public/index.php
```

L'application est alors accessible dans le navigateur à l'adresse :

**http://localhost:8000/**

Pour accéder directement au formulaire de connexion :

**http://localhost:8000/login**

Pour créer un nouveau compte :

**http://localhost:8000/register**

Pour arrêter le serveur, utiliser `Ctrl + C` dans le terminal.

## 8. Organisation du projet

```text
clinique_veterinaire/
│
├── app/
│   ├── config/
│   │   └── database.php
│   ├── controllers/
│   ├── repositories/
│   ├── services/
│   ├── views/
│   ├── bootstrap.php
│   └── routes.php
│
├── database/
│   ├── schema.sql
│   ├── seed.sql
│   └── clinique.db
│
├── public/
│   ├── index.php
│   ├── .htaccess
│   ├── css/
│   └── js/
│
├── vendor/
│
├── composer.json
├── composer.lock
└── README.md
```

### Rôle des principaux dossiers et fichiers

| Élément | Rôle |
|---|---|
| `app/config/` | Configuration de l'application et de la base de données. |
| `app/controllers/` | Réception et traitement des requêtes. |
| `app/repositories/` | Communication avec la base de données. |
| `app/services/` | Gestion de la logique métier et des validations. |
| `app/views/` | Contient les interfaces HTML/PHP. |
| `app/bootstrap.php` | Initialise FlightPHP et charge les configurations et les routes. |
| `app/routes.php` | Définit les routes de l'application. |
| `public/` | Point d'entrée public de l'application et fichiers accessibles au navigateur. |
| `database/schema.sql` | Script de création de la structure de la base. |
| `database/seed.sql` | Script d'insertion des données initiales. |
| `database/clinique.db` | Fichier de la base de données SQLite. |
| `vendor/` | Dépendances installées par Composer. |

## 9. Authentification

L'application dispose d'un système d'inscription et de connexion.

Les mots de passe sont stockés sous forme de hachage à l'aide de `password_hash()` et vérifiés avec `password_verify()`.

Lorsqu'un utilisateur se connecte correctement, ses informations sont enregistrées dans une session PHP.

Les rôles définis dans la base de données sont :

- `user`
- `gestionnaire`
- `admin`
- `client`

Les nouveaux comptes créés depuis le formulaire public d'inscription reçoivent automatiquement le rôle `client`.