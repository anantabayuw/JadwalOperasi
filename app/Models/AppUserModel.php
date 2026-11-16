<?php

namespace App\Models;

use CodeIgniter\Model;

class AppUserModel extends Model
{
    /**
     * Menggunakan koneksi database kedua (PostgreSQL SIMRS / Kardinah)
     */
    protected $DBGroup          = 'simrs';
    protected $table            = 'app_user';
    protected $primaryKey       = 'user_id';
    protected $useAutoIncrement = false;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = false;

    /**
     * Cari user aktif berdasarkan username dan gabungkan dengan nama role (app_role)
     *
     * @param string $username
     * @return array|null
     */
    public function findActiveUserWithRole(string $username): ?array
    {
        return $this->select('app_user.*, app_role.role_nm')
            ->join('app_role', 'app_role.role_id = app_user.role_id', 'left')
            ->where('app_user.user_name', $username)
            ->where('app_user.deleted_st', 0)
            ->where('app_user.active_st', 1)
            ->first();
    }
}

