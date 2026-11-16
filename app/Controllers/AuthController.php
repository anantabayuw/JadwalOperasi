<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\AppUserModel;

class AuthController extends BaseController
{
    protected $userModel;
    protected $appUserModel;

    public function __construct()
    {
        // Model database lokal MySQL (db_jadwal_operasi)
        $this->userModel = new UserModel();

        // Model database kedua PostgreSQL (SIMRS / Kardinah)
        $this->appUserModel = new AppUserModel();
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

            $authenticated = false;
            $sessionData   = [];

            // -------------------------------------------------------------
            // TAHAP 1: Coba Autentikasi via PostgreSQL SIMRS (Tabel app_user)
            // -------------------------------------------------------------
            try {
                $appUser = $this->appUserModel->findActiveUserWithRole($username);
                if ($appUser) {
                    if (!password_verify($password, $appUser['user_password'])) {
                        return redirect()->back()->withInput()->with('error', 'Password yang Anda masukkan salah!');
                    }

                    // Sesuai ketentuan: Yang bisa mengakses menu master HANYA role_id = '000000000000'
                    // Selain itu (misal IT, Dokter, Perawat, Pegawai, dll.) HANYA bisa menu pelayanan
                    $roleId  = trim((string)($appUser['role_id'] ?? ''));
                    $isAdmin = ($roleId === '000000000000');
                    $assignedRole = $isAdmin ? 'admin' : 'user';

                    // Sinkronisasi data user SIMRS ke tabel users lokal (MySQL)
                    // Bertujuan agar relasi foreign/join created_by pada jadwal operasi tetap valid
                    $localUser = $this->userModel->where('username', $appUser['user_name'])->first();
                    $namaLengkap = !empty($appUser['user_realname']) ? $appUser['user_realname'] : $appUser['user_name'];

                    if (!$localUser) {
                        $userId = $this->userModel->skipValidation(true)->insert([
                            'username'     => $appUser['user_name'],
                            'password'     => $appUser['user_password'],
                            'nama_lengkap' => mb_substr($namaLengkap, 0, 100),
                            'role'         => $assignedRole,
                            'email'        => null,
                            'is_active'    => 1,
                        ]);
                    } else {
                        $this->userModel->skipValidation(true)->update($localUser['id'], [
                            'password'     => $appUser['user_password'],
                            'nama_lengkap' => mb_substr($namaLengkap, 0, 100),
                            'role'         => $assignedRole,
                            'is_active'    => 1,
                        ]);
                        $userId = $localUser['id'];
                    }

                    $sessionData = [
                        'user_id'       => $userId,
                        'username'      => $appUser['user_name'],
                        'nama_lengkap'  => $namaLengkap,
                        'role'          => $assignedRole,
                        'role_id'       => $roleId,
                        'email'         => '',
                        'is_logged_in'  => true,
                        'auth_source'   => 'simrs',
                        'simrs_user_id' => $appUser['user_id'],
                        'role_nm'       => $appUser['role_nm'] ?? '',
                    ];
                    $authenticated = true;
                }
            } catch (\Throwable $e) {
                // Log jika koneksi PostgreSQL mengalami kendala jaringan
                log_message('error', 'SIMRS PostgreSQL Auth Exception: ' . $e->getMessage());
            }

            // -------------------------------------------------------------
            // TAHAP 2: Fallback ke Database Lokal MySQL (Tabel users)
            // Berguna jika user adalah admin lokal atau server PostgreSQL offline
            // -------------------------------------------------------------
            if (!$authenticated) {
                $localUser = $this->userModel->where('username', $username)->first();
                if ($localUser) {
                    if ((int)$localUser['is_active'] !== 1) {
                        return redirect()->back()->withInput()->with('error', 'Akun Anda dinonaktifkan. Hubungi Administrator!');
                    }

                    if (password_verify($password, $localUser['password'])) {
                        $sessionData = [
                            'user_id'      => $localUser['id'],
                            'username'     => $localUser['username'],
                            'nama_lengkap' => $localUser['nama_lengkap'],
                            'role'         => $localUser['role'],
                            'role_id'      => ($localUser['role'] === 'admin') ? '000000000000' : 'user',
                            'email'        => $localUser['email'],
                            'is_logged_in' => true,
                            'auth_source'  => 'local',
                        ];
                        $authenticated = true;
                    } else {
                        return redirect()->back()->withInput()->with('error', 'Password yang Anda masukkan salah!');
                    }
                }
            }

            if (!$authenticated) {
                return redirect()->back()->withInput()->with('error', 'Username tidak terdaftar!');
            }

            // Set session
            $session->set($sessionData);

            return redirect()->to(site_url('dashboard'))->with('success', 'Selamat datang, ' . $sessionData['nama_lengkap'] . '!');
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
