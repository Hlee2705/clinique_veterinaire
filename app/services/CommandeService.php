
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
     *
     * Filtres : recherche, date_debut, date_fin, total_min, total_max, id_nature
     */
    public function searchCommandes(
        array $filtres,
        int $page = 1,
        int $limit = 10
    ): array {
        $page = max(1, $page);
        $limit = max(1, $limit);

        $total = $this->commandeRepository->countWithFilters($filtres);

        $totalPages = max(1, (int) ceil($total / $limit));

        if ($page > $totalPages) {
            $page = $totalPages;
        }

        $offset = ($page - 1) * $limit;

        $commandes = $this->commandeRepository->findWithFilters(
            $filtres,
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
     * Valider les données d'une consultation (création et modification).
     */
    private function validateCommandeInput(array $input): array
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
        $idsLignesVus = [];

        foreach ($lignesInput as $index => $ligne) {
            if (!is_array($ligne)) {
                $errors['lignes'][$index]['general'] =
                    "Cette ligne est invalide.";
                continue;
            }

            // Identifiant de la ligne existante (modification uniquement).
            $idLigne = filter_var(
                $ligne['id_ligne'] ?? null,
                FILTER_VALIDATE_INT
            );

            $idLigne = ($idLigne !== false && $idLigne > 0) ? $idLigne : null;

            if ($idLigne !== null) {
                if (in_array($idLigne, $idsLignesVus, true)) {
                    $errors['lignes'][$index]['general'] =
                        "Cette ligne est en double.";
                    continue;
                }

                $idsLignesVus[] = $idLigne;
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

            // Vérifier le prix unitaire (facultatif).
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
                'id_ligne' => $idLigne,
                'id_produit' => $idProduit,
                'quantite' => $quantite,
                'prix_unitaire' => $prixUnitaire
            ];
        }

        // Date au format SQL (seulement si aucune erreur de date).
        $dateSql = '';

        if (!isset($errors['date'])) {
            $dateSql = DateTime::createFromFormat('!Y-m-d\TH:i', $date)
                ->format('Y-m-d H:i:s');
        }

        return [
            'errors' => $errors,
            'values' => $values,
            'idClient' => $idClient,
            'idAnimal' => $idAnimal,
            'dateSql' => $dateSql,
            'lignes' => $lignesValidees
        ];
    }

    /**
     * Créer une commande et ses prescriptions.
     */
    public function createCommande(array $input): array
    {
        $v = $this->validateCommandeInput($input);

        if (!empty($v['errors'])) {
            return [
                'ok' => false,
                'errors' => $v['errors'],
                'values' => $v['values']
            ];
        }

        try {
            $idCommande = $this->commandeRepository->create(
                $v['idClient'],
                $v['idAnimal'],
                $v['dateSql'],
                $v['lignes']
            );

            return [
                'ok' => true,
                'id' => $idCommande,
                'errors' => [],
                'values' => $v['values']
            ];
        } catch (Throwable $e) {
            return [
                'ok' => false,
                'errors' => [
                    'general' =>
                    "Une erreur est survenue lors de l'enregistrement de la consultation."
                ],
                'values' => $v['values']
            ];
        }
    }

    /**
     * Modifier une commande et ses prescriptions.
     */
    public function updateCommande(int $id, array $input): array
    {
        if ($id <= 0 || !$this->commandeRepository->findDetailById($id)) {
            return [
                'ok' => false,
                'notFound' => true,
                'errors' => [],
                'values' => []
            ];
        }

        $v = $this->validateCommandeInput($input);

        if (!empty($v['errors'])) {
            return [
                'ok' => false,
                'errors' => $v['errors'],
                'values' => $v['values']
            ];
        }

        try {
            $this->commandeRepository->update(
                $id,
                $v['idClient'],
                $v['idAnimal'],
                $v['dateSql'],
                $v['lignes']
            );

            return [
                'ok' => true,
                'id' => $id,
                'errors' => [],
                'values' => $v['values']
            ];
        } catch (Throwable $e) {
            return [
                'ok' => false,
                'errors' => [
                    'general' =>
                    "Une erreur est survenue lors de la modification de la consultation."
                ],
                'values' => $v['values']
            ];
        }
    }

    /**
     * Récupérer une consultation prête à pré-remplir le formulaire de modification.
     */
    public function getCommandeForEdit(int $id): array|false
    {
        $detail = $this->getCommandeDetail($id);

        if ($detail === false) {
            return false;
        }

        $commande = $detail['commande'];
        $lignes = [];

        foreach ($detail['lignes'] as $ligne) {
            $lignes[] = [
                'id_ligne' => (int) $ligne['id'],
                'id_produit' => (int) $ligne['id_produit'],
                'quantite' => (int) $ligne['quantite'],
                'prix_unitaire' => $ligne['prix_unitaire']
            ];
        }

        return [
            'commande' => $commande,
            'values' => [
                'id_utilisateur' => (int) $commande['id_client'],
                'id_animal' => (int) $commande['id_animal'],
                'date' => date('Y-m-d\TH:i', strtotime($commande['date'])),
                'lignes' => $lignes
            ]
        ];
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
