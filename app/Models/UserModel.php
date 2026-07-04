<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['username', 'password', 'nama_lengkap', 'role', 'email', 'google_id', 'role_id', 'mahasiswa_id', 'dosen_id'];
    protected $useTimestamps    = false;

    public function findByUsername(string $username)
    {
        $user = $this->where('username', $username)->first();
        if ($user && isset($user['role'])) {
            $user['role_name'] = $user['role'];
        }
        return $user;
    }

    public function findByEmail(string $email)
    {
        $user = $this->where('email', $email)->first();
        if ($user && isset($user['role'])) {
            $user['role_name'] = $user['role'];
        }
        return $user;
    }
}

