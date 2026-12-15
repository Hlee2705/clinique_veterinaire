<?php

class StatutRepository
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Récupérer tous les statuts.
     */
    public function findAll(): array
    {
        $sql = "
            SELECT
                id,
                code,
                libelle
            FROM statut
            ORDER BY id ASC
        ";

        return $this->pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Récupérer un statut par son identifiant.
     */
    public function findById(int $id): array|false
    {
        $stmt = $this->pdo->prepare("
            SELECT id, code, libelle
            FROM statut
            WHERE id = :id
            LIMIT 1
        ");

        $stmt->execute(['id' => $id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Récupérer un statut par son code (draft, validated...).
     */
    public function findByCode(string $code): array|false
    {
        $stmt = $this->pdo->prepare("
            SELECT id, code, libelle
            FROM statut
            WHERE code = :code
            LIMIT 1
        ");

        $stmt->execute(['code' => $code]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Historique des changements de statut d'une consultation.
     */
    public function findHistoryByCommande(int $idCommande): array
    {
        $stmt = $this->pdo->prepare("
            SELECT
                h.id,
                h.date_changement,
                sa.libelle AS statut_ancien,
                sn.libelle AS statut_nouveau

            FROM historique_statut h

            LEFT JOIN statut sa
                ON sa.id = h.id_statut_ancien

            INNER JOIN statut sn
                ON sn.id = h.id_statut_nouveau

            WHERE h.id_commande = :id

            ORDER BY h.date_changement DESC, h.id DESC
        ");

        $stmt->execute(['id' => $idCommande]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Enregistrer un changement de statut dans l'historique.
     */
    public function addHistory(
        int $idCommande,
        ?int $idStatutAncien,
        int $idStatutNouveau
    ): void {
        $stmt = $this->pdo->prepare("
            INSERT INTO historique_statut (
                id_commande,
                id_statut_ancien,
                id_statut_nouveau
            )
            VALUES (
                :idCommande,
                :ancien,
                :nouveau
            )
        ");

        $stmt->execute([
            'idCommande' => $idCommande,
            'ancien' => $idStatutAncien,
            'nouveau' => $idStatutNouveau
        ]);
    }
}
