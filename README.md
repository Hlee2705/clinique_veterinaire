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

## 5. Création et mise à jour de la base SQLite

Les scripts numérotés du dossier `database/` doivent être exécutés dans l'ordre lors d'une première installation ou d'une reconstruction :

```bash
sqlite3 database/clinique.db < database/01-schema.sql
sqlite3 database/clinique.db < database/02-seed.sql
sqlite3 database/clinique.db < database/03-migration.sql
sqlite3 database/clinique.db < database/04-suppression-logique.sql
```

Pour une base déjà utilisée qui n'a pas encore les colonnes de suppression logique, sauvegardez-la puis appliquez uniquement la migration correspondante :

```bash
cp database/clinique.db database/clinique.db.bak
sqlite3 database/clinique.db < database/04-suppression-logique.sql
```

Ne relancez pas `04-suppression-logique.sql` si ses colonnes `deleted_at` existent déjà. Pour vérifier le schéma et les clés étrangères :

```bash
sqlite3 database/clinique.db "PRAGMA table_info(animal);"
sqlite3 database/clinique.db "PRAGMA table_info(utilisateur);"
sqlite3 database/clinique.db "PRAGMA foreign_key_check;"
```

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
| `database/01-schema.sql` à `database/06-nettoyage-tests.sql` | Création, migrations, données initiales et scripts de test/nettoyage. |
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