<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Master Dokter DPJP Bedah</h1>
        <p class="text-muted small mb-0">Kelola daftar dokter spesialis bedah / operator (Tabel: <code>mst_dokter</code>)</p>
    </div>
    <button type="button" class="btn btn-sm btn-primary shadow-sm" data-toggle="modal" data-target="#modalTambah">
        <i class="fas fa-plus fa-sm text-white-50 mr-1"></i> Tambah Dokter DPJP Bedah
    </button>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-header py-3 bg-white border-bottom">
        <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-user-md mr-1"></i> Daftar Dokter Spesialis Bedah</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover datatable" width="100%" cellspacing="0">
                <thead class="thead-light">
                    <tr>
                        <th width="5%">No</th>
                        <th>Nama Dokter Beserta Gelar</th>
                        <th>Spesialisasi</th>
                        <th>Divisi Bedah</th>
                        <th>No. Kontak / HP</th>
                        <th width="10%">Status</th>
                        <th width="15%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach ($dokters as $row): ?>
                    <tr>
                        <td class="text-center"><?= $no++ ?></td>
                        <td><strong><?= esc($row['nama_dokter']) ?></strong></td>
                        <td><?= esc($row['spesialisasi'] ?: '-') ?></td>
                        <td>
                            <span class="badge badge-info"><?= esc($row['nama_divisi'] ?: '-') ?></span>
                        </td>
                        <td><?= esc($row['no_hp'] ?: '-') ?></td>
                        <td class="text-center">
                            <span class="badge badge-<?= ($row['status'] === 'aktif') ? 'success' : 'secondary' ?>">
                                <?= strtoupper(esc($row['status'])) ?>
                            </span>
                        </td>
                        <td class="text-center">
                            <button type="button" class="btn btn-sm btn-info" onclick='editDokter(<?= json_encode($row) ?>)'>
                                <i class="fas fa-edit"></i> Edit
                            </button>
                            <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete('<?= site_url('master/dokter/delete/' . $row['id']) ?>')">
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
            <form action="<?= site_url('master/dokter/store') ?>" method="POST">
                <?= csrf_field() ?>
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title font-weight-bold"><i class="fas fa-plus-circle mr-1"></i> Tambah Dokter DPJP Bedah</h5>
                    <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label class="font-weight-bold">Nama Dokter Beserta Gelar <span class="text-danger">*</span></label>
                        <input type="text" name="nama_dokter" class="form-control" placeholder="Contoh: dr. Moch. Fairuz Zahran, Sp.U" required>
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold">Spesialisasi</label>
                        <input type="text" name="spesialisasi" class="form-control" placeholder="Contoh: Spesialis Urologi">
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold">Divisi Bedah Terkait</label>
                        <select name="id_divisi" class="form-control">
                            <option value="">-- Pilih Divisi Bedah --</option>
                            <?php foreach ($divisis as $d): ?>
                            <option value="<?= $d['id'] ?>"><?= esc($d['nama_divisi']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold">Nomor HP / WhatsApp</label>
                        <input type="text" name="no_hp" class="form-control" placeholder="Contoh: 08123456789">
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
                    <h5 class="modal-title font-weight-bold"><i class="fas fa-edit mr-1"></i> Edit Dokter DPJP Bedah</h5>
                    <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label class="font-weight-bold">Nama Dokter Beserta Gelar <span class="text-danger">*</span></label>
                        <input type="text" name="nama_dokter" id="editNama" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold">Spesialisasi</label>
                        <input type="text" name="spesialisasi" id="editSpesialisasi" class="form-control">
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold">Divisi Bedah Terkait</label>
                        <select name="id_divisi" id="editDivisi" class="form-control">
                            <option value="">-- Pilih Divisi Bedah --</option>
                            <?php foreach ($divisis as $d): ?>
                            <option value="<?= $d['id'] ?>"><?= esc($d['nama_divisi']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold">Nomor HP / WhatsApp</label>
                        <input type="text" name="no_hp" id="editNoHp" class="form-control">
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
    function editDokter(data) {
        $('#formEdit').attr('action', '<?= site_url('master/dokter/update/') ?>' + data.id);
        $('#editNama').val(data.nama_dokter);
        $('#editSpesialisasi').val(data.spesialisasi);
        $('#editDivisi').val(data.id_divisi);
        $('#editNoHp').val(data.no_hp);
        $('#editStatus').val(data.status);
        $('#modalEdit').modal('show');
    }
</script>
<?= $this->endSection() ?>

