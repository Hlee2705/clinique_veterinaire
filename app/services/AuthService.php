<?php

require_once __DIR__ . '/../repositories/UserRepository.php';

class AuthService{
    private UserRepository $userRepository;

    public function __construct(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    // verifier les identifiants d'un utilisateur
    public function login(string $email, string $password): array{
        $email = trim($email);

        // verifier les champs obligatoires
        if(empty($email) || empty($password)){
            throw new InvalidArgumentException(
                "L'adresse email et le mot de passe sont obligatoires."
            );
        }

        // verifier le format de l'adresse email
        if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
            throw new InvalidArgumentException(
                "L'adresse email n'est pas valide."
            );
        }

        // rechercher l'utilisateur 
        $user = $this->userRepository->findByEmail($email);

        if ($user === false) {
            throw new InvalidArgumentException(
                "Adresse email ou mot de passe incorrect."
            );
        }

        // verifier le mot de passe 
        if(!password_verify($password, $user['mdp'])){
            throw new InvalidArgumentException(
                "Adresse email ou mot de passe incorrect."
            );
        }

        return $user;
    }
}