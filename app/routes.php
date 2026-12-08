<?php
require_once __DIR__ . '/config/database.php';

require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/services/Validator.php';
require_once __DIR__ . '/services/UserService.php';
require_once __DIR__ . '/repositories/UserRepository.php';

require_once __DIR__ . '/controllers/ProductController.php';

$productController = new ProductController();

Flight::route('GET /register', ['AuthController', 'showRegister']);
Flight::route('POST /register', ['AuthController', 'postRegister']);
Flight::route('POST /api/validate/register', ['AuthController', 'validateRegisterAjax']);

// Products
Flight::route('GET /products', ['productController', 'getList']);
Flight::route('GET /products/categorie/@id', ['productController', 'getListByCategorie']);