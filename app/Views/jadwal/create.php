<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <div>
        <h3 class="h4 mb-0 text-gray-800 font-weight-bold">PENDAFTARAN OPERASI ELEKTIF INSTALASI BEDAH SENTRAL</h3>
        <p class="text-muted small mb-0">Input data registrasi pemesanan jadwal kamar operasi Instalasi Bedah Sentral</p>
    </div>
    <a href="<?= site_url('jadwal') ?>" class="btn btn-sm btn-secondary shadow-sm">
        <i class="fas fa-arrow-left fa-sm mr-1"></i> Kembali ke Daftar Jadwal
    </a>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-header py-3 bg-white border-bottom">
        <h6 class="m-0 font-weight-bold text-primary">
            <i class="fas fa-file-medical mr-1"></i> Data Pasien & Jadwal Operasi
        </h6>
    </div>
    <div class="card-body">
        <form action="<?= site_url('jadwal/store') ?>" method="POST" id="formPemesanan">
            <?= csrf_field() ?>

            <!-- Row 1: Program Operasi, Tanggal Operasi, Jam Operasi -->
            <div class="form-row">
                <div class="form-group col-md-4">
                    <label class="font-weight-bold small text-gray-700">1. Program Operasi <span class="text-danger">*</span></label>
                    <select name="id_program" class="form-control select2" required>
                        <option value="">-- Pilih Program Operasi --</option>
                        <?php foreach ($programs as $p): ?>
                        <option value="<?= $p['id'] ?>" <?= (old('id_program') == $p['id']) ? 'selected' : (($p['nama_program'] === 'ELEKTIF') ? 'selected' : '') ?>>
                            <?= esc($p['nama_program']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group col-md-4">
                    <label class="font-weight-bold small text-gray-700">2. Tanggal Rencana Operasi <span class="text-danger">*</span></label>
                    <input type="date" name="tanggal_operasi" class="form-control" value="<?= old('tanggal_operasi', date('Y-m-d', strtotime('+1 day'))) ?>" required>
                </div>

                <div class="form-group col-md-4">
                    <label class="font-weight-bold small text-gray-700">Jam Rencana Operasi (Opsional)</label>
                    <input type="time" name="jam_operasi" class="form-control" value="<?= old('jam_operasi', '08:00') ?>">
                    <small class="form-text text-muted">Contoh: 08:00, 10:30, 13:00</small>
                </div>
            </div>

            <hr class="my-3">
            <h6 class="font-weight-bold text-gray-700 mb-3"><i class="fas fa-user-injured text-info mr-1"></i> Identitas Pasien</h6>

            <!-- Row 2: No RM, Nama Pasien, Umur, Jenis Kelamin -->
            <div class="form-row">
                <div class="form-group col-md-3">
                    <label class="font-weight-bold small text-gray-700">4. Nomor RM (Rekam Medis) <span class="text-danger">*</span></label>
                    <input type="text" name="no_rm" class="form-control" placeholder="Contoh: 00434214" value="<?= old('no_rm') ?>" required>
                </div>

                <div class="form-group col-md-4">
                    <label class="font-weight-bold small text-gray-700">3. Nama Lengkap Pasien <span class="text-danger">*</span></label>
                    <input type="text" name="nama_pasien" class="form-control" placeholder="Contoh: Tn. Saiman / An. Muchsin" value="<?= old('nama_pasien') ?>" required>
                </div>

                <div class="form-group col-md-2">
                    <label class="font-weight-bold small text-gray-700">5. Umur Pasien <span class="text-danger">*</span></label>
                    <input type="text" name="umur" class="form-control" placeholder="Contoh: 50 tahun" value="<?= old('umur') ?>" required>
                </div>

                <div class="form-group col-md-3">
                    <label class="font-weight-bold small text-gray-700">6. Jenis Kelamin <span class="text-danger">*</span></label>
                    <select name="jenis_kelamin" class="form-control" required>
                        <option value="LAKI - LAKI" <?= (old('jenis_kelamin') === 'LAKI - LAKI') ? 'selected' : '' ?>>LAKI - LAKI</option>
                        <option value="PEREMPUAN" <?= (old('jenis_kelamin') === 'PEREMPUAN') ? 'selected' : '' ?>>PEREMPUAN</option>
                    </select>
                </div>
            </div>

            <!-- Row 3: Ruang Perawat, Pembayaran, No WA -->
            <div class="form-row">
                <div class="form-group col-md-4">
                    <label class="font-weight-bold small text-gray-700">7. Ruang Perawat Asal <span class="text-danger">*</span></label>
                    <select name="id_ruang" class="form-control select2" required>
                        <option value="">-- Pilih Ruang Perawat --</option>
                        <?php foreach ($ruangans as $r): ?>
                        <option value="<?= $r['id'] ?>" <?= (old('id_ruang') == $r['id']) ? 'selected' : '' ?>>
                            <?= esc($r['nama_ruangan']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group col-md-4">
                    <label class="font-weight-bold small text-gray-700">8. Cara Pembayaran / Jenis Pasien <span class="text-danger">*</span></label>
                    <select name="id_pembayaran" class="form-control select2" required>
                        <option value="">-- Pilih Cara Pembayaran --</option>
                        <?php foreach ($jenisPasiens as $jp): ?>
                        <option value="<?= $jp['id'] ?>" <?= (old('id_pembayaran') == $jp['id']) ? 'selected' : (($jp['nama_jenis'] === 'BPJS') ? 'selected' : '') ?>>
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
                        <input type="text" name="no_wa" class="form-control" placeholder="Contoh: 085640741382" value="<?= old('no_wa') ?>">
                    </div>
                </div>
            </div>

            <hr class="my-3">
            <h6 class="font-weight-bold text-gray-700 mb-3"><i class="fas fa-stethoscope text-primary mr-1"></i> Data Medis & Tim Bedah</h6>

            <!-- Row 4: Diagnosa & Tindakan Operasi -->
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label class="font-weight-bold small text-gray-700">9. Diagnosa Pre Operasi <span class="text-danger">*</span></label>
                    <textarea name="diagnosa" class="form-control" rows="3" placeholder="Masukkan diagnosa pre operasi..." required><?= old('diagnosa') ?></textarea>
                </div>

                <div class="form-group col-md-6">
                    <label class="font-weight-bold small text-gray-700">10. Tindakan Operasi <span class="text-danger">*</span></label>
                    <textarea name="tindakan" class="form-control" rows="3" placeholder="Masukkan rencana tindakan operasi..." required><?= old('tindakan') ?></textarea>
                </div>
            </div>

            <!-- Row 5: Kasus Infeksius, Divisi Bedah, DPJP Bedah, DPJP Anastesi -->
            <div class="form-row">
                <div class="form-group col-md-3">
                    <label class="font-weight-bold small text-gray-700">11. Kasus Bedah (Infeksius) <span class="text-danger">*</span></label>
                    <select name="id_kasus" class="form-control select2" required>
                        <option value="">-- Pilih Kasus --</option>
                        <?php foreach ($kasuses as $k): ?>
                        <option value="<?= $k['id'] ?>" <?= (old('id_kasus') == $k['id']) ? 'selected' : (($k['nama_kasus'] === 'NON INFEKSIUS') ? 'selected' : '') ?>>
                            <?= esc($k['nama_kasus']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group col-md-3">
                    <label class="font-weight-bold small text-gray-700">12. Divisi Bedah <span class="text-danger">*</span></label>
                    <select name="id_divisi" class="form-control select2" required>
                        <option value="">-- Pilih Divisi Bedah --</option>
                        <?php foreach ($divisis as $d): ?>
                        <option value="<?= $d['id'] ?>" <?= (old('id_divisi') == $d['id']) ? 'selected' : '' ?>>
                            <?= esc($d['nama_divisi']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group col-md-3">
                    <label class="font-weight-bold small text-gray-700">13. DPJP Bedah (Dokter Operator) <span class="text-danger">*</span></label>
                    <select name="id_dokter" class="form-control select2" required>
                        <option value="">-- Pilih DPJP Bedah --</option>
                        <?php foreach ($dokters as $dok): ?>
                        <option value="<?= $dok['id'] ?>" <?= (old('id_dokter') == $dok['id']) ? 'selected' : '' ?>>
                            <?= esc($dok['nama_dokter']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group col-md-3">
                    <label class="font-weight-bold small text-gray-700">14. DPJP Anastesi <span class="text-danger">*</span></label>
                    <select name="id_anastesi" class="form-control select2" required>
                        <option value="">-- Pilih DPJP Anastesi --</option>
                        <?php foreach ($anastesis as $ans): ?>
                        <option value="<?= $ans['id'] ?>" <?= (old('id_anastesi') == $ans['id']) ? 'selected' : '' ?>>
                            <?= esc($ans['nama_dokter']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <!-- Waktu Pemesanan (Auto timestamp) -->
            <input type="hidden" name="jam_pemesanan" value="<?= date('Y-m-d H:i:s') ?>">

            <div class="d-flex justify-content-end mt-4 pt-3 border-top">
                <a href="<?= site_url('jadwal') ?>" class="btn btn-secondary mr-2">
                    <i class="fas fa-times mr-1"></i> Batal
                </a>
                <button type="submit" class="btn btn-primary px-4 font-weight-bold">
                    <i class="fas fa-save mr-1"></i> Simpan Pemesanan Jadwal Operasi
                </button>
            </div>

        </form>
    </div>
</div>

<?= $this->endSection() ?>

