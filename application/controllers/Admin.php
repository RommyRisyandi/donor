<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller {

     public function __construct()
     {
        parent::__construct();
        $this->load->helper('url');
        $this->load->helper('form');
        $this->load->model(array('donor'));
        $this->load->library('session');
        $this->load->library('form_validation');
        $this->load->library('upload');

        if($this->session->userdata('level')!="admin") {
            redirect('user/login','refresh');
        }
        
     }
     
     public function index()
     {
      $data['title'] = " SI MANDAR | Sistem Informasi Manajemen Donor Darah";
		$this->load->view('admin/layout/head', $data);
		$this->load->view('admin/layout/navbar');
		$this->load->view('admin/layout/sidebar');
		$this->load->view('admin/index');
		$this->load->view('admin/layout/footer');
     }

     public function pendonor()
     {
      $data['title'] = " SI MANDAR | Data Pendonor";
      $data['user'] = $this->donor->get_by_user();
      $this->load->view('admin/layout/head2', $data);
      $this->load->view('admin/layout/navbar');
      $this->load->view('admin/layout/sidebar');
      $this->load->view('admin/pendonor');
      $this->load->view('admin/layout/footer2');
     }

     //FORM JADWAL
     public function jadwal()
     {
      $data['title'] = " SI MANDAR | Data Jadwal Gerai Donor";
      $data['jadwal'] = $this->donor->selectAll('tb_jadwal')->result_object();
      $this->load->view('admin/layout/head2', $data);
		$this->load->view('admin/layout/navbar');
		$this->load->view('admin/layout/sidebar');
		$this->load->view('admin/jadwal/jadwal');
		$this->load->view('admin/layout/footer2');
     }
     
     public function tambah()
     {
      if($this->input->post()){

        $this->form_validation->set_rules(
            'hari',
            'Hari',
            'required'
        );

        $this->form_validation->set_rules(
            'tanggal',
            'Tanggal',
            'required'
        );

        $this->form_validation->set_rules(
            'jam',
            'Jam',
            'required'
        );

        $this->form_validation->set_rules(
            'lokasi',
            'Lokasi',
            'required'
        );

        if($this->form_validation->run() == FALSE){

            $this->session->set_flashdata(
                'gagal',
                validation_errors()
            );

            redirect('admin/tambah');
        }

        $data = array(
            'hari'    => htmlspecialchars($this->input->post('hari', TRUE)),
            'tanggal' => $this->input->post('tanggal', TRUE),
            'jam'     => htmlspecialchars($this->input->post('jam', TRUE)),
            'lokasi'  => htmlspecialchars($this->input->post('lokasi', TRUE))
        );

        $this->donor->insert('tb_jadwal', $data);

        $this->session->set_flashdata(
            'sukses',
            'Jadwal berhasil ditambahkan'
        );

        redirect('admin/jadwal');
    }

    $data['title'] = "SI MANDAR | Tambah Jadwal Gerai Donor";

    $this->load->view('admin/layout/head2',$data);
    $this->load->view('admin/layout/navbar');
    $this->load->view('admin/layout/sidebar');
    $this->load->view('admin/jadwal/tambah');
    $this->load->view('admin/layout/footer2');
   }

     public function edit($id_jadwal)
   {
    $jadwal = $this->donor
                   ->select(
                       'tb_jadwal',
                       ['id_jadwal' => $id_jadwal]
                   )
                   ->row();

    if(!$jadwal){
        show_404();
    }

    if($this->input->post()){

        $this->form_validation->set_rules(
            'hari',
            'Hari',
            'required'
        );

        $this->form_validation->set_rules(
            'tanggal',
            'Tanggal',
            'required'
        );

        $this->form_validation->set_rules(
            'jam',
            'Jam',
            'required'
        );

        $this->form_validation->set_rules(
            'lokasi',
            'Lokasi',
            'required'
        );

        if($this->form_validation->run() == FALSE){

            $this->session->set_flashdata(
                'gagal',
                validation_errors()
            );

            redirect('admin/edit/'.$id_jadwal);
        }

        $data = array(
            'hari'    => htmlspecialchars($this->input->post('hari', TRUE)),
            'tanggal' => $this->input->post('tanggal', TRUE),
            'jam'     => htmlspecialchars($this->input->post('jam', TRUE)),
            'lokasi'  => htmlspecialchars($this->input->post('lokasi', TRUE))
        );

        $this->donor->update(
            'tb_jadwal',
            $data,
            ['id_jadwal' => $id_jadwal]
        );

        $this->session->set_flashdata(
            'sukses',
            'Jadwal berhasil diperbarui'
        );

        redirect('admin/jadwal');
    }

    $data['title'] = "SI MANDAR | Edit Jadwal";
    $data['r'] = $jadwal;

    $this->load->view('admin/layout/head2',$data);
    $this->load->view('admin/layout/navbar');
    $this->load->view('admin/layout/sidebar');
    $this->load->view('admin/jadwal/edit',$data);
    $this->load->view('admin/layout/footer2');
   }

    public function hapus($id)
   {
    $this->donor->delete(
        'tb_jadwal',
        ['id_jadwal' => $id]
    );

    $this->session->set_flashdata(
        'sukses',
        'Jadwal berhasil dihapus'
    );

    redirect('admin/jadwal');
   }

   // FORM DATA KEBUTUHAN
   public function kebutuhan()
   {
      $data['title'] = " SI MANDAR | Data Kebutuhan";
      $data['kebutuhan'] = $this->donor->selectAll('tb_kebutuhan')->result_object();
      $this->load->view('admin/layout/head2', $data);
		$this->load->view('admin/layout/navbar');
		$this->load->view('admin/layout/sidebar');
		$this->load->view('admin/kebutuhan/kebutuhan');
		$this->load->view('admin/layout/footer2');
   }

   public function tambah_k()
   {
    if($this->input->post()){

        $this->form_validation->set_rules(
            'no_rm',
            'Nomor Rekam Medis',
            'required'
        );

        $this->form_validation->set_rules(
            'nama_os',
            'Nama Pasien',
            'required'
        );

        $this->form_validation->set_rules(
            'alamat',
            'Alamat',
            'required'
        );

        $this->form_validation->set_rules(
            'permintaan',
            'Permintaan',
            'required'
        );

        $this->form_validation->set_rules(
            'golongan_darah',
            'Golongan Darah',
            'required'
        );

        $this->form_validation->set_rules(
            'dokter',
            'Dokter',
            'required'
        );

        if($this->form_validation->run() == FALSE){

            $this->session->set_flashdata(
                'gagal',
                validation_errors()
            );

            redirect('admin/tambah_k');
        }

        $data = array(
            'no_rm'           => htmlspecialchars($this->input->post('no_rm', TRUE)),
            'nama_os'         => htmlspecialchars($this->input->post('nama_os', TRUE)),
            'alamat'          => htmlspecialchars($this->input->post('alamat', TRUE)),
            'permintaan'      => htmlspecialchars($this->input->post('permintaan', TRUE)),
            'golongan_darah'  => $this->input->post('golongan_darah', TRUE),
            'dokter'          => htmlspecialchars($this->input->post('dokter', TRUE))
        );

        $this->donor->insert('tb_kebutuhan', $data);

        $this->session->set_flashdata(
            'sukses',
            'Data kebutuhan donor berhasil ditambahkan'
        );

        redirect('admin/kebutuhan');
    }

    $data['title'] = "SI MANDAR | Tambah Kebutuhan";

    $this->load->view('admin/layout/head2',$data);
    $this->load->view('admin/layout/navbar');
    $this->load->view('admin/layout/sidebar');
    $this->load->view('admin/kebutuhan/tambah');
    $this->load->view('admin/layout/footer2');
   }

   public function edit_k($id_kebutuhan)
   {
    $kebutuhan = $this->donor
                      ->select(
                          'tb_kebutuhan',
                          ['id_kebutuhan' => $id_kebutuhan]
                      )
                      ->row();

    if(!$kebutuhan){
        show_404();
    }

    if($this->input->post()){

        $this->form_validation->set_rules(
            'no_rm',
            'Nomor Rekam Medis',
            'required'
        );

        $this->form_validation->set_rules(
            'nama_os',
            'Nama Pasien',
            'required'
        );

        $this->form_validation->set_rules(
            'alamat',
            'Alamat',
            'required'
        );

        $this->form_validation->set_rules(
            'permintaan',
            'Permintaan',
            'required'
        );

        $this->form_validation->set_rules(
            'golongan_darah',
            'Golongan Darah',
            'required'
        );

        $this->form_validation->set_rules(
            'dokter',
            'Dokter',
            'required'
        );

        if($this->form_validation->run() == FALSE){

            $this->session->set_flashdata(
                'gagal',
                validation_errors()
            );

            redirect('admin/edit_k/'.$id_kebutuhan);
        }

        $data = array(
            'no_rm'           => htmlspecialchars($this->input->post('no_rm', TRUE)),
            'nama_os'         => htmlspecialchars($this->input->post('nama_os', TRUE)),
            'alamat'          => htmlspecialchars($this->input->post('alamat', TRUE)),
            'permintaan'      => htmlspecialchars($this->input->post('permintaan', TRUE)),
            'golongan_darah'  => $this->input->post('golongan_darah', TRUE),
            'dokter'          => htmlspecialchars($this->input->post('dokter', TRUE))
        );

        $this->donor->update(
            'tb_kebutuhan',
            $data,
            ['id_kebutuhan' => $id_kebutuhan]
        );

        $this->session->set_flashdata(
            'sukses',
            'Data kebutuhan donor berhasil diperbarui'
        );

        redirect('admin/kebutuhan');
    }

    $data['title'] = "SI MANDAR | Edit Kebutuhan";
    $data['r'] = $kebutuhan;

    $this->load->view('admin/layout/head2',$data);
    $this->load->view('admin/layout/navbar');
    $this->load->view('admin/layout/sidebar');
    $this->load->view('admin/kebutuhan/edit',$data);
    $this->load->view('admin/layout/footer2');
   }

   public function hapus_k($id_kebutuhan)
   {
    $this->donor->delete(
        'tb_kebutuhan',
        ['id_kebutuhan' => $id_kebutuhan]
    );

    $this->session->set_flashdata(
        'sukses',
        'Data kebutuhan donor berhasil dihapus'
    );

    redirect('admin/kebutuhan');
   }

   //  FORM BERITA
   public function berita()
   {
      $data['title'] = " SI MANDAR | Data Informasi & Edukasi";
      $data['berita'] = $this->donor->selectAll('tb_berita')->result_object();
      $this->load->view('admin/layout/head2', $data);
		$this->load->view('admin/layout/navbar');
		$this->load->view('admin/layout/sidebar');
		$this->load->view('admin/berita/berita');
		$this->load->view('admin/layout/footer2');
   }

   public function tambah_b()
   {
    if($this->input->post()) {

        $this->form_validation->set_rules(
            'judul',
            'Judul',
            'required'
        );

        $this->form_validation->set_rules(
            'tanggal',
            'Tanggal',
            'required'
        );

        $this->form_validation->set_rules(
            'isi',
            'Isi Berita',
            'required'
        );

        if($this->form_validation->run() == FALSE){

            $this->session->set_flashdata(
                'gagal',
                validation_errors()
            );
             

            redirect('admin/tambah_b');
        }

        $config['upload_path']   = './assets/upload/foto/';
        $config['allowed_types'] = 'jpg|jpeg|png|gif|webp';
        $config['encrypt_name']  = TRUE;
        $config['max_size']      = 2048;

        $this->upload->initialize($config);

        if(!$this->upload->do_upload('userfile')){

            $this->session->set_flashdata(
                'gagal',
                $this->upload->display_errors()
            );

            redirect('admin/tambah_b');
        }

        $upload = $this->upload->data();

        $data = array(
            'judul'   => htmlspecialchars($this->input->post('judul', TRUE)),
            'tanggal' => $this->input->post('tanggal', TRUE),
            'isi'     => htmlspecialchars($this->input->post('isi', TRUE)),
            'foto'    => $upload['file_name']
        );

        $this->donor->insert('tb_berita', $data);

        $this->session->set_flashdata(
            'sukses',
            'Berita berhasil ditambahkan'
        );

        redirect('admin/berita');
    }

    $data['title'] = "SI MANDAR | Tambah Informasi & Edukasi";

    $this->load->view('admin/layout/head3',$data);
    $this->load->view('admin/layout/navbar');
    $this->load->view('admin/layout/sidebar');
    $this->load->view('admin/berita/tambah');
    $this->load->view('admin/layout/footer3');
   }

   public function edit_b($id_berita)
   {
    $berita = $this->donor
                   ->select(
                       'tb_berita',
                       ['id_berita' => $id_berita]
                   )
                   ->row();

    if(!$berita){
        show_404();
    }

    if($this->input->post()){

        $this->form_validation->set_rules(
            'judul',
            'Judul',
            'required'
        );

        $this->form_validation->set_rules(
            'tanggal',
            'Tanggal',
            'required'
        );

        $this->form_validation->set_rules(
            'isi',
            'Isi Berita',
            'required'
        );

        if($this->form_validation->run() == FALSE){

            $this->session->set_flashdata(
                'gagal',
                validation_errors()
            );

            redirect('admin/edit_b/'.$id_berita);
        }

        $data = array(
            'judul'   => htmlspecialchars(
                            $this->input->post('judul', TRUE)
                         ),
            'tanggal' => $this->input->post('tanggal', TRUE),
            'isi'     => htmlspecialchars(
                            $this->input->post('isi', TRUE)
                         )
        );

        if(!empty($_FILES['userfile']['name'])){

            $config['upload_path']   = './assets/upload/foto/';
            $config['allowed_types'] = 'jpg|jpeg|png|gif|webp';
            $config['encrypt_name']  = TRUE;
            $config['max_size']      = 2048;

            
            $this->upload->initialize($config);

            if(!$this->upload->do_upload('userfile')){

                $this->session->set_flashdata(
                    'gagal',
                    $this->upload->display_errors()
                );
                

                redirect('admin/edit_b/'.$id_berita);
            }

            $upload = $this->upload->data();

            $data['foto'] = $upload['file_name'];

            if(!empty($berita->foto)){

                $file =
                    FCPATH.'assets/upload/foto/'.
                    $berita->foto;

                if(file_exists($file)){
                    unlink($file);
                }
            }
        }

        $this->donor->update(
            'tb_berita',
            $data,
            ['id_berita' => $id_berita]
        );

        $this->session->set_flashdata(
            'sukses',
            'Berita berhasil diperbarui'
        );

        redirect('admin/berita');
    }

    $data['title'] = "SI MANDAR | Edit Informasi & Edukasi";
    $data['r'] = $berita;

    $this->load->view('admin/layout/head3',$data);
    $this->load->view('admin/layout/navbar');
    $this->load->view('admin/layout/sidebar');
    $this->load->view('admin/berita/edit',$data);
    $this->load->view('admin/layout/footer3');
   }

   public function hapus_b($id_berita)
   {
    $berita = $this->donor
                   ->select(
                       'tb_berita',
                       ['id_berita'=>$id_berita]
                   )
                   ->row();

    if($berita){

        if(!empty($berita->foto)){

            $file =
                FCPATH.'assets/upload/foto/'.
                $berita->foto;

            if(file_exists($file)){
                unlink($file);
            }
        }

        $this->donor->delete(
            'tb_berita',
            ['id_berita'=>$id_berita]
        );
    }

    $this->session->set_flashdata(
        'sukses',
        'Berita berhasil dihapus'
    );

    redirect('admin/berita');
   }
   // Form Riwayat Donor
   public function riwayat()
   {
      $data['title'] = " SI MANDAR | Data Riwayat Donor";
      // $data['donor'] = $this->donor->selectAll('tb_donor')->result_object();
      $data['jadwal'] = $this->donor->get_jadwal_query();
      $this->load->view('admin/layout/head2', $data);
		$this->load->view('admin/layout/navbar');
		$this->load->view('admin/layout/sidebar');
		$this->load->view('admin/riwayat/riwayat');
		$this->load->view('admin/layout/footer2');
   }
   
   public function tambah_r()
   {
    if($this->input->post()){

        $this->form_validation->set_rules(
            'nama',
            'Nama Pendonor',
            'required'
        );

        $this->form_validation->set_rules(
            'golongan_darah',
            'Golongan Darah',
            'required'
        );

        $this->form_validation->set_rules(
            'id_jadwal',
            'Lokasi Donor',
            'required'
        );

        if($this->form_validation->run() == FALSE){

            $this->session->set_flashdata(
                'gagal',
                validation_errors()
            );

            redirect('admin/tambah_r');
        }

        $data = array(
            'nama'            => htmlspecialchars(
                                    $this->input->post(
                                        'nama',
                                        TRUE
                                    )
                                ),
            'golongan_darah'  => $this->input->post(
                                    'golongan_darah',
                                    TRUE
                                ),
            'id_jadwal'       => $this->input->post(
                                    'id_jadwal',
                                    TRUE
                                )
        );

        $this->donor->insert(
            'tb_donor',
            $data
        );

        $this->session->set_flashdata(
            'sukses',
            'Data pendonor berhasil ditambahkan'
        );

        redirect('admin/riwayat');
    }

    $data['title'] = 'SI MANDAR | Tambah Riwayat Pendonor';

    $data['jadwal'] = $this->donor->get_jadwal2_query();

    $this->load->view('admin/layout/head2',$data);
    $this->load->view('admin/layout/navbar');
    $this->load->view('admin/layout/sidebar');
    $this->load->view('admin/riwayat/tambah',$data);
    $this->load->view('admin/layout/footer2');
   }

   public function edit_r($id_donor)
   {
    $donor = $this->donor
                  ->select(
                      'tb_donor',
                      ['id_donor' => $id_donor]
                  )
                  ->row();

    if(!$donor){
        show_404();
    }

    if($this->input->post()){

        $this->form_validation->set_rules(
            'nama',
            'Nama Pendonor',
            'required'
        );

        $this->form_validation->set_rules(
            'golongan_darah',
            'Golongan Darah',
            'required'
        );

        $this->form_validation->set_rules(
            'id_jadwal',
            'Lokasi Donor',
            'required'
        );

        if($this->form_validation->run() == FALSE){

            $this->session->set_flashdata(
                'gagal',
                validation_errors()
            );

            redirect('admin/edit_r/'.$id_donor);
        }

        $data = array(
            'nama'            => htmlspecialchars(
                                    $this->input->post(
                                        'nama',
                                        TRUE
                                    )
                                ),
            'golongan_darah'  => $this->input->post(
                                    'golongan_darah',
                                    TRUE
                                ),
            'id_jadwal'       => $this->input->post(
                                    'id_jadwal',
                                    TRUE
                                )
        );

        $this->donor->update(
            'tb_donor',
            $data,
            ['id_donor' => $id_donor]
        );

        $this->session->set_flashdata(
            'sukses',
            'Data pendonor berhasil diperbarui'
        );

        redirect('admin/riwayat');
    }

    $data['title'] = 'SI MANDAR | Edit Riwayat Pendonor';
    $data['r'] = $donor;

    $data['jadwal'] = $this->donor->get_jadwal2_query();

    $this->load->view('admin/layout/head2',$data);
    $this->load->view('admin/layout/navbar');
    $this->load->view('admin/layout/sidebar');
    $this->load->view('admin/riwayat/edit',$data);
    $this->load->view('admin/layout/footer2');
   }

   public function hapus_r($id_donor)
   {
    $this->donor->delete(
        'tb_donor',
        ['id_donor' => $id_donor]
    );

    $this->session->set_flashdata(
        'sukses',
        'Data pendonor berhasil dihapus'
    );

    redirect('admin/riwayat');
   }

   // Form Stok
   public function stok()
   {
      $data['title'] = " SI MANDAR | Data Stok Darah";
      $data['stok'] = $this->donor->selectAll('tb_stok')->result_object();
      $this->load->view('admin/layout/head2', $data);
		$this->load->view('admin/layout/navbar');
		$this->load->view('admin/layout/sidebar');
		$this->load->view('admin/stok/stok');
		$this->load->view('admin/layout/footer2');
   }
   
   public function tambah_s()
   {
    if($this->input->post()){

        $this->form_validation->set_rules(
            'kode_darah',
            'Kode Darah',
            'required'
        );

        $this->form_validation->set_rules(
            'golongan_darah',
            'Golongan Darah',
            'required'
        );

        $this->form_validation->set_rules(
            'keterangan',
            'Keterangan',
            'required'
        );

        if($this->form_validation->run() == FALSE){

            $this->session->set_flashdata(
                'gagal',
                validation_errors()
            );

            redirect('admin/tambah_s');
        }

        $data = array(
            'kode_darah'     => htmlspecialchars(
                                  $this->input->post(
                                      'kode_darah',
                                      TRUE
                                  )
                               ),
            'golongan_darah' => $this->input->post(
                                  'golongan_darah',
                                  TRUE
                               ),
            'keterangan'     => htmlspecialchars(
                                  $this->input->post(
                                      'keterangan',
                                      TRUE
                                  )
                               )
        );

        $this->donor->insert(
            'tb_stok',
            $data
        );

        $this->session->set_flashdata(
            'sukses',
            'Data stok darah berhasil ditambahkan'
        );

        redirect('admin/stok');
    }

    $data['title'] = "SI MANDAR | Tambah Stok Darah";

    $this->load->view('admin/layout/head2',$data);
    $this->load->view('admin/layout/navbar');
    $this->load->view('admin/layout/sidebar');
    $this->load->view('admin/stok/tambah');
    $this->load->view('admin/layout/footer2');
   }

   public function edit_s($id_stok)
   {
    $stok = $this->donor
                 ->select(
                     'tb_stok',
                     ['id_stok' => $id_stok]
                 )
                 ->row();

    if(!$stok){
        show_404();
    }

    if($this->input->post()){

        $this->form_validation->set_rules(
            'kode_darah',
            'Kode Darah',
            'required'
        );

        $this->form_validation->set_rules(
            'golongan_darah',
            'Golongan Darah',
            'required'
        );

        $this->form_validation->set_rules(
            'keterangan',
            'Keterangan',
            'required'
        );

        if($this->form_validation->run() == FALSE){

            $this->session->set_flashdata(
                'gagal',
                validation_errors()
            );

            redirect('admin/edit_s/'.$id_stok);
        }

        $data = array(
            'kode_darah'     => htmlspecialchars(
                                  $this->input->post(
                                      'kode_darah',
                                      TRUE
                                  )
                               ),
            'golongan_darah' => $this->input->post(
                                  'golongan_darah',
                                  TRUE
                               ),
            'keterangan'     => htmlspecialchars(
                                  $this->input->post(
                                      'keterangan',
                                      TRUE
                                  )
                               )
        );

        $this->donor->update(
            'tb_stok',
            $data,
            ['id_stok' => $id_stok]
        );

        $this->session->set_flashdata(
            'sukses',
            'Data stok darah berhasil diperbarui'
        );

        redirect('admin/stok');
    }

    $data['title'] = "SI MANDAR | Edit Stok Darah";
    $data['r'] = $stok;

    $this->load->view('admin/layout/head2',$data);
    $this->load->view('admin/layout/navbar');
    $this->load->view('admin/layout/sidebar');
    $this->load->view('admin/stok/edit',$data);
    $this->load->view('admin/layout/footer2');
   }

   public function hapus_s($id_stok)
   {
    $this->donor->delete(
        'tb_stok',
        ['id_stok' => $id_stok]
    );

    $this->session->set_flashdata(
        'sukses',
        'Data stok darah berhasil dihapus'
    );

    redirect('admin/stok');
   }
    
   public function logout()
	{
		$this->session->set_userdata('email', FALSE);
		$this->session->sess_destroy();
		redirect('user/login');
	}
}