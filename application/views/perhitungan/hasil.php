<?php $this->load->view('layouts/header_admin'); ?>
<?php
$top3 = array_slice($hasil, 0, 3);
$maks = $hasil ? $hasil[0]->nilai : 1;
$CI = get_instance();
$top = $CI->Perhitungan_model->ringkas(['V' => $V, 'rank' => $rank, 'alternatif' => $alternatif, 'kriteria' => $kriteria, 'label' => $label], 3);
$bawah = $CI->Perhitungan_model->ringkas(['V' => $V, 'rank' => $rank, 'alternatif' => $alternatif, 'kriteria' => $kriteria, 'label' => $label], 1, true);
?>
<div class="page-head">
    <div>
        <h1>Hasil perangkingan</h1>
        <p>Residence diurutkan dari nilai preferensi SAW tertinggi. Bobot kriteria berasal dari AHP (CR = <?= number_format($ahp['cr'], 4) ?>).</p>
    </div>
    <a href="<?= base_url('Laporan/cetak_laporan_hasil'); ?>" class="btn btn-primary"><i class="fas fa-print mr-1"></i> Cetak PDF</a>
</div>

<div class="card mb-4">
    <div class="card-header"><h6><i class="fas fa-award"></i> Tiga peringkat teratas</h6></div>
    <div class="card-body"><?php $this->load->view('perhitungan/_podium', ['top' => $top]); ?></div>
</div>

<div class="card mb-4">
    <div class="card-header"><h6><i class="fas fa-list-ol"></i> Peringkat seluruh alternatif</h6></div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered mb-0">
                <thead><tr class="text-center"><th width="10%">Peringkat</th><th>Alternatif</th><th width="16%">Nilai (V)</th><th class="bar-cell">Skor relatif</th></tr></thead>
                <tbody>
                <?php foreach ($hasil as $h): ?>
                    <tr class="<?= $h->rank == 1 ? 'rank-1' : '' ?>">
                        <td class="text-center"><?= $h->rank ?></td>
                        <td><?= html_escape($h->nama) ?></td>
                        <td class="text-center"><?= number_format($h->nilai, 5, '.', '') ?></td>
                        <td class="bar-cell"><div class="bar"><span style="width: <?= round($h->nilai / $maks * 100, 1) ?>%"></span></div></td>
                    </tr>
                <?php endforeach ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php if ($bawah): $b = $bawah[0]; ?>
<div class="card mb-4">
    <div class="card-header"><h6><i class="fas fa-flag"></i> Peringkat terendah</h6></div>
    <div class="card-body">
        <p class="mb-2"><b><?= html_escape($b->nama) ?></b> berada di peringkat <?= $b->rank ?> dengan nilai <?= number_format($b->nilai, 5, '.', '') ?>.</p>
        <ul class="meta-list" style="max-width: 420px">
            <?php foreach ($b->detail as $row): ?>
                <li><span class="muted"><?= html_escape($row['kriteria']) ?></span><span><?= html_escape($row['label']) ?></span></li>
            <?php endforeach ?>
        </ul>
    </div>
</div>
<?php endif; ?>

<?php $this->load->view('layouts/footer_admin'); ?>
