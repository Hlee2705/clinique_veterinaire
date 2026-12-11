<?php

require_once __DIR__ . '/../repositories/ProductRepository.php';

class ProductService
{
    private ProductRepository $repo;

    public function __construct(?ProductRepository $repo = null)
    {
        $this->repo = $repo ?? new ProductRepository();
    }

    public function findAll()
    {
        return $this->repo->findAll();
    }

    public function findByCategorie($data)
    {
        return $this->repo->findByCategorie($data);
    }

    public function findAllJoinCategorie()
    {
        return $this->repo->findAllJoinCategorie();
    }

    public function findAllJoinCategorieByIdCategorie($data)
    {
        return $this->repo->findAllJoinCategorieByIdCategorie($data);
    }

    public function save($data) {
        return $this->repo->save($data);
    }
}
