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
}
