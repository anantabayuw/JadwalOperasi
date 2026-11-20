<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\JadwalOperasiModel;
use App\Models\ProgramOperasiModel;
use App\Models\RuanganPerawatModel;
use App\Models\JenisPasienModel;
use App\Models\KasusModel;
use App\Models\DivisiBedahModel;
use App\Models\DokterModel;
use App\Models\AnastesiModel;

class JadwalController extends BaseController
{
    protected $jadwalModel;
    protected $programModel;
    protected $ruanganModel;
    protected $jenisPasienModel;
    protected $kasusModel;
    protected $divisiModel;
    protected $dokterModel;
    protected $anastesiModel;

    public function __construct()
    {
        $this->jadwalModel      = new JadwalOperasiModel();
        $this->programModel     = new ProgramOperasiModel();
        $this->ruanganModel     = new RuanganPerawatModel();
        $this->jenisPasienModel = new JenisPasienModel();
        $this->kasusModel       = new KasusModel();
        $this->divisiModel      = new DivisiBedahModel();
        $this->dokterModel      = new DokterModel();
        $this->anastesiModel    = new AnastesiModel();
    }

    /**
     * Tampilan Utama Jadwal Operasi (Sesuai Lampiran Gambar)
     */
    public function index()
    {
        $rawTanggal     = $this->request->getGet('tanggal');
        // Default-kan ke tanggal hari ini jika parameter tanggal belum diset di URL
        if ($rawTanggal === null) {
            $filterDate = date('Y-m-d');
        } elseif ($rawTanggal === 'all' || $rawTanggal === '') {
            $filterDate = '';
        } else {
            $filterDate = trim($rawTanggal);
        }

        $filterKasus    = $this->request->getGet('id_kasus') ?? '';
        $filterDivisi   = $this->request->getGet('id_divisi') ?? '';
        $filterDokter   = $this->request->getGet('id_dokter') ?? '';
        $filterRuang    = $this->request->getGet('id_ruang') ?? '';
        $filterStatus   = $this->request->getGet('status') ?? '';

        $filters = [];
        if (!empty($filterDate)) $filters['tanggal'] = $filterDate;
        if (!empty($filterKasus)) $filters['id_kasus'] = $filterKasus;
        if (!empty($filterDivisi)) $filters['id_divisi'] = $filterDivisi;
        if (!empty($filterDokter)) $filters['id_dokter'] = $filterDokter;
        if (!empty($filterRuang)) $filters['id_ruang'] = $filterRuang;
        if (!empty($filterStatus)) $filters['status'] = $filterStatus;

        $jadwalList = $this->jadwalModel->getJadwalComplete(null, $filters);

        return view('jadwal/index', [
            'title'        => 'Daftar Pemesanan Jadwal Operasi',
            'jadwalList'   => $jadwalList,
            'programs'     => $this->programModel->where('status', 'aktif')->findAll(),
            'ruangans'     => $this->ruanganModel->getActiveRuangans(),
            'jenisPasiens' => $this->jenisPasienModel->where('status', 'aktif')->findAll(),
            'kasuses'      => $this->kasusModel->where('status', 'aktif')->findAll(),
            'divisis'      => $this->divisiModel->where('status', 'aktif')->findAll(),
            'dokters'      => $this->dokterModel->getActiveDokters(),
            'anastesis'    => $this->anastesiModel->where('status', 'aktif')->findAll(),
            'filters'      => [
                'tanggal'   => $filterDate,
                'id_kasus'  => $filterKasus,
                'id_divisi' => $filterDivisi,
                'id_dokter' => $filterDokter,
                'id_ruang'  => $filterRuang,
                'status'    => $filterStatus,
            ],
        ]);
    }

    /**
     * Form Pemesanan Jadwal Operasi
     */
    public function create()
    {
        return view('jadwal/create', [
            'title'        => 'Form Pemesanan Jadwal Operasi',
            'programs'     => $this->programModel->where('status', 'aktif')->findAll(),
            'ruangans'     => $this->ruanganModel->getActiveRuangans(),
            'jenisPasiens' => $this->jenisPasienModel->where('status', 'aktif')->findAll(),
            'kasuses'      => $this->kasusModel->where('status', 'aktif')->findAll(),
            'divisis'      => $this->divisiModel->where('status', 'aktif')->findAll(),
            'dokters'      => $this->dokterModel->getActiveDokters(),
            'anastesis'    => $this->anastesiModel->where('status', 'aktif')->findAll(),
        ]);
    }

