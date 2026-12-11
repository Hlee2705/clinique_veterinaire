<?php
class ProductRepository
{
    private PDO $pdo;

    public function __construct(?PDO $pdo = null)
    {
        $this->pdo = $pdo ?? new SQLiteDatabase();
    }

    public function findAll(): array
    {
        $sql = "SELECT * FROM produit";
        $stmt = $this->pdo->query($sql);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findByCategorie($data): array
    {
        $sql = "SELECT * FROM produit WHERE id_categorie = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$data['id_categorie']]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findAllJoinCategorie()
    {
        $sql = "SELECT p.*, c.libelle as categorie FROM produit p JOIN Categorie c ON p.id_categorie = c.id";
        $stmt = $this->pdo->query($sql);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findAllJoinCategorieByIdCategorie($data)
    {
        $sql = "SELECT p.*, c.libelle as categorie FROM produit p JOIN Categorie c ON p.id_categorie = c.id
            WHERE id_categorie = ?";
        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([$data['id_categorie']]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function save(array $data): bool
    {
        $sql = "INSERT INTO produit (nom_produit, id_categorie, prix)
            VALUES (?, ?, ?)";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            $data['nom_produit'],
            $data['id_categorie'],
            $data['prix']
        ]);
    }
}
