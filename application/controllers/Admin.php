<?php
defined('BASEPATH') OR exit('No direct script access allowed');

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class Admin extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Admin_model');
        $this->load->library('session');
        $this->load->library('form_validation');
    }

    private function cek_login()
    {
        if (!$this->session->userdata('logged_in') || $this->session->userdata('role') !== 'admin') {
            redirect('auth/login');
        }
    }

    public function index()
    {
        redirect('admin/dashboard');
    }

    public function dashboard()
    {
        $this->cek_login();

        $data['total_guru'] = $this->db->where('role', 'guru')->count_all_results('users');
        $data['total_kelas'] = $this->db->count_all('kelas');
        $data['total_siswa'] = $this->db->count_all('siswa');
        $data['total_scans_today'] = $this->Admin_model->get_total_scans_today();
        $data['recent_scans'] = $this->Admin_model->get_recent_scans(5);

        $this->load->view('admin/dashboard', $data);
    }




public function profil()
{
    $this->cek_login();
    $admin_id = $this->session->userdata('user_id');
    $data['admin'] = $this->Admin_model->getById($admin_id);

    $this->load->view('admin/profil', $data);
}

public function update_profil()
{
    $this->cek_login();
    $id_admin = $this->input->post('id_admin');
    $nama_lengkap = $this->input->post('nama_lengkap');
    $username = $this->input->post('username');
    $password = $this->input->post('password');

    // validasi sederhana
    if (empty($nama_lengkap) || empty($username)) {
        $this->session->set_flashdata('error', 'Nama lengkap dan username wajib diisi!');
        redirect('admin/profil');
    }

    // data update dasar
    $data_update = [
        'name'  => $nama_lengkap,
        'email' => $username
    ];

    // kalau password diisi, hash dulu sebelum disimpan
    if (!empty($password)) {
        $data_update['password'] = password_hash($password, PASSWORD_DEFAULT);
    }

    // update ke database users
    $this->db->where('id', $id_admin);
    $this->db->where('role', 'admin');
    $update = $this->db->update('users', $data_update);

    if ($update) {
        // update session data
        $this->session->set_userdata('name', $nama_lengkap);
        $this->session->set_userdata('email', $username);
        $this->session->set_flashdata('success', 'Profil berhasil diperbarui!');
    } else {
        $this->session->set_flashdata('error', 'Gagal memperbarui profil!');
    }

    redirect('admin/profil');
}

