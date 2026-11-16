<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AdminFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();
        if (!$session->get('is_logged_in')) {
            return redirect()->to(site_url('login'))->with('error', 'Silakan login terlebih dahulu.');
        }

        $role       = $session->get('role');
        $roleId     = trim((string)($session->get('role_id') ?? ''));
        $authSource = $session->get('auth_source');

        // Khusus akun SIMRS: HANYA role_id '000000000000' yang berhak mengakses Menu Master
        if ($authSource === 'simrs') {
            if ($roleId !== '000000000000' || $role !== 'admin') {
                return redirect()->to(site_url('jadwal'))->with('error', 'Akses ditolak! Menu Master hanya dapat diakses oleh user dengan Role ID 000000000000.');
            }
        } else {
            // Untuk akun lokal (MySQL)
            if ($role !== 'admin') {
                return redirect()->to(site_url('jadwal'))->with('error', 'Akses ditolak! Anda tidak memiliki izin untuk mengakses menu Master Data.');
            }
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Do nothing
    }
}

