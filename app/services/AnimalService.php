<?php

class AnimalService
{
    private AnimalRepository $animalRepository;

    private UserRepository $userRepository;

    public function __construct(
        AnimalRepository $animalRepository,
        UserRepository $userRepository
    ) {
        $this->animalRepository = $animalRepository;
        $this->userRepository = $userRepository;
    }

    /**
     * Récupérer tous les animaux.
     */
    public function getAllAnimals(): array
    {
        return $this->animalRepository->findAll();
    }

    /**
     * Rechercher, filtrer et trier les animaux.
     */
    public function searchAnimals(
        string $recherche = '',
        ?int $idEspece = null,
        ?int $idRace = null,
        string $tri = 'nom',
        string $ordre = 'ASC'
    ): array {
        return $this->animalRepository->findWithFilters(
            $recherche,
            $idEspece,
            $idRace,
            $tri,
            $ordre
        );
    }

    /**
     * Récupérer un animal par son identifiant.
     */
    public function getAnimalById(int $id): array|false
    {
        return $this->animalRepository->findById($id);
    }

    /**
     * Récupérer les espèces disponibles.
     */
    public function getAllEspeces(): array
    {
        return $this->animalRepository->findAllEspeces();
    }

    /**
     * Récupérer les races d'une espèce.
     */
    public function getRacesByEspece(int $idEspece): array
    {
        if ($idEspece <= 0) {
            return [];
        }

        return $this->animalRepository->findRacesByEspece($idEspece);
    }

    /**
     * Valider les informations d'un animal.
     */
    private function validateAnimal(array $input): array
    {
        $errors = [];

        $nom = trim($input['nom'] ?? '');

        $idEspece = filter_var(
            $input['id_espece'] ?? null,
            FILTER_VALIDATE_INT
        );

        $idRace = filter_var(
            $input['id_race'] ?? null,
            FILTER_VALIDATE_INT
        );

        $dtn = trim($input['dtn'] ?? '');
        $poids = $input['poids'] ?? null;

        // Validation du nom
        if ($nom === '') {
            $errors['nom'] = "Le nom de l'animal est obligatoire.";
        }

        // Validation de l'espèce
        if ($idEspece === false || $idEspece <= 0) {
            $errors['id_espece'] = "Veuillez sélectionner une espèce valide.";
        }

        // Validation de la race
        if ($idRace === false || $idRace <= 0) {
            $errors['id_race'] = "Veuillez sélectionner une race valide.";
        } elseif (
            $idEspece !== false &&
            $idEspece > 0 &&
            !$this->animalRepository->raceBelongsToEspece($idRace, $idEspece)
        ) {
            $errors['id_race'] = "Cette race ne correspond pas à l'espèce sélectionnée.";
        }

        // Validation de la date de naissance
        if ($dtn !== '') {
            $date = DateTime::createFromFormat('!Y-m-d', $dtn);

            if (!$date || $date->format('Y-m-d') !== $dtn) {
                $errors['dtn'] = "La date de naissance est invalide.";
            } elseif ($dtn > date('Y-m-d')) {
                $errors['dtn'] = "La date de naissance ne peut pas être future.";
            }
        }

        // Validation du poids
        if (!is_numeric($poids) || (float) $poids <= 0) {
            $errors['poids'] = "Le poids doit être un nombre supérieur à zéro.";
        }

        return [
            'ok' => empty($errors),
            'errors' => $errors,
            'values' => [
                'nom' => $nom,
                'id_espece' => $idEspece,
                'id_race' => $idRace,
                'dtn' => $dtn !== '' ? $dtn : null,
                'poids' => is_numeric($poids) ? (float) $poids : null
            ]
        ];
    }

    /**
     * Ajouter un animal et l'associer à un propriétaire.
     */
    public function createAnimal(array $input, int $idUtilisateur): array
    {
        $validation = $this->validateAnimal($input);

        if (!$validation['ok']) {
            return $validation;
        }

        if ($idUtilisateur <= 0) {
            return [
                'ok' => false,
                'errors' => [
                    'id_utilisateur' => "Le propriétaire sélectionné est invalide."
                ],
                'values' => $validation['values']
            ];
        }

        // Vérifier si le propriétaire existe réellement.
        $utilisateur = $this->userRepository->findById($idUtilisateur);

        if ($utilisateur === false) {
            return [
                'ok' => false,
                'errors' => [
                    'id_utilisateur' => "L'utilisateur sélectionné n'existe pas."
                ],
                'values' => $validation['values']
            ];
        }

        try {
            $idAnimal = $this->animalRepository->create(
                $validation['values']['nom'],
                $validation['values']['id_race'],
                $validation['values']['dtn'],
                $validation['values']['poids'],
                $idUtilisateur
            );

            return [
                'ok' => true,
                'id' => $idAnimal,
                'errors' => [],
                'values' => $validation['values']
            ];
        } catch (PDOException $e) {
            return [
                'ok' => false,
                'errors' => [
                    'general' => "Une erreur est survenue lors de l'ajout de l'animal."
                ],
                'values' => $validation['values']
            ];
        }
    }

