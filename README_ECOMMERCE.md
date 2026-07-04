## Shopping Cart Implementation

### Overview

The shopping cart is implemented using PHP sessions to store cart data. Users can add products to cart, update quantities, remove items, and proceed to checkout.

### Step 1: Create Cart Controller

**File**: `app/Controllers/Cart.php`

```php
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
}
```

### Step 2: Create Cart View

**File**: `app/Views/frontend/cart.php`

```php
<?= $this->extend('frontend/_layout') ?>

<?= $this->section('content') ?>
<div class="bg-slate-50 min-h-screen">
    <div class="mx-auto max-w-6xl px-4 py-12">
        <div class="mb-6">
            <h1 class="text-3xl font-bold text-slate-900">Keranjang Belanja</h1>
            <p class="mt-2 text-slate-600"><?= count($cart) ?> item di keranjang</p>
        </div>

        <?php if (empty($cart)): ?>
            <div class="rounded-lg border border-dashed border-slate-300 bg-white p-12 text-center">
                <h3 class="text-lg font-semibold text-slate-900">Keranjang Kosong</h3>
                <p class="mt-2 text-slate-600">Belum ada produk di keranjang belanja Anda.</p>
                <a href="<?= base_url('/products') ?>" class="mt-6 inline-flex items-center rounded-md bg-brand-600 px-6 py-2.5 text-sm font-semibold text-white hover:bg-brand-700">
                    Lihat Produk
                </a>
            </div>
        <?php else: ?>
            <form action="<?= base_url('/cart/update') ?>" method="post">
                <div class="grid gap-6 lg:grid-cols-3">
                    <!-- Cart Items -->
                    <div class="lg:col-span-2 space-y-4">
                        <?php foreach ($cart as $item): ?>
                            <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
                                <div class="flex gap-4">
                                    <div class="flex-1">
                                        <div class="flex justify-between">
                                            <div>
                                                <h3 class="font-semibold text-slate-900"><?= esc($item['nama']) ?></h3>
                                                <p class="mt-1 text-sm text-slate-600"><?= esc($item['kategori'] ?? 'Uncategorized') ?></p>
                                            </div>
                                            <a href="<?= base_url('/cart/remove/' . $item['id']) ?>" class="text-slate-400 hover:text-red-600">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                                </svg>
                                            </a>
                                        </div>
                                        <div class="mt-4 flex items-center justify-between">
                                            <div class="flex items-center gap-2">
                                                <label for="jumlah-<?= $item['id'] ?>" class="text-sm text-slate-600">Jumlah:</label>
                                                <input type="number" id="jumlah-<?= $item['id'] ?>" name="jumlah[<?= $item['id'] ?>]" value="<?= $item['jumlah'] ?>" min="1" max="<?= $item['stok'] ?>" class="w-20 rounded-md border border-slate-300 px-3 py-1.5 text-sm">
                                                <span class="text-sm text-slate-500">/ <?= $item['stok'] ?> tersedia</span>
                                            </div>
                                            <div class="text-right">
                                                <p class="text-lg font-bold text-brand-700">Rp <?= number_format($item['harga'] * $item['jumlah'], 0, ',', '.') ?></p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Order Summary -->
                    <div class="lg:col-span-1">
                        <div class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
                            <h2 class="text-lg font-semibold text-slate-900">Ringkasan Pesanan</h2>
                            <div class="mt-4 space-y-3">
                                <div class="flex justify-between text-sm">
                                    <span class="text-slate-600">Subtotal</span>
                                    <span class="font-medium text-slate-900">Rp <?= number_format($total, 0, ',', '.') ?></span>
                                </div>
                                <div class="border-t border-slate-200 pt-3">
                                    <div class="flex justify-between">
                                        <span class="font-semibold text-slate-900">Total</span>
                                        <span class="text-lg font-bold text-brand-700">Rp <?= number_format($total, 0, ',', '.') ?></span>
                                    </div>
                                </div>
                            </div>
                            <div class="mt-6 space-y-3">
                                <button type="submit" class="w-full rounded-md bg-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-900 hover:bg-slate-300">
                                    Update Keranjang
                                </button>
                                <a href="<?= base_url('/order/create') ?>" class="block w-full rounded-md bg-brand-600 px-4 py-2.5 text-center text-sm font-semibold text-white hover:bg-brand-700">
                                    Lanjut ke Pembayaran
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>
```

