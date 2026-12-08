<?php

require_once __DIR__ . '/../repositories/UserRepository.php';

class UserService
{
    private UserRepository $userRepository;

    public function __construct(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    /**
     * Inscrire un nouvel utilisateur.
     */
    public function register(
        string $nom,
        string $prenom,
        string $email,
        string $password,
        ?string $adresse = null
    ): int {

        // Nettoyer les données
        $nom = trim($nom);
        $prenom = trim($prenom);
        $email = trim($email);
        $adresse = $adresse !== null ? trim($adresse) : null;

        // Vérifier les champs obligatoires
        if (
            empty($nom) ||
            empty($prenom) ||
            empty($email) ||
            empty($password)
        ) {
            throw new InvalidArgumentException(
                "Tous les champs obligatoires doivent être remplis."
            );
        }

        // Vérifier le format de l'adresse email
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException(
                "L'adresse email n'est pas valide."
            );
        }

        // Vérifier si l'email existe déjà
        if ($this->userRepository->emailExists($email)) {
            throw new InvalidArgumentException(
                "Cette adresse email est déjà utilisée."
            );
        }

        // Vérifier la longueur du mot de passe
        if (strlen($password) < 8) {
            throw new InvalidArgumentException(
                "Le mot de passe doit contenir au moins 8 caractères."
            );
        }

        // Récupérer le rôle client
        $idRole = $this->userRepository->findRoleIdByLabel('client');

        if ($idRole === false) {
            throw new RuntimeException(
                "Le rôle client n'existe pas dans la base de données."
            );
        }

        // Hacher le mot de passe
        $hash = password_hash($password, PASSWORD_DEFAULT);

        if ($hash === false) {
            throw new RuntimeException(
                "Impossible de sécuriser le mot de passe."
            );
        }

        // Créer l'utilisateur
        return $this->userRepository->create(
            $nom,
            $prenom,
            $email,
            $hash,
            $adresse,
            $idRole
        );
    }
}