public function update_password()
{
    $this->cek_login();
    $admin_id = $this->session->userdata('user_id');

    $password_lama = $this->input->post('password_lama');
    $password_baru = $this->input->post('password_baru');

    $admin = $this->Admin_model->getById($admin_id);

    if ($admin && password_verify($password_lama, $admin->password)) {
        $this->Admin_model->update($admin_id, [
            'password' => password_hash($password_baru, PASSWORD_DEFAULT)
        ]);
        $this->session->set_flashdata('success', 'Password berhasil diubah');
    } else {
        $this->session->set_flashdata('error', 'Password lama salah');
    }

    redirect('admin/profil');
}


    // ==========================================
    // 👨‍🏫 CRUD DATA GURU
    // ==========================================
    public function guru()
    {
        $this->cek_login();
        $data['guru'] = $this->Admin_model->get_all_guru();
        $this->load->view('admin/guru', $data);
    }

    public function add_guru()
    {
        $this->cek_login();
        if ($this->input->post()) {
            $nip = $this->input->post('nip');
            $email = $this->input->post('email');
            $no_telp = $this->input->post('no_telp');

            if (!empty($nip) && !is_numeric($nip)) {
                $this->session->set_flashdata('error', 'NIP harus berupa angka');
                redirect('admin/add_guru');
            }

            if (!empty($no_telp) && !is_numeric($no_telp)) {
                $this->session->set_flashdata('error', 'No. Telp harus berupa angka');
                redirect('admin/add_guru');
            }

            // Cek apakah NIP sudah terdaftar
            if (!empty($nip)) {
                $this->db->where('nip', $nip);
                $existing_nip = $this->db->get('users')->row();
                if ($existing_nip) {
                    $this->session->set_flashdata('error', 'NIP tidak boleh sama');
                    redirect('admin/add_guru');
                }
            }

            // Cek apakah Email sudah terdaftar
            $this->db->where('email', $email);
            $existing_email = $this->db->get('users')->row();
            if ($existing_email) {
                $this->session->set_flashdata('error', 'Email tidak boleh sama');
                redirect('admin/add_guru');
            }

            $data = [
                'nip' => $nip,
                'name' => $this->input->post('name'),
                'email' => $email,
                'password' => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
                'alamat' => $this->input->post('alamat'),
                'no_telp' => $this->input->post('no_telp'),
                'role' => 'guru'
            ];
            $this->Admin_model->insert_guru($data);
            $this->session->set_flashdata('success', 'Data guru berhasil ditambahkan!');
            redirect('admin/guru');
        }
        $this->load->view('admin/add_guru');

    }

    public function edit_guru($id)
    {
        $this->cek_login();
        $data['guru'] = $this->Admin_model->get_guru_by_id($id);
        if (!$data['guru']) show_404();

        if ($this->input->post()) {
            $nip = $this->input->post('nip');
            $email = $this->input->post('email');
            $no_telp = $this->input->post('no_telp');

            if (!empty($nip) && !is_numeric($nip)) {
                $this->session->set_flashdata('error', 'NIP harus berupa angka');
                redirect('admin/edit_guru/' . $id);
            }

            if (!empty($no_telp) && !is_numeric($no_telp)) {
                $this->session->set_flashdata('error', 'No. Telp harus berupa angka');
                redirect('admin/edit_guru/' . $id);
            }

            // Cek apakah NIP sudah terdaftar untuk guru lain
            if (!empty($nip)) {
                $this->db->where('nip', $nip);
                $this->db->where('id !=', $id);
                $existing_nip = $this->db->get('users')->row();
                if ($existing_nip) {
                    $this->session->set_flashdata('error', 'NIP tidak boleh sama');
                    redirect('admin/edit_guru/' . $id);
                }
            }

            // Cek apakah Email sudah terdaftar untuk guru lain
            $this->db->where('email', $email);
            $this->db->where('id !=', $id);
            $existing_email = $this->db->get('users')->row();
            if ($existing_email) {
                $this->session->set_flashdata('error', 'Email tidak boleh sama');
                redirect('admin/edit_guru/' . $id);
            }

            $update_data = [
                'nip' => $nip,
                'name' => $this->input->post('name'),
                'email' => $email,
                'alamat' => $this->input->post('alamat'),
                'no_telp' => $this->input->post('no_telp')
            ];
            if ($this->input->post('password')) {
                $update_data['password'] = password_hash($this->input->post('password'), PASSWORD_DEFAULT);
            }
            $this->Admin_model->update_guru($id, $update_data);
            $this->session->set_flashdata('success', 'Data guru berhasil diupdate!');
            redirect('admin/guru');
        }
        $this->load->view('admin/edit_guru', $data);
    }


    public function delete_guru($id)
    {
        $this->cek_login();
        $this->Admin_model->delete_guru($id);
        $this->session->set_flashdata('success', 'Data guru berhasil dihapus!');
        redirect('admin/guru');
    }

    // ==========================================
    // 🏫 CRUD DATA KELAS
    // ==========================================
    public function kelas()
    {
        $this->cek_login();
        $data['kelas'] = $this->Admin_model->get_all_kelas();
        $this->load->view('admin/kelas', $data);
    }

    public function add_kelas()
    {
        $this->cek_login();
        if ($this->input->post()) {
            $data = [
                'nama_kelas' => $this->input->post('nama_kelas')
            ];
            $this->Admin_model->insert_kelas($data);
            $this->session->set_flashdata('success', 'Data kelas berhasil ditambahkan!');
            redirect('admin/kelas');
        }
        $this->load->view('admin/add_kelas');
    }

    public function edit_kelas($id)
    {
        $this->cek_login();
        $data['kelas'] = $this->Admin_model->get_kelas_by_id($id);
        if (!$data['kelas']) show_404();

        if ($this->input->post()) {
            $update_data = [
                'nama_kelas' => $this->input->post('nama_kelas')
            ];
            $this->Admin_model->update_kelas($id, $update_data);
            $this->session->set_flashdata('success', 'Data kelas berhasil diupdate!');
            redirect('admin/kelas');
        }
        $this->load->view('admin/edit_kelas', $data);
    }

    public function delete_kelas($id)
    {
        $this->cek_login();
        $this->Admin_model->delete_kelas($id);
        $this->session->set_flashdata('success', 'Data kelas berhasil dihapus!');
        redirect('admin/kelas');
    }

    // ==========================================
    // 🎓 CRUD DATA SISWA
    // ==========================================
    public function siswa()
    {
        $this->cek_login();
        $data['siswa'] = $this->Admin_model->get_all_siswa();
        $this->load->view('admin/siswa', $data);
    }

    public function add_siswa()
    {
        $this->cek_login();
        $data['kelas'] = $this->Admin_model->get_all_kelas();

        if ($this->input->post()) {
            $nis = $this->input->post('nis');

            if (!is_numeric($nis)) {
                $this->session->set_flashdata('error', 'NIS harus berupa angka');
                redirect('admin/add_siswa');
            }
            
            // Cek apakah NIS sudah terdaftar
            $this->db->where('nis', $nis);
            $existing_siswa = $this->db->get('siswa')->row();
            if ($existing_siswa) {
                $this->session->set_flashdata('error', 'NIS tidak boleh sama');
                redirect('admin/add_siswa');
            }

            $qr_folder = FCPATH . 'assets/qrcode_siswa/';

            if (!file_exists($qr_folder)) {
                mkdir($qr_folder, 0777, true);
            }

            $qr_image = $nis . '.png';
            $qr_path = $qr_folder . $qr_image;

            if (!file_exists($qr_path)) {
                $this->load->library('QR_code/Ciqrcode');
                $params['data'] = $nis;
                $params['savename'] = $qr_path;
                $params['size'] = 6;
                $this->ciqrcode->generate($params);
            }

            $insert_data = [
                'nama' => $this->input->post('nama'),
                'nis' => $nis,
                'id_kelas' => $this->input->post('id_kelas'),
                'alamat' => $this->input->post('alamat'),
                'qr_code' => $qr_image
            ];

            $this->Admin_model->insert_siswa($insert_data);
            $this->session->set_flashdata('success', 'Data siswa berhasil ditambahkan beserta QR Code!');
            redirect('admin/siswa');
        }

        $this->load->view('admin/add_siswa', $data);
    }

    public function edit_siswa($id)
    {
        $this->cek_login();
        $data['siswa'] = $this->Admin_model->get_siswa_by_id($id);
        $data['kelas'] = $this->Admin_model->get_all_kelas();
        if (!$data['siswa']) show_404();

        if ($this->input->post()) {
            $nis = $this->input->post('nis');

            if (!is_numeric($nis)) {
                $this->session->set_flashdata('error', 'NIS harus berupa angka');
                redirect('admin/edit_siswa/' . $id);
            }

            // Cek apakah NIS sudah terdaftar untuk siswa lain
            $this->db->where('nis', $nis);
            $this->db->where('id !=', $id);
            $existing_siswa = $this->db->get('siswa')->row();
            if ($existing_siswa) {
                $this->session->set_flashdata('error', 'NIS tidak boleh sama');
                redirect('admin/edit_siswa/' . $id);
            }

            $update_data = [
                'nama' => $this->input->post('nama'),
                'nis' => $nis,
                'id_kelas' => $this->input->post('id_kelas'),
                'alamat' => $this->input->post('alamat')
            ];


            // If NIS changed, generate new QR Code
            if ($data['siswa']->nis !== $nis) {
                $qr_folder = FCPATH . 'assets/qrcode_siswa/';
                if (!file_exists($qr_folder)) {
                    mkdir($qr_folder, 0777, true);
                }
                $qr_image = $nis . '.png';
                $qr_path = $qr_folder . $qr_image;

                if (!file_exists($qr_path)) {
                    $this->load->library('QR_code/Ciqrcode');
                    $params['data'] = $nis;
                    $params['savename'] = $qr_path;
                    $params['size'] = 6;
                    $this->ciqrcode->generate($params);
                }
                $update_data['qr_code'] = $qr_image;

                // Optionally delete old QR code if not used elsewhere
                $old_qr_path = $qr_folder . $data['siswa']->qr_code;
                if (file_exists($old_qr_path) && $data['siswa']->qr_code) {
                    unlink($old_qr_path);
                }
            }

            $this->Admin_model->update_siswa($id, $update_data);
            $this->session->set_flashdata('success', 'Data siswa berhasil diupdate!');
            redirect('admin/siswa');
        }

        $this->load->view('admin/edit_siswa', $data);
    }

    public function delete_siswa($id)
    {
        $this->cek_login();
        $siswa = $this->Admin_model->get_siswa_by_id($id);
        if ($siswa) {
            $qr_path = FCPATH . 'assets/qrcode_siswa/' . $siswa->qr_code;
            if (file_exists($qr_path) && $siswa->qr_code) {
                unlink($qr_path);
            }
            $this->Admin_model->delete_siswa($id);
            $this->session->set_flashdata('success', 'Data siswa berhasil dihapus!');
        }
        redirect('admin/siswa');
    }

   

    // ==========================================
    // ⏱️ READ LOG SCAN
    // ==========================================
    public function log_scan()
    {
        $this->cek_login();
        
        $id_kelas = $this->input->get('id_kelas');
        if ($id_kelas) {
            $data['kelas_detail'] = $this->Admin_model->get_kelas_by_id($id_kelas);
            if (!$data['kelas_detail']) {
                show_404();
            }
            $data['log_scan'] = $this->Admin_model->get_log_scan_by_kelas($id_kelas);
            $this->load->view('admin/log_scan_detail', $data);
        } else {
            $data['kelas'] = $this->Admin_model->get_all_kelas_with_stats();
            $this->load->view('admin/log_scan', $data);
        }
    }


    // ==========================================
    // 📅 CRUD DATA JADWAL
    // ==========================================
    public function jadwal()
    {
        $this->cek_login();
        $data['jadwal'] = $this->Admin_model->get_all_jadwal();
        $this->load->view('admin/jadwal', $data);
    }

    public function add_jadwal()
    {
        $this->cek_login();
        $data['guru'] = $this->Admin_model->get_all_guru();
        $data['kelas'] = $this->Admin_model->get_all_kelas();
        $data['mapel'] = $this->Admin_model->get_all_mapel();

        if ($this->input->post()) {
            $id_guru = $this->input->post('id_guru');
            $id_kelas = $this->input->post('id_kelas');
            $id_mapel = $this->input->post('id_mapel');
            $hari = $this->input->post('hari');
            $jam_mulai = $this->input->post('jam_mulai');
            $jam_selesai = $this->input->post('jam_selesai');

            // 1. Cek Bentrok Kelas (Class Clash)
            $this->db->where('hari', $hari);
            $this->db->where('id_kelas', $id_kelas);
            $this->db->where('jam_mulai <', $jam_selesai);
            $this->db->where('jam_selesai >', $jam_mulai);
            $class_clash = $this->db->get('jadwal')->row();

            if ($class_clash) {
                $this->session->set_flashdata('error', 'Jadwal bentrok! Kelas ini sudah memiliki pelajaran lain pada waktu tersebut.');
                redirect('admin/add_jadwal');
            }

            // 2. Cek Bentrok Guru (Teacher Clash)
            $this->db->where('hari', $hari);
            $this->db->where('id_guru', $id_guru);
            $this->db->where('jam_mulai <', $jam_selesai);
            $this->db->where('jam_selesai >', $jam_mulai);
            $guru_clash = $this->db->get('jadwal')->row();

            if ($guru_clash) {
                $this->session->set_flashdata('error', 'Jadwal bentrok! Guru tersebut sudah memiliki jadwal mengajar di kelas lain pada waktu tersebut.');
                redirect('admin/add_jadwal');
            }

            $insert_data = [
                'id_guru' => $id_guru,
                'id_kelas' => $id_kelas,
                'id_mapel' => $id_mapel,
                'hari' => $hari,
                'jam_mulai' => $jam_mulai,
                'jam_selesai' => $jam_selesai
            ];
            $this->Admin_model->insert_jadwal($insert_data);
            $this->session->set_flashdata('success', 'Data jadwal berhasil ditambahkan!');
            redirect('admin/jadwal');
        }

        $this->load->view('admin/add_jadwal', $data);
    }

    public function edit_jadwal($id)
    {
        $this->cek_login();
        $data['jadwal'] = $this->Admin_model->get_jadwal_by_id($id);
        $data['guru'] = $this->Admin_model->get_all_guru();
        $data['kelas'] = $this->Admin_model->get_all_kelas();
        $data['mapel'] = $this->Admin_model->get_all_mapel();
        if (!$data['jadwal']) show_404();

        if ($this->input->post()) {
            $id_guru = $this->input->post('id_guru');
            $id_kelas = $this->input->post('id_kelas');
            $id_mapel = $this->input->post('id_mapel');
            $hari = $this->input->post('hari');
            $jam_mulai = $this->input->post('jam_mulai');
            $jam_selesai = $this->input->post('jam_selesai');

            // 1. Cek Bentrok Kelas (Class Clash)
            $this->db->where('id !=', $id);
            $this->db->where('hari', $hari);
            $this->db->where('id_kelas', $id_kelas);
            $this->db->where('jam_mulai <', $jam_selesai);
            $this->db->where('jam_selesai >', $jam_mulai);
            $class_clash = $this->db->get('jadwal')->row();

            if ($class_clash) {
                $this->session->set_flashdata('error', 'Jadwal bentrok! Kelas ini sudah memiliki pelajaran lain pada waktu tersebut.');
                redirect('admin/edit_jadwal/' . $id);
            }

            // 2. Cek Bentrok Guru (Teacher Clash)
            $this->db->where('id !=', $id);
            $this->db->where('hari', $hari);
            $this->db->where('id_guru', $id_guru);
            $this->db->where('jam_mulai <', $jam_selesai);
            $this->db->where('jam_selesai >', $jam_mulai);
            $guru_clash = $this->db->get('jadwal')->row();

            if ($guru_clash) {
                $this->session->set_flashdata('error', 'Jadwal bentrok! Guru tersebut sudah memiliki jadwal mengajar di kelas lain pada waktu tersebut.');
                redirect('admin/edit_jadwal/' . $id);
            }

            $update_data = [
                'id_guru' => $id_guru,
                'id_kelas' => $id_kelas,
                'id_mapel' => $id_mapel,
                'hari' => $hari,
                'jam_mulai' => $jam_mulai,
                'jam_selesai' => $jam_selesai
            ];
            $this->Admin_model->update_jadwal($id, $update_data);
            $this->session->set_flashdata('success', 'Data jadwal berhasil diupdate!');
            redirect('admin/jadwal');
        }

        $this->load->view('admin/edit_jadwal', $data);
    }

    public function delete_jadwal($id)
    {
        $this->cek_login();
        $this->Admin_model->delete_jadwal($id);
        $this->session->set_flashdata('success', 'Data jadwal berhasil dihapus!');
        redirect('admin/jadwal');
    }

    // ==========================================
    // 📚 CRUD MATA PELAJARAN
    // ==========================================
    public function mapel()
    {
        $this->cek_login();
        $data['mapel'] = $this->Admin_model->get_all_mapel();
        $this->load->view('admin/mapel', $data);
    }

    public function add_mapel()
    {
        $this->cek_login();
        if ($this->input->post()) {
            $kode_mapel = $this->input->post('kode_mapel');
            
            // Cek keunikan Kode Mapel
            $this->db->where('kode_mapel', $kode_mapel);
            $existing = $this->db->get('mata_pelajaran')->row();
            if ($existing) {
                $this->session->set_flashdata('error', 'Kode mata pelajaran tidak boleh sama');
                redirect('admin/add_mapel');
            }

            $insert_data = [
                'kode_mapel' => $kode_mapel,
                'nama_mapel' => $this->input->post('nama_mapel')
            ];
            $this->Admin_model->insert_mapel($insert_data);
            $this->session->set_flashdata('success', 'Mata pelajaran berhasil ditambahkan!');
            redirect('admin/mapel');
        }
        $this->load->view('admin/add_mapel');
    }

    public function edit_mapel($id)
    {
        $this->cek_login();
        $data['mapel'] = $this->Admin_model->get_mapel_by_id($id);
        if (!$data['mapel']) show_404();

        if ($this->input->post()) {
            $kode_mapel = $this->input->post('kode_mapel');
            
            // Cek keunikan Kode Mapel untuk id lain
            $this->db->where('kode_mapel', $kode_mapel);
            $this->db->where('id !=', $id);
            $existing = $this->db->get('mata_pelajaran')->row();
            if ($existing) {
                $this->session->set_flashdata('error', 'Kode mata pelajaran tidak boleh sama');
                redirect('admin/edit_mapel/' . $id);
            }

            $update_data = [
                'kode_mapel' => $kode_mapel,
                'nama_mapel' => $this->input->post('nama_mapel')
            ];
            $this->Admin_model->update_mapel($id, $update_data);
            $this->session->set_flashdata('success', 'Mata pelajaran berhasil diupdate!');
            redirect('admin/mapel');
        }
        $this->load->view('admin/edit_mapel', $data);
    }

    public function delete_mapel($id)
    {
        $this->cek_login();
        $this->Admin_model->delete_mapel($id);
        $this->session->set_flashdata('success', 'Mata pelajaran berhasil dihapus!');
        redirect('admin/mapel');
    }

}