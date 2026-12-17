<?php

class ClientController
{
    private ClientService $clientService;
    private UserRepository $userRepository;

    public function __construct()
    {
        $pdo = Flight::db();

        $clientRepository = new ClientRepository($pdo);
        $this->userRepository = new UserRepository($pdo);

        $this->clientService = new ClientService(
            $clientRepository,
            $this->userRepository
        );
    }

    /**
     * Afficher la liste des clients.
     */
    public function showClients(): void
    {
        if (!Authorization::requireRole(['gestionnaire', 'admin'])) {
            return;
        }

        // Récupérer les paramètres de recherche et de tri.
        $recherche = trim($_GET['recherche'] ?? '');
        $tri = $_GET['tri'] ?? 'nom';
        $ordre = $_GET['ordre'] ?? 'ASC';

        // Récupérer les clients selon les critères sélectionnés.
        $clients = $this->clientService->findClients(
            $recherche,
            $tri,
            $ordre
        );

        // Transmettre les données à la vue.
        Flight::render('client/index', [
            'clients' => $clients,
            'recherche' => $recherche,
            'tri' => $tri,
            'ordre' => $ordre
        ], 'content');
        Flight::render('layouts/main', ['title' => 'Clients']);
    }

    /**
     * Afficher la fiche détaillée d'un client.
     */
    public function showClientDetail(string $id): void
    {
        // Vérifier les droits d'accès.
        if (!Authorization::requireRole(['gestionnaire', 'admin'])) {
            return;
        }

        // Vérifier l'identifiant.
        $id = filter_var($id, FILTER_VALIDATE_INT);

        if ($id === false || $id <= 0) {
            Flight::halt(400, 'Identifiant du client invalide.');
            return;
        }

        // Récupérer le client.
        $client = $this->clientService->getClientById($id);

        if (!$client) {
            Flight::halt(404, 'Client introuvable.');
            return;
        }

        // Récupérer les animaux du client.
        $animaux = $this->clientService->getAnimalsByClient($id);

        Flight::render('client/show', [
            'client' => $client,
            'animaux' => $animaux
        ], 'content');
        Flight::render('layouts/main', ['title' => 'Fiche client']);
    }

    /**
     * Afficher le formulaire de création d'un client.
     */
    public function showCreateForm(): void
    {
        // Vérifier les droits d'accès.
        if (!Authorization::requireRole(['gestionnaire', 'admin'])) {
            return;
        }

        Flight::render('client/create', [
            'values' => [
                'nom' => '',
                'prenom' => '',
                'email' => '',
                'adresse' => ''
            ],
            'errors' => []
        ], 'content');
        Flight::render('layouts/main', ['title' => 'Ajouter un client']);
    }

    /**
     * Traiter la création d'un client.
     */
    public function postCreateClient(): void
    {
        // Vérifier les droits d'accès.
        if (!Authorization::requireRole(['gestionnaire', 'admin'])) {
            return;
        }

        // Vérifier le jeton CSRF.
        if (!Csrf::verifyToken($_POST['csrf_token'] ?? null)) {
            Flight::halt(403, 'Jeton CSRF invalide.');
            return;
        }

        // Valider les données reçues.
        $resultat = Validator::validateClientCreate(
            $_POST,
            $this->userRepository
        );

        // En cas d'erreur, réafficher le formulaire.
        if (!$resultat['ok']) {
            Flight::render('client/create', [
                'values' => $resultat['values'],
                'errors' => $resultat['errors']
            ], 'content');
            Flight::render('layouts/main', ['title' => 'Ajouter un client']);

            return;
        }

        try {
            $this->clientService->createClient(
                $resultat['values']['nom'],
                $resultat['values']['prenom'],
                $resultat['values']['email'],
                $_POST['password'],
                $resultat['values']['adresse'] !== ''
                    ? $resultat['values']['adresse']
                    : null
            );

            Flight::redirect('/clients');
        } catch (Throwable $e) {
            Flight::render('client/create', [
                'values' => $resultat['values'],
                'errors' => [
                    'general' => "Une erreur est survenue lors de la création du client."
                ]
            ], 'content');
            Flight::render('layouts/main', ['title' => 'Ajouter un client']);
        }
    }

    /**
     * Afficher le formulaire de modification d'un client.
     */
    public function showEditForm(string $id): void
    {
        // Vérifier les droits d'accès.
        if (!Authorization::requireRole(['gestionnaire', 'admin'])) {
            return;
        }

        // Vérifier l'identifiant.
        $id = filter_var($id, FILTER_VALIDATE_INT);

        if ($id === false || $id <= 0) {
            Flight::halt(400, 'Identifiant du client invalide.');
            return;
        }

        // Récupérer le client.
        $client = $this->clientService->getClientById($id);

        if (!$client) {
            Flight::halt(404, 'Client introuvable.');
            return;
        }

        Flight::render('client/edit', [
            'client' => $client,
            'values' => $client,
            'errors' => []
        ], 'content');
        Flight::render('layouts/main', ['title' => 'Modifier un client']);
    }

