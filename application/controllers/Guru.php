<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Guru extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->model('Guru_model');
        $this->load->model('Auth_model'); // for profil
        $this->cek_login();
    }

    private function cek_login()
    {
        if (!$this->session->userdata('logged_in') || $this->session->userdata('role') !== 'guru') {
            redirect('auth/login');
        }
    }

    public function index()
    {
        redirect('guru/dashboard');
    }

    public function dashboard()
    {
        $id_guru = $this->session->userdata('user_id');
        $data['statistik'] = $this->Guru_model->get_statistik_hari_ini($id_guru);

        $data['content'] = 'guru/dashboard';
        $this->load->view('guru/layout', $data);
    }

    // ===================================
    // INPUT ABSENSI
    // ===================================
    public function absensi()
    {
        $id_guru = $this->session->userdata('user_id');
        $data['jadwal'] = $this->Guru_model->get_jadwal_guru($id_guru);

        $data['content'] = 'guru/absensi';
        $this->load->view('guru/layout', $data);
    }

    public function input_absensi($id_jadwal)
    {
        $id_guru = $this->session->userdata('user_id');
        $jadwal = $this->Guru_model->get_jadwal_by_id($id_jadwal, $id_guru);

        if (!$jadwal) {
            show_404();
        }

        $tanggal = $this->input->get('tanggal') ? $this->input->get('tanggal') : date('Y-m-d');
        
        $data['jadwal'] = $jadwal;
        $data['tanggal'] = $tanggal;
        $data['siswa'] = $this->Guru_model->get_siswa_by_kelas($jadwal->id_kelas);
        $data['absensi_hari_ini'] = $this->Guru_model->get_absensi_tanggal_jadwal($id_jadwal, $tanggal);

        if ($this->input->post()) {
            $status_absensi = $this->input->post('status'); // array [id_siswa => status]
            
            foreach ($data['siswa'] as $s) {
                $status = isset($status_absensi[$s->id]) ? $status_absensi[$s->id] : 'alpha';
                
                // Cek apakah sudah ada data
                if (isset($data['absensi_hari_ini'][$s->id])) {
                    // Update
                    $id_absensi = $data['absensi_hari_ini'][$s->id]->id;
                    $this->Guru_model->update_absensi($id_absensi, [
                        'status' => $status
                    ]);
                } else {
                    // Insert
                    $this->Guru_model->insert_absensi([
                        'id_siswa' => $s->id,
                        'id_jadwal' => $id_jadwal,
                        'tanggal' => $tanggal,
                        'jam_masuk' => date('H:i:s'),
                        'status' => $status
                    ]);
                }
            }
            $this->session->set_flashdata('success', 'Data absensi berhasil disimpan!');
            redirect('guru/input_absensi/' . $id_jadwal . '?tanggal=' . $tanggal);
        }

        $data['content'] = 'guru/input_absensi';
        $this->load->view('guru/layout', $data);
    }

    // ===================================
    // LAPORAN ABSENSI
    // ===================================
    public function laporan()
    {
        $id_guru = $this->session->userdata('user_id');
        $bulan = $this->input->get('bulan') ? $this->input->get('bulan') : date('m');
        $tahun = $this->input->get('tahun') ? $this->input->get('tahun') : date('Y');

        $data['laporan'] = $this->Guru_model->get_laporan($id_guru, $bulan, $tahun);
        $data['bulan'] = $bulan;
        $data['tahun'] = $tahun;

        $data['content'] = 'guru/laporan';
        $this->load->view('guru/layout', $data);
    }

    // ===================================
    // PROFIL
    // ===================================
    public function profil()
    {
        $id_guru = $this->session->userdata('user_id');
        $data['guru'] = $this->Auth_model->get_user_by_id($id_guru);

        $data['content'] = 'guru/profil';
        $this->load->view('guru/layout', $data);
    }

    public function update_profil()
    {
        $id_guru = $this->session->userdata('user_id');
        
        $update_data = [
            'name' => $this->input->post('name'),
            'email' => $this->input->post('email')
        ];

        if ($this->input->post('password')) {
            $update_data['password'] = password_hash($this->input->post('password'), PASSWORD_DEFAULT);
        }

        $this->db->where('id', $id_guru);
        $this->db->update('users', $update_data);
        
        // Update session name
        $this->session->set_userdata('name', $this->input->post('name'));

        $this->session->set_flashdata('success', 'Profil berhasil diupdate!');
        redirect('guru/profil');
    }
}
