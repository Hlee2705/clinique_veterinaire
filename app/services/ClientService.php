<?php

require_once __DIR__ . '/../repositories/ClientRepository.php';
require_once __DIR__ . '/../repositories/UserRepository.php';
require_once __DIR__ . '/UserService.php';

class ClientService
{
    private ClientRepository $clientRepository;
    private UserRepository $userRepository;

    public function __construct(
        ClientRepository $clientRepository,
        UserRepository $userRepository
    ) {
        $this->clientRepository = $clientRepository;
        $this->userRepository = $userRepository;
    }

    /**
     * Récupérer tous les clients.
     */
    public function getAllClients(): array
    {
        return $this->clientRepository->findAllClients();
    }

    /**
     * Récupérer un client par son identifiant.
     */
    public function getClientById(int $id): array|false
    {
        if ($id <= 0) {
            return false;
        }

        return $this->clientRepository->findClientById($id);
    }

    /**
     * Récupérer les animaux d'un client.
     */
    public function getAnimalsByClient(int $idClient): array
    {
        if ($idClient <= 0) {
            return [];
        }

        return $this->clientRepository->findAnimalsByClient($idClient);
    }

    /**
     * Créer un nouveau client.
     */
    public function createClient(
        string $nom,
        string $prenom,
        string $email,
        string $password,
        ?string $adresse = null
    ): int {

        $userService = new UserService($this->userRepository);

        return $userService->register(
            $nom,
            $prenom,
            $email,
            $password,
            $adresse
        );
    }

    /**
     * Modifier les informations d'un client.
     */
    public function updateClient(
        int $idClient,
        string $nom,
        string $prenom,
        string $email,
        ?string $adresse = null
    ): bool {

        if ($idClient <= 0) {
            throw new InvalidArgumentException(
                "Identifiant du client invalide."
            );
        }

        // Vérifier que le client existe.
        $client = $this->clientRepository->findClientById($idClient);

        if ($client === false) {
            throw new InvalidArgumentException(
                "Ce client n'existe pas."
            );
        }

        // Nettoyer les données.
        $nom = trim($nom);
        $prenom = trim($prenom);
        $email = trim($email);
        $adresse = $adresse !== null ? trim($adresse) : null;

        // Vérifier les champs obligatoires.
        if ($nom === '' || $prenom === '' || $email === '') {
            throw new InvalidArgumentException(
                "Le nom, le prénom et l'adresse email sont obligatoires."
            );
        }

        // Vérifier le format de l'adresse email.
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException(
                "L'adresse email n'est pas valide."
            );
        }

        // Vérifier que l'email n'est pas utilisé par un autre compte.
        if (
            $this->userRepository->emailExistsForAnotherUser(
                $email,
                $idClient
            )
        ) {
            throw new InvalidArgumentException(
                "Cette adresse email est déjà utilisée."
            );
        }

        // Modifier les informations.
        return $this->userRepository->update(
            $idClient,
            $nom,
            $prenom,
            $email,
            $adresse
        );
    }

    /**
     * Supprimer un client.
     */
    public function deleteClient(int $idClient): bool
    {
        if ($idClient <= 0) {
            throw new InvalidArgumentException(
                "Identifiant du client invalide."
            );
        }

        // Vérifier que le client existe.
        $client = $this->clientRepository->findClientById($idClient);

        if ($client === false) {
            throw new InvalidArgumentException(
                "Ce client n'existe pas."
            );
        }

        return $this->clientRepository->deleteClient($idClient);
    }

    /**
     * Rechercher des clients par nom, prénom ou adresse e-mail.
     */
    public function searchClients(string $recherche): array
    {
        return $this->clientRepository->searchClients($recherche);
    }

    /**
     * Récupérer les clients avec recherche et tri.
     */
    public function findClients(
        string $recherche = '',
        string $tri = 'nom',
        string $ordre = 'ASC'
    ): array {
        return $this->clientRepository->findClients(
            $recherche,
            $tri,
            $ordre
        );
    }

    /**
     * Restaurer un client supprimé logiquement.
     */
    public function restoreClient(int $idClient): bool
    {
        if ($idClient <= 0) {
            throw new InvalidArgumentException("Identifiant du client invalide.");
        }

        // Vérifier que le client existe et qu'il est supprimé.
        $client = $this->clientRepository->findDeletedClientById($idClient);

        if ($client === false) {
            throw new InvalidArgumentException(
                "Ce client n'existe pas ou n'est pas supprimé."
            );
        }

        return $this->clientRepository->restoreClient($idClient);
    }

    /**
     * Récupérer la liste des clients supprimés.
     */
    public function getDeletedClients(): array
    {
        return $this->clientRepository->findDeletedClients();
    }

    /**
     * Supprimer définitivement un client.
     */
    public function deleteClientPermanently(int $idClient): bool
    {
        if ($idClient <= 0) {
            throw new InvalidArgumentException("Identifiant du client invalide.");
        }

        // Vérifier que le client est bien supprimé logiquement.
        $client = $this->clientRepository->findDeletedClientById($idClient);

        if ($client === false) {
            throw new InvalidArgumentException(
                "Ce client n'existe pas ou n'est pas supprimé."
            );
        }

        // Vérifier que le client ne possède aucun animal.
        if ($this->clientRepository->hasAnimals($idClient)) {
            throw new DomainException(
                "Impossible de supprimer définitivement ce client : il possède encore des animaux associés."
            );
        }

        // Vérifier que le client ne possède aucune commande.
        if ($this->clientRepository->hasOrders($idClient)) {
            throw new DomainException(
                "Impossible de supprimer définitivement ce client : il possède encore des commandes."
            );
        }

        // Effectuer la suppression définitive.
        return $this->clientRepository->deleteClientPermanently($idClient);
    }
}
