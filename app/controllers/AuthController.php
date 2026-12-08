<?php

class AuthController
{
  /**
   * Afficher le formulaire d'inscription.
   */
  public static function showRegister()
  {
    Flight::render('auth/register', [
      'values' => [
        'nom' => '',
        'prenom' => '',
        'email' => '',
        'adresse' => ''
      ],
      'errors' => [
        'nom' => '',
        'prenom' => '',
        'email' => '',
        'adresse' => '',
        'password' => '',
        'confirm_password' => ''
      ],
      'success' => false
    ]);
  }

  /**
   * Valider les données du formulaire via AJAX.
   */
  public static function validateRegisterAjax()
  {
    header('Content-Type: application/json; charset=utf-8');

    try {
      $pdo = Flight::db();

      $repo = new UserRepository($pdo);

      $req = Flight::request();

      $input = [
        'nom' => $req->data->nom ?? '',
        'prenom' => $req->data->prenom ?? '',
        'email' => $req->data->email ?? '',
        'adresse' => $req->data->adresse ?? '',
        'password' => $req->data->password ?? '',
        'confirm_password' => $req->data->confirm_password ?? ''
      ];

      $res = Validator::validateRegister($input, $repo);

      Flight::json([
        'ok' => $res['ok'],
        'errors' => $res['errors'],
        'values' => $res['values']
      ]);
    } catch (Throwable $e) {
      http_response_code(500);

      Flight::json([
        'ok' => false,
        'errors' => [
          '_global' => 'Erreur serveur lors de la validation.'
        ],
        'values' => []
      ]);
    }
  }

  /**
   * Traiter l'inscription d'un nouvel utilisateur.
   */
  public static function postRegister()
  {
    $pdo = Flight::db();

    $repo = new UserRepository($pdo);

    $service = new UserService($repo);

    $req = Flight::request();

    // Récupérer les données du formulaire
    $input = [
      'nom' => $req->data->nom ?? '',
      'prenom' => $req->data->prenom ?? '',
      'email' => $req->data->email ?? '',
      'adresse' => $req->data->adresse ?? '',
      'password' => $req->data->password ?? '',
      'confirm_password' => $req->data->confirm_password ?? ''
    ];

    // Valider les données
    $res = Validator::validateRegister($input, $repo);

    if ($res['ok']) {

      // Préparer l'adresse facultative
      $adresse = $res['values']['adresse'] !== ''
        ? $res['values']['adresse']
        : null;

      // Créer le nouvel utilisateur
      $service->register(
        $res['values']['nom'],
        $res['values']['prenom'],
        $res['values']['email'],
        (string) $input['password'],
        $adresse
      );

      // Réafficher le formulaire après inscription
      Flight::render('auth/register', [
        'values' => [
          'nom' => '',
          'prenom' => '',
          'email' => '',
          'adresse' => ''
        ],
        'errors' => [
          'nom' => '',
          'prenom' => '',
          'email' => '',
          'adresse' => '',
          'password' => '',
          'confirm_password' => ''
        ],
        'success' => true
      ]);

      return;
    }

    // Réafficher le formulaire avec les erreurs
    Flight::render('auth/register', [
      'values' => $res['values'],
      'errors' => $res['errors'],
      'success' => false
    ]);
  }

  // connexion
  // afficher le formulaire de connexion
  public static function showLogin()
  {
    Flight::render('auth/login', [
      'email' => '',
      'error' => ''
    ]);
  }

  // traiter la connexion d'un utilisateur
  public static function postLogin()
  {
    $pdo = Flight::db();

    $repo = new UserRepository($pdo);

    $service = new AuthService($repo);

    $req = Flight::request();

    // recuperer les identifiants 
    $email = $req->data->email ?? '';
    $password = $req->data->password ?? '';

    try {
      // verifier les identifiants 
      $user = $service->login($email, $password);

      // regenerer l'identifiant de session
      session_regenerate_id(true);

      // enregistrer les informations dans la session
      $_SESSION['user'] = [
        'id' => $user['id'],
        'email' => $user['email'],
        'nom' => $user['nom'],
        'prenom' => $user['prenom'],
        'role' => $user['role']
      ];

      // Rediriger vers la page d'accueil
      Flight::redirect('/');
      return;
    } catch (InvalidArgumentException $e) {

      // Réafficher le formulaire avec une erreur
      Flight::render('auth/login', [
        'email' => $email,
        'error' => $e->getMessage()
      ]);
    }
  }
}
