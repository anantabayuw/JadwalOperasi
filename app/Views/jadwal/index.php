<?= $this->extend('layout/main') ?>

<?= $this->section('styles') ?>
<style>
    /* Styling exactly matching the uploaded spreadsheet */
    .table-spreadsheet {
        border-collapse: collapse;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        font-size: 0.75rem;
    }
    .table-spreadsheet thead tr th {
        background-color: #c9e8dc !important;
        color: #144e39 !important;
        border: 1px solid #a3cfbe !important;
        text-align: center;
        vertical-align: middle;
        padding: 6px 5px;
        white-space: nowrap;
        font-weight: 700;
        font-size: 0.70rem;
    }
    .table-spreadsheet tbody td {
        border: 1px solid #d3d3d3 !important;
        padding: 5px 6px;
        vertical-align: middle;
        white-space: nowrap;
        font-size: 0.74rem;
    }
    .table-spreadsheet .badge {
        font-size: 0.68rem;
        padding: 0.2rem 0.45rem;
    }
    .table-spreadsheet .btn-group .btn {
        padding: 0.15rem 0.35rem;
        font-size: 0.70rem;
    }
    .table-spreadsheet tbody tr:hover {
        background-color: #f1f8f5;
    }
    .sticky-actions {
        background: #fff;
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<!-- Page Title -->
<div class="d-sm-flex align-items-center justify-content-between mb-3">
    <div>
        <h1 class="h3 mb-0 text-gray-800 font-weight-bold">
            <i class="fas fa-calendar-alt text-primary mr-2"></i>Jadwal Pemesanan Operasi
        </h1>
        <p class="text-muted small mb-0">Format tampilan tabel registrasi pemesanan jadwal operasi Instalasi Bedah Sentral</p>
    </div>
    <div class="mt-2 mt-sm-0">
        <a href="<?= site_url('jadwal/create') ?>" class="btn btn-sm btn-primary shadow-sm mr-1">
            <i class="fas fa-plus-circle mr-1"></i> Pesan Jadwal Baru
        </a>
        <a href="<?= site_url('jadwal/export-excel') ?>?<?= http_build_query($filters) ?>" class="btn btn-sm btn-success shadow-sm mr-1">
            <i class="fas fa-file-excel mr-1"></i> Export Excel
        </a>
        <a href="<?= site_url('laporan/cetak') ?>?<?= http_build_query(['start_date' => $filters['tanggal'] ?: date('Y-m-d'), 'end_date' => $filters['tanggal'] ?: date('Y-m-d')]) ?>" target="_blank" class="btn btn-sm btn-secondary shadow-sm">
            <i class="fas fa-print mr-1"></i> Cetak Jadwal
        </a>
    </div>
</div>

<!-- Filter Card -->
<div class="card shadow-sm mb-3">
    <div class="card-header py-2 bg-light d-flex justify-content-between align-items-center">
        <span class="font-weight-bold text-gray-700 small">
            <i class="fas fa-filter text-primary mr-1"></i> Filter Pencarian Jadwal
        </span>
        <button class="btn btn-link btn-sm p-0 text-muted" type="button" data-toggle="collapse" data-target="#collapseFilter">
            <i class="fas fa-chevron-down"></i>
        </button>
    </div>
    <div class="collapse show" id="collapseFilter">
        <div class="card-body py-3">
            <form method="GET" action="<?= site_url('jadwal') ?>" id="formFilterJadwal">
                <div class="form-row align-items-end">
                    <!-- Tanggal Operasi dengan Stepper Mundur / Maju / Hari Ini -->
                    <div class="col-lg-3 col-md-4 col-sm-12 mb-2">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label class="small font-weight-bold mb-0">Tanggal Operasi</label>
                           
                        </div>
                        <div class="input-group input-group-sm">
                            <div class="input-group-prepend">
                                <button type="button" class="btn btn-outline-secondary" id="btnPrevDate" title="Mundur 1 Hari (Hari Sebelumnya)">
                                    <i class="fas fa-chevron-left"></i>
                                </button>
                            </div>
                            <input type="date" name="tanggal" id="filterTanggal" class="form-control form-control-sm text-center font-weight-bold" value="<?= esc($filters['tanggal']) ?>">
                            <div class="input-group-append">
                                <button type="button" class="btn btn-outline-secondary" id="btnNextDate" title="Maju 1 Hari (Hari Berikutnya)">
                                    <i class="fas fa-chevron-right"></i>
                                </button>
                                <!-- <button type="button" class="btn btn-primary" id="btnTodayDate" title="Set ke Tanggal Hari Ini (<?= date('d/m/Y') ?>)">
                                    Hari Ini
                                </button> -->
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-2 col-md-4 col-sm-6 mb-2">
                        <label class="small font-weight-bold mb-1">Kasus Bedah</label>
                        <select name="id_kasus" class="form-control form-control-sm select2">
                            <option value="">-- Semua Kasus --</option>
                            <?php foreach ($kasuses as $k): ?>
                            <option value="<?= $k['id'] ?>" <?= ($filters['id_kasus'] == $k['id']) ? 'selected' : '' ?>>
                                <?= esc($k['nama_kasus']) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-lg-2 col-md-4 col-sm-6 mb-2">
                        <label class="small font-weight-bold mb-1">Divisi Bedah</label>
                        <select name="id_divisi" class="form-control form-control-sm select2">
                            <option value="">-- Semua Divisi --</option>
                            <?php foreach ($divisis as $d): ?>
                            <option value="<?= $d['id'] ?>" <?= ($filters['id_divisi'] == $d['id']) ? 'selected' : '' ?>>
                                <?= esc($d['nama_divisi']) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-lg-2 col-md-4 col-sm-6 mb-2">
                        <label class="small font-weight-bold mb-1">DPJP Bedah</label>
                        <select name="id_dokter" class="form-control form-control-sm select2">
                            <option value="">-- Semua Dokter --</option>
                            <?php foreach ($dokters as $dok): ?>
                            <option value="<?= $dok['id'] ?>" <?= ($filters['id_dokter'] == $dok['id']) ? 'selected' : '' ?>>
                                <?= esc($dok['nama_dokter']) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-lg-2 col-md-4 col-sm-6 mb-2">
                        <label class="small font-weight-bold mb-1">Status</label>
                        <select name="status" class="form-control form-control-sm select2">
                            <option value="">-- Semua --</option>
                            <option value="TERJADWAL" <?= ($filters['status'] === 'TERJADWAL') ? 'selected' : '' ?>>Terjadwal</option>
                            <option value="SELESAI" <?= ($filters['status'] === 'SELESAI') ? 'selected' : '' ?>>Selesai</option>
                            <option value="BATAL" <?= ($filters['status'] === 'BATAL') ? 'selected' : '' ?>>Batal</option>
                        </select>
                    </div>

                    <div class="col-lg-2 col-md-4 col-sm-12 mb-2">
                        <div class="d-flex">
                            <button type="submit" class="btn btn-sm btn-primary mr-1">
                                <i class="fas fa-search mr-1"></i> Tampil
                            </button>
                            <!-- <a href="<?= site_url('jadwal?tanggal=all') ?>" class="btn btn-sm btn-outline-secondary" title="Tampilkan Semua Tanggal">
                                <i class="fas fa-globe mr-1"></i> Semua
                            </a> -->
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Main Table Card -->
<div class="card shadow-sm mb-4">
    <div class="card-header py-2 bg-white d-flex justify-content-between align-items-center">
        <div>
            <span class="font-weight-bold text-gray-800">
                <i class="fas fa-table mr-1 text-teal"></i> Registrasi Jadwal Operasi
            </span>
            <span class="badge badge-primary ml-2"><?= count($jadwalList) ?> Data</span>
            
        </div>
        <div class="small text-muted">
            <span class="mr-3"><i class="fas fa-square text-info"></i> Elektif</span>
            <span class="mr-3"><i class="fas fa-square text-success"></i> Terjadwal</span>
            <span><i class="fas fa-square text-danger"></i> Batal</span>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-bordered table-spreadsheet mb-0" id="tableJadwal">
                <thead>
                    <tr>
                        <th title="No">NO</th>
                        <th title="1. PROGRAM OPERASI">1. PROGRAM OPERASI</th>
                        <th title="2. TANGGAL OPERASI">2. TANGGAL OPERASI</th>
                        <th title="3. NAMA PASIEN">3. NAMA PASIEN</th>
                        <th title="4. NO. RM">4. NO. RM</th>
                        <th title="5. UMUR">5. UMUR</th>
                        <th title="6. JENIS KELAMIN">6. JENIS KELAMIN</th>
                        <th title="7. RUANG PERAWAT">7. RUANG PERAWAT</th>
                        <th title="8. PEMBAYARAN">8. PEMBAYARAN</th>
                        <th title="9. DIAGNOSA PRE OPERASI">9. DIAGNOSA PRE OPERASI</th>
                        <th title="10. TINDAKAN OPERASI">10. TINDAKAN OPERASI</th>
                        <th title="11. KASUS INFEKSIUS">11. KASUS INFEKSIUS</th>
                        <th title="12. DIVISI BEDAH">12. DIVISI BEDAH</th>
                        <th title="13. DPJP BEDAH">13. DPJP BEDAH</th>
                        <th title="14. DPJP ANESTESI">14. DPJP ANESTESI</th>
                        <th title="15. NOMOR WA / HP">15. NOMOR WA / HP</th>
                        <th title="16. KONFIRMASI PEMBATALAN">16. KONFIRMASI PEMBATALAN</th>
                        <th title="AKSI">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($jadwalList)): ?>
                    <tr>
                        <td colspan="18" class="text-center py-4 text-muted">
                            <i class="fas fa-inbox fa-3x mb-3 d-block text-gray-300"></i>
                            Tidak ada data pemesanan jadwal operasi yang ditemukan.
                        </td>
                    </tr>
                    <?php else: ?>
                        <?php $no = 1; foreach ($jadwalList as $row): ?>
                        <tr class="<?= ($row['status'] === 'BATAL') ? 'bg-light text-muted' : '' ?>">
                            <td class="text-center font-weight-bold"><?= $no++ ?></td>
                            
                            <!-- 1. PROGRAM OPERASI (Timestamp + Program) -->
                            <td>
                                <div class="font-weight-bold text-dark">
                                    <?= date('n/j/Y H:i:s', strtotime($row['jam_pemesanan'])) ?>
                                </div>
                                <span class="badge badge-info px-2"><?= esc($row['nama_program']) ?></span>
                            </td>

                            <!-- 2. TANGGAL OPERASI -->
                            <td class="text-center font-weight-bold">
                                <?= date('d/m/Y', strtotime($row['tanggal_operasi'])) ?>
                                <?php if (!empty($row['jam_operasi'])): ?>
                                    <div class="small text-muted"><i class="far fa-clock"></i> <?= substr($row['jam_operasi'], 0, 5) ?></div>
                                <?php endif; ?>
                            </td>

                            <!-- 3. NAMA PASIEN -->
                            <td>
                                <strong><?= esc($row['nama_pasien']) ?></strong>
                            </td>

                            <!-- 4. NO. RM -->
                            <td class="text-center font-weight-bold text-monospace">
                                <?= esc($row['no_rm']) ?>
                            </td>

                            <!-- 5. UMUR -->
                            <td class="text-center">
                                <?= esc($row['umur']) ?>
                            </td>

                            <!-- 6. JENIS KELAMIN -->
                            <td class="text-center">
                                <?= esc($row['jenis_kelamin']) ?>
                            </td>

                            <!-- 7. RUANG PERAWAT -->
                            <td>
                                <span class="badge badge-light border text-dark font-weight-bold px-2 py-1">
                                    <?= esc($row['nama_ruangan']) ?>
                                </span>
                            </td>

                            <!-- 8. PEMBAYARAN -->
                            <td class="text-center">
                                <span class="badge badge-primary px-2 py-1">
                                    <?= esc($row['cara_bayar']) ?>
                                </span>
                            </td>

                            <!-- 9. DIAGNOSA PRE OPERASI -->
                            <td style="max-width: 250px; white-space: normal;">
                                <?= esc($row['diagnosa']) ?>
                            </td>

                            <!-- 10. TINDAKAN OPERASI -->
                            <td style="max-width: 260px; white-space: normal;">
                                <?= esc($row['tindakan']) ?>
                            </td>

                            <!-- 11. KASUS INFEKSIUS -->
                            <td class="text-center">
                                <?php if ($row['nama_kasus'] === 'NON INFEKSIUS'): ?>
                                    <span class="badge badge-success px-2 py-1">NON INFEKSIUS</span>
                                <?php elseif ($row['nama_kasus'] === 'TBC'): ?>
                                    <span class="badge badge-warning text-dark px-2 py-1">TBC</span>
                                <?php else: ?>
                                    <span class="badge badge-danger px-2 py-1"><?= esc($row['nama_kasus']) ?></span>
                                <?php endif; ?>
                            </td>

                            <!-- 12. DIVISI BEDAH -->
                            <td class="text-center">
                                <span class="badge badge-secondary px-2 py-1">
                                    <?= esc($row['nama_divisi']) ?>
                                </span>
                            </td>

                            <!-- 13. DPJP BEDAH -->
                            <td class="font-weight-bold text-dark">
                                <?= esc($row['nama_dokter_bedah']) ?>
                            </td>

                            <!-- 14. DPJP ANESTESI -->
                            <td>
                                <?= esc($row['nama_dokter_anastesi']) ?>
                            </td>

                            <!-- 15. NOMOR WA / HP -->
                            <td class="text-center">
                                <?php if (!empty($row['no_wa'])): ?>
                                    <a href="https://wa.me/<?= preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $row['no_wa'])) ?>" target="_blank" class="text-success font-weight-bold">
                                        <i class="fab fa-whatsapp mr-1"></i><?= esc($row['no_wa']) ?>
                                    </a>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>

                            <!-- 16. KONFIRMASI PEMBATALAN -->
                            <td class="text-center">
                                <?php if ($row['status'] === 'BATAL'): ?>
                                    <span class="badge badge-status-batal px-2 py-1 font-weight-bold">
                                        <i class="fas fa-times-circle mr-1"></i> BATAL
                                    </span>
                                    <?php if (!empty($row['keterangan_pembatalan'])): ?>
                                        <div class="small text-danger mt-1" style="max-width: 180px; white-space: normal;">
                                            <em><?= esc($row['keterangan_pembatalan']) ?></em>
                                        </div>
                                    <?php endif; ?>
                                <?php elseif ($row['status'] === 'SELESAI'): ?>
                                    <span class="badge badge-status-selesai px-2 py-1 font-weight-bold">
                                        <i class="fas fa-check-circle mr-1"></i> SELESAI
                                    </span>
                                <?php else: ?>
                                    <span class="badge badge-status-terjadwal px-2 py-1 font-weight-bold">
                                        <i class="fas fa-clock mr-1"></i> TERJADWAL
                                    </span>
                                <?php endif; ?>
                            </td>

                            <!-- 17. AKSI -->
                            <td class="text-center sticky-actions">
                                <div class="btn-group btn-group-sm" role="group">
                                    <!-- Print Single -->
                                    <a href="<?= site_url('jadwal/print/' . $row['id']) ?>" target="_blank" class="btn btn-outline-secondary" title="Cetak Surat Pemesanan">
                                        <i class="fas fa-print"></i>
                                    </a>

                                    <!-- Edit -->
                                    <a href="<?= site_url('jadwal/edit/' . $row['id']) ?>" class="btn btn-outline-primary" title="Edit Data">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    <!-- Cancel / Batalkan Modal Trigger -->
                                    <?php if ($row['status'] !== 'BATAL'): ?>
                                    <button type="button" class="btn btn-outline-warning" title="Konfirmasi Pembatalan" 
                                            onclick="openCancelModal(<?= $row['id'] ?>, '<?= esc(addslashes($row['nama_pasien'])) ?>')">
                                        <i class="fas fa-ban"></i>
                                    </button>
                                    <?php endif; ?>

                                    <!-- Change Status Modal -->
                                    <button type="button" class="btn btn-outline-info" title="Ubah Status Operasi"
                                            onclick="openStatusModal(<?= $row['id'] ?>, '<?= $row['status'] ?>', '<?= esc(addslashes($row['nama_pasien'])) ?>')">
                                        <i class="fas fa-exchange-alt"></i>
                                    </button>

                                    <!-- Delete (Admin Only) -->
                                    <?php if (session()->get('role') === 'admin'): ?>
                                    <button type="button" class="btn btn-outline-danger" title="Hapus Pemesanan" 
                                            onclick="confirmDelete('<?= site_url('jadwal/delete/' . $row['id']) ?>', 'Yakin ingin menghapus jadwal operasi pasien <?= esc(addslashes($row['nama_pasien'])) ?>?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                    <?php endif; ?>
                                </div>
                            </td>

                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Konfirmasi Pembatalan -->
