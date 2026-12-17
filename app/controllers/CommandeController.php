<?php

class CommandeController
{
    private CommandeService $commandeService;
    private ClientService $clientService;
    private NatureService $natureService;

    public function __construct()
    {
        $pdo = Flight::db();

        $commandeRepository = new CommandeRepository($pdo);
        $clientRepository = new ClientRepository($pdo);
        $userRepository = new UserRepository($pdo);
        $natureRepository = new NatureRepository($pdo);

        $this->commandeService = new CommandeService(
            $commandeRepository,
            $clientRepository
        );

        $this->clientService = new ClientService(
            $clientRepository,
            $userRepository
        );

        $this->natureService = new NatureService($natureRepository);
    }

    /**
     * Afficher la liste des commandes.
     */
    public function showList(): void
    {
        $recherche = trim($_GET['recherche'] ?? '');

        $dateDebut = trim($_GET['date_debut'] ?? '');
        $dateFin = trim($_GET['date_fin'] ?? '');

        $dateDebut = $this->isValidDate($dateDebut) ? $dateDebut : '';
        $dateFin = $this->isValidDate($dateFin) ? $dateFin : '';

        if (
            $dateDebut !== ''
            && $dateFin !== ''
            && $dateDebut > $dateFin
        ) {
            $dateDebut = '';
            $dateFin = '';
        }

        $totalMin = $this->parsePrix($_GET['total_min'] ?? '');
        $totalMax = $this->parsePrix($_GET['total_max'] ?? '');

        if (
            $totalMin !== ''
            && $totalMax !== ''
            && (float) $totalMin > (float) $totalMax
        ) {
            $totalMin = '';
            $totalMax = '';
        }

        $idNature = filter_var(
            $_GET['id_nature'] ?? '',
            FILTER_VALIDATE_INT
        );

        $idNature = ($idNature !== false && $idNature > 0) ? $idNature : '';

        $page = filter_var(
            $_GET['page'] ?? 1,
            FILTER_VALIDATE_INT
        );

        $page = ($page !== false && $page > 0) ? $page : 1;

        $resultat = $this->commandeService->searchCommandes(
            [
                'recherche' => $recherche,
                'date_debut' => $dateDebut,
                'date_fin' => $dateFin,
                'total_min' => $totalMin,
                'total_max' => $totalMax,
                'id_nature' => $idNature
            ],
            $page,
            10
        );

        Flight::render('commande/index', [
            'commandes' => $resultat['commandes'],
            'total' => $resultat['total'],
            'page' => $resultat['page'],
            'totalPages' => $resultat['totalPages'],
            'recherche' => $recherche,
            'dateDebut' => $dateDebut,
            'dateFin' => $dateFin,
            'totalMin' => $totalMin,
            'totalMax' => $totalMax,
            'idNature' => $idNature,
            'natures' => $this->natureService->getAll()
        ], 'content');
        Flight::render('layouts/main', ['title' => 'Consultations']);
    }

    /**
     * Afficher le formulaire de création.
     */
    public function showCreate(): void
    {
        $clients = $this->clientService->getAllClients();
        $catalogue = $this->commandeService->getCatalog();

        $_SESSION['commande_token'] = bin2hex(random_bytes(32));

        Flight::render('commande/create', [
            'clients' => $clients,
            'animaux' => [],
            'catalogue' => $catalogue,
            'values' => [
                'id_utilisateur' => '',
                'id_animal' => '',
                'date' => date('Y-m-d\TH:i'),
                'lignes' => [
                    [
                        'id_produit' => '',
                        'quantite' => 1,
                        'prix_unitaire' => ''
                    ]
                ]
            ],
            'errors' => [],
            'token' => $_SESSION['commande_token']
        ], 'content');
        Flight::render('layouts/main', ['title' => 'Nouvelle consultation']);
    }

    /**
     * Traiter la création d'une commande.
     */
    public function postCreate(): void
    {
        $token = $_POST['submission_token'] ?? '';

        // Vérifier le jeton anti-double soumission.
        if (
            empty($_SESSION['commande_token'])
            || !is_string($token)
            || !hash_equals($_SESSION['commande_token'], $token)
        ) {
            Flight::response()->status(403);
            Flight::render('errors/403', [], 'content');
            Flight::render('layouts/main', ['title' => 'Accès interdit']);
            return;
        }

        unset($_SESSION['commande_token']);

        $input = [
            'id_utilisateur' => $_POST['id_utilisateur'] ?? '',
            'id_animal' => $_POST['id_animal'] ?? '',
            'date' => $_POST['date'] ?? '',
            'lignes' => $_POST['lignes'] ?? []
        ];

        $resultat = $this->commandeService->createCommande($input);

        if ($resultat['ok']) {
            Flight::redirect('/commandes');
            return;
        }

        $clients = $this->clientService->getAllClients();
        $catalogue = $this->commandeService->getCatalog();

        $idClient = filter_var(
            $input['id_utilisateur'],
            FILTER_VALIDATE_INT
        );

        $animaux = (
            $idClient !== false
            && $idClient > 0
        )
            ? $this->clientService->getAnimalsByClient($idClient)
            : [];

        $_SESSION['commande_token'] = bin2hex(random_bytes(32));

        Flight::render('commande/create', [
            'clients' => $clients,
            'animaux' => $animaux,
            'catalogue' => $catalogue,
            'values' => $resultat['values'],
            'errors' => $resultat['errors'],
            'token' => $_SESSION['commande_token']
        ], 'content');
        Flight::render('layouts/main', ['title' => 'Nouvelle consultation']);
    }

