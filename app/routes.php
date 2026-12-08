<?php

// Charger les dépendances
require_once __DIR__ . '/config/database.php';

require_once __DIR__ . '/repositories/UserRepository.php';

require_once __DIR__ . '/services/Validator.php';
require_once __DIR__ . '/services/UserService.php';

<<<<<<< HEAD
require_once __DIR__ . '/services/AuthService.php';

// Charger les contrôleurs
=======
>>>>>>> dev
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/ProductController.php';

<<<<<<< HEAD
// route d'accueil
Flight::route('GET /', function () {

    // Vérifier si l'utilisateur est connecté
    if (!isset($_SESSION['user'])) {
        Flight::redirect('/login');
        return;
    }

    Flight::render('home');
});
=======
// Miantso an'ilay controller
$productController = new ProductController();
>>>>>>> dev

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
<<<<<<< HEAD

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
=======
require_once __DIR__ . '/controllers/ProductController.php';

// Products
Flight::route('GET /products', ['productController', 'getList']);
Flight::route('GET /products/categorie/@id', ['productController', 'getListByCategorie']);
>>>>>>> dev
