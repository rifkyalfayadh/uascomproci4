<?php

namespace App\Controllers;

use App\Models\ProductModel;

class Product extends BaseController
{
    private ProductModel $productModel;

    public function __construct()
    {
        $this->productModel = new ProductModel();
    }

    // Halaman katalog produk (frontend)
    public function index()
    {
        $data = [
            'title'    => 'Katalog Produk',
            'products' => $this->productModel->getActiveProducts(),
        ];

        return view('frontend/products', $data);
    }

    // Halaman detail produk (frontend)
    public function detail($id)
    {
        $product = $this->productModel->find((int) $id);

        if (!$product || $product['status'] !== 'aktif') {
            return redirect()->to('/products')->with('error', 'Produk tidak ditemukan');
        }

        $data = [
            'title'   => $product['nama'],
            'product' => $product,
        ];

        return view('frontend/product_detail', $data);
    }
}
