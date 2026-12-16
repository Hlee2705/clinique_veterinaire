<?php

class ClientRepository
{
    private PDO $pdo;

    public function __construct(?PDO $pdo = null)
    {
        $this->pdo = $pdo ?? new SQLiteDatabase();
    }

    /**
     * Récupérer tous les clients actifs.
     */
    public function findAllClients(): array
    {
        $sql = "
            SELECT
                u.id,
                u.email,
                ui.nom,
                ui.prenom,
                ui.adresse
            FROM utilisateur u
            INNER JOIN utilisateur_info ui
                ON ui.id = u.id_utilisateur_info
            INNER JOIN role r
                ON r.id = u.id_role
            WHERE r.libelle = 'client'
              AND u.deleted_at IS NULL
            ORDER BY ui.nom ASC, ui.prenom ASC
        ";

        return $this->pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Rechercher un client actif par son identifiant.
     */
    public function findClientById(int $idClient): array|false
    {
        $sql = "
            SELECT
                u.id,
                u.email,
                ui.nom,
                ui.prenom,
                ui.adresse
            FROM utilisateur u
            INNER JOIN utilisateur_info ui
                ON ui.id = u.id_utilisateur_info
            INNER JOIN role r
                ON r.id = u.id_role
            WHERE u.id = :id
              AND r.libelle = 'client'
              AND u.deleted_at IS NULL
            LIMIT 1
        ";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            'id' => $idClient
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Récupérer les animaux actifs appartenant à un client.
     */
    public function findAnimalsByClient(int $idClient): array
    {
        $sql = "
            SELECT
                a.id,
                a.nom,
                a.dtn,
                a.poids,
                r.libelle AS race,
                e.libelle AS espece
            FROM propriete p
            INNER JOIN animal a
                ON a.id = p.id_animal
            INNER JOIN race r
                ON r.id = a.id_race
            INNER JOIN espece e
                ON e.id = r.id_espece
            WHERE p.id_utilisateur = :idClient
              AND a.deleted_at IS NULL
            ORDER BY a.nom ASC
        ";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            'idClient' => $idClient
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Vérifier si un client possède un animal.
     */
    public function clientOwnsAnimal(
        int $idClient,
        int $idAnimal
    ): bool {

        $sql = "
            SELECT COUNT(*)
            FROM propriete
            WHERE id_utilisateur = :idClient
              AND id_animal = :idAnimal
        ";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            'idClient' => $idClient,
            'idAnimal' => $idAnimal
        ]);

        return (int) $stmt->fetchColumn() > 0;
    }

    /**
     * Vérifier si un client possède des animaux.
     */
    public function hasAnimals(int $idClient): bool
    {
        $sql = "
            SELECT 1
            FROM propriete
            WHERE id_utilisateur = :idClient
            LIMIT 1
        ";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            'idClient' => $idClient
        ]);

