<?php

class NatureRepository
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Récupérer toutes les natures.
     */
    public function findAll(): array
    {
        $sql = "
            SELECT
                id,
                libelle
            FROM nature
            ORDER BY libelle ASC
        ";

        return $this->pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Compter les prescriptions d'une consultation par nature.
     */
    public function countPrescriptionsByCommande(int $idCommande): array
    {
        $sql = "
            SELECT
                n.id,
                n.libelle AS nature,
                COUNT(lc.id) AS nombre_prescriptions

            FROM ligne_commande lc

            INNER JOIN produit p
                ON p.id = lc.id_produit

            INNER JOIN categorie cat
                ON cat.id = p.id_categorie

            INNER JOIN nature n
                ON n.id = cat.id_nature

            WHERE lc.id_commande = :id

            GROUP BY n.id, n.libelle

            ORDER BY n.libelle ASC
        ";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $idCommande]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
