<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Jadwal Operasi - IBS</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            color: #111;
            font-size: 11px;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #000;
            padding-bottom: 8px;
            margin-bottom: 15px;
        }
        .header h2 { margin: 0; font-size: 16px; }
        .header h3 { margin: 3px 0; font-size: 13px; font-weight: normal; }
        .header p { margin: 2px 0; font-size: 10px; color: #555; }
        .title {
            text-align: center;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 4px;
            text-transform: uppercase;
        }
        .meta {
            text-align: center;
            font-size: 11px;
            margin-bottom: 15px;
            color: #333;
        }
        table.data {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        table.data th {
            background-color: #c9e8dc;
            color: #144e39;
            border: 1px solid #777;
            padding: 5px 4px;
            font-size: 9px;
            text-align: center;
            text-transform: uppercase;
        }
        table.data td {
            border: 1px solid #777;
            padding: 4px;
            font-size: 9px;
            vertical-align: top;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .font-weight-bold { font-weight: bold; }
        .signatures {
            margin-top: 30px;
            width: 100%;
            page-break-inside: avoid;
        }
        .signatures td {
            text-align: center;
            width: 50%;
            font-size: 11px;
        }
        .space { height: 60px; }
        @media print {
            .no-print { display: none; }
            @page {
                size: landscape;
                margin: 1cm;
            }
        }
        .btn-print {
            background-color: #0f766e;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>

<div class="no-print" style="text-align: right;">
    <button class="btn-print" onclick="window.print()">
        &#128424; Cetak Laporan (Landscape)
    </button>
</div>

<div class="header">
    <h2>RUMAH SAKIT UMUM DAERAH</h2>
    <h3>INSTALASI BEDAH SENTRAL (IBS)</h3>
    <p>Gedung Kamar Bedah Sentral | Telepon: (021) 1234567 | Fax: (021) 1234568</p>
</div>

<div class="title">LAPORAN JADWAL OPERASI & REKAPITULASI TINDAKAN</div>
<div class="meta">
    Periode: <strong><?= date('d/m/Y', strtotime($startDate)) ?> s/d <?= date('d/m/Y', strtotime($endDate)) ?></strong> | 
    Kasus: <strong><?= esc($kasusLabel) ?></strong> | 
    Divisi: <strong><?= esc($divisiLabel) ?></strong>
</div>

<table class="data">
    <thead>
        <tr>
            <th width="3%">NO</th>
            <th>WAKTU PEMESANAN / PROGRAM</th>
            <th>TGL OPERASI</th>
            <th>NAMA PASIEN</th>
            <th>NO. RM</th>
            <th>UMUR</th>
            <th>JK</th>
            <th>RUANGAN</th>
            <th>BAYAR</th>
            <th>DIAGNOSA PRE OPERASI</th>
            <th>TINDAKAN OPERASI</th>
            <th>KASUS</th>
            <th>DIVISI</th>
            <th>DPJP BEDAH</th>
            <th>DPJP ANESTESI</th>
            <th>STATUS</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($laporanList)): ?>
        <tr>
            <td colspan="16" class="text-center" style="padding: 20px;">Tidak ada jadwal operasi pada filter yang dipilih.</td>
        </tr>
        <?php else: ?>
            <?php $no = 1; foreach ($laporanList as $row): ?>
            <tr>
                <td class="text-center"><?= $no++ ?></td>
                <td>
                    <?= date('n/j/Y H:i:s', strtotime($row['jam_pemesanan'])) ?><br>
                    <strong><?= esc($row['nama_program']) ?></strong>
                </td>
                <td class="text-center font-weight-bold"><?= date('d/m/Y', strtotime($row['tanggal_operasi'])) ?></td>
                <td><strong><?= esc($row['nama_pasien']) ?></strong></td>
                <td class="text-center"><?= esc($row['no_rm']) ?></td>
                <td class="text-center"><?= esc($row['umur']) ?></td>
                <td class="text-center"><?= esc($row['jenis_kelamin']) ?></td>
                <td><?= esc($row['nama_ruangan']) ?></td>
                <td class="text-center"><?= esc($row['cara_bayar']) ?></td>
                <td><?= esc($row['diagnosa']) ?></td>
                <td><?= esc($row['tindakan']) ?></td>
                <td class="text-center"><?= esc($row['nama_kasus']) ?></td>
                <td class="text-center"><?= esc($row['nama_divisi']) ?></td>
                <td><?= esc($row['nama_dokter_bedah']) ?></td>
                <td><?= esc($row['nama_dokter_anastesi']) ?></td>
                <td class="text-center font-weight-bold">
                    <?= ($row['status'] === 'BATAL') ? ('BATAL (' . esc($row['keterangan_pembatalan']) . ')') : esc($row['status']) ?>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

<table class="signatures">
    <tr>
        <td>
            Mengetahui,<br>
            <strong>Kepala Instalasi Bedah Sentral (IBS)</strong>
            <div class="space"></div>
            ( <strong>dr. Moch. Fairuz Zahran, Sp.U</strong> )<br>
            NIP. 19780512 200501 1 003
        </td>
        <td>
            Dicetak Pada: <?= date('d F Y H:i') ?> WIB<br>
            <strong>Petugas Kamar Bedah Sentral</strong>
            <div class="space"></div>
            ( <strong><?= esc(session()->get('nama_lengkap')) ?></strong> )<br>
            Petugas OK / IBS
        </td>
    </tr>
</table>

</body>
</html>

