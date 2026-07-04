<?php

namespace App\Controllers;

use App\Models\GaleriModel;

class Galeri extends BaseController
{
    private GaleriModel $galeriModel;

    public function __construct()
    {
        $this->galeriModel = new GaleriModel();
    }

    public function index()
    {
        return view('galeri/index', [
            'title' => 'Galeri',
            'galeri' => $this->galeriModel->orderBy('id', 'DESC')->findAll(),
        ]);
    }

    public function create()
    {
        return view('galeri/create', [
            'title'  => 'Tambah Galeri',
            'errors' => session()->getFlashdata('errors') ?? [],
        ]);
    }

    public function store()
    {
        $rules = [
            'judul'     => 'required|min_length[3]',
            'deskripsi' => 'permit_empty',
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

        $this->galeriModel->insert([
            'judul'     => (string) $this->request->getPost('judul'),
            'gambar'    => $gambarName,
            'deskripsi' => (string) $this->request->getPost('deskripsi'),
        ]);

        return redirect()->to('/galeri')->with('success', 'Data galeri berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $galeri = $this->galeriModel->find((int) $id);
        if (! $galeri) {
            return redirect()->to('/galeri')->with('error', 'Data galeri tidak ditemukan.');
        }

        return view('galeri/edit', [
            'title'  => 'Edit Galeri',
            'galeri' => $galeri,
            'errors' => session()->getFlashdata('errors') ?? [],
        ]);
    }

    public function update($id)
    {
        $id    = (int) $id;
        $galeri = $this->galeriModel->find($id);
        if (! $galeri) {
            return redirect()->to('/galeri')->with('error', 'Data galeri tidak ditemukan.');
        }

        $rules = [
            'judul'     => 'required|min_length[3]',
            'deskripsi' => 'permit_empty',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $gambarName = $galeri['gambar'] ?? null;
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

        $this->galeriModel->update($id, [
            'judul'     => (string) $this->request->getPost('judul'),
            'gambar'    => $gambarName,
            'deskripsi' => (string) $this->request->getPost('deskripsi'),
        ]);

        return redirect()->to('/galeri')->with('success', 'Data galeri berhasil diupdate.');
    }

    public function delete($id)
    {
        $this->galeriModel->delete((int) $id);
        return redirect()->to('/galeri')->with('success', 'Data galeri berhasil dihapus.');
    }
}
