<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class OperasiSeeder extends Seeder
{
    public function run()
    {
        $db = \Config\Database::connect();

        // 1. Users
        $users = [
            [
                'username'     => 'admin',
                'password'     => password_hash('admin123', PASSWORD_DEFAULT),
                'nama_lengkap' => 'Administrator Bedah Sentral',
                'role'         => 'admin',
                'email'        => 'admin@rumahsakit.local',
                'is_active'    => 1,
                'created_at'   => date('Y-m-d H:i:s'),
                'updated_at'   => date('Y-m-d H:i:s'),
            ],
            [
                'username'     => 'perawat',
                'password'     => password_hash('user123', PASSWORD_DEFAULT),
                'nama_lengkap' => 'Perawat Ruangan Bedah',
                'role'         => 'user',
                'email'        => 'perawat@rumahsakit.local',
                'is_active'    => 1,
                'created_at'   => date('Y-m-d H:i:s'),
                'updated_at'   => date('Y-m-d H:i:s'),
            ],
            [
                'username'     => 'user',
                'password'     => password_hash('user123', PASSWORD_DEFAULT),
                'nama_lengkap' => 'Petugas Pendaftaran OK',
                'role'         => 'user',
                'email'        => 'user@rumahsakit.local',
                'is_active'    => 1,
                'created_at'   => date('Y-m-d H:i:s'),
                'updated_at'   => date('Y-m-d H:i:s'),
            ],
        ];
        $db->table('users')->emptyTable();
        $db->table('users')->insertBatch($users);

        // 2. mst_programoperasi
        $program = [
            ['nama_program' => 'ELEKTIF', 'keterangan' => 'Operasi berencana / terencana', 'status' => 'aktif'],
            ['nama_program' => 'EMERGENCY / CITO', 'keterangan' => 'Operasi darurat segera', 'status' => 'aktif'],
            ['nama_program' => 'ONE DAY CARE (ODC)', 'keterangan' => 'Operasi rawat jalan satu hari', 'status' => 'aktif'],
        ];
        $db->table('mst_programoperasi')->emptyTable();
        $db->table('mst_programoperasi')->insertBatch($program);

        // 3. mst_ruanganperawat
        $ruangan = [
            ['nama_ruangan' => 'LAVENDER BAWAH', 'gedung_lantai' => 'Gedung Lavender Lt. 1', 'status' => 'aktif'],
            ['nama_ruangan' => 'CENDANA 1', 'gedung_lantai' => 'Gedung Cendana Lt. 1', 'status' => 'aktif'],
            ['nama_ruangan' => 'CENDANA 2', 'gedung_lantai' => 'Gedung Cendana Lt. 2', 'status' => 'aktif'],
            ['nama_ruangan' => 'ODC', 'gedung_lantai' => 'Gedung Bedah Sentral Lt. 1', 'status' => 'aktif'],
            ['nama_ruangan' => 'MAWAR', 'gedung_lantai' => 'Gedung Mawar Lt. 1', 'status' => 'aktif'],
            ['nama_ruangan' => 'DAHLIA', 'gedung_lantai' => 'Gedung Dahlia Lt. 2', 'status' => 'aktif'],
            ['nama_ruangan' => 'ROSELA', 'gedung_lantai' => 'Gedung Rosela Lt. 3', 'status' => 'aktif'],
            ['nama_ruangan' => 'ANGGREK', 'gedung_lantai' => 'Gedung Anggrek Lt. 2', 'status' => 'aktif'],
            ['nama_ruangan' => 'BOUGENVILLE', 'gedung_lantai' => 'Gedung Bougenville Lt. 1', 'status' => 'aktif'],
        ];
        $db->table('mst_ruanganperawat')->emptyTable();
        $db->table('mst_ruanganperawat')->insertBatch($ruangan);

        // 4. mst_jenispasien
        $jenisPasien = [
            ['nama_jenis' => 'BPJS', 'keterangan' => 'Pasien BPJS Kesehatan', 'status' => 'aktif'],
            ['nama_jenis' => 'UMUM', 'keterangan' => 'Pasien Bayar Mandiri / Umum', 'status' => 'aktif'],
            ['nama_jenis' => 'ASURANSI SWASTA', 'keterangan' => 'Asuransi Perusahaan / Swasta', 'status' => 'aktif'],
            ['nama_jenis' => 'JAMPERSAL', 'keterangan' => 'Jaminan Persalinan', 'status' => 'aktif'],
        ];
        $db->table('mst_jenispasien')->emptyTable();
        $db->table('mst_jenispasien')->insertBatch($jenisPasien);

        // 5. mst_kasus
        $kasus = [
            ['nama_kasus' => 'NON INFEKSIUS', 'keterangan' => 'Kasus bedah non-infeksius / steril', 'status' => 'aktif'],
            ['nama_kasus' => 'INFEKSIUS', 'keterangan' => 'Kasus bedah infeksius', 'status' => 'aktif'],
            ['nama_kasus' => 'TBC', 'keterangan' => 'Kasus tuberkulosis', 'status' => 'aktif'],
            ['nama_kasus' => 'HEPATITIS / HIV', 'keterangan' => 'Kasus kewaspadaan khusus', 'status' => 'aktif'],
        ];
        $db->table('mst_kasus')->emptyTable();
        $db->table('mst_kasus')->insertBatch($kasus);

        // 6. mst_divisibedah
        $divisi = [
            ['nama_divisi' => 'THT', 'keterangan' => 'Telinga Hidung Tenggorokan', 'status' => 'aktif'],
            ['nama_divisi' => 'UROLOGI', 'keterangan' => 'Bedah Saluran Kemih', 'status' => 'aktif'],
            ['nama_divisi' => 'MATA', 'keterangan' => 'Spesialis Mata', 'status' => 'aktif'],
            ['nama_divisi' => 'BEDAH MULUT', 'keterangan' => 'Spesialis Bedah Mulut & Maksilofasial', 'status' => 'aktif'],
            ['nama_divisi' => 'BEDAH UMUM', 'keterangan' => 'Spesialis Bedah Umum', 'status' => 'aktif'],
            ['nama_divisi' => 'ORTHOPEDI', 'keterangan' => 'Bedah Tulang & Traumatologi', 'status' => 'aktif'],
            ['nama_divisi' => 'DIGESTIF', 'keterangan' => 'Bedah Saluran Cerna', 'status' => 'aktif'],
            ['nama_divisi' => 'OBSGYN', 'keterangan' => 'Obstetri & Ginekologi', 'status' => 'aktif'],
            ['nama_divisi' => 'BEDAH ANAK', 'keterangan' => 'Spesialis Bedah Anak', 'status' => 'aktif'],
            ['nama_divisi' => 'BEDAH SARAF', 'keterangan' => 'Spesialis Bedah Saraf', 'status' => 'aktif'],
        ];
        $db->table('mst_divisibedah')->emptyTable();
        $db->table('mst_divisibedah')->insertBatch($divisi);

        // 7. mst_dokter
        $dokter = [
            ['nama_dokter' => 'dr. FAHMI NOVIEL, Sp.THT, M.Kes', 'spesialisasi' => 'Spesialis THT-KL', 'id_divisi' => 1, 'no_hp' => '081234567801', 'status' => 'aktif'],
            ['nama_dokter' => 'dr. Moch. Fairuz Zahran, Sp.U', 'spesialisasi' => 'Spesialis Urologi', 'id_divisi' => 2, 'no_hp' => '087780011300', 'status' => 'aktif'],
            ['nama_dokter' => 'dr. Rima Oktaviani, Sp.M', 'spesialisasi' => 'Spesialis Mata', 'id_divisi' => 3, 'no_hp' => '081234567803', 'status' => 'aktif'],
            ['nama_dokter' => 'drg. Sukamto, Sp.BM', 'spesialisasi' => 'Spesialis Bedah Mulut', 'id_divisi' => 4, 'no_hp' => '081234567804', 'status' => 'aktif'],
            ['nama_dokter' => 'dr. Irawan Eko Boedjo Margono, Sp.B', 'spesialisasi' => 'Spesialis Bedah Umum', 'id_divisi' => 5, 'no_hp' => '081234567805', 'status' => 'aktif'],
            ['nama_dokter' => 'dr. WAHYUDIN, Sp.B', 'spesialisasi' => 'Spesialis Bedah Umum', 'id_divisi' => 5, 'no_hp' => '081234567806', 'status' => 'aktif'],
            ['nama_dokter' => 'dr. Alamindulloh, Sp.OT', 'spesialisasi' => 'Spesialis Orthopedi', 'id_divisi' => 6, 'no_hp' => '081234567807', 'status' => 'aktif'],
            ['nama_dokter' => 'dr. HILDAYATI SAMSIAH, Sp.B', 'spesialisasi' => 'Spesialis Bedah Digestif/Umum', 'id_divisi' => 7, 'no_hp' => '081234567808', 'status' => 'aktif'],
            ['nama_dokter' => 'dr. Bambang Sudarmono, Sp.OG', 'spesialisasi' => 'Spesialis Kebidanan & Kandungan', 'id_divisi' => 8, 'no_hp' => '081234567809', 'status' => 'aktif'],
            ['nama_dokter' => 'dr. Ahmad Fauzi, Sp.BA', 'spesialisasi' => 'Spesialis Bedah Anak', 'id_divisi' => 9, 'no_hp' => '081234567810', 'status' => 'aktif'],
        ];
        $db->table('mst_dokter')->emptyTable();
        $db->table('mst_dokter')->insertBatch($dokter);

        // 8. mst_anastesi
        $anastesi = [
            ['nama_dokter' => 'dr. RIA Veni S., Sp.An', 'jenis_anastesi' => 'Dokter Spesialis Anestesiologi', 'no_hp' => '085640741382', 'status' => 'aktif'],
            ['nama_dokter' => 'dr. TRISANTO NUGROHO, Sp.An', 'jenis_anastesi' => 'Dokter Spesialis Anestesiologi', 'no_hp' => '085640741383', 'status' => 'aktif'],
            ['nama_dokter' => 'LOKAL ANESTESI', 'jenis_anastesi' => 'Anestesi Lokal', 'no_hp' => '-', 'status' => 'aktif'],
            ['nama_dokter' => 'dr. Hendra Wijaya, Sp.An', 'jenis_anastesi' => 'Dokter Spesialis Anestesiologi', 'no_hp' => '081398765432', 'status' => 'aktif'],
        ];
        $db->table('mst_anastesi')->emptyTable();
        $db->table('mst_anastesi')->insertBatch($anastesi);

        // 9. jadwal_operasi (Sample data directly matching the image)
        $jadwal = [
            [
                'kode_booking'    => 'OP-20260901-0001',
                'jam_pemesanan'   => '2026-08-31 10:49:07',
                'id_program'      => 1, // ELEKTIF
                'tanggal_operasi' => '2026-09-01',
                'jam_operasi'     => '08:00:00',
                'nama_pasien'     => 'Sdr. Gibran sarfow',
                'no_rm'           => '3435454',
                'umur'            => '5 tahun',
                'jenis_kelamin'   => 'LAKI - LAKI',
                'id_ruang'        => 1, // LAVENDER BAWAH
                'id_pembayaran'   => 1, // BPJS
                'diagnosa'        => 'TE',
                'tindakan'        => 'TE',
                'id_kasus'        => 1, // NON INFEKSIUS
                'id_divisi'       => 1, // THT
                'id_dokter'       => 1, // dr. FAHMI NOVIEL, Sp.THT, M.Kes
                'id_anastesi'     => 1, // dr. RIA Veni S., Sp.An
                'no_wa'           => '085640741382',
                'status'          => 'TERJADWAL',
                'created_by'      => 1,
                'created_at'      => '2026-08-31 10:49:07',
                'updated_at'      => '2026-08-31 10:49:07',
            ],
            [
                'kode_booking'    => 'OP-20260901-0002',
                'jam_pemesanan'   => '2026-08-31 10:49:00',
                'id_program'      => 1,
                'tanggal_operasi' => '2026-09-01',
                'jam_operasi'     => '08:30:00',
                'nama_pasien'     => 'Tn. saiman',
                'no_rm'           => '00434214',
                'umur'            => '50th',
                'jenis_kelamin'   => 'LAKI - LAKI',
                'id_ruang'        => 3, // CENDANA 2
                'id_pembayaran'   => 1,
                'diagnosa'        => 'Batu ginjal sinistra',
                'tindakan'        => 'Open extended Pyelolithotomy sinistra',
                'id_kasus'        => 1,
                'id_divisi'       => 2, // UROLOGI
                'id_dokter'       => 2, // dr. Moch. Fairuz Zahran, Sp.U
                'id_anastesi'     => 1,
                'no_wa'           => '087780011300',
                'status'          => 'TERJADWAL',
                'created_by'      => 1,
                'created_at'      => '2026-08-31 10:49:00',
                'updated_at'      => '2026-08-31 10:49:00',
            ],
            [
                'kode_booking'    => 'OP-20260901-0003',
                'jam_pemesanan'   => '2026-08-31 10:51:21',
                'id_program'      => 1,
                'tanggal_operasi' => '2026-09-01',
                'jam_operasi'     => '09:00:00',
                'nama_pasien'     => 'Tn. alis',
                'no_rm'           => '00434622',
                'umur'            => '47th',
                'jenis_kelamin'   => 'LAKI - LAKI',
                'id_ruang'        => 3, // CENDANA 2
                'id_pembayaran'   => 1,
                'diagnosa'        => 'Hidronefrosis sinistra ec stenosis uretra sinistra',
                'tindakan'        => 'URS sinistra - RPG',
                'id_kasus'        => 1,
                'id_divisi'       => 2, // UROLOGI
                'id_dokter'       => 2,
                'id_anastesi'     => 1,
                'no_wa'           => '087780011300',
                'status'          => 'TERJADWAL',
                'created_by'      => 1,
                'created_at'      => '2026-08-31 10:51:21',
                'updated_at'      => '2026-08-31 10:51:21',
            ],
            [
                'kode_booking'    => 'OP-20260901-0004',
                'jam_pemesanan'   => '2026-08-31 10:51:47',
                'id_program'      => 1,
                'tanggal_operasi' => '2026-09-01',
                'jam_operasi'     => '09:30:00',
                'nama_pasien'     => 'Ny. Solikha',
                'no_rm'           => '3431522',
                'umur'            => '50 tahun',
                'jenis_kelamin'   => 'PEREMPUAN',
                'id_ruang'        => 1, // LAVENDER BAWAH
                'id_pembayaran'   => 1,
                'diagnosa'        => 'Oda glaukoma',
                'tindakan'        => 'OD trabektomi',
                'id_kasus'        => 1,
                'id_divisi'       => 3, // MATA
                'id_dokter'       => 3, // dr. Rima Oktaviani, Sp.M
                'id_anastesi'     => 2, // dr. TRISANTO NUGROHO
                'no_wa'           => '085640741382',
                'status'          => 'TERJADWAL',
                'created_by'      => 1,
                'created_at'      => '2026-08-31 10:51:47',
                'updated_at'      => '2026-08-31 10:51:47',
            ],
            [
                'kode_booking'    => 'OP-20260901-0005',
                'jam_pemesanan'   => '2026-08-31 10:56:46',
                'id_program'      => 1,
                'tanggal_operasi' => '2026-09-01',
                'jam_operasi'     => '10:00:00',
                'nama_pasien'     => 'Tn. ade',
                'no_rm'           => '00490248',
                'umur'            => '34th',
                'jenis_kelamin'   => 'LAKI - LAKI',
                'id_ruang'        => 3, // CENDANA 2
                'id_pembayaran'   => 1,
                'diagnosa'        => 'Impaksi',
                'tindakan'        => 'Odontectomy',
                'id_kasus'        => 1,
                'id_divisi'       => 4, // BEDAH MULUT
                'id_dokter'       => 4, // drg. Sukamto, Sp.BM
                'id_anastesi'     => 1,
                'no_wa'           => '087780011300',
                'status'          => 'TERJADWAL',
                'created_by'      => 1,
                'created_at'      => '2026-08-31 10:56:46',
                'updated_at'      => '2026-08-31 10:56:46',
            ],
            [
                'kode_booking'    => 'OP-20260901-0006',
                'jam_pemesanan'   => '2026-08-31 10:57:15',
                'id_program'      => 1,
                'tanggal_operasi' => '2026-09-01',
                'jam_operasi'     => '10:30:00',
                'nama_pasien'     => 'Sdr. Achmad jafar',
                'no_rm'           => '522325',
                'umur'            => '25 tahun',
                'jenis_kelamin'   => 'LAKI - LAKI',
                'id_ruang'        => 1, // LAVENDER BAWAH
                'id_pembayaran'   => 1,
                'diagnosa'        => 'Tumor wajah',
                'tindakan'        => 'Eksisi luas',
                'id_kasus'        => 1,
                'id_divisi'       => 5, // BEDAH UMUM
                'id_dokter'       => 5, // dr. Irawan Eko
                'id_anastesi'     => 1,
                'no_wa'           => '085640741382',
                'status'          => 'TERJADWAL',
                'created_by'      => 1,
                'created_at'      => '2026-08-31 10:57:15',
                'updated_at'      => '2026-08-31 10:57:15',
            ],
            [
                'kode_booking'    => 'OP-20260901-0007',
                'jam_pemesanan'   => '2026-08-31 11:30:41',
                'id_program'      => 1,
                'tanggal_operasi' => '2026-09-01',
                'jam_operasi'     => '11:00:00',
                'nama_pasien'     => 'Tn. Luky hendru',
                'no_rm'           => '3430103',
                'umur'            => '40 tahun',
                'jenis_kelamin'   => 'LAKI - LAKI',
                'id_ruang'        => 1, // LAVENDER BAWAH
                'id_pembayaran'   => 1,
                'diagnosa'        => 'Tumor bahu sinistra',
                'tindakan'        => 'Eksisi',
                'id_kasus'        => 1,
                'id_divisi'       => 5, // BEDAH UMUM
                'id_dokter'       => 6, // dr. WAHYUDIN
                'id_anastesi'     => 1,
                'no_wa'           => '085640741382',
                'status'          => 'TERJADWAL',
                'created_by'      => 1,
                'created_at'      => '2026-08-31 11:30:41',
                'updated_at'      => '2026-08-31 11:30:41',
            ],
            [
                'kode_booking'    => 'OP-20260901-0008',
                'jam_pemesanan'   => '2026-08-31 12:02:46',
                'id_program'      => 1,
                'tanggal_operasi' => '2026-09-01',
                'jam_operasi'     => '11:30:00',
                'nama_pasien'     => 'An. Muchsin',
                'no_rm'           => '00425375',
                'umur'            => '9 tahun',
                'jenis_kelamin'   => 'LAKI - LAKI',
                'id_ruang'        => 1, // LAVENDER BAWAH
                'id_pembayaran'   => 1,
                'diagnosa'        => 'Union fx Humerus Ds',
                'tindakan'        => 'Removal implant',
                'id_kasus'        => 1,
                'id_divisi'       => 6, // ORTHOPEDI
                'id_dokter'       => 7, // dr. Alamindulloh
                'id_anastesi'     => 2,
                'no_wa'           => '085640741382',
                'status'          => 'TERJADWAL',
                'created_by'      => 1,
                'created_at'      => '2026-08-31 12:02:46',
                'updated_at'      => '2026-08-31 12:02:46',
            ],
            [
                'kode_booking'    => 'OP-20260901-0009',
                'jam_pemesanan'   => '2026-08-31 12:07:41',
                'id_program'      => 1,
                'tanggal_operasi' => '2026-09-01',
                'jam_operasi'     => '12:00:00',
                'nama_pasien'     => 'Ny. Nurhikmah',
                'no_rm'           => '00433888',
                'umur'            => '40 tahun',
                'jenis_kelamin'   => 'PEREMPUAN',
                'id_ruang'        => 1, // LAVENDER BAWAH
                'id_pembayaran'   => 1,
                'diagnosa'        => 'Obs jaundice ec tumor caput pankreas',
                'tindakan'        => 'Laparatomi Eksplorasi CBD by pass bilio',
                'id_kasus'        => 1,
                'id_divisi'       => 7, // DIGESTIF
                'id_dokter'       => 8, // dr. HILDAYATI SAMSIAH
                'id_anastesi'     => 1,
                'no_wa'           => '085640741382',
                'status'          => 'TERJADWAL',
                'created_by'      => 1,
                'created_at'      => '2026-08-31 12:07:41',
                'updated_at'      => '2026-08-31 12:07:41',
            ],
            [
                'kode_booking'    => 'OP-20260901-0010',
                'jam_pemesanan'   => '2026-08-31 12:10:00',
                'id_program'      => 1,
                'tanggal_operasi' => '2026-09-01',
                'jam_operasi'     => '12:30:00',
                'nama_pasien'     => 'Umi kalsum',
                'no_rm'           => '00332784',
                'umur'            => '30',
                'jenis_kelamin'   => 'PEREMPUAN',
                'id_ruang'        => 4, // ODC
                'id_pembayaran'   => 1,
                'diagnosa'        => 'Nodul pv',
                'tindakan'        => 'Laringoskopi',
                'id_kasus'        => 1,
                'id_divisi'       => 1, // THT
                'id_dokter'       => 1,
                'id_anastesi'     => 3, // LOKAL ANESTESI
                'no_wa'           => '08123456789',
                'status'          => 'TERJADWAL',
                'created_by'      => 1,
                'created_at'      => '2026-08-31 12:10:00',
                'updated_at'      => '2026-08-31 12:10:00',
            ],
            [
                'kode_booking'    => 'OP-20260901-0011',
                'jam_pemesanan'   => '2026-08-31 12:16:15',
                'id_program'      => 1,
                'tanggal_operasi' => '2026-09-01',
                'jam_operasi'     => '13:00:00',
                'nama_pasien'     => 'Urmila sari',
                'no_rm'           => '00426104',
                'umur'            => '25',
                'jenis_kelamin'   => 'PEREMPUAN',
                'id_ruang'        => 4, // ODC
                'id_pembayaran'   => 1,
                'diagnosa'        => '4.8 ed',
                'tindakan'        => 'Odont',
                'id_kasus'        => 1,
                'id_divisi'       => 4, // BEDAH MULUT
                'id_dokter'       => 4, // drg. Sukamto
                'id_anastesi'     => 3, // LOKAL ANESTESI
                'no_wa'           => '08234567890',
                'status'          => 'TERJADWAL',
                'created_by'      => 1,
                'created_at'      => '2026-08-31 12:16:15',
                'updated_at'      => '2026-08-31 12:16:15',
            ],
            [
                'kode_booking'    => 'OP-20260901-0012',
                'jam_pemesanan'   => '2026-08-31 12:20:00',
                'id_program'      => 1,
                'tanggal_operasi' => '2026-09-01',
                'jam_operasi'     => '13:30:00',
                'nama_pasien'     => 'Fadlilah ardila',
                'no_rm'           => '00384154',
                'umur'            => '28',
                'jenis_kelamin'   => 'PEREMPUAN',
                'id_ruang'        => 4, // ODC
                'id_pembayaran'   => 1,
                'diagnosa'        => '4.8 ed',
                'tindakan'        => 'Odont',
                'id_kasus'        => 1,
                'id_divisi'       => 4,
                'id_dokter'       => 4,
                'id_anastesi'     => 3,
                'no_wa'           => '08198765432',
                'status'          => 'TERJADWAL',
                'created_by'      => 1,
                'created_at'      => '2026-08-31 12:20:00',
                'updated_at'      => '2026-08-31 12:20:00',
            ],
            [
                'kode_booking'    => 'OP-20260901-0013',
                'jam_pemesanan'   => '2026-08-31 12:30:00',
                'id_program'      => 1,
                'tanggal_operasi' => '2026-09-01',
                'jam_operasi'     => '14:00:00',
                'nama_pasien'     => 'Yoyo dadang',
                'no_rm'           => '00861570',
                'umur'            => '60',
                'jenis_kelamin'   => 'LAKI - LAKI',
                'id_ruang'        => 4, // ODC
                'id_pembayaran'   => 1,
                'diagnosa'        => 'Striktur uretra',
                'tindakan'        => 'Kalibrasi uretra',
                'id_kasus'        => 1,
                'id_divisi'       => 2, // UROLOGI
                'id_dokter'       => 2,
                'id_anastesi'     => 3,
                'no_wa'           => '08134567891',
                'status'          => 'TERJADWAL',
                'created_by'      => 1,
                'created_at'      => '2026-08-31 12:30:00',
                'updated_at'      => '2026-08-31 12:30:00',
            ],
            [
                'kode_booking'    => 'OP-20260901-0014',
                'jam_pemesanan'   => '2026-08-31 12:21:15',
                'id_program'      => 1,
                'tanggal_operasi' => '2026-09-01',
                'jam_operasi'     => '14:30:00',
                'nama_pasien'     => 'Kasan',
                'no_rm'           => '3424398',
                'umur'            => '66',
                'jenis_kelamin'   => 'LAKI - LAKI',
                'id_ruang'        => 4, // ODC
                'id_pembayaran'   => 1,
                'diagnosa'        => 'DJ stent s',
                'tindakan'        => 'AFF stent',
                'id_kasus'        => 1,
                'id_divisi'       => 2, // UROLOGI
                'id_dokter'       => 2,
                'id_anastesi'     => 1,
                'no_wa'           => '087780011300',
                'status'          => 'TERJADWAL',
                'created_by'      => 1,
                'created_at'      => '2026-08-31 12:21:15',
                'updated_at'      => '2026-08-31 12:21:15',
            ],
            [
                'kode_booking'    => 'OP-20260901-0015',
                'jam_pemesanan'   => '2026-08-31 12:22:15',
                'id_program'      => 1,
                'tanggal_operasi' => '2026-09-01',
                'jam_operasi'     => '15:00:00',
                'nama_pasien'     => 'Kasiyah',
                'no_rm'           => '3332318',
                'umur'            => '55',
                'jenis_kelamin'   => 'PEREMPUAN',
                'id_ruang'        => 4, // ODC
                'id_pembayaran'   => 1,
                'diagnosa'        => 'Od lithiasis',
                'tindakan'        => 'Eksisi lithiasis',
                'id_kasus'        => 1,
                'id_divisi'       => 3, // MATA
                'id_dokter'       => 3,
                'id_anastesi'     => 3,
                'no_wa'           => '085640741382',
                'status'          => 'TERJADWAL',
                'created_by'      => 1,
                'created_at'      => '2026-08-31 12:22:15',
                'updated_at'      => '2026-08-31 12:22:15',
            ],
            [
                'kode_booking'    => 'OP-20260901-0016',
                'jam_pemesanan'   => '2026-08-31 12:24:31',
                'id_program'      => 1,
                'tanggal_operasi' => '2026-09-01',
                'jam_operasi'     => '15:30:00',
                'nama_pasien'     => 'Musthufa',
                'no_rm'           => '3340038',
                'umur'            => '75',
                'jenis_kelamin'   => 'LAKI - LAKI',
                'id_ruang'        => 4, // ODC
                'id_pembayaran'   => 1,
                'diagnosa'        => 'Striktur uretra',
                'tindakan'        => 'Kalibrasi uretra',
                'id_kasus'        => 1,
                'id_divisi'       => 2, // UROLOGI
                'id_dokter'       => 2,
                'id_anastesi'     => 3,
                'no_wa'           => '087780011300',
                'status'          => 'TERJADWAL',
                'created_by'      => 1,
                'created_at'      => '2026-08-31 12:24:31',
                'updated_at'      => '2026-08-31 12:24:31',
            ],
            [
                'kode_booking'    => 'OP-20260901-0017',
                'jam_pemesanan'   => '2026-08-31 12:26:00',
                'id_program'      => 1,
                'tanggal_operasi' => '2026-09-01',
                'jam_operasi'     => '16:00:00',
                'nama_pasien'     => 'Rano sawil',
                'no_rm'           => '00421020',
                'umur'            => '41',
                'jenis_kelamin'   => 'LAKI - LAKI',
                'id_ruang'        => 4, // ODC
                'id_pembayaran'   => 1,
                'diagnosa'        => 'Str Oloid pedis',
                'tindakan'        => 'Eksisi',
                'id_kasus'        => 1,
                'id_divisi'       => 5, // BEDAH UMUM
                'id_dokter'       => 6, // dr. WAHYUDIN
                'id_anastesi'     => 3,
                'no_wa'           => '085640741382',
                'status'          => 'TERJADWAL',
                'created_by'      => 1,
                'created_at'      => '2026-08-31 12:26:00',
                'updated_at'      => '2026-08-31 12:26:00',
            ],
        ];

        $db->table('jadwal_operasi')->emptyTable();
        $db->table('jadwal_operasi')->insertBatch($jadwal);
    }
}
