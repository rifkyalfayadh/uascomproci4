<?php

namespace App\Controllers;

use App\Models\ProfilPerusahaanModel;

class ProfilPerusahaan extends BaseController
{
    private ProfilPerusahaanModel $profilModel;

    public function __construct()
    {
        $this->profilModel = new ProfilPerusahaanModel();
    }

    public function index()
    {
        return view('profil_perusahaan/index', [
            'title'  => 'Profil Perusahaan',
            'profil' => $this->profilModel->first(),
        ]);
    }

    public function edit($id)
    {
        $profil = $this->profilModel->find((int) $id);
        if (! $profil) {
            return redirect()->to('/profil-perusahaan')->with('error', 'Data profil tidak ditemukan.');
        }

        return view('profil_perusahaan/edit', [
            'title'  => 'Edit Profil',
            'profil' => $profil,
            'errors' => session()->getFlashdata('errors') ?? [],
        ]);
    }

    public function update($id)
    {
        $id = (int) $id;
        $profil = $this->profilModel->find($id);
        if (! $profil) {
            return redirect()->to('/profil-perusahaan')->with('error', 'Data profil tidak ditemukan.');
        }

        $rules = [
            'nama_perusahaan' => 'required|min_length[3]',
            'email'           => 'permit_empty|valid_email',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $logoName = $profil['logo'] ?? null;
        $file     = $this->request->getFile('logo_file');
        if ($file && $file->isValid() && ! $file->hasMoved()) {
            $uploadDir = is_dir(FCPATH . 'assets' . DIRECTORY_SEPARATOR . 'uploads')
                ? rtrim(FCPATH, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'uploads'
                : rtrim(ROOTPATH, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'uploads';
            if (! is_dir($uploadDir)) {
                mkdir($uploadDir, 0775, true);
            }
            $logoName = $file->getRandomName();
            $file->move($uploadDir, $logoName);
        }

        $this->profilModel->update($id, [
            'nama_perusahaan' => (string) $this->request->getPost('nama_perusahaan'),
            'logo'            => $logoName,
            'deskripsi'       => (string) $this->request->getPost('deskripsi'),
            'visi'            => (string) $this->request->getPost('visi'),
            'misi'            => (string) $this->request->getPost('misi'),
            'alamat'          => (string) $this->request->getPost('alamat'),
            'telepon'         => (string) $this->request->getPost('telepon'),
            'email'           => (string) $this->request->getPost('email'),
        ]);

        return redirect()->to('/profil-perusahaan')->with('success', 'Profil perusahaan berhasil diupdate.');
    }
}
