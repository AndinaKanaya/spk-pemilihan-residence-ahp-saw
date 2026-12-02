
<?php
if ($this->session->userdata('status') !== 'Logged') {
    redirect('login');
    return;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <meta name="description" content="Sistem Pendukung Keputusan Pemilihan Residence menggunakan metode AHP dan SAW">
    <meta name="author" content="Residence Decision Support System">

    <title>Residence | Sistem Pendukung Keputusan</title>

    <!-- Font Awesome -->
    <link href="<?= base_url('assets/vendor/fontawesome-free/css/all.min.css'); ?>" rel="stylesheet">

    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap / SB Admin -->
    <link href="<?= base_url('assets/css/sb-admin-2.min.css'); ?>" rel="stylesheet">
    <link href="<?= base_url('assets/vendor/datatables/dataTables.bootstrap4.min.css'); ?>" rel="stylesheet">

    <link href="<?= base_url('assets/css/theme.css'); ?>" rel="stylesheet">
</head>

<body id="page-top">

<div id="wrapper">

    <!-- SIDEBAR -->
    <ul class="navbar-nav residence-sidebar sidebar sidebar-dark accordion"
        id="accordionSidebar">

        <!-- BRAND -->
        <a class="sidebar-brand d-flex flex-column align-items-center justify-content-center"
           href="<?= base_url('Login/home'); ?>">

            <div class="residence-brand-mark">
                <i class="fas fa-home"></i>
            </div>

            <span class="residence-brand-name">Residence</span>
            <span class="residence-brand-caption">Pemilihan hunian dengan AHP &amp; SAW</span>
        </a>

        <hr class="sidebar-divider my-0">

        <!-- DASHBOARD -->
        <li class="nav-item <?php if($page=='Dashboard'){echo 'active';} ?>">
            <a class="nav-link" href="<?= base_url('Login/home'); ?>">
                <i class="fas fa-fw fa-th-large"></i>
                <span>Dashboard</span>
            </a>
        </li>

        <hr class="sidebar-divider">

        <div class="sidebar-heading">
            Pengelolaan data
        </div>

        <!-- ADMIN MASTER DATA -->
        <?php if($this->session->userdata('id_user_level') == '1'): ?>

        <li class="nav-item <?php if($page=='Kriteria'){echo 'active';} ?>">
            <a class="nav-link" href="<?= base_url('Kriteria'); ?>">
                <i class="fas fa-fw fa-sliders-h"></i>
                <span>Data Kriteria</span>
            </a>
        </li>

        <li class="nav-item <?php if($page=='Sub Kriteria'){echo 'active';} ?>">
            <a class="nav-link" href="<?= base_url('Sub_Kriteria'); ?>">
                <i class="fas fa-fw fa-layer-group"></i>
                <span>Data Sub Kriteria</span>
            </a>
        </li>

        <li class="nav-item <?php if($page=='Alternatif'){echo 'active';} ?>">
            <a class="nav-link" href="<?= base_url('Alternatif'); ?>">
                <i class="fas fa-fw fa-home"></i>
                <span>Data Residence</span>
            </a>
        </li>

        <li class="nav-item <?php if($page=='Penilaian'){echo 'active';} ?>">
            <a class="nav-link" href="<?= base_url('Penilaian'); ?>">
                <i class="fas fa-fw fa-clipboard-list"></i>
                <span>Data Penilaian</span>
            </a>
        </li>

        <li class="nav-item <?php if($page=='Perhitungan'){echo 'active';} ?>">
            <a class="nav-link" href="<?= base_url('Perhitungan'); ?>">
                <i class="fas fa-fw fa-calculator"></i>
                <span>Perhitungan AHP-SAW</span>
            </a>
        </li>

        <li class="nav-item <?php if($page=='Hasil'){echo 'active';} ?>">
            <a class="nav-link" href="<?= base_url('Perhitungan/hasil'); ?>">
                <i class="fas fa-fw fa-chart-line"></i>
                <span>Hasil Perangkingan</span>
            </a>
        </li>

        <li class="nav-item <?php if($page=='Sensitivitas'){echo 'active';} ?>">
            <a class="nav-link" href="<?= base_url('Sensitivitas'); ?>">
                <i class="fas fa-fw fa-sliders-h"></i>
                <span>Analisis Sensitivitas</span>
            </a>
        </li>

        <?php endif; ?>

        <!-- USER LEVEL 2 -->
        <?php if($this->session->userdata('id_user_level') == '2'): ?>

        <li class="nav-item <?php if($page=='Hasil'){echo 'active';} ?>">
            <a class="nav-link" href="<?= base_url('Perhitungan/hasil'); ?>">
                <i class="fas fa-fw fa-chart-line"></i>
                <span>Hasil Perangkingan</span>
            </a>
        </li>

        <?php endif; ?>

        <hr class="sidebar-divider">

        <div class="sidebar-heading">
            Pengaturan akun
        </div>

        <?php if($this->session->userdata('id_user_level') == '1'): ?>

        <li class="nav-item <?php if($page=='User'){echo 'active';} ?>">
            <a class="nav-link" href="<?= base_url('User'); ?>">
                <i class="fas fa-fw fa-users-cog"></i>
                <span>Data Pengguna</span>
            </a>
        </li>

        <?php endif; ?>

        <li class="nav-item <?php if($page=='Profile'){echo 'active';} ?>">
            <a class="nav-link" href="<?= base_url('Profile'); ?>">
                <i class="fas fa-fw fa-user-circle"></i>
                <span>Profil Saya</span>
            </a>
        </li>

        <hr class="sidebar-divider d-none d-md-block">

        <div class="text-center d-none d-md-inline">
            <button class="rounded-circle border-0" id="sidebarToggle"></button>
        </div>

    </ul>
    <!-- END SIDEBAR -->


    <!-- CONTENT WRAPPER -->
    <div id="content-wrapper" class="d-flex flex-column">

        <div id="content">

            <!-- TOPBAR -->
            <nav class="navbar navbar-expand navbar-light residence-topbar topbar mb-4 static-top shadow-sm">

                <button id="sidebarToggleTop"
                        class="btn btn-link d-md-none rounded-circle mr-3">
                    <i class="fa fa-bars"></i>
                </button>

                <span class="d-none d-sm-inline-block text-muted small">
                    Sistem Pendukung Keputusan Pemilihan Residence
                </span>

                <ul class="navbar-nav ml-auto">

                    <li class="nav-item dropdown no-arrow">

                        <a class="nav-link dropdown-toggle"
                           href="#"
                           id="userDropdown"
                           role="button"
                           data-toggle="dropdown"
                           aria-haspopup="true"
                           aria-expanded="false">

                            <span class="text-uppercase mr-2 d-none d-lg-inline text-gray-600 small">
                                <?= html_escape($this->session->userdata('username')); ?>
                            </span>

                            <img src="<?= base_url('assets/img/user.png'); ?>"
                                 class="img-profile rounded-circle"
                                 alt="User Profile">
                        </a>

                        <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                             aria-labelledby="userDropdown">

                            <a class="dropdown-item" href="<?= base_url('Profile'); ?>">
                                <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                                Profil Saya
                            </a>

                            <div class="dropdown-divider"></div>

                            <a class="dropdown-item" href="#"
                               data-toggle="modal"
                               data-target="#logoutModal">

                                <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                Logout
                            </a>

                        </div>
                    </li>

                </ul>

            </nav>
            <!-- END TOPBAR -->

            <div class="container-fluid">
                <?php if ($this->session->flashdata('pesan_error') && is_string($this->session->flashdata('pesan_error')) && strpos($this->session->flashdata('pesan_error'), '<') === false): ?>
                    <div class="alert alert-danger"><?= html_escape($this->session->flashdata('pesan_error')); ?></div>
                <?php endif; ?>
