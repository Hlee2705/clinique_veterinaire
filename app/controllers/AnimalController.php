<?php

class AnimalController
{
    private AnimalService $animalService;

    public function __construct()
    {
        $animalRepository = new AnimalRepository(Flight::db());

        $this->animalService = new AnimalService($animalRepository);
    }

    /**
     * Afficher la liste des animaux avec recherche et filtres.
     */
    public function showAnimals(): void
    {
        // Récupérer les critères de recherche.
        $recherche = trim($_GET['recherche'] ?? '');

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

        // Récupérer les animaux correspondant aux critères.
        $animaux = $this->animalService->searchAnimals(
            $recherche,
            $idEspece,
            $idRace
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
            'idRace' => $idRace
        ]);
    }

    /**
     * Afficher la fiche détaillée d'un animal.
     */
    public function showAnimalDetail(int $id): void
    {
        $animal = $this->animalService->getAnimalById($id);

        // Vérifier si l'animal existe.
        if (!$animal) {
            Flight::halt(404, 'Animal introuvable.');
            return;
        }

        Flight::render('animals/show', [
            'animal' => $animal
        ]);
    }

    /**
     * Afficher le formulaire de modification d'un animal.
     */
    public function showEditForm(int $id): void
    {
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
        ]);
    }

    /**
     * Traiter la modification d'un animal.
     */
    public function postEditAnimal(int $id): void
    {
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
        ]);
    }
}
