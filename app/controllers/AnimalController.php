<?php

class AnimalController
{
    private AnimalService $animalService;

    public function __construct()
    {
        $pdo = Flight::db();

        $animalRepository = new AnimalRepository($pdo);
        $userRepository = new UserRepository($pdo);

        $this->animalService = new AnimalService(
            $animalRepository,
            $userRepository
        );
    }

    /**
     * Afficher le formulaire d'ajout d'un animal.
     */
    public function showCreateForm(): void
    {
        if (!$this->authorize(['user', 'gestionnaire', 'admin'])) return;
        // Récupérer les espèces disponibles.
        $especes = $this->animalService->getAllEspeces();

        // Récupérer tous les utilisateurs pouvant être propriétaires.
        $utilisateurs = $this->animalService->getAllUsers();

        // Afficher le formulaire.
        Flight::render('animals/create', [
            'especes' => $especes,
            'utilisateurs' => $utilisateurs,
            'races' => [],
            'values' => [
                'nom' => '',
                'id_espece' => '',
                'id_race' => '',
                'dtn' => '',
                'poids' => '',
                'id_utilisateur' => ''
            ],
            'errors' => []
        ], 'content');
        Flight::render('layouts/main', ['title' => 'Ajouter un animal']);
    }

    /**
     * Traiter l'ajout d'un animal.
     */
    public function postCreateAnimal(): void
    {
        if (!$this->authorize(['user', 'gestionnaire', 'admin'])) return;
        // Vérifier le jeton CSRF.
        if (!Csrf::verifyToken($_POST['csrf_token'] ?? null)) {
            Flight::halt(403, 'Jeton CSRF invalide.');
            return;
        }

        // Récupérer les données du formulaire.
        $input = [
            'nom' => $_POST['nom'] ?? '',
            'id_espece' => $_POST['id_espece'] ?? '',
            'id_race' => $_POST['id_race'] ?? '',
            'dtn' => $_POST['dtn'] ?? '',
            'poids' => $_POST['poids'] ?? ''
        ];

        $idUtilisateur = filter_var(
            $_POST['id_utilisateur'] ?? null,
            FILTER_VALIDATE_INT
        );

        // Vérifier que l'identifiant du propriétaire est valide.
        if ($idUtilisateur === false || $idUtilisateur === null) {
            $result = [
                'ok' => false,
                'errors' => [
                    'id_utilisateur' => "Veuillez sélectionner un propriétaire valide."
                ],
                'values' => $input
            ];
        } else {
            // Appeler le service pour créer l'animal.
            $result = $this->animalService->createAnimal(
                $input,
                $idUtilisateur
            );
        }

        // En cas d'erreur, réafficher le formulaire.
        if (!$result['ok']) {
            $idEspece = filter_var(
                $input['id_espece'] ?? null,
                FILTER_VALIDATE_INT
            );

            $races = [];

            if ($idEspece !== false && $idEspece > 0) {
                $races = $this->animalService->getRacesByEspece($idEspece);
            }

            Flight::render('animals/create', [
                'especes' => $this->animalService->getAllEspeces(),
                'utilisateurs' => $this->animalService->getAllUsers(),
                'races' => $races,
                'values' => array_merge($input, [
                    'id_utilisateur' => $_POST['id_utilisateur'] ?? ''
                ]),
                'errors' => $result['errors']
            ], 'content');
            Flight::render('layouts/main', ['title' => 'Ajouter un animal']);

            return;
        }

        // Rediriger après l'ajout réussi.
        Flight::redirect('/animals');
    }

    /**
     * Afficher la liste des animaux avec recherche, filtres et tri.
     */
    public function showAnimals(): void
    {
        if (!$this->authorize(['user', 'gestionnaire', 'admin'])) return;

        // Récupérer les critères de recherche.
        $recherche = trim($_GET['recherche'] ?? '');

        // Récupérer les identifiants des filtres.
        $idEspece = filter_var(
            $_GET['id_espece'] ?? null,
            FILTER_VALIDATE_INT
        );

        $idRace = filter_var(
            $_GET['id_race'] ?? null,
            FILTER_VALIDATE_INT
        );

        // Écarter les identifiants invalides.
        $idEspece = ($idEspece !== false && $idEspece > 0)
            ? $idEspece
            : null;

        $idRace = ($idRace !== false && $idRace > 0)
            ? $idRace
            : null;

        // Récupérer les paramètres de tri.
        $tri = $_GET['tri'] ?? 'nom';
        $ordre = $_GET['ordre'] ?? 'ASC';

        // Récupérer les animaux selon les critères sélectionnés.
        $animaux = $this->animalService->searchAnimals(
            $recherche,
            $idEspece,
            $idRace,
            $tri,
            $ordre
        );

        // Récupérer les espèces pour le formulaire de filtrage.
        $especes = $this->animalService->getAllEspeces();

        // Récupérer les races si une espèce est sélectionnée.
        $races = $idEspece !== null
            ? $this->animalService->getRacesByEspece($idEspece)
            : [];

        Flight::render('animals/index', [
            'animaux' => $animaux,
            'especes' => $especes,
            'races' => $races,
            'recherche' => $recherche,
            'idEspece' => $idEspece,
            'idRace' => $idRace,
            'tri' => $tri,
            'ordre' => $ordre
        ], 'content');
        Flight::render('layouts/main', ['title' => 'Animaux']);
    }

