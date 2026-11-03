<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\DokterModel;
use App\Models\DivisiBedahModel;

class MasterDokterController extends BaseController
{
    protected $dokterModel;
    protected $divisiModel;

    public function __construct()
    {
        $this->dokterModel = new DokterModel();
        $this->divisiModel = new DivisiBedahModel();
    }

    public function index()
    {
        return view('master/dokter/index', [
            'title'   => 'Master Dokter Operator / DPJP Bedah',
            'dokters' => $this->dokterModel->getDokterWithDivisi(),
            'divisis' => $this->divisiModel->where('status', 'aktif')->findAll(),
        ]);
    }

    public function store()
    {
        $rules = [
            'nama_dokter' => 'required|min_length[3]|max_length[150]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Nama dokter tidak valid!');
        }

        $this->dokterModel->insert([
            'nama_dokter'  => trim($this->request->getPost('nama_dokter')),
            'spesialisasi' => trim($this->request->getPost('spesialisasi') ?? ''),
            'id_divisi'    => $this->request->getPost('id_divisi') ?: null,
            'no_hp'        => trim($this->request->getPost('no_hp') ?? ''),
            'status'       => $this->request->getPost('status') ?? 'aktif',
        ]);

        return redirect()->to(site_url('master/dokter'))->with('success', 'Data dokter DPJP bedah berhasil ditambahkan!');
    }

    public function update($id)
    {
        $dokter = $this->dokterModel->find($id);
        if (!$dokter) {
            return redirect()->to(site_url('master/dokter'))->with('error', 'Data tidak ditemukan!');
        }

        $rules = [
            'nama_dokter' => 'required|min_length[3]|max_length[150]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Nama dokter tidak valid!');
        }

        $this->dokterModel->update($id, [
            'nama_dokter'  => trim($this->request->getPost('nama_dokter')),
            'spesialisasi' => trim($this->request->getPost('spesialisasi') ?? ''),
            'id_divisi'    => $this->request->getPost('id_divisi') ?: null,
            'no_hp'        => trim($this->request->getPost('no_hp') ?? ''),
            'status'       => $this->request->getPost('status') ?? 'aktif',
        ]);

        return redirect()->to(site_url('master/dokter'))->with('success', 'Data dokter DPJP bedah berhasil diperbarui!');
    }

    public function delete($id)
    {
        $this->dokterModel->delete($id);
        return redirect()->to(site_url('master/dokter'))->with('success', 'Data dokter DPJP bedah berhasil dihapus!');
    }
}

