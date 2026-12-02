<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Login extends CI_Controller {
    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->model('Login_model');
        $this->load->model('User_model');
    }
    public function index()
    {
        if($this->Login_model->logged_id())
		{
			redirect('Login/home');
		}else{
		    $this->load->view('login');
		}
    }

    public function login()
    {
        $username = $this->input->post('username');
        $password = $this->input->post('password');
        $set = $this->Login_model->login($username, $password);
        if($set)
        { 
            $log = [
                'id_user' => $set->id_user,
                'username' => $set->username,
                'id_user_level' => $set->id_user_level,
                'status' => 'Logged'
            ];
            $this->session->set_userdata($log);            
            redirect('Login/home');
          
        }
        else
        {
            $this->session->set_flashdata('message', 'Username atau Password Salah');
            redirect('login');
        }
        
    }

    public function logout()
    { 
        $this->session->sess_destroy();
        redirect('login');
    }

    public function home()
    {
        if ($this->session->userdata('status') !== 'Logged') {
            redirect('login');
        }
        $this->load->model('Perhitungan_model');
        $d = $this->Perhitungan_model->hitung_semua(false);
        $data['page'] = "Dashboard";
        $data['top'] = $this->Perhitungan_model->ringkas($d, 3);
        $data['jml_kriteria'] = count($d['kriteria']);
        $data['jml_alternatif'] = count($d['alternatif']);
        $data['jml_sub'] = $this->db->count_all('sub_kriteria');
        $data['jml_user'] = $this->db->count_all('user');
        $data['cr'] = $d['ahp']['cr'];
        $data['konsisten'] = $d['ahp']['konsisten'];
        $this->load->view('admin/index', $data);
    }
}

/* End of file Login.php */
?>