    /**
     * Afficher la fiche détaillée d'un animal.
     */
    public function showAnimalDetail(string $id): void
    {
        if (!$this->authorize(['user', 'gestionnaire', 'admin'])) return;
        $id = $this->validateId($id);
        if ($id === null) return;
        $animal = $this->animalService->getAnimalById($id);

        // Vérifier si l'animal existe.
        if (!$animal) {
            Flight::halt(404, 'Animal introuvable.');
            return;
        }

        Flight::render('animals/show', [
            'animal' => $animal
        ], 'content');
        Flight::render('layouts/main', ['title' => 'Fiche animal']);
    }

    /**
     * Récupérer les races d'une espèce pour AJAX.
     */
    public function getRacesByEspece(string $id): void
    {
        if (!$this->authorize(['user', 'gestionnaire', 'admin'])) return;

        $idEspece = $this->validateId(
            $id,
            'Identifiant de l\'espèce invalide.'
        );

        if ($idEspece === null) return;

        // Récupérer les races correspondantes.
        $races = $this->animalService->getRacesByEspece($idEspece);

        $json = json_encode([
            'ok' => true,
            'races' => $races
        ]);

        header('Content-Type: application/json; charset=utf-8');

        echo $json;
        exit;
    }

    /**
     * Afficher le formulaire de modification d'un animal.
     */
    public function showEditForm(string $id): void
    {
        if (!$this->authorize(['user', 'gestionnaire', 'admin'])) return;
        $id = $this->validateId($id);
        if ($id === null) return;
        $animal = $this->animalService->getAnimalById($id);

        // Vérifier si l'animal existe.
        if (!$animal) {
            Flight::halt(404, 'Animal introuvable.');
            return;
        }

        $especes = $this->animalService->getAllEspeces();

        $races = $this->animalService->getRacesByEspece(
            (int) $animal['id_espece']
        );

        Flight::render('animals/edit', [
            'animal' => $animal,
            'especes' => $especes,
            'races' => $races
        ], 'content');
        Flight::render('layouts/main', ['title' => 'Modifier un animal']);
    }

    /**
     * Traiter la modification d'un animal.
     */
    public function postEditAnimal(string $id): void
    {
        if (!$this->authorize(['user', 'gestionnaire', 'admin'])) return;
        $id = $this->validateId($id);
        if ($id === null) return;
        // Vérifier le jeton CSRF.
        if (!Csrf::verifyToken($_POST['csrf_token'] ?? null)) {
            Flight::halt(403, 'Jeton de sécurité invalide.');
            return;
        }

        // Vérifier que l'animal existe.
        $animal = $this->animalService->getAnimalById($id);

        if (!$animal) {
            Flight::halt(404, 'Animal introuvable.');
            return;
        }

        // Envoyer les données au service pour validation et modification.
        $resultat = $this->animalService->updateAnimal($id, $_POST);

        if ($resultat['ok']) {
            // Rediriger vers la fiche de l'animal.
            Flight::redirect('/animals/' . $id);
            return;
        }

        // En cas d'erreur, conserver les données saisies.
        $idEspece = filter_var(
            $_POST['id_espece'] ?? null,
            FILTER_VALIDATE_INT
        );

        $idEspece = ($idEspece !== false && $idEspece > 0)
            ? $idEspece
            : (int) $animal['id_espece'];

        $animal['nom'] = $_POST['nom'] ?? $animal['nom'];
        $animal['id_espece'] = $idEspece;
        $animal['id_race'] = $_POST['id_race'] ?? $animal['id_race'];
        $animal['dtn'] = $_POST['dtn'] ?? $animal['dtn'];
        $animal['poids'] = $_POST['poids'] ?? $animal['poids'];

        $especes = $this->animalService->getAllEspeces();
        $races = $this->animalService->getRacesByEspece($idEspece);

        Flight::render('animals/edit', [
            'animal' => $animal,
            'especes' => $especes,
            'races' => $races,
            'errors' => $resultat['errors']
        ], 'content');
        Flight::render('layouts/main', ['title' => 'Modifier un animal']);
    }

