<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Laporan extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Perhitungan_model');
        if ($this->session->userdata('status') !== 'Logged') {
            redirect('login');
        }
    }

    public function cetak_laporan_hasil()
    {
        $d = $this->Perhitungan_model->hitung_semua();
        $nama = [];
        foreach ($d['alternatif'] as $a) {
            $nama[$a->id_alternatif] = $a->nama;
        }
        $v = $d['V'];
        arsort($v);
        $baris = [];
        foreach ($v as $id => $nilai) {
            $baris[] = (object) ['nama' => $nama[$id], 'nilai' => $nilai, 'rank' => $d['rank'][$id]];
        }

        $this->load->library('pdf');
        $this->pdf->setPaper('A4', 'portrait');
        $this->pdf->filename = "Laporan_Hasil_Perangkingan.pdf";
        $this->pdf->load_view('laporan_hasil', ['hasil' => $baris, 'cr' => $d['ahp']['cr'], 'kriteria' => $d['kriteria'], 'bobot' => $d['ahp']['bobot']]);
    }
}
