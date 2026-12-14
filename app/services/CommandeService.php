
<?php

class CommandeService
{
    private CommandeRepository $commandeRepository;
    private ClientRepository $clientRepository;

    public function __construct(
        CommandeRepository $commandeRepository,
        ClientRepository $clientRepository
    ) {
        $this->commandeRepository = $commandeRepository;
        $this->clientRepository = $clientRepository;
    }

    /**
     * Rechercher les commandes avec filtres et pagination.
     */
    public function searchCommandes(
        string $recherche,
        string $dateDebut,
        string $dateFin,
        int $page = 1,
        int $limit = 10
    ): array {
        $page = max(1, $page);
        $limit = max(1, $limit);

        $total = $this->commandeRepository->countWithFilters(
            $recherche,
            $dateDebut,
            $dateFin
        );

        $totalPages = max(1, (int) ceil($total / $limit));

        if ($page > $totalPages) {
            $page = $totalPages;
        }

        $offset = ($page - 1) * $limit;

        $commandes = $this->commandeRepository->findWithFilters(
            $recherche,
            $dateDebut,
            $dateFin,
            $limit,
            $offset
        );

        return [
            'commandes' => $commandes,
            'total' => $total,
            'page' => $page,
            'limit' => $limit,
            'totalPages' => $totalPages
        ];
    }

    /**
     * Récupérer le catalogue des produits et services.
     */
    public function getCatalog(): array
    {
        return $this->commandeRepository->findCatalog();
    }

    /**
     * Vérifier le format d'une date.
     */
    private function isValidDate(string $date): bool
    {
        $dateObj = DateTime::createFromFormat('!Y-m-d', $date);

        return $dateObj !== false
            && $dateObj->format('Y-m-d') === $date;
    }

    /**
     * Vérifier le format d'une date et heure.
     */
    private function isValidDateTime(string $date): bool
    {
        $dateObj = DateTime::createFromFormat('!Y-m-d\TH:i', $date);

        return $dateObj !== false
            && $dateObj->format('Y-m-d\TH:i') === $date;
    }

