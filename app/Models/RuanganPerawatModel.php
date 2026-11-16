<?php

namespace App\Models;

use CodeIgniter\Model;

class RuanganPerawatModel extends Model
{
    protected $table            = 'mst_ruanganperawat';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = false;
    protected $allowedFields    = [
        'kode_lokasi',
        'lokasi_parent',
        'nama_ruangan',
        'gedung_lantai',
        'keterangan',
        'status',
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * Ambil data ruangan/lokasi langsung dari database PostgreSQL SIMRS menggunakan query yang diminta user:
     * SELECT * FROM "public"."mst_lokasi" WHERE "lokasi_parent" IN ('01', '02') AND "active_st" = '1' OFFSET 0;
     *
     * @return array
     */
    public function getRuanganFromPostgres(): array
    {
        try {
            $dbSimrs = \Config\Database::connect('simrs');
            $sql = 'SELECT * FROM "public"."mst_lokasi" WHERE "lokasi_parent" IN (\'01\', \'02\') AND "active_st" = \'1\' ORDER BY "lokasi_parent" DESC, "lokasi_nm" ASC OFFSET 0';
            $query = $dbSimrs->query($sql);
            return $query ? $query->getResultArray() : [];
        } catch (\Throwable $e) {
            log_message('error', 'Gagal query ruangan dari PostgreSQL SIMRS: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Sinkronisasi data ruangan/lokasi dari PostgreSQL SIMRS ke tabel lokal MySQL (mst_ruanganperawat)
     * Bertujuan agar relasi join pada jadwal_operasi dan form dropdown sistem lokal tetap bekerja optimal
     *
     * @return int Jumlah ruangan yang berhasil disinkronkan
     */
    public function syncFromSIMRS(): int
    {
        $lokasiList = $this->getRuanganFromPostgres();
        if (empty($lokasiList)) {
            return 0;
        }

        $count = 0;
        foreach ($lokasiList as $row) {
            $kodeLokasi   = trim($row['lokasi_id'] ?? '');
            $lokasiParent = trim($row['lokasi_parent'] ?? '');
            $namaRuangan  = trim($row['lokasi_nm'] ?? '');
            if (empty($namaRuangan)) {
                continue;
            }

            $kategori     = ($lokasiParent === '01') ? 'Rawat Jalan / Poliklinik' : 'Rawat Inap';
            $ket          = 'Ext ID: ' . trim($row['external_id'] ?? '-') . (!empty($row['bpjs_nm']) ? ' | BPJS: ' . trim($row['bpjs_nm']) : '');

            // Cek apakah sudah ada berdasarkan kode_lokasi atau nama_ruangan
            $existing = $this->where('kode_lokasi', $kodeLokasi)
                             ->orWhere('nama_ruangan', $namaRuangan)
                             ->first();

            $data = [
                'kode_lokasi'   => $kodeLokasi,
                'lokasi_parent' => $lokasiParent,
                'nama_ruangan'  => $namaRuangan,
                'gedung_lantai' => $kategori,
                'keterangan'    => $ket,
                'status'        => 'aktif',
            ];

            if ($existing) {
                $this->update($existing['id'], $data);
            } else {
                $this->insert($data);
            }
            $count++;
        }

        return $count;
    }

    /**
     * Ambil daftar semua ruangan aktif untuk dropdown form pelayanan/jadwal operasi
     */
    public function getActiveRuangans(): array
    {
        $count = $this->countAllResults();
        if ($count === 0) {
            $this->syncFromSIMRS();
        }

        return $this->where('status', 'aktif')
                    ->orderBy('lokasi_parent', 'DESC')
                    ->orderBy('nama_ruangan', 'ASC')
                    ->findAll();
    }
}
