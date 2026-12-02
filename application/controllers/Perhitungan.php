<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Perhitungan extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Perhitungan_model');
        if ($this->session->userdata('status') !== 'Logged') {
            redirect('login');
        }
    }

    private function admin_only()
    {
        if ($this->session->userdata('id_user_level') != "1") {
            $this->session->set_flashdata('pesan_error', 'Anda tidak berhak mengakses halaman ini.');
            redirect('Login/home');
        }
    }

    /** Tahapan perhitungan AHP + SAW */
    public function index()
    {
        $this->admin_only();
        $data = $this->Perhitungan_model->hitung_semua();
        $data['page'] = 'Perhitungan';
        $this->load->view('perhitungan/perhitungan', $data);
    }

    /** Hasil akhir perangkingan */
    public function hasil()
    {
        $data = $this->Perhitungan_model->hitung_semua();
        $nama = [];
        foreach ($data['alternatif'] as $a) {
            $nama[$a->id_alternatif] = $a->nama;
        }
        $urut = $data['V'];
        arsort($urut);
        $baris = [];
        foreach ($urut as $id => $v) {
            $baris[] = (object) [
                'id_alternatif' => $id,
                'nama'          => $nama[$id],
                'nilai'         => $v,
                'rank'          => $data['rank'][$id],
            ];
        }
        $data['hasil'] = $baris;
        $data['page'] = 'Hasil';
        $this->load->view('perhitungan/hasil', $data);
    }
}
