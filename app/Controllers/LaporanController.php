<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\JadwalOperasiModel;
use App\Models\ProgramOperasiModel;
use App\Models\RuanganPerawatModel;
use App\Models\JenisPasienModel;
use App\Models\KasusModel;
use App\Models\DivisiBedahModel;
use App\Models\DokterModel;
use App\Models\AnastesiModel;

class LaporanController extends BaseController
{
    protected $jadwalModel;
    protected $programModel;
    protected $ruanganModel;
    protected $jenisPasienModel;
    protected $kasusModel;
    protected $divisiModel;
    protected $dokterModel;
    protected $anastesiModel;

    public function __construct()
    {
        $this->jadwalModel      = new JadwalOperasiModel();
        $this->programModel     = new ProgramOperasiModel();
        $this->ruanganModel     = new RuanganPerawatModel();
        $this->jenisPasienModel = new JenisPasienModel();
        $this->kasusModel       = new KasusModel();
        $this->divisiModel      = new DivisiBedahModel();
        $this->dokterModel      = new DokterModel();
        $this->anastesiModel    = new AnastesiModel();
    }

    public function index()
    {
        $startDate    = $this->request->getGet('start_date') ?? date('Y-m-d');
        $endDate      = $this->request->getGet('end_date') ?? date('Y-m-d');
        $filterKasus  = $this->request->getGet('id_kasus') ?? '';
        $filterDivisi = $this->request->getGet('id_divisi') ?? '';
        $filterDokter = $this->request->getGet('id_dokter') ?? '';
        $filterRuang  = $this->request->getGet('id_ruang') ?? '';
        $filterStatus = $this->request->getGet('status') ?? '';

        $filters = [
            'start_date' => $startDate,
            'end_date'   => $endDate,
        ];
        if (!empty($filterKasus))  $filters['id_kasus']  = $filterKasus;
        if (!empty($filterDivisi)) $filters['id_divisi'] = $filterDivisi;
        if (!empty($filterDokter)) $filters['id_dokter'] = $filterDokter;
        if (!empty($filterRuang))  $filters['id_ruang']  = $filterRuang;
        if (!empty($filterStatus)) $filters['status']    = $filterStatus;

        $laporanList = $this->jadwalModel->getJadwalComplete(null, $filters);

        // Calculate summary aggregations
        $rekapKasus = [];
        $rekapDivisi = [];
        $rekapStatus = ['TERJADWAL' => 0, 'SELESAI' => 0, 'BATAL' => 0];

        foreach ($laporanList as $row) {
            $kasusName = $row['nama_kasus'] ?? 'Lainnya';
            $rekapKasus[$kasusName] = ($rekapKasus[$kasusName] ?? 0) + 1;

            $divisiName = $row['nama_divisi'] ?? 'Lainnya';
            $rekapDivisi[$divisiName] = ($rekapDivisi[$divisiName] ?? 0) + 1;

            $status = $row['status'] ?? 'TERJADWAL';
            if (isset($rekapStatus[$status])) {
                $rekapStatus[$status]++;
            }
        }

        return view('laporan/index', [
            'title'        => 'Laporan Jadwal Operasi',
            'laporanList'  => $laporanList,
            'rekapKasus'   => $rekapKasus,
            'rekapDivisi'  => $rekapDivisi,
            'rekapStatus'  => $rekapStatus,
            'programs'     => $this->programModel->where('status', 'aktif')->findAll(),
            'ruangans'     => $this->ruanganModel->where('status', 'aktif')->findAll(),
            'jenisPasiens' => $this->jenisPasienModel->where('status', 'aktif')->findAll(),
            'kasuses'      => $this->kasusModel->where('status', 'aktif')->findAll(),
            'divisis'      => $this->divisiModel->where('status', 'aktif')->findAll(),
            'dokters'      => $this->dokterModel->where('status', 'aktif')->findAll(),
            'anastesis'    => $this->anastesiModel->where('status', 'aktif')->findAll(),
            'filters'      => [
                'start_date' => $startDate,
                'end_date'   => $endDate,
                'id_kasus'   => $filterKasus,
                'id_divisi'  => $filterDivisi,
                'id_dokter'  => $filterDokter,
                'id_ruang'   => $filterRuang,
                'status'     => $filterStatus,
            ],
        ]);
    }

