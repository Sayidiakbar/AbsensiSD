<?php
defined('BASEPATH') OR exit('No direct script access allowed');

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class Admin extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Kunjungan_model');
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

        $this->load->view('admin/dashboard', $data);
    }



    // CRUD Individu
    public function individu()
    {
        $bulan = $this->input->get('bulan');
        $tahun = $this->input->get('tahun');

        // Filter berdasarkan bulan & tahun
        if ($bulan && $tahun) {
            $data['individu'] = $this->Admin_model->getIndividuByMonthYear($bulan, $tahun);
        } elseif ($tahun) {
            $data['individu'] = $this->Admin_model->getIndividuByYear($tahun);
        } else {
            // Default: tampilkan semua tahun berjalan
            $data['individu'] = $this->Admin_model->getIndividuByYear(date('Y'));
        }

        $this->load->view('admin/individu', $data);
    }
    public function delete_individu($id)
    {
        $this->cek_login();
        $this->Kunjungan_model->deleteIndividu($id);
        redirect('admin/individu');
    }

    // CRUD Kelompok
    public function kelompok()
    {
        $bulan = $this->input->get('bulan');
        $tahun = $this->input->get('tahun');

        if ($bulan && $tahun) {
            $data['kelompok'] = $this->Admin_model->getKelompokByMonthYear($bulan, $tahun);
        } elseif ($tahun) {
            $data['kelompok'] = $this->Admin_model->getKelompokByYear($tahun);
        } else {
            $data['kelompok'] = $this->Admin_model->getKelompokByYear(date('Y'));
        }

        $this->load->view('admin/kelompok', $data);
    }

    public function delete_kelompok($id)
    {
        $this->cek_login();
        $this->Kunjungan_model->deleteKelompok($id);
        redirect('admin/kelompok');
    }

   public function destinasi()
{
    $this->cek_login();
    $this->load->library('QR_code/Ciqrcode'); // pastikan nama file: application/libraries/Ciqrcode.php

    $data['destinasi'] = $this->Kunjungan_model->getAllDestinasi();

    // Buat folder penyimpanan QR kalau belum ada
    $qr_folder = FCPATH . 'assets/qrcode/';
    if (!file_exists($qr_folder)) {
        mkdir($qr_folder, 0777, true);
    }

    // Loop setiap destinasi
    foreach ($data['destinasi'] as $d) {
        $qr_image = 'qr_' . $d->id_destinasi . '.png';
        $qr_path = $qr_folder . $qr_image;

        // Generate QR jika belum ada
        if (!file_exists($qr_path)) {
            $params['data'] = site_url('kunjungan/' . $d->id_destinasi);
            $params['savename'] = $qr_path;
            $params['size'] = 6; // bisa ubah sesuai kebutuhan
            $this->ciqrcode->generate($params);
        }

        $d->qr_image = base_url('assets/qrcode/' . $qr_image);
    }

    $this->load->view('admin/destinasi', $data);
}


public function export_destinasi()
{
    $this->cek_login();
    $destinasi = $this->Kunjungan_model->getAllDestinasi();

    header('Content-Type: text/csv');
    header('Content-Disposition: attachment;filename="Data_Destinasi.csv"');

    $output = fopen('php://output', 'w');
    fputcsv($output, ['ID', 'Nama Destinasi', 'Lokasi']);

    foreach($destinasi as $d) {
        fputcsv($output, [$d->id_destinasi, $d->nama_destinasi, $d->lokasi]);
    }

    fclose($output);
    exit;
}

public function edit_destinasi($id)
{
    $this->cek_login();
    $data['destinasi'] = $this->db->get_where('destinasi', ['id_destinasi' => $id])->row();

    if (!$data['destinasi']) {
        show_404();
    }

    if ($this->input->post()) {
        $updateData = [
            'nama_destinasi' => $this->input->post('nama_destinasi'),
            'lokasi' => $this->input->post('lokasi')
        ];
        $this->db->where('id_destinasi', $id)->update('destinasi', $updateData);
        redirect('admin/destinasi');
    }

    $this->load->view('admin/edit_destinasi', $data);
}

