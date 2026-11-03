<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\JenisPasienModel;

class MasterJenisPasienController extends BaseController
{
    protected $jenisModel;

    public function __construct()
    {
        $this->jenisModel = new JenisPasienModel();
    }

    public function index()
    {
        return view('master/jenispasien/index', [
            'title'        => 'Master Jenis Pasien / Pembayaran',
            'jenisPasiens' => $this->jenisModel->orderBy('id', 'ASC')->findAll(),
        ]);
    }

    public function store()
    {
        $rules = [
            'nama_jenis' => 'required|min_length[2]|max_length[100]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Nama jenis pasien tidak valid!');
        }

        $this->jenisModel->insert([
            'nama_jenis' => trim($this->request->getPost('nama_jenis')),
            'keterangan' => trim($this->request->getPost('keterangan') ?? ''),
            'status'     => $this->request->getPost('status') ?? 'aktif',
        ]);

        return redirect()->to(site_url('master/jenispasien'))->with('success', 'Data jenis pasien berhasil ditambahkan!');
    }

    public function update($id)
    {
        $jenis = $this->jenisModel->find($id);
        if (!$jenis) {
            return redirect()->to(site_url('master/jenispasien'))->with('error', 'Data tidak ditemukan!');
        }

        $rules = [
            'nama_jenis' => 'required|min_length[2]|max_length[100]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Nama jenis pasien tidak valid!');
        }

        $this->jenisModel->update($id, [
            'nama_jenis' => trim($this->request->getPost('nama_jenis')),
            'keterangan' => trim($this->request->getPost('keterangan') ?? ''),
            'status'     => $this->request->getPost('status') ?? 'aktif',
        ]);

        return redirect()->to(site_url('master/jenispasien'))->with('success', 'Data jenis pasien berhasil diperbarui!');
    }

    public function delete($id)
    {
        $this->jenisModel->delete($id);
        return redirect()->to(site_url('master/jenispasien'))->with('success', 'Data jenis pasien berhasil dihapus!');
    }
}

