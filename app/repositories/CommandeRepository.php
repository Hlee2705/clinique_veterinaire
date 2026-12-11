<?php

class CommandeRepository
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function findWithFilters(
        string $recherche = '',
        string $dateDebut = '',
        string $dateFin = '',
        int $limit = 10,
        int $offset = 0
    ): array {
        $sql = "
            SELECT
                c.id,
                c.date,
                c.total,

                u.id AS id_client,
                ui.nom,
                ui.prenom,

                a.id AS id_animal,
                a.nom AS animal,

                COUNT(lc.id) AS nombre_prescriptions

            FROM commande c

            INNER JOIN utilisateur u
                ON u.id = c.id_utilisateur

            INNER JOIN utilisateur_info ui
                ON ui.id = u.id_utilisateur_info

            INNER JOIN animal a
                ON a.id = c.id_animal

            LEFT JOIN ligne_commande lc
                ON lc.id_commande = c.id

            WHERE 1 = 1
        ";

        $parametres = [];

        if ($recherche !== '') {
            $sql .= "
                AND (
                    ui.nom LIKE :recherche
                    OR ui.prenom LIKE :recherche
                    OR u.email LIKE :recherche
                    OR (ui.nom || ' ' || ui.prenom) LIKE :recherche
                )
            ";

            $parametres['recherche'] = '%' . $recherche . '%';
        }

        // Filtrer à partir d'une date.
        if ($dateDebut !== '') {
            $sql .= " AND date(c.date) >= :dateDebut";
            $parametres['dateDebut'] = $dateDebut;
        }

        // Filtrer jusqu'à une date.
        if ($dateFin !== '') {
            $sql .= " AND date(c.date) <= :dateFin";
            $parametres['dateFin'] = $dateFin;
        }

        $sql .= "
            GROUP BY c.id
            ORDER BY c.date DESC, c.id DESC
            LIMIT :limit OFFSET :offset
        ";

        $stmt = $this->pdo->prepare($sql);

        foreach ($parametres as $cle => $valeur) {
            $stmt->bindValue(':' . $cle, $valeur, PDO::PARAM_STR);
        }

        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Compter les commandes correspondant aux filtres.
     */
    public function countWithFilters(
        string $recherche = '',
        string $dateDebut = '',
        string $dateFin = ''
    ): int {
        $sql = "
            SELECT COUNT(*)
            FROM commande c

            INNER JOIN utilisateur u
                ON u.id = c.id_utilisateur

            INNER JOIN utilisateur_info ui
                ON ui.id = u.id_utilisateur_info

            WHERE 1 = 1
        ";

        $parametres = [];

        if ($recherche !== '') {
            $sql .= "
                AND (
                    ui.nom LIKE :recherche
                    OR ui.prenom LIKE :recherche
                    OR u.email LIKE :recherche
                    OR (ui.nom || ' ' || ui.prenom) LIKE :recherche
                )
            ";

            $parametres['recherche'] = '%' . $recherche . '%';
        }

        if ($dateDebut !== '') {
            $sql .= " AND date(c.date) >= :dateDebut";
            $parametres['dateDebut'] = $dateDebut;
        }

        if ($dateFin !== '') {
            $sql .= " AND date(c.date) <= :dateFin";
            $parametres['dateFin'] = $dateFin;
        }

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($parametres);

        return (int) $stmt->fetchColumn();
    }

    public function findCatalog(): array
    {
        $sql = "
            SELECT
                p.id,
                p.nom_produit,
                p.prix,

                c.id AS id_categorie,
                c.libelle AS categorie,

                n.id AS id_nature,
                n.libelle AS nature

            FROM produit p

            INNER JOIN categorie c
                ON c.id = p.id_categorie

            INNER JOIN nature n
                ON n.id = c.id_nature

            ORDER BY n.libelle ASC, c.libelle ASC, p.nom_produit ASC
        ";

        return $this->pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findProductById(int $idProduit): array|false
    {
        $sql = "
            SELECT
                p.id,
                p.nom_produit,
                p.prix,
                c.libelle AS categorie,
                n.libelle AS nature

            FROM produit p

            INNER JOIN categorie c
                ON c.id = p.id_categorie

            INNER JOIN nature n
                ON n.id = c.id_nature

            WHERE p.id = :id
            LIMIT 1
        ";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $idProduit]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create(
        int $idClient,
        int $idAnimal,
        string $date,
        array $lignes
    ): int {
        try {
            $this->pdo->beginTransaction();

            $sql = "
                INSERT INTO commande (
                    id_utilisateur,
                    id_animal,
                    date,
                    total
                )
                VALUES (
                    :idClient,
                    :idAnimal,
                    :date,
                    0
                )
            ";

            $stmt = $this->pdo->prepare($sql);

            $stmt->execute([
                'idClient' => $idClient,
                'idAnimal' => $idAnimal,
                'date' => $date
            ]);

            $idCommande = (int) $this->pdo->lastInsertId();

            $sqlLigne = "
                INSERT INTO ligne_commande (
                    id_commande,
                    quantite,
                    prix,
                    id_produit
                )
                VALUES (
                    :idCommande,
                    :quantite,
                    :prix,
                    :idProduit
                )
            ";

            $stmtLigne = $this->pdo->prepare($sqlLigne);

            $total = 0;

            foreach ($lignes as $ligne) {
                $stmtLigne->execute([
                    'idCommande' => $idCommande,
                    'quantite' => $ligne['quantite'],
                    'prix' => $ligne['prix'],
                    'idProduit' => $ligne['id_produit']
                ]);

                $total += $ligne['quantite'] * $ligne['prix'];
            }

            $sqlTotal = "
                UPDATE commande
                SET total = :total
                WHERE id = :id
            ";

            $stmtTotal = $this->pdo->prepare($sqlTotal);

            $stmtTotal->execute([
                'total' => $total,
                'id' => $idCommande
            ]);

            $this->pdo->commit();

            return $idCommande;
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }

            throw $e;
        }
    }
}