    /**
     * Simpan Pemesanan Baru
     */
    public function store()
    {
        $validationRules = [
            'id_program'      => 'required',
            'tanggal_operasi' => 'required|valid_date',
            'nama_pasien'     => 'required|min_length[2]|max_length[150]',
            'no_rm'           => 'required|max_length[50]',
            'umur'            => 'required|max_length[50]',
            'jenis_kelamin'   => 'required',
            'id_ruang'        => 'required',
            'id_pembayaran'   => 'required',
            'diagnosa'        => 'required',
            'tindakan'        => 'required',
            'id_kasus'        => 'required',
            'id_divisi'       => 'required',
            'id_dokter'       => 'required',
            'id_anastesi'     => 'required',
        ];

        if (!$this->validate($validationRules)) {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON([
                    'status'  => 'error',
                    'message' => 'Terdapat kesalahan validasi input!',
                    'errors'  => $this->validator->getErrors(),
                ])->setStatusCode(422);
            }
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $tanggalOperasi = $this->request->getPost('tanggal_operasi');
        $noRm           = trim((string) $this->request->getPost('no_rm'));

        // VALIDASI DUPLIKASI: Cek apakah No RM sudah pernah didaftarkan pada tanggal operasi yang sama
        $existing = $this->jadwalModel->checkDuplicateJadwal($noRm, $tanggalOperasi);
        if ($existing) {
            $formattedTgl = date('d-m-Y', strtotime($tanggalOperasi));
            $errorMsg = "PERINGATAN: Pasien dengan No RM {$noRm} ({$existing['nama_pasien']}) sudah pernah didaftarkan jadwal operasi pada tanggal {$formattedTgl} dengan status {$existing['status']} (Kode Booking: {$existing['kode_booking']}). Tidak dapat menginputkan No RM yang sama pada tanggal operasi yang sama!";

            if ($this->request->isAJAX()) {
                return $this->response->setJSON([
                    'status'    => 'error',
                    'message'   => $errorMsg,
                    'duplicate' => true,
                    'existing'  => [
                        'id'                    => $existing['id'],
                        'kode_booking'          => $existing['kode_booking'],
                        'nama_pasien'           => $existing['nama_pasien'],
                        'no_rm'                 => $existing['no_rm'],
                        'tanggal_operasi'       => $existing['tanggal_operasi'],
                        'status'                => $existing['status'],
                        'jam_operasi'           => $existing['jam_operasi'],
                        'keterangan_pembatalan' => $existing['keterangan_pembatalan'] ?? '',
                    ],
                ])->setStatusCode(422);
            }
            return redirect()->back()->withInput()->with('error', $errorMsg);
        }

        $kodeBooking    = $this->jadwalModel->generateKodeBooking($tanggalOperasi);
        $userId         = session()->get('user_id');

        $jamPemesananCustom = $this->request->getPost('jam_pemesanan');
        $jamPemesanan = !empty($jamPemesananCustom) ? date('Y-m-d H:i:s', strtotime($jamPemesananCustom)) : date('Y-m-d H:i:s');

        $jamOperasiInput = $this->request->getPost('jam_operasi');
        $jamOperasi = !empty($jamOperasiInput) ? $jamOperasiInput : '08:00:00';
        if (strlen($jamOperasi) === 5) {
            $jamOperasi .= ':00';
        }

        $data = [
            'kode_booking'          => $kodeBooking,
            'jam_pemesanan'         => $jamPemesanan,
            'id_program'            => $this->request->getPost('id_program'),
            'tanggal_operasi'       => $tanggalOperasi,
            'jam_operasi'           => $jamOperasi,
            'nama_pasien'           => trim($this->request->getPost('nama_pasien')),
            'no_rm'                 => trim($this->request->getPost('no_rm')),
            'umur'                  => trim($this->request->getPost('umur')),
            'jenis_kelamin'         => $this->request->getPost('jenis_kelamin'),
            'id_ruang'              => $this->request->getPost('id_ruang'),
            'id_pembayaran'         => $this->request->getPost('id_pembayaran'),
            'diagnosa'              => trim($this->request->getPost('diagnosa')),
            'tindakan'              => trim($this->request->getPost('tindakan')),
            'id_kasus'              => $this->request->getPost('id_kasus'),
            'id_divisi'             => $this->request->getPost('id_divisi'),
            'id_dokter'             => $this->request->getPost('id_dokter'),
            'id_anastesi'           => $this->request->getPost('id_anastesi'),
            'no_wa'                 => trim($this->request->getPost('no_wa') ?? ''),
            'status'                => 'TERJADWAL',
            'keterangan_pembatalan' => null,
            'created_by'            => $userId,
        ];

        $insertedId = $this->jadwalModel->insert($data);
        if (!$insertedId) {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON([
                    'status'  => 'error',
                    'message' => 'Gagal menyimpan data ke database.',
                ])->setStatusCode(500);
            }
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan jadwal operasi!');
        }

        $now = date('Y-m-d H:i:s');
        $savedRecord = $this->jadwalModel->find($insertedId);

        // Konversi kode input form menjadi teks deskripsi lengkap master data
        $deskripsi = $this->resolveMasterDescriptions($data);

