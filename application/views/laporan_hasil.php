<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Hasil Perangkingan Pemilihan Residence</title>
<style>
    body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #24312A; }
    h3 { text-align: center; margin: 0 0 4px; font-size: 16px; color: #173A2B; }
    .sub { text-align: center; color: #6D7A71; margin-bottom: 18px; }
    table { border-collapse: collapse; width: 100%; margin-bottom: 16px; }
    th, td { border: 1px solid #C9C3B1; padding: 5px 7px; }
    th { background: #1F4D3A; color: #fff; }
    td.c { text-align: center; }
    tr.first td { background: #F4F0DC; font-weight: bold; }
    .foot { text-align: right; color: #6D7A71; margin-top: 18px; }
</style>
</head>
<body>
<h3>Hasil Perangkingan Pemilihan Residence</h3>
<div class="sub">Metode AHP (bobot kriteria) dan SAW (perangkingan) &middot; CR = <?= number_format($cr, 5, '.', '') ?></div>

<table>
    <tr><th>Kriteria</th><th>Jenis</th><th>Bobot</th></tr>
    <?php foreach ($kriteria as $i => $k): ?>
    <tr><td><?= html_escape($k->kode_kriteria . ' - ' . $k->keterangan) ?></td><td class="c"><?= html_escape($k->jenis) ?></td><td class="c"><?= number_format($bobot[$i], 5, '.', '') ?></td></tr>
    <?php endforeach ?>
</table>

<table>
    <tr><th width="12%">Peringkat</th><th>Alternatif</th><th width="18%">Nilai (V)</th></tr>
    <?php foreach ($hasil as $h): ?>
    <tr class="<?= $h->rank == 1 ? 'first' : '' ?>">
        <td class="c"><?= $h->rank ?></td>
        <td><?= html_escape($h->nama) ?></td>
        <td class="c"><?= number_format($h->nilai, 5, '.', '') ?></td>
    </tr>
    <?php endforeach ?>
</table>

<div class="foot">Dicetak pada <?= date('d-m-Y H:i') ?></div>
</body>
</html>
