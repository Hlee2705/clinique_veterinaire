<?php

require_once __DIR__ . '/../repositories/CategorieRepository.php';

class CategorieService
{
    private CategorieRepository $repo;

    public function __construct(?CategorieRepository $repo = null)
    {
        $this->repo = $repo ?? new CategorieRepository();
    }

    public function findAll()
    {
        return $this->repo->findAll();
    }

    public function findById($id)
    {
        return $this->repo->findById($id);
    }
}
