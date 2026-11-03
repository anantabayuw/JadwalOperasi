<?php

namespace App\Models;

use CodeIgniter\Model;

class DokterModel extends Model
{
    protected $table            = 'mst_dokter';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = ['nama_dokter', 'spesialisasi', 'id_divisi', 'no_hp', 'status'];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'nama_dokter' => 'required|min_length[3]|max_length[150]',
        'status'      => 'in_list[aktif,nonaktif]',
    ];

    public function getDokterWithDivisi()
    {
        return $this->select('mst_dokter.*, mst_divisibedah.nama_divisi')
            ->join('mst_divisibedah', 'mst_divisibedah.id = mst_dokter.id_divisi', 'left')
            ->orderBy('mst_dokter.nama_dokter', 'ASC')
            ->findAll();
    }
}