public function delete_destinasi($id)
{
    $this->cek_login();
    $this->db->where('id_destinasi', $id);
    $this->db->delete('destinasi');
    redirect('admin/destinasi');
}

public function add_destinasi()
{
    $this->cek_login(); // pastikan admin login

    // Kalau form disubmit
    if ($this->input->post()) {
        $nama_destinasi = $this->input->post('nama_destinasi');
        $lokasi = $this->input->post('lokasi');

        // Validasi sederhana
        if (empty($nama_destinasi)) {
            $this->session->set_flashdata('error', 'Semua field wajib diisi!');
            redirect('admin/add_destinasi');
            return;
        }

        // Simpan ke database
        $data = [
            'nama_destinasi' => $nama_destinasi,
            'lokasi'         => $lokasi
        ];

        $this->db->insert('destinasi', $data);

        $this->session->set_flashdata('success', 'Destinasi berhasil ditambahkan!');
        redirect('admin/destinasi');
    }

    // Kalau belum submit, tampilkan form tambah
    $this->load->view('admin/add_destinasi');
}



    public function export_individu()
{
    $this->cek_login();
    $individu = $this->Kunjungan_model->getAllIndividu();

    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=Data_Individu.xls");
    header("Pragma: no-cache");
    header("Expires: 0");

    echo "<table border='1'>";
    echo "<tr>
            <th>Nama</th>
            <th>No Telepon</th>
            <th>Destinasi</th>
            <th>Tanggal</th>
          </tr>";

    foreach ($individu as $i) {
        echo "<tr>";
        echo "<td>{$i->nama}</td>";
        echo "<td>{$i->no_telp}</td>";
        echo "<td>{$i->nama_destinasi}</td>";
        echo "<td>{$i->created_at}</td>";
        echo "</tr>";
    }

    echo "</table>";
    exit;
}


public function export_kelompok()
{
    $this->cek_login();
    $kelompok = $this->Kunjungan_model->getAllKelompok();

    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=Data_Kelompok.xls");
    header("Pragma: no-cache");
    header("Expires: 0");

    echo "<table border='1'>";
    echo "<tr>
            <th>Nama Penanggung Jawab</th>
            <th>Nama Kelompok</th>
            <th>Jumlah Peserta</th>
            <th>Destinasi</th>
            <th>Tanggal</th>
          </tr>";

    foreach ($kelompok as $k) {
        echo "<tr>";
        echo "<td>{$k->nama}</td>";
        echo "<td>{$k->nama_kelompok}</td>";
        echo "<td>{$k->jumlah_peserta}</td>";
        echo "<td>{$k->nama_destinasi}</td>";
        echo "<td>{$k->created_at}</td>";
        echo "</tr>";
    }

    echo "</table>";
    exit;
}


public function add_individu()
{
    $this->load->model('Kunjungan_model');
    $data['destinasi'] = $this->Kunjungan_model->getDestinasi();

    if ($this->input->post()) {
        $insert = [
            'nama' => $this->input->post('nama'),
            'no_telp' => $this->input->post('no_telp'),
            'id_destinasi' => $this->input->post('id_destinasi'),
            'created_at' => date('Y-m-d H:i:s')
        ];
        $this->db->insert('kunjungan', $insert);
        redirect('admin/individu');
    }

    $this->load->view('admin/add_individu', $data);
}

public function add_kelompok()
{
    $this->load->model('Kunjungan_model');
    $data['destinasi'] = $this->Kunjungan_model->getDestinasi();

    if ($this->input->post()) {
        $insert = [
            'nama_kelompok' => $this->input->post('nama_kelompok'),
            'jumlah_peserta' => $this->input->post('jumlah_peserta'),
            'id_destinasi' => $this->input->post('id_destinasi'),
            'created_at' => date('Y-m-d H:i:s')
        ];
        $this->db->insert('kunjungan_kelompok', $insert);
        redirect('admin/kelompok');
    }

    $this->load->view('admin/add_kelompok', $data);
}