        return $stmt->fetchColumn() !== false;
    }

    /**
     * Vérifier si un client possède des commandes.
     */
    public function hasOrders(int $idClient): bool
    {
        $sql = "
            SELECT 1
            FROM commande
            WHERE id_utilisateur = :idClient
            LIMIT 1
        ";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            'idClient' => $idClient
        ]);

        return $stmt->fetchColumn() !== false;
    }

    /**
     * Supprimer logiquement un client.
     *
     * Le compte est conservé dans la base de données.
     * Ses animaux, ses associations et ses commandes sont conservés.
     */
    public function deleteClient(int $idClient): bool
    {
        $sql = "
        UPDATE utilisateur
        SET deleted_at = CURRENT_TIMESTAMP
        WHERE id = :id
          AND deleted_at IS NULL
          AND id_role = (
              SELECT id
              FROM role
              WHERE libelle = 'client'
          )
    ";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            'id' => $idClient
        ]);

        return $stmt->rowCount() > 0;
    }

    /**
     * Rechercher des clients actifs par nom, prénom ou adresse e-mail.
     */
    public function searchClients(string $recherche): array
    {
        $sql = "
            SELECT
                u.id,
                u.email,
                ui.nom,
                ui.prenom,
                ui.adresse
            FROM utilisateur u
            INNER JOIN utilisateur_info ui
                ON ui.id = u.id_utilisateur_info
            INNER JOIN role r
                ON r.id = u.id_role
            WHERE r.libelle = 'client'
              AND u.deleted_at IS NULL
              AND (
                  ui.nom LIKE :recherche
                  OR ui.prenom LIKE :recherche
                  OR u.email LIKE :recherche
              )
            ORDER BY ui.nom ASC, ui.prenom ASC
        ";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            'recherche' => '%' . $recherche . '%'
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Récupérer les clients actifs avec recherche et tri.
     *
     * @param string $recherche Terme recherché (facultatif).
     * @param string $tri Critère de tri : nom, prenom ou email.
     * @param string $ordre Sens du tri : ASC ou DESC.
     */
    public function findClients(
        string $recherche = '',
        string $tri = 'nom',
        string $ordre = 'ASC'
    ): array {

        // Définir les colonnes autorisées pour le tri.
        $colonnesAutorisees = [
            'nom' => 'ui.nom',
            'prenom' => 'ui.prenom',
            'email' => 'u.email'
        ];

        // Vérifier le critère de tri.
        if (!array_key_exists($tri, $colonnesAutorisees)) {
            $tri = 'nom';
        }

        // Vérifier le sens du tri.
        $ordre = strtoupper($ordre) === 'DESC' ? 'DESC' : 'ASC';

        $colonneTri = $colonnesAutorisees[$tri];

        $sql = "
            SELECT
                u.id,
                u.email,
                ui.nom,
                ui.prenom,
                ui.adresse
            FROM utilisateur u
            INNER JOIN utilisateur_info ui
                ON ui.id = u.id_utilisateur_info
            INNER JOIN role r
                ON r.id = u.id_role
            WHERE r.libelle = 'client'
              AND u.deleted_at IS NULL
        ";

        $parametres = [];

        // Ajouter la recherche uniquement si elle est renseignée.
        if ($recherche !== '') {
            $sql .= "
                AND (
                    ui.nom LIKE :nom
                    OR ui.prenom LIKE :prenom
                    OR u.email LIKE :email
                )
            ";

            $valeurRecherche = '%' . $recherche . '%';

            $parametres = [
                'nom' => $valeurRecherche,
                'prenom' => $valeurRecherche,
                'email' => $valeurRecherche
            ];
        }

        // Ajouter le tri.
        $sql .= " ORDER BY $colonneTri $ordre";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($parametres);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Rechercher un client supprimé par son identifiant.
     */
    public function findDeletedClientById(int $idClient): array|false
    {
        $sql = "
        SELECT
            u.id,
            u.email,
            u.deleted_at,
            ui.nom,
            ui.prenom,
            ui.adresse
        FROM utilisateur u
        INNER JOIN utilisateur_info ui
            ON u.id_utilisateur_info = ui.id
        INNER JOIN role r
            ON u.id_role = r.id
        WHERE u.id = :id
          AND u.deleted_at IS NOT NULL
          AND r.libelle = 'client'
    ";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            'id' => $idClient
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Restaurer un client supprimé logiquement.
     */
    public function restoreClient(int $idClient): bool
    {
        $sql = "
        UPDATE utilisateur
        SET deleted_at = NULL
        WHERE id = :id
          AND deleted_at IS NOT NULL
          AND id_role = (
              SELECT id
              FROM role
              WHERE libelle = 'client'
          )
    ";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            'id' => $idClient
        ]);

        return $stmt->rowCount() > 0;
    }

    /**
     * Récupérer la liste des clients supprimés logiquement.
     */
    public function findDeletedClients(): array
    {
        $sql = "
        SELECT
            u.id,
            u.email,
            u.deleted_at,
            ui.nom,
            ui.prenom,
            ui.adresse
        FROM utilisateur u
        INNER JOIN utilisateur_info ui
            ON u.id_utilisateur_info = ui.id
        INNER JOIN role r
            ON u.id_role = r.id
        WHERE u.deleted_at IS NOT NULL
          AND r.libelle = 'client'
        ORDER BY u.deleted_at DESC
    ";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Supprimer définitivement un client.
     *
     * Supprime le compte utilisateur et ses informations personnelles
     * si celles-ci ne sont référencées par aucun autre utilisateur.
     */
    public function deleteClientPermanently(int $idClient): bool
    {
        try {
            $this->pdo->beginTransaction();

            // Récupérer l'identifiant des informations personnelles.
            $sql = "
            SELECT u.id_utilisateur_info
            FROM utilisateur u
            INNER JOIN role r ON r.id = u.id_role
            WHERE u.id = :id
              AND u.deleted_at IS NOT NULL
              AND r.libelle = 'client'
        ";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute(['id' => $idClient]);

            $idInfo = $stmt->fetchColumn();

            if ($idInfo === false) {
                $this->pdo->rollBack();
                return false;
            }

            // Supprimer le compte utilisateur.
            $sql = "
            DELETE FROM utilisateur
            WHERE id = :id
              AND deleted_at IS NOT NULL
              AND id_role = (
                  SELECT id FROM role WHERE libelle = 'client'
              )
        ";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute(['id' => $idClient]);

            if ($stmt->rowCount() === 0) {
                $this->pdo->rollBack();
                return false;
            }

            // Supprimer les informations personnelles uniquement
            // si aucun autre utilisateur ne les utilise.
            if ($idInfo !== null) {
                $sql = "
                DELETE FROM utilisateur_info
                WHERE id = :idInfo
                  AND NOT EXISTS (
                      SELECT 1
                      FROM utilisateur
                      WHERE id_utilisateur_info = :idInfo
                  )
            ";

                $stmt = $this->pdo->prepare($sql);
                $stmt->execute(['idInfo' => $idInfo]);
            }

            $this->pdo->commit();

            return true;
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }

            throw $e;
        }
    }
}
