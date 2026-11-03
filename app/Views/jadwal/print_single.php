<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Surat Pemesanan Jadwal Operasi - <?= esc($jadwal['nama_pasien']) ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            color: #333;
            font-size: 13px;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .header h2 { margin: 0; font-size: 18px; }
        .header h3 { margin: 4px 0; font-size: 14px; font-weight: normal; }
        .header p { margin: 2px 0; font-size: 11px; color: #666; }
        .title {
            text-align: center;
            margin-bottom: 20px;
            text-decoration: underline;
            font-size: 15px;
            font-weight: bold;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        table.info td {
            padding: 6px 4px;
            vertical-align: top;
        }
        .label {
            width: 25%;
            font-weight: bold;
        }
        .colon {
            width: 2%;
        }
        .value {
            width: 73%;
        }
        .signatures {
            margin-top: 40px;
            width: 100%;
        }
        .signatures td {
            text-align: center;
            width: 33%;
            padding-top: 10px;
        }
        .signature-space {
            height: 65px;
        }
        @media print {
            .no-print { display: none; }
        }
        .btn-print {
            background-color: #0f766e;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 4px;
            cursor: pointer;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

<div class="no-print" style="text-align: right;">
    <button class="btn-print" onclick="window.print()">Cetak / Print Dokumen</button>
</div>

<div class="header">
    <h2>RUMAH SAKIT UMUM DAERAH</h2>
    <h3>INSTALASI BEDAH SENTRAL (IBS)</h3>
    <p>Jl. Kesehatan No. 123 | Telp. (021) 1234567 | Email: bedahsentral@rsud.local</p>
</div>

<div class="title">LEMBAR PEMESANAN JADWAL OPERASI</div>

<table class="info">
    <tr>
        <td class="label">Kode Booking</td>
        <td class="colon">:</td>
        <td class="value"><strong><?= esc($jadwal['kode_booking']) ?></strong></td>
    </tr>
    <tr>
        <td class="label">Waktu Pemesanan</td>
        <td class="colon">:</td>
        <td class="value"><?= date('d F Y, H:i:s', strtotime($jadwal['jam_pemesanan'])) ?> WIB</td>
    </tr>
    <tr>
        <td class="label">Program Operasi</td>
        <td class="colon">:</td>
        <td class="value"><strong><?= esc($jadwal['nama_program']) ?></strong></td>
    </tr>
    <tr>
        <td class="label">Tanggal Rencana Operasi</td>
        <td class="colon">:</td>
        <td class="value"><strong><?= date('d F Y', strtotime($jadwal['tanggal_operasi'])) ?></strong> (Jam: <?= $jadwal['jam_operasi'] ?: '08:00 WIB' ?>)</td>
    </tr>
    <tr>
        <td class="label">Nama Pasien</td>
        <td class="colon">:</td>
        <td class="value"><strong><?= esc($jadwal['nama_pasien']) ?></strong></td>
    </tr>
    <tr>
        <td class="label">Nomor Rekam Medis (RM)</td>
        <td class="colon">:</td>
        <td class="value"><strong><?= esc($jadwal['no_rm']) ?></strong></td>
    </tr>
    <tr>
        <td class="label">Umur / Jenis Kelamin</td>
        <td class="colon">:</td>
        <td class="value"><?= esc($jadwal['umur']) ?> / <?= esc($jadwal['jenis_kelamin']) ?></td>
    </tr>
    <tr>
        <td class="label">Ruangan Perawat Asal</td>
        <td class="colon">:</td>
        <td class="value"><?= esc($jadwal['nama_ruangan']) ?></td>
    </tr>
    <tr>
        <td class="label">Cara Pembayaran</td>
        <td class="colon">:</td>
        <td class="value"><?= esc($jadwal['cara_bayar']) ?></td>
    </tr>
    <tr>
        <td class="label">Diagnosa Pre Operasi</td>
        <td class="colon">:</td>
        <td class="value"><?= nl2br(esc($jadwal['diagnosa'])) ?></td>
    </tr>
    <tr>
        <td class="label">Rencana Tindakan Operasi</td>
        <td class="colon">:</td>
        <td class="value"><strong><?= nl2br(esc($jadwal['tindakan'])) ?></strong></td>
    </tr>
    <tr>
        <td class="label">Kasus Bedah</td>
        <td class="colon">:</td>
        <td class="value"><?= esc($jadwal['nama_kasus']) ?></td>
    </tr>
    <tr>
        <td class="label">Divisi Bedah</td>
        <td class="colon">:</td>
        <td class="value"><?= esc($jadwal['nama_divisi']) ?></td>
    </tr>
    <tr>
        <td class="label">DPJP Bedah (Operator)</td>
        <td class="colon">:</td>
        <td class="value"><strong><?= esc($jadwal['nama_dokter_bedah']) ?></strong></td>
    </tr>
    <tr>
        <td class="label">DPJP Anastesi</td>
        <td class="colon">:</td>
        <td class="value"><?= esc($jadwal['nama_dokter_anastesi']) ?></td>
    </tr>
    <tr>
        <td class="label">Nomor Kontak / WA Pasien</td>
        <td class="colon">:</td>
        <td class="value"><?= esc($jadwal['no_wa'] ?: '-') ?></td>
    </tr>
    <tr>
        <td class="label">Status Saat Ini</td>
        <td class="colon">:</td>
        <td class="value"><strong><?= esc($jadwal['status']) ?></strong></td>
    </tr>
</table>

<table class="signatures">
    <tr>
        <td>
            Petugas Pengirim (Ruangan)<br>
            <div class="signature-space"></div>
            (..................................................)
        </td>
        <td>
            Dokter Operator (DPJP)<br>
            <div class="signature-space"></div>
            ( <strong><?= esc($jadwal['nama_dokter_bedah']) ?></strong> )
        </td>
        <td>
            Petugas Kamar Operasi (IBS)<br>
            <div class="signature-space"></div>
            ( <strong><?= esc($jadwal['pembuat'] ?? session()->get('nama_lengkap')) ?></strong> )
        </td>
    </tr>
</table>

</body>
</html>

