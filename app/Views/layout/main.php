<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Aplikasi Pemesanan Jadwal Operasi Bedah Sentral">
    <meta name="author" content="Bedah Sentral RS">

    <title><?= esc($title ?? 'Sistem Pemesanan Jadwal Operasi') ?></title>

    <!-- Custom fonts for this template-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

    <!-- SB Admin 2 & Bootstrap 4 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/startbootstrap-sb-admin-2@4.1.4/css/sb-admin-2.min.css">
    
    <!-- DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap4.min.css">
    
    <!-- Select2 -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@ttskch/select2-bootstrap4-theme@1.5.2/dist/select2-bootstrap4.min.css">

    <style>
        body {
            font-size: 0.85rem;
        }
        .sidebar {
            background-color: #1a4d6e;
            background-image: linear-gradient(180deg, #163e59 10%, #0d2538 100%);
        }
        .sidebar .nav-item .nav-link {
            padding: 0.65rem 1rem;
            font-size: 0.82rem;
        }
        .sidebar-brand-icon {
            font-size: 1.4rem;
        }
        .card {
            border-radius: 0.5rem;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.1);
        }
        .card-header {
            background-color: #f8f9fc;
            border-bottom: 1px solid #e3e6f0;
        }
        .table thead th {
            vertical-align: middle;
            font-size: 0.74rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            white-space: nowrap;
        }
        .table tbody td {
            vertical-align: middle;
            font-size: 0.78rem;
        }
        .badge-role {
            font-size: 0.68rem;
            padding: 0.25rem 0.6rem;
            text-transform: uppercase;
        }
        /* Spreadsheet table styling matching the uploaded image */
        .table-operasi thead th, .table-spreadsheet thead th {
            background-color: #c9e8dc !important;
            color: #144e39 !important;
            border-color: #9eccbb !important;
            font-weight: 700;
            text-align: center;
            font-size: 0.70rem !important;
        }
        .table-operasi th, .table-operasi td, .table-spreadsheet th, .table-spreadsheet td {
            border-color: #e0e0e0;
            font-size: 0.74rem;
        }
        .badge-status-terjadwal {
            background-color: #e3f2fd;
            color: #0d47a1;
            border: 1px solid #90caf9;
        }
        .badge-status-selesai {
            background-color: #e8f5e9;
            color: #1b5e20;
            border: 1px solid #a5d6a7;
        }
        .badge-status-batal {
            background-color: #ffebee;
            color: #b71c1c;
            border: 1px solid #ef9a9a;
        }
    </style>
    <?= $this->renderSection('styles') ?>
