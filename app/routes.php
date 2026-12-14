<?php

// ============================================
// 1. CHARGEMENT DES DEPENDANCES
// ============================================

// Configuration
require_once __DIR__ . '/config/database.php';


// ============================================
// REPOSITORIES
// ============================================

require_once __DIR__ . '/repositories/UserRepository.php';
require_once __DIR__ . '/repositories/AnimalRepository.php';
require_once __DIR__ . '/repositories/ClientRepository.php';
require_once __DIR__ . '/repositories/CommandeRepository.php';
require_once __DIR__ . '/repositories/CategorieRepository.php';
require_once __DIR__ . '/repositories/ProductRepository.php';


// ============================================
// SERVICES
// ============================================

require_once __DIR__ . '/services/Authorization.php';
require_once __DIR__ . '/services/Csrf.php';

require_once __DIR__ . '/services/Validator.php';
require_once __DIR__ . '/services/UserService.php';
require_once __DIR__ . '/services/AuthService.php';

require_once __DIR__ . '/services/CategorieService.php';
require_once __DIR__ . '/services/ProductService.php';

require_once __DIR__ . '/services/AnimalService.php';
require_once __DIR__ . '/services/ClientService.php';
require_once __DIR__ . '/services/CommandeService.php';


// ============================================
// CONTROLLERS
// ============================================

require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/ProfileController.php';
require_once __DIR__ . '/controllers/ProductController.php';
require_once __DIR__ . '/controllers/AnimalController.php';
require_once __DIR__ . '/controllers/CommandeController.php';


// ============================================
// 2. INITIALISATION DES CONTROLEURS
// ============================================

$productController = new ProductController();

$animalController = new AnimalController();

$commandeController = new CommandeController();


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


// ============================================
// 8. ROUTES ANIMAUX
// ============================================

// Récupérer les races d'une espèce (AJAX)
Flight::route('GET /api/especes/@id/races', function ($id) use ($animalController) {

    if (!Authorization::requireRole(['user', 'gestionnaire', 'admin'])) {
        return;
    }

    $id = filter_var($id, FILTER_VALIDATE_INT);

    if ($id === false || $id <= 0) {
        Flight::halt(400, 'Identifiant de l\'espèce invalide.');
        return;
    }

    $_GET['id_espece'] = $id;

    $animalController->getRacesByEspece();
});

// Afficher la liste des animaux
Flight::route('GET /animals', function () use ($animalController) {

    if (!Authorization::requireRole(['user', 'gestionnaire', 'admin'])) {
        return;
    }

    $animalController->showAnimals();
});


// Afficher le formulaire d'ajout d'un animal
Flight::route('GET /animals/ajouter', function () use ($animalController) {

    if (!Authorization::requireRole(['user', 'gestionnaire', 'admin'])) {
        return;
    }

    $animalController->showCreateForm();
});


// Enregistrer un nouvel animal
Flight::route('POST /animals/ajouter', function () use ($animalController) {

    if (!Authorization::requireRole(['user', 'gestionnaire', 'admin'])) {
        return;
    }

    $animalController->postCreateAnimal();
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


// Afficher le formulaire de modification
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


// Enregistrer les modifications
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

Flight::route('POST /animals/supprimer/@id', function ($id) use ($animalController) {

    if (!Authorization::requireRole(['gestionnaire', 'admin'])) {
        return;
    }

    $id = filter_var($id, FILTER_VALIDATE_INT);

    if ($id === false || $id <= 0) {
        Flight::halt(400, 'Identifiant de l\'animal invalide.');
        return;
    }

    $animalController->postDeleteAnimal($id);
});


// ============================================
// 9. ROUTES COMMANDES / CONSULTATIONS
// ============================================

// Liste des consultations
Flight::route(
    'GET /commandes',
    ['commandeController', 'showList']
);

// Formulaire de nouvelle consultation
Flight::route(
    'GET /commandes/nouvelle',
    ['commandeController', 'showCreate']
);

// Enregistrement d'une consultation
Flight::route(
    'POST /commandes/nouvelle',
    ['commandeController', 'postCreate']
);

// Consulter la fiche détaillée d'une consultation.
Flight::route(
    'GET /commandes/@id',
    function ($id) use ($commandeController) {

        // if (!Authorization::requireRole([
        //     'user',
        //     'gestionnaire',
        //     'admin'
        // ])) {
        //     return;
        // }

        // $id = filter_var(
        //     $id,
        //     FILTER_VALIDATE_INT
        // );

        // if ($id === false || $id <= 0) {
        //     Flight::halt(400, 'Identifiant invalide.');
        //     return;
        // }

        $commandeController->showDetail($id);
    }
);

// Récupération AJAX des animaux d'un client
Flight::route(
    'GET /api/clients/@id/animaux',
    ['commandeController', 'getAnimalsByClient']
);
