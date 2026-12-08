<?php
require_once __DIR__ . '/../services/ProductService.php';

class ProductController
{

    private ProductService $productService;

    public function __construct($app = null)
    {
        $this->productService = ($app instanceof ProductService) ? $app : new ProductService();
    }

    public function index()
    {
        $products = $this->productService->findAllJoinCategorie();

        Flight::render('product/list', [
            'products' => $products
        ]);
    }
}