public function profil()
{
    $this->cek_login();
    $admin_id = $this->session->userdata('admin_id');
    $data['admin'] = $this->Admin_model->getById($admin_id);

    $this->load->view('admin/profil', $data);
}

public function update_profil()
{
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
        'nama_lengkap' => $nama_lengkap,
        'username'     => $username
    ];

    // kalau password diisi, hash dulu sebelum disimpan
    if (!empty($password)) {
        $data_update['password'] = password_hash($password, PASSWORD_DEFAULT);
    }

    // update ke database
    $this->db->where('id_admin', $id_admin);
    $update = $this->db->update('admin', $data_update);

    if ($update) {
        $this->session->set_flashdata('success', 'Profil berhasil diperbarui!');
    } else {
        $this->session->set_flashdata('error', 'Gagal memperbarui profil!');
    }

    redirect('admin/profil');
}



public function update_password()
{
    $this->cek_login();
    $admin_id = $this->session->userdata('admin_id');

    $password_lama = $this->input->post('password_lama');
    $password_baru = $this->input->post('password_baru');

    $admin = $this->Admin_model->getById($admin_id);

    if ($admin && $admin->password === md5($password_lama)) {
        $this->Admin_model->update($admin_id, [
            'password' => md5($password_baru)
        ]);
        $this->session->set_flashdata('success', 'Password berhasil diubah');
    } else {
        $this->session->set_flashdata('error', 'Password lama salah');
    }

    redirect('admin/profil');
}

public function simpan()
{
    $data = [
        'nama'       => $this->input->post('nama'),
        'jenis'      => $this->input->post('jenis'),
        'id_destinasi' => $this->input->post('id_destinasi'),
        'tanggal'    => date('Y-m-d H:i:s')
    ];

    $this->Kunjungan_model->insertKunjungan($data);
    $this->session->set_flashdata('success', 'Data kunjungan berhasil disimpan');
    redirect('kunjungan');
}

    public function export_individu_by_destinasi()
    {
        $id_destinasi = $this->input->get('id_destinasi');
        $this->load->model('Kunjungan_model');

        $data['individu'] = $this->Kunjungan_model->getIndividuByDestinasi($id_destinasi);

        // Export ke Excel
        header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment; filename=kunjungan_individu_" . ($id_destinasi ?: 'semua') . ".xls");

        echo "Nama\tNo Telepon\tDestinasi\tTanggal\n";
        foreach ($data['individu'] as $row) {
            echo "{$row->nama}\t{$row->no_telp}\t{$row->nama_destinasi}\t{$row->created_at}\n";
        }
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
            $data = [
                'name' => $this->input->post('name'),
                'email' => $this->input->post('email'),
                'password' => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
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
            $update_data = [
                'name' => $this->input->post('name'),
                'email' => $this->input->post('email')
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
            $update_data = [
                'nama' => $this->input->post('nama'),
                'nis' => $nis,
                'id_kelas' => $this->input->post('id_kelas')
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
        $data['log_scan'] = $this->Admin_model->get_all_log_scan();
        $this->load->view('admin/log_scan', $data);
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

        if ($this->input->post()) {
            $insert_data = [
                'id_guru' => $this->input->post('id_guru'),
                'id_kelas' => $this->input->post('id_kelas'),
                'hari' => $this->input->post('hari'),
                'jam_mulai' => $this->input->post('jam_mulai'),
                'jam_selesai' => $this->input->post('jam_selesai')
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
        if (!$data['jadwal']) show_404();

        if ($this->input->post()) {
            $update_data = [
                'id_guru' => $this->input->post('id_guru'),
                'id_kelas' => $this->input->post('id_kelas'),
                'hari' => $this->input->post('hari'),
                'jam_mulai' => $this->input->post('jam_mulai'),
                'jam_selesai' => $this->input->post('jam_selesai')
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

}