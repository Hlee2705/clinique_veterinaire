<?php
class ClientRepository
{
    private PDO $pdo;

    public function __construct(?PDO $pdo = null)
    {
        $this->pdo = $pdo ?? new SQLiteDatabase();
    }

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
        WHERE r.libelle IN ('client')
        ORDER BY ui.nom ASC, ui.prenom ASC
    ";

        return $this->pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Récupérer un client par son identifiant.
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
          AND r.libelle IN ('client')
        LIMIT 1
    ";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $idClient]);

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
        $stmt->execute(['idClient' => $idClient]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Vérifier qu'un animal appartient à un client.
     */
    public function clientOwnsAnimal(int $idClient, int $idAnimal): bool
    {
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
}
