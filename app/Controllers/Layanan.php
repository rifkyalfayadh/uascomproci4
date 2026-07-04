<?php

namespace App\Controllers;

use App\Models\LayananModel;

class Layanan extends BaseController
{
    private LayananModel $layananModel;

    public function __construct()
    {
        $this->layananModel = new LayananModel();
    }

    public function index()
    {
        return view('layanan/index', [
            'title'   => 'Layanan',
            'layanan' => $this->layananModel->orderBy('id', 'DESC')->findAll(),
        ]);
    }

    public function create()
    {
        return view('layanan/create', [
            'title'  => 'Tambah Layanan',
            'errors' => session()->getFlashdata('errors') ?? [],
        ]);
    }

    public function store()
    {
        $rules = [
            'nama_layanan' => 'required|min_length[3]',
            'deskripsi'    => 'permit_empty',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $gambarName = null;
        $file       = $this->request->getFile('gambar_file');
        if ($file && $file->isValid() && ! $file->hasMoved()) {
            $uploadDir = is_dir(FCPATH . 'assets' . DIRECTORY_SEPARATOR . 'uploads')
                ? rtrim(FCPATH, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'uploads'
                : rtrim(ROOTPATH, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'uploads';
            if (! is_dir($uploadDir)) {
                mkdir($uploadDir, 0775, true);
            }
            $gambarName = $file->getRandomName();
            $file->move($uploadDir, $gambarName);
        }

        $this->layananModel->insert([
            'nama_layanan' => (string) $this->request->getPost('nama_layanan'),
            'deskripsi'    => (string) $this->request->getPost('deskripsi'),
            'gambar'       => $gambarName,
        ]);

        return redirect()->to('/layanan')->with('success', 'Data layanan berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $layanan = $this->layananModel->find((int) $id);
        if (! $layanan) {
            return redirect()->to('/layanan')->with('error', 'Data layanan tidak ditemukan.');
        }

        return view('layanan/edit', [
            'title'   => 'Edit Layanan',
            'layanan' => $layanan,
            'errors'  => session()->getFlashdata('errors') ?? [],
        ]);
    }

    public function update($id)
    {
        $id      = (int) $id;
        $layanan = $this->layananModel->find($id);
        if (! $layanan) {
            return redirect()->to('/layanan')->with('error', 'Data layanan tidak ditemukan.');
        }

        $rules = [
            'nama_layanan' => 'required|min_length[3]',
            'deskripsi'    => 'permit_empty',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $gambarName = $layanan['gambar'] ?? null;
        $file       = $this->request->getFile('gambar_file');
        if ($file && $file->isValid() && ! $file->hasMoved()) {
            $uploadDir = is_dir(FCPATH . 'assets' . DIRECTORY_SEPARATOR . 'uploads')
                ? rtrim(FCPATH, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'uploads'
                : rtrim(ROOTPATH, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'uploads';
            if (! is_dir($uploadDir)) {
                mkdir($uploadDir, 0775, true);
            }
            $gambarName = $file->getRandomName();
            $file->move($uploadDir, $gambarName);
        }

        $this->layananModel->update($id, [
            'nama_layanan' => (string) $this->request->getPost('nama_layanan'),
            'deskripsi'    => (string) $this->request->getPost('deskripsi'),
            'gambar'       => $gambarName,
        ]);

        return redirect()->to('/layanan')->with('success', 'Data layanan berhasil diupdate.');
    }

    public function delete($id)
    {
        $this->layananModel->delete((int) $id);
        return redirect()->to('/layanan')->with('success', 'Data layanan berhasil dihapus.');
    }
}
