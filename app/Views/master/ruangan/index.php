<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Master Ruangan & Poliklinik Pasien</h1>
        <p class="text-muted small mb-0">
            Sumber data: <strong>PostgreSQL SIMRS</strong> (Tabel: <code>mst_lokasi</code> &bull; Query: <code>lokasi_parent IN ('01', '02') AND active_st = '1'</code>)
        </p>
    </div>
    <div>
        <a href="<?= site_url('master/ruangan/sync') ?>" class="btn btn-sm btn-success shadow-sm">
            <i class="fas fa-sync-alt fa-sm mr-1"></i> Sinkronkan Data SIMRS
        </a>
    </div>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-header py-3 bg-white border-bottom d-flex align-items-center justify-content-between">
        <h6 class="m-0 font-weight-bold text-primary">
            <i class="fas fa-door-open mr-1"></i> Daftar Ruangan & Poliklinik (Total: <?= count($ruangans) ?> Ruangan)
        </h6>
        <span class="badge badge-success px-2 py-1">
            <i class="fas fa-check-circle mr-1"></i> PostgreSQL SIMRS Connected
        </span>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover datatable" width="100%" cellspacing="0">
                <thead class="thead-light">
                    <tr>
                        <th width="4%" class="text-center">No</th>
                        <th width="12%">Kode Lokasi</th>
                        <th>Nama Ruangan / Poliklinik</th>
                        <th width="22%">Kategori / Pelayanan</th>
                        <th width="20%">Ext ID / Kode BPJS</th>
                        <th width="8%" class="text-center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach ($ruangans as $row): ?>
                    <tr>
                        <td class="text-center"><?= $no++ ?></td>
                        <td>
                            <code class="text-dark font-weight-bold"><?= esc($row['lokasi_id']) ?></code>
                        </td>
                        <td>
                            <strong><?= esc($row['lokasi_nm']) ?></strong>
                        </td>
                        <td>
                            <?php if ($row['lokasi_parent'] === '02'): ?>
                                <span class="badge badge-primary px-2 py-1"><i class="fas fa-bed mr-1"></i> Rawat Inap</span>
                            <?php else: ?>
                                <span class="badge badge-info px-2 py-1"><i class="fas fa-stethoscope mr-1"></i> Rawat Jalan / Poli</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if (!empty($row['external_id'])): ?>
                                <span class="small text-dark font-weight-bold">Ext: <?= esc($row['external_id']) ?></span>
                            <?php endif; ?>
                            <?php if (!empty($row['bpjs_nm'])): ?>
                                <span class="badge badge-light border text-muted ml-1"><?= esc($row['bpjs_nm']) ?></span>
                            <?php endif; ?>
                            <?php if (empty($row['external_id']) && empty($row['bpjs_nm'])): ?>
                                <span class="text-muted">-</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <?php if ($row['active_st'] == '1'): ?>
                                <span class="badge badge-success px-2 py-1">AKTIF</span>
                            <?php else: ?>
                                <span class="badge badge-secondary px-2 py-1">NONAKTIF</span>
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
