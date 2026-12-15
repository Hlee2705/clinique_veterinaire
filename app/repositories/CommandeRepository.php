
<?php

class CommandeRepository
{
    private PDO $pdo;
    private const FROM_CLAUSE = "
        FROM commande c

        INNER JOIN utilisateur u
            ON u.id = c.id_utilisateur

        INNER JOIN utilisateur_info ui
            ON ui.id = u.id_utilisateur_info

        INNER JOIN animal a
            ON a.id = c.id_animal
    ";

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Rechercher les commandes avec filtres et pagination.
     */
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
                c.total AS total_commande,

                u.id AS id_client,
                ui.nom,
                ui.prenom,

                a.id AS id_animal,
                a.nom AS animal,

                COALESCE(lc.nombre_prescriptions, 0) AS nombre_prescriptions,
                COALESCE(lc.total_prescriptions, 0) AS total_prescriptions

            FROM commande c

            INNER JOIN utilisateur u
                ON u.id = c.id_utilisateur

            INNER JOIN utilisateur_info ui
                ON ui.id = u.id_utilisateur_info

            INNER JOIN animal a
                ON a.id = c.id_animal

            LEFT JOIN (
                SELECT
                    id_commande,
                    COUNT(*) AS nombre_prescriptions,
                    SUM(quantite * prix_unitaire) AS total_prescriptions
                FROM ligne_commande
                GROUP BY id_commande
            ) lc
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

    /**
     * Récupérer le catalogue des produits.
     */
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

    /**
     * Récupérer un produit par son identifiant.
     */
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

    /**
     * Créer une commande et ses lignes de prescription.
     */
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
                    prix_unitaire,
                    id_produit
                )
                VALUES (
                    :idCommande,
                    :quantite,
                    :prixUnitaire,
                    :idProduit
                )
            ";

            $stmtLigne = $this->pdo->prepare($sqlLigne);

            $total = 0;

            foreach ($lignes as $ligne) {
                $stmtLigne->execute([
                    'idCommande' => $idCommande,
                    'quantite' => $ligne['quantite'],
                    'prixUnitaire' => $ligne['prix_unitaire'],
                    'idProduit' => $ligne['id_produit']
                ]);

                $total += $ligne['quantite'] * $ligne['prix_unitaire'];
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

    /**
     * Récupérer les détails d'une consultation par son identifiant.
     *
     * Retourne false si la consultation n'existe pas.
     */
    public function findDetailById(int $id): array|false
    {
        // 1. Informations générales de la consultation.
        $sqlCommande = "
        SELECT
            c.id,
            c.date,
            c.total AS total_commande,

            u.id AS id_client,
            u.email,

            ui.nom,
            ui.prenom,

            a.id AS id_animal,
            a.nom AS animal

        FROM commande c

        INNER JOIN utilisateur u
            ON u.id = c.id_utilisateur

        INNER JOIN utilisateur_info ui
            ON ui.id = u.id_utilisateur_info

        INNER JOIN animal a
            ON a.id = c.id_animal

        WHERE c.id = :id

        LIMIT 1
    ";

        $stmt = $this->pdo->prepare($sqlCommande);

        $stmt->execute([
            'id' => $id
        ]);

        $commande = $stmt->fetch(PDO::FETCH_ASSOC);

        // La consultation n'existe pas.
        if (!$commande) {
            return false;
        }

        // 2. Récupérer les prescriptions.
        $sqlLignes = "
        SELECT
            lc.id,
            lc.quantite,
            lc.prix_unitaire,

            (lc.quantite * lc.prix_unitaire) AS total_ligne,

            p.id AS id_produit,
            p.nom_produit,

            cat.libelle AS categorie,
            n.libelle AS nature

        FROM ligne_commande lc

        INNER JOIN produit p
            ON p.id = lc.id_produit

        INNER JOIN categorie cat
            ON cat.id = p.id_categorie

        INNER JOIN nature n
            ON n.id = cat.id_nature

        WHERE lc.id_commande = :id

        ORDER BY lc.id ASC
    ";

        $stmtLignes = $this->pdo->prepare($sqlLignes);

        $stmtLignes->execute([
            'id' => $id
        ]);

        $lignes = $stmtLignes->fetchAll(PDO::FETCH_ASSOC);

        // 3. Retourner la consultation et ses prescriptions.
        return [
            'commande' => $commande,
            'lignes' => $lignes
        ];
    }
}
