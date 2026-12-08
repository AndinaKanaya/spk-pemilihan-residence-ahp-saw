<?php $this->load->view('layouts/header_admin'); ?>
<?php
$pct = function ($r) { return ($r > 0 ? '+' : '') . round($r * 100) . '%'; };
$k = $kriteria[$terpilih];
?>
<div class="page-head">
    <div>
        <h1>Analisis Sensitivitas</h1>
        <p>Menguji perubahan peringkat saat bobot satu kriteria diubah, dengan total bobot tetap 1.</p>
    </div>
</div>

<?php if (!$konsisten): ?>
    <div class="alert alert-warning">CR AHP belum konsisten (lebih dari 0,1). Hasil di bawah masih memakai bobot yang sekarang.</div>
<?php endif; ?>

<div class="card mb-4" id="uji">
    <div class="card-header"><h6><i class="fas fa-vial"></i> Uji bobot sendiri</h6></div>
    <div class="card-body">
        <p class="muted small mb-3">Pilih satu kriteria, lalu isi bobot barunya. Bobot kriteria lain menyesuaikan otomatis dan totalnya tetap 1.</p>
        <form method="get" action="<?= base_url('Sensitivitas'); ?>#uji" class="form-inline mb-3">
            <label for="kc" class="mr-2">Kriteria</label>
            <select name="kc" id="kc" class="form-control mr-3 mb-2">
                <?php foreach ($kriteria as $idx => $kr): ?>
                    <option value="<?= $idx ?>" <?= ($kustom && $kustom['kc'] == $idx) ? 'selected' : '' ?>><?= html_escape($kr->kode_kriteria . ' - ' . $kr->keterangan) ?></option>
                <?php endforeach ?>
            </select>
            <label for="wb" class="mr-2">Bobot baru</label>
            <input type="text" inputmode="decimal" name="wb" id="wb" class="form-control mr-3 mb-2" style="width:110px" placeholder="0,30" value="<?= $kustom ? html_escape(str_replace('.', ',', (string) $kustom['wb'])) : '' ?>" required>
            <button type="submit" class="btn btn-primary mb-2">Hitung</button>
        </form>
        <div class="mb-2 small muted">Contoh skenario:
            <a class="chip" href="<?= base_url('Sensitivitas?kc=0&wb=0.40#uji'); ?>">S1 Harga 0,40</a>
            <a class="chip" href="<?= base_url('Sensitivitas?kc=0&wb=0.30#uji'); ?>">S2 Harga 0,30</a>
            <a class="chip" href="<?= base_url('Sensitivitas?kc=0&wb=0.20#uji'); ?>">S3 Harga 0,20</a>
            <a class="chip" href="<?= base_url('Sensitivitas?kc=2&wb=0.30#uji'); ?>">S4 Fasilitas 0,30</a>
            <a class="chip" href="<?= base_url('Sensitivitas?kc=1&wb=0.40#uji'); ?>">S5 Lokasi 0,40</a>
        </div>

        <?php if ($pesan): ?><div class="alert alert-danger mt-3 mb-0"><?= html_escape($pesan) ?></div><?php endif; ?>

        <?php if ($kustom): ?>
        <hr>
        <div class="row">
            <div class="col-lg-5 mb-3">
                <table class="table table-bordered table-sm mb-3">
                    <thead><tr class="text-center"><th>Kriteria</th><th>Bobot awal</th><th>Bobot baru</th></tr></thead>
                    <tbody>
                    <?php foreach ($kriteria as $i => $kr): ?>
                        <tr class="text-center <?= $i == $kustom['kc'] ? 'rank-1' : '' ?>">
                            <td class="text-left"><?= html_escape($kr->kode_kriteria . ' ' . $kr->keterangan) ?></td>
                            <td><?= number_format($bobot_dasar[$i], 4, '.', '') ?></td>
                            <td><?= number_format($kustom['bobot'][$i], 4, '.', '') ?></td>
                        </tr>
                    <?php endforeach ?>
                        <tr class="text-center font-weight-bold"><td class="text-right">Total</td><td><?= number_format(array_sum($bobot_dasar), 4, '.', '') ?></td><td><?= number_format(array_sum($kustom['bobot']), 4, '.', '') ?></td></tr>
                    </tbody>
                </table>
                <div class="formula">
                    <div>Peringkat 1: <b><?= html_escape($kustom['top5'][0]) ?></b></div>
                    <div>Lima besar: <?= html_escape(implode(', ', $kustom['top5'])) ?></div>
                    <div>Alternatif yang berubah posisi: <b><?= $kustom['berubah'] ?></b> (paling jauh <?= $kustom['maks'] ?> tingkat)</div>
                    <div>Korelasi Spearman dengan peringkat awal: <b><?= number_format($kustom['rho'], 3, '.', '') ?></b></div>
                </div>
            </div>
            <div class="col-lg-7 mb-3">
                <div class="table-responsive">
                    <table class="table table-bordered table-sm mb-0">
                        <thead><tr class="text-center"><th width="6%">No</th><th>Alternatif</th><th>Rank awal</th><th>V baru</th><th>Rank baru</th></tr></thead>
                        <tbody>
                        <?php foreach ($alternatif as $no => $a): $id = $a->id_alternatif;
                            $beda = $dasar['rank'][$id] - $kustom['rank'][$id]; ?>
                            <tr class="text-center">
                                <td><?= $no + 1 ?></td><td class="text-left"><?= html_escape($a->nama) ?></td>
                                <td><?= $dasar['rank'][$id] ?></td>
                                <td><?= number_format($kustom['V'][$id], 5, '.', '') ?></td>
                                <td class="<?= $beda > 0 ? 'up' : ($beda < 0 ? 'down' : 'same') ?>"><?= $kustom['rank'][$id] ?><?= $beda != 0 ? ($beda > 0 ? ' &uarr;' . $beda : ' &darr;' . abs($beda)) : '' ?></td>
                            </tr>
                        <?php endforeach ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header"><h6><i class="fas fa-table"></i> Ringkasan tiap kriteria</h6></div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-sm mb-0">
                <thead><tr class="text-center"><th>Kriteria diubah</th>
                    <?php foreach ($perubahan as $r): ?><th>Bobot <?= $pct($r) ?></th><?php endforeach ?></tr></thead>
                <tbody>
                <?php foreach ($kriteria as $idx => $kr): ?>
                    <tr class="text-center">
                        <td class="text-left"><a href="<?= base_url('Sensitivitas?k=' . $idx); ?>"><b><?= html_escape($kr->kode_kriteria) ?></b> <?= html_escape($kr->keterangan) ?></a></td>
                        <?php foreach ($ringkasan[$idx] as $c): ?>
                            <td>
                                <div class="small muted">W = <?= number_format($c['bobot'], 3) ?></div>
                                <div><b>#1</b> <?= html_escape($c['top']) ?></div>
                                <div class="small <?= $c['berubah'] ? 'down' : 'same' ?>"><?= $c['berubah'] ?> berubah, paling jauh <?= $c['maks'] ?> tingkat</div>
                            </td>
                        <?php endforeach ?>
                    </tr>
                <?php endforeach ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center">
        <h6><i class="fas fa-sliders-h"></i> Detail: <?= html_escape($k->kode_kriteria) ?> &ndash; <?= html_escape($k->keterangan) ?></h6>
        <form method="get" class="form-inline">
            <label for="k" class="mr-2 mb-0">Kriteria</label>
            <select name="k" id="k" class="form-control form-control-sm mr-2" onchange="this.form.submit()">
                <?php foreach ($kriteria as $idx => $kr): ?>
                    <option value="<?= $idx ?>" <?= $idx == $terpilih ? 'selected' : '' ?>><?= html_escape($kr->kode_kriteria . ' - ' . $kr->keterangan) ?></option>
                <?php endforeach ?>
            </select>
        </form>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-sm mb-0">
                <thead>
                    <tr class="text-center"><th rowspan="2" width="4%">No</th><th rowspan="2">Alternatif</th>
                        <?php foreach ($detail as $s): ?><th colspan="2" <?= $s['r'] == 0 ? 'style="background:#8B7F3F!important"' : '' ?>><?= $s['r'] == 0 ? 'Dasar' : 'Bobot ' . $pct($s['r']) ?><br><small>W = <?= number_format($s['bobot'][$terpilih], 3) ?></small></th><?php endforeach ?></tr>
                    <tr class="text-center"><?php foreach ($detail as $s): ?><th>V</th><th>Rank</th><?php endforeach ?></tr>
                </thead>
                <tbody>
                <?php foreach ($alternatif as $no => $a): $id = $a->id_alternatif; ?>
                    <tr class="text-center">
                        <td><?= $no + 1 ?></td><td class="text-left"><?= html_escape($a->nama) ?></td>
                        <?php foreach ($detail as $s):
                            $beda = $dasar['rank'][$id] - $s['rank'][$id]; ?>
                            <td><?= number_format($s['V'][$id], 5, '.', '') ?></td>
                            <td class="<?= $s['r'] == 0 ? '' : ($beda > 0 ? 'up' : ($beda < 0 ? 'down' : 'same')) ?>">
                                <?= $s['rank'][$id] ?><?= ($s['r'] != 0 && $beda != 0) ? ($beda > 0 ? ' &uarr;' . $beda : ' &darr;' . abs($beda)) : '' ?>
                            </td>
                        <?php endforeach ?>
                    </tr>
                <?php endforeach ?>
                </tbody>
            </table>
        </div>
        <p class="muted small mt-3 mb-0">Panah hijau = naik, merah = turun dibanding peringkat dasar. Total bobot di setiap skenario selalu 1.</p>
    </div>
</div>

<?php $this->load->view('layouts/footer_admin'); ?>