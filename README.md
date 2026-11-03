# Aplikasi Pemesanan Jadwal Operasi - Instalasi Bedah Sentral (IBS)

Aplikasi berbasis web menggunakan framework **CodeIgniter 4**, database **MySQL**, dan template responsif **SB Admin 2** untuk manajemen registrasi dan pemesanan jadwal operasi di rumah sakit.

Tampilan tabel utama jadwal operasi dibuat persis sesuai dengan format registrasi pemesanan kamar operasi pada lampiran pengguna (kolom 1 s/d 16/17).

---

## 📋 Spesifikasi Sistem
- **Framework:** CodeIgniter 4 (v4.7.6)
- **Database:** MySQL / MariaDB (Database: `db_jadwal_operasi`)
- **Template Dashboard:** SB Admin 2 (Bootstrap 4, FontAwesome 5, DataTables, Select2, SweetAlert2, Chart.js)
- **Role & Hak Akses:**
  - **Admin:** Akses penuh CRUD Data Master, kelola pemesanan operasi, konfirmasi pembatalan, manajemen akun user, dan laporan.
  - **User (Perawat / Petugas OK):** Mengisi formulir pemesanan jadwal operasi, melihat daftar jadwal, filter, cetak bukti pemesanan, dan laporan.

---

## 🗄️ Struktur Database

### 1. Data Master
1. **`mst_programoperasi`**: Klasifikasi program operasi (Contoh: `ELEKTIF`, `EMERGENCY / CITO`, `ONE DAY CARE (ODC)`).
2. **`mst_ruanganperawat`**: Ruangan perawat asal pasien (Contoh: `Cendana 1`, `Cendana 2`, `Mawar`, `Dahlia`, `Rosela`, `Lavender Bawah`, `ODC`, dll.).
3. **`mst_jenispasien`**: Cara pembayaran pasien (Contoh: `BPJS`, `UMUM`, `ASURANSI SWASTA`, `JAMPERSAL`).
4. **`mst_kasus`**: Klasifikasi kasus bedah (Contoh: `NON INFEKSIUS`, `INFEKSIUS`, `TBC`, `HEPATITIS / HIV`).
5. **`mst_divisibedah`**: Spesialisasi divisi bedah (Contoh: `UROLOGI`, `BEDAH UMUM`, `BEDAH ANAK`, `OBSGYN`, `ORTHOPEDI`, `THT`, `MATA`, `BEDAH MULUT`, `DIGESTIF`, dll.).
6. **`mst_dokter`**: Dokter operator bedah / DPJP Bedah (Contoh: `dr. FAHMI NOVIEL, Sp.THT, M.Kes`, `dr. Moch. Fairuz Zahran, Sp.U`, dll.).
7. **`mst_anastesi`**: Dokter / tim anestesi / DPJP Anestesi (Contoh: `dr. RIA Veni S., Sp.An`, `dr. TRISANTO NUGROHO`, `LOKAL ANESTESI`, dll.).
8. **`users`**: Akun pengguna sistem dengan role `admin` dan `user`.

### 2. Tabel Transaksi
- **`jadwal_operasi`**: Tabel pemesanan jadwal operasi dengan kolom yang identik dengan file spreadsheet lampiran:
  1. `1. PROGRAM OPERASI` (Waktu/Jam Pemesanan + Program Operasi)
  2. `2. TANGGAL OPERASI`
  3. `3. NAMA PASIEN`
  4. `4. NO. RM` (Nomor Rekam Medis)
  5. `5. UMUR`
  6. `6. JENIS KELAMIN`
  7. `7. RUANG PERAWAT`
  8. `8. PEMBAYARAN`
  9. `9. DIAGNOSA PRE OPERASI`
  10. `10. TINDAKAN OPERASI`
  11. `11. KASUS INFEKSIUS`
  12. `12. DIVISI BEDAH`
  13. `13. DPJP BEDAH`
  14. `14. DPJP ANESTESI`
  15. `15. NOMOR WA / HP`
  16. `16. KONFIRMASI PEMBATALAN` (Status Operasi & Alasan Pembatalan)
  17. `AKSI` (Detail, Edit, Konfirmasi Pembatalan, Update Status, Cetak Slip, Hapus)

---

## 🔑 Akun Login Bawaan (Default Credentials)

| Role | Username | Password | Deskripsi Akses |
|---|---|---|---|
| **Admin** | `admin` | `admin123` | Akses penuh: CRUD Master Data, Kelola Jadwal, User Management, Laporan |
| **User (Perawat)** | `perawat` | `user123` | Mengisi form pemesanan jadwal, melihat jadwal, cetak tiket operasi, laporan |
| **User (Petugas OK)** | `user` | `user123` | Mengisi pemesanan jadwal operasi, memantau jadwal kamar bedah |

*(Tersedia tombol satu-klik **Demo Login Cepat** pada halaman login).*

---

## 🚀 Cara Menjalankan Aplikasi

1. **Pastikan MySQL berjalan** di komputer Anda (misalnya melalui XAMPP Control Panel atau service MySQL).
2. Konfigurasi database sudah diset pada file `.env`:
   ```env
   database.default.hostname = 127.0.0.1
   database.default.database = db_jadwal_operasi
   database.default.username = root
   database.default.password = ''
   ```
3. Jika database baru dibuat, jalankan migrasi dan seeder data awal:
   ```bash
   php spark migrate
   php spark db:seed OperasiSeeder
   ```
4. Jalankan server lokal CodeIgniter 4:
   ```bash
   php spark serve
   ```
5. Buka web browser di alamat:
   **`http://localhost:8080/`** atau **`http://localhost:8080/login`**

---

## ✨ Fitur Utama
1. **Autentikasi & RBAC (Role-Based Access Control):**
   - Admin dapat mengakses menu **Data Master** (`mst_programoperasi`, `mst_ruanganperawat`, `mst_jenispasien`, `mst_kasus`, `mst_divisibedah`, `mst_dokter`, `mst_anastesi`, `users`).
   - User hanya memiliki hak untuk mengisi formulir pemesanan dan melihat jadwal.
2. **Tampilan Jadwal Operasi Sesuai Lampiran:**
   - Format tabel registrasi IBS dengan warna header hijau lembut khas spreadsheet lampiran (`#c9e8dc`).
   - Filter pencarian cepat berdasarkan tanggal operasi, kasus, divisi bedah, dokter, dan status.
3. **Formulir Pemesanan Jadwal Operasi:**
   - Dropdown otomatis terhubung ke seluruh tabel data master.
   - Generate kode booking unik secara otomatis (`OP-YYYYMMDD-XXXX`).
   - Pencatatan otomatis waktu pemesanan pasien.
4. **Konfirmasi Pembatalan & Pembaruan Status:**
   - Fitur pembatalan jadwal operasi dengan input alasan/keterangan pembatalan.
   - Update status operasi: `TERJADWAL`, `SELESAI`, `BATAL`.
5. **Cetak Surat Pemesanan Single:**
   - Lembar bukti pemesanan operasi resmi per pasien yang siap dicetak untuk rekam medis.
6. **Laporan & Analitik Komprehensif:**
   - Filter laporan harian, rentang tanggal, kasus bedah, dan divisi bedah.
   - Grafik interaktif kasus bedah (Infeksius vs Non-Infeksius) dan distribusi divisi bedah.
   - Cetak laporan resmi ber-kop rumah sakit lengkap dengan kolom tanda tangan pimpinan IBS.
   - Ekspor data jadwal ke format file Microsoft Excel (`.xls`).
