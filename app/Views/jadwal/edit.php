<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Edit Pemesanan Jadwal Operasi</h1>
        <p class="text-muted small mb-0">Perbarui data pemesanan kamar operasi untuk pasien: <strong><?= esc($jadwal['nama_pasien']) ?></strong></p>
    </div>
    <a href="<?= site_url('jadwal') ?>" class="btn btn-sm btn-secondary shadow-sm">
        <i class="fas fa-arrow-left fa-sm mr-1"></i> Kembali ke Daftar Jadwal
    </a>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-header py-3 bg-white border-bottom d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">
            <i class="fas fa-edit mr-1"></i> Formulir Edit Data Pemesanan
        </h6>
        <span class="badge badge-light border">Kode: <?= esc($jadwal['kode_booking']) ?></span>
    </div>
    <div class="card-body">
        <form action="<?= site_url('jadwal/update/' . $jadwal['id']) ?>" method="POST">
            <?= csrf_field() ?>

            <!-- Row 1: Program Operasi, Tanggal Operasi, Jam Operasi, Status -->
            <div class="form-row">
                <div class="form-group col-md-3">
                    <label class="font-weight-bold small text-gray-700">1. Program Operasi <span class="text-danger">*</span></label>
                    <select name="id_program" class="form-control select2" required>
                        <?php foreach ($programs as $p): ?>
                        <option value="<?= $p['id'] ?>" <?= (old('id_program', $jadwal['id_program']) == $p['id']) ? 'selected' : '' ?>>
                            <?= esc($p['nama_program']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group col-md-3">
                    <label class="font-weight-bold small text-gray-700">2. Tanggal Rencana Operasi <span class="text-danger">*</span></label>
                    <input type="date" name="tanggal_operasi" class="form-control" value="<?= old('tanggal_operasi', $jadwal['tanggal_operasi']) ?>" required>
                </div>

                <div class="form-group col-md-3">
                    <label class="font-weight-bold small text-gray-700">Jam Rencana Operasi</label>
                    <input type="time" name="jam_operasi" class="form-control" value="<?= old('jam_operasi', substr($jadwal['jam_operasi'] ?? '', 0, 5)) ?>">
                </div>

                <div class="form-group col-md-3">
                    <label class="font-weight-bold small text-gray-700">16. Status Operasi <span class="text-danger">*</span></label>
                    <select name="status" class="form-control">
                        <option value="TERJADWAL" <?= ($jadwal['status'] === 'TERJADWAL') ? 'selected' : '' ?>>TERJADWAL</option>
                        <option value="SELESAI" <?= ($jadwal['status'] === 'SELESAI') ? 'selected' : '' ?>>SELESAI</option>
                        <option value="BATAL" <?= ($jadwal['status'] === 'BATAL') ? 'selected' : '' ?>>BATAL</option>
                    </select>
                </div>
            </div>

            <hr class="my-3">
            <h6 class="font-weight-bold text-gray-700 mb-3"><i class="fas fa-user-injured text-info mr-1"></i> Identitas Pasien</h6>

            <!-- Row 2: No RM, Nama Pasien, Umur, Jenis Kelamin -->
            <div class="form-row">
                <div class="form-group col-md-3">
                    <label class="font-weight-bold small text-gray-700">4. Nomor RM (Rekam Medis) <span class="text-danger">*</span></label>
                    <input type="text" name="no_rm" class="form-control" value="<?= old('no_rm', $jadwal['no_rm']) ?>" required>
                </div>

                <div class="form-group col-md-4">
                    <label class="font-weight-bold small text-gray-700">3. Nama Lengkap Pasien <span class="text-danger">*</span></label>
                    <input type="text" name="nama_pasien" class="form-control" value="<?= old('nama_pasien', $jadwal['nama_pasien']) ?>" required>
                </div>

                <div class="form-group col-md-2">
                    <label class="font-weight-bold small text-gray-700">5. Umur Pasien <span class="text-danger">*</span></label>
                    <input type="text" name="umur" class="form-control" value="<?= old('umur', $jadwal['umur']) ?>" required>
                </div>

                <div class="form-group col-md-3">
                    <label class="font-weight-bold small text-gray-700">6. Jenis Kelamin <span class="text-danger">*</span></label>
                    <select name="jenis_kelamin" class="form-control" required>
                        <option value="LAKI - LAKI" <?= (old('jenis_kelamin', $jadwal['jenis_kelamin']) === 'LAKI - LAKI') ? 'selected' : '' ?>>LAKI - LAKI</option>
                        <option value="PEREMPUAN" <?= (old('jenis_kelamin', $jadwal['jenis_kelamin']) === 'PEREMPUAN') ? 'selected' : '' ?>>PEREMPUAN</option>
                    </select>
                </div>
            </div>

            <!-- Row 3: Ruang Perawat, Pembayaran, No WA -->
            <div class="form-row">
                <div class="form-group col-md-4">
                    <label class="font-weight-bold small text-gray-700">7. Ruang Perawat Asal <span class="text-danger">*</span></label>
                    <select name="id_ruang" class="form-control select2" required>
                        <?php foreach ($ruangans as $r): ?>
                        <option value="<?= $r['id'] ?>" <?= (old('id_ruang', $jadwal['id_ruang']) == $r['id']) ? 'selected' : '' ?>>
                            <?= esc($r['nama_ruangan']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group col-md-4">
                    <label class="font-weight-bold small text-gray-700">8. Cara Pembayaran / Jenis Pasien <span class="text-danger">*</span></label>
                    <select name="id_pembayaran" class="form-control select2" required>
                        <?php foreach ($jenisPasiens as $jp): ?>
                        <option value="<?= $jp['id'] ?>" <?= (old('id_pembayaran', $jadwal['id_pembayaran']) == $jp['id']) ? 'selected' : '' ?>>
                            <?= esc($jp['nama_jenis']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group col-md-4">
                    <label class="font-weight-bold small text-gray-700">15. Nomor WhatsApp / HP Pasien</label>
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fab fa-whatsapp text-success"></i></span>
                        </div>
                        <input type="text" name="no_wa" class="form-control" value="<?= old('no_wa', $jadwal['no_wa']) ?>">
                    </div>
                </div>
            </div>

            <hr class="my-3">
            <h6 class="font-weight-bold text-gray-700 mb-3"><i class="fas fa-stethoscope text-primary mr-1"></i> Data Medis & Tim Bedah</h6>

            <!-- Row 4: Diagnosa & Tindakan -->
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label class="font-weight-bold small text-gray-700">9. Diagnosa Pre Operasi <span class="text-danger">*</span></label>
                    <textarea name="diagnosa" class="form-control" rows="3" required><?= old('diagnosa', $jadwal['diagnosa']) ?></textarea>
                </div>

                <div class="form-group col-md-6">
                    <label class="font-weight-bold small text-gray-700">10. Tindakan Operasi <span class="text-danger">*</span></label>
                    <textarea name="tindakan" class="form-control" rows="3" required><?= old('tindakan', $jadwal['tindakan']) ?></textarea>
                </div>
            </div>

            <!-- Row 5: Kasus Infeksius, Divisi Bedah, DPJP Bedah, DPJP Anastesi -->
            <div class="form-row">
                <div class="form-group col-md-3">
                    <label class="font-weight-bold small text-gray-700">11. Kasus Bedah (Infeksius) <span class="text-danger">*</span></label>
                    <select name="id_kasus" class="form-control select2" required>
                        <?php foreach ($kasuses as $k): ?>
                        <option value="<?= $k['id'] ?>" <?= (old('id_kasus', $jadwal['id_kasus']) == $k['id']) ? 'selected' : '' ?>>
                            <?= esc($k['nama_kasus']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group col-md-3">
                    <label class="font-weight-bold small text-gray-700">12. Divisi Bedah <span class="text-danger">*</span></label>
                    <select name="id_divisi" class="form-control select2" required>
                        <?php foreach ($divisis as $d): ?>
                        <option value="<?= $d['id'] ?>" <?= (old('id_divisi', $jadwal['id_divisi']) == $d['id']) ? 'selected' : '' ?>>
                            <?= esc($d['nama_divisi']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group col-md-3">
                    <label class="font-weight-bold small text-gray-700">13. DPJP Bedah <span class="text-danger">*</span></label>
                    <select name="id_dokter" class="form-control select2" required>
                        <?php foreach ($dokters as $dok): ?>
                        <option value="<?= $dok['id'] ?>" <?= (old('id_dokter', $jadwal['id_dokter']) == $dok['id']) ? 'selected' : '' ?>>
                            <?= esc($dok['nama_dokter']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group col-md-3">
                    <label class="font-weight-bold small text-gray-700">14. DPJP Anastesi <span class="text-danger">*</span></label>
                    <select name="id_anastesi" class="form-control select2" required>
                        <?php foreach ($anastesis as $ans): ?>
                        <option value="<?= $ans['id'] ?>" <?= (old('id_anastesi', $jadwal['id_anastesi']) == $ans['id']) ? 'selected' : '' ?>>
                            <?= esc($ans['nama_dokter']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="d-flex justify-content-end mt-4 pt-3 border-top">
                <a href="<?= site_url('jadwal') ?>" class="btn btn-secondary mr-2">
                    <i class="fas fa-times mr-1"></i> Batal
                </a>
                <button type="submit" class="btn btn-primary px-4 font-weight-bold">
                    <i class="fas fa-save mr-1"></i> Perbarui Data Jadwal
                </button>
            </div>

        </form>
    </div>
</div>

<?= $this->endSection() ?>

