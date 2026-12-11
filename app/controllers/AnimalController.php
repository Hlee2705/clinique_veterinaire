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
}