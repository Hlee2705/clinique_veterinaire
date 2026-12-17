<?php

class ProfileController
{
    /**
     * Afficher le profil de l'utilisateur connecté.
     */
    public static function showProfile()
    {
        if (!Authorization::requireAuthentication()) return;
        // Récupérer l'identifiant de l'utilisateur connecté
        $idUtilisateur = $_SESSION['user']['id'];

        // Initialiser le repository
        $pdo = Flight::db();
        $repo = new UserRepository($pdo);

        // Récupérer les informations de l'utilisateur
        $user = $repo->findById($idUtilisateur);

        // Vérifier que l'utilisateur existe
        if (!$user) {
            Flight::response()->status(404);
            echo "Profil introuvable.";
            return;
        }

        // Afficher la page du profil
        Flight::render('profile/show', [
            'user' => $user
        ], 'content');
        Flight::render('layouts/main', ['title' => 'Mon profil']);
    }

    /**
     * Afficher le formulaire de modification du profil.
     */
    public static function showEditForm()
    {
        if (!Authorization::requireAuthentication()) return;
        // Récupérer l'identifiant de l'utilisateur connecté
        $idUtilisateur = $_SESSION['user']['id'];

        // Initialiser le repository
        $pdo = Flight::db();
        $repo = new UserRepository($pdo);

        // Récupérer les informations de l'utilisateur
        $user = $repo->findById($idUtilisateur);

        if (!$user) {
            Flight::response()->status(404);
            echo "Profil introuvable.";
            return;
        }

        // Afficher le formulaire
        Flight::render('profile/edit', [
            'values' => [
                'nom' => $user['nom'],
                'prenom' => $user['prenom'],
                'email' => $user['email'],
                'adresse' => $user['adresse'] ?? ''
            ],
            'errors' => [
                'nom' => '',
                'prenom' => '',
                'email' => '',
                'adresse' => ''
            ]
        ], 'content');
        Flight::render('layouts/main', ['title' => 'Modifier mon profil']);
    }

    /**
     * Traiter la modification du profil.
     */
    public static function postEditProfile()
    {
        if (!Authorization::requireAuthentication()) return;
        // Vérifier le jeton CSRF
        $token = Flight::request()->data->csrf_token ?? null;

        if (!Csrf::verifyToken($token)) {
            Flight::response()->status(403);
            Flight::render('errors/403', [], 'content');
            Flight::render('layouts/main', ['title' => 'Accès interdit']);
            return;
        }

        // Récupérer l'identifiant depuis la session
        $idUtilisateur = $_SESSION['user']['id'];

        // Initialiser le repository
        $pdo = Flight::db();
        $repo = new UserRepository($pdo);

        // Récupérer les données du formulaire
        $req = Flight::request();

        $input = [
            'nom' => $req->data->nom ?? '',
            'prenom' => $req->data->prenom ?? '',
            'email' => $req->data->email ?? '',
            'adresse' => $req->data->adresse ?? ''
        ];

        // Valider les données
        $res = Validator::validateProfile(
            $input,
            $repo,
            $idUtilisateur
        );

        // Si les données sont invalides
        if (!$res['ok']) {
            Flight::render('profile/edit', [
                'values' => $res['values'],
                'errors' => $res['errors']
            ], 'content');
            Flight::render('layouts/main', ['title' => 'Modifier mon profil']);
            return;
        }

        // Préparer l'adresse facultative
        $adresse = $res['values']['adresse'] !== ''
            ? $res['values']['adresse']
            : null;

        try {
            // Enregistrer les modifications
            $repo->update(
                $idUtilisateur,
                $res['values']['nom'],
                $res['values']['prenom'],
                $res['values']['email'],
                $adresse
            );

            // Actualiser les informations de la session
            $_SESSION['user']['nom'] = $res['values']['nom'];
            $_SESSION['user']['prenom'] = $res['values']['prenom'];
            $_SESSION['user']['email'] = $res['values']['email'];

            // Rediriger vers le profil
            Flight::redirect('/profil');
            return;
        } catch (PDOException $e) {
            // En cas d'erreur liée à la base de données
            Flight::response()->status(500);

            Flight::render('profile/edit', [
                'values' => $res['values'],
                'errors' => [
                    'nom' => '',
                    'prenom' => '',
                    'email' => "Une erreur est survenue lors de l'enregistrement.",
                    'adresse' => ''
                ]
            ], 'content');
            Flight::render('layouts/main', ['title' => 'Modifier mon profil']);
        }
    }

    public static function showHome(): void
    {
        if (!Authorization::requireAuthentication()) return;
        Flight::render('home', [], 'content');
        Flight::render('layouts/main', ['title' => 'Accueil']);
    }

    public static function showAdmin(): void
    {
        if (!Authorization::requireRole(['admin'])) return;
        echo "Bienvenue dans l'espace administrateur.";
    }

    public static function showManagement(): void
    {
        if (!Authorization::requireRole(['admin', 'gestionnaire'])) return;
        echo "Bienvenue dans l'espace de gestion.";
    }
}
