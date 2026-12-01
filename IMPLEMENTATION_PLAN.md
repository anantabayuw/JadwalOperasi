# Implementation Plan & Analisis Sistem
**Sistem Informasi Pemesanan Jadwal Operasi — Instalasi Bedah Sentral (IBS)**

*Disusun dari sudut pandang Project / System Analyst berdasarkan arsitektur sistem aktual, kebutuhan database, pemetaan relasi, spesifikasi modul, serta analisis risiko dan rencana pengembangan lanjutan.*

---

## 📑 Daftar Isi
1. [Ringkasan Eksekutif & Tujuan Sistem](#1-ringkasan-eksekutif--tujuan-sistem)
2. [Kebutuhan Database (Database Requirements)](#2-kebutuhan-database-database-requirements)
3. [Relasi Database (ERD & Matriks Integritas Data)](#3-relasi-database-erd--matriks-integritas-data)
4. [Deskripsi Modul & Relasi Antar Modul](#4-deskripsi-modul--relasi-antar-modul)
5. [Alur Proses Bisnis Utama (End-to-End Flow)](#5-alur-proses-bisnis-utama-end-to-end-flow)
6. [Analisis Project Analyst: Temuan, Celah (Gap), & Mitigasi Risiko](#6-analisis-project-analyst-temuan-celah-gap--mitigasi-risiko)
7. [Roadmap Implementasi & Rekomendasi Pengembangan Lanjutan](#7-roadmap-implementasi--rekomendasi-pengembangan-lanjutan)

---

## 1. Ringkasan Eksekutif & Tujuan Sistem

Aplikasi Pemesanan Jadwal Operasi IBS dibangun untuk menggantikan pencatatan manual registrasi kamar bedah menjadi sistem terpusat berbasis web (**CodeIgniter 4.7.6 / PHP ^8.2**) yang:
1. Memastikan keakuratan identitas pasien dan tenaga medis dengan menarik data langsung dari database induk rumah sakit (**PostgreSQL SIMRS / SIGITA SEHATI**).
2. Mengelola transaksi pemesanan, perubahan jadwal, pembatalan, dan pelaporan operasional IBS di database transaksi lokal (**MySQL `db_jadwal_operasi`**).
3. Menjamin kontinuitas pelaporan tim lapangan melalui sinkronisasi otomatis real-time ke **Google Spreadsheet IBS** via Google Apps Script Webhook.
4. Menerapkan pemisahan hak akses ketat (RBAC) antara **Administrator Master (`role_id = 000000000000`)** dan **Petugas Pelayanan / Ruangan**.

---

## 2. Kebutuhan Database (Database Requirements)

Sistem membutuhkan **arsitektur Dual-Database** yang konfigurasinya dipisahkan sepenuhnya ke file `.env` (dibaca dinamis oleh [`app/Config/Database.php`](file:///f:/PROJECT/JadwalOperasi/app/Config/Database.php) melalui fungsi `env()`):

### 2.1 Kebutuhan Database Utama (`default` — MySQL / MariaDB)
Berfungsi sebagai penyimpanan transaksi operasional harian, data master referensi lokal, dan cache akun pengguna.

| Kategori | Nama Tabel | Fungsi & Kebutuhan Data | Sumber Skema |
|---|---|---|---|
| **Transaksi** | `jadwal_operasi` | Menyimpan seluruh pemesanan operasi, kode booking unik (`OP-YYYYMMDD-XXXX`), identitas pasien, relasi klinis, status (`TERJADWAL`, `SELESAI`, `BATAL`), histori pembatalan, dan pembuat data. | [`CreateOperasiTables.php`](file:///f:/PROJECT/JadwalOperasi/app/Database/Migrations/2026-11-03-133343_CreateOperasiTables.php) |
| **Master** | `mst_programoperasi` | Klasifikasi jenis program bedah (`ELEKTIF`, `EMERGENCY / CITO`, `ONE DAY CARE (ODC)`). | idem |
| **Master** | `mst_ruanganperawat` | Daftar ruang rawat inap & poliklinik asal pasien (`id`, `kode_lokasi`, `lokasi_parent`, `nama_ruangan`, `gedung_lantai`, `keterangan`, `status`). | [`RuanganPerawatModel.php`](file:///f:/PROJECT/JadwalOperasi/app/Models/RuanganPerawatModel.php) & [`EmptyMstRuanganPerawat.php`](file:///f:/PROJECT/JadwalOperasi/app/Database/Migrations/2026-11-21-004334_EmptyMstRuanganPerawat.php) |
| **Master** | `mst_jenispasien` | Metode pembayaran / penjamin (`BPJS`, `UMUM`, `ASURANSI SWASTA`, `JAMPERSAL`). | [`CreateOperasiTables.php`](file:///f:/PROJECT/JadwalOperasi/app/Database/Migrations/2026-11-03-133343_CreateOperasiTables.php) |
| **Master** | `mst_kasus` | Klasifikasi kasus infeksius & non-infeksius (`NON INFEKSIUS`, `COVID19`, `HbSAg`, `TBC`, `B20/HIV`, dll.). | idem |
| **Master** | `mst_divisibedah` | Spesialisasi/divisi bedah (`THT`, `UROLOGI`, `MATA`, `BEDAH UMUM`, `ORTHOPEDI`, `OBSGYN`, dll.). | idem |
| **Master** | `mst_dokter` | Daftar DPJP Bedah (PK `id` disamakan dengan `pegawai_id` dari SIMRS, `useAutoIncrement = false`). | [`DokterModel.php`](file:///f:/PROJECT/JadwalOperasi/app/Models/DokterModel.php) |
| **Master** | `mst_anastesi` | Daftar DPJP / tim anestesi (`dr. RIA Veni S., Sp.An`, `dr. TRISANTO NUGROHO, Sp.An`, `LOKAL ANESTESI`). | [`CreateOperasiTables.php`](file:///f:/PROJECT/JadwalOperasi/app/Database/Migrations/2026-11-03-133343_CreateOperasiTables.php) |
| **Autentikasi** | `users` | Akun pengguna lokal & hasil sinkronisasi akun SIMRS agar foreign key/join `created_by` tetap valid. | idem |
| **Sistem** | `migrations` | Pencatatan versi migrasi skema CodeIgniter 4. | Sistem CI4 |

### 2.2 Kebutuhan Database Kedua (`simrs` — PostgreSQL SIMRS / SIGITA SEHATI)
Berfungsi sebagai **Single Source of Truth (SSOT)** bersifat *read-only* dari sisi aplikasi IBS:

| Tabel Sumber PostgreSQL | Schema | Kebutuhan Akses & Kriteria | Digunakan Oleh |
|---|---|---|---|
| `app_user` & `app_role` | `public` | Read user aktif (`deleted_st = 0`, `active_st = 1`) + verifikasi password hash & `role_id`. | [`AppUserModel.php`](file:///f:/PROJECT/JadwalOperasi/app/Models/AppUserModel.php), [`AuthController.php`](file:///f:/PROJECT/JadwalOperasi/app/Controllers/AuthController.php) |
| `mst_pegawai` | `public` | Read dokter aktif (`TRIM(profesi_id) = '02' AND active_st = '1' AND gelar_depan = 'dr'`). | [`DokterModel.php`](file:///f:/PROJECT/JadwalOperasi/app/Models/DokterModel.php) |
| `mst_lokasi` | `public` | Read ruangan & poli aktif (`"lokasi_parent" IN ('01', '02') AND "active_st" = '1'`). | [`RuanganPerawatModel.php`](file:///f:/PROJECT/JadwalOperasi/app/Models/RuanganPerawatModel.php) |
| `mst_pasien` | `public` | Lookup cepat identitas pasien (`rm_no` / `external_id`, `pasien_nm`, `lahir_tgl`, `sex_id`, `hp_no`, `telp_no`, `penanggungjawab_telp_no`). | [`JadwalController::cariPasien()`](file:///f:/PROJECT/JadwalOperasi/app/Controllers/JadwalController.php) |

### 2.3 Kebutuhan Indeks & Performa Query
- **`jadwal_operasi`**: Memiliki indeks pada `id` (PK), `kode_booking`, `tanggal_operasi`, `id_program`, `id_ruang`, `id_pembayaran`, `id_kasus`, `id_divisi`, `id_dokter`, dan `id_anastesi`.
- **Rekomendasi Indeks Tambahan (Analis)**: Tambahkan *composite index* pada `(tanggal_operasi, no_rm)` di `jadwal_operasi` untuk mempercepat pengecekan duplikasi No RM pada tanggal yang sama (`checkDuplicateJadwal`) seiring bertambahnya volume data tahunan.

---

## 3. Relasi Database (ERD & Matriks Integritas Data)

### 3.1 Diagram Relasi Entitas (ERD Lintas Database)

```mermaid
erDiagram
    %% ===== DATABASE LOKAL (MYSQL) =====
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

    mst_programoperasi {
        int id PK
        varchar nama_program
        enum status
    }

    mst_ruanganperawat {
        int id PK
        varchar kode_lokasi
        varchar lokasi_parent
        varchar nama_ruangan
        varchar gedung_lantai
        enum status
    }

    mst_jenispasien {
        int id PK
        varchar nama_jenis
        enum status
    }

    mst_kasus {
        int id PK
        varchar nama_kasus
        enum status
    }

    mst_divisibedah {
        int id PK
        varchar nama_divisi
        enum status
    }

    mst_dokter {
        int id PK "Synced from pegawai_id"
        varchar nama_dokter
        varchar spesialisasi
        int id_divisi FK
        varchar no_hp
        enum status
    }

    mst_anastesi {
        int id PK
        varchar nama_dokter
        varchar jenis_anastesi
        enum status
    }

    users {
        int id PK
        varchar username UK
        varchar password
        varchar nama_lengkap
        enum role
        tinyint is_active
    }

    %% ===== DATABASE SIMRS (POSTGRESQL) =====
    pg_app_user {
        varchar user_id PK
        varchar user_name
        varchar role_id FK
        int active_st
    }
    pg_app_role {
        varchar role_id PK
        varchar role_nm
    }
    pg_mst_pegawai {
        int pegawai_id PK
        varchar pegawai_nm
        varchar profesi_id
        varchar gelar_depan
    }
    pg_mst_lokasi {
        varchar lokasi_id PK
        varchar lokasi_parent
        varchar lokasi_nm
    }
    pg_mst_pasien {
        varchar pasien_id PK
        varchar rm_no
        varchar pasien_nm
        date lahir_tgl
        varchar sex_id
        varchar hp_no
    }

    %% Relasi Lokal (MySQL)
    mst_programoperasi ||--o{ jadwal_operasi : "1:N (id_program)"
    mst_ruanganperawat ||--o{ jadwal_operasi : "1:N (id_ruang)"
    mst_jenispasien ||--o{ jadwal_operasi : "1:N (id_pembayaran)"
    mst_kasus ||--o{ jadwal_operasi : "1:N (id_kasus)"
    mst_divisibedah ||--o{ jadwal_operasi : "1:N (id_divisi)"
    mst_dokter ||--o{ jadwal_operasi : "1:N (id_dokter)"
    mst_anastesi ||--o{ jadwal_operasi : "1:N (id_anastesi)"
    users ||--o{ jadwal_operasi : "1:N (created_by)"
    mst_divisibedah ||--o{ mst_dokter : "1:N (id_divisi)"

    %% Relasi Integrasi / Sinkronisasi SIMRS -> Lokal
    pg_app_role ||--o{ pg_app_user : "role_id"
    pg_app_user ||..o| users : "Sync Login (username)"
    pg_mst_pegawai ||..|| mst_dokter : "Sync (pegawai_id -> id)"
    pg_mst_lokasi ||..|| mst_ruanganperawat : "Sync (lokasi_id -> kode_lokasi)"
    pg_mst_pasien ||..o{ jadwal_operasi : "Lookup Auto-Fill (rm_no -> no_rm)"
```

### 3.2 Matriks Relasi Antar Tabel

| Tabel Asal | Kolom Relasi | Tabel Tujuan | Kardinalitas | Mekanisme di Sistem |
|---|---|---|---|---|
| `jadwal_operasi` | `id_program` | `mst_programoperasi.id` | Many-to-One (`N:1`) | `LEFT JOIN` di `JadwalOperasiModel::getJadwalComplete()` |
| `jadwal_operasi` | `id_ruang` | `mst_ruanganperawat.id` | Many-to-One (`N:1`) | idem |
| `jadwal_operasi` | `id_pembayaran` | `mst_jenispasien.id` | Many-to-One (`N:1`) | idem |
| `jadwal_operasi` | `id_kasus` | `mst_kasus.id` | Many-to-One (`N:1`) | idem |
| `jadwal_operasi` | `id_divisi` | `mst_divisibedah.id` | Many-to-One (`N:1`) | idem |
| `jadwal_operasi` | `id_dokter` | `mst_dokter.id` | Many-to-One (`N:1`) | idem |
| `jadwal_operasi` | `id_anastesi` | `mst_anastesi.id` | Many-to-One (`N:1`) | idem |
| `jadwal_operasi` | `created_by` | `users.id` | Many-to-One (`N:1`) | `LEFT JOIN` + diisi otomatis dari `session('user_id')` |
| `mst_dokter` | `id_divisi` | `mst_divisibedah.id` | Many-to-One (`N:1`) | `LEFT JOIN` di `DokterModel::getDokterWithDivisi()` |
| `mst_dokter` | `id` | `simrs.mst_pegawai.pegawai_id` | 1:1 (Sync) | Sinkronisasi ID konsisten (`DokterModel::syncFromSIMRS()`) |
| `mst_ruanganperawat` | `kode_lokasi` | `simrs.mst_lokasi.lokasi_id` | 1:1 (Sync) | Sinkronisasi kode lokasi (`RuanganPerawatModel::syncFromSIMRS()`) |
| `users` | `username` | `simrs.app_user.user_name` | 1:1 (Cache Sync) | Sinkronisasi saat login (`AuthController::login()`) |

---

## 4. Deskripsi Modul & Relasi Antar Modul

### 4.1 Peta Ketergantungan Antar Modul

```mermaid
flowchart TB
    subgraph Security["Layer Keamanan & Akses"]
        M1["Modul 1: Autentikasi & Sesi<br/>(AuthController, AppUserModel, UserModel)"]
        M2["Modul 2: Otorisasi & Guard Rute<br/>(AuthFilter, AdminFilter)"]
    end

    subgraph Master["Layer Data Induk (Admin Only)"]
        M6["Modul 6: Master Data Lokal<br/>(Program, JenisPasien, Kasus, Divisi, Anastesi, Users)"]
        M7["Modul 7: Master Sinkronisasi SIMRS<br/>(MasterDokter, MasterRuangan)"]
    end

    subgraph Core["Layer Pelayanan Inti"]
        M3["Modul 3: Dashboard Analitik<br/>(DashboardController)"]
        M4["Modul 4: Pemesanan & Jadwal Operasi<br/>(JadwalController, JadwalOperasiModel)"]
        M5["Modul 5: Pelaporan & Ekspor<br/>(LaporanController)"]
    end

    subgraph External["Sistem Eksternal"]
        SIMRS[("PostgreSQL SIMRS<br/>app_user, mst_pasien, mst_pegawai, mst_lokasi")]
        GAS["Google Apps Script API<br/>(Google Spreadsheet IBS)"]
    end

    M1 <-->|"Validasi User"| SIMRS
    M1 -->|"Set Session & Role"| M2
    M2 -->|"Izinkan Pelayanan"| M3 & M4 & M5
    M2 -->|"Khusus role_id 000000000000"| M6 & M7

    M7 <-->|"Sync Dokter & Ruangan"| SIMRS
    M6 & M7 -->|"Supply Dropdown & Join Label"| M4
    M4 <-->|"Lookup No RM (mst_pasien)"| SIMRS
    M4 -->|"Kirim Payload Deskripsi"| GAS
    M4 -->|"Supply Data Transaksi"| M3 & M5
    M6 & M7 -->|"Supply Filter Laporan"| M5
```

### 4.2 Spesifikasi Detail Setiap Modul

#### Modul 1: Autentikasi & Manajemen Sesi
- **Komponen**: [`AuthController.php`](file:///f:/PROJECT/JadwalOperasi/app/Controllers/AuthController.php), [`AppUserModel.php`](file:///f:/PROJECT/JadwalOperasi/app/Models/AppUserModel.php), [`UserModel.php`](file:///f:/PROJECT/JadwalOperasi/app/Models/UserModel.php), [`login.php`](file:///f:/PROJECT/JadwalOperasi/app/Views/auth/login.php), [`Session.php`](file:///f:/PROJECT/JadwalOperasi/app/Config/Session.php).
- **Deskripsi**: Menangani proses login dual-source. Prioritas pertama melakukan autentikasi ke `app_user` + `app_role` PostgreSQL SIMRS. Jika valid, data disinkronkan ke tabel lokal `users` dan session dibuat dengan `expiration = 1800` detik (30 menit). Jika gagal menemukan di SIMRS atau koneksi terputus, sistem fallback ke `users` MySQL.
- **Relasi Modul**: Menyuplai variabel session (`user_id`, `role`, `role_id`, `auth_source`, `role_nm`) ke **Modul 2 (Filter)**, **Modul 4 (`created_by`)**, dan tampilan sidebar di [`main.php`](file:///f:/PROJECT/JadwalOperasi/app/Views/layout/main.php).

#### Modul 2: Otorisasi & Route Guard (RBAC)
- **Komponen**: [`AuthFilter.php`](file:///f:/PROJECT/JadwalOperasi/app/Filters/AuthFilter.php), [`AdminFilter.php`](file:///f:/PROJECT/JadwalOperasi/app/Filters/AdminFilter.php), [`Filters.php`](file:///f:/PROJECT/JadwalOperasi/app/Config/Filters.php), [`Routes.php`](file:///f:/PROJECT/JadwalOperasi/app/Config/Routes.php).
- **Deskripsi**: Melindungi rute aplikasi. `AuthFilter` menjaga seluruh menu pelayanan; `AdminFilter` menjaga grup `/master/*` agar hanya dapat diakses oleh akun SIMRS dengan `role_id === '000000000000'` atau akun lokal ber-role `admin`.
- **Relasi Modul**: Mengawal akses menuju **Modul 3, 4, 5, 6, dan 7**.

#### Modul 3: Dashboard Analitik
- **Komponen**: [`DashboardController.php`](file:///f:/PROJECT/JadwalOperasi/app/Controllers/DashboardController.php), [`JadwalOperasiModel::getDashboardStats()`](file:///f:/PROJECT/JadwalOperasi/app/Models/JadwalOperasiModel.php), [`dashboard/index.php`](file:///f:/PROJECT/JadwalOperasi/app/Views/dashboard/index.php).
- **Deskripsi**: Menyajikan 4 kartu metrik utama (Total Pemesanan, Operasi Hari Ini, Terjadwal, Dibatalkan) serta 2 grafik interaktif Chart.js (Proporsi Kasus Bedah dan Operasi berdasarkan Divisi Bedah). *Catatan terkini*: Tabel *Jadwal Operasi Terkini* dinonaktifkan dari tampilan dashboard agar fokus pada metrik & grafik.
- **Relasi Modul**: Mengkonsumsi agregasi data dari **Modul 4 (`jadwal_operasi`)** dan referensi nama dari **Modul 6 (`mst_kasus`, `mst_divisibedah`)**.

#### Modul 4: Pemesanan & Jadwal Operasi (Core Module)
- **Komponen**: [`JadwalController.php`](file:///f:/PROJECT/JadwalOperasi/app/Controllers/JadwalController.php), [`JadwalOperasiModel.php`](file:///f:/PROJECT/JadwalOperasi/app/Models/JadwalOperasiModel.php), Views: [`index.php`](file:///f:/PROJECT/JadwalOperasi/app/Views/jadwal/index.php), [`create.php`](file:///f:/PROJECT/JadwalOperasi/app/Views/jadwal/create.php), [`edit.php`](file:///f:/PROJECT/JadwalOperasi/app/Views/jadwal/edit.php), [`print_single.php`](file:///f:/PROJECT/JadwalOperasi/app/Views/jadwal/print_single.php), [`export_excel.php`](file:///f:/PROJECT/JadwalOperasi/app/Views/jadwal/export_excel.php).
- **Sub-Fitur & Relasi**:
  1. **Filter Jadwal Harian Dinamis**: Default menampilkan tanggal hari ini (`date('Y-m-d')`) dengan tombol stepper **Mundur (`<`)**, **Maju (`>`)**, pintasan **Hari Ini**, datepicker auto-submit, dan tombol **Semua** (`?tanggal=all`).
  2. **Auto-Fill SIMRS (`cariPasien`)**: Menarik data dari `public.mst_pasien` PostgreSQL saat No RM di-`Enter` atau diklik tombol cari (mendukung padded 8 digit & unpadded). Mengisi otomatis `nama_pasien` (`readonly`), `umur` (`readonly`), `jenis_kelamin`, dan `no_wa`.
  3. **Anti-Duplikasi No RM (`cekDuplikat` & `checkDuplicateJadwal`)**: Memvalidasi secara real-time di frontend (SweetAlert2 + banner merah + disable submit) dan backend (`HTTP 422`) agar No RM yang sama tidak dapat diinputkan ulang pada tanggal operasi yang sama.
  4. **Sinkronisasi Google Spreadsheet (`syncSpreadsheet` / `sendToGoogleSpreadsheet`)**: Menyertakan modal **Real-Time Progress Bar** saat menyimpan. Mengonversi seluruh kode ID master ke deskripsi teks lengkap (`resolveMasterDescriptions`) sebelum dikirim ke Google Apps Script, dengan fallback `fetch(..., { mode: 'no-cors' })`.
  5. **Siklus Status & Dokumen**: Mendukung perubahan status (`TERJADWAL`, `SELESAI`, `BATAL`), pencatatan alasan & waktu pembatalan, cetak bukti single, export Excel, dan hapus record (khusus Admin).
- **Relasi Modul**: Bergantung pada seluruh tabel di **Modul 6 & Modul 7** untuk dropdown & join teks, **Modul 1** untuk `created_by`, serta menyuplai data ke **Modul 3 & Modul 5**.

#### Modul 5: Pelaporan & Rekapitulasi Analitik
- **Komponen**: [`LaporanController.php`](file:///f:/PROJECT/JadwalOperasi/app/Controllers/LaporanController.php), Views: [`laporan/index.php`](file:///f:/PROJECT/JadwalOperasi/app/Views/laporan/index.php), [`laporan/cetak.php`](file:///f:/PROJECT/JadwalOperasi/app/Views/laporan/cetak.php).
- **Deskripsi**: Menyediakan laporan periode rentang tanggal (`start_date` s/d `end_date`) dengan multi-filter (`id_kasus`, `id_divisi`, `id_dokter`, `id_ruang`, `status`), kartu ringkasan status, rekapitulasi agregat kasus & divisi, cetak laporan resmi ber-kop rumah sakit, dan export Excel.
- **Relasi Modul**: Mengambil data terjoin dari **Modul 4** serta daftar parameter filter dari **Modul 6 & Modul 7**.

#### Modul 6: Manajemen Data Master Lokal (Admin Only)
- **Komponen**: `MasterProgramController`, `MasterJenisPasienController`, `MasterKasusController`, `MasterDivisiController`, `MasterAnastesiController`, `MasterUserController` beserta model & view di `app/Views/master/*`.
- **Deskripsi**: Pengelolaan CRUD standar untuk referensi program operasi, cara bayar, klasifikasi kasus, divisi bedah, DPJP anestesi, dan user lokal.
- **Relasi Modul**: Menyuplai referensi ke **Modul 3, 4, dan 5**.

#### Modul 7: Master Sinkronisasi SIMRS (Admin Only)
- **Komponen**: [`MasterDokterController.php`](file:///f:/PROJECT/JadwalOperasi/app/Controllers/MasterDokterController.php) ([`DokterModel.php`](file:///f:/PROJECT/JadwalOperasi/app/Models/DokterModel.php)), [`MasterRuanganController.php`](file:///f:/PROJECT/JadwalOperasi/app/Controllers/MasterRuanganController.php) ([`RuanganPerawatModel.php`](file:///f:/PROJECT/JadwalOperasi/app/Models/RuanganPerawatModel.php)).
- **Deskripsi**: Menampilkan data dokter (`mst_pegawai`) dan ruangan/poliklinik (`mst_lokasi`) langsung dari PostgreSQL SIMRS serta menyinkronkannya ke `mst_dokter` dan `mst_ruanganperawat` di MySQL (baik otomatis saat halaman dibuka, saat tabel lokal kosong di form pelayanan, maupun via tombol sinkronisasi manual `/sync`).
- **Relasi Modul**: Menjaga agar dropdown DPJP Bedah dan Ruang Perawat pada **Modul 4 & 5** selalu mutakhir mengikuti master SIMRS.

---

## 5. Alur Proses Bisnis Utama (End-to-End Flow)

```mermaid
sequenceDiagram
    autonumber
    actor User as Perawat / Admin
    participant UI as Form Pendaftaran (create.php)
    participant App as JadwalController (CI4)
    participant PG as PostgreSQL SIMRS
    participant MySQL as MySQL (db_jadwal_operasi)
    participant GAS as Google Spreadsheet API

    User->>UI: Pilih Tanggal Operasi & Input No RM + Enter
    UI->>App: GET /jadwal/cari-pasien?no_rm=...
    App->>PG: Query mst_pasien (padded/unpadded)
    PG-->>App: Data Pasien (Nama, Tgl Lahir, Sex, HP)
    App-->>UI: JSON Pasien (Umur dihitung otomatis)
    UI->>UI: Auto-fill Nama (readonly), Umur (readonly), JK, No WA

    UI->>App: GET /jadwal/cek-duplikat (no_rm, tanggal_operasi)
    App->>MySQL: Cek jadwal_operasi pada tanggal sama
    alt Duplikat Ditemukan
        MySQL-->>App: Record existing
        App-->>UI: JSON duplicate: true
        UI-->>User: Popup SweetAlert Warning + Blokir Tombol Simpan
    else Tersedia
        MySQL-->>App: Null
        App-->>UI: JSON duplicate: false
        User->>UI: Lengkapi Diagnosa, Tindakan, Tim Bedah & Klik Simpan
        UI->>UI: Tampilkan Modal Progress Bar (10% -> 35%)
        UI->>App: POST /jadwal/store
        App->>MySQL: Validasi ulang duplikat & INSERT jadwal_operasi
        App->>App: Konversi ID Master ke Deskripsi Teks
        App-->>UI: JSON Success + kode_booking + spreadsheetPayload (70%)
        UI->>App: POST /jadwal/sync-spreadsheet
        App->>GAS: cURL POST JSON Payload
        GAS-->>App: HTTP 200 OK
        App-->>UI: JSON Success (100%) -> Redirect ke /jadwal
    end
```

---

## 6. Analisis Project Analyst: Temuan, Celah (Gap), & Mitigasi Risiko

Sebagai analis sistem berdasarkan audit langsung terhadap kode sumber dan skema database saat ini, berikut adalah temuan kritis beserta strategi mitigasinya:

### 6.1 Temuan Teknis & Kesenjangan (*Gap Analysis*)

| No | Area | Kondisi Saat Ini (*As-Is*) | Dampak / Risiko | Rekomendasi Solusi (*To-Be*) |
|---|---|---|---|---|
| **1** | **Konsistensi Migrasi `mst_ruanganperawat`** | `RuanganPerawatModel` menulis kolom `kode_lokasi` dan `lokasi_parent`, namun migrasi `2026-11-03-133343_CreateOperasiTables.php` & `db_jadwal_operasi.sql` belum memiliki definisi kedua kolom tersebut. | Deploy di server/database baru lewat `php spark migrate` berisiko gagal saat `syncFromSIMRS()` dijalankan kecuali kolom ditambahkan manual. | Buat file migrasi baru untuk `ALTER TABLE mst_ruanganperawat ADD kode_lokasi, ADD lokasi_parent` beserta indeksnya. |
| **2** | **Sinkronisasi Update/Batal ke Spreadsheet** | Pengiriman ke Google Spreadsheet hanya terjadi saat input baru (`store` / `syncSpreadsheet`). Saat `update()`, `cancel()`, atau `updateStatus()`, hanya MySQL yang berubah. | Data status operasi (misal `BATAL` atau perubahan dokter/tanggal) di Google Spreadsheet menjadi tidak sinkron dengan aplikasi web. | Tambahkan aksi `update` / `upsert` by `id`/`kode_booking` pada Google Apps Script dan panggil webhook saat `update()`, `cancel()`, serta `updateStatus()`. |
| **3** | **Konfigurasi URL Webhook & SSL cURL** | URL Google Apps Script masih tertulis di `JadwalController.php` & `create.php`, serta cURL menonaktifkan verifikasi SSL (`CURLOPT_SSL_VERIFYPEER => false`). | Menyulitkan pergantian URL antar environment (dev/prod) dan menurunkan keamanan transport di produksi. | Pindahkan URL webhook ke `.env` (`app.gasWebhookUrl`) dan aktifkan `CURLOPT_SSL_VERIFYPEER => true` pada server produksi dengan CA bundle valid. |
| **4** | **Integritas Referensial & Hapus Master** | Relasi antar tabel di MySQL baru memakai `INDEX` tanpa constraint `FOREIGN KEY`, dan controller master melakukan `delete($id)` langsung. | Jika admin menghapus data master yang pernah dipakai di `jadwal_operasi`, kolom hasil `LEFT JOIN` akan menjadi kosong/`NULL`. | Tambahkan pengecekan pemakaian data di `jadwal_operasi` sebelum `delete()` (atau aktifkan `useSoftDeletes = true` pada tabel master). |
| **5** | **Kontrol Input `jenis_kelamin` Saat Auto-Fill** | Pada `create.php`, `nama_pasien` dan `umur` sudah `readonly`, sedangkan `jenis_kelamin` masih berupa `<select>` aktif (karena tag `<select>` HTML tidak mendukung atribut `readonly`). | User masih dapat mengubah dropdown jenis kelamin secara manual setelah auto-fill SIMRS. | Jika ingin dikunci penuh mengikuti SIMRS, gunakan hidden input `jenis_kelamin` + `<select disabled>` atau sinkronkan value saat submit. |
| **6** | **Audit Trail Perubahan Jadwal** | Saat ini tabel `jadwal_operasi` mencatat `created_by`, tetapi belum mencatat siapa yang mengedit (`updated_by`), mengubah status, atau membatalkan (`cancelled_by`). | Sulit melacak akuntabilitas petugas bila terjadi perubahan jadwal atau pembatalan oleh banyak operator. | Tambahkan kolom `updated_by` dan `cancelled_by` pada `jadwal_operasi` melalui migrasi lanjutan. |
| **7** | **Performa Sinkronisasi & Fallback Offline** | `MasterDokterController::index()` dan `MasterRuanganController::index()` otomatis memanggil `syncFromSIMRS()` setiap halaman dibuka dengan pola query satu per satu dalam loop. | Jika koneksi ke PostgreSQL SIMRS lambat atau terputus, loading halaman master ikut melambat hingga timeout. | Pertimbangkan timeout koneksi singkat, caching atau sinkronisasi terjadwal / manual via tombol `Sinkronkan Data SIMRS`, serta batch upsert. |

---

## 7. Roadmap Implementasi & Rekomendasi Pengembangan Lanjutan

### Fase 1: Fondasi Operasional & Integrasi Inti *(Status: Selesai / Terimplementasi)*
- [x] Setup framework CodeIgniter 4.7.6, template SB Admin 2, serta migrasi 9 tabel dasar MySQL.
- [x] Konfigurasi dual-database aman melalui `.env` (`default` MySQL + `simrs` PostgreSQL).
- [x] Autentikasi dual-source (`app_user` SIMRS + fallback `users` lokal), session timeout 30 menit, dan pembatasan RBAC menu master khusus `role_id = 000000000000`.
- [x] Sinkronisasi Master Dokter (`mst_pegawai`) & Master Ruangan (`mst_lokasi`) dari SIMRS.
- [x] Pendaftaran Operasi dengan Auto-Fill `mst_pasien`, validasi anti-duplikasi No RM per tanggal, kode booking otomatis, Real-Time Progress Bar, dan sinkronisasi Google Spreadsheet.
- [x] Daftar Jadwal Operasi dengan default filter tanggal hari ini + navigasi cepat Mundur (`<`), Maju (`>`), `Hari Ini`, dan `Semua`.
- [x] Modul Laporan & Analitik, cetak surat single & rekap resmi, serta Export Excel.

### Fase 2: Penguatan Stabilitas, Keamanan, & Konsistensi Data *(Rekomendasi Prioritas Tinggi)*
1. **Migrasi Skema Lengkap**: Menambahkan migrasi untuk kolom `kode_lokasi` & `lokasi_parent` pada `mst_ruanganperawat`, composite index `(tanggal_operasi, no_rm)`, serta kolom audit `updated_by` dan `cancelled_by` pada `jadwal_operasi`.
2. **Sinkronisasi Status Dua Arah ke Spreadsheet**: Memperbarui Google Apps Script agar mendukung `update/cancel` baris berdasarkan `id` atau `kode_booking`, dan memindahkan URL webhook ke `.env`.
3. **Proteksi Penghapusan Data Master**: Menambahkan validasi relasi atau *soft deletes* pada seluruh tabel master agar data historis operasi tidak rusak.
4. **Penonaktifan/Penggantian Kredensial Demo Bawaan**: Memastikan user demo dari `OperasiSeeder` tidak aktif di lingkungan produksi.

### Fase 3: Ekspansi Layanan IBS *(Rekomendasi Nilai Tambah)*
1. **Manajemen Ruang / Kamar Operasi (OK 1 – OK N) & Deteksi Bentrok Jam**: Menambahkan alokasi kamar operasi dan validasi bentrok jadwal dokter operator maupun kamar pada tanggal dan jam yang sama.
2. **Notifikasi WhatsApp Otomatis**: Memanfaatkan kolom `no_wa` pasien dan `no_hp` dokter yang sudah tersedia untuk mengirim pengingat H-1 atau notifikasi pembatalan melalui WhatsApp Gateway rumah sakit.
3. **Display TV Monitoring Kamar Bedah**: Halaman publik/layar TV di ruang tunggu keluarga & koridor IBS yang menampilkan status real-time pasien (`TERJADWAL` / `SEDANG OPERASI` / `SELESAI`) dengan penyamaran nama sesuai standar privasi medis.
