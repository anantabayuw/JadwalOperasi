<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;

class MasterUserController extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function index()
    {
        return view('master/user/index', [
            'title' => 'Master Pengguna (Admin & User)',
            'users' => $this->userModel->orderBy('id', 'ASC')->findAll(),
        ]);
    }

    public function store()
    {
        $rules = [
            'username'     => 'required|min_length[3]|max_length[50]|is_unique[users.username]',
            'password'     => 'required|min_length[4]',
            'nama_lengkap' => 'required|min_length[3]|max_length[100]',
            'role'         => 'required|in_list[admin,user]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->userModel->insert([
            'username'     => trim($this->request->getPost('username')),
            'password'     => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'nama_lengkap' => trim($this->request->getPost('nama_lengkap')),
            'role'         => $this->request->getPost('role'),
            'email'        => trim($this->request->getPost('email') ?? ''),
            'is_active'    => $this->request->getPost('is_active') ?? 1,
        ]);

        return redirect()->to(site_url('master/users'))->with('success', 'User baru berhasil didaftarkan!');
    }

    public function update($id)
    {
        $user = $this->userModel->find($id);
        if (!$user) {
            return redirect()->to(site_url('master/users'))->with('error', 'User tidak ditemukan!');
        }

        $rules = [
            'nama_lengkap' => 'required|min_length[3]|max_length[100]',
            'role'         => 'required|in_list[admin,user]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $updateData = [
            'nama_lengkap' => trim($this->request->getPost('nama_lengkap')),
            'role'         => $this->request->getPost('role'),
            'email'        => trim($this->request->getPost('email') ?? ''),
            'is_active'    => $this->request->getPost('is_active') ?? 1,
        ];

        // If password is provided, update password
        $newPassword = $this->request->getPost('password');
        if (!empty($newPassword)) {
            $updateData['password'] = password_hash($newPassword, PASSWORD_DEFAULT);
        }

        $this->userModel->update($id, $updateData);

        return redirect()->to(site_url('master/users'))->with('success', 'Data user berhasil diperbarui!');
    }

    public function delete($id)
    {
        $currentUserId = session()->get('user_id');
        if ((int)$id === (int)$currentUserId) {
            return redirect()->to(site_url('master/users'))->with('error', 'Anda tidak dapat menghapus akun Anda sendiri!');
        }

        $this->userModel->delete($id);
        return redirect()->to(site_url('master/users'))->with('success', 'User berhasil dihapus!');
    }
}

