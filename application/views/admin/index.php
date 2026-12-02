<?php $this->load->view('layouts/header_admin'); ?>

<section class="hero">
    <div class="hero-copy">
        <h1>Halo, <?= html_escape($this->session->userdata('username')); ?>. Hunian mana yang paling pas?</h1>
        <p>Dari <?= $jml_alternatif ?> residence dan <?= $jml_kriteria ?> kriteria, sistem menghitung bobot dengan AHP lalu mengurutkannya dengan SAW.</p>
        <a href="<?= base_url('Perhitungan/hasil'); ?>" class="btn btn-primary mr-2"><i class="fas fa-chart-line mr-1"></i> Lihat hasil</a>
        <?php if ($this->session->userdata('id_user_level') == '1'): ?>
            <a href="<?= base_url('Perhitungan'); ?>" class="btn btn-secondary">Tahapan perhitungan</a>
        <?php endif; ?>
    </div>
    <?php $this->load->view('layouts/ilustrasi'); ?>
</section>

<?php if ($this->session->userdata('id_user_level') == '1'): ?>
<div class="row">
    <?php
    $stat = [
        ['fa-home', $jml_alternatif, 'Residence', 'Alternatif'],
        ['fa-sliders-h', $jml_kriteria, 'Kriteria', 'Kriteria'],
        ['fa-layer-group', $jml_sub, 'Sub kriteria', 'Sub_Kriteria'],
        ['fa-user-cog', $jml_user, 'Pengguna', 'User'],
    ];
    foreach ($stat as $s): ?>
    <div class="col-xl-3 col-sm-6 mb-4">
        <div class="card h-100"><div class="card-body stat">
            <div class="stat-icon"><i class="fas <?= $s[0] ?>"></i></div>
            <div>
                <div class="stat-num"><?= $s[1] ?></div>
                <a class="stat-label" href="<?= base_url($s[3]); ?>"><?= $s[2] ?></a>
            </div>
        </div></div>
    </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<div class="card mb-4">
    <div class="card-header d-flex flex-wrap align-items-center justify-content-between">
        <h6><i class="fas fa-award"></i> Tiga rekomendasi teratas</h6>
        <span class="chip">CR AHP <?= number_format($cr, 4) ?> &middot; <?= $konsisten ? 'konsisten' : 'tidak konsisten' ?></span>
    </div>
    <div class="card-body">
        <?php $this->load->view('perhitungan/_podium', ['top' => $top]); ?>
    </div>
</div>

<?php $this->load->view('layouts/footer_admin'); ?>
