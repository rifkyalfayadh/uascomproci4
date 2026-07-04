<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderModel extends Model
{
    protected $table            = 'orders';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['kode_order', 'nama_customer', 'email', 'telepon', 'alamat', 'total_harga', 'status', 'catatan'];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected array $casts = [];
    protected array $castHandlers = [];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules      = [
        'kode_order'    => 'required|is_unique[orders.kode_order]',
        'nama_customer' => 'required|min_length[3]',
        'email'         => 'required|valid_email',
        'telepon'       => 'required|min_length[8]',
        'alamat'        => 'required|min_length[10]',
        'total_harga'   => 'required|numeric',
        'status'        => 'required|in_list[pending,diproses,dikirim,selesai,dibatalkan]',
    ];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = [];
    protected $afterInsert    = [];
    protected $beforeUpdate   = [];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];

    public function generateKodeOrder()
    {
        $prefix = 'ORD';
        $date = date('Ymd');
        $random = strtoupper(substr(uniqid(), -4));
        return $prefix . $date . $random;
    }

    public function getOrderWithDetails($orderId)
    {
        $order = $this->find($orderId);
        if ($order) {
            $orderDetailModel = new OrderDetailModel();
            $order['details'] = $orderDetailModel->getDetailsByOrder($orderId);
        }
        return $order;
    }

    public function getOrdersByStatus($status = null)
    {
        if ($status) {
            return $this->where('status', $status)->orderBy('created_at', 'DESC')->findAll();
        }
        return $this->orderBy('created_at', 'DESC')->findAll();
    }
}
