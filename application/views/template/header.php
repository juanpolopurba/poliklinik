<?php
unset($_SESSION['trxId']);
?>
<!DOCTYPE html>
<html lang="en">
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    <link rel="icon" href="<?= base_url() . "assets/img/E-CLINIC.png" ?>" type="image/gif">

    <!-- JS Jaitan -->
    <script src="<?= base_url('assets/js/script.js') ?>"></script>
    <script src="<?= base_url('assets/js/script.min.js') ?>"></script>
    <!-- JS Jaitan -->
    <!-- CSS Jaitan -->
    <link rel="stylesheet" type="text/css" href="<?= base_url('assets/css/style.css'); ?>">
    <!-- CSS Jaitan -->

    <!-- Bootstrap -->
    <script src="<?= base_url('/assets/bootstrap-5.2.3/js/bootstrap.bundle.min.js') ?>"></script>
    <link rel="stylesheet" href="<?= base_url('/assets/bootstrap-5.2.3/css/bootstrap.min.css') ?>">
    <!-- Bootstrap -->

    <!-- css-table-12 template -->
    <!-- <link rel="stylesheet" href="<?= base_url('/assets/css-table-12/css/owl.carousel.min.css') ?>"> -->
    <link rel="stylesheet" href="<?= base_url('/assets/css-table-12/css/stlye.css') ?>">
    <link rel="stylesheet" href="<?= base_url('/assets/css-table-12/fonts/icomoon/stlye.css') ?>">
    <script src="<?= base_url('/assets/css-table-12/js/main.js') ?>"></script>
    <script src="<?= base_url('/assets/css-table-12/js/popper.min.js') ?>"></script>
    <!-- <script src="<?= base_url('/assets/css-table-12/js/owl.carousel.min.js') ?>"></script> -->

    <!-- css-table-12 template -->

    <!-- Start DataTables -->
    <link rel="stylesheet" href="<?= base_url('/assets/datatables/css/jquery.dataTables.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('/assets/datatables/css/buttons.dataTables.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('/assets/datatables/css/style.css') ?>">
    <script src="<?= base_url('/assets/datatables/js/jquery-3.5.1.js') ?>"></script>
    <script src="<?= base_url('/assets/datatables/js/jquery.dataTables.min.js') ?>"></script>
    <script src="<?= base_url('/assets/datatables/js/dataTables.buttons.min.js') ?>"></script>
    <script src="<?= base_url('/assets/datatables/js/jszip.min.js') ?>"></script>
    <script src="<?= base_url('/assets/datatables/js/pdfmake.min.js') ?>"></script>
    <script src="<?= base_url('/assets/datatables/js/vfs_fonts.js') ?>"></script>
    <script src="<?= base_url('/assets/datatables/js/buttons.html5.min.js') ?>"></script>
    <script src="<?= base_url('/assets/datatables/js/buttons.print.min.js') ?>"></script>
    <!-- End DataTables -->

    <!-- Start sweetalert -->
    <script src="<?= base_url('/assets/sweetalert2-11.7.0/sweetalert2.all.min.js') ?>"></script>
    <!-- End sweetalert -->

    <!-- Start FontAwesome -->
    <link rel="stylesheet" href="<?= base_url('/assets/fontawesome-v4/css/all.min.css') ?>">
    <!-- End FontAwesome -->

    <!-- Start Tagify -->
    <script src="<?= base_url('/assets/tagify-v4.17.7/tagify.js') ?>"></script>
    <script src="<?= base_url('/assets/tagify-v4.17.7/tagify.polyfills.min.js') ?>"></script>
    <link href="<?= base_url('/assets/tagify-v4.17.7/tagify.css') ?>" rel="stylesheet" type="text/css" />
    <!-- End Tagify -->

    <!-- Start Flatpickr -->
    <link rel="stylesheet" href="<?= base_url('/assets/flatpickr/flatpickr.min.css') ?>">
    <script src="<?= base_url('/assets/flatpickr/flatpickr.js') ?>"></script>
    <!-- End Flatpickr -->

</head>

