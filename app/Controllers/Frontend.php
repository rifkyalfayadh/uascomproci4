<?php

namespace App\Controllers;

use Config\Database;
use App\Models\GaleriModel;
use App\Models\KontakPesanModel;
use App\Models\LayananModel;
use App\Models\ProfilPerusahaanModel;
use App\Models\ProductModel;

class Frontend extends BaseController
{
    private function dbOk(): bool
    {
        try {
            $db = Database::connect();
            $db->initialize();
            return $db->connID !== false;
        } catch (\Throwable $e) {
            return false;
        }
    }

    public function home()
    {
        $dbOk = $this->dbOk();
        $profilModel   = new ProfilPerusahaanModel();
        $layananModel  = new LayananModel();
        $galeriModel   = new GaleriModel();
        $productModel  = new ProductModel();

        $profil   = $dbOk ? $profilModel->first() : null;
        $layanan  = $dbOk ? $layananModel->orderBy('id', 'DESC')->findAll(3) : [];
        $galeri   = $dbOk ? $galeriModel->orderBy('id', 'DESC')->findAll(6) : [];
        $products = $dbOk ? $productModel->getActiveProducts(4) : [];

        return view('frontend/home', [
            'title'   => 'Home',
            'profil'  => $profil,
            'layanan' => $layanan,
            'galeri'  => $galeri,
            'products'=> $products,
            'db_ok'   => $dbOk,
        ]);
    }

    public function about()
    {
        $dbOk = $this->dbOk();
        $profilModel = new ProfilPerusahaanModel();
        $profil      = $dbOk ? $profilModel->first() : null;

        return view('frontend/about', [
            'title'  => 'About',
            'profil' => $profil,
            'db_ok'  => $dbOk,
        ]);
    }

    public function services()
    {
        $dbOk = $this->dbOk();
        $profilModel  = new ProfilPerusahaanModel();
        $layananModel = new LayananModel();

        return view('frontend/services', [
            'title'  => 'Services',
            'profil' => $dbOk ? $profilModel->first() : null,
            'layanan' => $dbOk ? $layananModel->orderBy('id', 'DESC')->findAll() : [],
            'db_ok'  => $dbOk,
        ]);
    }

    public function gallery()
    {
        $dbOk = $this->dbOk();
        $profilModel = new ProfilPerusahaanModel();
        $galeriModel = new GaleriModel();

        return view('frontend/gallery', [
            'title'  => 'Gallery',
            'profil' => $dbOk ? $profilModel->first() : null,
            'galeri' => $dbOk ? $galeriModel->orderBy('id', 'DESC')->findAll() : [],
            'db_ok'  => $dbOk,
        ]);
    }

    public function contact()
    {
        $dbOk = $this->dbOk();
        $profilModel = new ProfilPerusahaanModel();
        $profil      = $dbOk ? $profilModel->first() : null;

        if ($this->request->getMethod() === 'post') {
            $rules = [
                'nama'  => 'required|min_length[3]',
                'email' => 'required|valid_email',
                'pesan' => 'required|min_length[5]',
            ];

            if (! $this->validate($rules)) {
                return view('frontend/contact', [
                    'title'   => 'Contact',
                    'profil'  => $profil,
                    'errors'  => $this->validator->getErrors(),
                    'old'     => $this->request->getPost(),
                    'db_ok'   => $dbOk,
                ]);
            }

            if (! $dbOk) {
                return redirect()->to('/contact')->with('error', 'Database belum terhubung. Silakan cek konfigurasi .env.');
            }

            $kontakModel = new KontakPesanModel();
            $kontakModel->insert([
                'nama'  => (string) $this->request->getPost('nama'),
                'email' => (string) $this->request->getPost('email'),
                'pesan' => (string) $this->request->getPost('pesan'),
            ]);

            return redirect()->to('/contact')->with('success', 'Pesan berhasil dikirim.');
        }

        return view('frontend/contact', [
            'title'  => 'Contact',
            'profil' => $profil,
            'db_ok'  => $dbOk,
        ]);
    }
}
