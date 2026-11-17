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
        <!-- Alert Warning Duplikasi No RM & Tanggal Operasi -->
        <div id="alertDuplikat" class="alert alert-danger shadow-sm mb-4" style="display:none; border-left: 5px solid #dc3545; border-radius: 8px;">
            <div class="d-flex align-items-start">
                <div class="mr-3 text-danger pt-1">
                    <i class="fas fa-exclamation-triangle fa-2x"></i>
                </div>
                <div class="flex-grow-1">
                    <h6 class="font-weight-bold mb-1 text-danger">
                        <i class="fas fa-ban mr-1"></i> PERINGATAN: PASIEN SUDAH PERNAH DIDAFTARKAN PADA TANGGAL INI!
                    </h6>
                    <div id="textAlertDuplikat" class="small text-dark font-weight-normal mb-2"></div>
                    <span class="badge badge-danger font-weight-bold p-1"><i class="fas fa-times-circle mr-1"></i> Tidak dapat menggunakan No RM yang sama pada tanggal operasi yang sama!</span>
                </div>
            </div>
        </div>

        <form action="<?= site_url('jadwal/update/' . $jadwal['id']) ?>" method="POST" id="formEdit">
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

                <div class="form-group col-md-3" style="display: none;">
                    <label class="font-weight-bold small text-gray-700" >Jam Rencana Operasi</label>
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
                    <div class="input-group">
                        <input type="text" id="no_rm" name="no_rm" class="form-control" placeholder="Ketik No RM + Enter..." value="<?= old('no_rm', $jadwal['no_rm']) ?>" required autocomplete="off">
                        <div class="input-group-append">
                            <button class="btn btn-outline-primary" type="button" id="btnCariPasien" title="Cari Pasien di SIMRS (atau tekan Enter)">
                                <i class="fas fa-search" id="iconCariPasien"></i>
                            </button>
                        </div>
                    </div>
                    <small class="form-text text-muted" id="infoCariPasien"><i class="fas fa-keyboard text-info mr-1"></i>Tekan <b>Enter</b> untuk auto-fill dari SIMRS</small>
                    <div class="text-danger small font-weight-bold mt-1" id="errorNoRmDuplikat" style="display:none;"><i class="fas fa-exclamation-circle mr-1"></i> <span id="errorNoRmDuplikatText"></span></div>
                </div>

                <div class="form-group col-md-4">
                    <label class="font-weight-bold small text-gray-700">3. Nama Lengkap Pasien <span class="text-danger">*</span></label>
                    <input type="text" id="nama_pasien" name="nama_pasien" class="form-control" value="<?= old('nama_pasien', $jadwal['nama_pasien']) ?>" required>
                </div>

                <div class="form-group col-md-2">
                    <label class="font-weight-bold small text-gray-700">5. Umur Pasien <span class="text-danger">*</span></label>
                    <input type="text" id="umur" name="umur" class="form-control" value="<?= old('umur', $jadwal['umur']) ?>" required>
                </div>

                <div class="form-group col-md-3">
                    <label class="font-weight-bold small text-gray-700">6. Jenis Kelamin <span class="text-danger">*</span></label>
                    <select id="jenis_kelamin" name="jenis_kelamin" class="form-control" required>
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
                            <?= esc($r['nama_ruangan']) ?><?= !empty($r['gedung_lantai']) ? ' [' . esc($r['gedung_lantai']) . ']' : '' ?>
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
                        <input type="text" id="no_wa" name="no_wa" class="form-control" value="<?= old('no_wa', $jadwal['no_wa']) ?>">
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