<body>
    <?php
    if ($this->uri->segment(2) == 'dashboardAntrian') : ?>
    <?php else : ?>
        <!-- Navbar Start -->
        <nav class="navbar navbar-expand-lg position-relative" style="background-color: #2A9D8F;">
            <div class="container-fluid">
                <img src="<?= base_url('assets/img/E-CLINIC.png'); ?>" alt="Logo" width="40" height="40" class="d-inline-block navbar-logo rounded">
                <?php if ($login['roleId'] == 'DOKTER') : ?>
                    <a class="navbar-brand ms-2" href="<?= base_url('home/dashboardDokter'); ?>">
                        E-KLINIK
                    </a>
                <?php elseif ($login['roleId'] == 'ADMIN' || $login['roleId'] == 'SUPERUSER') : ?>
                    <a class="navbar-brand ms-2" href="<?= base_url('home/dashboardUser'); ?>">
                        E-KLINIK
                    </a>
                <?php endif; ?>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarTogglerDemo02" aria-controls="navbarTogglerDemo02" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarTogglerDemo02">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <li class="nav-item dropdown">
                            <?php if ($login['roleId'] == 'ADMIN' || $login['roleId'] == 'SUPERUSER') : ?>
                                <a class="nav-link dropdown-toggle" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    Data Dasar
                                </a>
                            <?php endif; ?>
                            <ul class="nav-item dropdown-menu">
                                <?php if ($login['roleId'] == 'ADMIN') { ?>
                                    <!-- <li><a class="dropdown-item" href="<?= base_url('home/dataPasien'); ?>">Data Pasien</a></li> -->
                                    <li><a class="dropdown-item" href="<?= base_url('home/dataLaporan'); ?>">Data Diagnosa</a></li>
                                    <li><a class="dropdown-item" href="<?= base_url('home/dataObat'); ?>">Data Obat</a></li>
                                <?php } elseif ($login['roleId'] == 'SUPERUSER') { ?>
                                    <!-- <li><a class="dropdown-item" href=" <?= base_url('home/dataPasien'); ?>">Data Pasien</a></li> -->
                                    <li><a class="dropdown-item" href="<?= base_url('home/dataUser'); ?>">Data Petugas</a></li>
                                    <li><a class="dropdown-item" href=" <?= base_url('home/dataDokter'); ?>">Data Dokter</a></li>
                                    <li><a class="dropdown-item" href="<?= base_url('home/dataDiagnosa'); ?>">Data Diagnosa</a></li>
                                    <li><a class="dropdown-item" href=" <?= base_url('home/dataObat'); ?>">Data Obat</a></li>
                                    <li><a class="dropdown-item" href=" <?= base_url('home/dataUsermpp'); ?>">Data Karyawan</a></li>
                                <?php } else { ?>
                                    <li><a class="dropdown-item" href="#">TIDAK ADA AKSES</a></li>
                                <?php } ?>
                            </ul>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Data Laporan
                            </a>
                            <ul class="nav-item dropdown-menu">
                                <?php if ($login['roleId'] == 'ADMIN' || $login['roleId'] == 'SUPERUSER') : ?>
                                    <li class="nav-item">
                                        <a class="nav-link" href="<?= base_url('home/dataLaporan'); ?>">Data Laporan E-Clinic</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" href="<?= base_url('home/laporanBerobatLuar'); ?>">Data Laporan Berobat Luar</a>
                                    </li>
                                <?php elseif ($login['roleId'] == 'DOKTER') : ?>
                                    <a class="nav-link" href="<?= base_url('home/dataLaporan'); ?>">Data Laporan E-Clinic</a>
                                    <a class="nav-link" href="<?= base_url('home/laporanBerobatLuar'); ?>">Data Laporan Berobat Luar</a>
                                <?php endif; ?>
                            </ul>
                        </li>
                        <?php if ($login['roleId'] !== 'DOKTER') : ?>
                            <li class="nav-item">
                                <a class="nav-link" href="<?= base_url('home/dashboardAntrian'); ?>">List Pasien</a>
                            </li>
                        <?php endif ?>
                    </ul>
                    <div class="dropdown text-end">
                        <a href="#" class="d-block link-dark text-decoration-none dropdown" id="dropdownlogin" data-bs-toggle="dropdown" aria-expanded="false">
                            Selamat Datang,
                            <span class="fw-bold" style="color: #264653;">
                                <?= $login['nama']; ?></span>
                            <img src="<?= base_url('assets/img/user.png') ?>" alt="mdo" width="32" height="32" class="rounded-circle">
                        </a>
                        <ul class="dropdown-menu text-small" aria-labelledby="dropdownlogin">

                            <li><a class="dropdown-item" href="<?= base_url('/auth/logout') ?>">Sign out</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </nav>
        <!-- Navbar End -->
    <?php endif; ?>