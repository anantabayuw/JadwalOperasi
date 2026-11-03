<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Laporan & Rekapitulasi Jadwal Operasi</h1>
        <p class="text-muted small mb-0">Laporan harian, rekapitulasi berdasarkan kasus bedah, divisi bedah, dan status pelayanan operasi</p>
    </div>
    <div class="mt-2 mt-sm-0">
        <a href="<?= site_url('laporan/cetak') ?>?<?= http_build_query($filters) ?>" target="_blank" class="btn btn-sm btn-secondary shadow-sm mr-2">
            <i class="fas fa-print fa-sm text-white-50 mr-1"></i> Cetak Laporan Resmi
        </a>
        <a href="<?= site_url('laporan/export-excel') ?>?<?= http_build_query($filters) ?>" class="btn btn-sm btn-success shadow-sm">
            <i class="fas fa-file-excel fa-sm text-white-50 mr-1"></i> Export ke Excel
        </a>
    </div>
</div>

<!-- Filter Card -->
<div class="card shadow-sm mb-4">
    <div class="card-header py-3 bg-white border-bottom">
        <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-filter mr-1"></i> Parameter Filter Laporan</h6>
    </div>
    <div class="card-body">
        <form method="GET" action="<?= site_url('laporan') ?>">
            <div class="form-row align-items-end">
                <div class="col-md-3 col-sm-6 mb-3">
                    <label class="small font-weight-bold">Dari Tanggal Operasi</label>
                    <input type="date" name="start_date" class="form-control" value="<?= esc($filters['start_date']) ?>" required>
                </div>
                <div class="col-md-3 col-sm-6 mb-3">
                    <label class="small font-weight-bold">Sampai Tanggal Operasi</label>
                    <input type="date" name="end_date" class="form-control" value="<?= esc($filters['end_date']) ?>" required>
                </div>
                <div class="col-md-3 col-sm-6 mb-3">
                    <label class="small font-weight-bold">Berdasarkan Kasus Bedah</label>
                    <select name="id_kasus" class="form-control select2">
                        <option value="">-- Semua Kasus Bedah --</option>
                        <?php foreach ($kasuses as $k): ?>
                        <option value="<?= $k['id'] ?>" <?= ($filters['id_kasus'] == $k['id']) ? 'selected' : '' ?>>
                            <?= esc($k['nama_kasus']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3 col-sm-6 mb-3">
                    <label class="small font-weight-bold">Berdasarkan Divisi Bedah</label>
                    <select name="id_divisi" class="form-control select2">
                        <option value="">-- Semua Divisi Bedah --</option>
                        <?php foreach ($divisis as $d): ?>
                        <option value="<?= $d['id'] ?>" <?= ($filters['id_divisi'] == $d['id']) ? 'selected' : '' ?>>
                            <?= esc($d['nama_divisi']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="form-row align-items-end">
                <div class="col-md-3 col-sm-6 mb-2">
                    <label class="small font-weight-bold">DPJP Bedah (Dokter)</label>
                    <select name="id_dokter" class="form-control select2">
                        <option value="">-- Semua Dokter Bedah --</option>
                        <?php foreach ($dokters as $dok): ?>
                        <option value="<?= $dok['id'] ?>" <?= ($filters['id_dokter'] == $dok['id']) ? 'selected' : '' ?>>
                            <?= esc($dok['nama_dokter']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3 col-sm-6 mb-2">
                    <label class="small font-weight-bold">Ruangan Asal</label>
                    <select name="id_ruang" class="form-control select2">
                        <option value="">-- Semua Ruangan --</option>
                        <?php foreach ($ruangans as $r): ?>
                        <option value="<?= $r['id'] ?>" <?= ($filters['id_ruang'] == $r['id']) ? 'selected' : '' ?>>
                            <?= esc($r['nama_ruangan']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3 col-sm-6 mb-2">
                    <label class="small font-weight-bold">Status Operasi</label>
                    <select name="status" class="form-control">
                        <option value="">-- Semua Status --</option>
                        <option value="TERJADWAL" <?= ($filters['status'] === 'TERJADWAL') ? 'selected' : '' ?>>Terjadwal</option>
                        <option value="SELESAI" <?= ($filters['status'] === 'SELESAI') ? 'selected' : '' ?>>Selesai</option>
                        <option value="BATAL" <?= ($filters['status'] === 'BATAL') ? 'selected' : '' ?>>Batal</option>
                    </select>
                </div>
                <div class="col-md-3 col-sm-6 mb-2">
                    <button type="submit" class="btn btn-primary btn-block font-weight-bold">
                        <i class="fas fa-search mr-1"></i> Tampilkan Laporan
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Summary Badges & Cards -->
<div class="row">
    <!-- Total Laporan -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow-sm h-100 py-2">
            <div class="card-body">
                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Tindakan Sesuai Filter</div>
                <div class="h5 mb-0 font-weight-bold text-gray-800"><?= count($laporanList) ?> Pasien</div>
            </div>
        </div>
    </div>
    <!-- Terjadwal -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-info shadow-sm h-100 py-2">
            <div class="card-body">
                <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Status Terjadwal</div>
                <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $rekapStatus['TERJADWAL'] ?? 0 ?> Pasien</div>
            </div>
        </div>
    </div>
    <!-- Selesai -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow-sm h-100 py-2">
            <div class="card-body">
                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Status Selesai</div>
                <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $rekapStatus['SELESAI'] ?? 0 ?> Pasien</div>
            </div>
        </div>
    </div>
    <!-- Batal -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-danger shadow-sm h-100 py-2">
            <div class="card-body">
                <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Status Batal</div>
                <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $rekapStatus['BATAL'] ?? 0 ?> Pasien</div>
            </div>
        </div>
    </div>
</div>

<!-- Rekap Tables Row -->
<div class="row mb-4">
    <!-- Rekap Berdasarkan Kasus Bedah -->
    <div class="col-md-6 mb-3">
        <div class="card shadow-sm h-100">
            <div class="card-header py-2 bg-light font-weight-bold text-gray-800">
                <i class="fas fa-biohazard text-danger mr-1"></i> Rekapitulasi Berdasarkan Kasus Bedah
            </div>
            <div class="card-body p-0">
                <table class="table table-sm table-striped mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th>Klasifikasi Kasus Bedah</th>
                            <th class="text-right">Jumlah Operasi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($rekapKasus)): ?>
                        <tr><td colspan="2" class="text-center py-2 text-muted">Tidak ada data</td></tr>
                        <?php else: ?>
                            <?php foreach ($rekapKasus as $kasus => $total): ?>
                            <tr>
                                <td><strong><?= esc($kasus) ?></strong></td>
                                <td class="text-right font-weight-bold"><?= $total ?> Pasien</td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Rekap Berdasarkan Divisi Bedah -->
    <div class="col-md-6 mb-3">
        <div class="card shadow-sm h-100">
            <div class="card-header py-2 bg-light font-weight-bold text-gray-800">
                <i class="fas fa-stethoscope text-primary mr-1"></i> Rekapitulasi Berdasarkan Divisi Bedah
            </div>
            <div class="card-body p-0">
                <table class="table table-sm table-striped mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th>Divisi Bedah</th>
                            <th class="text-right">Jumlah Operasi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($rekapDivisi)): ?>
                        <tr><td colspan="2" class="text-center py-2 text-muted">Tidak ada data</td></tr>
                        <?php else: ?>
                            <?php foreach ($rekapDivisi as $divisi => $total): ?>
                            <tr>
                                <td><strong><?= esc($divisi) ?></strong></td>
                                <td class="text-right font-weight-bold"><?= $total ?> Pasien</td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Detail Table -->
<div class="card shadow-sm mb-4">
    <div class="card-header py-3 bg-white border-bottom d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">
            <i class="fas fa-list mr-1"></i> Rincian Jadwal Operasi Periode <?= date('d/m/Y', strtotime($filters['start_date'])) ?> s/d <?= date('d/m/Y', strtotime($filters['end_date'])) ?>
        </h6>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-bordered table-striped mb-0 datatable" width="100%">
                <thead class="thead-light">
                    <tr>
                        <th width="4%">No</th>
                        <th>Tgl Operasi</th>
                        <th>Program</th>
                        <th>Nama Pasien</th>
                        <th>No. RM</th>
                        <th>Umur/JK</th>
                        <th>Ruangan</th>
                        <th>Cara Bayar</th>
                        <th>Diagnosa Pre Operasi</th>
                        <th>Tindakan Operasi</th>
                        <th>Kasus</th>
                        <th>Divisi</th>
                        <th>DPJP Bedah</th>
                        <th>DPJP Anastesi</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach ($laporanList as $row): ?>
                    <tr>
                        <td class="text-center"><?= $no++ ?></td>
                        <td><?= date('d/m/Y', strtotime($row['tanggal_operasi'])) ?></td>
                        <td><span class="badge badge-info"><?= esc($row['nama_program']) ?></span></td>
                        <td><strong><?= esc($row['nama_pasien']) ?></strong></td>
                        <td><?= esc($row['no_rm']) ?></td>
                        <td><?= esc($row['umur']) ?> / <?= esc($row['jenis_kelamin']) ?></td>
                        <td><?= esc($row['nama_ruangan']) ?></td>
                        <td><?= esc($row['cara_bayar']) ?></td>
                        <td><?= esc($row['diagnosa']) ?></td>
                        <td><?= esc($row['tindakan']) ?></td>
                        <td>
                            <?php if ($row['nama_kasus'] === 'NON INFEKSIUS'): ?>
                                <span class="badge badge-success"><?= esc($row['nama_kasus']) ?></span>
                            <?php else: ?>
                                <span class="badge badge-danger"><?= esc($row['nama_kasus']) ?></span>
                            <?php endif; ?>
                        </td>
                        <td><?= esc($row['nama_divisi']) ?></td>
                        <td><?= esc($row['nama_dokter_bedah']) ?></td>
                        <td><?= esc($row['nama_dokter_anastesi']) ?></td>
                        <td>
                            <?php if ($row['status'] === 'BATAL'): ?>
                                <span class="badge badge-danger">BATAL</span>
                            <?php elseif ($row['status'] === 'SELESAI'): ?>
                                <span class="badge badge-success">SELESAI</span>
                            <?php else: ?>
                                <span class="badge badge-primary">TERJADWAL</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

