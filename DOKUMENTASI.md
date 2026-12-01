# Dokumentasi Sistem Informasi Pemesanan Jadwal Operasi (IBS)

**Dokumentasi Teknis, Perancangan Sistem, Arsitektur, dan Fitur Terkini**  
*Instalasi Bedah Sentral (IBS) — Terintegrasi SIMRS (SIGITA SEHATI) & Google Spreadsheet*

---

## 📑 Daftar Isi
1. [Gambaran Umum & Spesifikasi Project](#1-gambaran-umum--spesifikasi-project)
2. [Arsitektur Sistem & Keamanan](#2-arsitektur-sistem--keamanan)
3. [Perancangan Database (ERD & Skema Tabel)](#3-perancangan-database-erd--skema-tabel)
4. [Struktur Direktori & Pemetaan Endpoint](#4-struktur-direktori--pemetaan-endpoint)
5. [Penjelasan Fitur & Alur Kerja Terkini](#5-penjelasan-fitur--alur-kerja-terkini)
6. [Panduan Instalasi, Konfigurasi & Menjalankan Sistem](#6-panduan-instalasi-konfigurasi--menjalankan-sistem)
7. [Riwayat Pembaruan Fitur (Changelog)](#7-riwayat-pembaruan-fitur-changelog)

---

## 1. Gambaran Umum & Spesifikasi Project

**Aplikasi Pemesanan Jadwal Operasi Instalasi Bedah Sentral (IBS)** adalah aplikasi web yang dirancang untuk mengelola proses pendaftaran rencana operasi pasien dari ruang rawat inap / poliklinik ke Instalasi Bedah Sentral secara terstruktur, real-time, dan terintegrasi dengan data induk rumah sakit (**PostgreSQL SIMRS / SIGITA SEHATI**) serta pelaporan otomatis ke **Google Spreadsheet IBS**.

### Spesifikasi Teknis (Tech Stack)

| Komponen | Teknologi / Versi | Keterangan |
|---|---|---|
| **Bahasa Pemrograman** | PHP `^8.2` | Memerlukan ekstensi `mysqli`, `pgsql`, `curl`, `intl`, `mbstring` |
| **Framework Backend** | CodeIgniter `4.7.6` (`codeigniter4/framework ^4.7`) | Pola arsitektur MVC dengan Route Filters & Migrations |
| **Database Utama (Transaksi)** | MySQL / MariaDB (`MySQLi`) | Menyimpan `jadwal_operasi`, data master lokal, dan cache/fallback `users` |
| **Database Kedua (Integrasi)** | PostgreSQL (`Postgre`, group: `simrs`) | Koneksi langsung ke SIMRS (`app_user`, `app_role`, `mst_pegawai`, `mst_lokasi`, `mst_pasien`) |
| **Template & UI** | SB Admin 2 (`v4.1.4`), Bootstrap `4.6.2` | Tema responsif dengan tabel bergaya spreadsheet (`#c9e8dc`) |
| **Library Frontend** | jQuery `3.6.0`, DataTables `1.13.6`, Select2 `4.1.0-rc.0`, SweetAlert2 `v11`, Chart.js `2.9.4` | Pencarian dropdown, notifikasi validasi interaktif, grafik statistik |
| **Integrasi Eksternal** | Google Apps Script Web App (`doPost`) | Sinkronisasi payload JSON transaksi ke Google Spreadsheet IBS |
| **Dev & Testing** | PHPUnit `^10.5.16`, Faker, vfsStream | Tersedia pada konfigurasi `composer.json` |

---

## 2. Arsitektur Sistem & Keamanan

### 2.1 Arsitektur Dual-Database & Integrasi Eksternal

Sistem menghubungkan tiga sumber/tujuan data utama dalam satu alur pelayanan:

```mermaid
flowchart LR
    User["Pengguna (Admin / Perawat OK)"] --> WebApp["Aplikasi Web CodeIgniter 4"]
    WebApp -->|Group: default / MySQLi| MySQL[("MySQL: db_jadwal_operasi")]
    WebApp -->|Group: simrs / Postgre| PG[("PostgreSQL: SIMRS / SIGITA SEHATI")]
    WebApp -->|cURL / Fetch JSON| GAS["Google Apps Script API"]
    GAS --> Sheet["Google Spreadsheet IBS"]

    PG -.->|"app_user & app_role"| Auth["Autentikasi & Role"]
    PG -.->|"mst_pasien"| AutoFill["Auto-Fill Identitas Pasien"]
    PG -.->|"mst_pegawai & mst_lokasi"| SyncMaster["Sinkronisasi Dokter & Ruangan"]
```

### 2.2 Keamanan Konfigurasi (`.env`)
- Seluruh kredensial database (*hostname, nama database, username, password, port, driver, schema*) **tidak disimpan secara hardcoded** di dalam `app/Config/Database.php`.
- Konfigurasi dipusatkan pada file `.env` (yang di-ignore oleh `.gitignore` sehingga tidak ikut terunggah ke repository Git).
- `Config\Database::__construct()` memuat variabel `database.default.*` dan `database.simrs.*` secara dinamis melalui helper `env()`.

### 2.3 Manajemen Sesi & Proteksi Rute
- **Konfigurasi Sesi** ([`app/Config/Session.php`](file:///f:/PROJECT/JadwalOperasi/app/Config/Session.php)):
  - Driver: `FileHandler` (`WRITEPATH . 'session'`), Cookie: `ci_session`.
  - **Session Expiration**: `1800` detik (**30 menit** tidak aktif akan kedaluwarsa), dengan regenerasi ID setiap `300` detik.
- **Proteksi CSRF**: Setiap form `POST` dilindungi token CSRF (`csrf_field()`).
- **Route Filters** ([`app/Config/Filters.php`](file:///f:/PROJECT/JadwalOperasi/app/Config/Filters.php)):
  - `auth` ([`AuthFilter`](file:///f:/PROJECT/JadwalOperasi/app/Filters/AuthFilter.php)): Memblokir akses ke `/dashboard`, `/jadwal/*`, dan `/laporan/*` apabila `is_logged_in` tidak bernilai `true`.
  - `admin` ([`AdminFilter`](file:///f:/PROJECT/JadwalOperasi/app/Filters/AdminFilter.php)): Membatasi akses seluruh rute `/master/*` **hanya** untuk:
    - Akun SIMRS (`auth_source === 'simrs'`) dengan **`role_id === '000000000000'`** (`role === 'admin'`).
    - Akun lokal MySQL (`auth_source === 'local'`) dengan `role === 'admin'`.
    - Pengguna selain role tersebut hanya dapat mengakses menu pelayanan dan otomatis diarahkan ke `/jadwal` jika mencoba membuka `/master/*`.

### 2.4 Matriks Hak Akses (RBAC)

| Modul / Fitur | Admin (`role_id = 000000000000` / lokal `admin`) | Pelayanan (`user` / Role SIMRS lain) |
|---|:---:|:---:|
| Dashboard Statistik & Grafik | ✅ | ✅ |
| Lihat & Filter Jadwal Operasi | ✅ | ✅ |
| Input Pendaftaran Jadwal Operasi | ✅ | ✅ |
| Edit, Update Status, Pembatalan, Cetak, Export | ✅ | ✅ |
| Hapus Data Jadwal Operasi (`jadwal/delete`) | ✅ | ❌ |
| Laporan & Analitik + Cetak Laporan | ✅ | ✅ |
| Kelola Master Data & Sinkronisasi SIMRS (`/master/*`) | ✅ | ❌ |
| Manajemen Akun Lokal (`/master/users`) | ✅ | ❌ |

---

## 3. Perancangan Database (ERD & Skema Tabel)

### 3.1 Entity Relationship Diagram (ERD)

```mermaid
erDiagram
    jadwal_operasi {
        int id PK
        varchar kode_booking
        datetime jam_pemesanan
        int id_program FK
        date tanggal_operasi
        time jam_operasi
        varchar nama_pasien
        varchar no_rm
        varchar umur
        enum jenis_kelamin
        int id_ruang FK
        int id_pembayaran FK
        text diagnosa
        text tindakan
        int id_kasus FK
        int id_divisi FK
        int id_dokter FK
        int id_anastesi FK
        varchar no_wa
        enum status
        text keterangan_pembatalan
        datetime tanggal_pembatalan
        int created_by FK
    }

    mst_programoperasi ||--o{ jadwal_operasi : "id_program"
    mst_ruanganperawat ||--o{ jadwal_operasi : "id_ruang"
    mst_jenispasien ||--o{ jadwal_operasi : "id_pembayaran"
    mst_kasus ||--o{ jadwal_operasi : "id_kasus"
    mst_divisibedah ||--o{ jadwal_operasi : "id_divisi"
    mst_dokter ||--o{ jadwal_operasi : "id_dokter"
    mst_anastesi ||--o{ jadwal_operasi : "id_anastesi"
    users ||--o{ jadwal_operasi : "created_by"
    mst_divisibedah ||--o{ mst_dokter : "id_divisi"
```

### 3.2 Struktur Tabel Lokal (MySQL: `db_jadwal_operasi`)

Seluruh struktur dasar dibuat melalui migrasi [`2026-11-03-133343_CreateOperasiTables.php`](file:///f:/PROJECT/JadwalOperasi/app/Database/Migrations/2026-11-03-133343_CreateOperasiTables.php) dan disinkronkan dengan [`db_jadwal_operasi.sql`](file:///f:/PROJECT/JadwalOperasi/db_jadwal_operasi.sql):

1. **`jadwal_operasi` (Tabel Transaksi Utama)**:
   - Menyimpan pemesanan operasi dengan `kode_booking` berformat `OP-YYYYMMDD-XXXX`.
   - Status operasi menggunakan `ENUM('TERJADWAL', 'SELESAI', 'BATAL')` dengan default `'TERJADWAL'`.
   - Jenis kelamin menggunakan `ENUM('LAKI - LAKI', 'PEREMPUAN')`.
   - Menyimpan `keterangan_pembatalan` dan `tanggal_pembatalan` saat dibatalkan, serta `created_by` untuk mencatat user pembuat.
2. **`mst_programoperasi`**: Klasifikasi program operasi (`ELEKTIF`, `EMERGENCY / CITO`, `ONE DAY CARE (ODC)`).
3. **`mst_ruanganperawat`**: Data ruangan rawat inap & poliklinik asal pasien (`id`, `kode_lokasi`, `lokasi_parent`, `nama_ruangan`, `gedung_lantai`, `keterangan`, `status`). Tersinkronisasi dengan `mst_lokasi` SIMRS.
4. **`mst_jenispasien`**: Cara pembayaran pasien (`BPJS`, `UMUM`, `ASURANSI SWASTA`, `JAMPERSAL`).
5. **`mst_kasus`**: Klasifikasi kasus infeksius/non-infeksius (`NON INFEKSIUS`, `COVID19`, `HbSAg`, `TBC`, `B20/HIV`, dll.).
6. **`mst_divisibedah`**: Divisi spesialisasi bedah (`THT`, `UROLOGI`, `MATA`, `BEDAH MULUT`, `BEDAH UMUM`, `ORTHOPEDI`, `DIGESTIF`, `OBSGYN`, `BEDAH ANAK`, `BEDAH SARAF`, `ONKOLOGI`).
7. **`mst_dokter`**: Daftar Dokter DPJP Bedah (`id` menggunakan `pegawai_id` dari SIMRS agar konsisten, `nama_dokter`, `spesialisasi`, `id_divisi`, `no_hp`, `status`).
8. **`mst_anastesi`**: Daftar DPJP / tim anestesi (`dr. RIA Veni S., Sp.An`, `dr. TRISANTO NUGROHO, Sp.An`, `LOKAL ANESTESI`).
9. **`users`**: Data akun lokal dan hasil sinkronisasi otomatis akun SIMRS (`username`, `password`, `nama_lengkap`, `role`, `email`, `is_active`).

### 3.3 Tabel Referensi Database Kedua (PostgreSQL: Group `simrs`)

| Tabel PostgreSQL | Kegunaan di Aplikasi | Kriteria Query / Pemetaan |
|---|---|---|
| `app_user` join `app_role` | Autentikasi login & penentuan role | `user_name = ?`, `deleted_st = 0`, `active_st = 1`. Hak admin master hanya untuk `role_id = '000000000000'`. |
| `mst_pegawai` | Sumber Master Dokter DPJP Bedah | `TRIM(profesi_id) = '02' AND active_st = '1' AND gelar_depan = 'dr'` |
| `public.mst_lokasi` | Sumber Master Ruangan & Poliklinik | `"lokasi_parent" IN ('01', '02') AND "active_st" = '1'` (`01`: Rawat Jalan/Poliklinik, `02`: Rawat Inap) |
| `public.mst_pasien` | Auto-Fill Identitas Pasien berdasarkan No RM | Pencocokan `"rm_no"` atau `"external_id"` untuk format padded 8 digit maupun unpadded. |

### 3.4 Migrasi & Seeder
- `2026-11-03-133343_CreateOperasiTables.php`: Membuat seluruh 9 tabel inti beserta indeks kunci relasi.
- `2026-11-21-004334_EmptyMstRuanganPerawat.php`: Menjalankan `truncate()` pada tabel `mst_ruanganperawat` agar ruangan lama dibersihkan sebelum sinkronisasi ulang dari `mst_lokasi` SIMRS.
- `OperasiSeeder.php`: Menyediakan data awal user lokal (`admin`, `perawat`, `user`) dan data referensi master awal.

---

## 4. Struktur Direktori & Pemetaan Endpoint

### 4.1 Struktur Utama Folder `app/`

```text
app/
├── Config/
│   ├── Database.php        # Konfigurasi koneksi default (MySQL) & simrs (PostgreSQL) dari .env
│   ├── Filters.php         # Alias filter 'auth' dan 'admin'
│   ├── Routes.php          # Definisi seluruh rute aplikasi
│   └── Session.php         # Konfigurasi session timeout 1800 detik (30 menit)
├── Controllers/
│   ├── AuthController.php          # Login dual-DB (SIMRS & lokal), sinkron user, logout
│   ├── DashboardController.php     # Statistik agregat & data chart
│   ├── JadwalController.php        # Pemesanan, auto-fill pasien, cek duplikat, sync GAS, CRUD
│   ├── LaporanController.php       # Rekapitulasi laporan, cetak ber-kop, export Excel
│   └── Master*Controller.php       # 8 Controller CRUD Master Data + sync SIMRS (Dokter & Ruangan)
├── Database/
│   ├── Migrations/                 # CreateOperasiTables & EmptyMstRuanganPerawat
│   └── Seeds/OperasiSeeder.php     # Seeder data awal
├── Filters/
│   ├── AuthFilter.php              # Guard autentikasi login
│   └── AdminFilter.php             # Guard role_id '000000000000' / admin
├── Models/
│   ├── AppUserModel.php            # Model PostgreSQL SIMRS (DBGroup = 'simrs')
│   ├── JadwalOperasiModel.php      # Query join lengkap, kode booking, statistik, cek duplikat
│   ├── DokterModel.php             # Query PostgreSQL mst_pegawai & sync ke mst_dokter
│   ├── RuanganPerawatModel.php     # Query PostgreSQL mst_lokasi & sync ke mst_ruanganperawat
│   └── ...                         # Model master lokal lainnya
└── Views/
    ├── auth/login.php              # Halaman login IBS
    ├── dashboard/index.php         # Kartu statistik & grafik Chart.js
    ├── jadwal/                     # index, create, edit, print_single, export_excel
    ├── laporan/                    # index, cetak
    ├── layout/main.php             # Master layout SB Admin 2 & kontrol menu RBAC
    └── master/                     # View CRUD seluruh 8 data master
```

### 4.2 Daftar Endpoint / Routes ([`app/Config/Routes.php`](file:///f:/PROJECT/JadwalOperasi/app/Config/Routes.php))

- **Publik & Autentikasi**:
  - `GET /` — Redirect ke `/dashboard` (jika sudah login) atau `/login`.
  - `GET|POST /login` — `AuthController::login`
  - `GET /logout` — `AuthController::logout`
- **Pelayanan Operasi (`filter => 'auth'`)**:
  - `GET /dashboard` — `DashboardController::index`
  - `GET /jadwal` — `JadwalController::index` (Default filter hari ini)
  - `GET /jadwal/create` — `JadwalController::create`
  - `POST /jadwal/store` — `JadwalController::store`
  - `POST /jadwal/sync-spreadsheet` — `JadwalController::syncSpreadsheet`
  - `GET|POST /jadwal/cari-pasien` — `JadwalController::cariPasien`
  - `GET|POST /jadwal/cek-duplikat` — `JadwalController::cekDuplikat`
  - `GET /jadwal/edit/(:num)` — `JadwalController::edit/$1`
  - `POST /jadwal/update/(:num)` — `JadwalController::update/$1`
  - `GET /jadwal/detail/(:num)` — `JadwalController::detail/$1`
  - `POST /jadwal/cancel/(:num)` — `JadwalController::cancel/$1`
  - `POST /jadwal/updateStatus/(:num)` — `JadwalController::updateStatus/$1`
  - `GET /jadwal/delete/(:num)` — `JadwalController::delete/$1` *(khusus Admin)*
  - `GET /jadwal/print/(:num)` — `JadwalController::printSingle/$1`
  - `GET /jadwal/export-excel` — `JadwalController::exportExcel`
  - `GET /laporan` — `LaporanController::index`
  - `GET /laporan/cetak` — `LaporanController::cetak`
  - `GET /laporan/export-excel` — `LaporanController::exportExcel`
- **Master Data (`prefix => 'master', filter => 'admin'`)**:
  - `/master/program` (`index`, `store`, `update/(:num)`, `delete/(:num)`)
  - `/master/ruangan` (`index`, `sync`, `store`, `update/(:num)`, `delete/(:num)`)
  - `/master/jenispasien` (`index`, `store`, `update/(:num)`, `delete/(:num)`)
  - `/master/kasus` (`index`, `store`, `update/(:num)`, `delete/(:num)`)
  - `/master/divisi` (`index`, `store`, `update/(:num)`, `delete/(:num)`)
  - `/master/dokter` (`index`, `sync`, `store`, `update/(:num)`, `delete/(:num)`)
  - `/master/anastesi` (`index`, `store`, `update/(:num)`, `delete/(:num)`)
  - `/master/users` (`index`, `store`, `update/(:num)`, `delete/(:num)`)

---

## 5. Penjelasan Fitur & Alur Kerja Terkini

### 5.1 Autentikasi Dual-Database (SIMRS + Lokal)
1. Saat login, `AuthController::login()` terlebih dahulu memeriksa tabel `app_user` + `app_role` di PostgreSQL SIMRS.
2. Verifikasi password menggunakan `password_verify()`.
3. Penentuan role: Jika `role_id === '000000000000'`, akun diberi hak `admin` (akses penuh termasuk Master Data); selain itu diberi hak `user` (hanya menu Pelayanan).
4. Data user SIMRS otomatis disinkronkan (`insert` / `update`) ke tabel `users` MySQL agar integritas kolom `created_by` pada `jadwal_operasi` tetap terjaga.
5. Jika user tidak ditemukan di SIMRS atau server SIMRS sedang offline, sistem melakukan **fallback** ke tabel `users` lokal MySQL.

### 5.2 Dashboard Analitik
- Menampilkan **4 Kartu Statistik**: Total Pemesanan Operasi, Operasi Hari Ini, Operasi Terjadwal, dan Dibatalkan.
- Menampilkan **2 Grafik Interaktif (Chart.js)**:
  - **Proporsi Kasus Bedah** (*Doughnut Chart*).
  - **Operasi Berdasarkan Divisi Bedah** (*Bar Chart*).
- *(Pembaruan terbaru)*: Tabel "Jadwal Operasi Terkini" di halaman dashboard telah dihilangkan agar tampilan dashboard ringkas dan fokus pada ringkasan statistik & grafik.

### 5.3 Pendaftaran Jadwal Operasi Pintar
1. **Auto-Fill Identitas Pasien dari SIMRS / SIGITA SEHATI**:
   - Pada form pendaftaran ([`create.php`](file:///f:/PROJECT/JadwalOperasi/app/Views/jadwal/create.php)) dan edit ([`edit.php`](file:///f:/PROJECT/JadwalOperasi/app/Views/jadwal/edit.php)), user cukup memasukkan **Nomor RM** lalu menekan **`Enter`** atau klik tombol ikon kaca pembesar (`#btnCariPasien`).
   - Backend (`/jadwal/cari-pasien`) melakukan pencarian ke `public.mst_pasien` PostgreSQL untuk format 8 digit zero-padded (`00567167`) maupun tanpa angka nol di depan (`567167`), dengan fallback direct `pg_connect` jika diperlukan.
   - Otomatis mengisi: **Nama Lengkap Pasien**, **Umur** (dihitung otomatis dari `lahir_tgl`), **Jenis Kelamin** (`L` $\rightarrow$ `LAKI - LAKI`, `P` $\rightarrow$ `PEREMPUAN`), serta **Nomor HP/WA** (`hp_no` $\rightarrow$ `telp_no` $\rightarrow$ `penanggungjawab_telp_no`).
   - Pada form pendaftaran (`create.php`), kolom `nama_pasien`, `umur`, dan `jenis_kelamin` diset **`readonly`** agar keaslian identitas pasien dari SIMRS terjaga.
2. **Validasi & Peringatan Duplikasi No RM di Tanggal yang Sama**:
   - Sistem mengecek secara real-time melalui `/jadwal/cek-duplikat` setiap kali tanggal operasi diubah, No RM selesai diketik (`change`/`blur`), selesai auto-fill SIMRS, maupun sesaat sebelum form dikirim.
   - Menggunakan `JadwalOperasiModel::checkDuplicateJadwal()` yang mencocokkan variasi No RM (padded/unpadded) pada `tanggal_operasi` yang sama (memprioritaskan status aktif, serta mendeteksi riwayat batal).
   - Jika duplikat ditemukan:
     - Muncul **Popup SweetAlert2 Warning** berisi Nama Pasien, Kode Booking, Tanggal, dan Status saat ini.
     - Muncul **Banner Peringatan Merah** di atas form dan pesan error di bawah kolom No RM.
     - Input ditandai merah (`is-invalid`) dan tombol **Simpan** dinonaktifkan.
     - Pada sisi backend (`store()` dan `update()`), permintaan duplikat juga ditolak dengan HTTP `422`.
3. **Real-Time Progress Bar & Sinkronisasi Google Spreadsheet**:
   - Saat klik **Simpan**, muncul modal **Real-Time Progress Bar** dengan 3 tahapan terukur:
     1. Validasi formulir pendaftaran (`10%` $\rightarrow$ `35%`).
     2. Penyimpanan ke database MySQL dengan kode booking otomatis `OP-YYYYMMDD-XXXX` (`35%` $\rightarrow$ `70%`).
     3. Pengiriman payload JSON ke **API Google Spreadsheet IBS** (`70%` $\rightarrow$ `100%`).
   - Method `resolveMasterDescriptions()` dan `ensureDescriptionsInPayload()` mengonversi seluruh kode ID master (`id_program`, `id_ruang`, `id_pembayaran`, `id_kasus`, `id_divisi`, `id_dokter`, `id_anastesi`) menjadi **teks deskripsi lengkap** sebelum dikirim ke Google Apps Script.
   - Dilengkapi mekanisme *fallback* pengiriman via `fetch(..., { mode: 'no-cors' })` dari browser jika server lokal tidak memiliki akses keluar ke internet.

### 5.4 Daftar Jadwal Pemesanan Operasi & Filter Tanggal Dinamis
- **Default Filter Tanggal Hari Ini**: Saat halaman `/jadwal` dibuka, filter tanggal otomatis diset ke tanggal hari ini (`date('Y-m-d')`).
- **Navigasi Mundur & Maju Cepat**:
  - Tombol **`<` (Mundur 1 Hari)** dan **`>` (Maju 1 Hari)** menggeser tanggal dan langsung memuat ulang data jadwal.
  - Tombol **`Hari Ini`** mengembalikan filter ke tanggal hari ini dalam sekali klik.
  - Perubahan tanggal melalui kalender (*datepicker*) otomatis mengirimkan form filter.
  - Tombol **`Semua`** (`?tanggal=all`) menampilkan jadwal dari seluruh tanggal.
  - Indikator badge status tanggal (*Hari Ini*, *Mundur*, *Maju*, atau *Semua Tanggal*) ditampilkan di atas input filter dan di header tabel.
- **Tindakan pada Tabel**: Lihat Detail, Edit, Konfirmasi Pembatalan (mencatat alasan & timestamp pembatalan), Update Status (`TERJADWAL` / `SELESAI` / `BATAL`), Cetak Bukti Pemesanan Single, Export Excel (`.xls`), Cetak Jadwal Harian, dan Hapus (khusus Admin).

### 5.5 Laporan & Analitik Komprehensif
- Filter berdasarkan rentang tanggal (`start_date` – `end_date`), kasus bedah, divisi bedah, DPJP bedah, ruangan, dan status.
- Rekapitulasi jumlah operasi per kasus, per divisi, dan per status.
- Cetak laporan resmi ber-kop rumah sakit ([`cetak.php`](file:///f:/PROJECT/JadwalOperasi/app/Views/laporan/cetak.php)) dan ekspor Microsoft Excel (`.xls`).

### 5.6 Sinkronisasi Master Data SIMRS (Khusus Admin)
- **Master Dokter DPJP Bedah** ([`MasterDokterController`](file:///f:/PROJECT/JadwalOperasi/app/Controllers/MasterDokterController.php)): Mengambil data dokter aktif dari `mst_pegawai` PostgreSQL dan menyinkronkannya ke tabel lokal `mst_dokter` (otomatis saat membuka menu master dokter maupun melalui tombol **Sinkronkan Data SIMRS**).
- **Master Ruangan & Poliklinik** ([`MasterRuanganController`](file:///f:/PROJECT/JadwalOperasi/app/Controllers/MasterRuanganController.php)): Mengambil ruangan rawat inap dan poliklinik aktif dari `mst_lokasi` PostgreSQL (`lokasi_parent IN ('01', '02')`) dan menyinkronkannya ke `mst_ruanganperawat`.

---

## 6. Panduan Instalasi, Konfigurasi & Menjalankan Sistem

### 6.1 Prasyarat Lingkungan
- PHP `>= 8.2` dengan ekstensi aktif: `mysqli`, `pgsql`, `pdo_pgsql`, `curl`, `intl`, `mbstring`, `json`.
- MySQL / MariaDB Server (misalnya via XAMPP).
- Akses jaringan ke server PostgreSQL SIMRS (opsional untuk mode fallback lokal, wajib untuk fitur auto-fill pasien & login SIMRS).
- Composer (jika memasang ulang vendor dependencies).

### 6.2 Konfigurasi File `.env`
Pastikan file `.env` berada di root project dengan konfigurasi koneksi database sebagai berikut *(sesuaikan nilai kredensial dengan server Anda)*:

```ini
#--------------------------------------------------------------------
# DATABASE UTAMA (MYSQL)
#--------------------------------------------------------------------
database.default.hostname = localhost
database.default.database = db_jadwal_operasi
database.default.username = root
database.default.password = 
database.default.DBDriver = MySQLi
database.default.DBPrefix =
database.default.port = 3306

#--------------------------------------------------------------------
# DATABASE KEDUA: SIMRS / SIGITA SEHATI (POSTGRESQL)
#--------------------------------------------------------------------
database.simrs.hostname = <HOST_POSTGRES_SIMRS>
database.simrs.database = <NAMA_DB_SIMRS>
database.simrs.username = <USERNAME_SIMRS>
database.simrs.password = <PASSWORD_SIMRS>
database.simrs.DBDriver = Postgre
database.simrs.schema = public
database.simrs.port = 5432
database.simrs.charset = utf8
```

### 6.3 Langkah Menjalankan Project
1. Buat database MySQL kosong bernama `db_jadwal_operasi` (atau impor [`db_jadwal_operasi.sql`](file:///f:/PROJECT/JadwalOperasi/db_jadwal_operasi.sql) jika ingin langsung memakai dump data).
2. Jika instalasi dari awal menggunakan migrasi CodeIgniter 4, jalankan perintah di terminal pada direktori root project:
   ```bash
   php spark migrate
   php spark db:seed OperasiSeeder
   ```
3. Jalankan server lokal CodeIgniter 4 (atau arahkan DocumentRoot Apache/Nginx ke folder `public/`):
   ```bash
   php spark serve
   ```
4. Akses aplikasi melalui browser di `http://localhost:8080`.

---

## 7. Riwayat Pembaruan Fitur (Changelog)

Berdasarkan histori pengembangan repository hingga kondisi terkini:

| Commit | Ringkasan Pembaruan |
|---|---|
| `fbd63f2` | **Dashboard**: Menghilangkan panel tabel "Jadwal Operasi Terkini" dari halaman dashboard agar fokus pada kartu ringkasan dan grafik statistik. |
| `89cf5e3` | **Migrasi Ruangan**: Menambahkan migrasi `EmptyMstRuanganPerawat` untuk mengosongkan data ruangan lama sebelum sinkronisasi ulang dari SIMRS. |
| `59e922b` | **Session Security**: Mengatur batas waktu sesi (`$expiration`) menjadi `1800` detik (30 menit) pada `app/Config/Session.php`. |
| `ce26e80` | **Integritas Form Pendaftaran**: Mengubah field `nama_pasien`, `umur`, dan `jenis_kelamin` pada form pendaftaran (`create.php`) menjadi `readonly` agar konsisten dengan hasil auto-fill SIMRS. |
| `705f9e2` | **Filter Tanggal Jadwal**: Menyetel default filter jadwal operasi ke tanggal hari ini dengan tombol stepper navigasi mundur (`<`), maju (`>`), pintasan `Hari Ini`, dan opsi `Semua`. |
| `054e1ca` | **Validasi Duplikasi No RM**: Menambahkan pengecekan real-time (`/jadwal/cek-duplikat`) dan validasi backend untuk mencegah pendaftaran No RM yang sama pada tanggal operasi yang sama. |
| `b3a146d` | **Keamanan Konfigurasi DB**: Memindahkan seluruh kredensial koneksi database MySQL & PostgreSQL ke `.env` dan menghapus kredensial hardcoded di `Database.php`. |
| `3f616ea` | **Integrasi SIMRS / SIGITA SEHATI**: Menambahkan koneksi database kedua PostgreSQL untuk login (`app_user`), RBAC (`role_id = 000000000000`), sinkronisasi master dokter (`mst_pegawai`) & ruangan (`mst_lokasi`), serta auto-fill pasien (`mst_pasien`). |
| `eb74eaf` – `db32466` | **Laporan & Sinkronisasi Google Spreadsheet**: Penambahan API Google Apps Script, konversi ID master ke deskripsi teks, modal Real-Time Progress Bar saat simpan, serta pembaruan tampilan laporan. |
| `3d3b885` – `a435532` | **Rilis Awal v1**: Fondasi sistem CodeIgniter 4, 9 tabel database, autentikasi lokal, CRUD 8 master data, form pemesanan, cetak single, dan ekspor Excel. |
