<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Master Dokter DPJP Bedah</h1>
        <p class="text-muted small mb-0">
            Sumber data: <strong>PostgreSQL SIMRS</strong> (Tabel: <code>mst_pegawai</code> &bull; Query: <code>profesi_id = '02' AND active_st = '1' AND gelar_depan = 'dr'</code>)
        </p>
    </div>
    <div>
        <a href="<?= site_url('master/dokter/sync') ?>" class="btn btn-sm btn-success shadow-sm">
            <i class="fas fa-sync-alt fa-sm mr-1"></i> Sinkronkan Data SIMRS
        </a>
    </div>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-header py-3 bg-white border-bottom d-flex align-items-center justify-content-between">
        <h6 class="m-0 font-weight-bold text-primary">
            <i class="fas fa-user-md mr-1"></i> Daftar Dokter Spesialis Bedah / DPJP (Total: <?= count($dokters) ?> Dokter)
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
                        <th width="12%">ID Pegawai</th>
                        <th>Nama Dokter Beserta Gelar</th>
                        <th width="18%">Spesialisasi / Gelar Belakang</th>
                        <th width="18%">NIP / SIP</th>
                        <th width="15%">No. Telepon / HP</th>
                        <th width="8%" class="text-center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach ($dokters as $row): ?>
                    <tr>
                        <td class="text-center"><?= $no++ ?></td>
                        <td>
                            <code class="text-dark font-weight-bold"><?= esc($row['pegawai_id']) ?></code>
                        </td>
                        <td>
                            <strong><?= esc($row['pegawai_nm']) ?></strong>
                        </td>
                        <td>
                            <?php if (!empty($row['gelar_belakang'])): ?>
                                <span class="badge badge-info p-1" style="font-size: 0.8rem;"><?= esc($row['gelar_belakang']) ?></span>
                            <?php else: ?>
                                <span class="text-muted">-</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if (!empty($row['nip'])): ?>
                                <div class="small text-dark font-weight-bold">NIP: <?= esc($row['nip']) ?></div>
                            <?php endif; ?>
                            <?php if (!empty($row['sip_no'])): ?>
                                <div class="small text-muted">SIP: <?= esc($row['sip_no']) ?></div>
                            <?php endif; ?>
                            <?php if (empty($row['nip']) && empty($row['sip_no'])): ?>
                                <span class="text-muted">-</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php $phone = $row['telp_no'] ?: ($row['hp_no'] ?? ''); ?>
                            <?php if (!empty($phone)): ?>
                                <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', $phone) ?>" target="_blank" class="text-success font-weight-bold small">
                                    <i class="fab fa-whatsapp mr-1"></i> <?= esc($phone) ?>
                                </a>
                            <?php else: ?>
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
