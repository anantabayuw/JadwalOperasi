<?php
header("Content-Type: application/vnd.ms-excel; charset=UTF-8");
header("Content-Disposition: attachment; filename=Jadwal_Operasi_" . date('Ymd_His') . ".xls");
header("Pragma: no-cache");
header("Expires: 0");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        table { border-collapse: collapse; width: 100%; font-family: Calibri, sans-serif; font-size: 11pt; }
        th { background-color: #c9e8dc; color: #144e39; border: 1px solid #7cb9a2; padding: 6px; font-weight: bold; text-align: center; }
        td { border: 1px solid #c0c0c0; padding: 5px; vertical-align: middle; }
    </style>
</head>
<body>
    <table>
        <thead>
            <tr>
                <th>1. PROGRAM OPERASI</th>
                <th>2. TANGGAL OPERASI</th>
                <th>3. NAMA PASIEN</th>
                <th>4. NO. RM</th>
                <th>5. UMUR</th>
                <th>6. JENIS KELAMIN</th>
                <th>7. RUANG PERAWAT</th>
                <th>8. PEMBAYARAN</th>
                <th>9. DIAGNOSA PRE OPERASI</th>
                <th>10. TINDAKAN OPERASI</th>
                <th>11. KASUS INFEKSIUS</th>
                <th>12. DIVISI BEDAH</th>
                <th>13. DPJP BEDAH</th>
                <th>14. DPJP ANESTESI</th>
                <th>15. NOMOR WA / HP</th>
                <th>16. KONFIRMASI PEMBATALAN</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($jadwalList as $row): ?>
            <tr>
                <td><?= date('n/j/Y H:i:s', strtotime($row['jam_pemesanan'])) ?> <?= esc($row['nama_program']) ?></td>
                <td style="text-align: center;"><?= date('d/m/Y', strtotime($row['tanggal_operasi'])) ?></td>
                <td><?= esc($row['nama_pasien']) ?></td>
                <td style="mso-number-format:'\@'; text-align: center;"><?= esc($row['no_rm']) ?></td>
                <td style="text-align: center;"><?= esc($row['umur']) ?></td>
                <td style="text-align: center;"><?= esc($row['jenis_kelamin']) ?></td>
                <td><?= esc($row['nama_ruangan']) ?></td>
                <td style="text-align: center;"><?= esc($row['cara_bayar']) ?></td>
                <td><?= esc($row['diagnosa']) ?></td>
                <td><?= esc($row['tindakan']) ?></td>
                <td style="text-align: center;"><?= esc($row['nama_kasus']) ?></td>
                <td style="text-align: center;"><?= esc($row['nama_divisi']) ?></td>
                <td><?= esc($row['nama_dokter_bedah']) ?></td>
                <td><?= esc($row['nama_dokter_anastesi']) ?></td>
                <td style="mso-number-format:'\@'; text-align: center;"><?= esc($row['no_wa']) ?></td>
                <td><?= ($row['status'] === 'BATAL') ? ('BATAL: ' . esc($row['keterangan_pembatalan'])) : esc($row['status']) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>

