<?php

namespace App\Models;

use CodeIgniter\Model;

class JadwalOperasiModel extends Model
{
    protected $table            = 'jadwal_operasi';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = [
        'kode_booking',
        'jam_pemesanan',
        'id_program',
        'tanggal_operasi',
        'jam_operasi',
        'nama_pasien',
        'no_rm',
        'umur',
        'jenis_kelamin',
        'id_ruang',
        'id_pembayaran',
        'diagnosa',
        'tindakan',
        'id_kasus',
        'id_divisi',
        'id_dokter',
        'id_anastesi',
        'no_wa',
        'status',
        'keterangan_pembatalan',
        'tanggal_pembatalan',
        'created_by',
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'tanggal_operasi' => 'required|valid_date',
        'nama_pasien'     => 'required|min_length[2]|max_length[150]',
        'no_rm'           => 'required|max_length[50]',
        'umur'            => 'required|max_length[50]',
        'jenis_kelamin'   => 'required|in_list[LAKI - LAKI,PEREMPUAN]',
        'id_program'      => 'required|numeric',
        'id_ruang'        => 'required|numeric',
        'id_pembayaran'   => 'required|numeric',
        'diagnosa'        => 'required',
        'tindakan'        => 'required',
        'id_kasus'        => 'required|numeric',
        'id_divisi'       => 'required|numeric',
        'id_dokter'       => 'required|numeric',
        'id_anastesi'     => 'required|numeric',
    ];

    /**
     * Generate Kode Booking Unik
     */
    public function generateKodeBooking($tanggalOperasi = null)
    {
        $date = $tanggalOperasi ? date('Ymd', strtotime($tanggalOperasi)) : date('Ymd');
        $prefix = 'OP-' . $date . '-';

        $lastRecord = $this->like('kode_booking', $prefix, 'after')
            ->orderBy('id', 'DESC')
            ->first();

        if ($lastRecord && !empty($lastRecord['kode_booking'])) {
            $lastNumber = (int) substr($lastRecord['kode_booking'], -4);
            $nextNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $nextNumber = '0001';
        }

        return $prefix . $nextNumber;
    }

    /**
     * Cek apakah pasien dengan No RM tertentu sudah pernah terdaftar pada tanggal operasi yang sama.
     *
     * @param string $noRm
     * @param string $tanggalOperasi (Y-m-d)
     * @param int|null $excludeId (opsional saat edit agar tidak memvalidasi record sendiri)
     * @return array|null Kembalikan data record jika duplikat ditemukan, atau null jika belum ada
     */
    public function checkDuplicateJadwal(string $noRm, string $tanggalOperasi, ?int $excludeId = null): ?array
    {
        $cleanRm    = trim($noRm);
        $paddedRm   = str_pad($cleanRm, 8, '0', STR_PAD_LEFT);
        $unpaddedRm = ltrim($cleanRm, '0');
        $rmList     = array_values(array_unique(array_filter([$cleanRm, $paddedRm, $unpaddedRm])));

        if (empty($rmList) || empty($tanggalOperasi)) {
            return null;
        }

        $builder = $this->where('tanggal_operasi', $tanggalOperasi)
                        ->whereIn('no_rm', $rmList);

        if ($excludeId !== null) {
            $builder->where('id !=', $excludeId);
        }

        // Prioritaskan jadwal aktif (TERJADWAL / SELESAI) di urutan pertama
        return $builder->orderBy("CASE WHEN status != 'BATAL' THEN 0 ELSE 1 END", 'ASC', false)
                       ->orderBy('id', 'DESC')
                       ->first();
    }

