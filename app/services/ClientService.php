<?php

class ClientService
{
    private ClientRepository $clientRepository;

    public function __construct(ClientRepository $clientRepository)
    {
        $this->clientRepository = $clientRepository;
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
}
