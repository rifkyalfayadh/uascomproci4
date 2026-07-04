<?php

namespace App\Models;

use CodeIgniter\Model;

class ProfilPerusahaanModel extends Model
{
    protected $table            = 'profil_perusahaan';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'nama_perusahaan',
        'logo',
        'deskripsi',
        'visi',
        'misi',
        'alamat',
        'telepon',
        'email',
    ];
    protected $useTimestamps    = false;
}

