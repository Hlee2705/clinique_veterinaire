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
require_once __DIR__ . '/repositories/NatureRepository.php';
require_once __DIR__ . '/repositories/StatutRepository.php';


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

require_once __DIR__ . '/services/NatureService.php';


// ============================================
// CONTROLLERS
// ============================================

require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/ProfileController.php';
require_once __DIR__ . '/controllers/ProductController.php';
require_once __DIR__ . '/controllers/AnimalController.php';
require_once __DIR__ . '/controllers/ClientController.php';
require_once __DIR__ . '/controllers/CommandeController.php';


// ============================================
// 2. INITIALISATION DES CONTROLEURS
// ============================================

$productController = new ProductController();

$animalController = new AnimalController();

$clientController = new ClientController();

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
Flight::route('GET /profil', ['ProfileController', 'showProfile']);

// Afficher le formulaire de modification
Flight::route('GET /profil/modifier', ['ProfileController', 'showEditForm']);

// Traiter la modification
Flight::route('POST /profil/modifier', ['ProfileController', 'postEditProfile']);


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

Flight::route('GET /', ['ProfileController', 'showHome']);


// ============================================
// 7. ROUTES ADMINISTRATION
// ============================================

// Réservée aux administrateurs
Flight::route('GET /admin', ['ProfileController', 'showAdmin']);

// Réservée aux administrateurs et gestionnaires
Flight::route('GET /gestion', ['ProfileController', 'showManagement']);


// ============================================
// 8. ROUTES ANIMAUX
// ============================================

// Récupérer les races d'une espèce (AJAX)
Flight::route('GET /api/especes/@id/races', ['animalController', 'getRacesByEspece']);

// Afficher la liste des animaux
Flight::route('GET /animals', ['animalController', 'showAnimals']);

// Afficher la liste des animaux supprimés (admin uniquement)
Flight::route('GET /animals/supprimes', ['animalController', 'showDeletedAnimals']);

Flight::route(
    'POST /animals/supprimer-definitivement/@id',
    ['animalController', 'postDeleteAnimalPermanently']
);

// Afficher le formulaire d'ajout d'un animal
Flight::route('GET /animals/ajouter', ['animalController', 'showCreateForm']);

// Enregistrer un nouvel animal
Flight::route('POST /animals/ajouter', ['animalController', 'postCreateAnimal']);

// Consulter la fiche détaillée d'un animal
Flight::route('GET /animals/@id', ['animalController', 'showAnimalDetail']);

// Afficher le formulaire de modification
Flight::route('GET /animals/modifier/@id', ['animalController', 'showEditForm']);

// Enregistrer les modifications
Flight::route('POST /animals/modifier/@id', ['animalController', 'postEditAnimal']);

// Supprimer un animal
Flight::route('POST /animals/supprimer/@id', ['animalController', 'postDeleteAnimal']);

// Restaurer un animal supprimé logiquement
Flight::route('POST /animals/restaurer/@id', ['animalController', 'postRestoreAnimal']);


// ============================================
// 9. ROUTES CLIENTS
// ============================================

// Afficher la liste des clients
Flight::route(
    'GET /clients',
    ['clientController', 'showClients']
);

// Afficher la liste des clients supprimés (admin uniquement)
Flight::route('GET /clients/supprimes', ['clientController', 'showDeletedClients']);

// Supprimer définitivement un client (admin uniquement)
Flight::route('POST /clients/supprimer-definitivement/@id', ['clientController', 'postDeleteClientPermanently']);

// Afficher le formulaire de création
Flight::route(
    'GET /clients/ajouter',
    ['clientController', 'showCreateForm']
);

// Enregistrer un nouveau client
Flight::route(
    'POST /clients/ajouter',
    ['clientController', 'postCreateClient']
);

// Afficher le formulaire de modification
Flight::route(
    'GET /clients/modifier/@id',
    ['clientController', 'showEditForm']
);

// Enregistrer les modifications
Flight::route(
    'POST /clients/modifier/@id',
    ['clientController', 'postEditClient']
);

// Supprimer un client
Flight::route(
    'POST /clients/supprimer/@id',
    ['clientController', 'postDeleteClient']
);

// Consulter la fiche détaillée d'un client
Flight::route(
    'GET /clients/@id',
    ['clientController', 'showClientDetail']
);

// Restaurer un client supprimé logiquement
Flight::route('POST /clients/restaurer/@id', ['clientController', 'postRestoreClient']);


// ============================================
// 10. ROUTES COMMANDES / CONSULTATIONS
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

// Formulaire de modification d'une consultation
Flight::route(
    'GET /commandes/modifier/@id:[0-9]+',
    ['commandeController', 'showEdit']
);

// Enregistrement de la modification
Flight::route(
    'POST /commandes/modifier/@id:[0-9]+',
    ['commandeController', 'postEdit']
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
