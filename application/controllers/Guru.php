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
        $data['recent_scans'] = $this->Guru_model->get_recent_scans_guru($id_guru, 5);
        $data['jadwal_hari_ini'] = $this->Guru_model->get_jadwal_hari_ini($id_guru);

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

        // Kunci jika belum waktunya
        $hari_indonesia = [1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis', 5 => 'Jumat', 6 => 'Sabtu', 7 => 'Minggu'];
        $hari_ini = $hari_indonesia[date('N')];
        $jam_sekarang = date('H:i:s');

        $is_active = ($jadwal->hari === $hari_ini && $jam_sekarang >= $jadwal->jam_mulai && $jam_sekarang <= $jadwal->jam_selesai);
        if (!$is_active) {
            $this->session->set_flashdata('error_lock', 'SILANG (X) Maaf anda belum waktunya masuk kelas');
            redirect('guru/absensi');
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
    // SCAN QR
    // ===================================
    public function scan()
    {
        $id_guru = $this->session->userdata('user_id');
        $data['jadwal_list'] = $this->Guru_model->get_jadwal_guru($id_guru);
        $data['today_scans'] = $this->Guru_model->get_today_scans_guru($id_guru);
        $data['content'] = 'guru/scan';
        $this->load->view('guru/layout', $data);
    }

    public function proses_scan()
    {
        @ob_clean();
        header('Content-Type: application/json');

        $nis = $this->input->post('nis');
        if (!$nis) {
            echo json_encode(['status' => 'error', 'message' => 'NIS tidak ditemukan.']);
            exit;
        }

        $siswa = $this->Guru_model->get_siswa_by_nis($nis);
        if (!$siswa) {
            echo json_encode(['status' => 'error', 'message' => 'Siswa dengan NIS ' . htmlspecialchars($nis) . ' tidak ditemukan.']);
            exit;
        }

        $id_guru = $this->session->userdata('user_id');
        $id_jadwal = $this->input->post('id_jadwal');
        if (!$id_jadwal) {
            echo json_encode(['status' => 'error', 'message' => 'Jadwal pelajaran belum dipilih.']);
            exit;
        }

        $jadwal = $this->Guru_model->get_jadwal_by_id($id_jadwal, $id_guru);
        if (!$jadwal) {
            echo json_encode(['status' => 'error', 'message' => 'Jadwal pelajaran tidak valid.']);
            exit;
        }

        // Kunci jika belum waktunya
        $hari_indonesia = [1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis', 5 => 'Jumat', 6 => 'Sabtu', 7 => 'Minggu'];
        $hari_ini = $hari_indonesia[date('N')];
        $jam_sekarang = date('H:i:s');
        $tanggal_hari_ini = date('Y-m-d');

        $is_active = ($jadwal->hari === $hari_ini && $jam_sekarang >= $jadwal->jam_mulai && $jam_sekarang <= $jadwal->jam_selesai);
        if (!$is_active) {
            echo json_encode([
                'status' => 'error', 
                'message' => 'SILANG (X) Maaf anda belum waktunya masuk kelas'
            ]);
            exit;
        }

        // Cek apakah siswa di kelas yang sama dengan jadwal
        if ($siswa->id_kelas != $jadwal->id_kelas) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Siswa ' . htmlspecialchars($siswa->nama) . ' bukan anggota dari kelas ' . htmlspecialchars($jadwal->nama_kelas) . '!'
            ]);
            exit;
        }

        // Cek apakah siswa sudah melakukan scan dalam sesi pelajaran ini hari ini
        $waktu_mulai = date('Y-m-d') . ' ' . $jadwal->jam_mulai;
        $waktu_selesai = date('Y-m-d') . ' ' . $jadwal->jam_selesai;

        $this->db->where('id_siswa', $siswa->id);
        $this->db->where('waktu_scan >=', $waktu_mulai);
        $this->db->where('waktu_scan <=', $waktu_selesai);
        $existing_scan = $this->db->get('log_scan')->row();

        if ($existing_scan) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Siswa ' . htmlspecialchars($siswa->nama) . ' sudah melakukan scan pada sesi pelajaran ini.'
            ]);
            exit;
        }

        // 1. Simpan ke log_scan (karena valid sesuai jadwal)
        $this->Guru_model->insert_log_scan([
            'id_siswa' => $siswa->id,
            'waktu_scan' => date('Y-m-d H:i:s')
        ]);

        $absen_msg = '';

        // 2. Otomatis absen Hadir
        $absensi_hari_ini = $this->Guru_model->get_absensi_tanggal_jadwal($jadwal->id, $tanggal_hari_ini);
        if (isset($absensi_hari_ini[$siswa->id])) {
            // Update jadi hadir jika sebelumnya bukan hadir
            if ($absensi_hari_ini[$siswa->id]->status !== 'hadir') {
                $this->Guru_model->update_absensi($absensi_hari_ini[$siswa->id]->id, [
                    'status' => 'hadir',
                    'jam_masuk' => date('H:i:s')
                ]);
            }
        } else {
            // Insert hadir
            $this->Guru_model->insert_absensi([
                'id_siswa' => $siswa->id,
                'id_jadwal' => $jadwal->id,
                'tanggal' => $tanggal_hari_ini,
                'jam_masuk' => date('H:i:s'),
                'status' => 'hadir'
            ]);
        }
        $absen_msg = ' dan otomatis absen Hadir';

        echo json_encode([
            'status' => 'success', 
            'message' => 'Scan berhasil: ' . htmlspecialchars($siswa->nama) . $absen_msg . '!',
            'siswa_nama' => $siswa->nama,
            'siswa_nis' => $siswa->nis,
            'kelas' => $jadwal->nama_kelas,
            'tanggal' => date('d M Y'),
            'jam_masuk' => date('H:i')
        ]);
        exit;
    }


    // ===================================
    // LAPORAN ABSENSI
    // ===================================
    public function laporan()
    {
        $id_guru = $this->session->userdata('user_id');
        $id_jadwal = $this->input->get('id_jadwal');

        $data['jadwal_list'] = $this->Guru_model->get_jadwal_guru($id_guru);
        $data['selected_jadwal'] = null;

        if ($id_jadwal) {
            $jadwal = $this->Guru_model->get_jadwal_by_id($id_jadwal, $id_guru);
            if ($jadwal) {
                $data['selected_jadwal'] = $jadwal;
                
                $filter_type = $this->input->get('filter_type') ? $this->input->get('filter_type') : 'bulanan';
                $data['filter_type'] = $filter_type;

                if ($filter_type === 'harian') {
                    $tanggal = $this->input->get('tanggal') ? $this->input->get('tanggal') : date('Y-m-d');
                    $data['tanggal'] = $tanggal;
                    $data['siswa'] = $this->Guru_model->get_siswa_by_kelas($jadwal->id_kelas);
                    $data['absensi_hari_ini'] = $this->Guru_model->get_absensi_tanggal_jadwal($id_jadwal, $tanggal);
                } else {
                    // Bulanan
                    $bulan = $this->input->get('bulan') ? sprintf("%02d", $this->input->get('bulan')) : date('m');
                    $tahun = $this->input->get('tahun') ? $this->input->get('tahun') : date('Y');
                    
                    $data['bulan'] = $bulan;
                    $data['tahun'] = $tahun;
                    $data['siswa'] = $this->Guru_model->get_siswa_by_kelas($jadwal->id_kelas);

                    // Fetch all attendance for this schedule in this month/year
                    $records = $this->db->select('absensi.*')
                                        ->from('absensi')
                                        ->where('id_jadwal', $id_jadwal)
                                        ->where('MONTH(tanggal)', $bulan)
                                        ->where('YEAR(tanggal)', $tahun)
                                        ->get()
                                        ->result();

                    $absensi_map = [];
                    foreach ($records as $r) {
                        $day = intval(date('j', strtotime($r->tanggal)));
                        $absensi_map[$r->id_siswa][$day] = $r->status;
                    }
                    $data['absensi_map'] = $absensi_map;

                    // Find which days of the month actually had classes (at least one attendance record exists)
                    $dates_with_class = $this->db->select('DISTINCT(DAY(tanggal)) as day')
                                                  ->from('absensi')
                                                  ->where('id_jadwal', $id_jadwal)
                                                  ->where('MONTH(tanggal)', $bulan)
                                                  ->where('YEAR(tanggal)', $tahun)
                                                  ->get()
                                                  ->result_array();
                    $class_days = array_column($dates_with_class, 'day');
                    $data['class_days'] = $class_days;
                }
            }
        }

        $data['content'] = 'guru/laporan';
        $this->load->view('guru/layout', $data);
    }

    public function export_laporan_pdf()
    {
        $id_guru = $this->session->userdata('user_id');
        $id_jadwal = $this->input->get('id_jadwal');
        if (!$id_jadwal) {
            show_404();
        }

        $jadwal = $this->Guru_model->get_jadwal_by_id($id_jadwal, $id_guru);
        if (!$jadwal) {
            show_404();
        }

        $filter_type = $this->input->get('filter_type') ? $this->input->get('filter_type') : 'bulanan';
        $data['selected_jadwal'] = $jadwal;
        $data['filter_type'] = $filter_type;
        $data['siswa'] = $this->Guru_model->get_siswa_by_kelas($jadwal->id_kelas);

        if ($filter_type === 'harian') {
            $tanggal = $this->input->get('tanggal') ? $this->input->get('tanggal') : date('Y-m-d');
            $data['tanggal'] = $tanggal;
            $data['absensi_hari_ini'] = $this->Guru_model->get_absensi_tanggal_jadwal($id_jadwal, $tanggal);
            
            $html = $this->load->view('guru/laporan_pdf_harian', $data, true);
            $filename = 'Laporan_Absensi_Harian_' . str_replace(' ', '_', $jadwal->nama_kelas) . '_' . $tanggal;
        } else {
            $bulan = $this->input->get('bulan') ? sprintf("%02d", $this->input->get('bulan')) : date('m');
            $tahun = $this->input->get('tahun') ? $this->input->get('tahun') : date('Y');
            
            $data['bulan'] = $bulan;
            $data['tahun'] = $tahun;

            // Fetch all attendance for this schedule in this month/year
            $records = $this->db->select('absensi.*')
                                ->from('absensi')
                                ->where('id_jadwal', $id_jadwal)
                                ->where('MONTH(tanggal)', $bulan)
                                ->where('YEAR(tanggal)', $tahun)
                                ->get()
                                ->result();

            $absensi_map = [];
            foreach ($records as $r) {
                $day = intval(date('j', strtotime($r->tanggal)));
                $absensi_map[$r->id_siswa][$day] = $r->status;
            }
            $data['absensi_map'] = $absensi_map;

            // Find which days of the month actually had classes
            $dates_with_class = $this->db->select('DISTINCT(DAY(tanggal)) as day')
                                          ->from('absensi')
                                          ->where('id_jadwal', $id_jadwal)
                                          ->where('MONTH(tanggal)', $bulan)
                                          ->where('YEAR(tanggal)', $tahun)
                                          ->get()
                                          ->result_array();
            $class_days = array_column($dates_with_class, 'day');
            $data['class_days'] = $class_days;

            $html = $this->load->view('guru/laporan_pdf_bulanan', $data, true);
            $filename = 'Laporan_Absensi_Bulanan_' . str_replace(' ', '_', $jadwal->nama_kelas) . '_' . $bulan . '_' . $tahun;
        }

        $this->load->library('pdf');
        $orientation = ($filter_type === 'bulanan') ? 'landscape' : 'portrait';
        $this->pdf->createPDF($html, $filename, true, 'A4', $orientation);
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
        
        $no_telp = $this->input->post('no_telp');
        if (!empty($no_telp) && !is_numeric($no_telp)) {
            $this->session->set_flashdata('error', 'Nomor Telephone harus berupa angka');
            redirect('guru/profil');
        }

        $update_data = [
            'name' => $this->input->post('name'),
            'no_telp' => $no_telp,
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
