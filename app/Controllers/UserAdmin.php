<?php

namespace App\Controllers;

use App\Models\UserModel;

class UserAdmin extends BaseController
{
    private UserModel $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function index()
    {
        return view('user_admin/index', [
            'title' => 'User Admin',
            'users' => $this->userModel->orderBy('id', 'DESC')->findAll(),
        ]);
    }

    public function create()
    {
        return view('user_admin/create', [
            'title'  => 'Tambah User',
            'errors' => session()->getFlashdata('errors') ?? [],
        ]);
    }

    public function store()
    {
        $rules = [
            'username'     => 'required|min_length[3]|is_unique[users.username]',
            'password'     => 'required|min_length[6]',
            'nama_lengkap' => 'required|min_length[3]',
            'email'        => 'permit_empty|valid_email|is_unique[users.email]',
            'role'         => 'required|in_list[admin]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->userModel->insert([
            'username'     => (string) $this->request->getPost('username'),
            'password'     => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            'nama_lengkap' => (string) $this->request->getPost('nama_lengkap'),
            'email'        => (string) $this->request->getPost('email'),
            'role'         => (string) $this->request->getPost('role'),
        ]);

        return redirect()->to('/user-admin')->with('success', 'User admin berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $user = $this->userModel->find((int) $id);
        if (! $user) {
            return redirect()->to('/user-admin')->with('error', 'User tidak ditemukan.');
        }

        return view('user_admin/edit', [
            'title' => 'Edit User',
            'user'  => $user,
            'errors' => session()->getFlashdata('errors') ?? [],
        ]);
    }

    public function update($id)
    {
        $id = (int) $id;
        $user = $this->userModel->find($id);
        if (! $user) {
            return redirect()->to('/user-admin')->with('error', 'User tidak ditemukan.');
        }

        $rules = [
            'username'     => 'required|min_length[3]|is_unique[users.username,id,' . $id . ']',
            'password'     => 'permit_empty|min_length[6]',
            'nama_lengkap' => 'required|min_length[3]',
            'email'        => 'permit_empty|valid_email|is_unique[users.email,id,' . $id . ']',
            'role'         => 'required|in_list[admin]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $password = (string) $this->request->getPost('password');
        $payload = [
            'username'     => (string) $this->request->getPost('username'),
            'nama_lengkap' => (string) $this->request->getPost('nama_lengkap'),
            'email'        => (string) $this->request->getPost('email'),
            'role'         => (string) $this->request->getPost('role'),
        ];

        if ($password !== '') {
            $payload['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        $this->userModel->update($id, $payload);

        return redirect()->to('/user-admin')->with('success', 'User admin berhasil diupdate.');
    }

    public function delete($id)
    {
        $this->userModel->delete((int) $id);
        return redirect()->to('/user-admin')->with('success', 'User admin berhasil dihapus.');
    }
}