    /**
     * Récupérer les animaux d'un client (AJAX).
     */
    public function getAnimalsByClient(int $id): void
    {
        if ($id <= 0 || !$this->clientService->getClientById($id)) {
            Flight::response()->status(404);

            Flight::json([
                'error' => 'Client introuvable.'
            ]);

            return;
        }

        $animaux = $this->clientService->getAnimalsByClient($id);

        Flight::json($animaux);
    }

    /**
     * Normaliser un prix saisi dans un filtre ('' si invalide).
     */
    private function parsePrix(string $valeur): string
    {
        $valeur = str_replace(',', '.', trim($valeur));

        if ($valeur === '' || !is_numeric($valeur) || (float) $valeur < 0) {
            return '';
        }

        return $valeur;
    }

    /**
     * Afficher le formulaire de modification.
     */
    public function showEdit($id): void
    {
        $id = (int) $id;

        $resultat = $this->commandeService->getCommandeForEdit($id);

        if ($resultat === false) {
            Flight::response()->status(404);
            Flight::render('errors/404', [], 'content');
            Flight::render('layouts/main', ['title' => 'Page introuvable']);
            return;
        }

        $commande = $resultat['commande'];

        $_SESSION['commande_edit_token'] = bin2hex(random_bytes(32));

        Flight::render('commande/edit', [
            'idCommande' => (int) $commande['id'],
            'clients' => $this->clientService->getAllClients(),
            'animaux' => $this->clientService
                ->getAnimalsByClient((int) $commande['id_client']),
            'catalogue' => $this->commandeService->getCatalog(),
            'values' => $resultat['values'],
            'errors' => [],
            'token' => $_SESSION['commande_edit_token']
        ], 'content');
        Flight::render('layouts/main', ['title' => 'Modifier la consultation']);
    }

    /**
     * Traiter la modification d'une commande.
     */
    public function postEdit($id): void
    {
        $id = (int) $id;

        $token = $_POST['submission_token'] ?? '';

        if (
            empty($_SESSION['commande_edit_token'])
            || !is_string($token)
            || !hash_equals($_SESSION['commande_edit_token'], $token)
        ) {
            Flight::response()->status(403);
            Flight::render('errors/403', [], 'content');
            Flight::render('layouts/main', ['title' => 'Accès interdit']);
            return;
        }

        unset($_SESSION['commande_edit_token']);

        $input = [
            'id_utilisateur' => $_POST['id_utilisateur'] ?? '',
            'id_animal' => $_POST['id_animal'] ?? '',
            'date' => $_POST['date'] ?? '',
            'lignes' => $_POST['lignes'] ?? []
        ];

        $resultat = $this->commandeService->updateCommande($id, $input);

        if (!empty($resultat['notFound'])) {
            Flight::response()->status(404);
            Flight::render('errors/404', [], 'content');
            Flight::render('layouts/main', ['title' => 'Page introuvable']);
            return;
        }

        if ($resultat['ok']) {
            Flight::redirect('/commandes/' . $id);
            return;
        }

        $idClient = filter_var(
            $input['id_utilisateur'],
            FILTER_VALIDATE_INT
        );

        $animaux = (
            $idClient !== false
            && $idClient > 0
        )
            ? $this->clientService->getAnimalsByClient($idClient)
            : [];

        $_SESSION['commande_edit_token'] = bin2hex(random_bytes(32));

        Flight::render('commande/edit', [
            'idCommande' => $id,
            'clients' => $this->clientService->getAllClients(),
            'animaux' => $animaux,
            'catalogue' => $this->commandeService->getCatalog(),
            'values' => $resultat['values'],
            'errors' => $resultat['errors'],
            'token' => $_SESSION['commande_edit_token']
        ], 'content');
        Flight::render('layouts/main', ['title' => 'Modifier la consultation']);
    }

    /**
     * Vérifier le format d'une date.
     */
    private function isValidDate(string $date): bool
    {
        if ($date === '') {
            return false;
        }

        $dateObj = DateTime::createFromFormat('!Y-m-d', $date);

        return $dateObj !== false
            && $dateObj->format('Y-m-d') === $date;
    }

    /**
     * Afficher la fiche détaillée d'une consultation.
     */
    public function showDetail(int $id): void
    {
        $resultat = $this->commandeService->getCommandeDetail($id);

        if ($resultat === false) {
            Flight::response()->status(404);
            Flight::render('errors/404', [], 'content');
            Flight::render('layouts/main', ['title' => 'Page introuvable']);
            return;
        }

        Flight::render('commande/detail', [
            'commande' => $resultat['commande'],
            'lignes' => $resultat['lignes'],
            'natureCounts' => $this->natureService
                ->getPrescriptionCountsByCommande($id)
        ], 'content');
        Flight::render('layouts/main', ['title' => 'Fiche de consultation']);
    }
}