    /**
     * Base query with all relational joins
     */
    public function getJadwalComplete($id = null, $filters = [])
    {
        $builder = $this->select('
                jadwal_operasi.*,
                p.nama_program,
                r.nama_ruangan,
                jp.nama_jenis AS cara_bayar,
                k.nama_kasus,
                d.nama_divisi,
                dok.nama_dokter AS nama_dokter_bedah,
                dok.spesialisasi AS spesialis_bedah,
                ans.nama_dokter AS nama_dokter_anastesi,
                ans.jenis_anastesi,
                u.nama_lengkap AS pembuat
            ')
            ->join('mst_programoperasi p', 'p.id = jadwal_operasi.id_program', 'left')
            ->join('mst_ruanganperawat r', 'r.id = jadwal_operasi.id_ruang', 'left')
            ->join('mst_jenispasien jp', 'jp.id = jadwal_operasi.id_pembayaran', 'left')
            ->join('mst_kasus k', 'k.id = jadwal_operasi.id_kasus', 'left')
            ->join('mst_divisibedah d', 'd.id = jadwal_operasi.id_divisi', 'left')
            ->join('mst_dokter dok', 'dok.id = jadwal_operasi.id_dokter', 'left')
            ->join('mst_anastesi ans', 'ans.id = jadwal_operasi.id_anastesi', 'left')
            ->join('users u', 'u.id = jadwal_operasi.created_by', 'left');

        if ($id !== null) {
            return $builder->where('jadwal_operasi.id', $id)->first();
        }

        // Apply filters
        if (!empty($filters['tanggal'])) {
            $builder->where('jadwal_operasi.tanggal_operasi', $filters['tanggal']);
        }
        if (!empty($filters['start_date']) && !empty($filters['end_date'])) {
            $builder->where('jadwal_operasi.tanggal_operasi >=', $filters['start_date'])
                    ->where('jadwal_operasi.tanggal_operasi <=', $filters['end_date']);
        } elseif (!empty($filters['start_date'])) {
            $builder->where('jadwal_operasi.tanggal_operasi >=', $filters['start_date']);
        } elseif (!empty($filters['end_date'])) {
            $builder->where('jadwal_operasi.tanggal_operasi <=', $filters['end_date']);
        }

        if (!empty($filters['id_kasus'])) {
            $builder->where('jadwal_operasi.id_kasus', $filters['id_kasus']);
        }
        if (!empty($filters['id_divisi'])) {
            $builder->where('jadwal_operasi.id_divisi', $filters['id_divisi']);
        }
        if (!empty($filters['id_dokter'])) {
            $builder->where('jadwal_operasi.id_dokter', $filters['id_dokter']);
        }
        if (!empty($filters['id_anastesi'])) {
            $builder->where('jadwal_operasi.id_anastesi', $filters['id_anastesi']);
        }
        if (!empty($filters['id_ruang'])) {
            $builder->where('jadwal_operasi.id_ruang', $filters['id_ruang']);
        }
        if (!empty($filters['id_program'])) {
            $builder->where('jadwal_operasi.id_program', $filters['id_program']);
        }
        if (!empty($filters['id_pembayaran'])) {
            $builder->where('jadwal_operasi.id_pembayaran', $filters['id_pembayaran']);
        }
        if (!empty($filters['status'])) {
            $builder->where('jadwal_operasi.status', $filters['status']);
        }

        return $builder->orderBy('jadwal_operasi.tanggal_operasi', 'ASC')
                       ->orderBy('jadwal_operasi.jam_pemesanan', 'ASC')
                       ->findAll();
    }

    /**
     * Get statistics for dashboard and reports
     */
    public function getDashboardStats()
    {
        $today = date('Y-m-d');

        $totalOperasi = $this->countAllResults();
        $operasiHariIni = $this->where('tanggal_operasi', $today)->countAllResults();
        $operasiTerjadwal = $this->where('status', 'TERJADWAL')->countAllResults();
        $operasiBatal = $this->where('status', 'BATAL')->countAllResults();
        $operasiSelesai = $this->where('status', 'SELESAI')->countAllResults();

        // Kasus distribution
        $kasusStats = $this->db->table('jadwal_operasi')
            ->select('mst_kasus.nama_kasus, COUNT(jadwal_operasi.id) as total')
            ->join('mst_kasus', 'mst_kasus.id = jadwal_operasi.id_kasus', 'left')
            ->groupBy('jadwal_operasi.id_kasus')
            ->get()->getResultArray();

        // Divisi distribution
        $divisiStats = $this->db->table('jadwal_operasi')
            ->select('mst_divisibedah.nama_divisi, COUNT(jadwal_operasi.id) as total')
            ->join('mst_divisibedah', 'mst_divisibedah.id = jadwal_operasi.id_divisi', 'left')
            ->groupBy('jadwal_operasi.id_divisi')
            ->orderBy('total', 'DESC')
            ->get()->getResultArray();

        // Dokter distribution
        $dokterStats = $this->db->table('jadwal_operasi')
            ->select('mst_dokter.nama_dokter, COUNT(jadwal_operasi.id) as total')
            ->join('mst_dokter', 'mst_dokter.id = jadwal_operasi.id_dokter', 'left')
            ->groupBy('jadwal_operasi.id_dokter')
            ->orderBy('total', 'DESC')
            ->limit(7)
            ->get()->getResultArray();

        return [
            'total_operasi'    => $totalOperasi,
            'operasi_hari_ini' => $operasiHariIni,
            'terjadwal'        => $operasiTerjadwal,
            'batal'            => $operasiBatal,
            'selesai'          => $operasiSelesai,
            'kasus'            => $kasusStats,
            'divisi'           => $divisiStats,
            'dokter'           => $dokterStats,
        ];
    }
}

