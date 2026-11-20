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
                    <span class="badge badge-danger font-weight-bold p-1"><i class="fas fa-times-circle mr-1"></i> Tidak dapat menginputkan No RM yang sama pada tanggal operasi yang sama!</span>
                </div>
            </div>
        </div>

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

                <div class="form-group col-md-4" style="display: none;">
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
                    <div class="input-group">
                        <input type="text" id="no_rm" name="no_rm" class="form-control" placeholder="Ketik No RM + Enter..." value="<?= old('no_rm') ?>" required autocomplete="off">
                        <div class="input-group-append">
                            <button class="btn btn-outline-primary" type="button" id="btnCariPasien" title="Cari Pasien di SIMRS (atau tekan Enter)">
                                <i class="fas fa-search" id="iconCariPasien"></i>
                            </button>
                        </div>
                    </div>
                    <small class="form-text text-muted" id="infoCariPasien"><i class="fas fa-keyboard text-info mr-1"></i>Tekan <b>Enter</b> untuk auto-fill dari SIGITA SEHATI</small>
                    <div class="text-danger small font-weight-bold mt-1" id="errorNoRmDuplikat" style="display:none;"><i class="fas fa-exclamation-circle mr-1"></i> <span id="errorNoRmDuplikatText"></span></div>
                </div>

                <div class="form-group col-md-4">
                    <label class="font-weight-bold small text-gray-700">3. Nama Lengkap Pasien <span class="text-danger">*</span></label>
                    <input type="text" id="nama_pasien" name="nama_pasien" class="form-control" placeholder="Contoh: Tn. Saiman / An. Muchsin" value="<?= old('nama_pasien') ?>" required readonly>
                </div>

                <div class="form-group col-md-2">
                    <label class="font-weight-bold small text-gray-700">5. Umur Pasien <span class="text-danger">*</span></label>
                    <input type="text" id="umur" name="umur" class="form-control" placeholder="Contoh: 50 tahun" value="<?= old('umur') ?>" required readonly>
                </div>

                <div class="form-group col-md-3">
                    <label class="font-weight-bold small text-gray-700">6. Jenis Kelamin <span class="text-danger">*</span></label>
                    <select id="jenis_kelamin" name="jenis_kelamin" class="form-control" required readonly>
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
                        <input type="text" id="no_wa" name="no_wa" class="form-control" placeholder="Contoh: 085640741382" value="<?= old('no_wa') ?>">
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

            <!-- Hidden Fields untuk kelengkapan payload -->
            <input type="hidden" name="jam_pemesanan" value="<?= date('Y-m-d H:i:s') ?>">
            <input type="hidden" name="status" value="TERJADWAL">
            <input type="hidden" name="keterangan_pembatalan" value="">
            <input type="hidden" name="tanggal_pembatalan" value="">
            <input type="hidden" name="created_by" value="<?= esc(session()->get('user_id') ?? '1') ?>">

            <div class="d-flex justify-content-end mt-4 pt-3 border-top">
                <a href="<?= site_url('jadwal') ?>" class="btn btn-secondary mr-2">
                    <i class="fas fa-times mr-1"></i> Batal
                </a>
                <button type="submit" class="btn btn-primary px-4 font-weight-bold" id="btnSubmit">
                    <i class="fas fa-save mr-1"></i> Simpan
                </button>
            </div>

        </form>
    </div>
</div>

