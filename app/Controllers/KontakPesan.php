<?php

namespace App\Controllers;

use App\Models\KontakPesanModel;

class KontakPesan extends BaseController
{
    private KontakPesanModel $kontakModel;

    public function __construct()
    {
        $this->kontakModel = new KontakPesanModel();
    }

    public function index()
    {
        return view('kontak_pesan/index', [
            'title' => 'Pesan Kontak',
            'pesan' => $this->kontakModel->orderBy('id', 'DESC')->findAll(),
        ]);
    }

    public function delete($id)
    {
        $this->kontakModel->delete((int) $id);
        return redirect()->to('/kontak-pesan')->with('success', 'Pesan berhasil dihapus.');
    }
}

