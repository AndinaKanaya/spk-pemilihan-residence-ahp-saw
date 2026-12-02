<?php
    
    defined('BASEPATH') OR exit('No direct script access allowed');
    
    class Kriteria extends CI_Controller {
    
        public function __construct()
        {
            parent::__construct();
            $this->load->library('pagination');
            $this->load->library('form_validation');
            $this->load->model('Kriteria_model');
			$this->load->model('Kriteria_ahp_model');

            if ($this->session->userdata('status') !== 'Logged') {
                redirect('login');
            }
            if ($this->session->userdata('id_user_level') != "1") {
                $this->session->set_flashdata('pesan_error', 'Anda tidak berhak mengakses halaman ini.');
                redirect('Login/home');
            }
        }

        public function index()
        {
            $data['page'] = "Kriteria";
			$data['list'] = $this->Kriteria_model->tampil();
            $this->load->view('kriteria/index', $data);
        }
        
		public function total_kriteria()
		{
			$mydata['total_kriteria'] = $this->Kriteria_model->total_kriteria();
			$this->load->view('admin/index', $mydata);
		}

        //menampilkan view create
        public function create()
        {
			$data['page'] = "Kriteria";
            $this->load->view('kriteria/create', $data);
        }

        //menambahkan data ke database
        public function store()
        {
                $data = [
                    'keterangan' => $this->input->post('keterangan'),
                    'kode_kriteria' => $this->input->post('kode_kriteria'),
                    'jenis' => $this->input->post('jenis')
                ];
                
                $this->form_validation->set_rules('keterangan', 'Keterangan', 'required');
                $this->form_validation->set_rules('kode_kriteria', 'Kode Kriteria', 'required');
                $this->form_validation->set_rules('jenis', 'Jenis', 'required');

                
    
                if ($this->form_validation->run() != false) {
                    $result = $this->Kriteria_model->insert($data);
                    if ($result) {
                        $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">Data berhasil disimpan!</div>');
						redirect('Kriteria');
                    }
                } else {
                    $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">Data gagal disimpan!</div>');
                    redirect('Kriteria/create');
                    
                }
            

        }

        public function edit($id_kriteria)
        {
            $data['page'] = "Kriteria";
			$data['kriteria'] = $this->Kriteria_model->show($id_kriteria);
            $this->load->view('kriteria/edit', $data);
			
        }
    
        public function update($id_kriteria)
        {
            // TODO: implementasi update data berdasarkan $id_kriteria
            $id_kriteria = $this->input->post('id_kriteria');
            $data = array(
                'keterangan' => $this->input->post('keterangan'),
                'kode_kriteria' => $this->input->post('kode_kriteria'),
                'jenis' => $this->input->post('jenis')
            );

            $this->Kriteria_model->update($id_kriteria, $data);
            $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">Data berhasil diupdate!</div>');
			redirect('kriteria');
        }
    
        public function destroy($id_kriteria)
        {
            $this->Kriteria_model->delete($id_kriteria);
            $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">Data berhasil dihapus!</div>');
			redirect('kriteria');
        }
		
		public function prioritas()
		{
			$this->load->library('spk_calc');
			$data['page'] = "Kriteria";
			$query_kriteria = $this->Kriteria_model->get_all_kriteria();
			$data['kriteria'] = $query_kriteria->result();

			if (isset($_POST['save'])) {
				$this->Kriteria_ahp_model->delete_kriteria_ahp();
				$i = 0;
				foreach ($data['kriteria'] as $row1) {
					$ii = 0;
					foreach ($data['kriteria'] as $row2) {
						if ($i < $ii) {
							$nilai_input = (float) $this->input->post('nilai_' . $row1->id_kriteria . '_' . $row2->id_kriteria);
							if ($nilai_input == 0) {
								$nilai_input = 1;
							}
							// nilai negatif = kriteria kiri lebih penting
							if ($nilai_input < 1) {
								$nilai_1 = abs($nilai_input);
								$nilai_2 = 1 / abs($nilai_input);
							} elseif ($nilai_input > 1) {
								$nilai_1 = 1 / $nilai_input;
								$nilai_2 = $nilai_input;
							} else {
								$nilai_1 = 1;
								$nilai_2 = 1;
							}
							$this->Kriteria_ahp_model->add_kriteria_ahp(array(
								'id_kriteria_1' => $row1->id_kriteria,
								'id_kriteria_2' => $row2->id_kriteria,
								'nilai_1' => round($nilai_1, 10),
								'nilai_2' => round($nilai_2, 10),
							));
						}
						$ii++;
					}
					$i++;
				}
				$this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">Nilai perbandingan kriteria berhasil disimpan!</div>');
			}

			if (isset($_POST['check'])) {
				if (count($data['kriteria']) < 3) {
					$this->session->set_flashdata('pesan_error', '<div class="alert alert-danger" role="alert">Jumlah kriteria kurang, minimal 3!</div>');
				} else {
					$ids = array();
					foreach ($data['kriteria'] as $row) {
						$ids[] = $row->id_kriteria;
					}
					$ahp = $this->spk_calc->ahp($this->Kriteria_ahp_model->get_all(), $ids);
					$tabel = $this->ahp_tables($data['kriteria'], $ahp);
					$data['list_data']  = $tabel[0];
					$data['list_data2'] = $tabel[1];
					$data['list_data3'] = $tabel[2];
					$data['list_data4'] = $tabel[3];
					$data['list_data5'] = $tabel[4];
					if ($ahp['konsisten']) {
						$this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">Nilai perbandingan: KONSISTEN (CR = ' . number_format($ahp['cr'], 5) . '). Bobot kriteria sudah diperbarui.</div>');
						foreach ($data['kriteria'] as $i => $row) {
							$this->Kriteria_model->update_kriteria($row->id_kriteria, array('bobot' => round($ahp['bobot'][$i], 10)));
						}
					} else {
						$this->session->set_flashdata('pesan_error', '<div class="alert alert-danger" role="alert">Nilai perbandingan: TIDAK KONSISTEN (CR = ' . number_format($ahp['cr'], 5) . ' &gt; 0,1). Perbaiki nilai perbandingan lalu simpan ulang.</div>');
						unset($data['list_data']);
					}
				}
			}

			$result = array();
			$i = 0;
			foreach ($data['kriteria'] as $row1) {
				$ii = 0;
				foreach ($data['kriteria'] as $row2) {
					if ($i < $ii) {
						$kriteria_ahp = $this->Kriteria_ahp_model->get_kriteria_ahp($row1->id_kriteria, $row2->id_kriteria)->row();
						if (empty($kriteria_ahp)) {
							$this->Kriteria_ahp_model->add_kriteria_ahp(array(
								'id_kriteria_1' => $row1->id_kriteria,
								'id_kriteria_2' => $row2->id_kriteria,
								'nilai_1' => 1,
								'nilai_2' => 1,
							));
							$nilai_1 = 1;
							$nilai_2 = 1;
						} else {
							$nilai_1 = $kriteria_ahp->nilai_1;
							$nilai_2 = $kriteria_ahp->nilai_2;
						}
						if ($nilai_1 < 0.9999) {
							$nilai = round($nilai_2);
						} elseif ($nilai_1 > 1.0001) {
							$nilai = -round($nilai_1);
						} else {
							$nilai = 1;
						}
						$result[$row1->id_kriteria][$row2->id_kriteria] = $nilai;
					}
					$ii++;
				}
				$i++;
			}

			$data['kriteria_ahp'] = $result;
			$this->load->view('kriteria/prioritas', $data);
		}

		public function reset()
		{
			$this->Kriteria_ahp_model->delete_kriteria_ahp();
			$this->Kriteria_model->update_prioritas(array('bobot' => null));
			$this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">Data berhasil direset!</div>');
			redirect('kriteria/prioritas');
		}

		private function f($v)
		{
			return number_format($v, 5, '.', '');
		}

		/** Susun tabel HTML tahapan AHP: [pairwise, normalisasi, jumlah baris, konsistensi, ringkasan CR] */
		private function ahp_tables($kriteria, $ahp)
		{
			$n = $ahp['n'];
			$head = '<tr><td></td>';
			foreach ($kriteria as $k) {
				$head .= '<th class="text-center">' . html_escape($k->kode_kriteria) . '</th>';
			}

			// 1. matriks perbandingan berpasangan
			$t1 = $head . '</tr>';
			for ($i = 0; $i < $n; $i++) {
				$t1 .= '<tr><th>' . html_escape($kriteria[$i]->kode_kriteria) . '</th>';
				for ($j = 0; $j < $n; $j++) {
					$t1 .= '<td class="text-center">' . $this->f($ahp['matriks'][$i][$j]) . '</td>';
				}
				$t1 .= '</tr>';
			}
			$t1 .= '<tr><th>Jumlah</th>';
			for ($j = 0; $j < $n; $j++) {
				$t1 .= '<td class="text-center font-weight-bold">' . $this->f($ahp['jml_kolom'][$j]) . '</td>';
			}
			$t1 .= '</tr>';

			// 2. normalisasi + prioritas
			$t2 = $head . '<th class="text-center">Jumlah</th><th class="text-center">Prioritas (bobot)</th></tr>';
			for ($i = 0; $i < $n; $i++) {
				$t2 .= '<tr><th>' . html_escape($kriteria[$i]->kode_kriteria) . '</th>';
				for ($j = 0; $j < $n; $j++) {
					$t2 .= '<td class="text-center">' . $this->f($ahp['normal'][$i][$j]) . '</td>';
				}
				$t2 .= '<td class="text-center">' . $this->f(array_sum($ahp['normal'][$i])) . '</td>';
				$t2 .= '<td class="text-center font-weight-bold">' . $this->f($ahp['bobot'][$i]) . '</td></tr>';
			}

			// 3. A x w (jumlah per baris)
			$t3 = $head . '<th class="text-center">Jumlah</th></tr>';
			for ($i = 0; $i < $n; $i++) {
				$t3 .= '<tr><th>' . html_escape($kriteria[$i]->kode_kriteria) . '</th>';
				for ($j = 0; $j < $n; $j++) {
					$t3 .= '<td class="text-center">' . $this->f($ahp['matriks'][$i][$j] * $ahp['bobot'][$j]) . '</td>';
				}
				$t3 .= '<td class="text-center font-weight-bold">' . $this->f($ahp['aw'][$i]) . '</td></tr>';
			}

			// 4. rasio konsistensi
			$t4 = '<tr><td></td><th class="text-center">Jumlah per baris</th><th class="text-center">Prioritas</th><th class="text-center">Hasil</th></tr>';
			for ($i = 0; $i < $n; $i++) {
				$t4 .= '<tr><th>' . html_escape($kriteria[$i]->kode_kriteria) . '</th>'
					. '<td class="text-center">' . $this->f($ahp['aw'][$i]) . '</td>'
					. '<td class="text-center">' . $this->f($ahp['bobot'][$i]) . '</td>'
					. '<td class="text-center font-weight-bold">' . $this->f($ahp['rasio'][$i]) . '</td></tr>';
			}
			$t5 = '<table class="table table-sm table-borderless w-auto">'
				. '<tr><td width="120">n</td><td>= ' . $n . '</td></tr>'
				. '<tr><td>&lambda; maks</td><td>= ' . $this->f($ahp['lambda']) . '</td></tr>'
				. '<tr><td>CI</td><td>= ' . $this->f($ahp['ci']) . '</td></tr>'
				. '<tr><td>RI</td><td>= ' . number_format($ahp['ri'], 2) . '</td></tr>'
				. '<tr><td>CR</td><td>= ' . $this->f($ahp['cr']) . '</td></tr>'
				. '<tr><td>CR &le; 0,1</td><td>' . ($ahp['konsisten'] ? '<span class="badge badge-success">Konsisten</span>' : '<span class="badge badge-danger">Tidak konsisten</span>') . '</td></tr>'
				. '</table>';
			return array($t1, $t2, $t3, $t4, $t5);
		}
	}
