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
        ]);
    }

    public function getListByCategorie($id)
    {
        $products = $this->productService->findAllJoinCategorieByIdCategorie($id);
        $categories = $this->categorieService->findAll();

        Flight::render('product/list', [
            'products' => $products,
            'categories' => $categories
        ]);
    }
}