<?= $this->section('scripts') ?>
<script>
$(document).ready(function() {
    let isDuplicate = false;
    const currentId = <?= (int) $jadwal['id'] ?>;

    function cekDuplikatPasien(callback) {
        const noRm = $('#no_rm').val().trim();
        const tanggalOperasi = $('input[name="tanggal_operasi"]').val();

        if (!noRm || !tanggalOperasi) {
            resetDuplikatWarning();
            if (typeof callback === 'function') callback(false);
            return;
        }

        $.ajax({
            url: '<?= site_url('jadwal/cek-duplikat') ?>',
            type: 'GET',
            data: {
                no_rm: noRm,
                tanggal_operasi: tanggalOperasi,
                exclude_id: currentId
            },
            dataType: 'json',
            success: function(res) {
                if (res.duplicate && res.data) {
                    isDuplicate = true;
                    showDuplikatWarning(res.message, res.data);
                    if (typeof callback === 'function') callback(true, res);
                } else {
                    isDuplicate = false;
                    resetDuplikatWarning();
                    if (typeof callback === 'function') callback(false, res);
                }
            },
            error: function() {
                if (typeof callback === 'function') callback(false);
            }
        });
    }

    function showDuplikatWarning(message, data) {
        $('#alertDuplikat').slideDown(300);
        let detailHtml = '<div class="alert alert-warning py-2 mb-2 text-dark font-weight-normal border">' +
            '<strong>Pasien:</strong> ' + (data.nama_pasien || '-') + ' (No RM: ' + data.no_rm + ')<br>' +
            '<strong>Tanggal Operasi:</strong> ' + data.tanggal_operasi + '<br>' +
            '<strong>Kode Booking:</strong> <code>' + data.kode_booking + '</code> | ' +
            '<strong>Status:</strong> <span class="badge badge-' + (data.status === 'BATAL' ? 'danger' : 'primary') + '">' + data.status + '</span>' +
            (data.keterangan_pembatalan ? '<br><span class="text-danger"><strong>Alasan Pembatalan:</strong> ' + data.keterangan_pembatalan + '</span>' : '') +
            '</div>';
        $('#textAlertDuplikat').html(detailHtml);

        $('#no_rm, input[name="tanggal_operasi"]').addClass('is-invalid');
        $('#errorNoRmDuplikat').show();
        $('#errorNoRmDuplikatText').text('No RM ini sudah pernah didaftarkan pada tanggal ' + data.tanggal_operasi + ' (Status: ' + data.status + ')');

        $('button[type="submit"]').prop('disabled', true).addClass('btn-secondary').removeClass('btn-primary')
                                  .attr('title', 'Tidak dapat memperbarui: No RM sudah terdaftar pada tanggal yang sama!');

        Swal.fire({
            icon: 'warning',
            title: 'Peringatan Duplikasi Jadwal!',
            html: '<div class="text-left font-weight-normal">' +
                  '<p class="mb-2">Pasien dengan Nomor RM <strong>' + data.no_rm + '</strong>' +
                  (data.nama_pasien ? ' (<strong>' + data.nama_pasien + '</strong>)' : '') +
                  ' sudah pernah didaftarkan jadwal operasi pada tanggal <strong>' + data.tanggal_operasi + '</strong>.</p>' +
                  '<div class="alert alert-warning py-2 mb-2 small">' +
                  '<strong>Kode Booking:</strong> ' + data.kode_booking + '<br>' +
                  '<strong>Status Saat Ini:</strong> <span class="badge badge-' + (data.status === 'BATAL' ? 'danger' : 'primary') + '">' + data.status + '</span>' +
                  (data.keterangan_pembatalan ? '<br><strong>Keterangan:</strong> ' + data.keterangan_pembatalan : '') +
                  '</div>' +
                  '<p class="text-danger mb-0 font-weight-bold small"><i class="fas fa-ban mr-1"></i> Tidak dapat menggunakan No RM yang sama pada tanggal operasi yang sama!</p>' +
                  '</div>',
            confirmButtonColor: '#d33',
            confirmButtonText: '<i class="fas fa-check mr-1"></i> Saya Mengerti'
        });
    }

    function resetDuplikatWarning() {
        $('#alertDuplikat').slideUp(200);
        $('#textAlertDuplikat').empty();
        $('#no_rm, input[name="tanggal_operasi"]').removeClass('is-invalid');
        $('#errorNoRmDuplikat').hide();
        $('#errorNoRmDuplikatText').empty();
        $('button[type="submit"]').prop('disabled', false).removeClass('btn-secondary').addClass('btn-primary').removeAttr('title');
    }

    $('input[name="tanggal_operasi"]').on('change', function() {
        cekDuplikatPasien();
    });

    $('#no_rm').on('change blur', function() {
        if ($(this).val().trim().length >= 3) {
            cekDuplikatPasien();
        }
    });

    function cariDataPasien() {
        const noRm = $('#no_rm').val().trim();
        if (!noRm) {
            $('#infoCariPasien').html('<span class="text-danger font-weight-bold"><i class="fas fa-exclamation-circle mr-1"></i>Ketik No RM terlebih dahulu!</span>');
            $('#no_rm').focus();
            return;
        }

        $('#iconCariPasien').removeClass('fa-search').addClass('fa-spinner fa-spin');
        $('#btnCariPasien').prop('disabled', true);
        $('#infoCariPasien').html('<span class="text-primary font-weight-bold"><i class="fas fa-spinner fa-spin mr-1"></i>Mencari data pasien di SIMRS...</span>');

        $.ajax({
            url: '<?= site_url('jadwal/cari-pasien') ?>',
            type: 'GET',
            data: { no_rm: noRm },
            dataType: 'json',
            success: function(res) {
                if (res.status === 'success' && res.data) {
                    const data = res.data;
                    $('#nama_pasien').val(data.nama_pasien);
                    $('#umur').val(data.umur);
                    if (data.jenis_kelamin) {
                        $('#jenis_kelamin').val(data.jenis_kelamin).trigger('change');
                    }
                    if (data.no_wa) {
                        $('#no_wa').val(data.no_wa);
                    }
                    if (data.no_rm && data.no_rm !== noRm) {
                        $('#no_rm').val(data.no_rm);
                    }

                    $('#infoCariPasien').html('<span class="text-success font-weight-bold"><i class="fas fa-check-circle mr-1"></i>Pasien ditemukan: ' + data.nama_pasien + ' (' + (data.umur ? data.umur + ' th, ' : '') + data.jenis_kelamin + ')</span>');

                    $('#nama_pasien, #umur, #jenis_kelamin, #no_wa').addClass('border-success text-success font-weight-bold');
                    setTimeout(function() {
                        $('#nama_pasien, #umur, #jenis_kelamin, #no_wa').removeClass('border-success text-success font-weight-bold');
                    }, 2500);

                    cekDuplikatPasien();
                    $('select[name="id_ruang"]').focus();
                } else {
                    $('#infoCariPasien').html('<span class="text-warning font-weight-bold"><i class="fas fa-exclamation-triangle mr-1"></i>' + (res.message || 'Data pasien tidak ditemukan di SIMRS') + '</span>');
                    cekDuplikatPasien();
                }
            },
            error: function(xhr) {
                let errMsg = 'Gagal mencari data pasien di SIMRS.';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errMsg = xhr.responseJSON.message;
                }
                $('#infoCariPasien').html('<span class="text-danger font-weight-bold"><i class="fas fa-times-circle mr-1"></i>' + errMsg + '</span>');
                cekDuplikatPasien();
            },
            complete: function() {
                $('#iconCariPasien').removeClass('fa-spinner fa-spin').addClass('fa-search');
                $('#btnCariPasien').prop('disabled', false);
            }
        });
    }

    // Enter pada No RM -> Trigger Auto Fill tanpa submit form
    $('#no_rm').on('keydown', function(e) {
        if (e.which === 13 || e.keyCode === 13) {
            e.preventDefault();
            cariDataPasien();
        }
    });

    // Klik tombol cari No RM
    $('#btnCariPasien').on('click', function(e) {
        e.preventDefault();
        cariDataPasien();
    });

    $('#formEdit').on('submit', function(e) {
        if (isDuplicate) {
            e.preventDefault();
            Swal.fire({
                icon: 'warning',
                title: 'Pembaruan Ditolak!',
                html: '<p class="text-danger font-weight-bold mb-0">Pasien dengan No RM ini sudah pernah didaftarkan pada tanggal operasi yang sama.<br>Silakan ganti tanggal atau periksa kembali data jadwal.</p>',
                confirmButtonColor: '#d33',
                confirmButtonText: 'Tutup & Periksa'
            });
            return false;
        }
    });
});
</script>
<?= $this->endSection() ?>

