<?php

// ============================================
// 1. CHARGEMENT DES DEPENDANCES
// ============================================

// Configuration
require_once __DIR__ . '/config/database.php';

// Repositories
require_once __DIR__ . '/repositories/UserRepository.php';
require_once __DIR__ . '/repositories/CategorieRepository.php';
require_once __DIR__ . '/repositories/ProductRepository.php';
require_once __DIR__ . '/repositories/AnimalRepository.php';

// Services
require_once __DIR__ . '/services/Validator.php';
require_once __DIR__ . '/services/UserService.php';
require_once __DIR__ . '/services/AuthService.php';
require_once __DIR__ . '/services/CategorieService.php';
require_once __DIR__ . '/services/ProductService.php';
require_once __DIR__ . '/services/Authorization.php';
require_once __DIR__ . '/services/Csrf.php';
require_once __DIR__ . '/services/AnimalService.php';

// Controllers
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/ProfileController.php';
require_once __DIR__ . '/controllers/ProductController.php';
require_once __DIR__ . '/controllers/AnimalController.php';


// ============================================
// 2. INITIALISATION DES CONTROLEURS
// ============================================

$productController = new ProductController();

$animalController = new AnimalController();


// ============================================
// 3. ROUTES AUTHENTIFICATION
// ============================================

// Inscription
Flight::route('GET /register', ['AuthController', 'showRegister']);
Flight::route('POST /register', ['AuthController', 'postRegister']);

// Validation AJAX de l'inscription
Flight::route('POST /api/validate/register', ['AuthController', 'validateRegisterAjax']);

// Connexion
Flight::route('GET /login', ['AuthController', 'showLogin']);
Flight::route('POST /login', ['AuthController', 'postLogin']);

// Déconnexion
Flight::route('POST /logout', ['AuthController', 'logout']);


// ============================================
// 4. ROUTES PROFIL UTILISATEUR
// ============================================

// Afficher le profil
Flight::route('GET /profil', function () {

    if (!Authorization::requireAuthentication()) {
        return;
    }

    ProfileController::showProfile();
});

// Afficher le formulaire de modification
Flight::route('GET /profil/modifier', function () {

    if (!Authorization::requireAuthentication()) {
        return;
    }

    ProfileController::showEditForm();
});

// Traiter la modification
Flight::route('POST /profil/modifier', function () {

    if (!Authorization::requireAuthentication()) {
        return;
    }

    ProfileController::postEditProfile();
});


// ============================================
// 5. ROUTES PRODUITS
// ============================================

Flight::route('GET /products', ['productController', 'getList']);

Flight::route(
    'GET /products/categorie/@id',
    ['productController', 'getListByCategorie']
);

Flight::route(
    'POST /products/save',
    ['productController', 'saveProduct']
);


// ============================================
// 6. ROUTE D'ACCUEIL
// ============================================

Flight::route('GET /', function () {

    if (!Authorization::requireAuthentication()) {
        return;
    }

    Flight::render('home');
});


// ============================================
// 7. ROUTES ADMINISTRATION
// ============================================

// Réservée aux administrateurs
Flight::route('GET /admin', function () {

    if (!Authorization::requireRole(['admin'])) {
        return;
    }

    echo "Bienvenue dans l'espace administrateur.";
});

// Réservée aux administrateurs et gestionnaires
Flight::route('GET /gestion', function () {

    if (!Authorization::requireRole(['admin', 'gestionnaire'])) {
        return;
    }

    echo "Bienvenue dans l'espace de gestion.";
});

// route pour recuperer les animaux
Flight::route('GET /animals', function () use ($animalController) {
    if (!Authorization::requireRole(['user', 'gestionnaire', 'admin'])) {
        return;
    }

    $animalController->showAnimals();
});

// Consulter la fiche détaillée d'un animal
Flight::route('GET /animals/@id', function ($id) use ($animalController) {

    if (!Authorization::requireRole(['user', 'gestionnaire', 'admin'])) {
        return;
    }

    $id = filter_var($id, FILTER_VALIDATE_INT);

    if ($id === false || $id <= 0) {
        Flight::halt(400, 'Identifiant invalide.');
        return;
    }

    $animalController->showAnimalDetail($id);
});

// afficher le formulaire de modification
Flight::route('GET /animals/modifier/@id', function ($id) use ($animalController) {

    if (!Authorization::requireRole(['user', 'gestionnaire', 'admin'])) {
        return;
    }

    $id = filter_var($id, FILTER_VALIDATE_INT);

    if ($id === false || $id <= 0) {
        Flight::halt(400, 'Identifiant invalide.');
        return;
    }

    $animalController->showEditForm($id);
});

// enregistrer les modifications 
Flight::route('POST /animals/modifier/@id', function ($id) use ($animalController) {

    if (!Authorization::requireRole(['user', 'gestionnaire', 'admin'])) {
        return;
    }

    $id = filter_var($id, FILTER_VALIDATE_INT);

    if ($id === false || $id <= 0) {
        Flight::halt(400, 'Identifiant invalide.');
        return;
    }

    $animalController->postEditAnimal($id);
});