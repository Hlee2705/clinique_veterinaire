<?php

// Charger les dépendances
require_once __DIR__ . '/config/database.php';

require_once __DIR__ . '/repositories/UserRepository.php';

require_once __DIR__ . '/services/Validator.php';
require_once __DIR__ . '/services/UserService.php';

require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/ProductController.php';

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
require_once __DIR__ . '/controllers/ProductController.php';

// Products
Flight::route('GET /products', ['productController', 'getList']);
Flight::route('GET /products/categorie/@id', ['productController', 'getListByCategorie']);
