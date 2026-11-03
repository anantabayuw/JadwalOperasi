<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\AnastesiModel;

class MasterAnastesiController extends BaseController
{
    protected $anastesiModel;

    public function __construct()
    {
        $this->anastesiModel = new AnastesiModel();
    }

    public function index()
    {
        return view('master/anastesi/index', [
            'title'     => 'Master Dokter / Tim DPJP Anastesi',
            'anastesis' => $this->anastesiModel->orderBy('id', 'ASC')->findAll(),
        ]);
    }

    public function store()
    {
        $rules = [
            'nama_dokter' => 'required|min_length[3]|max_length[150]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Nama tim anestesi tidak valid!');
        }

        $this->anastesiModel->insert([
            'nama_dokter'    => trim($this->request->getPost('nama_dokter')),
            'jenis_anastesi' => trim($this->request->getPost('jenis_anastesi') ?? ''),
            'no_hp'          => trim($this->request->getPost('no_hp') ?? ''),
            'status'         => $this->request->getPost('status') ?? 'aktif',
        ]);

        return redirect()->to(site_url('master/anastesi'))->with('success', 'Data dokter/tim anestesi berhasil ditambahkan!');
    }

    public function update($id)
    {
        $anastesi = $this->anastesiModel->find($id);
        if (!$anastesi) {
            return redirect()->to(site_url('master/anastesi'))->with('error', 'Data tidak ditemukan!');
        }

        $rules = [
            'nama_dokter' => 'required|min_length[3]|max_length[150]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Nama tim anestesi tidak valid!');
        }

        $this->anastesiModel->update($id, [
            'nama_dokter'    => trim($this->request->getPost('nama_dokter')),
            'jenis_anastesi' => trim($this->request->getPost('jenis_anastesi') ?? ''),
            'no_hp'          => trim($this->request->getPost('no_hp') ?? ''),
            'status'         => $this->request->getPost('status') ?? 'aktif',
        ]);

        return redirect()->to(site_url('master/anastesi'))->with('success', 'Data dokter/tim anestesi berhasil diperbarui!');
    }

    public function delete($id)
    {
        $this->anastesiModel->delete($id);
        return redirect()->to(site_url('master/anastesi'))->with('success', 'Data dokter/tim anestesi berhasil dihapus!');
    }
}

