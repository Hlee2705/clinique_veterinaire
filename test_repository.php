<?php

require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/app/bootstrap.php';
require_once __DIR__ . '/app/repositories/UserRepository.php';

// Initialiser le repository
$userRepository = new UserRepository(Flight::db());

// Tester findByEmail()
echo "===== RECHERCHE PAR EMAIL =====\n";

$user = $userRepository->findByEmail('admin@clinique.mg');

print_r($user);

// Tester findById()
echo "\n===== RECHERCHE PAR ID =====\n";

$user = $userRepository->findById(1);

print_r($user);

// Tester findAll()
echo "\n===== LISTE DES UTILISATEURS =====\n";

$users = $userRepository->findAll();

print_r($users);

// Tester emailExists()
echo "\n===== VERIFICATION EMAIL =====\n";

var_dump($userRepository->emailExists('admin@clinique.mg'));
var_dump($userRepository->emailExists('inconnu@gmail.com'));