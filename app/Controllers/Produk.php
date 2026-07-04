<?php

namespace App\Controllers;

use App\Models\ProductModel;

class Produk extends BaseController
{
    private ProductModel $productModel;

    public function __construct()
    {
        $this->productModel = new ProductModel();
    }

    // List produk (admin)
    public function index()
    {
        $data = [
            'title'    => 'Data Produk',
            'products' => $this->productModel->orderBy('id', 'DESC')->findAll(),
        ];

        return view('produk/index', $data);
    }

    // Form tambah produk
    public function create()
    {
        $data = [
            'title'  => 'Tambah Produk',
            'errors' => session()->getFlashdata('errors') ?? [],
        ];

        return view('produk/create', $data);
    }

    // Simpan produk baru
    public function store()
    {
        $rules = [
            'nama'       => 'required|min_length[3]',
            'deskripsi'  => 'permit_empty',
            'harga'      => 'required|numeric',
            'stok'       => 'required|integer',
            'kategori'   => 'permit_empty',
            'status'     => 'required|in_list[aktif,nonaktif]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->productModel->insert([
            'nama'       => $this->request->getPost('nama'),
            'deskripsi'  => $this->request->getPost('deskripsi'),
            'harga'      => $this->request->getPost('harga'),
            'stok'       => $this->request->getPost('stok'),
            'kategori'   => $this->request->getPost('kategori'),
            'status'     => $this->request->getPost('status'),
        ]);

        return redirect()->to('/produk')->with('success', 'Produk berhasil ditambahkan');
    }

    // Form edit produk
    public function edit($id)
    {
        $product = $this->productModel->find((int) $id);

        if (!$product) {
            return redirect()->to('/produk')->with('error', 'Produk tidak ditemukan');
        }

        $data = [
            'title'   => 'Edit Produk',
            'product' => $product,
            'errors'  => session()->getFlashdata('errors') ?? [],
        ];

        return view('produk/edit', $data);
    }

    // Update produk
    public function update($id)
    {
        $id = (int) $id;
        $product = $this->productModel->find($id);

        if (!$product) {
            return redirect()->to('/produk')->with('error', 'Produk tidak ditemukan');
        }

        $rules = [
            'nama'       => 'required|min_length[3]',
            'deskripsi'  => 'permit_empty',
            'harga'      => 'required|numeric',
            'stok'       => 'required|integer',
            'kategori'   => 'permit_empty',
            'status'     => 'required|in_list[aktif,nonaktif]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->productModel->update($id, [
            'nama'       => $this->request->getPost('nama'),
            'deskripsi'  => $this->request->getPost('deskripsi'),
            'harga'      => $this->request->getPost('harga'),
            'stok'       => $this->request->getPost('stok'),
            'kategori'   => $this->request->getPost('kategori'),
            'status'     => $this->request->getPost('status'),
        ]);

        return redirect()->to('/produk')->with('success', 'Produk berhasil diupdate');
    }

    // Hapus produk
    public function delete($id)
    {
        $this->productModel->delete((int) $id);
        return redirect()->to('/produk')->with('success', 'Produk berhasil dihapus');
    }
}
