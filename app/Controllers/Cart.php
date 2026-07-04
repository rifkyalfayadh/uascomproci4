<?php

namespace App\Controllers;

use App\Models\ProductModel;

class Cart extends BaseController
{
    private ProductModel $productModel;

    public function __construct()
    {
        $this->productModel = new ProductModel();
    }

    /**
     * Tampilkan isi keranjang belanja
     */
    public function index()
    {
        $cart = session()->get('cart') ?? [];
        $total = 0;

        foreach ($cart as $item) {
            $total += $item['harga'] * $item['jumlah'];
        }

        $data = [
            'title' => 'Keranjang Belanja',
            'cart' => $cart,
            'total' => $total,
        ];

        return view('frontend/cart', $data);
    }

    /**
     * Tambah produk ke keranjang
     */
    public function add($productId)
    {
        $product = $this->productModel->find((int) $productId);

        if (!$product) {
            return redirect()->to('/products')->with('error', 'Produk tidak ditemukan');
        }

        if ($product['status'] !== 'aktif') {
            return redirect()->to('/products')->with('error', 'Produk tidak tersedia');
        }

        if ($product['stok'] <= 0) {
            return redirect()->to('/products')->with('error', 'Stok produk habis');
        }

        $cart = session()->get('cart') ?? [];
        $jumlah = $this->request->getPost('jumlah') ?? 1;

        // Cek jika produk sudah ada di cart
        if (isset($cart[$productId])) {
            $cart[$productId]['jumlah'] += (int) $jumlah;
            
            // Cek jika jumlah melebihi stok
            if ($cart[$productId]['jumlah'] > $product['stok']) {
                $cart[$productId]['jumlah'] = $product['stok'];
                return redirect()->to('/cart')->with('warning', 'Jumlah melebihi stok tersedia');
            }
        } else {
            $cart[$productId] = [
                'id' => $product['id'],
                'nama' => $product['nama'],
                'deskripsi' => $product['deskripsi'],
                'harga' => $product['harga'],
                'kategori' => $product['kategori'],
                'stok' => $product['stok'],
                'jumlah' => min((int) $jumlah, $product['stok']),
            ];
        }

        session()->set('cart', $cart);

        return redirect()->to('/cart')->with('success', 'Produk ditambahkan ke keranjang');
    }

    /**
     * Update jumlah produk di keranjang
     */
    public function update()
    {
        $cart = session()->get('cart') ?? [];
        $jumlahItems = $this->request->getPost('jumlah');

        foreach ($jumlahItems as $productId => $jumlah) {
            if (isset($cart[$productId])) {
                $product = $this->productModel->find((int) $productId);
                
                if ($product) {
                    $cart[$productId]['jumlah'] = min((int) $jumlah, $product['stok']);
                    
                    // Hapus jika jumlah 0
                    if ($cart[$productId]['jumlah'] <= 0) {
                        unset($cart[$productId]);
                    }
                }
            }
        }

        session()->set('cart', $cart);

        return redirect()->to('/cart')->with('success', 'Keranjang diperbarui');
    }

    /**
     * Hapus produk dari keranjang
     */
    public function remove($productId)
    {
        $cart = session()->get('cart') ?? [];

        if (isset($cart[$productId])) {
            unset($cart[$productId]);
            session()->set('cart', $cart);
            return redirect()->to('/cart')->with('success', 'Produk dihapus dari keranjang');
        }

        return redirect()->to('/cart')->with('error', 'Produk tidak ditemukan di keranjang');
    }

    /**
     * Kosongkan keranjang
     */
    public function clear()
    {
        session()->remove('cart');
        return redirect()->to('/cart')->with('success', 'Keranjang dikosongkan');
    }

    /**
     * Dapatkan total item di keranjang
     */
    public static function getCartCount(): int
    {
        $cart = session()->get('cart') ?? [];
        return count($cart);
    }

    /**
     * Dapatkan total harga di keranjang
     */
    public static function getCartTotal(): float
    {
        $cart = session()->get('cart') ?? [];
        $total = 0;

        foreach ($cart as $item) {
            $total += $item['harga'] * $item['jumlah'];
        }

        return $total;
    }
}
