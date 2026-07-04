<?php

namespace App\Controllers;

use App\Models\OrderModel;
use App\Models\OrderDetailModel;
use App\Models\ProductModel;

class Order extends BaseController
{
    private OrderModel $orderModel;
    private OrderDetailModel $orderDetailModel;
    private ProductModel $productModel;

    public function __construct()
    {
        $this->orderModel = new OrderModel();
        $this->orderDetailModel = new OrderDetailModel();
        $this->productModel = new ProductModel();
    }

    // Halaman form order (frontend)
    public function create($productId = null)
    {
        if ($productId !== null) {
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
            
            // Tambahkan produk ke cart jika belum ada, atau set setidaknya 1
            if (!isset($cart[$productId])) {
                $cart[$productId] = [
                    'id' => $product['id'],
                    'nama' => $product['nama'],
                    'deskripsi' => $product['deskripsi'],
                    'harga' => $product['harga'],
                    'kategori' => $product['kategori'],
                    'stok' => $product['stok'],
                    'jumlah' => 1,
                ];
                session()->set('cart', $cart);
            }
        }

        $cart = session()->get('cart') ?? [];
        $total = 0;

        foreach ($cart as $item) {
            $total += $item['harga'] * $item['jumlah'];
        }

        $data = [
            'title'    => 'Form Pemesanan',
            'cart'     => $cart,
            'total'    => $total,
            'errors'   => session()->getFlashdata('errors') ?? [],
        ];

        // Jika cart kosong, redirect ke products
        if (empty($cart)) {
            return redirect()->to('/products')->with('error', 'Keranjang belanja kosong');
        }

        return view('frontend/order_form', $data);
    }

    // Proses simpan order (frontend)
    public function store()
    {
        $rules = [
            'nama_customer' => 'required|min_length[3]',
            'email'         => 'required|valid_email',
            'telepon'       => 'required|min_length[8]',
            'alamat'        => 'required|min_length[10]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $cart = session()->get('cart') ?? [];

        if (empty($cart)) {
            return redirect()->to('/products')->with('error', 'Keranjang belanja kosong');
        }

        // Hitung total harga dan siapkan order details
        $totalHarga = 0;
        $orderDetails = [];

        foreach ($cart as $item) {
            $subtotal = $item['harga'] * $item['jumlah'];
            $totalHarga += $subtotal;

            $orderDetails[] = [
                'product_id'  => $item['id'],
                'nama_produk' => $item['nama'],
                'harga'       => $item['harga'],
                'jumlah'      => $item['jumlah'],
                'subtotal'    => $subtotal,
            ];
        }

        // Simpan order
        $orderData = [
            'kode_order'    => $this->orderModel->generateKodeOrder(),
            'nama_customer' => $this->request->getPost('nama_customer'),
            'email'         => $this->request->getPost('email'),
            'telepon'       => $this->request->getPost('telepon'),
            'alamat'        => $this->request->getPost('alamat'),
            'total_harga'   => $totalHarga,
            'status'        => 'pending',
            'catatan'       => $this->request->getPost('catatan'),
        ];

        $orderId = $this->orderModel->insert($orderData);

        if (!$orderId) {
            return redirect()->back()->withInput()->with('error', 'Gagal membuat order');
        }

        // Simpan order details
        foreach ($orderDetails as $detail) {
            $detail['order_id'] = $orderId;
            $this->orderDetailModel->insert($detail);
        }

        // Kosongkan cart setelah order berhasil
        session()->remove('cart');

        // Redirect ke payment checkout
        return redirect()->to('/payment/checkout/' . $orderId);
    }

    // Halaman sukses order (frontend)
    public function success($orderId)
    {
        $order = $this->orderModel->getOrderWithDetails((int) $orderId);

        if (!$order) {
            return redirect()->to('/products')->with('error', 'Order tidak ditemukan');
        }

        $data = [
            'title' => 'Order Berhasil',
            'order' => $order,
        ];

        return view('frontend/order_success', $data);
    }

    // Cek status order (frontend)
    public function status($kodeOrder)
    {
        $order = $this->orderModel->where('kode_order', $kodeOrder)->first();

        if (!$order) {
            return redirect()->to('/products')->with('error', 'Order tidak ditemukan');
        }

        $order = $this->orderModel->getOrderWithDetails($order['id']);

        $data = [
            'title' => 'Status Order ' . $kodeOrder,
            'order' => $order,
        ];

        return view('frontend/order_status', $data);
    }
}
