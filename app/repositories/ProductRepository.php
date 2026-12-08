<?php
class ProductRepository {
  private $pdo;
  public function __construct(PDO $pdo) { $this->pdo = $pdo; }

    public function findAll(): array {
        $sql = "SELECT * FROM product";
        $stmt = $this->pdo->query($sql);
    
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findByCategorie($data): array {
        $sql = "SELECT * FROM product WHERE id_categorie = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$data['id_categorie']]);
    
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
