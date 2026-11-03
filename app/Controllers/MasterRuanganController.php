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
        return view('master/ruangan/index', [
            'title'    => 'Master Ruangan Perawat',
            'ruangans' => $this->ruanganModel->orderBy('id', 'ASC')->findAll(),
        ]);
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

