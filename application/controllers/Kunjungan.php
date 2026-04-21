<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kunjungan extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        date_default_timezone_set('Asia/Jakarta');
        $this->load->model('Kunjungan_model');
        $this->load->library('form_validation');
    }

    // Halaman form kunjungan
    public function index($id_destinasi = null)
{
    $data['destinasi'] = $this->Kunjungan_model->getDestinasi();
    $data['selected_destinasi'] = $id_destinasi; // simpan id yang diklik (kalau ada)
    $this->load->view('form_kunjungan', $data);
}

    
    public function welcome()
    {
        $this->load->view('welcome');
    }

    public function thank_you()
    {
        $this->load->view('thank_you');
    }


    // Simpan data form kunjungan
   public function simpan()
{
    // Validasi input
    $this->form_validation->set_rules('nama', 'Nama', 'required');
    $this->form_validation->set_rules('telepon', 'No. Telepon', 'required');
    $this->form_validation->set_rules('jenis', 'Jenis Kunjungan', 'required');
    $this->form_validation->set_rules('destinasi', 'Destinasi', 'required');

    if ($this->input->post('jenis') == 'kelompok') {
        $this->form_validation->set_rules('nama_kelompok', 'Nama Kelompok', 'required');
        $this->form_validation->set_rules('jumlah_peserta', 'Jumlah Peserta', 'required|numeric|greater_than[0]');
    }

    if ($this->form_validation->run() == FALSE) {
        $data['destinasi'] = $this->Kunjungan_model->getDestinasi();
        $this->load->view('form_kunjungan', $data);
    } else {

        // Cek jenis kunjungan
        if ($this->input->post('jenis') == 'individu') {
            // Simpan ke tabel kunjungan (individu)
            $data_kunjungan = [
                'nama'         => $this->input->post('nama'),
                'no_telp'      => $this->input->post('telepon'),
                'tipe'         => 'individu',
                'id_destinasi' => $this->input->post('destinasi'),
                'created_at'   => date('Y-m-d H:i:s')
            ];
            $this->Kunjungan_model->insertKunjungan($data_kunjungan);
        } else {
            // Simpan ke tabel kunjungan_kelompok
            $data_kelompok = [
                'nama'           => $this->input->post('nama'),
                'nama_kelompok'  => $this->input->post('nama_kelompok'),
                'jumlah_peserta' => $this->input->post('jumlah_peserta'),
                'id_destinasi'   => $this->input->post('destinasi'),
                'created_at'     => date('Y-m-d H:i:s')
            ];
            $this->Kunjungan_model->insertKelompok($data_kelompok);
        }

        $this->session->set_flashdata('success', 'Data kunjungan berhasil disimpan!');
        redirect('kunjungan/thank_you');
    }
}


    public function simpan_kelompok()
    {
        $data = [
            'nama_kelompok'   => $this->input->post('nama_kelompok'),
            'jumlah_peserta'  => $this->input->post('jumlah_peserta'),
            'id_destinasi'    => $this->input->post('id_destinasi'),
            'created_at'      => date('Y-m-d H:i:s')
        ];

        $this->Kunjungan_model->insertKelompok($data);
        $this->session->set_flashdata('success', 'Data kunjungan kelompok berhasil disimpan');
        redirect('kunjungan');
    }

    
}