    public function postDeleteAnimal(string $id): void
    {
        if (!$this->authorize(['gestionnaire', 'admin'])) return;
        $id = $this->validateId($id, 'Identifiant de l\'animal invalide.');
        if ($id === null) return;

        // Vérifier le jeton CSRF.
        if (!Csrf::verifyToken($_POST['csrf_token'] ?? null)) {
            Flight::halt(403, 'Jeton de sécurité invalide.');
            return;
        }

        // Demander au service de supprimer l'animal.
        $resultat = $this->animalService->deleteAnimal($id);

        if ($resultat['ok']) {
            Flight::redirect('/animals');
            return;
        }

        // En cas d'échec, afficher la fiche de l'animal avec l'erreur.
        $animal = $this->animalService->getAnimalById($id);

        if (!$animal) {
            Flight::halt(404, 'Animal introuvable.');
            return;
        }

        Flight::render('animals/show', [
            'animal' => $animal,
            'errors' => $resultat['errors']
        ], 'content');
        Flight::render('layouts/main', ['title' => 'Fiche animal']);
    }

    /**
     * Restaurer un animal supprimé logiquement.
     */
    public function postRestoreAnimal(string $id): void
    {
        // Seul l'administrateur peut restaurer un animal.
        if (!$this->authorize(['admin'])) return;

        // Vérifier l'identifiant.
        $id = $this->validateId($id, 'Identifiant de l\'animal invalide.');

        if ($id === null) return;

        // Vérifier le jeton CSRF.
        if (!Csrf::verifyToken($_POST['csrf_token'] ?? null)) {
            Flight::halt(403, 'Jeton de sécurité invalide.');
            return;
        }

        // Demander au service de restaurer l'animal.
        $resultat = $this->animalService->restoreAnimal($id);

        if ($resultat['ok']) {
            Flight::redirect('/animals');
            return;
        }

        // En cas d'échec, afficher le message d'erreur.
        Flight::halt(400, $resultat['errors']['general'] ?? "La restauration de l'animal a échoué.");
    }

    private function authorize(array $roles): bool
    {
        return Authorization::requireRole($roles);
    }

    private function validateId(string $id, string $message = 'Identifiant invalide.'): ?int
    {
        $validated = filter_var($id, FILTER_VALIDATE_INT);
        if ($validated === false || $validated <= 0) {
            Flight::halt(400, $message);
            return null;
        }
        return $validated;
    }

    /**
     * Afficher la liste des animaux supprimés.
     */
    public function showDeletedAnimals(): void
    {
        // Seul l'administrateur peut consulter les animaux supprimés.
        if (!$this->authorize(['admin'])) return;

        // Récupérer les animaux supprimés.
        $animaux = $this->animalService->getDeletedAnimals();

        // Afficher la vue.
        Flight::render('animals/deleted', [
            'animaux' => $animaux
        ], 'content');
        Flight::render('layouts/main', ['title' => 'Animaux supprimés']);
    }

    /**
     * Supprimer définitivement un animal.
     */
    public function postDeleteAnimalPermanently(string $id): void
    {
        // Seul l'administrateur peut supprimer définitivement un animal.
        if (!$this->authorize(['admin'])) return;

        // Vérifier l'identifiant.
        $id = $this->validateId(
            $id,
            'Identifiant de l\'animal invalide.'
        );

        if ($id === null) return;

        // Vérifier le jeton CSRF.
        if (!Csrf::verifyToken($_POST['csrf_token'] ?? null)) {
            Flight::halt(403, 'Jeton de sécurité invalide.');
            return;
        }

        // Demander au service de supprimer définitivement l'animal.
        $resultat = $this->animalService->deleteAnimalPermanently($id);

        if ($resultat['ok']) {
            Flight::redirect('/animals/supprimes');
            return;
        }

        // En cas d'échec, afficher le message d'erreur.
        Flight::halt(
            400,
            $resultat['errors']['general']
                ?? "La suppression définitive de l'animal a échoué."
        );
    }
}
