<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Guru_model extends CI_Model {

    // ===================================
    // METRIK DASHBOARD
    // ===================================
    public function get_statistik_hari_ini($id_guru)
    {
        $tanggal_hari_ini = date('Y-m-d');
        
        // Dapatkan semua jadwal guru hari ini
        // Asumsi hari ini (PHP 'N' 1=Senin, 7=Minggu)
        $hari_indonesia = [
            1 => 'Senin',
            2 => 'Selasa',
            3 => 'Rabu',
            4 => 'Kamis',
            5 => 'Jumat',
            6 => 'Sabtu',
            7 => 'Minggu'
        ];
        $nama_hari_ini = $hari_indonesia[date('N')];

        $jadwal_hari_ini = $this->db->get_where('jadwal', ['id_guru' => $id_guru, 'hari' => $nama_hari_ini])->result();
        $id_jadwal_arr = [];
        foreach ($jadwal_hari_ini as $j) {
            $id_jadwal_arr[] = $j->id;
        }

        $total_absensi = 0;
        $total_hadir = 0;
        $total_absen = 0; // selain hadir (izin, alpha, telat - tergantung kebutuhan, biasanya telat dihitung hadir, izin/alpha absen. Kita hitung hadir vs lainnya)

        if (!empty($id_jadwal_arr)) {
            // Absensi Hari Ini (semua yg sudah diisi)
            $this->db->where_in('id_jadwal', $id_jadwal_arr);
            $this->db->where('tanggal', $tanggal_hari_ini);
            $total_absensi = $this->db->count_all_results('absensi');

            // Siswa Hadir
            $this->db->where_in('id_jadwal', $id_jadwal_arr);
            $this->db->where('tanggal', $tanggal_hari_ini);
            $this->db->where('status', 'hadir');
            $total_hadir = $this->db->count_all_results('absensi');

            // Siswa Absen (Alpha/Izin)
            $this->db->where_in('id_jadwal', $id_jadwal_arr);
            $this->db->where('tanggal', $tanggal_hari_ini);
            $this->db->where_in('status', ['izin', 'alpha']);
            $total_absen = $this->db->count_all_results('absensi');
        }

        return [
            'total_absensi' => $total_absensi,
            'total_hadir'   => $total_hadir,
            'total_absen'   => $total_absen
        ];
    }

    // ===================================
    // SCAN QR CODE
    // ===================================
    public function get_siswa_by_nis($nis)
    {
        return $this->db->get_where('siswa', ['nis' => $nis])->row();
    }

    public function insert_log_scan($data)
    {
        return $this->db->insert('log_scan', $data);
    }

    public function get_jadwal_sekarang($id_guru, $id_kelas, $hari_ini)
    {
        $this->db->select('jadwal.*, mata_pelajaran.nama_mapel, mata_pelajaran.kode_mapel');
        $this->db->from('jadwal');
        $this->db->join('mata_pelajaran', 'mata_pelajaran.id = jadwal.id_mapel', 'left');
        $this->db->where('jadwal.id_guru', $id_guru);
        $this->db->where('jadwal.id_kelas', $id_kelas);
        $this->db->where('jadwal.hari', $hari_ini);
        return $this->db->get()->row();
    }

    public function get_jadwal_aktif($id_guru, $id_kelas, $hari_ini, $jam_sekarang)
    {
        $this->db->select('jadwal.*, kelas.nama_kelas, mata_pelajaran.nama_mapel, mata_pelajaran.kode_mapel');
        $this->db->from('jadwal');
        $this->db->join('kelas', 'kelas.id = jadwal.id_kelas', 'left');
        $this->db->join('mata_pelajaran', 'mata_pelajaran.id = jadwal.id_mapel', 'left');
        $this->db->where('jadwal.id_guru', $id_guru);
        $this->db->where('jadwal.id_kelas', $id_kelas);
        $this->db->where('jadwal.hari', $hari_ini);
        $this->db->where('jadwal.jam_mulai <=', $jam_sekarang);
        $this->db->where('jadwal.jam_selesai >=', $jam_sekarang);
        return $this->db->get()->row();
    }


    // ===================================
    // JADWAL
    // ===================================
    public function get_jadwal_guru($id_guru)
    {
        $this->db->select('jadwal.*, kelas.nama_kelas, mata_pelajaran.nama_mapel, mata_pelajaran.kode_mapel');
        $this->db->from('jadwal');
        $this->db->join('kelas', 'kelas.id = jadwal.id_kelas', 'left');
        $this->db->join('mata_pelajaran', 'mata_pelajaran.id = jadwal.id_mapel', 'left');
        $this->db->where('jadwal.id_guru', $id_guru);
        $this->db->order_by('FIELD(jadwal.hari, "Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu")');
        return $this->db->get()->result();
    }

    public function get_jadwal_by_id($id_jadwal, $id_guru)
    {
        $this->db->select('jadwal.*, kelas.nama_kelas, mata_pelajaran.nama_mapel, mata_pelajaran.kode_mapel');
        $this->db->from('jadwal');
        $this->db->join('kelas', 'kelas.id = jadwal.id_kelas', 'left');
        $this->db->join('mata_pelajaran', 'mata_pelajaran.id = jadwal.id_mapel', 'left');
        $this->db->where('jadwal.id', $id_jadwal);
        $this->db->where('jadwal.id_guru', $id_guru);
        return $this->db->get()->row();
    }

    // ===================================
    // ABSENSI
    // ===================================
    public function get_siswa_by_kelas($id_kelas)
    {
        return $this->db->get_where('siswa', ['id_kelas' => $id_kelas])->result();
    }

    public function get_absensi_tanggal_jadwal($id_jadwal, $tanggal)
    {
        $records = $this->db->get_where('absensi', [
            'id_jadwal' => $id_jadwal,
            'tanggal' => $tanggal
        ])->result();

        $result = [];
        foreach ($records as $r) {
            $result[$r->id_siswa] = $r;
        }
        return $result; // key by id_siswa for easy checking in view
    }

    public function insert_absensi($data)
    {
        return $this->db->insert('absensi', $data);
    }

    public function update_absensi($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update('absensi', $data);
    }

    // ===================================
    // LAPORAN
    // ===================================
    public function get_laporan($id_guru, $bulan, $tahun)
    {
        $this->db->select('absensi.*, siswa.nama as nama_siswa, siswa.nis, kelas.nama_kelas, jadwal.hari');
        $this->db->from('absensi');
        $this->db->join('siswa', 'siswa.id = absensi.id_siswa', 'left');
        $this->db->join('jadwal', 'jadwal.id = absensi.id_jadwal', 'left');
        $this->db->join('kelas', 'kelas.id = jadwal.id_kelas', 'left');
        $this->db->where('jadwal.id_guru', $id_guru);
        $this->db->where('MONTH(absensi.tanggal)', $bulan);
        $this->db->where('YEAR(absensi.tanggal)', $tahun);
        $this->db->order_by('absensi.tanggal', 'DESC');
        return $this->db->get()->result();
    }

    public function get_recent_scans_guru($id_guru, $limit)
    {
        // Get all class IDs taught by this teacher from schedules
        $this->db->select('id_kelas');
        $this->db->from('jadwal');
        $this->db->where('id_guru', $id_guru);
        $schedules = $this->db->get()->result();
        
        $class_ids = [];
        foreach ($schedules as $s) {
            $class_ids[] = $s->id_kelas;
        }
        
        if (empty($class_ids)) {
            return [];
        }
        
        // Fetch scans where student is in those classes
        $this->db->select('log_scan.*, siswa.nama, kelas.nama_kelas');
        $this->db->from('log_scan');
        $this->db->join('siswa', 'siswa.id = log_scan.id_siswa', 'left');
        $this->db->join('kelas', 'kelas.id = siswa.id_kelas', 'left');
        $this->db->where_in('siswa.id_kelas', $class_ids);
        $this->db->order_by('log_scan.waktu_scan', 'DESC');
        $this->db->limit($limit);
        return $this->db->get()->result();
    }

    public function get_jadwal_hari_ini($id_guru)
    {
        $hari_indonesia = [
            1 => 'Senin',
            2 => 'Selasa',
            3 => 'Rabu',
            4 => 'Kamis',
            5 => 'Jumat',
            6 => 'Sabtu',
            7 => 'Minggu'
        ];
        $nama_hari_ini = $hari_indonesia[date('N')];
        
        $this->db->select('jadwal.*, kelas.nama_kelas, mata_pelajaran.nama_mapel, mata_pelajaran.kode_mapel');
        $this->db->from('jadwal');
        $this->db->join('kelas', 'kelas.id = jadwal.id_kelas', 'left');
        $this->db->join('mata_pelajaran', 'mata_pelajaran.id = jadwal.id_mapel', 'left');
        $this->db->where('jadwal.id_guru', $id_guru);
        $this->db->where('jadwal.hari', $nama_hari_ini);
        $this->db->order_by('jadwal.jam_mulai', 'ASC');
        return $this->db->get()->result();
    }

    public function get_today_scans_guru($id_guru)
    {
        $this->db->select('id_kelas');
        $this->db->from('jadwal');
        $this->db->where('id_guru', $id_guru);
        $schedules = $this->db->get()->result();
        
        $class_ids = [];
        foreach ($schedules as $s) {
            $class_ids[] = $s->id_kelas;
        }
        
        if (empty($class_ids)) {
            return [];
        }
        
        $this->db->select('log_scan.*, siswa.nama, siswa.nis, kelas.nama_kelas');
        $this->db->from('log_scan');
        $this->db->join('siswa', 'siswa.id = log_scan.id_siswa', 'left');
        $this->db->join('kelas', 'kelas.id = siswa.id_kelas', 'left');
        $this->db->where_in('siswa.id_kelas', $class_ids);
        $this->db->where('DATE(log_scan.waktu_scan)', date('Y-m-d'));
        $this->db->order_by('log_scan.waktu_scan', 'DESC');
        return $this->db->get()->result();
    }
}