### Step 3: Add Cart Routes

**File**: `app/Config/Routes.php`

Add these routes after the product routes:

```php
// Cart
$routes->get('/cart', 'Cart::index');
$routes->post('/cart/add/(:num)', 'Cart::add/$1');
$routes->post('/cart/update', 'Cart::update');
$routes->get('/cart/remove/(:num)', 'Cart::remove/$1');
$routes->get('/cart/clear', 'Cart::clear');
```

### Step 4: Update Product Detail View

**File**: `app/Views/frontend/product_detail.php`

Replace the order button with add to cart form:

```php
<?php if ($product['stok'] > 0): ?>
    <div class="space-y-4">
        <form action="<?= base_url('/cart/add/' . $product['id']) ?>" method="post" class="flex gap-4">
            <div class="flex-1">
                <label for="jumlah" class="block text-sm font-medium text-slate-700 mb-2">Jumlah</label>
                <input type="number" id="jumlah" name="jumlah" value="1" min="1" max="<?= $product['stok'] ?>" class="w-full rounded-md border border-slate-300 px-4 py-2.5">
            </div>
            <div class="flex-1">
                <label class="block text-sm font-medium text-slate-700 mb-2">&nbsp;</label>
                <button type="submit" class="w-full inline-flex items-center justify-center rounded-md bg-brand-600 px-6 py-2.5 text-base font-semibold text-white hover:bg-brand-700">
                    Tambah ke Keranjang
                </button>
            </div>
        </form>
    </div>
<?php endif; ?>
```

### Step 5: Add Cart Link to Navigation

**File**: `app/Views/frontend/_layout.php`

Add cart icon in navigation header:

```php
<a class="ml-2 inline-flex items-center rounded-md px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100 relative" href="<?= base_url('/cart') ?>">
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z" />
    </svg>
    <?php $cartCount = count(session()->get('cart') ?? []); ?>
    <?php if ($cartCount > 0): ?>
        <span class="absolute -top-1 -right-1 flex h-4 w-4 items-center justify-center rounded-full bg-brand-600 text-[10px] font-bold text-white"><?= $cartCount ?></span>
    <?php endif; ?>
</a>
```

### Step 6: Update Order Controller

**File**: `app/Controllers/Order.php`

Update `create()` and `store()` methods to use cart:

```php
public function create($productId = null)
{
    $cart = session()->get('cart') ?? [];
    $total = 0;

    foreach ($cart as $item) {
        $total += $item['harga'] * $item['jumlah'];
    }

    $data = [
        'title' => 'Form Pemesanan',
        'cart' => $cart,
        'total' => $total,
        'errors' => session()->getFlashdata('errors') ?? [],
    ];

    if (empty($cart)) {
        return redirect()->to('/products')->with('error', 'Keranjang belanja kosong');
    }

    return view('frontend/order_form', $data);
}

public function store()
{
    $rules = [
        'nama_customer' => 'required|min_length[3]',
        'email' => 'required|valid_email',
        'telepon' => 'required|min_length[8]',
        'alamat' => 'required|min_length[10]',
    ];

    if (!$this->validate($rules)) {
        return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
    }

    $cart = session()->get('cart') ?? [];

    if (empty($cart)) {
        return redirect()->to('/products')->with('error', 'Keranjang belanja kosong');
    }

    $totalHarga = 0;
    $orderDetails = [];

    foreach ($cart as $item) {
        $subtotal = $item['harga'] * $item['jumlah'];
        $totalHarga += $subtotal;

        $orderDetails[] = [
            'product_id' => $item['id'],
            'nama_produk' => $item['nama'],
            'harga' => $item['harga'],
            'jumlah' => $item['jumlah'],
            'subtotal' => $subtotal,
        ];
    }

    $orderData = [
        'kode_order' => $this->orderModel->generateKodeOrder(),
        'nama_customer' => $this->request->getPost('nama_customer'),
        'email' => $this->request->getPost('email'),
        'telepon' => $this->request->getPost('telepon'),
        'alamat' => $this->request->getPost('alamat'),
        'total_harga' => $totalHarga,
        'status' => 'pending',
        'catatan' => $this->request->getPost('catatan'),
    ];

    $orderId = $this->orderModel->insert($orderData);

    if (!$orderId) {
        return redirect()->back()->withInput()->with('error', 'Gagal membuat order');
    }

    foreach ($orderDetails as $detail) {
        $detail['order_id'] = $orderId;
        $this->orderDetailModel->insert($detail);
    }

    session()->remove('cart');

    return redirect()->to('/payment/checkout/' . $orderId);
}
```

