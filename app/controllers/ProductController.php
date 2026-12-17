<?php
require_once __DIR__ . '/../services/ProductService.php';
require_once __DIR__ . '/../services/CategorieService.php';

class ProductController
{

    private ProductService $productService;
    private CategorieService $categorieService;

    public function __construct($app = null, ?ProductService $productService = null, ?CategorieService $categorieService = null)
    {
        if ($app instanceof ProductService) {
            $productService = $app;
        }

        $this->productService = $productService ?? new ProductService();
        $this->categorieService = $categorieService ?? new CategorieService();
    }

    public function getList()
    {
        $products = $this->productService->findAllJoinCategorie();
        $categories = $this->categorieService->findAll();

        Flight::render('product/list', [
            'products' => $products,
            'categories' => $categories
        ], 'content');
        Flight::render('layouts/main', ['title' => 'Produits & services']);
    }

    public function getListByCategorie($id)
    {
        $data['id_categorie'] = $id;
        $products = $this->productService->findAllJoinCategorieByIdCategorie($data);
        $categories = $this->categorieService->findAll();

        Flight::render('product/list', [
            'products' => $products,
            'categories' => $categories
        ], 'content');
        Flight::render('layouts/main', ['title' => 'Produits & services']);
    }

    public function saveProduct() {
        $data = Flight::request()->data->getData();

        if ($this->productService->save($data)) {
            Flight::redirect('/products');
        } else {
            Flight::redirect('/products');
            // Avec erreur
        }
    }
}