        // Data JSON untuk API Google Spreadsheet: kirim deskripsi teks master data agar masuk sebagai teks, bukan kode
        $spreadsheetPayload = [
            'id'                    => (string) $insertedId,
            'kode_booking'          => (string) $kodeBooking,
            'jam_pemesanan'         => (string) $jamPemesanan,
            'id_program'            => (string) $deskripsi['program'],
            'program'               => (string) $deskripsi['program'],
            'tanggal_operasi'       => (string) $data['tanggal_operasi'],
            'jam_operasi'           => (string) $jamOperasi,
            'nama_pasien'           => (string) $data['nama_pasien'],
            'no_rm'                 => (string) $data['no_rm'],
            'umur'                  => (string) $data['umur'],
            'jenis_kelamin'         => (string) $data['jenis_kelamin'],
            'id_ruang'              => (string) $deskripsi['ruang'],
            'ruang'                 => (string) $deskripsi['ruang'],
            'id_pembayaran'         => (string) $deskripsi['pembayaran'],
            'pembayaran'            => (string) $deskripsi['pembayaran'],
            'diagnosa'              => (string) $data['diagnosa'],
            'tindakan'              => (string) $data['tindakan'],
            'id_kasus'              => (string) $deskripsi['kasus'],
            'kasus'                 => (string) $deskripsi['kasus'],
            'id_divisi'             => (string) $deskripsi['divisi'],
            'divisi'                => (string) $deskripsi['divisi'],
            'id_dokter'             => (string) $deskripsi['dokter'],
            'dokter'                => (string) $deskripsi['dokter'],
            'id_anastesi'           => (string) $deskripsi['anastesi'],
            'anastesi'              => (string) $deskripsi['anastesi'],
            'no_wa'                 => (string) ($data['no_wa'] ?? ''),
            'status'                => 'TERJADWAL',
            'keterangan_pembatalan' => '',
            'tanggal_pembatalan'    => '',
            'created_by'            => (string) ($savedRecord['created_by'] ?? ($userId ?: '1')),
            'created_at'            => (string) ($savedRecord['created_at'] ?? $now),
            'updated_at'            => (string) ($savedRecord['updated_at'] ?? $now),
        ];

        if ($this->request->isAJAX()) {
            return $this->response->setJSON([
                'status'             => 'success',
                'message'            => "Pemesanan jadwal operasi untuk pasien {$data['nama_pasien']} berhasil disimpan ke database!",
                'id'                 => $insertedId,
                'kode_booking'       => $kodeBooking,
                'spreadsheetPayload' => $spreadsheetPayload,
                'redirect_url'       => site_url('jadwal'),
            ]);
        }

        // Fallback jika direct POST (Non-AJAX): simpan juga ke spreadsheet
        $this->sendToGoogleSpreadsheet($spreadsheetPayload);

