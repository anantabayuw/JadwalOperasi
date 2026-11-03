<?php

namespace App\Models;

use CodeIgniter\Model;

class RuanganPerawatModel extends Model
{
    protected $table            = 'mst_ruanganperawat';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = ['nama_ruangan', 'gedung_lantai', 'keterangan', 'status'];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'nama_ruangan' => 'required|min_length[2]|max_length[100]',
        'status'       => 'in_list[aktif,nonaktif]',
    ];
}

