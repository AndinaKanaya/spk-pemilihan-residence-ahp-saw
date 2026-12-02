<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Perhitungan AHP (bobot kriteria + uji konsistensi) dan SAW (perankingan).
 * Semua perhitungan memakai presisi penuh (tanpa pembulatan antar-langkah),
 * pembulatan hanya dilakukan saat ditampilkan, sama seperti di Excel.
 */
class Spk_calc
{
    // Random Index (Saaty) untuk n = 1..15
    private $ri = [1 => 0, 2 => 0, 3 => 0.58, 4 => 0.90, 5 => 1.12, 6 => 1.24, 7 => 1.32,
                   8 => 1.41, 9 => 1.45, 10 => 1.49, 11 => 1.51, 12 => 1.48, 13 => 1.56,
                   14 => 1.57, 15 => 1.59];

    /**
     * @param array $pairs  baris tabel kriteria_ahp (objek: id_kriteria_1, id_kriteria_2, nilai_1, nilai_2)
     * @param array $ids    daftar id_kriteria berurutan
     */
    public function ahp(array $pairs, array $ids)
    {
        $n = count($ids);
        $pos = array_flip($ids);

        // matriks perbandingan berpasangan (default 1)
        $A = array_fill(0, $n, array_fill(0, $n, 1.0));
        foreach ($pairs as $p) {
            if (!isset($pos[$p->id_kriteria_1], $pos[$p->id_kriteria_2])) {
                continue;
            }
            $i = $pos[$p->id_kriteria_1];
            $j = $pos[$p->id_kriteria_2];
            $A[$i][$j] = (float) $p->nilai_1;
            $A[$j][$i] = (float) $p->nilai_2;
        }

        // jumlah kolom
        $kolom = array_fill(0, $n, 0.0);
        for ($j = 0; $j < $n; $j++) {
            for ($i = 0; $i < $n; $i++) {
                $kolom[$j] += $A[$i][$j];
            }
        }

        // normalisasi + prioritas (rata-rata baris)
        $N = [];
        $w = [];
        for ($i = 0; $i < $n; $i++) {
            $s = 0.0;
            for ($j = 0; $j < $n; $j++) {
                $N[$i][$j] = $A[$i][$j] / $kolom[$j];
                $s += $N[$i][$j];
            }
            $w[$i] = $s / $n;
        }

        // uji konsistensi: A.w, (A.w)/w, lambda maks, CI, CR
        $aw = [];
        $rasio = [];
        for ($i = 0; $i < $n; $i++) {
            $aw[$i] = 0.0;
            for ($j = 0; $j < $n; $j++) {
                $aw[$i] += $A[$i][$j] * $w[$j];
            }
            $rasio[$i] = $aw[$i] / $w[$i];
        }
        $lambda = array_sum($rasio) / $n;
        $ci = $n > 1 ? ($lambda - $n) / ($n - 1) : 0;
        $ri = $this->ri[min($n, 15)];
        $cr = $ri > 0 ? $ci / $ri : 0;

        return [
            'n'          => $n,
            'matriks'    => $A,
            'jml_kolom'  => $kolom,
            'normal'     => $N,
            'bobot'      => $w,
            'aw'         => $aw,
            'rasio'      => $rasio,
            'lambda'     => $lambda,
            'ci'         => $ci,
            'ri'         => $ri,
            'cr'         => $cr,
            'konsisten'  => ($cr <= 0.10),
        ];
    }

    /**
     * SAW.
     * @param array $kriteria objek kriteria (id_kriteria, jenis)
     * @param array $bobot    bobot sesuai urutan $kriteria
     * @param array $alt      daftar id_alternatif berurutan
     * @param array $X        $X[id_alt][id_kriteria] = nilai
     */
    public function saw(array $kriteria, array $bobot, array $alt, array $X)
    {
        $extrem = [];
        foreach ($kriteria as $k) {
            $vals = [];
            foreach ($alt as $a) {
                if (isset($X[$a][$k->id_kriteria])) {
                    $vals[] = (float) $X[$a][$k->id_kriteria];
                }
            }
            $extrem[$k->id_kriteria] = ['max' => $vals ? max($vals) : 0, 'min' => $vals ? min($vals) : 0];
        }

        $R = [];
        $V = [];
        foreach ($alt as $a) {
            $V[$a] = 0.0;
            foreach ($kriteria as $idx => $k) {
                $x = isset($X[$a][$k->id_kriteria]) ? (float) $X[$a][$k->id_kriteria] : 0.0;
                if (strtolower($k->jenis) === 'benefit') {
                    $r = $extrem[$k->id_kriteria]['max'] > 0 ? $x / $extrem[$k->id_kriteria]['max'] : 0;
                } else {
                    $r = $x > 0 ? $extrem[$k->id_kriteria]['min'] / $x : 0;
                }
                $R[$a][$k->id_kriteria] = $r;
                $V[$a] += $bobot[$idx] * $r;
            }
        }
        return ['R' => $R, 'V' => $V, 'extrem' => $extrem];
    }

    /** Peringkat (1 = terbaik). Nilai sama mendapat peringkat sama. */
    public function rank(array $V)
    {
        $vals = $V;
        arsort($vals);
        $rank = [];
        $pos = 0;
        $prev = null;
        $cur = 0;
        foreach ($vals as $id => $v) {
            $pos++;
            if ($prev === null || abs($v - $prev) > 1e-12) {
                $cur = $pos;
            }
            $rank[$id] = $cur;
            $prev = $v;
        }
        return $rank;
    }
}
