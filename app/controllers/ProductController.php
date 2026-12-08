<?php

class ProductController
{

    private ProductService $productService;

    public function __construct(ProductService $productService)
    {
        $this->productService = $productService;
    }

    public function index()
    {
        $products = $this->productService->findAll();

        Flight::render('products/list', [
            'products' => $products
        ]);
    }
}
