<?php

namespace App\Controllers;

use App\Models\OrderModel;
use App\Models\OrderDetailModel;

class OrderMasuk extends BaseController
{
    private OrderModel $orderModel;
    private OrderDetailModel $orderDetailModel;

    public function __construct()
    {
        $this->orderModel = new OrderModel();
        $this->orderDetailModel = new OrderDetailModel();
    }

    // List order masuk (admin)
    public function index()
    {
        $status = $this->request->getGet('status');
        
        if ($status) {
            $orders = $this->orderModel->getOrdersByStatus($status);
        } else {
            $orders = $this->orderModel->orderBy('created_at', 'DESC')->findAll();
        }

        $data = [
            'title'  => 'Order Masuk',
            'orders' => $orders,
            'filter_status' => $status,
        ];

        return view('order_masuk/index', $data);
    }

    // Detail order
    public function detail($id)
    {
        $order = $this->orderModel->getOrderWithDetails((int) $id);

        if (!$order) {
            return redirect()->to('/order-masuk')->with('error', 'Order tidak ditemukan');
        }

        $data = [
            'title' => 'Detail Order ' . $order['kode_order'],
            'order' => $order,
        ];

        return view('order_masuk/detail', $data);
    }

    // Update status order
    public function updateStatus($id)
    {
        $id = (int) $id;
        $order = $this->orderModel->find($id);

        if (!$order) {
            return redirect()->to('/order-masuk')->with('error', 'Order tidak ditemukan');
        }

        $newStatus = $this->request->getPost('status');
        $validStatuses = ['pending', 'diproses', 'dikirim', 'selesai', 'dibatalkan'];

        if (!in_array($newStatus, $validStatuses)) {
            return redirect()->back()->with('error', 'Status tidak valid');
        }

        $this->orderModel->update($id, ['status' => $newStatus]);

        return redirect()->to('/order-masuk/detail/' . $id)->with('success', 'Status order berhasil diupdate');
    }
}
