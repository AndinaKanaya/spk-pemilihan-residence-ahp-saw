<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Analisis sensitivitas: bobot satu kriteria diubah, bobot kriteria lain
 * disesuaikan secara proporsional sehingga total bobot tetap 1.
 */
class Sensitivitas extends CI_Controller
{
    // perubahan relatif bobot kriteria terpilih
    private $perubahan = [-0.50, -0.25, 0, 0.25, 0.50];

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Perhitungan_model');
        $this->load->library('spk_calc');
        if ($this->session->userdata('status') !== 'Logged') {
            redirect('login');
        }
        if ($this->session->userdata('id_user_level') != "1") {
            $this->session->set_flashdata('pesan_error', 'Anda tidak berhak mengakses halaman ini.');
            redirect('Login/home');
        }
    }

    /** Bobot baru: kriteria ke-$j diubah $r (relatif), sisanya proporsional, total tetap 1 */
    private function bobot_baru(array $w, $j, $r)
    {
        return $this->set_bobot($w, $j, $w[$j] * (1 + $r));
    }

    /** Bobot kriteria ke-$j dijadikan $baru, bobot lain diskalakan proporsional (total tetap 1) */
    private function set_bobot(array $w, $j, $baru)
    {
        $baru = max(0.0, min(0.99, $baru));
        $sisa_lama = 1 - $w[$j];
        $out = [];
        foreach ($w as $i => $v) {
            $out[$i] = ($i == $j) ? $baru : ($sisa_lama > 0 ? $v * (1 - $baru) / $sisa_lama : 0);
        }
        return $out;
    }

    private function skenario($d, $j)
    {
        $alt_ids = [];
        foreach ($d['alternatif'] as $a) {
            $alt_ids[] = $a->id_alternatif;
        }
        $hasil = [];
        foreach ($this->perubahan as $r) {
            $w = $this->bobot_baru($d['ahp']['bobot'], $j, $r);
            $saw = $this->spk_calc->saw($d['kriteria'], $w, $alt_ids, $d['X']);
            $hasil[] = [
                'r'     => $r,
                'bobot' => $w,
                'V'     => $saw['V'],
                'rank'  => $this->spk_calc->rank($saw['V']),
            ];
        }
        return $hasil;
    }

    public function index()
    {
        $d = $this->Perhitungan_model->hitung_semua(false);

        $j = (int) $this->input->get('k');
        if ($j < 0 || $j >= count($d['kriteria'])) {
            $j = 0;
        }

        $nama = [];
        foreach ($d['alternatif'] as $a) {
            $nama[$a->id_alternatif] = $a->nama;
        }

        // detail untuk kriteria terpilih
        $detail = $this->skenario($d, $j);
        $dasar = $detail[array_search(0, $this->perubahan)];

        // ringkasan seluruh kriteria
        $ringkasan = [];
        foreach ($d['kriteria'] as $idx => $k) {
            $sk = $this->skenario($d, $idx);
            $baris = [];
            foreach ($sk as $s) {
                $berubah = 0;
                $maks = 0;
                foreach ($s['rank'] as $id => $rk) {
                    $selisih = abs($rk - $dasar['rank'][$id]);
                    if ($selisih > 0) {
                        $berubah++;
                    }
                    $maks = max($maks, $selisih);
                }
                $v = $s['V'];
                arsort($v);
                $baris[] = [
                    'r'       => $s['r'],
                    'bobot'   => $s['bobot'][$idx],
                    'top'     => $nama[key($v)],
                    'berubah' => $berubah,
                    'maks'    => $maks,
                ];
            }
            $ringkasan[$idx] = $baris;
        }

        // uji bobot sendiri (?kc=<indeks kriteria>&wb=<bobot baru>)
        $kustom = null;
        $pesan = null;
        $kc_in = $this->input->get('kc');
        $wb_in = $this->input->get('wb');
        if ($kc_in !== null && $kc_in !== '' && $wb_in !== null && $wb_in !== '') {
            $kc = (int) $kc_in;
            if ($kc < 0 || $kc >= count($d['kriteria'])) {
                $kc = 0;
            }
            $wb = (float) str_replace(',', '.', $wb_in);
            if ($wb <= 0 || $wb >= 1) {
                $pesan = 'Bobot harus di antara 0 dan 1, misalnya 0,30.';
            } else {
                $alt_ids = [];
                foreach ($d['alternatif'] as $a) {
                    $alt_ids[] = $a->id_alternatif;
                }
                $w2 = $this->set_bobot($d['ahp']['bobot'], $kc, $wb);
                $saw = $this->spk_calc->saw($d['kriteria'], $w2, $alt_ids, $d['X']);
                $rank2 = $this->spk_calc->rank($saw['V']);
                $n = count($alt_ids);
                $berubah = 0;
                $maks = 0;
                $sum_d2 = 0;
                foreach ($rank2 as $id => $rk) {
                    $sel = $rk - $dasar['rank'][$id];
                    if ($sel != 0) {
                        $berubah++;
                    }
                    $maks = max($maks, abs($sel));
                    $sum_d2 += $sel * $sel;
                }
                $v = $saw['V'];
                arsort($v);
                $top5 = [];
                foreach (array_slice(array_keys($v), 0, 5) as $id) {
                    $top5[] = $nama[$id];
                }
                $kustom = [
                    'kc'      => $kc,
                    'wb'      => $wb,
                    'bobot'   => $w2,
                    'V'       => $saw['V'],
                    'rank'    => $rank2,
                    'top5'    => $top5,
                    'berubah' => $berubah,
                    'maks'    => $maks,
                    'rho'     => $n > 1 ? 1 - (6 * $sum_d2) / ($n * ($n * $n - 1)) : 1,
                ];
            }
        }

        $this->load->view('sensitivitas/tampil', [
            'kustom'     => $kustom,
            'pesan'      => $pesan,
            'bobot_dasar' => $d['ahp']['bobot'],
            'page'       => 'Sensitivitas',
            'kriteria'   => $d['kriteria'],
            'alternatif' => $d['alternatif'],
            'nama'       => $nama,
            'terpilih'   => $j,
            'perubahan'  => $this->perubahan,
            'detail'     => $detail,
            'dasar'      => $dasar,
            'ringkasan'  => $ringkasan,
            'konsisten'  => $d['ahp']['konsisten'],
        ]);
    }
}
