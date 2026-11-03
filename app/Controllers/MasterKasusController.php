<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\KasusModel;

class MasterKasusController extends BaseController
{
    protected $kasusModel;

    public function __construct()
    {
        $this->kasusModel = new KasusModel();
    }

    public function index()
    {
        return view('master/kasus/index', [
            'title'    => 'Master Kasus Bedah (Infeksius / Non Infeksius)',
            'kasuses'  => $this->kasusModel->orderBy('id', 'ASC')->findAll(),
        ]);
    }

    public function store()
    {
        $rules = [
            'nama_kasus' => 'required|min_length[2]|max_length[100]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Nama kasus tidak valid!');
        }

        $this->kasusModel->insert([
            'nama_kasus' => trim($this->request->getPost('nama_kasus')),
            'keterangan' => trim($this->request->getPost('keterangan') ?? ''),
            'status'     => $this->request->getPost('status') ?? 'aktif',
        ]);

        return redirect()->to(site_url('master/kasus'))->with('success', 'Data kasus berhasil ditambahkan!');
    }

    public function update($id)
    {
        $kasus = $this->kasusModel->find($id);
        if (!$kasus) {
            return redirect()->to(site_url('master/kasus'))->with('error', 'Data tidak ditemukan!');
        }

        $rules = [
            'nama_kasus' => 'required|min_length[2]|max_length[100]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Nama kasus tidak valid!');
        }

        $this->kasusModel->update($id, [
            'nama_kasus' => trim($this->request->getPost('nama_kasus')),
            'keterangan' => trim($this->request->getPost('keterangan') ?? ''),
            'status'     => $this->request->getPost('status') ?? 'aktif',
        ]);

        return redirect()->to(site_url('master/kasus'))->with('success', 'Data kasus berhasil diperbarui!');
    }

    public function delete($id)
    {
        $this->kasusModel->delete($id);
        return redirect()->to(site_url('master/kasus'))->with('success', 'Data kasus berhasil dihapus!');
    }
}

