<?php

// Charger les dépendances
require_once __DIR__ . '/config/database.php';

require_once __DIR__ . '/repositories/UserRepository.php';

require_once __DIR__ . '/services/Validator.php';
require_once __DIR__ . '/services/UserService.php';

require_once __DIR__ . '/services/AuthService.php';

// Charger les contrôleurs
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/ProductController.php';
require_once __DIR__ . '/controllers/ProfileController.php';

// charger la classe Authorization
require_once __DIR__ . '/services/Authorization.php';

// charger le service csrf
require_once __DIR__ . '/services/Csrf.php';

// Route d'accueil
Flight::route('GET /', function () {

    // Vérifier que l'utilisateur est connecté
    if (!Authorization::requireAuthentication()) {
        return;
    }

    Flight::render('home');
});

// Miantso an'ilay controller
$productController = new ProductController();

// Auth
// Afficher le formulaire d'inscription
Flight::route(
    'GET /register',
    ['AuthController', 'showRegister']
);

// Traiter l'inscription
Flight::route(
    'POST /register',
    ['AuthController', 'postRegister']
);

// Valider les données du formulaire via AJAX
Flight::route(
    'POST /api/validate/register',
    ['AuthController', 'validateRegisterAjax']
);

// routes de connexion 

// afficher le formulaire de connexion
Flight::route(
    'GET /login',
    ['AuthController', 'showLogin']
);

// traiter la connexion
Flight::route(
    'POST /login',
    ['AuthController', 'postLogin']
);
<<<<<<< HEAD
=======
require_once __DIR__ . '/controllers/ProductController.php';

// Profil utilisateur
Flight::route('GET /profil', function () {

    // Vérifier que l'utilisateur est connecté
    if (!Authorization::requireAuthentication()) {
        return;
    }

    // Afficher le profil
    ProfileController::showProfile();
});

// Afficher le formulaire de modification du profil
Flight::route('GET /profil/modifier', function () {

    if (!Authorization::requireAuthentication()) {
        return;
    }

    ProfileController::showEditForm();
});

// Traiter la modification du profil
Flight::route('POST /profil/modifier', function () {

    // Vérifier que l'utilisateur est connecté
    if (!Authorization::requireAuthentication()) {
        return;
    }

    // Traiter les modifications
    ProfileController::postEditProfile();
});

// Products
Flight::route('GET /products', ['productController', 'getList']);
Flight::route('GET /products/categorie/@id', ['productController', 'getListByCategorie']);
>>>>>>> profil-utilisateur

// Déconnexion
Flight::route('POST /logout', ['AuthController', 'logout']);

// Route réservée aux administrateurs
Flight::route('GET /admin', function () {

    // Vérifier que l'utilisateur possède le rôle admin
    if (!Authorization::requireRole(['admin'])) {
        return;
    }

    echo "Bienvenue dans l'espace administrateur.";
});

// Route réservée aux administrateurs et gestionnaires
Flight::route('GET /gestion', function () {

    // Vérifier les rôles autorisés
    if (!Authorization::requireRole(['admin', 'gestionnaire'])) {
        return;
    }

    echo "Bienvenue dans l'espace de gestion.";
});


// Products
Flight::route('GET /products', ['productController', 'getList']);
Flight::route('GET /products/categorie/@id', ['productController', 'getListByCategorie']);
Flight::route('POST /products/save', ['productController', 'saveProduct']);