<?php $this->load->view('layouts/header_admin'); ?>
<?php
$f = function ($v, $d = 5) { return number_format($v, $d, '.', ''); };
$n = $ahp['n'];
?>
<div class="page-head">
    <div>
        <h1>Perhitungan AHP &amp; SAW</h1>
        <p>Seluruh tahapan ditampilkan dengan 5 digit desimal agar mudah dicocokkan dengan perhitungan di Excel.</p>
    </div>
    <a href="<?= base_url('Perhitungan/hasil'); ?>" class="btn btn-primary"><i class="fas fa-chart-line mr-1"></i> Lihat hasil akhir</a>
</div>

<?php if (!$ahp['konsisten']): ?>
    <div class="alert alert-danger">Perbandingan kriteria belum konsisten (CR = <?= $f($ahp['cr']) ?> &gt; 0,1), sehingga hasil tidak disimpan. Perbaiki di halaman <a href="<?= base_url('Kriteria/prioritas'); ?>">Kriteria</a>.</div>
<?php endif; ?>

<div class="card mb-4">
    <div class="card-header"><h6><span class="step">1</span>Bobot kriteria (AHP)</h6></div>
    <div class="card-body">
        <div class="row">
            <div class="col-lg-8 mb-3">
                <div class="table-responsive">
                    <table class="table table-bordered mb-0">
                        <thead><tr class="text-center"><th>Kode</th><th>Kriteria</th><th>Jenis</th><th>Bobot (Wj)</th></tr></thead>
                        <tbody>
                        <?php foreach ($kriteria as $i => $k): ?>
                            <tr class="text-center">
                                <td><?= html_escape($k->kode_kriteria) ?></td>
                                <td class="text-left"><?= html_escape($k->keterangan) ?></td>
                                <td><span class="chip"><?= html_escape($k->jenis) ?></span></td>
                                <td class="font-weight-bold"><?= $f($ahp['bobot'][$i], 6) ?></td>
                            </tr>
                        <?php endforeach ?>
                            <tr class="text-center"><td colspan="3" class="text-right">Total</td><td class="font-weight-bold"><?= $f(array_sum($ahp['bobot']), 6) ?></td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="col-lg-4 mb-3">
                <div class="formula">
                    <div>&lambda; maks = <b><?= $f($ahp['lambda']) ?></b></div>
                    <div>CI = (&lambda; maks &minus; n) / (n &minus; 1) = <b><?= $f($ahp['ci']) ?></b></div>
                    <div>RI (n = <?= $n ?>) = <b><?= number_format($ahp['ri'], 2) ?></b></div>
                    <div>CR = CI / RI = <b><?= $f($ahp['cr']) ?></b></div>
                    <div class="mt-2"><?= $ahp['konsisten'] ? '<span class="badge badge-success">Konsisten (CR &le; 0,1)</span>' : '<span class="badge badge-danger">Tidak konsisten</span>' ?></div>
                </div>
                <a href="<?= base_url('Kriteria/prioritas'); ?>" class="btn btn-secondary btn-sm mt-3">Lihat matriks perbandingan</a>
            </div>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header"><h6><span class="step">2</span>Matriks keputusan (X)</h6></div>
    <div class="card-body">
        <p class="muted small">C1 dalam juta rupiah (cost). C2 sampai C5 memakai skala 1&ndash;3 (benefit).</p>
        <div class="table-responsive">
            <table class="table table-bordered table-sm mb-0">
                <thead><tr class="text-center"><th width="5%">No</th><th>Alternatif</th>
                    <?php foreach ($kriteria as $k): ?><th><?= html_escape($k->kode_kriteria) ?></th><?php endforeach ?></tr></thead>
                <tbody>
                <?php foreach ($alternatif as $no => $a): ?>
                    <tr class="text-center"><td><?= $no + 1 ?></td><td class="text-left"><?= html_escape($a->nama) ?></td>
                        <?php foreach ($kriteria as $k): ?><td><?= isset($X[$a->id_alternatif][$k->id_kriteria]) ? $f($X[$a->id_alternatif][$k->id_kriteria], 1) : '-' ?></td><?php endforeach ?>
                    </tr>
                <?php endforeach ?>
                    <tr class="text-center font-weight-bold" style="background:#F0F5EF"><td colspan="2" class="text-right">Maks</td>
                        <?php foreach ($kriteria as $k): ?><td><?= $f($extrem[$k->id_kriteria]['max'], 1) ?></td><?php endforeach ?></tr>
                    <tr class="text-center font-weight-bold" style="background:#F0F5EF"><td colspan="2" class="text-right">Min</td>
                        <?php foreach ($kriteria as $k): ?><td><?= $f($extrem[$k->id_kriteria]['min'], 1) ?></td><?php endforeach ?></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header"><h6><span class="step">3</span>Normalisasi matriks (R)</h6></div>
    <div class="card-body">
        <div class="formula mb-3">Benefit: r<sub>ij</sub> = x<sub>ij</sub> / max(x<sub>j</sub>) &nbsp;&middot;&nbsp; Cost: r<sub>ij</sub> = min(x<sub>j</sub>) / x<sub>ij</sub></div>
        <div class="table-responsive">
            <table class="table table-bordered table-sm mb-0">
                <thead><tr class="text-center"><th width="5%">No</th><th>Alternatif</th>
                    <?php foreach ($kriteria as $k): ?><th><?= html_escape($k->kode_kriteria) ?> (<?= html_escape($k->jenis) ?>)</th><?php endforeach ?></tr></thead>
                <tbody>
                <?php foreach ($alternatif as $no => $a): ?>
                    <tr class="text-center"><td><?= $no + 1 ?></td><td class="text-left"><?= html_escape($a->nama) ?></td>
                        <?php foreach ($kriteria as $k): ?><td><?= $f($R[$a->id_alternatif][$k->id_kriteria]) ?></td><?php endforeach ?>
                    </tr>
                <?php endforeach ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header"><h6><span class="step">4</span>Nilai preferensi (V) dan peringkat</h6></div>
    <div class="card-body">
        <div class="formula mb-3">V<sub>i</sub> = &Sigma; (W<sub>j</sub> &times; r<sub>ij</sub>). Kolom kriteria berisi hasil kali bobot dan nilai ternormalisasi.</div>
        <div class="table-responsive">
            <table class="table table-bordered table-sm mb-0">
                <thead><tr class="text-center"><th width="5%">No</th><th>Alternatif</th>
                    <?php foreach ($kriteria as $k): ?><th>W&times;r <?= html_escape($k->kode_kriteria) ?></th><?php endforeach ?>
                    <th>V</th><th>Peringkat</th></tr></thead>
                <tbody>
                <?php foreach ($alternatif as $no => $a): $id = $a->id_alternatif; ?>
                    <tr class="text-center <?= $rank[$id] == 1 ? 'rank-1' : '' ?>"><td><?= $no + 1 ?></td><td class="text-left"><?= html_escape($a->nama) ?></td>
                        <?php foreach ($kriteria as $i => $k): ?><td><?= $f($ahp['bobot'][$i] * $R[$id][$k->id_kriteria]) ?></td><?php endforeach ?>
                        <td class="font-weight-bold"><?= $f($V[$id]) ?></td>
                        <td><?= $rank[$id] ?></td>
                    </tr>
                <?php endforeach ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php $this->load->view('layouts/footer_admin'); ?>