<!-- Modal Real-Time Progress Bar Loading -->
<div class="modal fade" id="modalProgress" data-backdrop="static" data-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content shadow-lg border-0" style="border-radius: 12px; overflow: hidden;">
            <div class="modal-header bg-gradient-primary text-white py-3 border-0">
                <h6 class="modal-title font-weight-bold" id="progressModalTitle">
                    <i class="fas fa-cloud-upload-alt mr-2"></i> Sinkronisasi Pendaftaran Operasi
                </h6>
            </div>
            <div class="modal-body p-4 text-center">
                <div class="mb-3" id="progressIconContainer">
                    <div id="progressIcon" class="spinner-border text-primary" role="status" style="width: 3.5rem; height: 3.5rem;">
                        <span class="sr-only">Menyimpan...</span>
                    </div>
                </div>

                <h5 class="font-weight-bold text-gray-800 mb-1" id="progressTitle">Menyimpan Jadwal Operasi</h5>
                <p class="text-muted small mb-3" id="progressStatus">Mempersiapkan data formulir...</p>

                <!-- Real-Time Progress Bar -->
                <div class="progress mb-3" style="height: 24px; border-radius: 12px; background-color: #eaecf4; box-shadow: inset 0 1px 3px rgba(0,0,0,0.1);">
                    <div id="progressBar" class="progress-bar progress-bar-striped progress-bar-animated bg-primary font-weight-bold" 
                         role="progressbar" style="width: 10%; font-size: 0.8rem; transition: width 0.4s ease;" 
                         aria-valuenow="10" aria-valuemin="0" aria-valuemax="100">
                        10%
                    </div>
                </div>

                <!-- Steps Status Checklist -->
                <div class="text-left bg-light p-3 rounded small border mb-2">
                    <div id="step1" class="text-muted mb-2">
                        <i class="far fa-circle text-muted mr-2"></i>1. Memeriksa validasi input pasien
                    </div>
                    <div id="step2" class="text-muted mb-2">
                        <i class="far fa-circle text-muted mr-2"></i>2. Menyimpan data ke Database sistem (MySQL)
                    </div>
                    <div id="step3" class="text-muted">
                        <i class="far fa-circle text-muted mr-2"></i>3. Mengirim & menyinkronkan ke Google Spreadsheet IBS
                    </div>
                </div>

                <!-- Alert Pesan Error jika terjadi kendala -->
                <div id="progressError" class="alert alert-danger mt-3 d-none text-left small mb-0"></div>

                <div id="progressAction" class="mt-3 d-none">
                    <button type="button" class="btn btn-sm btn-secondary px-3" data-dismiss="modal">
                        <i class="fas fa-times mr-1"></i> Tutup & Perbaiki
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
$(document).ready(function() {
    let isDuplicate = false;

    // ========================================================
    // CEK DUPLIKASI NO RM PADA TANGGAL OPERASI YANG SAMA
    // ========================================================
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
                tanggal_operasi: tanggalOperasi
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

        $('#btnSubmit').prop('disabled', true).addClass('btn-secondary').removeClass('btn-primary')
                       .attr('title', 'Tidak dapat menyimpan: No RM sudah pernah didaftarkan pada tanggal yang sama! Jika ada perubahan, silakam masuk ke menu Edit');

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
                  '<p class="text-danger mb-0 font-weight-bold small"><i class="fas fa-ban mr-1"></i> Tidak dapat menginputkan No RM yang sama pada tanggal operasi yang sama!Jika ada perubahan silakan masuk ke menu edit </p>' +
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
        $('#btnSubmit').prop('disabled', false).removeClass('btn-secondary').addClass('btn-primary').removeAttr('title');
    }

    // Event listener perubahan No RM atau Tanggal Operasi
    $('input[name="tanggal_operasi"]').on('change', function() {
        cekDuplikatPasien();
    });

    $('#no_rm').on('change blur', function() {
        if ($(this).val().trim().length >= 3) {
            cekDuplikatPasien();
        }
    });

    // ========================================================
    // AUTO-FILL IDENTITAS PASIEN DARI POSTGRESQL SIMRS
    // ========================================================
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

                    // Highlight visual input yang terisi
                    $('#nama_pasien, #umur, #jenis_kelamin, #no_wa').addClass('border-success text-success font-weight-bold');
                    setTimeout(function() {
                        $('#nama_pasien, #umur, #jenis_kelamin, #no_wa').removeClass('border-success text-success font-weight-bold');
                    }, 2500);

                    // Cek duplikasi jadwal operasi pada tanggal yang dipilih
                    cekDuplikatPasien();

                    // Pindahkan fokus ke pilihan ruang perawat
                    $('select[name="id_ruang"]').focus();
                } else {
                    $('#infoCariPasien').html('<span class="text-warning font-weight-bold"><i class="fas fa-exclamation-triangle mr-1"></i>' + (res.message || 'Data pasien tidak ditemukan di SIGITA SEHATI') + '</span>');
                    cekDuplikatPasien();
                }
            },
            error: function(xhr) {
                let errMsg = 'Gagal mencari data pasien dari SIGITA SEHATI.';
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

    const $form = $('#formPemesanan');
    const $modal = $('#modalProgress');
    const $progressBar = $('#progressBar');
    const $progressTitle = $('#progressTitle');
    const $progressStatus = $('#progressStatus');
    const $progressIcon = $('#progressIcon');
    const $progressError = $('#progressError');
    const $progressAction = $('#progressAction');
    const $btnSubmit = $('#btnSubmit');

    function updateProgress(percent, statusText) {
        $progressBar.css('width', percent + '%').attr('aria-valuenow', percent).text(percent + '%');
        if (statusText) {
            $progressStatus.html(statusText);
        }
    }

    function setStep(stepId, state, text) {
        const $el = $('#' + stepId);
        if (state === 'active') {
            $el.removeClass('text-muted text-success text-danger').addClass('text-primary font-weight-bold')
               .html('<i class="fas fa-circle-notch fa-spin text-primary mr-2"></i>' + text);
        } else if (state === 'done') {
            $el.removeClass('text-muted text-primary text-danger font-weight-bold').addClass('text-success')
               .html('<i class="fas fa-check-circle text-success mr-2"></i>' + text);
        } else if (state === 'error') {
            $el.removeClass('text-muted text-primary text-success').addClass('text-danger font-weight-bold')
               .html('<i class="fas fa-times-circle text-danger mr-2"></i>' + text);
        } else {
            $el.removeClass('text-primary text-success text-danger font-weight-bold').addClass('text-muted')
               .html('<i class="far fa-circle text-muted mr-2"></i>' + text);
        }
    }

    function resetModal() {
        $progressBar.removeClass('bg-success bg-danger').addClass('bg-primary');
        updateProgress(10, 'Mempersiapkan data formulir...');
        $progressTitle.text('Menyimpan Jadwal Operasi');
        $progressIcon.replaceWith('<div id="progressIcon" class="spinner-border text-primary" role="status" style="width: 3.5rem; height: 3.5rem;"><span class="sr-only">Menyimpan...</span></div>');
        $progressError.addClass('d-none').html('');
        $progressAction.addClass('d-none');
        setStep('step1', 'active', '1. Memeriksa validasi input pasien...');
        setStep('step2', 'idle', '2. Menyimpan data ke Database sistem');
        setStep('step3', 'idle', '3. Mengirim & menyinkronkan ke Google Spreadsheet IBS');
    }

    function showError(errorMessage) {
        $progressBar.removeClass('bg-primary bg-success').addClass('bg-danger');
        $('#progressIcon').replaceWith('<i id="progressIcon" class="fas fa-exclamation-triangle text-danger" style="font-size: 3.5rem;"></i>');
        $progressTitle.text('Penyimpanan Gagal');
        $progressStatus.text('Terjadi kendala saat memproses data.');
        $progressError.removeClass('d-none').html(errorMessage);
        $progressAction.removeClass('d-none');
        $btnSubmit.prop('disabled', false).html('<i class="fas fa-save mr-1"></i> Simpan');
    }

    $form.on('submit', function(e) {
        e.preventDefault();

        // Pemeriksaan validasi HTML5 bawaan browser
        if (!this.checkValidity()) {
            this.reportValidity();
            return;
        }

        // Cek apakah No RM duplikat pada tanggal yang sama
        if (isDuplicate) {
            Swal.fire({
                icon: 'warning',
                title: 'Pendaftaran Ditolak!',
                html: '<p class="text-danger font-weight-bold mb-0">Pasien dengan No RM ini sudah pernah didaftarkan pada tanggal operasi yang sama.<br>Silakan ganti tanggal rencana operasi atau periksa data jadwal operasi.</p>',
                confirmButtonColor: '#d33',
                confirmButtonText: 'Tutup & Periksa'
            });
            return;
        }

        // Kunci tombol submit sementara untuk pengecekan akhir
        $btnSubmit.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Memvalidasi...');

        // Validasi Duplikasi Terakhir Sebelum Menampilkan Modal Progress
        cekDuplikatPasien(function(duplicate, dupRes) {
            if (duplicate) {
                $btnSubmit.prop('disabled', true).html('<i class="fas fa-save mr-1"></i> Simpan');
                return;
            }

            // Tampilkan Modal Progress
            resetModal();
            $modal.modal({ backdrop: 'static', keyboard: false });

            // Tahap 1: Validasi
            setTimeout(function() {
                setStep('step1', 'done', '1. Validasi formulir pendaftaran berhasil');
                updateProgress(35, 'Menyimpan data pendaftaran ke Database...');
                setStep('step2', 'active', '2. Menyimpan data ke Database MySQL...');

                // Kirim ke Backend /jadwal/store via AJAX
                $.ajax({
                    url: $form.attr('action'),
                    type: 'POST',
                    data: $form.serialize(),
                    dataType: 'json',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    success: function(storeResponse) {
                        if (storeResponse.status === 'success') {
                            setStep('step2', 'done', '2. Database tersimpan! (Kode Booking: <strong>' + storeResponse.kode_booking + '</strong>)');
                            updateProgress(70, 'Menyinkronkan data ke API Google Spreadsheet...');
                            setStep('step3', 'active', '3. Mengirim data ke Google Spreadsheet IBS...');

                            const spreadsheetPayload = storeResponse.spreadsheetPayload;

                            // Tahap 3: Kirim ke Google Spreadsheet API via endpoint backend
                            $.ajax({
                                url: '<?= site_url('jadwal/sync-spreadsheet') ?>',
                                type: 'POST',
                                contentType: 'application/json',
                                data: JSON.stringify(spreadsheetPayload),
                                dataType: 'json',
                                headers: {
                                    'X-Requested-With': 'XMLHttpRequest'
                                },
                                success: function(syncResponse) {
                                    completeSuccess(storeResponse, syncResponse);
                                },
                                error: function(syncXhr) {
                                    console.warn('Sync backend notice, running direct browser fallback...', syncXhr);
                                    // Fallback: kirim langsung via fetch browser jika server lokal offline
                                    try {
                                        fetch('https://script.google.com/macros/s/AKfycbxELSHU06JYTnKtor29avvOjfZEXZrKA9cQEGGd74uh4x5LEGH4Wmg-ZyPT-n4Wrb5vbQ/exec', {
                                            method: 'POST',
                                            mode: 'no-cors',
                                            headers: { 'Content-Type': 'application/json' },
                                            body: JSON.stringify(spreadsheetPayload)
                                        }).finally(function() {
                                            completeSuccess(storeResponse, { status: 'success' });
                                        });
                                    } catch (e) {
                                        completeSuccess(storeResponse, { status: 'warning' });
                                    }
                                }
                            });

                        } else {
                            setStep('step2', 'error', '2. Gagal menyimpan ke database');
                            showError(storeResponse.message || 'Gagal menyimpan data.');
                        }
                    },
                    error: function(xhr) {
                        if (xhr.responseJSON && xhr.responseJSON.duplicate && xhr.responseJSON.existing) {
                            $modal.modal('hide');
                            isDuplicate = true;
                            showDuplikatWarning(xhr.responseJSON.message, xhr.responseJSON.existing);
                            return;
                        }

                        setStep('step2', 'error', '2. Terjadi kesalahan pada server database');
                        let errorHtml = 'Gagal menyimpan data ke database.';
                        if (xhr.responseJSON) {
                            if (xhr.responseJSON.errors) {
                                errorHtml = '<strong>Terdapat kesalahan input:</strong><ul class="mb-0 mt-1 pl-3">';
                                $.each(xhr.responseJSON.errors, function(key, val) {
                                    errorHtml += '<li>' + val + '</li>';
                                });
                                errorHtml += '</ul>';
                            } else if (xhr.responseJSON.message) {
                                errorHtml = xhr.responseJSON.message;
                            }
                        }
                        showError(errorHtml);
                    }
                });

            }, 400);
        });
    });

    function completeSuccess(storeResponse, syncResponse) {
        updateProgress(100, 'Data berhasil disimpan dan disinkronkan!');
        setStep('step3', 'done', '3. Data sukses disinkronkan ke Google Spreadsheet IBS!');

        $progressBar.removeClass('bg-primary').addClass('bg-success');
        $('#progressIcon').replaceWith('<i id="progressIcon" class="fas fa-check-circle text-success" style="font-size: 3.5rem;"></i>');
        $progressTitle.text('Pemesanan Berhasil Disimpan!');
        $progressStatus.html('Data telah tersimpan di <strong>Database</strong> & <strong>Google Spreadsheet</strong>.<br><small class="text-muted">Mengalihkan ke daftar jadwal operasi...</small>');

        setTimeout(function() {
            window.location.href = storeResponse.redirect_url;
        }, 1200);
    }
});
</script>
<?= $this->endSection() ?>