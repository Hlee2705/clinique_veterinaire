<?php
class ProductService {
  private $repo;
  public function __construct(ProductRepository $repo) { $this->repo = $repo; }

  public function findAll() {
    return $this->repo->findAll();
  }

  public function findByCategorie($data) {
    return $this->repo->findByCategorie($data);
  }
}
