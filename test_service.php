<?php

require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/app/bootstrap.php';
require_once __DIR__ . '/app/repositories/UserRepository.php';
require_once __DIR__ . '/app/services/UserService.php';

$userRepository = new UserRepository(Flight::db());

$userService = new UserService($userRepository);

try {
    $id = $userService->register(
        'Test',
        'Utilisateur',
        'test@gmail.com',
        'Test123456',
        'Antananarivo'
    );

    echo "Utilisateur créé avec succès !\n";
    echo "Identifiant : " . $id . "\n";

} catch (InvalidArgumentException | RuntimeException $e) {
    echo "Erreur : " . $e->getMessage() . "\n";
}