<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Default redirect
$routes->get('/', static function () {
    return redirect()->to(session()->get('is_logged_in') ? site_url('dashboard') : site_url('login'));
});

// Authentication
$routes->match(['get', 'post'], 'login', 'AuthController::login');
$routes->get('logout', 'AuthController::logout');

// Protected Routes (Admin & User)
$routes->group('', ['filter' => 'auth'], static function ($routes) {
    // Dashboard
    $routes->get('dashboard', 'DashboardController::index');

    // Pemesanan & Jadwal Operasi
    $routes->get('jadwal', 'JadwalController::index');
    $routes->get('jadwal/create', 'JadwalController::create');
    $routes->post('jadwal/store', 'JadwalController::store');
    $routes->post('jadwal/sync-spreadsheet', 'JadwalController::syncSpreadsheet');
    $routes->match(['get', 'post'], 'jadwal/cari-pasien', 'JadwalController::cariPasien');
    $routes->match(['get', 'post'], 'jadwal/cek-duplikat', 'JadwalController::cekDuplikat');
    $routes->get('jadwal/edit/(:num)', 'JadwalController::edit/$1');
    $routes->post('jadwal/update/(:num)', 'JadwalController::update/$1');
    $routes->get('jadwal/detail/(:num)', 'JadwalController::detail/$1');
    $routes->post('jadwal/cancel/(:num)', 'JadwalController::cancel/$1');
    $routes->post('jadwal/updateStatus/(:num)', 'JadwalController::updateStatus/$1');
    $routes->get('jadwal/delete/(:num)', 'JadwalController::delete/$1');
    $routes->get('jadwal/print/(:num)', 'JadwalController::printSingle/$1');
    $routes->get('jadwal/export-excel', 'JadwalController::exportExcel');

    // Laporan
    $routes->get('laporan', 'LaporanController::index');
    $routes->get('laporan/cetak', 'LaporanController::cetak');
    $routes->get('laporan/export-excel', 'LaporanController::exportExcel');
});

// Admin-Only Master Data Routes
$routes->group('master', ['filter' => 'admin'], static function ($routes) {
    // 1. Program Operasi
    $routes->get('program', 'MasterProgramController::index');
    $routes->post('program/store', 'MasterProgramController::store');
    $routes->post('program/update/(:num)', 'MasterProgramController::update/$1');
    $routes->get('program/delete/(:num)', 'MasterProgramController::delete/$1');

    // 2. Ruangan Perawat
    $routes->get('ruangan', 'MasterRuanganController::index');
    $routes->get('ruangan/sync', 'MasterRuanganController::sync');
    $routes->post('ruangan/store', 'MasterRuanganController::store');
    $routes->post('ruangan/update/(:num)', 'MasterRuanganController::update/$1');
    $routes->get('ruangan/delete/(:num)', 'MasterRuanganController::delete/$1');

    // 3. Jenis Pasien
    $routes->get('jenispasien', 'MasterJenisPasienController::index');
    $routes->post('jenispasien/store', 'MasterJenisPasienController::store');
    $routes->post('jenispasien/update/(:num)', 'MasterJenisPasienController::update/$1');
    $routes->get('jenispasien/delete/(:num)', 'MasterJenisPasienController::delete/$1');

    // 4. Kasus Bedah
    $routes->get('kasus', 'MasterKasusController::index');
    $routes->post('kasus/store', 'MasterKasusController::store');
    $routes->post('kasus/update/(:num)', 'MasterKasusController::update/$1');
    $routes->get('kasus/delete/(:num)', 'MasterKasusController::delete/$1');

    // 5. Divisi Bedah
    $routes->get('divisi', 'MasterDivisiController::index');
    $routes->post('divisi/store', 'MasterDivisiController::store');
    $routes->post('divisi/update/(:num)', 'MasterDivisiController::update/$1');
    $routes->get('divisi/delete/(:num)', 'MasterDivisiController::delete/$1');

    // 6. Dokter DPJP Bedah
    $routes->get('dokter', 'MasterDokterController::index');
    $routes->get('dokter/sync', 'MasterDokterController::sync');
    $routes->post('dokter/store', 'MasterDokterController::store');
    $routes->post('dokter/update/(:num)', 'MasterDokterController::update/$1');
    $routes->get('dokter/delete/(:num)', 'MasterDokterController::delete/$1');

    // 7. Dokter / Tim Anastesi
    $routes->get('anastesi', 'MasterAnastesiController::index');
    $routes->post('anastesi/store', 'MasterAnastesiController::store');
    $routes->post('anastesi/update/(:num)', 'MasterAnastesiController::update/$1');
    $routes->get('anastesi/delete/(:num)', 'MasterAnastesiController::delete/$1');

    // 8. User Management
    $routes->get('users', 'MasterUserController::index');
    $routes->post('users/store', 'MasterUserController::store');
    $routes->post('users/update/(:num)', 'MasterUserController::update/$1');
    $routes->get('users/delete/(:num)', 'MasterUserController::delete/$1');
});
