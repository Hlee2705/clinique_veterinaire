<?php

class AnimalRepository
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Récupérer tous les animaux actifs avec leur race et leur espèce.
     */
    public function findAll(): array
    {
        $sql = "
            SELECT
                a.id,
                a.nom,
                a.dtn,
                a.poids,
                r.libelle AS race,
                e.libelle AS espece
            FROM animal a
            INNER JOIN race r
                ON a.id_race = r.id
            INNER JOIN espece e
                ON r.id_espece = e.id
            WHERE a.deleted_at IS NULL
            ORDER BY a.id DESC
        ";

        $stmt = $this->pdo->query($sql);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Récupérer toutes les espèces disponibles.
     */
    public function findAllEspeces(): array
    {
        $sql = "
            SELECT id, libelle
            FROM espece
            ORDER BY libelle ASC
        ";

        $stmt = $this->pdo->query($sql);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Récupérer les races appartenant à une espèce.
     */
    public function findRacesByEspece(int $idEspece): array
    {
        $sql = "
            SELECT id, libelle
            FROM race
            WHERE id_espece = :idEspece
            ORDER BY libelle ASC
        ";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            'idEspece' => $idEspece
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Vérifier si une race appartient à une espèce.
     */
    public function raceBelongsToEspece(int $idRace, int $idEspece): bool
    {
        $sql = "
            SELECT COUNT(*)
            FROM race
            WHERE id = :idRace
            AND id_espece = :idEspece
        ";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            'idRace' => $idRace,
            'idEspece' => $idEspece
        ]);

        return (int) $stmt->fetchColumn() > 0;
    }

    /**
     * Rechercher, filtrer et trier les animaux actifs.
     */
    public function findWithFilters(
        string $recherche = '',
        ?int $idEspece = null,
        ?int $idRace = null,
        string $tri = 'nom',
        string $ordre = 'ASC'
    ): array {

        $colonnesAutorisees = [
            'nom' => 'a.nom',
            'dtn' => 'a.dtn',
            'poids' => 'a.poids'
        ];

        if (!array_key_exists($tri, $colonnesAutorisees)) {
            $tri = 'nom';
        }

        $ordre = strtoupper($ordre) === 'DESC' ? 'DESC' : 'ASC';

        $colonneTri = $colonnesAutorisees[$tri];

        $sql = "
            SELECT
                a.id,
                a.nom,
                a.dtn,
                a.poids,
                r.id AS id_race,
                r.libelle AS race,
                e.id AS id_espece,
                e.libelle AS espece
            FROM animal a
            INNER JOIN race r
                ON a.id_race = r.id
            INNER JOIN espece e
                ON r.id_espece = e.id
            WHERE a.deleted_at IS NULL
        ";

        $parametres = [];

        if ($recherche !== '') {
            $sql .= " AND a.nom LIKE :recherche";
            $parametres['recherche'] = '%' . $recherche . '%';
        }

        if ($idEspece !== null) {
            $sql .= " AND e.id = :idEspece";
            $parametres['idEspece'] = $idEspece;
        }

        if ($idRace !== null) {
            $sql .= " AND r.id = :idRace";
            $parametres['idRace'] = $idRace;
        }

        $sql .= " ORDER BY $colonneTri $ordre";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($parametres);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Récupérer un animal actif par son identifiant.
     */
    public function findById(int $id): array|false
    {
        $sql = "
            SELECT
                a.id,
                a.nom,
                a.dtn,
                a.poids,
                r.id AS id_race,
                r.libelle AS race,
                e.id AS id_espece,
                e.libelle AS espece
            FROM animal a
            INNER JOIN race r
                ON a.id_race = r.id
            INNER JOIN espece e
                ON r.id_espece = e.id
            WHERE a.id = :id
            AND a.deleted_at IS NULL
        ";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Ajouter un animal et l'associer à un propriétaire.
     */
    public function create(
        string $nom,
        int $idRace,
        ?string $dtn,
        float $poids,
        int $idUtilisateur
    ): int {
        try {
            $this->pdo->beginTransaction();

            $sql = "
                INSERT INTO animal (nom, id_race, dtn, poids)
                VALUES (:nom, :idRace, :dtn, :poids)
            ";

            $stmt = $this->pdo->prepare($sql);

            $stmt->execute([
                'nom' => $nom,
                'idRace' => $idRace,
                'dtn' => $dtn,
                'poids' => $poids
            ]);

            $idAnimal = (int) $this->pdo->lastInsertId();

            $sql = "
                INSERT INTO propriete (id_utilisateur, id_animal)
                VALUES (:idUtilisateur, :idAnimal)
            ";

            $stmt = $this->pdo->prepare($sql);

            $stmt->execute([
                'idUtilisateur' => $idUtilisateur,
                'idAnimal' => $idAnimal
            ]);

            $this->pdo->commit();

            return $idAnimal;
        } catch (PDOException $e) {

            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }

            throw $e;
        }
    }

    /**
     * Modifier les informations d'un animal.
     */
    public function update(
        int $id,
        string $nom,
        int $idRace,
        ?string $dtn,
        float $poids
    ): bool {
        $sql = "
            UPDATE animal
            SET nom = :nom,
                id_race = :idRace,
                dtn = :dtn,
                poids = :poids
            WHERE id = :id
        ";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            'id' => $id,
            'nom' => $nom,
            'idRace' => $idRace,
            'dtn' => $dtn,
            'poids' => $poids
        ]);
    }

    /**
     * Supprimer logiquement un animal.
     */
    public function delete(int $id): bool
    {
        $sql = "
            UPDATE animal
            SET deleted_at = CURRENT_TIMESTAMP
            WHERE id = :id
              AND deleted_at IS NULL
        ";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            'id' => $id
        ]);

        return $stmt->rowCount() > 0;
    }

    /**
     * Rechercher un animal supprimé par son identifiant.
     */
    public function findDeletedById(int $id): array|false
    {
        $sql = "
            SELECT *
            FROM animal
            WHERE id = :id
              AND deleted_at IS NOT NULL
        ";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            'id' => $id
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Restaurer un animal supprimé logiquement.
     */
    public function restore(int $id): bool
    {
        $sql = "
            UPDATE animal
            SET deleted_at = NULL
            WHERE id = :id
              AND deleted_at IS NOT NULL
        ";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            'id' => $id
        ]);

        return $stmt->rowCount() > 0;
    }

    /**
     * Récupérer la liste des animaux supprimés logiquement.
     */
    public function findDeletedAnimals(): array
    {
        $sql = "
            SELECT
                a.id,
                a.nom,
                a.dtn,
                a.poids,
                a.deleted_at,
                r.libelle AS race,
                e.libelle AS espece
            FROM animal a
            INNER JOIN race r ON a.id_race = r.id
            INNER JOIN espece e ON r.id_espece = e.id
            WHERE a.deleted_at IS NOT NULL
            ORDER BY a.deleted_at DESC
        ";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Vérifier si un animal possède encore des associations dans propriete.
     */
    public function hasAssociations(int $id): bool
    {
        $sql = "
            SELECT COUNT(*)
            FROM propriete
            WHERE id_animal = :id
        ";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            'id' => $id
        ]);

        return (int) $stmt->fetchColumn() > 0;
    }

    /**
     * Vérifier si un animal possède encore des commandes.
     */
    public function hasOrders(int $id): bool
    {
        $sql = "
            SELECT COUNT(*)
            FROM commande
            WHERE id_animal = :id
        ";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            'id' => $id
        ]);

        return (int) $stmt->fetchColumn() > 0;
    }

    /**
     * Supprimer définitivement un animal.
     *
     * Conditions :
     * - L'animal doit déjà être supprimé logiquement.
     * - Il ne doit avoir aucune association dans propriete.
     * - Il ne doit avoir aucune commande.
     */
    public function deletePermanently(int $id): bool
    {
        try {
            $this->pdo->beginTransaction();

            $sql = "
                DELETE FROM animal
                WHERE id = :id
                  AND deleted_at IS NOT NULL
                  AND NOT EXISTS (
                      SELECT 1
                      FROM propriete
                      WHERE propriete.id_animal = animal.id
                  )
                  AND NOT EXISTS (
                      SELECT 1
                      FROM commande
                      WHERE commande.id_animal = animal.id
                  )
            ";

            $stmt = $this->pdo->prepare($sql);

            $stmt->execute([
                'id' => $id
            ]);

            $supprime = $stmt->rowCount() > 0;

            $this->pdo->commit();

            return $supprime;
        } catch (Throwable $e) {

            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }

            throw $e;
        }
    }
}
