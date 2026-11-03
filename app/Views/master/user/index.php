<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Master Pengguna & Hak Akses</h1>
        <p class="text-muted small mb-0">Kelola akun Admin (Akses CRUD Master & Pengaturan) dan User / Perawat (Pemesanan & Jadwal)</p>
    </div>
    <button type="button" class="btn btn-sm btn-primary shadow-sm" data-toggle="modal" data-target="#modalTambah">
        <i class="fas fa-user-plus fa-sm text-white-50 mr-1"></i> Tambah Pengguna Baru
    </button>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-header py-3 bg-white border-bottom">
        <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-users-cog mr-1"></i> Daftar Akun Pengguna</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover datatable" width="100%" cellspacing="0">
                <thead class="thead-light">
                    <tr>
                        <th width="5%">No</th>
                        <th>Username</th>
                        <th>Nama Lengkap</th>
                        <th>Role / Hak Akses</th>
                        <th>Email</th>
                        <th width="10%">Status</th>
                        <th width="15%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach ($users as $row): ?>
                    <tr>
                        <td class="text-center"><?= $no++ ?></td>
                        <td><code><?= esc($row['username']) ?></code></td>
                        <td><strong><?= esc($row['nama_lengkap']) ?></strong></td>
                        <td>
                            <?php if ($row['role'] === 'admin'): ?>
                                <span class="badge badge-danger px-2 py-1"><i class="fas fa-shield-alt mr-1"></i> ADMIN</span>
                            <?php else: ?>
                                <span class="badge badge-info px-2 py-1"><i class="fas fa-user mr-1"></i> USER</span>
                            <?php endif; ?>
                        </td>
                        <td><?= esc($row['email'] ?: '-') ?></td>
                        <td class="text-center">
                            <span class="badge badge-<?= ($row['is_active'] == 1) ? 'success' : 'secondary' ?>">
                                <?= ($row['is_active'] == 1) ? 'AKTIF' : 'NONAKTIF' ?>
                            </span>
                        </td>
                        <td class="text-center">
                            <button type="button" class="btn btn-sm btn-info" onclick='editUser(<?= json_encode($row) ?>)'>
                                <i class="fas fa-edit"></i> Edit
                            </button>
                            <?php if ($row['id'] != session()->get('user_id')): ?>
                            <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete('<?= site_url('master/users/delete/' . $row['id']) ?>', 'Yakin ingin menghapus user <?= esc(addslashes($row['username'])) ?>?')">
                                <i class="fas fa-trash"></i>
                            </button>
                            <?php endif; ?>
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
            <form action="<?= site_url('master/users/store') ?>" method="POST">
                <?= csrf_field() ?>
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title font-weight-bold"><i class="fas fa-user-plus mr-1"></i> Tambah Pengguna Baru</h5>
                    <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label class="font-weight-bold">Username <span class="text-danger">*</span></label>
                        <input type="text" name="username" class="form-control" placeholder="Contoh: petugas_ibs" required>
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold">Password <span class="text-danger">*</span></label>
                        <input type="password" name="password" class="form-control" placeholder="Minimal 4 karakter" required>
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" name="nama_lengkap" class="form-control" placeholder="Contoh: Ns. Siti Nurhaliza, S.Kep" required>
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold">Role / Hak Akses <span class="text-danger">*</span></label>
                        <select name="role" class="form-control" required>
                            <option value="user">User (Hanya Mengisi & Melihat Jadwal Operasi)</option>
                            <option value="admin">Admin (Akses Penuh CRUD Master Data & Sistem)</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold">Email</label>
                        <input type="email" name="email" class="form-control" placeholder="user@rumahsakit.local">
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold">Status Akun</label>
                        <select name="is_active" class="form-control">
                            <option value="1">Aktif</option>
                            <option value="0">Nonaktif</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary font-weight-bold">Simpan User</button>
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
                    <h5 class="modal-title font-weight-bold"><i class="fas fa-user-edit mr-1"></i> Edit Pengguna</h5>
                    <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label class="font-weight-bold">Username</label>
                        <input type="text" id="editUsername" class="form-control" readonly disabled>
                        <small class="text-muted">Username tidak dapat diubah</small>
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold">Password Baru</label>
                        <input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak ingin mengubah password">
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" name="nama_lengkap" id="editNama" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold">Role / Hak Akses <span class="text-danger">*</span></label>
                        <select name="role" id="editRole" class="form-control" required>
                            <option value="user">User (Hanya Mengisi & Melihat Jadwal Operasi)</option>
                            <option value="admin">Admin (Akses Penuh CRUD Master Data & Sistem)</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold">Email</label>
                        <input type="email" name="email" id="editEmail" class="form-control">
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold">Status Akun</label>
                        <select name="is_active" id="editActive" class="form-control">
                            <option value="1">Aktif</option>
                            <option value="0">Nonaktif</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-info font-weight-bold">Perbarui User</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    function editUser(data) {
        $('#formEdit').attr('action', '<?= site_url('master/users/update/') ?>' + data.id);
        $('#editUsername').val(data.username);
        $('#editNama').val(data.nama_lengkap);
        $('#editRole').val(data.role);
        $('#editEmail').val(data.email);
        $('#editActive').val(data.is_active);
        $('#modalEdit').modal('show');
    }
</script>
<?= $this->endSection() ?>

