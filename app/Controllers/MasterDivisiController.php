<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\DivisiBedahModel;

class MasterDivisiController extends BaseController
{
    protected $divisiModel;

    public function __construct()
    {
        $this->divisiModel = new DivisiBedahModel();
    }

    public function index()
    {
        return view('master/divisi/index', [
            'title'    => 'Master Divisi Bedah',
            'divisis'  => $this->divisiModel->orderBy('id', 'ASC')->findAll(),
        ]);
    }

    public function store()
    {
        $rules = [
            'nama_divisi' => 'required|min_length[2]|max_length[100]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Nama divisi bedah tidak valid!');
        }

        $this->divisiModel->insert([
            'nama_divisi' => trim($this->request->getPost('nama_divisi')),
            'keterangan'  => trim($this->request->getPost('keterangan') ?? ''),
            'status'      => $this->request->getPost('status') ?? 'aktif',
        ]);

        return redirect()->to(site_url('master/divisi'))->with('success', 'Data divisi bedah berhasil ditambahkan!');
    }

    public function update($id)
    {
        $divisi = $this->divisiModel->find($id);
        if (!$divisi) {
            return redirect()->to(site_url('master/divisi'))->with('error', 'Data tidak ditemukan!');
        }

        $rules = [
            'nama_divisi' => 'required|min_length[2]|max_length[100]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Nama divisi bedah tidak valid!');
        }

        $this->divisiModel->update($id, [
            'nama_divisi' => trim($this->request->getPost('nama_divisi')),
            'keterangan'  => trim($this->request->getPost('keterangan') ?? ''),
            'status'      => $this->request->getPost('status') ?? 'aktif',
        ]);

        return redirect()->to(site_url('master/divisi'))->with('success', 'Data divisi bedah berhasil diperbarui!');
    }

    public function delete($id)
    {
        $this->divisiModel->delete($id);
        return redirect()->to(site_url('master/divisi'))->with('success', 'Data divisi bedah berhasil dihapus!');
    }
}

