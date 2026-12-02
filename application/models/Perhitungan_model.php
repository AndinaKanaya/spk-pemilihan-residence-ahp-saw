<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Perhitungan_model extends CI_Model
{
    public function get_kriteria()
    {
        return $this->db->order_by('id_kriteria', 'ASC')->get('kriteria')->result();
    }

    public function get_alternatif()
    {
        return $this->db->order_by('id_alternatif', 'ASC')->get('alternatif')->result();
    }

    public function get_deskripsi()
    {
        return $this->db->get('sub_kriteria')->result();
    }

    /** Pasangan perbandingan AHP */
    public function get_pairs()
    {
        return $this->db->get('kriteria_ahp')->result();
    }

    /**
     * Matriks keputusan X[id_alternatif][id_kriteria] = nilai sub kriteria
     * (satu query untuk semua data).
     */
    public function get_matriks()
    {
        $rows = $this->db->select('p.id_alternatif, p.id_kriteria, s.nilai, s.deskripsi')
            ->from('penilaian p')
            ->join('sub_kriteria s', 's.id_sub_kriteria = p.nilai')
            ->get()->result();
        $X = [];
        $label = [];
        foreach ($rows as $r) {
            $X[$r->id_alternatif][$r->id_kriteria] = (float) $r->nilai;
            $label[$r->id_alternatif][$r->id_kriteria] = $r->deskripsi;
        }
        return ['X' => $X, 'label' => $label];
    }

    /** Simpan bobot hasil AHP ke tabel kriteria */
    public function simpan_bobot($kriteria, $bobot)
    {
        foreach ($kriteria as $i => $k) {
            $this->db->where('id_kriteria', $k->id_kriteria)->update('kriteria', ['bobot' => round($bobot[$i], 10)]);
        }
    }

    /** Simpan nilai V hasil SAW ke tabel hasil (menggantikan isi lama) */
    public function simpan_hasil(array $V)
    {
        $this->db->empty_table('hasil');
        $batch = [];
        foreach ($V as $id_alternatif => $nilai) {
            $batch[] = ['id_alternatif' => $id_alternatif, 'nilai' => round($nilai, 10)];
        }
        if ($batch) {
            $this->db->insert_batch('hasil', $batch);
        }
    }

    public function get_hasil()
    {
        return $this->db->select('h.id_hasil, h.id_alternatif, h.nilai, a.nama')
            ->from('hasil h')
            ->join('alternatif a', 'a.id_alternatif = h.id_alternatif')
            ->order_by('h.nilai', 'DESC')
            ->order_by('h.id_alternatif', 'ASC')
            ->get()->result();
    }

    public function get_hasil_banyak()
    {
        return $this->get_hasil();
    }

    public function get_hasil_alternatif($id_alternatif)
    {
        return $this->db->get_where('alternatif', ['id_alternatif' => $id_alternatif])->row_array();
    }

    /**
     * Hitung seluruh alur: AHP -> bobot -> SAW -> peringkat.
     * Hasil juga disimpan ke tabel kriteria (bobot) dan hasil jika CR <= 0,1.
     */
    public function hitung_semua($simpan = true)
    {
        $this->load->library('spk_calc');
        $kriteria = $this->get_kriteria();
        $alternatif = $this->get_alternatif();

        $ids = [];
        foreach ($kriteria as $k) {
            $ids[] = $k->id_kriteria;
        }
        $alt_ids = [];
        foreach ($alternatif as $a) {
            $alt_ids[] = $a->id_alternatif;
        }

        $ahp = $this->spk_calc->ahp($this->get_pairs(), $ids);
        $m = $this->get_matriks();
        $saw = $this->spk_calc->saw($kriteria, $ahp['bobot'], $alt_ids, $m['X']);
        $rank = $this->spk_calc->rank($saw['V']);

        if ($simpan && $ahp['konsisten']) {
            $this->simpan_bobot($kriteria, $ahp['bobot']);
            $this->simpan_hasil($saw['V']);
        }

        return [
            'kriteria'   => $kriteria,
            'alternatif' => $alternatif,
            'ahp'        => $ahp,
            'X'          => $m['X'],
            'label'      => $m['label'],
            'R'          => $saw['R'],
            'V'          => $saw['V'],
            'extrem'     => $saw['extrem'],
            'rank'       => $rank,
        ];
    }

    /** Ringkasan N alternatif teratas (atau terbawah bila $dari_bawah) beserta nilai tiap kriteria */
    public function ringkas($d, $n = 3, $dari_bawah = false)
    {
        $v = $d['V'];
        $dari_bawah ? asort($v) : arsort($v);
        $nama = [];
        foreach ($d['alternatif'] as $a) {
            $nama[$a->id_alternatif] = $a->nama;
        }
        $out = [];
        foreach (array_slice($v, 0, $n, true) as $id => $nilai) {
            $detail = [];
            foreach ($d['kriteria'] as $k) {
                $detail[] = [
                    'kriteria' => $k->keterangan,
                    'label'    => isset($d['label'][$id][$k->id_kriteria]) ? $d['label'][$id][$k->id_kriteria] : '-',
                ];
            }
            $out[] = (object) [
                'id_alternatif' => $id,
                'rank'          => $d['rank'][$id],
                'nama'          => $nama[$id],
                'nilai'         => $nilai,
                'detail'        => $detail,
            ];
        }
        return $out;
    }
}
