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
        $baru = $w[$j] * (1 + $r);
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

        $this->load->view('sensitivitas/index', [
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