    /**
     * Créer une commande et ses prescriptions.
     */
    public function createCommande(array $input): array
    {
        $errors = [];

        $idClient = filter_var(
            $input['id_utilisateur'] ?? null,
            FILTER_VALIDATE_INT
        );

        $idAnimal = filter_var(
            $input['id_animal'] ?? null,
            FILTER_VALIDATE_INT
        );

        $date = trim($input['date'] ?? '');

        $lignesInput = $input['lignes'] ?? [];

        if (!is_array($lignesInput)) {
            $lignesInput = [];
        }

        $values = [
            'id_utilisateur' => $idClient !== false ? $idClient : '',
            'id_animal' => $idAnimal !== false ? $idAnimal : '',
            'date' => $date,
            'lignes' => $lignesInput
        ];

        // Vérifier le client.
        if ($idClient === false || $idClient <= 0) {
            $errors['id_utilisateur'] =
                "Veuillez sélectionner un client valide.";
        } elseif (!$this->clientRepository->findClientById($idClient)) {
            $errors['id_utilisateur'] =
                "Le client sélectionné n'existe pas.";
        }

        // Vérifier l'animal.
        if ($idAnimal === false || $idAnimal <= 0) {
            $errors['id_animal'] =
                "Veuillez sélectionner un animal valide.";
        } elseif (
            $idClient !== false
            && $idClient > 0
            && !$this->clientRepository->clientOwnsAnimal($idClient, $idAnimal)
        ) {
            $errors['id_animal'] =
                "Cet animal n'appartient pas au client sélectionné.";
        }

        // Vérifier la date de consultation.
        if ($date === '') {
            $errors['date'] =
                "La date de consultation est obligatoire.";
        } elseif (!$this->isValidDateTime($date)) {
            $errors['date'] =
                "La date de consultation est invalide.";
        } else {
            $dateSaisie = DateTime::createFromFormat('!Y-m-d\TH:i', $date);
            $maintenant = new DateTime();

            if ($dateSaisie > $maintenant) {
                $errors['date'] =
                    "La date de consultation ne peut pas être future.";
            }
        }

        // Vérifier les prescriptions.
        if (empty($lignesInput)) {
            $errors['lignes'] =
                "Ajoutez au moins une prescription.";
        }

        $lignesValidees = [];

        foreach ($lignesInput as $index => $ligne) {
            if (!is_array($ligne)) {
                $errors['lignes'][$index]['general'] =
                    "Cette ligne est invalide.";
                continue;
            }

            $idProduit = filter_var(
                $ligne['id_produit'] ?? null,
                FILTER_VALIDATE_INT
            );

            $quantite = filter_var(
                $ligne['quantite'] ?? null,
                FILTER_VALIDATE_INT
            );

            $prixSaisi = trim((string) ($ligne['prix_unitaire'] ?? ''));

            // Vérifier le produit ou service.
            if ($idProduit === false || $idProduit <= 0) {
                $errors['lignes'][$index]['id_produit'] =
                    "Veuillez sélectionner un produit ou un service.";
                continue;
            }

            $produit = $this->commandeRepository->findProductById($idProduit);

            if (!$produit) {
                $errors['lignes'][$index]['id_produit'] =
                    "Le produit ou service sélectionné n'existe pas.";
                continue;
            }

            // Vérifier la quantité.
            if (
                $quantite === false
                || $quantite < 1
                || $quantite > 9999
            ) {
                $errors['lignes'][$index]['quantite'] =
                    "La quantité doit être un entier entre 1 et 9999.";
                continue;
            }

            // Vérifier le prix unitaire.
            if ($prixSaisi === '') {
                $prixUnitaire = (float) $produit['prix'];
            } elseif (
                !is_numeric($prixSaisi)
                || (float) $prixSaisi < 0
                || (float) $prixSaisi > 999999999.99
            ) {
                $errors['lignes'][$index]['prix_unitaire'] =
                    "Le prix unitaire doit être un nombre positif ou nul.";
                continue;
            } else {
                $prixUnitaire = (float) $prixSaisi;
            }

            // Préparer la ligne validée.
            $lignesValidees[] = [
                'id_produit' => $idProduit,
                'quantite' => $quantite,
                'prix_unitaire' => $prixUnitaire
            ];
        }

        // Retourner les erreurs éventuelles.
        if (!empty($errors)) {
            return [
                'ok' => false,
                'errors' => $errors,
                'values' => $values
            ];
        }

        try {
            $dateObj = DateTime::createFromFormat(
                '!Y-m-d\TH:i',
                $date
            );

            $dateSql = $dateObj->format('Y-m-d H:i:s');

            $idCommande = $this->commandeRepository->create(
                $idClient,
                $idAnimal,
                $dateSql,
                $lignesValidees
            );

            return [
                'ok' => true,
                'id' => $idCommande,
                'errors' => [],
                'values' => $values
            ];
        } catch (Throwable $e) {
            return [
                'ok' => false,
                'errors' => [
                    'general' =>
                    "Une erreur est survenue lors de l'enregistrement de la consultation."
                ],
                'values' => $values
            ];
        }
    }

    /**
     * Récupérer tous les clients.
     */
    public function getAllClients(): array
    {
        return $this->clientRepository->findAllClients();
    }

    /**
     * Récupérer les animaux d'un client.
     */
    public function getAnimalsByClient(int $idClient): array
    {
        return $this->clientRepository->findAnimalsByClient($idClient);
    }

    /**
     * Récupérer une consultation et ses prescriptions.
     */
    public function getCommandeDetail(int $id): array|false
    {
        if ($id <= 0) {
            return false;
        }

        return $this->commandeRepository->findDetailById($id);
    }
}