    /**
     * Traiter la modification d'un client.
     */
    public function postEditClient(string $id): void
    {
        // Vérifier les droits d'accès.
        if (!Authorization::requireRole(['gestionnaire', 'admin'])) {
            return;
        }

        // Vérifier le jeton CSRF.
        if (!Csrf::verifyToken($_POST['csrf_token'] ?? null)) {
            Flight::halt(403, 'Jeton CSRF invalide.');
            return;
        }

        // Vérifier l'identifiant.
        $id = filter_var($id, FILTER_VALIDATE_INT);

        if ($id === false || $id <= 0) {
            Flight::halt(400, 'Identifiant du client invalide.');
            return;
        }

        // Vérifier que le client existe.
        $client = $this->clientService->getClientById($id);

        if (!$client) {
            Flight::halt(404, 'Client introuvable.');
            return;
        }

        // Valider les données reçues.
        $resultat = Validator::validateClientUpdate(
            $_POST,
            $this->userRepository,
            $id
        );

        // Réafficher le formulaire en cas d'erreur.
        if (!$resultat['ok']) {
            Flight::render('client/edit', [
                'client' => $client,
                'values' => array_merge($client, $resultat['values']),
                'errors' => $resultat['errors']
            ], 'content');
            Flight::render('layouts/main', ['title' => 'Modifier un client']);

            return;
        }

        try {
            $this->clientService->updateClient(
                $id,
                $resultat['values']['nom'],
                $resultat['values']['prenom'],
                $resultat['values']['email'],
                $resultat['values']['adresse'] !== ''
                    ? $resultat['values']['adresse']
                    : null
            );

            Flight::redirect('/clients/' . $id);
        } catch (Throwable $e) {
            Flight::render('client/edit', [
                'client' => $client,
                'values' => array_merge($client, $resultat['values']),
                'errors' => [
                    'general' => "Une erreur est survenue lors de la modification du client."
                ]
            ], 'content');
            Flight::render('layouts/main', ['title' => 'Modifier un client']);
        }
    }

    /**
     * Traiter la suppression d'un client.
     */
    public function postDeleteClient(string $id): void
    {
        // Vérifier les droits d'accès.
        if (!Authorization::requireRole(['admin'])) {
            return;
        }

        // Vérifier le jeton CSRF.
        if (!Csrf::verifyToken($_POST['csrf_token'] ?? null)) {
            Flight::halt(403, 'Jeton CSRF invalide.');
            return;
        }

        // Vérifier l'identifiant.
        $id = filter_var($id, FILTER_VALIDATE_INT);

        if ($id === false || $id <= 0) {
            Flight::halt(400, 'Identifiant du client invalide.');
            return;
        }

        // Vérifier que le client existe.
        $client = $this->clientService->getClientById($id);

        if (!$client) {
            Flight::halt(404, 'Client introuvable.');
            return;
        }

        try {
            // Demander au service de supprimer le client.
            $this->clientService->deleteClient($id);

            Flight::redirect('/clients');
        } catch (DomainException $e) {

            // Récupérer les animaux du client.
            $animaux = $this->clientService->getAnimalsByClient($id);

            Flight::render('client/show', [
                'client' => $client,
                'animaux' => $animaux,
                'erreur' => $e->getMessage()
            ], 'content');
            Flight::render('layouts/main', ['title' => 'Fiche client']);
        } catch (Throwable $e) {

            Flight::halt(
                500,
                'Une erreur est survenue lors de la suppression du client.'
            );
        }
    }

    /**
     * Restaurer un client supprimé logiquement.
     */
    public function postRestoreClient(string $id): void
    {
        // Seul l'administrateur peut restaurer un client.
        if (!Authorization::requireRole(['admin'])) return;

        // Vérifier le jeton CSRF.
        if (!Csrf::verifyToken($_POST['csrf_token'] ?? null)) {
            Flight::halt(403, 'Jeton CSRF invalide.');
            return;
        }

        // Vérifier l'identifiant.
        $id = filter_var($id, FILTER_VALIDATE_INT);

        if ($id === false || $id <= 0) {
            Flight::halt(400, 'Identifiant du client invalide.');
            return;
        }

        try {
            // Demander au service de restaurer le client.
            $this->clientService->restoreClient($id);

            Flight::redirect('/clients');
        } catch (InvalidArgumentException $e) {
            Flight::halt(404, $e->getMessage());
        } catch (Throwable $e) {
            Flight::halt(
                500,
                'Une erreur est survenue lors de la restauration du client.'
            );
        }
    }

    /**
     * Afficher la liste des clients supprimés.
     */
    public function showDeletedClients(): void
    {
        // Seul l'administrateur peut consulter les clients supprimés.
        if (!Authorization::requireRole(['admin'])) return;

        // Récupérer les clients supprimés.
        $clients = $this->clientService->getDeletedClients();

        // Afficher la vue.
        Flight::render('client/deleted', [
            'clients' => $clients
        ], 'content');
        Flight::render('layouts/main', ['title' => 'Clients supprimés']);
    }

    /**
     * Supprimer définitivement un client.
     */
    public function postDeleteClientPermanently(string $id): void
    {
        // Seul l'administrateur peut effectuer cette opération.
        if (!Authorization::requireRole(['admin'])) return;

        // Vérifier le jeton CSRF.
        if (!Csrf::verifyToken($_POST['csrf_token'] ?? null)) {
            Flight::halt(403, 'Jeton CSRF invalide.');
            return;
        }

        // Vérifier l'identifiant.
        $id = filter_var($id, FILTER_VALIDATE_INT);

        if ($id === false || $id <= 0) {
            Flight::halt(400, 'Identifiant du client invalide.');
            return;
        }

        try {
            $this->clientService->deleteClientPermanently($id);

            Flight::redirect('/clients/supprimes');
        } catch (DomainException | InvalidArgumentException $e) {
            Flight::halt(400, $e->getMessage());
        } catch (Throwable $e) {
            Flight::halt(
                500,
                'Une erreur est survenue lors de la suppression définitive du client.'
            );
        }
    }
}