        return redirect()->to(site_url('jadwal'))->with('success', "Pemesanan jadwal operasi untuk pasien {$data['nama_pasien']} berhasil disimpan dan disinkronkan ke Spreadsheet! Kode: {$kodeBooking}");
    }

    /**
     * Endpoint AJAX untuk sinkronisasi ke Google Spreadsheet
     */
    public function syncSpreadsheet()
    {
        $payload = $this->request->getJSON(true);
        if (empty($payload)) {
            $payload = $this->request->getPost();
        }

        if (empty($payload)) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Data payload kosong!',
            ])->setStatusCode(400);
        }

        // Pastikan kolom-kolom relasi master terisi deskripsi teks lengkap
        $payload = $this->ensureDescriptionsInPayload($payload);

        $result = $this->sendToGoogleSpreadsheet($payload);

        return $this->response->setJSON([
            'status'  => $result['success'] ? 'success' : 'warning',
            'message' => $result['message'],
            'details' => $result,
        ]);
    }

    /**
     * Kirim data ke API Google Spreadsheet
     */
    public function sendToGoogleSpreadsheet(array $payload): array
    {
        $apiUrl = 'https://script.google.com/macros/s/AKfycbxELSHU06JYTnKtor29avvOjfZEXZrKA9cQEGGd74uh4x5LEGH4Wmg-ZyPT-n4Wrb5vbQ/exec';

        $jsonData = json_encode($payload);

        $ch = curl_init($apiUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_POSTREDIR, 3); // Pertahankan metode POST saat redirect 302 dari Google Apps Script
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonData);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Content-Length: ' . strlen($jsonData)
        ]);
        curl_setopt($ch, CURLOPT_TIMEOUT, 25);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);

        if ($curlError) {
            log_message('error', 'Google Spreadsheet cURL Error: ' . $curlError);
            return [
                'success' => false,
                'message' => 'Koneksi ke Google Spreadsheet mengalami kendala: ' . $curlError,
            ];
        }

        return [
            'success'   => ($httpCode >= 200 && $httpCode < 400),
            'http_code' => $httpCode,
            'response'  => $response,
            'message'   => 'Berhasil disinkronkan ke Google Spreadsheet',
        ];
    }

    /**
     * Edit Jadwal
     */

    /**
     * Konversi kode master lokal ke teks deskripsi master data
     */
    private function resolveMasterDescriptions(array $data): array
    {
        $gasMasterProgram = [
            "1" => "ELEKTIF",
            "2" => "EMERGENCY / CITO",
            "3" => "ONE DAY CARE (ODC)"
        ];

        $gasMasterRuang = [
            "10" => "ISOLASI PIE",
            "11" => "RI DEWADARU",
            "12" => "RI FLAMBOYAN",
            "13" => "RI LAVENDER ATAS PRIA",
            "14" => "RI DAHLIA",
            "15" => "RI CENDANA UNIT STROKE",
            "16" => "RI DEWADARU LT.2",
            "17" => "ODC",
            "18" => "RI CENDANA 1",
            "19" => "RI EDELWEIS ATAS",
            "20" => "RI EDELWEIS BAWAH",
            "21" => "RI CENDANA 2",
            "22" => "RI CENDANA 3",
            "23" => "RI LAVENDER ATAS WANITA",
            "24" => "RI LAVENDER BAWAH PRIA",
            "25" => "RI LAVENDER BAWAH WANITA",
            "26" => "RI MELATI",
            "27" => "RI MENUR",
            "28" => "RI NUSA INDAH",
            "29" => "RI TERATAI",
            "30" => "RI WIJAYA KUSUMA ATAS",
            "31" => "UNIT RAWAT JANTUNG",
            "32" => "NISCALA 4",
            "33" => "VK MAWAR",
            "34" => "RI PUSPANIDRA",
            "35" => "RI ROSELLA",
            "36" => "RI WIJAYA KUSUMA BAWAH",
            "37" => "NISCALA 5",
            "38" => "RI LAVENDER ATAS",
            "39" => "RI LAVENDER BAWAH",
            "40" => "RI MAWAR"
        ];

        $gasMasterPembayaran = [
            "1" => "BPJS",
            "2" => "UMUM",
            "3" => "ASURANSI SWASTA",
            "4" => "JAMPERSAL"
        ];

        $gasMasterKasus = [
            "5" => "NON INFEKSIUS",
            "6" => "COVID19",
            "7" => "HbSAg",
            "8" => "TBC",
            "9" => "TBC, TB on OAT 2 bulan",
            "10" => "B20/HIV",
            "11" => "Anti HCV positif",
            "12" => "NON INFEKSIUS, TBC",
            "13" => "TB. paru dan Hbsag positis",
            "14" => "Hcv positip"
        ];

        $gasMasterDivisi = [
            "1" => "THT",
            "2" => "UROLOGI",
            "3" => "MATA",
            "4" => "BEDAH MULUT",
            "5" => "BEDAH UMUM",
            "6" => "ORTHOPEDI",
            "7" => "DIGESTIF",
            "8" => "OBSGYN",
            "9" => "BEDAH ANAK",
            "10" => "BEDAH SARAF",
            "11" => "ONKOLOGI"
        ];

        $gasMasterDokter = [
            "1" => "dr. FAHMI NOVIEL, Sp.THT, M.Kes",
            "2" => "dr. Moch. Fairuz Zahran, Sp.U",
            "3" => "dr. Rima Oktaviani, Sp.M",
            "4" => "drg. Sukamto, Sp.BM",
            "5" => "dr. Irawan Eko Boedjo Margono, Sp.B",
            "6" => "dr. WAHYUDIN, Sp.B",
            "7" => "dr. Alaminudin, Sp.OT",
            "8" => "dr. HIDAYATI SAMSIARAH,Sp.B K-BD,FINACS",
            "9" => "dr. PARJITO, SpOG",
            "10" => "dr. M. Wildan Zain, Sp.BA",
            "11" => "dr. HENDRIAN WIDJAJA, SpOG",
            "12" => "dr. Abu Azhar, Sp.B",
            "13" => "dr. Herry Santosa, Sp.OT (K), M.Kes",
            "14" => "dr. Heri Puryanto, MSC, Sp.THT",
            "15" => "dr. Zulfikar Ali, Sp.U(K)",
            "16" => "dr. IMAMATUL IBAROH, Sp.M,M.Msc",
            "17" => "dr. RIZAL HAKIM, Sp.BS",
            "18" => "dr. M. Reza Febrian, Sp. B., Susp. Onk (K)",
            "19" => "dr. Dita Mintardi, Sp.M",
            "20" => "dr. Nurbaiti, SP.T.H.T.K.L"
        ];

        $gasMasterAnastesi = [
            "1" => "dr. RIA Veni S., Sp.An",
            "2" => "dr. TRISANTO NUGROHO, Sp.An",
            "3" => "LOKAL ANESTESI"
        ];

        $getName = function($val, $model, $nameField, $gasMap) {
            $valStr = trim((string)$val);
            if (empty($valStr)) {
                return "";
            }
            // Jika sudah berupa nama teks bukan angka, return langsung
            if (!is_numeric($valStr)) {
                return $valStr;
            }
            // Cari di model database lokal
            $row = $model->find($valStr);
            if (!empty($row[$nameField])) {
                return $row[$nameField];
            }
            // Fallback cari di master array GAS
            if (isset($gasMap[$valStr])) {
                return $gasMap[$valStr];
            }
            return $valStr;
        };

        return [
            'program'    => $getName($data['id_program'] ?? ($data['program'] ?? ''), $this->programModel, 'nama_program', $gasMasterProgram),
            'ruang'      => $getName($data['id_ruang'] ?? ($data['ruang'] ?? ''), $this->ruanganModel, 'nama_ruangan', $gasMasterRuang),
            'pembayaran' => $getName($data['id_pembayaran'] ?? ($data['pembayaran'] ?? ''), $this->jenisPasienModel, 'nama_jenis', $gasMasterPembayaran),
            'kasus'      => $getName($data['id_kasus'] ?? ($data['kasus'] ?? ''), $this->kasusModel, 'nama_kasus', $gasMasterKasus),
            'divisi'     => $getName($data['id_divisi'] ?? ($data['divisi'] ?? ''), $this->divisiModel, 'nama_divisi', $gasMasterDivisi),
            'dokter'     => $getName($data['id_dokter'] ?? ($data['dokter'] ?? ''), $this->dokterModel, 'nama_dokter', $gasMasterDokter),
            'anastesi'   => $getName($data['id_anastesi'] ?? ($data['anastesi'] ?? ''), $this->anastesiModel, 'nama_dokter', $gasMasterAnastesi),
        ];
    }

    /**
     * Memastikan semua kolom master di payload selalu berupa teks deskripsi
     */
    private function ensureDescriptionsInPayload(array $payload): array
    {
        $deskripsi = $this->resolveMasterDescriptions($payload);
        $payload['id_program']    = $deskripsi['program'];
        $payload['program']       = $deskripsi['program'];
        $payload['id_ruang']      = $deskripsi['ruang'];
        $payload['ruang']         = $deskripsi['ruang'];
        $payload['id_pembayaran'] = $deskripsi['pembayaran'];
        $payload['pembayaran']    = $deskripsi['pembayaran'];
        $payload['id_kasus']      = $deskripsi['kasus'];
        $payload['kasus']         = $deskripsi['kasus'];
        $payload['id_divisi']     = $deskripsi['divisi'];
        $payload['divisi']        = $deskripsi['divisi'];
        $payload['id_dokter']     = $deskripsi['dokter'];
        $payload['dokter']        = $deskripsi['dokter'];
        $payload['id_anastesi']   = $deskripsi['anastesi'];
        $payload['anastesi']      = $deskripsi['anastesi'];
        return $payload;
    }

    /**
     * Cari data identitas pasien dari database PostgreSQL SIMRS berdasarkan No RM
     */
    public function cariPasien()
    {
        $noRm = trim((string)($this->request->getVar('no_rm') ?? ''));
        if (empty($noRm)) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Nomor RM tidak boleh kosong!',
            ])->setStatusCode(400);
        }

        $cleanRm    = $noRm;
        $paddedRm   = str_pad($cleanRm, 8, '0', STR_PAD_LEFT);
        $unpaddedRm = ltrim($cleanRm, '0');

        $pasien = null;

        // 1. Coba via Database Connection Group 'simrs'
        try {
            $dbSimrs = \Config\Database::connect('simrs');
            $sql = 'SELECT pasien_id, pasien_nm, rm_no, nik, lahir_tmp, lahir_tgl, sex_id, telp_no, hp_no, penanggungjawab_telp_no, alamat_lengkap
                    FROM "public"."mst_pasien"
                    WHERE "rm_no" = ? 
                       OR "rm_no" = ? 
                       OR "external_id" = ? 
                       OR "external_id" = ?
                    LIMIT 1';

            $query = $dbSimrs->query($sql, [$cleanRm, $paddedRm, $cleanRm, $unpaddedRm]);
            if ($query && $row = $query->getRowArray()) {
                $pasien = $row;
            }
        } catch (\Throwable $e) {
            log_message('error', 'Gagal query pasien SIMRS via CI4 DB: ' . $e->getMessage());
        }

        // 2. Fallback direct pg_connect jika driver CI4 mengalami kendala
        if (!$pasien && function_exists('pg_connect')) {
            try {
                $dbConfig = config('Database')->simrs;
                $host   = !empty($dbConfig['hostname']) ? $dbConfig['hostname'] : env('database.simrs.hostname', '');
                $port   = !empty($dbConfig['port']) ? $dbConfig['port'] : (int) env('database.simrs.port', 5432);
                $dbname = !empty($dbConfig['database']) ? $dbConfig['database'] : env('database.simrs.database', '');
                $user   = !empty($dbConfig['username']) ? $dbConfig['username'] : env('database.simrs.username', '');
                $pass   = !empty($dbConfig['password']) ? $dbConfig['password'] : env('database.simrs.password', '');

                $connStr = sprintf(
                    "host=%s port=%d dbname=%s user=%s password=%s",
                    $host,
                    $port,
                    $dbname,
                    $user,
                    $pass
                );
                $pgConn = @pg_connect($connStr);
                if ($pgConn) {
                    $sql = 'SELECT pasien_id, pasien_nm, rm_no, nik, lahir_tmp, lahir_tgl, sex_id, telp_no, hp_no, penanggungjawab_telp_no, alamat_lengkap
                            FROM "public"."mst_pasien"
                            WHERE "rm_no" = $1 
                               OR "rm_no" = $2 
                               OR "external_id" = $3 
                               OR "external_id" = $4
                            LIMIT 1';
                    $res = @pg_query_params($pgConn, $sql, [$cleanRm, $paddedRm, $cleanRm, $unpaddedRm]);
                    if ($res && $row = @pg_fetch_assoc($res)) {
                        $pasien = $row;
                    }
                    @pg_close($pgConn);
                }
            } catch (\Throwable $ex) {
                log_message('error', 'Gagal direct pg_connect pasien SIMRS: ' . $ex->getMessage());
            }
        }

        if (!$pasien) {
            return $this->response->setJSON([
                'status'  => 'not_found',
                'message' => "Pasien dengan No RM '{$cleanRm}' tidak ditemukan di database SIMRS.",
            ]);
        }

        // Hitung Umur dari tanggal lahir
        $umur = '';
        if (!empty($pasien['lahir_tgl'])) {
            try {
                $dob = new \DateTime($pasien['lahir_tgl']);
                $now = new \DateTime();
                $diff = $now->diff($dob);
                $umur = (string) $diff->y;
            } catch (\Throwable $e) {
                $umur = '';
            }
        }

        // Tentukan Jenis Kelamin (L/P atau 1/2)
        $sexId = strtoupper(trim((string)($pasien['sex_id'] ?? '')));
        $jenisKelamin = ($sexId === 'P' || $sexId === '2' || $sexId === 'PEREMPUAN') ? 'PEREMPUAN' : 'LAKI - LAKI';

        // Tentukan Nomor Kontak / HP
        $noWa = trim((string)($pasien['hp_no'] ?: ($pasien['telp_no'] ?: ($pasien['penanggungjawab_telp_no'] ?? ''))));

        return $this->response->setJSON([
            'status'  => 'success',
            'message' => 'Data pasien berhasil ditemukan',
            'data'    => [
                'pasien_id'     => $pasien['pasien_id'] ?? null,
                'no_rm'         => $pasien['rm_no'] ?? $cleanRm,
                'nama_pasien'   => trim((string)($pasien['pasien_nm'] ?? '')),
                'umur'          => $umur,
                'lahir_tgl'     => $pasien['lahir_tgl'] ?? null,
                'jenis_kelamin' => $jenisKelamin,
                'no_wa'         => $noWa,
                'alamat'        => trim((string)($pasien['alamat_lengkap'] ?? '')),
                'nik'           => trim((string)($pasien['nik'] ?? '')),
            ],
        ]);
    }

    /**
     * AJAX Endpoint untuk mengecek apakah No RM sudah pernah didaftarkan pada tanggal operasi yang sama
     */
    public function cekDuplikat()
    {
        $noRm           = trim((string)($this->request->getVar('no_rm') ?? ''));
        $tanggalOperasi = trim((string)($this->request->getVar('tanggal_operasi') ?? ''));
        $excludeId      = $this->request->getVar('exclude_id') ? (int) $this->request->getVar('exclude_id') : null;

        if (empty($noRm) || empty($tanggalOperasi)) {
            return $this->response->setJSON([
                'status'    => 'available',
                'duplicate' => false,
            ]);
        }

        $existing = $this->jadwalModel->checkDuplicateJadwal($noRm, $tanggalOperasi, $excludeId);

        if ($existing) {
            $formattedTgl = date('d-m-Y', strtotime($existing['tanggal_operasi']));
            $msg = "Pasien dengan No RM {$existing['no_rm']} ({$existing['nama_pasien']}) sudah pernah didaftarkan jadwal operasi pada tanggal {$formattedTgl} dengan status {$existing['status']} (Kode Booking: {$existing['kode_booking']}). Tidak dapat menginputkan No RM yang sama pada tanggal operasi yang sama!";

            return $this->response->setJSON([
                'status'    => 'duplicate',
                'duplicate' => true,
                'message'   => $msg,
                'data'      => [
                    'id'                    => $existing['id'],
                    'kode_booking'          => $existing['kode_booking'],
                    'nama_pasien'           => $existing['nama_pasien'],
                    'no_rm'                 => $existing['no_rm'],
                    'tanggal_operasi'       => $existing['tanggal_operasi'],
                    'status'                => $existing['status'],
                    'jam_operasi'           => $existing['jam_operasi'],
                    'keterangan_pembatalan' => $existing['keterangan_pembatalan'] ?? '',
                ],
            ]);
        }

        return $this->response->setJSON([
            'status'    => 'available',
            'duplicate' => false,
            'message'   => 'No RM dapat didaftarkan pada tanggal operasi ini.',
        ]);
    }

    public function edit($id)
    {
        $jadwal = $this->jadwalModel->find($id);
        if (!$jadwal) {
            return redirect()->to(site_url('jadwal'))->with('error', 'Data jadwal operasi tidak ditemukan!');
        }

        return view('jadwal/edit', [
            'title'        => 'Edit Pemesanan Jadwal Operasi',
            'jadwal'       => $jadwal,
            'programs'     => $this->programModel->where('status', 'aktif')->findAll(),
            'ruangans'     => $this->ruanganModel->getActiveRuangans(),
            'jenisPasiens' => $this->jenisPasienModel->where('status', 'aktif')->findAll(),
            'kasuses'      => $this->kasusModel->where('status', 'aktif')->findAll(),
            'divisis'      => $this->divisiModel->where('status', 'aktif')->findAll(),
            'dokters'      => $this->dokterModel->getActiveDokters(),
            'anastesis'    => $this->anastesiModel->where('status', 'aktif')->findAll(),
        ]);
    }

    /**
     * Update Jadwal
     */
    public function update($id)
    {
        $jadwal = $this->jadwalModel->find($id);
        if (!$jadwal) {
            return redirect()->to(site_url('jadwal'))->with('error', 'Data jadwal tidak ditemukan!');
        }

        $validationRules = [
            'id_program'      => 'required',
            'tanggal_operasi' => 'required|valid_date',
            'nama_pasien'     => 'required|min_length[2]|max_length[150]',
            'no_rm'           => 'required|max_length[50]',
            'umur'            => 'required|max_length[50]',
            'jenis_kelamin'   => 'required',
            'id_ruang'        => 'required',
            'id_pembayaran'   => 'required',
            'diagnosa'        => 'required',
            'tindakan'        => 'required',
            'id_kasus'        => 'required',
            'id_divisi'       => 'required',
            'id_dokter'       => 'required',
            'id_anastesi'     => 'required',
        ];

        if (!$this->validate($validationRules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'id_program'      => $this->request->getPost('id_program'),
            'tanggal_operasi' => $this->request->getPost('tanggal_operasi'),
            'jam_operasi'     => $this->request->getPost('jam_operasi') ?: null,
            'nama_pasien'     => trim($this->request->getPost('nama_pasien')),
            'no_rm'           => trim($this->request->getPost('no_rm')),
            'umur'            => trim($this->request->getPost('umur')),
            'jenis_kelamin'   => $this->request->getPost('jenis_kelamin'),
            'id_ruang'        => $this->request->getPost('id_ruang'),
            'id_pembayaran'   => $this->request->getPost('id_pembayaran'),
            'diagnosa'        => trim($this->request->getPost('diagnosa')),
            'tindakan'        => trim($this->request->getPost('tindakan')),
            'id_kasus'        => $this->request->getPost('id_kasus'),
            'id_divisi'       => $this->request->getPost('id_divisi'),
            'id_dokter'       => $this->request->getPost('id_dokter'),
            'id_anastesi'     => $this->request->getPost('id_anastesi'),
            'no_wa'           => trim($this->request->getPost('no_wa') ?? ''),
            'status'          => $this->request->getPost('status') ?: $jadwal['status'],
        ];

        // Validasi Duplikasi saat update (kecuali record yang sedang diedit)
        $existing = $this->jadwalModel->checkDuplicateJadwal($data['no_rm'], $data['tanggal_operasi'], (int) $id);
        if ($existing) {
            $formattedTgl = date('d-m-Y', strtotime($data['tanggal_operasi']));
            $errorMsg = "PERINGATAN: Pasien dengan No RM {$data['no_rm']} ({$existing['nama_pasien']}) sudah pernah didaftarkan jadwal operasi pada tanggal {$formattedTgl} dengan status {$existing['status']} (Kode Booking: {$existing['kode_booking']}). Tidak dapat menggunakan No RM yang sama pada tanggal operasi yang sama!";
            return redirect()->back()->withInput()->with('error', $errorMsg);
        }

        $this->jadwalModel->update($id, $data);

        return redirect()->to(site_url('jadwal'))->with('success', 'Data pemesanan jadwal operasi berhasil diperbarui!');
    }

    /**
     * Detail Modal / Halaman
     */
    public function detail($id)
    {
        $jadwal = $this->jadwalModel->getJadwalComplete($id);
        if (!$jadwal) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Data tidak ditemukan!']);
        }

        if ($this->request->isAJAX()) {
            return $this->response->setJSON(['status' => 'success', 'data' => $jadwal]);
        }

        return view('jadwal/detail', [
            'title'  => 'Detail Jadwal Operasi - ' . $jadwal['nama_pasien'],
            'jadwal' => $jadwal,
        ]);
    }

    /**
     * Konfirmasi Pembatalan Jadwal Operasi
     */
    public function cancel($id)
    {
        $jadwal = $this->jadwalModel->find($id);
        if (!$jadwal) {
            return redirect()->to(site_url('jadwal'))->with('error', 'Data tidak ditemukan!');
        }

        $alasan = trim($this->request->getPost('alasan_pembatalan') ?? '');
        if (empty($alasan)) {
            return redirect()->back()->with('error', 'Alasan pembatalan wajib diisi!');
        }

        $this->jadwalModel->update($id, [
            'status'                => 'BATAL',
            'keterangan_pembatalan' => $alasan,
            'tanggal_pembatalan'    => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to(site_url('jadwal'))->with('success', "Pemesanan operasi pasien {$jadwal['nama_pasien']} berhasil dibatalkan.");
    }

    /**
     * Update Status Operasi (Terjadwal / Selesai / Batal)
     */
    public function updateStatus($id)
    {
        $jadwal = $this->jadwalModel->find($id);
        if (!$jadwal) {
            return redirect()->to(site_url('jadwal'))->with('error', 'Data tidak ditemukan!');
        }

        $status = $this->request->getPost('status');
        if (!in_array($status, ['TERJADWAL', 'SELESAI', 'BATAL'])) {
            return redirect()->back()->with('error', 'Status tidak valid!');
        }

        $updateData = ['status' => $status];
        if ($status === 'BATAL') {
            $updateData['keterangan_pembatalan'] = $this->request->getPost('keterangan_pembatalan') ?: 'Dibatalkan oleh petugas';
            $updateData['tanggal_pembatalan']    = date('Y-m-d H:i:s');
        }

        $this->jadwalModel->update($id, $updateData);

        return redirect()->to(site_url('jadwal'))->with('success', "Status operasi berhasil diubah menjadi {$status}.");
    }

    /**
     * Hapus Pemesanan (Admin Only)
     */
    public function delete($id)
    {
        if (session()->get('role') !== 'admin') {
            return redirect()->to(site_url('jadwal'))->with('error', 'Hanya Admin yang dapat menghapus data jadwal operasi!');
        }

        $jadwal = $this->jadwalModel->find($id);
        if (!$jadwal) {
            return redirect()->to(site_url('jadwal'))->with('error', 'Data tidak ditemukan!');
        }

        $this->jadwalModel->delete($id);

        return redirect()->to(site_url('jadwal'))->with('success', 'Data jadwal operasi berhasil dihapus!');
    }

    /**
     * Cetak Lembar Pemesanan Single
     */
    public function printSingle($id)
    {
        $jadwal = $this->jadwalModel->getJadwalComplete($id);
        if (!$jadwal) {
            return redirect()->to(site_url('jadwal'))->with('error', 'Data tidak ditemukan!');
        }

        return view('jadwal/print_single', [
            'jadwal' => $jadwal,
        ]);
    }

    /**
     * Export Spreadsheet (CSV / Excel format matching image layout)
     */
    public function exportExcel()
    {
        $rawTanggal   = $this->request->getGet('tanggal');
        if ($rawTanggal === null) {
            $filterDate = date('Y-m-d');
        } elseif ($rawTanggal === 'all' || $rawTanggal === '') {
            $filterDate = '';
        } else {
            $filterDate = trim($rawTanggal);
        }

        $filterKasus  = $this->request->getGet('id_kasus') ?? '';
        $filterDivisi = $this->request->getGet('id_divisi') ?? '';
        $filterDokter = $this->request->getGet('id_dokter') ?? '';
        $filterRuang  = $this->request->getGet('id_ruang') ?? '';
        $filterStatus = $this->request->getGet('status') ?? '';

        $filters = [];
        if (!empty($filterDate)) $filters['tanggal'] = $filterDate;
        if (!empty($filterKasus)) $filters['id_kasus'] = $filterKasus;
        if (!empty($filterDivisi)) $filters['id_divisi'] = $filterDivisi;
        if (!empty($filterDokter)) $filters['id_dokter'] = $filterDokter;
        if (!empty($filterRuang)) $filters['id_ruang'] = $filterRuang;
        if (!empty($filterStatus)) $filters['status'] = $filterStatus;

        $jadwalList = $this->jadwalModel->getJadwalComplete(null, $filters);

        $filename = 'Jadwal_Operasi_' . date('Ymd_His') . '.xls';

        header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment; filename=\"$filename\"");
        header("Pragma: no-cache");
        header("Expires: 0");

        return view('jadwal/export_excel', [
            'jadwalList' => $jadwalList,
        ]);
    }
}

