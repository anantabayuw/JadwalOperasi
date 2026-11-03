<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Master Ruangan Perawat</h1>
        <p class="text-muted small mb-0">Kelola master ruangan asal pasien (Tabel: <code>mst_ruanganperawat</code> - Contoh: Cendana 1, Mawar, Dahlia, Rosela, dll.)</p>
    </div>
    <button type="button" class="btn btn-sm btn-primary shadow-sm" data-toggle="modal" data-target="#modalTambah">
        <i class="fas fa-plus fa-sm text-white-50 mr-1"></i> Tambah Ruangan Perawat
    </button>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-header py-3 bg-white border-bottom">
        <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-door-open mr-1"></i> Daftar Ruangan Perawat</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover datatable" width="100%" cellspacing="0">
                <thead class="thead-light">
                    <tr>
                        <th width="5%">No</th>
                        <th>Nama Ruangan</th>
                        <th>Gedung / Lantai</th>
                        <th>Keterangan</th>
                        <th width="10%">Status</th>
                        <th width="15%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach ($ruangans as $row): ?>
                    <tr>
                        <td class="text-center"><?= $no++ ?></td>
                        <td><strong><?= esc($row['nama_ruangan']) ?></strong></td>
                        <td><?= esc($row['gedung_lantai'] ?: '-') ?></td>
                        <td><?= esc($row['keterangan'] ?: '-') ?></td>
                        <td class="text-center">
                            <span class="badge badge-<?= ($row['status'] === 'aktif') ? 'success' : 'secondary' ?>">
                                <?= strtoupper(esc($row['status'])) ?>
                            </span>
                        </td>
                        <td class="text-center">
                            <button type="button" class="btn btn-sm btn-info" onclick='editRuangan(<?= json_encode($row) ?>)'>
                                <i class="fas fa-edit"></i> Edit
                            </button>
                            <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete('<?= site_url('master/ruangan/delete/' . $row['id']) ?>')">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="modalTambah" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form action="<?= site_url('master/ruangan/store') ?>" method="POST">
                <?= csrf_field() ?>
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title font-weight-bold"><i class="fas fa-plus-circle mr-1"></i> Tambah Ruangan Perawat</h5>
                    <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label class="font-weight-bold">Nama Ruangan <span class="text-danger">*</span></label>
                        <input type="text" name="nama_ruangan" class="form-control" placeholder="Contoh: Cendana 1 / Dahlia / ODC" required>
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold">Gedung / Lantai</label>
                        <input type="text" name="gedung_lantai" class="form-control" placeholder="Contoh: Gedung Rawat Inap Lt. 2">
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold">Keterangan</label>
                        <textarea name="keterangan" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold">Status</label>
                        <select name="status" class="form-control">
                            <option value="aktif">Aktif</option>
                            <option value="nonaktif">Nonaktif</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary font-weight-bold">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit -->
<div class="modal fade" id="modalEdit" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form id="formEdit" action="" method="POST">
                <?= csrf_field() ?>
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title font-weight-bold"><i class="fas fa-edit mr-1"></i> Edit Ruangan Perawat</h5>
                    <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label class="font-weight-bold">Nama Ruangan <span class="text-danger">*</span></label>
                        <input type="text" name="nama_ruangan" id="editNama" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold">Gedung / Lantai</label>
                        <input type="text" name="gedung_lantai" id="editGedung" class="form-control">
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold">Keterangan</label>
                        <textarea name="keterangan" id="editKeterangan" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold">Status</label>
                        <select name="status" id="editStatus" class="form-control">
                            <option value="aktif">Aktif</option>
                            <option value="nonaktif">Nonaktif</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-info font-weight-bold">Perbarui</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    function editRuangan(data) {
        $('#formEdit').attr('action', '<?= site_url('master/ruangan/update/') ?>' + data.id);
        $('#editNama').val(data.nama_ruangan);
        $('#editGedung').val(data.gedung_lantai);
        $('#editKeterangan').val(data.keterangan);
        $('#editStatus').val(data.status);
        $('#modalEdit').modal('show');
    }
</script>
<?= $this->endSection() ?>