<div class="modal fade" id="cancelModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form id="cancelForm" method="POST" action="">
                <?= csrf_field() ?>
                <div class="modal-header bg-warning text-dark">
                    <h5 class="modal-title font-weight-bold"><i class="fas fa-ban mr-1"></i> Konfirmasi Pembatalan Operasi</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p>Anda akan membatalkan pemesanan operasi untuk pasien: <strong id="cancelPatientName"></strong></p>
                    <div class="form-group">
                        <label class="font-weight-bold">Alasan / Keterangan Pembatalan <span class="text-danger">*</span></label>
                        <textarea name="alasan_pembatalan" class="form-control" rows="3" placeholder="Contoh: Kondisi pasien memburuk, penundaan atas permintaan keluarga, dll..." required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-danger font-weight-bold">
                        <i class="fas fa-ban mr-1"></i> Simpan Pembatalan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Ubah Status Operasi -->
<div class="modal fade" id="statusModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form id="statusForm" method="POST" action="">
                <?= csrf_field() ?>
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title font-weight-bold"><i class="fas fa-exchange-alt mr-1"></i> Perbarui Status Operasi</h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p>Pasien: <strong id="statusPatientName"></strong></p>
                    <div class="form-group">
                        <label class="font-weight-bold">Pilih Status Baru</label>
                        <select name="status" id="selectStatus" class="form-control" required onchange="toggleAlasanBatal()">
                            <option value="TERJADWAL">TERJADWAL (Menunggu Waktu Operasi)</option>
                            <option value="SELESAI">SELESAI (Tindakan Selesai Dilaksanakan)</option>
                            <option value="BATAL">BATAL (Operasi Dibatalkan)</option>
                        </select>
                    </div>
                    <div class="form-group" id="groupKeteranganBatal" style="display:none;">
                        <label class="font-weight-bold">Keterangan Pembatalan</label>
                        <textarea name="keterangan_pembatalan" class="form-control" rows="2" placeholder="Alasan pembatalan..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-primary font-weight-bold">Simpan Status</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    function openCancelModal(id, patientName) {
        $('#cancelPatientName').text(patientName);
        $('#cancelForm').attr('action', '<?= site_url('jadwal/cancel/') ?>' + id);
        $('#cancelModal').modal('show');
    }

    function openStatusModal(id, currentStatus, patientName) {
        $('#statusPatientName').text(patientName);
        $('#selectStatus').val(currentStatus);
        $('#statusForm').attr('action', '<?= site_url('jadwal/updateStatus/') ?>' + id);
        toggleAlasanBatal();
        $('#statusModal').modal('show');
    }

    function toggleAlasanBatal() {
        if ($('#selectStatus').val() === 'BATAL') {
            $('#groupKeteranganBatal').show();
        } else {
            $('#groupKeteranganBatal').hide();
        }
    }

    // ========================================================
    // NAVIGASI FILTER TANGGAL OPERASI (MUNDUR / MAJU / HARI INI)
    // ========================================================
    function changeFilterDate(days) {
        const $input = $('#filterTanggal');
        let currentVal = $input.val();
        let baseDate = currentVal ? new Date(currentVal + 'T00:00:00') : new Date();
        baseDate.setDate(baseDate.getDate() + days);

        const yyyy = baseDate.getFullYear();
        const mm = String(baseDate.getMonth() + 1).padStart(2, '0');
        const dd = String(baseDate.getDate()).padStart(2, '0');

        $input.val(`${yyyy}-${mm}-${dd}`);
        $('#formFilterJadwal').submit();
    }

    // Tombol Mundur 1 Hari
    $('#btnPrevDate').on('click', function(e) {
        e.preventDefault();
        changeFilterDate(-1);
    });

    // Tombol Maju 1 Hari
    $('#btnNextDate').on('click', function(e) {
        e.preventDefault();
        changeFilterDate(1);
    });

    // Tombol Set Tanggal Hari Ini
    $('#btnTodayDate').on('click', function(e) {
        e.preventDefault();
        const today = new Date();
        const yyyy = today.getFullYear();
        const mm = String(today.getMonth() + 1).padStart(2, '0');
        const dd = String(today.getDate()).padStart(2, '0');

        $('#filterTanggal').val(`${yyyy}-${mm}-${dd}`);
        $('#formFilterJadwal').submit();
    });

    // Otomatis submit saat tanggal diubah dari kalender/datepicker
    $('#filterTanggal').on('change', function() {
        $('#formFilterJadwal').submit();
    });
</script>
<?= $this->endSection() ?>

