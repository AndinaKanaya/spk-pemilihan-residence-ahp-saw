<?php $this->load->view('layouts/header_admin'); ?>
<?php
$pct = function ($r) { return ($r > 0 ? '+' : '') . round($r * 100) . '%'; };
$k = $kriteria[$terpilih];
?>
<div class="page-head">
    <div>
        <h1>Analisis sensitivitas</h1>
        <p>Bobot satu kriteria diubah, bobot kriteria lain disesuaikan secara proporsional sehingga total bobot tetap 1. Lalu diamati apakah peringkat berubah.</p>
    </div>
</div>

<?php if (!$konsisten): ?>
    <div class="alert alert-warning">Perbandingan kriteria AHP belum konsisten (CR &gt; 0,1). Hasil di bawah memakai bobot saat ini.</div>
<?php endif; ?>

<div class="card mb-4">
    <div class="card-header"><h6><i class="fas fa-table"></i> Ringkasan semua kriteria</h6></div>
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
                                <div class="small <?= $c['berubah'] ? 'down' : 'same' ?>"><?= $c['berubah'] ?> alternatif berubah (maks <?= $c['maks'] ?> peringkat)</div>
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
        <p class="muted small mt-3 mb-0">Panah hijau berarti naik, merah berarti turun dibanding peringkat dasar. Total bobot pada setiap skenario selalu 1.</p>
    </div>
</div>

<?php $this->load->view('layouts/footer_admin'); ?>
