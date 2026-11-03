<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\JadwalOperasiModel;
use App\Models\ProgramOperasiModel;
use App\Models\RuanganPerawatModel;
use App\Models\DokterModel;

class DashboardController extends BaseController
{
    protected $jadwalModel;

    public function __construct()
    {
        $this->jadwalModel = new JadwalOperasiModel();
    }

    public function index()
    {
        $stats = $this->jadwalModel->getDashboardStats();

        // Get upcoming surgeries (5 latest)
        $latestJadwal = $this->jadwalModel->getJadwalComplete(null, []);
        $latestJadwal = array_slice($latestJadwal, 0, 7);

        return view('dashboard/index', [
            'title'        => 'Dashboard - Jadwal Operasi',
            'stats'        => $stats,
            'latestJadwal' => $latestJadwal,
        ]);
    }
}

