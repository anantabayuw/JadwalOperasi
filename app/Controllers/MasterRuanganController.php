<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\RuanganPerawatModel;

class MasterRuanganController extends BaseController
{
    protected $ruanganModel;

    public function __construct()
    {
        $this->ruanganModel = new RuanganPerawatModel();
    }

    public function index()
    {
        // Ambil data ruangan langsung dari PostgreSQL SIMRS dengan query:
        // SELECT * FROM "public"."mst_lokasi" WHERE "lokasi_parent" IN ('01', '02') AND "active_st" = '1' OFFSET 0;
        $ruangans = $this->ruanganModel->getRuanganFromPostgres();

        // Jika data dari PostgreSQL berhasil diambil, otomatis sinkronkan ke MySQL
        if (!empty($ruangans)) {
            $this->ruanganModel->syncFromSIMRS();
        }

        return view('master/ruangan/index', [
            'title'      => 'Master Ruangan & Poliklinik Pasien',
            'ruangans'   => $ruangans,
            'totalSimrs' => count($ruangans),
        ]);
    }

    /**
     * Trigger manual sinkronisasi data ruangan/lokasi dari PostgreSQL SIMRS ke MySQL
     */
    public function sync()
    {
        $total = $this->ruanganModel->syncFromSIMRS();
        return redirect()->to(site_url('master/ruangan'))->with('success', "Berhasil menyinkronkan {$total} data ruangan & poliklinik dari PostgreSQL SIMRS ke sistem lokal!");
    }

    public function store()
    {
        $rules = [
            'nama_ruangan' => 'required|min_length[2]|max_length[100]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Nama ruangan perawat tidak valid!');
        }

        $this->ruanganModel->insert([
            'nama_ruangan'  => trim($this->request->getPost('nama_ruangan')),
            'gedung_lantai' => trim($this->request->getPost('gedung_lantai') ?? ''),
            'keterangan'    => trim($this->request->getPost('keterangan') ?? ''),
            'status'        => $this->request->getPost('status') ?? 'aktif',
        ]);

        return redirect()->to(site_url('master/ruangan'))->with('success', 'Data ruangan perawat berhasil ditambahkan!');
    }

    public function update($id)
    {
        $ruangan = $this->ruanganModel->find($id);
        if (!$ruangan) {
            return redirect()->to(site_url('master/ruangan'))->with('error', 'Data tidak ditemukan!');
        }

        $rules = [
            'nama_ruangan' => 'required|min_length[2]|max_length[100]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Nama ruangan perawat tidak valid!');
        }

        $this->ruanganModel->update($id, [
            'nama_ruangan'  => trim($this->request->getPost('nama_ruangan')),
            'gedung_lantai' => trim($this->request->getPost('gedung_lantai') ?? ''),
            'keterangan'    => trim($this->request->getPost('keterangan') ?? ''),
            'status'        => $this->request->getPost('status') ?? 'aktif',
        ]);

        return redirect()->to(site_url('master/ruangan'))->with('success', 'Data ruangan perawat berhasil diperbarui!');
    }

    public function delete($id)
    {
        $this->ruanganModel->delete($id);
        return redirect()->to(site_url('master/ruangan'))->with('success', 'Data ruangan perawat berhasil dihapus!');
    }
}
