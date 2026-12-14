<?php

class ClientRepository
{
    private PDO $pdo;

    public function __construct(?PDO $pdo = null)
    {
        $this->pdo = $pdo ?? new SQLiteDatabase();
    }

    /**
     * Récupérer tous les clients.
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
            ORDER BY ui.nom ASC, ui.prenom ASC
        ";

        return $this->pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Rechercher un client par son identifiant.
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
            LIMIT 1
        ";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            'id' => $idClient
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Récupérer les animaux appartenant à un client.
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
     * Supprimer un client et ses informations personnelles.
     *
     * La suppression est refusée si le client possède
     * encore des animaux ou des commandes.
     */
    public function deleteClient(int $idClient): bool
    {
        try {
            $this->pdo->beginTransaction();

            // Vérifier que le client existe et récupérer
            // l'identifiant de ses informations personnelles.
            $sql = "
                SELECT
                    u.id_utilisateur_info
                FROM utilisateur u
                INNER JOIN role r
                    ON r.id = u.id_role
                WHERE u.id = :id
                  AND r.libelle = 'client'
                LIMIT 1
            ";

            $stmt = $this->pdo->prepare($sql);

            $stmt->execute([
                'id' => $idClient
            ]);

            $idInfo = $stmt->fetchColumn();

            if ($idInfo === false) {
                $this->pdo->rollBack();
                return false;
            }

            // Vérifier les relations avec les animaux.
            if ($this->hasAnimals($idClient)) {
                throw new DomainException(
                    "Impossible de supprimer ce client : il possède encore des animaux."
                );
            }

            // Vérifier les relations avec les commandes.
            if ($this->hasOrders($idClient)) {
                throw new DomainException(
                    "Impossible de supprimer ce client : il possède encore des commandes."
                );
            }

            // Supprimer le compte utilisateur.
            $sqlUser = "
                DELETE FROM utilisateur
                WHERE id = :id
            ";

            $stmtUser = $this->pdo->prepare($sqlUser);

            $stmtUser->execute([
                'id' => $idClient
            ]);

            // Supprimer les informations personnelles.
            $sqlInfo = "
                DELETE FROM utilisateur_info
                WHERE id = :idInfo
            ";

            $stmtInfo = $this->pdo->prepare($sqlInfo);

            $stmtInfo->execute([
                'idInfo' => $idInfo
            ]);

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