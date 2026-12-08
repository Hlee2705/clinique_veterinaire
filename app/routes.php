<?php

// Charger les dépendances
require_once __DIR__ . '/repositories/UserRepository.php';
require_once __DIR__ . '/services/Validator.php';
require_once __DIR__ . '/services/UserService.php';

// Charger les contrôleurs
require_once __DIR__ . '/controllers/AuthController.php';


// ========================================
// ROUTES D'AUTHENTIFICATION
// ========================================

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