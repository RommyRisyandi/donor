<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User extends CI_Controller {
    public function __construct()
    {
    parent::__construct();
    $this->load->model('donor', TRUE);
    
    }
    public function login()
	{
		$data['title'] = " LOGIN | Sistem Informasi Manajemen Donor Darah";
		$this->load->view('user/login', $data);
	}

    public function daftar()
    {
    $this->load->library('form_validation');

    if($this->input->post()){

        $this->form_validation->set_rules(
            'nama',
            'Nama',
            'required'
        );

        $this->form_validation->set_rules(
            'nik',
            'NIK',
            'required|numeric'
        );

        $this->form_validation->set_rules(
            'email',
            'Email',
            'required|valid_email|is_unique[tb_user.email]'
        );

        $this->form_validation->set_rules(
            'password',
            'Password',
            'required|min_length[6]'
        );

        if($this->form_validation->run() == FALSE){

            $this->session->set_flashdata(
                'gagal',
                validation_errors()
            );

            redirect('user/daftar');
        }

        $data = array(
            'nama'            => htmlspecialchars($this->input->post('nama', TRUE)),
            'nik'             => $this->input->post('nik', TRUE),
            'email'           => $this->input->post('email', TRUE),
            'password'        => sha1($this->input->post('password')),
            'jenis_kelamin'   => $this->input->post('jenis_kelamin', TRUE),
            'tempat_lahir'    => htmlspecialchars($this->input->post('tempat_lahir', TRUE)),
            'tanggal_lahir'   => $this->input->post('tanggal_lahir', TRUE),
            'alamat'          => htmlspecialchars($this->input->post('alamat', TRUE)),
            'no_telpon'       => $this->input->post('no_telpon', TRUE),
            'berat_badan'     => $this->input->post('berat_badan', TRUE),
            'tinggi_badan'    => $this->input->post('tinggi_badan', TRUE),
            'golongan_darah'  => $this->input->post('golongan_darah', TRUE),
            'level'           => 'user'
        );

        $this->donor->insert(
            'tb_user',
            $data
        );

        $this->session->set_flashdata(
            'sukses',
            'Registrasi berhasil, silakan login'
        );

        redirect('user/login');
    }

    $data['title'] = "DAFTAR | Sistem Informasi Manajemen Donor Darah";

    $this->load->view(
        'user/daftar',
        $data
    );
    }



}