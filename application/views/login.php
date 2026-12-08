<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | SPK Residence</title>
    <link href="<?= base_url('assets/vendor/fontawesome-free/css/all.min.css'); ?>" rel="stylesheet">
    <link href="<?= base_url('assets/css/sb-admin-2.min.css'); ?>" rel="stylesheet">
    <link href="<?= base_url('assets/css/theme.css'); ?>" rel="stylesheet">
</head>
<body>
<main class="login-wrap">
    <section class="login-art">
        <div style="position:relative;z-index:2">
            <span class="residence-brand-mark" style="margin:0 0 1.2rem"><i class="fas fa-home"></i></span>
            <h2>Sistem Pemilihan Residence</h2>
            <p>Menentukan residence terbaik di Bogor dan sekitarnya dengan metode AHP dan SAW.</p>
        </div>
        <?php $this->load->view('layouts/ilustrasi'); ?>
    </section>

    <section class="login-form">
        <div class="login-card">
            <h1>Login</h1>
            <p class="muted mb-4">Silakan masuk dengan akun admin.</p>

            <?php $error = $this->session->flashdata('message'); if ($error): ?>
                <div class="alert alert-danger" role="alert"><?= html_escape($error); ?></div>
            <?php endif; ?>

            <form action="<?= site_url('Login/login'); ?>" method="post">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input required autocomplete="username" type="text" class="form-control" id="username" name="username" placeholder="Username">
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input required autocomplete="current-password" type="password" class="form-control" id="password" name="password" placeholder="Password">
                </div>
                <button class="btn btn-primary btn-block mt-4" type="submit"><i class="fas fa-sign-in-alt mr-1"></i> Login</button>
            </form>
            <p class="muted small mt-4 mb-0">Final Project SPK - Kelompok 7</p>
        </div>
    </section>
</main>
</body>
</html>
