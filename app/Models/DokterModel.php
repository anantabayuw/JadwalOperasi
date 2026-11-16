<?php

namespace App\Models;

use CodeIgniter\Model;

class DokterModel extends Model
{
    protected $table            = 'mst_dokter';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = false; // Menggunakan ID yang konsisten dengan pegawai_id SIMRS
    protected $returnType       = 'array';
    protected $protectFields    = false;
    protected $allowedFields    = [
        'id',
        'nama_dokter',
        'spesialisasi',
        'id_divisi',
        'no_hp',
        'status',
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * Ambil data dokter langsung dari database PostgreSQL SIMRS menggunakan query yang diminta user:
     * SELECT * FROM mst_pegawai WHERE TRIM(profesi_id) = '02' AND active_st = '1' AND gelar_depan = 'dr'
     *
     * @return array
     */
    public function getDokterFromPostgres(): array
    {
        try {
            $dbSimrs = \Config\Database::connect('simrs');
            $sql = "SELECT * FROM mst_pegawai WHERE TRIM(profesi_id) = '02' AND active_st = '1' AND gelar_depan = 'dr' ORDER BY pegawai_nm ASC";
            $query = $dbSimrs->query($sql);
            return $query ? $query->getResultArray() : [];
        } catch (\Throwable $e) {
            log_message('error', 'Gagal query dokter dari PostgreSQL SIMRS: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Sinkronisasi data dokter dari PostgreSQL SIMRS ke tabel lokal MySQL (mst_dokter)
     * Bertujuan agar relasi join pada jadwal_operasi dan dropdown sistem lokal tetap bekerja optimal
     *
     * @return int Jumlah dokter yang berhasil disinkronkan
     */
    public function syncFromSIMRS(): int
    {
        $pegawaiList = $this->getDokterFromPostgres();
        if (empty($pegawaiList)) {
            return 0;
        }

        $count = 0;
        foreach ($pegawaiList as $p) {
            $id = (int)$p['pegawai_id'];
            if ($id <= 0) {
                continue;
            }

            $namaDokter   = trim($p['pegawai_nm'] ?? '');
            $spesialisasi = trim($p['gelar_belakang'] ?? '');
            $noHp         = trim($p['telp_no'] ?: ($p['hp_no'] ?? ''));
            $status       = ($p['active_st'] == '1') ? 'aktif' : 'nonaktif';

            $data = [
                'id'           => $id,
                'nama_dokter'  => $namaDokter,
                'spesialisasi' => $spesialisasi ?: null,
                'no_hp'        => $noHp ?: null,
                'status'       => $status,
            ];

            $existing = $this->find($id);
            if ($existing) {
                $this->update($id, $data);
            } else {
                $this->insert($data);
            }
            $count++;
        }

        return $count;
    }

    /**
     * Ambil daftar dokter untuk dropdown pelayanan/jadwal operasi
     */
    public function getActiveDokters(): array
    {
        $count = $this->countAllResults();
        if ($count === 0) {
            $this->syncFromSIMRS();
        }

        return $this->where('status', 'aktif')->orderBy('nama_dokter', 'ASC')->findAll();
    }

    public function getDokterWithDivisi()
    {
        return $this->select('mst_dokter.*, mst_divisibedah.nama_divisi')
            ->join('mst_divisibedah', 'mst_divisibedah.id = mst_dokter.id_divisi', 'left')
            ->orderBy('mst_dokter.nama_dokter', 'ASC')
            ->findAll();
    }
}
