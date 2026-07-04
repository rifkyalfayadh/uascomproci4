<?php

namespace App\Models;

use CodeIgniter\Model;

class KontakPesanModel extends Model
{
    protected $table            = 'kontak_pesan';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['nama', 'email', 'pesan'];
    protected $useTimestamps    = false;
}

