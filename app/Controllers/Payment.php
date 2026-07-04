<?php

namespace App\Controllers;

use Config\Midtrans;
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

    /**
     * Redirect ke Midtrans Snap untuk pembayaran
     */
    public function checkout($orderId)
    {
        $order = $this->orderModel->find((int) $orderId);

        if (!$order) {
            return redirect()->to('/products')->with('error', 'Order tidak ditemukan');
        }

        // Jika order sudah dibayar, redirect ke status
        if ($order['status'] === 'diproses' || $order['status'] === 'dikirim' || $order['status'] === 'selesai') {
            return redirect()->to('/order/status/' . $order['kode_order']);
        }

        // Ambil detail order
        $orderDetails = $this->orderDetailModel->where('order_id', $order['id'])->findAll();

        // Buat item details untuk Midtrans
        $itemDetails = [];
        foreach ($orderDetails as $detail) {
            $itemDetails[] = [
                'id' => $detail['product_id'],
                'price' => (int) $detail['harga'],
                'quantity' => (int) $detail['jumlah'],
                'name' => $detail['nama_produk'],
            ];
        }

        // Buat parameter untuk Midtrans Snap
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
                'billing_address' => [
                    'address' => $order['alamat'],
                ],
                'shipping_address' => [
                    'address' => $order['alamat'],
                ],
            ],
            'enabled_payments' => [
                'credit_card',
                'bca_va',
                'bni_va',
                'bri_va',
                'cimb_va',
                'permata_va',
                'gopay',
                'qris',
                'shopeepay',
            ],
            'callbacks' => [
                'finish' => base_url($this->midtransConfig->paymentFinishUrl),
                'unfinish' => base_url($this->midtransConfig->paymentUnfinishUrl),
                'error' => base_url($this->midtransConfig->paymentErrorUrl),
            ],
        ];

        // Request Snap Token ke Midtrans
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
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($error) {
            log_message('error', 'Midtrans CURL Error: ' . $error);
            return redirect()->back()->with('error', 'Gagal terhubung ke payment gateway: ' . $error);
        }

        log_message('info', 'Midtrans API Response Code: ' . $httpCode);
        log_message('info', 'Midtrans API Response Body: ' . $response);

        $result = json_decode($response, true);

        if (!isset($result['token'])) {
            $errMessage = isset($result['error_messages']) && is_array($result['error_messages']) 
                ? implode(', ', $result['error_messages']) 
                : ($result['message'] ?? 'Unknown error (HTTP ' . $httpCode . ')');
            return redirect()->back()->with('error', 'Gagal mendapatkan payment token: ' . $errMessage);
        }

        // Tampilkan halaman dengan Snap.js
        $data = [
            'title' => 'Pembayaran Order ' . $order['kode_order'],
            'snapToken' => $result['token'],
            'clientKey' => $this->midtransConfig->clientKey,
            'isProduction' => $this->midtransConfig->isProduction,
            'order' => $order,
        ];

        return view('frontend/payment_checkout', $data);
    }

    /**
     * Callback setelah payment sukses
     */
    public function finish()
    {
        $orderId = $this->request->getGet('order_id');
        
        if (!$orderId) {
            return redirect()->to('/products')->with('error', 'Order ID tidak ditemukan');
        }

        // Update order status ke 'diproses'
        $order = $this->orderModel->where('kode_order', $orderId)->first();
        
        if ($order) {
            $this->orderModel->update($order['id'], ['status' => 'diproses']);
            
            // Kurangi stok produk
            $orderDetails = $this->orderDetailModel->where('order_id', $order['id'])->findAll();
            foreach ($orderDetails as $detail) {
                $this->orderModel->db->table('products')
                    ->where('id', $detail['product_id'])
                    ->decrement('stok', $detail['jumlah']);
            }
        }

        return redirect()->to('/order/status/' . $orderId)->with('success', 'Pembayaran berhasil! Order sedang diproses.');
    }

    /**
     * Callback setelah user cancel payment
     */
    public function unfinish()
    {
        $orderId = $this->request->getGet('order_id');
        
        if (!$orderId) {
            return redirect()->to('/products')->with('error', 'Order ID tidak ditemukan');
        }

        return redirect()->to('/order/status/' . $orderId)->with('warning', 'Pembayaran dibatalkan. Silakan coba lagi.');
    }

    /**
     * Callback jika terjadi error payment
     */
    public function error()
    {
        $orderId = $this->request->getGet('order_id');
        
        if (!$orderId) {
            return redirect()->to('/products')->with('error', 'Order ID tidak ditemukan');
        }

        return redirect()->to('/order/status/' . $orderId)->with('error', 'Terjadi kesalahan saat pembayaran. Silakan coba lagi.');
    }

    /**
     * Webhook untuk notifikasi dari Midtrans
     * Dipanggil oleh Midtrans secara otomatis
     */
    public function webhook()
    {
        // Log raw input for debugging
        $input = file_get_contents('php://input');
        log_message('info', 'Midtrans Webhook Raw Input: ' . $input);

        $notification = json_decode($input, true);

        if (!$notification) {
            log_message('error', 'Midtrans Webhook: Invalid JSON input');
            return $this->response->setJSON(['status' => 'error', 'message' => 'Invalid JSON'])->setStatusCode(200);
        }

        log_message('info', 'Midtrans Webhook Notification: ' . json_encode($notification));

        // Validasi required fields
        $requiredFields = ['order_id', 'status_code', 'gross_amount', 'signature_key', 'transaction_status'];
        foreach ($requiredFields as $field) {
            if (!isset($notification[$field])) {
                log_message('error', 'Midtrans Webhook: Missing required field - ' . $field);
                return $this->response->setJSON(['status' => 'error', 'message' => 'Missing required field: ' . $field])->setStatusCode(200);
            }
        }

        // Validasi signature
        $signatureKey = hash('sha512', $notification['order_id'] . $notification['status_code'] . $notification['gross_amount'] . $this->midtransConfig->serverKey);
        
        if ($notification['signature_key'] !== $signatureKey) {
            log_message('error', 'Midtrans Webhook: Invalid signature. Expected: ' . $signatureKey . ', Got: ' . $notification['signature_key']);
            return $this->response->setJSON(['status' => 'error', 'message' => 'Invalid signature'])->setStatusCode(200);
        }

        // Cari order berdasarkan order_id (kode_order)
        $order = $this->orderModel->where('kode_order', $notification['order_id'])->first();
        
        if (!$order) {
            log_message('error', 'Midtrans Webhook: Order not found - ' . $notification['order_id']);
            return $this->response->setJSON(['status' => 'error', 'message' => 'Order not found'])->setStatusCode(200);
        }

        log_message('info', 'Midtrans Webhook: Order found - ' . $notification['order_id'] . ', Current status: ' . $order['status']);

        // Update status order berdasarkan status pembayaran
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
            
            // Kurangi stok produk (hanya sekali)
            if ($order['status'] === 'pending') {
                $orderDetails = $this->orderDetailModel->where('order_id', $order['id'])->findAll();
                foreach ($orderDetails as $detail) {
                    $this->orderModel->db->table('products')
                        ->where('id', $detail['product_id'])
                        ->decrement('stok', $detail['jumlah']);
                }
                log_message('info', 'Midtrans Webhook: Stock decremented for order ' . $notification['order_id']);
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
            log_message('info', 'Midtrans Webhook: Order status updated to ' . $orderStatus . ' for ' . $notification['order_id']);
        }

        return $this->response->setJSON(['status' => 'success'])->setStatusCode(200);
    }
}
