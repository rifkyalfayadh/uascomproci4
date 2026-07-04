<?php

namespace App\Controllers;

use App\Models\GaleriModel;
use App\Models\KontakPesanModel;
use App\Models\LayananModel;
use App\Models\UserModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $layananModel = new LayananModel();
        $galeriModel  = new GaleriModel();
        $kontakModel  = new KontakPesanModel();
        $userModel    = new UserModel();

        return view('dashboard/index', [
            'title' => 'Dashboard',
            'jumlah_layanan' => $layananModel->countAllResults(),
            'jumlah_galeri'  => $galeriModel->countAllResults(),
            'jumlah_pesan'   => $kontakModel->countAllResults(),
            'jumlah_user'    => $userModel->countAllResults(),
        ]);
    }
}

