<?php

namespace App\Models;

use CodeIgniter\Model;

class AnastesiModel extends Model
{
    protected $table            = 'mst_anastesi';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = ['nama_dokter', 'jenis_anastesi', 'no_hp', 'status'];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'nama_dokter' => 'required|min_length[3]|max_length[150]',
        'status'      => 'in_list[aktif,nonaktif]',
    ];
}