    public function cetak()
    {
        $startDate    = $this->request->getGet('start_date') ?? date('Y-m-d');
        $endDate      = $this->request->getGet('end_date') ?? date('Y-m-d');
        $filterKasus  = $this->request->getGet('id_kasus') ?? '';
        $filterDivisi = $this->request->getGet('id_divisi') ?? '';
        $filterDokter = $this->request->getGet('id_dokter') ?? '';
        $filterRuang  = $this->request->getGet('id_ruang') ?? '';
        $filterStatus = $this->request->getGet('status') ?? '';

        $filters = [
            'start_date' => $startDate,
            'end_date'   => $endDate,
        ];
        if (!empty($filterKasus))  $filters['id_kasus']  = $filterKasus;
        if (!empty($filterDivisi)) $filters['id_divisi'] = $filterDivisi;
        if (!empty($filterDokter)) $filters['id_dokter'] = $filterDokter;
        if (!empty($filterRuang))  $filters['id_ruang']  = $filterRuang;
        if (!empty($filterStatus)) $filters['status']    = $filterStatus;

        $laporanList = $this->jadwalModel->getJadwalComplete(null, $filters);

        // Fetch filter labels for the report header
        $kasusLabel = 'Semua Kasus';
        if (!empty($filterKasus)) {
            $k = $this->kasusModel->find($filterKasus);
            if ($k) $kasusLabel = $k['nama_kasus'];
        }

        $divisiLabel = 'Semua Divisi';
        if (!empty($filterDivisi)) {
            $d = $this->divisiModel->find($filterDivisi);
            if ($d) $divisiLabel = $d['nama_divisi'];
        }

        return view('laporan/cetak', [
            'title'       => 'Cetak Laporan Jadwal Operasi',
            'laporanList' => $laporanList,
            'startDate'   => $startDate,
            'endDate'     => $endDate,
            'kasusLabel'  => $kasusLabel,
            'divisiLabel' => $divisiLabel,
        ]);
    }

    public function exportExcel()
    {
        $startDate    = $this->request->getGet('start_date') ?? date('Y-m-d');
        $endDate      = $this->request->getGet('end_date') ?? date('Y-m-d');
        $filterKasus  = $this->request->getGet('id_kasus') ?? '';
        $filterDivisi = $this->request->getGet('id_divisi') ?? '';
        $filterDokter = $this->request->getGet('id_dokter') ?? '';
        $filterRuang  = $this->request->getGet('id_ruang') ?? '';
        $filterStatus = $this->request->getGet('status') ?? '';

        $filters = [
            'start_date' => $startDate,
            'end_date'   => $endDate,
        ];
        if (!empty($filterKasus))  $filters['id_kasus']  = $filterKasus;
        if (!empty($filterDivisi)) $filters['id_divisi'] = $filterDivisi;
        if (!empty($filterDokter)) $filters['id_dokter'] = $filterDokter;
        if (!empty($filterRuang))  $filters['id_ruang']  = $filterRuang;
        if (!empty($filterStatus)) $filters['status']    = $filterStatus;

        $laporanList = $this->jadwalModel->getJadwalComplete(null, $filters);

        $filename = 'Laporan_Operasi_' . str_replace('-', '', $startDate) . '_' . str_replace('-', '', $endDate) . '.xls';

        header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment; filename=\"$filename\"");
        header("Pragma: no-cache");
        header("Expires: 0");

        return view('jadwal/export_excel', [
            'jadwalList' => $laporanList,
        ]);
    }
}

