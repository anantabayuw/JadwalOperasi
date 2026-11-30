<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Dashboard Jadwal Operasi</h1>
        <p class="text-muted small mb-0">Ringkasan aktivitas pemesanan kamar operasi dan statistik pelayanan bedah</p>
    </div>
    <div>
        <a href="<?= site_url('jadwal/create') ?>" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm mr-2">
            <i class="fas fa-plus fa-sm text-white-50 mr-1"></i> Pesan Jadwal Baru
        </a>
        <a href="<?= site_url('jadwal') ?>" class="d-none d-sm-inline-block btn btn-sm btn-success shadow-sm">
            <i class="fas fa-calendar-alt fa-sm text-white-50 mr-1"></i> Lihat Jadwal Lengkap
        </a>
    </div>
</div>

<!-- Statistics Cards Row -->
<div class="row">

    <!-- Total Operasi Card -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Pemesanan Operasi</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= number_format($stats['total_operasi']) ?> Pasien</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-procedures fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Operasi Hari Ini Card -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-info shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Operasi Hari Ini</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= number_format($stats['operasi_hari_ini']) ?> Pasien</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-calendar-day fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Terjadwal Card -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Operasi Terjadwal</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= number_format($stats['terjadwal']) ?> Pasien</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-clock fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Batal Card -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-danger shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Dibatalkan</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= number_format($stats['batal']) ?> Pasien</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-ban fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="row">
    <!-- Kasus Chart -->
    <div class="col-xl-5 col-lg-6 mb-4">
        <div class="card shadow mb-4 h-100">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-chart-pie mr-1"></i> Proporsi Kasus Bedah</h6>
            </div>
            <div class="card-body">
                <div class="chart-pie pt-2 pb-2">
                    <canvas id="kasusChart" height="230"></canvas>
                </div>
                <hr>
                <div class="small text-muted text-center">
                    Klasifikasi Kasus Infeksius, Non-Infeksius, dan TBC di Kamar Operasi
                </div>
            </div>
        </div>
    </div>

    <!-- Divisi Chart -->
    <div class="col-xl-7 col-lg-6 mb-4">
        <div class="card shadow mb-4 h-100">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-chart-bar mr-1"></i> Operasi Berdasarkan Divisi Bedah</h6>
            </div>
            <div class="card-body">
                <div class="chart-bar">
                    <canvas id="divisiChart" height="150"></canvas>
                </div>
                <hr>
                <div class="small text-muted text-center">
                    Frekuensi jadwal operasi berdasarkan divisi spesialisasi
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Latest Surgical Schedules -->
<!-- <div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">
            <i class="fas fa-list-alt mr-1"></i> Jadwal Operasi Terkini
        </h6>
        <a href="<?= site_url('jadwal') ?>" class="btn btn-sm btn-outline-primary">
            Lihat Semua Jadwal <i class="fas fa-arrow-right ml-1"></i>
        </a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-striped mb-0">
                <thead class="thead-light">
                    <tr>
                        <th>Tgl Operasi</th>
                        <th>Program</th>
                        <th>Nama Pasien</th>
                        <th>No. RM</th>
                        <th>Ruangan</th>
                        <th>Tindakan Operasi</th>
                        <th>Divisi Bedah</th>
                        <th>DPJP Bedah</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($latestJadwal)): ?>
                    <tr>
                        <td colspan="9" class="text-center py-4 text-muted">Belum ada data jadwal operasi.</td>
                    </tr>
                    <?php else: ?>
                        <?php foreach ($latestJadwal as $row): ?>
                        <tr>
                            <td><strong><?= date('d/m/Y', strtotime($row['tanggal_operasi'])) ?></strong></td>
                            <td><span class="badge badge-info"><?= esc($row['nama_program']) ?></span></td>
                            <td>
                                <strong><?= esc($row['nama_pasien']) ?></strong>
                                <div class="small text-muted"><?= esc($row['umur']) ?> | <?= esc($row['jenis_kelamin']) ?></div>
                            </td>
                            <td><code><?= esc($row['no_rm']) ?></code></td>
                            <td><span class="badge badge-secondary"><?= esc($row['nama_ruangan']) ?></span></td>
                            <td><?= esc($row['tindakan']) ?></td>
                            <td><span class="badge badge-light border text-dark"><?= esc($row['nama_divisi']) ?></span></td>
                            <td><small class="font-weight-bold"><?= esc($row['nama_dokter_bedah']) ?></small></td>
                            <td>
                                <?php if ($row['status'] === 'TERJADWAL'): ?>
                                    <span class="badge badge-status-terjadwal px-2 py-1"><i class="fas fa-clock mr-1"></i> Terjadwal</span>
                                <?php elseif ($row['status'] === 'SELESAI'): ?>
                                    <span class="badge badge-status-selesai px-2 py-1"><i class="fas fa-check-circle mr-1"></i> Selesai</span>
                                <?php else: ?>
                                    <span class="badge badge-status-batal px-2 py-1"><i class="fas fa-times-circle mr-1"></i> Batal</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div> -->

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    // Kasus Pie Chart
    var kasusLabels = <?= json_encode(array_column($stats['kasus'], 'nama_kasus')) ?>;
    var kasusData = <?= json_encode(array_column($stats['kasus'], 'total')) ?>;

    var ctxPie = document.getElementById("kasusChart");
    var myPieChart = new Chart(ctxPie, {
        type: 'doughnut',
        data: {
            labels: kasusLabels,
            datasets: [{
                data: kasusData,
                backgroundColor: ['#1cc88a', '#e74a3b', '#f6c23e', '#36b9cc', '#4e73df'],
                hoverBackgroundColor: ['#17a673', '#be2617', '#dda20a', '#2c9faf', '#2e59d9'],
                hoverBorderColor: "rgba(234, 236, 244, 1)",
            }],
        },
        options: {
            maintainAspectRatio: false,
            tooltips: {
                backgroundColor: "rgb(255,255,255)",
                bodyFontColor: "#858796",
                borderColor: '#dddfeb',
                borderWidth: 1,
                xPadding: 15,
                yPadding: 15,
                displayColors: false,
                caretPadding: 10,
            },
            legend: {
                display: true,
                position: 'bottom'
            },
            cutoutPercentage: 70,
        },
    });

    // Divisi Bar Chart
    var divisiLabels = <?= json_encode(array_column($stats['divisi'], 'nama_divisi')) ?>;
    var divisiData = <?= json_encode(array_column($stats['divisi'], 'total')) ?>;

    var ctxBar = document.getElementById("divisiChart");
    var myBarChart = new Chart(ctxBar, {
        type: 'bar',
        data: {
            labels: divisiLabels,
            datasets: [{
                label: "Jumlah Operasi",
                backgroundColor: "#4e73df",
                hoverBackgroundColor: "#2e59d9",
                borderColor: "#4e73df",
                data: divisiData,
            }],
        },
        options: {
            maintainAspectRatio: false,
            layout: {
                padding: { left: 10, right: 25, top: 25, bottom: 0 }
            },
            scales: {
                xAxes: [{
                    gridLines: { display: false, drawBorder: false },
                    ticks: { maxTicksLimit: 10 }
                }],
                yAxes: [{
                    ticks: {
                        min: 0,
                        stepSize: 1,
                        padding: 10,
                    },
                    gridLines: {
                        color: "rgb(234, 236, 244)",
                        zeroLineColor: "rgb(234, 236, 244)",
                        drawBorder: false,
                        borderDash: [2],
                        zeroLineBorderDash: [2]
                    }
                }],
            },
            legend: { display: false },
        }
    });
</script>
<?= $this->endSection() ?>

