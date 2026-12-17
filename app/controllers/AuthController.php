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
    ], 'content');
    Flight::render('layouts/main', ['title' => 'Inscription']);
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
    // Récupérer le jeton CSRF
    $token = Flight::request()->data->csrf_token ?? null;

    // Vérifier le jeton
    if (!Csrf::verifyToken($token)) {
      Flight::response()->status(403);

      Flight::render('errors/403', [], 'content');
      Flight::render('layouts/main', ['title' => 'Accès interdit']);

      return;
    }
    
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
      ], 'content');
      Flight::render('layouts/main', ['title' => 'Inscription']);

      return;
    }

    // Réafficher le formulaire avec les erreurs
    Flight::render('auth/register', [
      'values' => $res['values'],
      'errors' => $res['errors'],
      'success' => false
    ], 'content');
    Flight::render('layouts/main', ['title' => 'Inscription']);
  }

  // connexion
  // afficher le formulaire de connexion
  public static function showLogin()
  {
    Flight::render('auth/login', [
      'email' => '',
      'error' => ''
    ], 'content');
    Flight::render('layouts/main', ['title' => 'Connexion']);
  }

  // traiter la connexion d'un utilisateur
  public static function postLogin()
  {
    // Récupérer le jeton CSRF
    $token = Flight::request()->data->csrf_token ?? null;

    // Vérifier le jeton
    if (!Csrf::verifyToken($token)) {
      Flight::response()->status(403);

      Flight::render('errors/403', [], 'content');
      Flight::render('layouts/main', ['title' => 'Accès interdit']);

      return;
    }

    // Initialiser le repository et le service
    $pdo = Flight::db();

    $repo = new UserRepository($pdo);

    $service = new AuthService($repo);

    $req = Flight::request();

    $email = $req->data->email ?? '';
    $password = $req->data->password ?? '';

    try {
      $user = $service->login($email, $password);

      session_regenerate_id(true);

      $_SESSION['user'] = [
        'id' => $user['id'],
        'email' => $user['email'],
        'nom' => $user['nom'],
        'prenom' => $user['prenom'],
        'role' => $user['role']
      ];

      Flight::redirect('/');
      return;
    } catch (InvalidArgumentException $e) {
      Flight::render('auth/login', [
        'email' => $email,
        'error' => $e->getMessage()
      ], 'content');
      Flight::render('layouts/main', ['title' => 'Connexion']);
    }
  }

  // deconnexion
  public static function logout()
  {
    // Récupérer le jeton envoyé par le formulaire
    $token = Flight::request()->data->csrf_token ?? null;

    // Vérifier le jeton CSRF
    if (!Csrf::verifyToken($token)) {
      Flight::response()->status(403);
      Flight::render('errors/403', [], 'content');
      Flight::render('layouts/main', ['title' => 'Accès interdit']);
      return;
    }

    // Supprimer les données de la session
    $_SESSION = [];

    // Supprimer le cookie de session
    if (ini_get('session.use_cookies')) {
      $params = session_get_cookie_params();

      setcookie(
        session_name(),
        '',
        time() - 42000,
        $params['path'],
        $params['domain'],
        $params['secure'],
        $params['httponly']
      );
    }

    // Détruire la session
    session_destroy();

    // Rediriger vers la connexion
    Flight::redirect('/login');
  }
}
