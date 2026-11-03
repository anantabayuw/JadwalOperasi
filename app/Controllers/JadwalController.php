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

class JadwalController extends BaseController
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

    /**
     * Tampilan Utama Jadwal Operasi (Sesuai Lampiran Gambar)
     */
    public function index()
    {
        $filterDate     = $this->request->getGet('tanggal') ?? '';
        $filterKasus    = $this->request->getGet('id_kasus') ?? '';
        $filterDivisi   = $this->request->getGet('id_divisi') ?? '';
        $filterDokter   = $this->request->getGet('id_dokter') ?? '';
        $filterRuang    = $this->request->getGet('id_ruang') ?? '';
        $filterStatus   = $this->request->getGet('status') ?? '';

        $filters = [];
        if (!empty($filterDate)) $filters['tanggal'] = $filterDate;
        if (!empty($filterKasus)) $filters['id_kasus'] = $filterKasus;
        if (!empty($filterDivisi)) $filters['id_divisi'] = $filterDivisi;
        if (!empty($filterDokter)) $filters['id_dokter'] = $filterDokter;
        if (!empty($filterRuang)) $filters['id_ruang'] = $filterRuang;
        if (!empty($filterStatus)) $filters['status'] = $filterStatus;

        $jadwalList = $this->jadwalModel->getJadwalComplete(null, $filters);

        return view('jadwal/index', [
            'title'        => 'Daftar Pemesanan Jadwal Operasi',
            'jadwalList'   => $jadwalList,
            'programs'     => $this->programModel->where('status', 'aktif')->findAll(),
            'ruangans'     => $this->ruanganModel->where('status', 'aktif')->findAll(),
            'jenisPasiens' => $this->jenisPasienModel->where('status', 'aktif')->findAll(),
            'kasuses'      => $this->kasusModel->where('status', 'aktif')->findAll(),
            'divisis'      => $this->divisiModel->where('status', 'aktif')->findAll(),
            'dokters'      => $this->dokterModel->where('status', 'aktif')->findAll(),
            'anastesis'    => $this->anastesiModel->where('status', 'aktif')->findAll(),
            'filters'      => [
                'tanggal'   => $filterDate,
                'id_kasus'  => $filterKasus,
                'id_divisi' => $filterDivisi,
                'id_dokter' => $filterDokter,
                'id_ruang'  => $filterRuang,
                'status'    => $filterStatus,
            ],
        ]);
    }

    /**
     * Form Pemesanan Jadwal Operasi
     */
    public function create()
    {
        return view('jadwal/create', [
            'title'        => 'Form Pemesanan Jadwal Operasi',
            'programs'     => $this->programModel->where('status', 'aktif')->findAll(),
            'ruangans'     => $this->ruanganModel->where('status', 'aktif')->findAll(),
            'jenisPasiens' => $this->jenisPasienModel->where('status', 'aktif')->findAll(),
            'kasuses'      => $this->kasusModel->where('status', 'aktif')->findAll(),
            'divisis'      => $this->divisiModel->where('status', 'aktif')->findAll(),
            'dokters'      => $this->dokterModel->where('status', 'aktif')->findAll(),
            'anastesis'    => $this->anastesiModel->where('status', 'aktif')->findAll(),
        ]);
    }

    /**
     * Simpan Pemesanan Baru
     */
    public function store()
    {
        $validationRules = [
            'id_program'      => 'required',
            'tanggal_operasi' => 'required|valid_date',
            'nama_pasien'     => 'required|min_length[2]|max_length[150]',
            'no_rm'           => 'required|max_length[50]',
            'umur'            => 'required|max_length[50]',
            'jenis_kelamin'   => 'required',
            'id_ruang'        => 'required',
            'id_pembayaran'   => 'required',
            'diagnosa'        => 'required',
            'tindakan'        => 'required',
            'id_kasus'        => 'required',
            'id_divisi'       => 'required',
            'id_dokter'       => 'required',
            'id_anastesi'     => 'required',
        ];

        if (!$this->validate($validationRules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $tanggalOperasi = $this->request->getPost('tanggal_operasi');
        $kodeBooking    = $this->jadwalModel->generateKodeBooking($tanggalOperasi);
        $userId         = session()->get('user_id');

        $jamPemesananCustom = $this->request->getPost('jam_pemesanan');
        $jamPemesanan = !empty($jamPemesananCustom) ? date('Y-m-d H:i:s', strtotime($jamPemesananCustom)) : date('Y-m-d H:i:s');

        $data = [
            'kode_booking'          => $kodeBooking,
            'jam_pemesanan'         => $jamPemesanan,
            'id_program'            => $this->request->getPost('id_program'),
            'tanggal_operasi'       => $tanggalOperasi,
            'jam_operasi'           => $this->request->getPost('jam_operasi') ?: null,
            'nama_pasien'           => trim($this->request->getPost('nama_pasien')),
            'no_rm'                 => trim($this->request->getPost('no_rm')),
            'umur'                  => trim($this->request->getPost('umur')),
            'jenis_kelamin'         => $this->request->getPost('jenis_kelamin'),
            'id_ruang'              => $this->request->getPost('id_ruang'),
            'id_pembayaran'         => $this->request->getPost('id_pembayaran'),
            'diagnosa'              => trim($this->request->getPost('diagnosa')),
            'tindakan'              => trim($this->request->getPost('tindakan')),
            'id_kasus'              => $this->request->getPost('id_kasus'),
            'id_divisi'             => $this->request->getPost('id_divisi'),
            'id_dokter'             => $this->request->getPost('id_dokter'),
            'id_anastesi'           => $this->request->getPost('id_anastesi'),
            'no_wa'                 => trim($this->request->getPost('no_wa') ?? ''),
            'status'                => 'TERJADWAL',
            'keterangan_pembatalan' => null,
            'created_by'            => $userId,
        ];

        $this->jadwalModel->insert($data);

        return redirect()->to(site_url('jadwal'))->with('success', "Pemesanan jadwal operasi untuk pasien {$data['nama_pasien']} berhasil disimpan! Kode: {$kodeBooking}");
    }

    /**
     * Edit Jadwal
     */
    public function edit($id)
    {
        $jadwal = $this->jadwalModel->find($id);
        if (!$jadwal) {
            return redirect()->to(site_url('jadwal'))->with('error', 'Data jadwal operasi tidak ditemukan!');
        }

        return view('jadwal/edit', [
            'title'        => 'Edit Pemesanan Jadwal Operasi',
            'jadwal'       => $jadwal,
            'programs'     => $this->programModel->where('status', 'aktif')->findAll(),
            'ruangans'     => $this->ruanganModel->where('status', 'aktif')->findAll(),
            'jenisPasiens' => $this->jenisPasienModel->where('status', 'aktif')->findAll(),
            'kasuses'      => $this->kasusModel->where('status', 'aktif')->findAll(),
            'divisis'      => $this->divisiModel->where('status', 'aktif')->findAll(),
            'dokters'      => $this->dokterModel->where('status', 'aktif')->findAll(),
            'anastesis'    => $this->anastesiModel->where('status', 'aktif')->findAll(),
        ]);
    }

    /**
     * Update Jadwal
     */
    public function update($id)
    {
        $jadwal = $this->jadwalModel->find($id);
        if (!$jadwal) {
            return redirect()->to(site_url('jadwal'))->with('error', 'Data jadwal tidak ditemukan!');
        }

        $validationRules = [
            'id_program'      => 'required',
            'tanggal_operasi' => 'required|valid_date',
            'nama_pasien'     => 'required|min_length[2]|max_length[150]',
            'no_rm'           => 'required|max_length[50]',
            'umur'            => 'required|max_length[50]',
            'jenis_kelamin'   => 'required',
            'id_ruang'        => 'required',
            'id_pembayaran'   => 'required',
            'diagnosa'        => 'required',
            'tindakan'        => 'required',
            'id_kasus'        => 'required',
            'id_divisi'       => 'required',
            'id_dokter'       => 'required',
            'id_anastesi'     => 'required',
        ];

        if (!$this->validate($validationRules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'id_program'      => $this->request->getPost('id_program'),
            'tanggal_operasi' => $this->request->getPost('tanggal_operasi'),
            'jam_operasi'     => $this->request->getPost('jam_operasi') ?: null,
            'nama_pasien'     => trim($this->request->getPost('nama_pasien')),
            'no_rm'           => trim($this->request->getPost('no_rm')),
            'umur'            => trim($this->request->getPost('umur')),
            'jenis_kelamin'   => $this->request->getPost('jenis_kelamin'),
            'id_ruang'        => $this->request->getPost('id_ruang'),
            'id_pembayaran'   => $this->request->getPost('id_pembayaran'),
            'diagnosa'        => trim($this->request->getPost('diagnosa')),
            'tindakan'        => trim($this->request->getPost('tindakan')),
            'id_kasus'        => $this->request->getPost('id_kasus'),
            'id_divisi'       => $this->request->getPost('id_divisi'),
            'id_dokter'       => $this->request->getPost('id_dokter'),
            'id_anastesi'     => $this->request->getPost('id_anastesi'),
            'no_wa'           => trim($this->request->getPost('no_wa') ?? ''),
            'status'          => $this->request->getPost('status') ?: $jadwal['status'],
        ];

        $this->jadwalModel->update($id, $data);

        return redirect()->to(site_url('jadwal'))->with('success', 'Data pemesanan jadwal operasi berhasil diperbarui!');
    }

    /**
     * Detail Modal / Halaman
     */
    public function detail($id)
    {
        $jadwal = $this->jadwalModel->getJadwalComplete($id);
        if (!$jadwal) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Data tidak ditemukan!']);
        }

        if ($this->request->isAJAX()) {
            return $this->response->setJSON(['status' => 'success', 'data' => $jadwal]);
        }

        return view('jadwal/detail', [
            'title'  => 'Detail Jadwal Operasi - ' . $jadwal['nama_pasien'],
            'jadwal' => $jadwal,
        ]);
    }

    /**
     * Konfirmasi Pembatalan Jadwal Operasi
     */
    public function cancel($id)
    {
        $jadwal = $this->jadwalModel->find($id);
        if (!$jadwal) {
            return redirect()->to(site_url('jadwal'))->with('error', 'Data tidak ditemukan!');
        }

        $alasan = trim($this->request->getPost('alasan_pembatalan') ?? '');
        if (empty($alasan)) {
            return redirect()->back()->with('error', 'Alasan pembatalan wajib diisi!');
        }

        $this->jadwalModel->update($id, [
            'status'                => 'BATAL',
            'keterangan_pembatalan' => $alasan,
            'tanggal_pembatalan'    => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to(site_url('jadwal'))->with('success', "Pemesanan operasi pasien {$jadwal['nama_pasien']} berhasil dibatalkan.");
    }

    /**
     * Update Status Operasi (Terjadwal / Selesai / Batal)
     */
    public function updateStatus($id)
    {
        $jadwal = $this->jadwalModel->find($id);
        if (!$jadwal) {
            return redirect()->to(site_url('jadwal'))->with('error', 'Data tidak ditemukan!');
        }

        $status = $this->request->getPost('status');
        if (!in_array($status, ['TERJADWAL', 'SELESAI', 'BATAL'])) {
            return redirect()->back()->with('error', 'Status tidak valid!');
        }

        $updateData = ['status' => $status];
        if ($status === 'BATAL') {
            $updateData['keterangan_pembatalan'] = $this->request->getPost('keterangan_pembatalan') ?: 'Dibatalkan oleh petugas';
            $updateData['tanggal_pembatalan']    = date('Y-m-d H:i:s');
        }

        $this->jadwalModel->update($id, $updateData);

        return redirect()->to(site_url('jadwal'))->with('success', "Status operasi berhasil diubah menjadi {$status}.");
    }

    /**
     * Hapus Pemesanan (Admin Only)
     */
    public function delete($id)
    {
        if (session()->get('role') !== 'admin') {
            return redirect()->to(site_url('jadwal'))->with('error', 'Hanya Admin yang dapat menghapus data jadwal operasi!');
        }

        $jadwal = $this->jadwalModel->find($id);
        if (!$jadwal) {
            return redirect()->to(site_url('jadwal'))->with('error', 'Data tidak ditemukan!');
        }

        $this->jadwalModel->delete($id);

        return redirect()->to(site_url('jadwal'))->with('success', 'Data jadwal operasi berhasil dihapus!');
    }

    /**
     * Cetak Lembar Pemesanan Single
     */
    public function printSingle($id)
    {
        $jadwal = $this->jadwalModel->getJadwalComplete($id);
        if (!$jadwal) {
            return redirect()->to(site_url('jadwal'))->with('error', 'Data tidak ditemukan!');
        }

        return view('jadwal/print_single', [
            'jadwal' => $jadwal,
        ]);
    }

    /**
     * Export Spreadsheet (CSV / Excel format matching image layout)
     */
    public function exportExcel()
    {
        $filterDate   = $this->request->getGet('tanggal') ?? '';
        $filterKasus  = $this->request->getGet('id_kasus') ?? '';
        $filterDivisi = $this->request->getGet('id_divisi') ?? '';
        $filterDokter = $this->request->getGet('id_dokter') ?? '';
        $filterRuang  = $this->request->getGet('id_ruang') ?? '';
        $filterStatus = $this->request->getGet('status') ?? '';

        $filters = [];
        if (!empty($filterDate)) $filters['tanggal'] = $filterDate;
        if (!empty($filterKasus)) $filters['id_kasus'] = $filterKasus;
        if (!empty($filterDivisi)) $filters['id_divisi'] = $filterDivisi;
        if (!empty($filterDokter)) $filters['id_dokter'] = $filterDokter;
        if (!empty($filterRuang)) $filters['id_ruang'] = $filterRuang;
        if (!empty($filterStatus)) $filters['status'] = $filterStatus;

        $jadwalList = $this->jadwalModel->getJadwalComplete(null, $filters);

        $filename = 'Jadwal_Operasi_' . date('Ymd_His') . '.xls';

        header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment; filename=\"$filename\"");
        header("Pragma: no-cache");
        header("Expires: 0");

        return view('jadwal/export_excel', [
            'jadwalList' => $jadwalList,
        ]);
    }
}

