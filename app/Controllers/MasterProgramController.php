<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ProgramOperasiModel;

class MasterProgramController extends BaseController
{
    protected $programModel;

    public function __construct()
    {
        $this->programModel = new ProgramOperasiModel();
    }

    public function index()
    {
        return view('master/program/index', [
            'title'    => 'Master Program Operasi',
            'programs' => $this->programModel->orderBy('id', 'ASC')->findAll(),
        ]);
    }

    public function store()
    {
        $rules = [
            'nama_program' => 'required|min_length[2]|max_length[100]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Nama program operasi tidak valid!');
        }

        $this->programModel->insert([
            'nama_program' => trim($this->request->getPost('nama_program')),
            'keterangan'   => trim($this->request->getPost('keterangan') ?? ''),
            'status'       => $this->request->getPost('status') ?? 'aktif',
        ]);

        return redirect()->to(site_url('master/program'))->with('success', 'Data program operasi berhasil ditambahkan!');
    }

    public function update($id)
    {
        $program = $this->programModel->find($id);
        if (!$program) {
            return redirect()->to(site_url('master/program'))->with('error', 'Data tidak ditemukan!');
        }

        $rules = [
            'nama_program' => 'required|min_length[2]|max_length[100]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Nama program operasi tidak valid!');
        }

        $this->programModel->update($id, [
            'nama_program' => trim($this->request->getPost('nama_program')),
            'keterangan'   => trim($this->request->getPost('keterangan') ?? ''),
            'status'       => $this->request->getPost('status') ?? 'aktif',
        ]);

        return redirect()->to(site_url('master/program'))->with('success', 'Data program operasi berhasil diperbarui!');
    }

    public function delete($id)
    {
        $this->programModel->delete($id);
        return redirect()->to(site_url('master/program'))->with('success', 'Data program operasi berhasil dihapus!');
    }
}

