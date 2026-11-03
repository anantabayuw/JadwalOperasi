<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title><?= esc($title ?? 'Login - Jadwal Operasi') ?></title>
    
    <!-- Custom fonts -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/startbootstrap-sb-admin-2@4.1.4/css/sb-admin-2.min.css">

    <style>
        body {
            background: linear-gradient(135deg, #163e59 0%, #0d2538 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .card-login {
            border-radius: 1rem;
            overflow: hidden;
            box-shadow: 0 1rem 3rem rgba(0, 0, 0, 0.275) !important;
            border: none;
        }
        .bg-login-hero {
            background: linear-gradient(135deg, #0f766e 0%, #115e59 100%);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            color: #ffffff;
            padding: 2.5rem;
            text-align: center;
        }
        .btn-primary {
            background-color: #0f766e;
            border-color: #0f766e;
        }
        .btn-primary:hover {
            background-color: #115e59;
            border-color: #115e59;
        }
    </style>
</head>

<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-xl-9 col-lg-10 col-md-11">
            <div class="card card-login o-hidden shadow-lg my-5">
                <div class="card-body p-0">
                    <div class="row no-gutters">
                        <!-- Left Hospital Info Panel -->
                        <div class="col-lg-5 bg-login-hero d-none d-lg-flex">
                            <i class="fas fa-hospital-alt mb-3" style="font-size: 4rem;"></i>
                            <h3 class="font-weight-bold mb-1">KAMAR BEDAH</h3>
                            <h5 class="text-light mb-3 font-weight-normal">Instalasi Bedah Sentral</h5>
                            <p class="small text-white-50 mb-4">
                                Sistem Informasi Pemesanan Jadwal Operasi & Manajemen Pelayanan Bedah
                            </p>
                            <div class="border-top border-white-50 pt-3 w-100 small text-white-50">
                                <div><i class="fas fa-check-circle mr-1 text-success"></i> Manajemen Master Data</div>
                                <div><i class="fas fa-check-circle mr-1 text-success"></i> Pemesanan Jadwal Operasi</div>
                                <div><i class="fas fa-check-circle mr-1 text-success"></i> Laporan & Rekapitulasi Kasus</div>
                            </div>
                        </div>

                        <!-- Right Login Form -->
                        <div class="col-lg-7 p-4 p-md-5">
                            <div class="text-center mb-4">
                                <h1 class="h4 text-gray-900 font-weight-bold">Selamat Datang!</h1>
                                <p class="text-muted small">Silakan masuk menggunakan akun Admin atau User</p>
                            </div>

                            <?php if (session()->getFlashdata('error')): ?>
                            <div class="alert alert-danger py-2 px-3 small">
                                <i class="fas fa-exclamation-circle mr-1"></i> <?= session()->getFlashdata('error') ?>
                            </div>
                            <?php endif; ?>

                            <?php if (session()->getFlashdata('success')): ?>
                            <div class="alert alert-success py-2 px-3 small">
                                <i class="fas fa-check-circle mr-1"></i> <?= session()->getFlashdata('success') ?>
                            </div>
                            <?php endif; ?>

                            <form action="<?= site_url('login') ?>" method="POST" class="user">
                                <?= csrf_field() ?>
                                <div class="form-group mb-3">
                                    <label class="small font-weight-bold text-gray-700">Username</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text bg-light border-right-0"><i class="fas fa-user text-muted"></i></span>
                                        </div>
                                        <input type="text" name="username" id="usernameInput" class="form-control border-left-0" 
                                               placeholder="Masukkan username Anda..." value="<?= old('username') ?>" required autofocus>
                                    </div>
                                </div>
                                
                                <div class="form-group mb-4">
                                    <label class="small font-weight-bold text-gray-700">Password</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text bg-light border-right-0"><i class="fas fa-lock text-muted"></i></span>
                                        </div>
                                        <input type="password" name="password" id="passwordInput" class="form-control border-left-0" 
                                               placeholder="Masukkan password Anda..." required>
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-primary btn-block font-weight-bold py-2 shadow-sm">
                                    <i class="fas fa-sign-in-alt mr-1"></i> Masuk ke Sistem
                                </button>
                            </form>

                            <hr class="my-4">

                            <!-- Quick Demo Login Buttons -->
                            <div class="text-center">
                                <p class="small text-muted mb-2 font-weight-bold">Akun Demo Cepat:</p>
                                <div class="d-flex justify-content-center">
                                    <button type="button" class="btn btn-sm btn-outline-danger mr-2" onclick="setLogin('admin', 'admin123')">
                                        <i class="fas fa-shield-alt mr-1"></i> Admin (admin / admin123)
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-info" onclick="setLogin('perawat', 'user123')">
                                        <i class="fas fa-user-nurse mr-1"></i> User (perawat / user123)
                                    </button>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function setLogin(username, password) {
        document.getElementById('usernameInput').value = username;
        document.getElementById('passwordInput').value = password;
    }
</script>

</body>
</html>

