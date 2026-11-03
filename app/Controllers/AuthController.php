<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;

class AuthController extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function login()
    {
        $session = session();
        if ($session->get('is_logged_in')) {
            return redirect()->to(site_url('dashboard'));
        }

        if ($this->request->is('post')) {
            $username = trim($this->request->getPost('username') ?? '');
            $password = trim($this->request->getPost('password') ?? '');

            if (empty($username) || empty($password)) {
                return redirect()->back()->withInput()->with('error', 'Username dan Password wajib diisi!');
            }

            $user = $this->userModel->where('username', $username)->first();

            if (!$user) {
                return redirect()->back()->withInput()->with('error', 'Username tidak terdaftar!');
            }

            if ((int)$user['is_active'] !== 1) {
                return redirect()->back()->withInput()->with('error', 'Akun Anda dinonaktifkan. Hubungi Administrator!');
            }

            if (!password_verify($password, $user['password'])) {
                return redirect()->back()->withInput()->with('error', 'Password yang Anda masukkan salah!');
            }

            // Set session
            $session->set([
                'user_id'      => $user['id'],
                'username'     => $user['username'],
                'nama_lengkap' => $user['nama_lengkap'],
                'role'         => $user['role'],
                'email'        => $user['email'],
                'is_logged_in' => true,
            ]);

            return redirect()->to(site_url('dashboard'))->with('success', 'Selamat datang, ' . $user['nama_lengkap'] . '!');
        }

        return view('auth/login', [
            'title' => 'Login - Sistem Pemesanan Jadwal Operasi',
        ]);
    }

    public function logout()
    {
        $session = session();
        $session->destroy();
        return redirect()->to(site_url('login'))->with('success', 'Anda telah berhasil logout.');
    }
}