    /**
     * Récupérer tous les utilisateurs pouvant être propriétaires.
     */
    public function getAllUsers(): array
    {
        return $this->userRepository->findAll();
    }

    /**
     * Modifier un animal.
     */
    public function updateAnimal(int $id, array $input): array
    {
        if ($id <= 0 || !$this->animalRepository->findById($id)) {
            return [
                'ok' => false,
                'errors' => [
                    'general' => "L'animal demandé n'existe pas."
                ],
                'values' => $input
            ];
        }

        $validation = $this->validateAnimal($input);

        if (!$validation['ok']) {
            return $validation;
        }

        try {
            $this->animalRepository->update(
                $id,
                $validation['values']['nom'],
                $validation['values']['id_race'],
                $validation['values']['dtn'],
                $validation['values']['poids']
            );

            return [
                'ok' => true,
                'errors' => [],
                'values' => $validation['values']
            ];
        } catch (PDOException $e) {
            return [
                'ok' => false,
                'errors' => [
                    'general' => "Une erreur est survenue lors de la modification de l'animal."
                ],
                'values' => $validation['values']
            ];
        }
    }

    /**
     * Supprimer logiquement un animal.
     */
    public function deleteAnimal(int $id): array
    {
        if ($id <= 0 || !$this->animalRepository->findById($id)) {
            return [
                'ok' => false,
                'errors' => [
                    'general' => "L'animal demandé n'existe pas."
                ]
            ];
        }

        try {
            $supprime = $this->animalRepository->delete($id);

            return [
                'ok' => $supprime,
                'errors' => $supprime
                    ? []
                    : ['general' => "La suppression de l'animal a échoué."]
            ];
        } catch (RuntimeException $e) {
            return [
                'ok' => false,
                'errors' => [
                    'general' => $e->getMessage()
                ]
            ];
        } catch (PDOException $e) {
            return [
                'ok' => false,
                'errors' => [
                    'general' => "Une erreur est survenue lors de la suppression de l'animal."
                ]
            ];
        }
    }

    /**
     * Restaurer un animal supprimé logiquement.
     */
    public function restoreAnimal(int $id): array
    {
        if ($id <= 0) {
            return [
                'ok' => false,
                'errors' => [
                    'general' => "Identifiant de l'animal invalide."
                ]
            ];
        }

        if (!$this->animalRepository->findDeletedById($id)) {
            return [
                'ok' => false,
                'errors' => [
                    'general' => "L'animal demandé n'existe pas ou n'est pas supprimé."
                ]
            ];
        }

        try {
            $restaure = $this->animalRepository->restore($id);

            return [
                'ok' => $restaure,
                'errors' => $restaure
                    ? []
                    : ['general' => "La restauration de l'animal a échoué."]
            ];
        } catch (PDOException $e) {
            return [
                'ok' => false,
                'errors' => [
                    'general' => "Une erreur est survenue lors de la restauration de l'animal."
                ]
            ];
        }
    }

    /**
     * Récupérer la liste des animaux supprimés.
     */
    public function getDeletedAnimals(): array
    {
        return $this->animalRepository->findDeletedAnimals();
    }

    /**
     * Supprimer définitivement un animal.
     */
    public function deleteAnimalPermanently(int $id): array
    {
        // Vérifier l'identifiant.
        if ($id <= 0) {
            return [
                'ok' => false,
                'errors' => [
                    'general' => "Identifiant de l'animal invalide."
                ]
            ];
        }

        // Vérifier que l'animal existe et qu'il est supprimé logiquement.
        $animal = $this->animalRepository->findDeletedById($id);

        if ($animal === false) {
            return [
                'ok' => false,
                'errors' => [
                    'general' => "L'animal demandé n'existe pas ou n'est pas supprimé."
                ]
            ];
        }

        // Vérifier les associations avec les propriétaires.
        if ($this->animalRepository->hasAssociations($id)) {
            return [
                'ok' => false,
                'errors' => [
                    'general' => "Impossible de supprimer définitivement cet animal : il possède encore des associations avec des propriétaires."
                ]
            ];
        }

        // Vérifier les commandes.
        if ($this->animalRepository->hasOrders($id)) {
            return [
                'ok' => false,
                'errors' => [
                    'general' => "Impossible de supprimer définitivement cet animal : il possède encore des commandes."
                ]
            ];
        }

        try {
            $supprime = $this->animalRepository->deletePermanently($id);

            return [
                'ok' => $supprime,
                'errors' => $supprime
                    ? []
                    : [
                        'general' => "La suppression définitive de l'animal a échoué."
                    ]
            ];
        } catch (PDOException $e) {
            return [
                'ok' => false,
                'errors' => [
                    'general' => "Une erreur est survenue lors de la suppression définitive de l'animal."
                ]
            ];
        } catch (Throwable $e) {
            return [
                'ok' => false,
                'errors' => [
                    'general' => "Une erreur inattendue est survenue lors de la suppression définitive de l'animal."
                ]
            ];
        }
    }
}
