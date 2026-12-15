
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
     * Construire les conditions de filtre (partagées par la liste et le comptage).
     *
     * Filtres : recherche, date_debut, date_fin, total_min, total_max, id_nature
     */
    private function buildFilters(array $filtres): array
    {
        $sql = '';
        $parametres = [];

        // Recherche textuelle : client, email, animal, produit prescrit.
        $recherche = $filtres['recherche'] ?? '';

        if ($recherche !== '') {
            $sql .= "
                AND (
                    ui.nom LIKE :recherche
                    OR ui.prenom LIKE :recherche
                    OR (ui.nom || ' ' || ui.prenom) LIKE :recherche
                    OR (ui.prenom || ' ' || ui.nom) LIKE :recherche
                    OR u.email LIKE :recherche
                    OR a.nom LIKE :recherche
                    OR EXISTS (
                        SELECT 1
                        FROM ligne_commande lc_r
                        INNER JOIN produit p_r
                            ON p_r.id = lc_r.id_produit
                        WHERE lc_r.id_commande = c.id
                            AND p_r.nom_produit LIKE :recherche
                    )
                )
            ";

            $parametres['recherche'] = '%' . $recherche . '%';
        }

        // Dates.
        if (($filtres['date_debut'] ?? '') !== '') {
            $sql .= " AND date(c.date) >= :dateDebut";
            $parametres['dateDebut'] = $filtres['date_debut'];
        }

        if (($filtres['date_fin'] ?? '') !== '') {
            $sql .= " AND date(c.date) <= :dateFin";
            $parametres['dateFin'] = $filtres['date_fin'];
        }

        // Total de la consultation (= total des prescriptions).
        if (($filtres['total_min'] ?? '') !== '') {
            $sql .= " AND c.total >= CAST(:totalMin AS REAL)";
            $parametres['totalMin'] = (string) $filtres['total_min'];
        }

        if (($filtres['total_max'] ?? '') !== '') {
            $sql .= " AND c.total <= CAST(:totalMax AS REAL)";
            $parametres['totalMax'] = (string) $filtres['total_max'];
        }

        // Nature : au moins une prescription de cette nature.
        if (($filtres['id_nature'] ?? '') !== '') {
            $sql .= "
                AND EXISTS (
                    SELECT 1
                    FROM ligne_commande lc_n
                    INNER JOIN produit p_n
                        ON p_n.id = lc_n.id_produit
                    INNER JOIN categorie cat_n
                        ON cat_n.id = p_n.id_categorie
                    WHERE lc_n.id_commande = c.id
                        AND cat_n.id_nature = :idNature
                )
            ";

            $parametres['idNature'] = (int) $filtres['id_nature'];
        }

        return [$sql, $parametres];
    }

    /**
     * Lier les paramètres de filtre à une requête préparée.
     */
    private function bindParametres(PDOStatement $stmt, array $parametres): void
    {
        foreach ($parametres as $cle => $valeur) {
            $stmt->bindValue(
                ':' . $cle,
                $valeur,
                is_int($valeur) ? PDO::PARAM_INT : PDO::PARAM_STR
            );
        }
    }

    /**
     * Rechercher les commandes avec filtres et pagination.
     */
    public function findWithFilters(
        array $filtres = [],
        int $limit = 10,
        int $offset = 0
    ): array {
        [$conditions, $parametres] = $this->buildFilters($filtres);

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

                COALESCE(lc.nombre_prescriptions, 0) AS nombre_prescriptions
            "
            . self::FROM_CLAUSE . "

            LEFT JOIN (
                SELECT
                    id_commande,
                    COUNT(*) AS nombre_prescriptions
                FROM ligne_commande
                GROUP BY id_commande
            ) lc
                ON lc.id_commande = c.id

            WHERE 1 = 1
            " . $conditions . "

            ORDER BY c.date DESC, c.id DESC
            LIMIT :limit OFFSET :offset
        ";

        $stmt = $this->pdo->prepare($sql);

        $this->bindParametres($stmt, $parametres);

        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Compter les commandes correspondant aux filtres.
     */
    public function countWithFilters(array $filtres = []): int
    {
        [$conditions, $parametres] = $this->buildFilters($filtres);

        $sql = "
            SELECT COUNT(*)
            " . self::FROM_CLAUSE . "
            WHERE 1 = 1
            " . $conditions;

        $stmt = $this->pdo->prepare($sql);

        $this->bindParametres($stmt, $parametres);

        $stmt->execute();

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
     * Modifier une commande et ses lignes.
     *
     * - ligne avec id_ligne existant  -> mise à jour
     * - ligne sans id_ligne           -> insertion
     * - ligne existante non envoyée   -> suppression
     */
    public function update(
        int $id,
        int $idClient,
        int $idAnimal,
        string $date,
        array $lignes
    ): void {
        try {
            $this->pdo->beginTransaction();

            // 1. Informations générales.
            $stmt = $this->pdo->prepare("
                UPDATE commande
                SET
                    id_utilisateur = :idClient,
                    id_animal = :idAnimal,
                    date = :date
                WHERE id = :id
            ");

            $stmt->execute([
                'idClient' => $idClient,
                'idAnimal' => $idAnimal,
                'date' => $date,
                'id' => $id
            ]);

            // 2. Lignes actuellement enregistrées.
            $stmtExistantes = $this->pdo->prepare("
                SELECT id
                FROM ligne_commande
                WHERE id_commande = :id
            ");

            $stmtExistantes->execute(['id' => $id]);

            $idsExistants = array_map(
                'intval',
                $stmtExistantes->fetchAll(PDO::FETCH_COLUMN)
            );

            $stmtUpdate = $this->pdo->prepare("
                UPDATE ligne_commande
                SET
                    quantite = :quantite,
                    prix_unitaire = :prixUnitaire,
                    id_produit = :idProduit
                WHERE id = :idLigne
                    AND id_commande = :idCommande
            ");

            $stmtInsert = $this->pdo->prepare("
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
            ");

            $idsConserves = [];
            $total = 0;

            // 3. Mise à jour / insertion.
            foreach ($lignes as $ligne) {
                $idLigne = $ligne['id_ligne'] ?? null;

                if ($idLigne !== null && in_array($idLigne, $idsExistants, true)) {
                    $stmtUpdate->execute([
                        'quantite' => $ligne['quantite'],
                        'prixUnitaire' => $ligne['prix_unitaire'],
                        'idProduit' => $ligne['id_produit'],
                        'idLigne' => $idLigne,
                        'idCommande' => $id
                    ]);

                    $idsConserves[] = $idLigne;
                } else {
                    $stmtInsert->execute([
                        'idCommande' => $id,
                        'quantite' => $ligne['quantite'],
                        'prixUnitaire' => $ligne['prix_unitaire'],
                        'idProduit' => $ligne['id_produit']
                    ]);
                }

                $total += $ligne['quantite'] * $ligne['prix_unitaire'];
            }

            // 4. Suppression des lignes retirées du formulaire.
            $stmtDelete = $this->pdo->prepare("
                DELETE FROM ligne_commande
                WHERE id = :idLigne
                    AND id_commande = :idCommande
            ");

            foreach (array_diff($idsExistants, $idsConserves) as $idLigne) {
                $stmtDelete->execute([
                    'idLigne' => $idLigne,
                    'idCommande' => $id
                ]);
            }

            // 5. Recalcul du total.
            $stmtTotal = $this->pdo->prepare("
                UPDATE commande
                SET total = :total
                WHERE id = :id
            ");

            $stmtTotal->execute([
                'total' => $total,
                'id' => $id
            ]);

            $this->pdo->commit();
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