---

## Midtrans Payment Integration

### Overview

Midtrans is a payment gateway that provides secure payment processing for Indonesian market. Integration includes:
- Snap.js for payment UI
- Webhook for payment notifications
- Multiple payment methods (VA, Credit Card, E-wallet, QRIS)

### Step 1: Install Midtrans Library

```bash
composer require midtrans/midtrans-php
```

### Step 2: Configure Midtrans

**File**: `.env`

```env
# Midtrans Payment Gateway
midtrans.server_key = 'SB-Mid-server-xxx'
midtrans.client_key = 'SB-Mid-client-xxx'
midtrans.is_production = false
midtrans.sandbox_url = 'https://app.sandbox.midtrans.com/snap/v1'
midtrans.production_url = 'https://app.midtrans.com/snap/v1'
midtrans.payment_finish_url = '/payment/finish'
midtrans.payment_unfinish_url = '/payment/unfinish'
midtrans.payment_error_url = '/payment/error'
```

**Get Credentials:**
1. Login to [Midtrans Dashboard](https://dashboard.midtrans.com/)
2. Go to Settings > Access Keys
3. Copy Server Key and Client Key from Sandbox tab

### Step 3: Create Midtrans Config

**File**: `app/Config/Midtrans.php`

```php
<?php

namespace App\Config;

use CodeIgniter\Config\BaseConfig;

class Midtrans extends BaseConfig
{
    public string $serverKey;
    public string $clientKey;
    public bool $isProduction;
    public string $sandboxUrl;
    public string $productionUrl;
    public string $paymentFinishUrl;
    public string $paymentUnfinishUrl;
    public string $paymentErrorUrl;

    public function getSnapUrl(): string
    {
        return $this->isProduction ? $this->productionUrl : $this->sandboxUrl;
    }

    public function getServerKeyAuth(): string
    {
        return base64_encode($this->serverKey . ':');
    }

    public function __construct()
    {
        parent::__construct();

        $this->serverKey = env('midtrans.server_key', 'SB-Mid-server-xxx');
        $this->clientKey = env('midtrans.client_key', 'SB-Mid-client-xxx');
        $this->isProduction = env('midtrans.is_production', false) === 'true' || env('midtrans.is_production', false) === true;
        $this->sandboxUrl = env('midtrans.sandbox_url', 'https://app.sandbox.midtrans.com/snap/v1');
        $this->productionUrl = env('midtrans.production_url', 'https://app.midtrans.com/snap/v1');
        $this->paymentFinishUrl = env('midtrans.payment_finish_url', '/payment/finish');
        $this->paymentUnfinishUrl = env('midtrans.payment_unfinish_url', '/payment/unfinish');
        $this->paymentErrorUrl = env('midtrans.payment_error_url', '/payment/error');
    }
}
```

### Step 4: Create Payment Controller

**File**: `app/Controllers/Payment.php`

```php
<?php

namespace App\Controllers;

use App\Config\Midtrans;
use App\Models\OrderModel;
use App\Models\OrderDetailModel;

class Payment extends BaseController
{
    private Midtrans $midtransConfig;
    private OrderModel $orderModel;
    private OrderDetailModel $orderDetailModel;

    public function __construct()
    {
        $this->midtransConfig = new Midtrans();
        $this->orderModel = new OrderModel();
        $this->orderDetailModel = new OrderDetailModel();
    }

    public function checkout($orderId)
    {
        $order = $this->orderModel->find((int) $orderId);

        if (!$order) {
            return redirect()->to('/products')->with('error', 'Order tidak ditemukan');
        }

        if ($order['status'] === 'diproses' || $order['status'] === 'dikirim' || $order['status'] === 'selesai') {
            return redirect()->to('/order/status/' . $order['kode_order']);
        }

        $orderDetails = $this->orderDetailModel->where('order_id', $order['id'])->findAll();

        $itemDetails = [];
        foreach ($orderDetails as $detail) {
            $itemDetails[] = [
                'id' => $detail['product_id'],
                'price' => (int) $detail['harga'],
                'quantity' => (int) $detail['jumlah'],
                'name' => $detail['nama_produk'],
            ];
        }

        $params = [
            'transaction_details' => [
                'order_id' => $order['kode_order'],
                'gross_amount' => (int) $order['total_harga'],
            ],
            'item_details' => $itemDetails,
            'customer_details' => [
                'first_name' => $order['nama_customer'],
                'email' => $order['email'],
                'phone' => $order['telepon'],
                'billing_address' => ['address' => $order['alamat']],
                'shipping_address' => ['address' => $order['alamat']],
            ],
            'enabled_payments' => ['credit_card', 'bca_va', 'bni_va', 'bri_va', 'gopay', 'qris'],
            'callbacks' => [
                'finish' => base_url($this->midtransConfig->paymentFinishUrl),
                'unfinish' => base_url($this->midtransConfig->paymentUnfinishUrl),
                'error' => base_url($this->midtransConfig->paymentErrorUrl),
            ],
        ];

        $snapUrl = $this->midtransConfig->getSnapUrl() . '/transactions';
        $serverKeyAuth = $this->midtransConfig->getServerKeyAuth();

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $snapUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($params));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Accept: application/json',
            'Authorization: Basic ' . $serverKeyAuth,
        ]);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

        $response = curl_exec($ch);
        $error = curl_error($ch);
        curl_close($ch);

        if ($error) {
            return redirect()->back()->with('error', 'Gagal terhubung ke payment gateway: ' . $error);
        }

        $result = json_decode($response, true);

        if (!isset($result['token'])) {
            return redirect()->back()->with('error', 'Gagal mendapatkan payment token');
        }

        $data = [
            'title' => 'Pembayaran Order ' . $order['kode_order'],
            'snapToken' => $result['token'],
            'clientKey' => $this->midtransConfig->clientKey,
            'order' => $order,
        ];

        return view('frontend/payment_checkout', $data);
    }

    public function finish()
    {
        $orderId = $this->request->getGet('order_id');
        
        if (!$orderId) {
            return redirect()->to('/products')->with('error', 'Order ID tidak ditemukan');
        }

        $order = $this->orderModel->where('kode_order', $orderId)->first();
        
        if ($order) {
            $this->orderModel->update($order['id'], ['status' => 'diproses']);
            
            $orderDetails = $this->orderDetailModel->where('order_id', $order['id'])->findAll();
            foreach ($orderDetails as $detail) {
                $this->orderModel->db->table('products')
                    ->where('id', $detail['product_id'])
                    ->decrement('stok', $detail['jumlah']);
            }
        }

        return redirect()->to('/order/status/' . $orderId)->with('success', 'Pembayaran berhasil!');
    }

    public function unfinish()
    {
        $orderId = $this->request->getGet('order_id');
        return redirect()->to('/order/status/' . $orderId)->with('warning', 'Pembayaran dibatalkan');
    }

    public function error()
    {
        $orderId = $this->request->getGet('order_id');
        return redirect()->to('/order/status/' . $orderId)->with('error', 'Terjadi kesalahan saat pembayaran');
    }

    public function webhook()
    {
        $input = file_get_contents('php://input');
        log_message('info', 'Midtrans Webhook Raw Input: ' . $input);

        $notification = json_decode($input, true);

        if (!$notification) {
            log_message('error', 'Midtrans Webhook: Invalid JSON input');
            return $this->response->setJSON(['status' => 'error', 'message' => 'Invalid JSON'])->setStatusCode(200);
        }

        $requiredFields = ['order_id', 'status_code', 'gross_amount', 'signature_key', 'transaction_status'];
        foreach ($requiredFields as $field) {
            if (!isset($notification[$field])) {
                log_message('error', 'Midtrans Webhook: Missing required field - ' . $field);
                return $this->response->setJSON(['status' => 'error', 'message' => 'Missing required field: ' . $field])->setStatusCode(200);
            }
        }

        $signatureKey = hash('sha512', $notification['order_id'] . $notification['status_code'] . $notification['gross_amount'] . $this->midtransConfig->serverKey);
        
        if ($notification['signature_key'] !== $signatureKey) {
            log_message('error', 'Midtrans Webhook: Invalid signature');
            return $this->response->setJSON(['status' => 'error', 'message' => 'Invalid signature'])->setStatusCode(200);
        }

        $order = $this->orderModel->where('kode_order', $notification['order_id'])->first();
        
        if (!$order) {
            log_message('error', 'Midtrans Webhook: Order not found');
            return $this->response->setJSON(['status' => 'error', 'message' => 'Order not found'])->setStatusCode(200);
        }

        $status = $notification['transaction_status'];
        $fraud = $notification['fraud_status'] ?? null;
        $orderStatus = null;

        if ($status === 'capture') {
            if ($fraud === 'challenge') {
                $orderStatus = 'pending';
            } elseif ($fraud === 'accept') {
                $orderStatus = 'diproses';
            }
        } elseif ($status === 'settlement') {
            $orderStatus = 'diproses';
            
            if ($order['status'] === 'pending') {
                $orderDetails = $this->orderDetailModel->where('order_id', $order['id'])->findAll();
                foreach ($orderDetails as $detail) {
                    $this->orderModel->db->table('products')
                        ->where('id', $detail['product_id'])
                        ->decrement('stok', $detail['jumlah']);
                }
            }
        } elseif ($status === 'pending') {
            $orderStatus = 'pending';
        } elseif ($status === 'deny') {
            $orderStatus = 'dibatalkan';
        } elseif ($status === 'expire') {
            $orderStatus = 'dibatalkan';
        } elseif ($status === 'cancel') {
            $orderStatus = 'dibatalkan';
        }

        if (isset($orderStatus)) {
            $this->orderModel->update($order['id'], ['status' => $orderStatus]);
        }

        return $this->response->setJSON(['status' => 'success'])->setStatusCode(200);
    }
}
```

### Step 5: Create Payment Checkout View

**File**: `app/Views/frontend/payment_checkout.php`

```php
<?= $this->extend('frontend/_layout') ?>

<?= $this->section('content') ?>
<div class="bg-slate-50 min-h-screen">
    <div class="mx-auto max-w-4xl px-4 py-12">
        <div class="bg-white rounded-lg shadow-sm border border-slate-200 overflow-hidden">
            <div class="p-8 text-center">
                <h1 class="text-2xl font-bold text-slate-900 mb-2">Pembayaran Order <?= esc($order['kode_order']) ?></h1>
                <p class="text-slate-600 mb-6">Total: <span class="font-bold text-brand-700">Rp <?= number_format($order['total_harga'], 0, ',', '.') ?></span></p>
                
                <div id="payment-button" class="inline-flex items-center justify-center rounded-md bg-brand-600 px-8 py-3 text-base font-semibold text-white hover:bg-brand-700 cursor-pointer">
                    Bayar Sekarang
                </div>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript" src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="<?= esc($clientKey) ?>"></script>

<script type="text/javascript">
  const snapToken = '<?= esc($snapToken) ?>';
  const paymentButton = document.getElementById('payment-button');
  
  paymentButton.addEventListener('click', function() {
    window.snap.pay(snapToken, {
      onSuccess: function(result) {
        window.location.href = '<?= base_url('/payment/finish') ?>?order_id=<?= esc($order['kode_order']) ?>';
      },
      onPending: function(result) {
        window.location.href = '<?= base_url('/payment/finish') ?>?order_id=<?= esc($order['kode_order']) ?>';
      },
      onError: function(result) {
        window.location.href = '<?= base_url('/payment/error') ?>?order_id=<?= esc($order['kode_order']) ?>';
      },
      onClose: function() {
        window.location.href = '<?= base_url('/payment/unfinish') ?>?order_id=<?= esc($order['kode_order']) ?>';
      }
    });
  });
</script>
<?= $this->endSection() ?>
```

### Step 6: Add Payment Routes

**File**: `app/Config/Routes.php`

```php
// Payment (Midtrans)
$routes->get('/payment/checkout/(:num)', 'Payment::checkout/$1');
$routes->get('/payment/finish', 'Payment::finish');
$routes->get('/payment/unfinish', 'Payment::unfinish');
$routes->get('/payment/error', 'Payment::error');
$routes->match(['get', 'post', 'put', 'delete', 'head', 'options'], '/payment/webhook', 'Payment::webhook');
```

### Step 7: Configure Webhook in Midtrans Dashboard

1. Login to [Midtrans Dashboard](https://dashboard.midtrans.com/)
2. Go to Settings > Configuration
3. Scroll to Payment Notification URL
4. Enter: `https://your-domain.com/payment/webhook`
5. Click Save
6. Click Test to verify webhook is working