</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <ul class="navbar-nav sidebar sidebar-dark accordion" id="accordionSidebar">

            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="<?= site_url('dashboard') ?>">
                <div class="sidebar-brand-icon">
                    <i class="fas fa-hospital-alt text-teal"></i>
                </div>
                <div class="sidebar-brand-text mx-2 text-left">
                    <span class="font-weight-bold" style="font-size: 1rem; letter-spacing: 0.5px;">BEDAH SENTRAL</span>
                    <div style="font-size: 0.65rem; color: #a5d8f7; text-transform: none;">Jadwal Operasi</div>
                </div>
            </a>

            <!-- Divider -->
            <hr class="sidebar-divider my-0">

            <!-- Nav Item - Dashboard -->
            <li class="nav-item <?= (uri_string() === 'dashboard') ? 'active' : '' ?>">
                <a class="nav-link" href="<?= site_url('dashboard') ?>">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider">
  <?php if (session()->get('role') === 'admin'): ?>
            <!-- Divider -->
           

            <!-- Heading -->
            <div class="sidebar-heading text-warning">
                Master Data (Admin)
            </div>

            <!-- Master Data Submenu -->
            <li class="nav-item <?= (strpos(uri_string(), 'master') === 0) ? 'active' : '' ?>">
                <a class="nav-link <?= (strpos(uri_string(), 'master') === 0) ? '' : 'collapsed' ?>" href="#" data-toggle="collapse" data-target="#collapseMaster"
                    aria-expanded="<?= (strpos(uri_string(), 'master') === 0) ? 'true' : 'false' ?>" aria-controls="collapseMaster">
                    <i class="fas fa-fw fa-database"></i>
                    <span>Kelola Master</span>
                </a>
                <div id="collapseMaster" class="collapse <?= (strpos(uri_string(), 'master') === 0) ? 'show' : '' ?>" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">Tabel Master:</h6>
                        <a class="collapse-item <?= (uri_string() === 'master/program') ? 'active font-weight-bold text-primary' : '' ?>" href="<?= site_url('master/program') ?>">
                            <i class="fas fa-procedures mr-1"></i> Program Operasi
                        </a>
                        <a class="collapse-item <?= (uri_string() === 'master/ruangan') ? 'active font-weight-bold text-primary' : '' ?>" href="<?= site_url('master/ruangan') ?>">
                            <i class="fas fa-door-open mr-1"></i> Ruangan Perawat
                        </a>
                        <a class="collapse-item <?= (uri_string() === 'master/jenispasien') ? 'active font-weight-bold text-primary' : '' ?>" href="<?= site_url('master/jenispasien') ?>">
                            <i class="fas fa-id-card mr-1"></i> Jenis Pasien / Bayar
                        </a>
                        <a class="collapse-item <?= (uri_string() === 'master/kasus') ? 'active font-weight-bold text-primary' : '' ?>" href="<?= site_url('master/kasus') ?>">
                            <i class="fas fa-biohazard mr-1"></i> Kasus Bedah
                        </a>
                        <a class="collapse-item <?= (uri_string() === 'master/divisi') ? 'active font-weight-bold text-primary' : '' ?>" href="<?= site_url('master/divisi') ?>">
                            <i class="fas fa-stethoscope mr-1"></i> Divisi Bedah
                        </a>
                        <a class="collapse-item <?= (uri_string() === 'master/dokter') ? 'active font-weight-bold text-primary' : '' ?>" href="<?= site_url('master/dokter') ?>">
                            <i class="fas fa-user-md mr-1"></i> DPJP Bedah
                        </a>
                        <a class="collapse-item <?= (uri_string() === 'master/anastesi') ? 'active font-weight-bold text-primary' : '' ?>" href="<?= site_url('master/anastesi') ?>">
                            <i class="fas fa-syringe mr-1"></i> DPJP Anastesi
                        </a>
                        <div class="collapse-divider"></div>
                        <h6 class="collapse-header">Pengguna:</h6>
                        <a class="collapse-item <?= (uri_string() === 'master/users') ? 'active font-weight-bold text-primary' : '' ?>" href="<?= site_url('master/users') ?>">
                            <i class="fas fa-users-cog mr-1"></i> Kelola User & Akses
                        </a>
                    </div>
                </div>
            </li>
            <hr class="sidebar-divider">
            <?php endif; ?>
 
            <!-- Heading -->
            <div class="sidebar-heading">
                Pelayanan Operasi
            </div>

            <!-- Nav Item - Jadwal Operasi -->
            <li class="nav-item <?= (uri_string() === 'jadwal') ? 'active' : '' ?>">
                <a class="nav-link" href="<?= site_url('jadwal') ?>">
                    <i class="fas fa-fw fa-calendar-check"></i>
                    <span>Jadwal Operasi</span>
                </a>
            </li>

            <!-- Nav Item - Form Pemesanan -->
            <li class="nav-item <?= (uri_string() === 'jadwal/create') ? 'active' : '' ?>">
                <a class="nav-link" href="<?= site_url('jadwal/create') ?>">
                    <i class="fas fa-fw fa-plus-circle text-success"></i>
                    <span>Pendaftaran Operasi</span>
                </a>
            </li>

            <!-- Nav Item - Laporan -->
            <li class="nav-item <?= (strpos(uri_string(), 'laporan') === 0) ? 'active' : '' ?>">
                <a class="nav-link" href="<?= site_url('laporan') ?>">
                    <i class="fas fa-fw fa-file-invoice text-warning"></i>
                    <span>Laporan & Analitik</span>
                </a>
            </li>

          
            <!-- Divider -->
            <hr class="sidebar-divider d-none d-md-block">

            <!-- Sidebar Toggler (Sidebar) -->
            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>

            <!-- Role Indicator Card -->
            <div class="sidebar-card d-none d-lg-flex bg-dark-50 p-2 my-2 mx-3 text-center rounded border border-secondary" style="background: rgba(255,255,255,0.08);">
                <i class="fas fa-user-shield text-info mb-1" style="font-size: 1.3rem;"></i>
                <p class="text-center mb-1 text-white" style="font-size: 0.75rem;">
                    Login sebagai:<br>
                    <strong><?= esc(session()->get('nama_lengkap')) ?></strong>
                </p>
                <span class="badge badge-<?= session()->get('role') === 'admin' ? 'danger' : 'info' ?> badge-role">
                    <?= session()->get('role') === 'admin' ? 'ADMINISTRATOR' : 'PELAYANAN' ?>
                    <?php if (!empty(session()->get('role_nm'))): ?>
                        <div class="small font-weight-normal text-light mt-1" style="font-size: 0.65rem; text-transform: uppercase;">
                            <?= esc(session()->get('role_nm')) ?>
                        </div>
                    <?php endif; ?>
                </span>
            </div>

        </ul>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow-sm">

                    <!-- Sidebar Toggle (Topbar) -->
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>

                    <!-- Topbar Title -->
                    <div class="d-none d-sm-inline-block form-inline mr-auto ml-md-2 my-2 my-md-0 mw-100">
                        <h6 class="m-0 font-weight-bold text-gray-800">
                            <i class="fas fa-clinic-medical text-primary mr-1"></i> Instalasi Bedah Sentral (IBS)
                            <span class="badge badge-light border ml-2 text-muted font-weight-normal">
                                <i class="far fa-calendar-alt mr-1"></i> <?= date('d M Y') ?>
                            </span>
                        </h6>
                    </div>

                    <!-- Topbar Navbar -->
                    <ul class="navbar-nav ml-auto">

                        <!-- Quick Add Surgery Button -->
                        <!-- <li class="nav-item my-auto mr-3">
                            <a href="<?= site_url('jadwal/create') ?>" class="btn btn-sm btn-primary shadow-sm">
                                <i class="fas fa-plus fa-sm text-white-50 mr-1"></i> Pesan Jadwal
                            </a>
                        </li> -->

                        <div class="topbar-divider d-none d-sm-block"></div>

                        <!-- Nav Item - User Information -->
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="mr-2 d-none d-lg-inline text-gray-600 small">
                                    <strong><?= esc(session()->get('nama_lengkap')) ?></strong>
                                    <span class="badge badge-<?= session()->get('role') === 'admin' ? 'danger' : 'info' ?> ml-1">
                                        <?= session()->get('role') === 'admin' ? 'ADMIN MASTER' : 'PELAYANAN' ?>
                                    </span>
                                </span>
                                <div class="img-profile rounded-circle bg-primary text-white d-flex align-items-center justify-content-center" style="width: 35px; height: 35px; font-weight: bold;">
                                    <?= strtoupper(substr(session()->get('nama_lengkap') ?? 'U', 0, 1)) ?>
                                </div>
                            </a>
                            <!-- Dropdown - User Information -->
                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="userDropdown">
                                <div class="dropdown-header text-center font-weight-bold text-dark">
                                    <?= esc(session()->get('nama_lengkap')) ?>
                                    <div class="small text-muted font-weight-normal">
                                        <?= esc(session()->get('username')) ?> 
                                        (<?= session()->get('role') === 'admin' ? 'Admin Master' : 'Pelayanan' ?><?= !empty(session()->get('role_nm')) ? ' - ' . esc(session()->get('role_nm')) : '' ?>)
                                    </div>
                                </div>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="<?= site_url('jadwal') ?>">
                                    <i class="fas fa-calendar-check fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Jadwal Operasi
                                </a>
                                <a class="dropdown-item" href="<?= site_url('laporan') ?>">
                                    <i class="fas fa-file-invoice fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Laporan Harian
                                </a>
                                <?php if (session()->get('role') === 'admin'): ?>
                                <a class="dropdown-item" href="<?= site_url('master/users') ?>">
                                    <i class="fas fa-cogs fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Manajemen User
                                </a>
                                <?php endif; ?>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item text-danger" href="#" data-toggle="modal" data-target="#logoutModal">
                                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-danger"></i>
                                    Logout
                                </a>
                            </div>
                        </li>

                    </ul>

                </nav>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Flash Messages -->
                    <?php if (session()->getFlashdata('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                        <i class="fas fa-check-circle mr-1"></i> <?= session()->getFlashdata('success') ?>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <?php endif; ?>

                    <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                        <i class="fas fa-exclamation-triangle mr-1"></i> <?= session()->getFlashdata('error') ?>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <?php endif; ?>

                    <?php if (session()->getFlashdata('errors')): ?>
                    <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                        <strong><i class="fas fa-exclamation-circle mr-1"></i> Terdapat kesalahan validasi:</strong>
                        <ul class="mb-0 mt-1 pl-3">
                            <?php foreach (session()->getFlashdata('errors') as $error): ?>
                            <li><?= esc($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <?php endif; ?>

                    <!-- Page Body Render Section -->
                    <?= $this->renderSection('content') ?>

                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
            <footer class="sticky-footer bg-white border-top">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Aplikasi Pemesanan Jadwal Operasi &copy; <?= date('Y') ?> - Sistem Informasi Kamar Bedah Sentral</span>
                    </div>
                </div>
            </footer>
            <!-- End of Footer -->

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- Logout Modal-->
    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title font-weight-bold" id="exampleModalLabel"><i class="fas fa-sign-out-alt mr-1"></i> Konfirmasi Logout</h5>
                    <button class="close text-white" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">Apakah Anda yakin ingin mengakhiri sesi dan keluar dari sistem pemesanan jadwal operasi?</div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Batal</button>
                    <a class="btn btn-danger" href="<?= site_url('logout') ?>">Logout</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Core Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-easing/1.4.1/jquery.easing.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/startbootstrap-sb-admin-2@4.1.4/js/sb-admin-2.min.js"></script>

    <!-- DataTables -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap4.min.js"></script>

    <!-- Select2 -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@2.9.4/dist/Chart.min.js"></script>

    <script>
        $(document).ready(function() {
            // Initialize Select2 elements
            $('.select2').select2({
                theme: 'bootstrap4',
                width: '100%'
            });

            // Initialize default DataTables
            $('.datatable').DataTable({
                language: {
                    search: "Cari:",
                    lengthMenu: "Tampilkan _MENU_ data",
                    info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                    infoEmpty: "Menampilkan 0 sampai 0 dari 0 data",
                    infoFiltered: "(disaring dari _MAX_ total data)",
                    zeroRecords: "Tidak ada data yang cocok ditemukan",
                    paginate: {
                        first: "Awal",
                        last: "Akhir",
                        next: "Berikutnya",
                        previous: "Sebelumnya"
                    }
                }
            });
        });

        // Global confirmation for delete
        function confirmDelete(url, message = 'Data yang dihapus tidak dapat dikembalikan!') {
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: message,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = url;
                }
            });
        }
    </script>

    <?= $this->renderSection('scripts') ?>
</body>
</html>

