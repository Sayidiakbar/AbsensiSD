<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin_model extends CI_Model {

    public function cek_login($username, $password)
    {
        $this->db->where('email', $username);
        var_dump($username);
        var_dump($this);

        $admin = $this->db->get('users')->row();
        var_dump($admin);
        if ($admin) {
            // verify hashed password
            if (password_verify($password, $admin->password)) {
                return $admin;
            }
        }
        return false;
    }

    public function create_admin($data)
    {
        // $data expects ['username','password_plain','nama_lengkap']
        $hash = password_hash($data['password_plain'], PASSWORD_DEFAULT);
        $ins = [
            'username' => $data['username'],
            'password' => $hash,
            'nama_lengkap' => $data['nama_lengkap']
        ];
        $this->db->insert('admin', $ins);
        return $this->db->insert_id();
    }

    public function get_by_username($username)
    {
        return $this->db->get_where('admin', ['username' => $username])->row();
    }

    public function getById($id)
    {
        return $this->db->get_where('admin', ['id_admin' => $id])->row();
    }

    public function update($id, $data)
    {
        $this->db->where('id_admin', $id);
        return $this->db->update('admin', $data);
    }

    // =====================
    // 🧍‍♂️ DATA INDIVIDU
    // =====================
    public function getIndividuByMonthYear($bulan, $tahun)
    {
        $this->db->select('kunjungan.id_kunjungan, kunjungan.nama, kunjungan.no_telp, destinasi.nama_destinasi, kunjungan.created_at');
        $this->db->from('kunjungan');
        $this->db->join('destinasi', 'destinasi.id_destinasi = kunjungan.id_destinasi', 'left');
        $this->db->where('MONTH(kunjungan.created_at)', $bulan);
        $this->db->where('YEAR(kunjungan.created_at)', $tahun);
        $query = $this->db->get();
        return $query->result();
    }

    public function getIndividuByYear($tahun)
    {
        $this->db->select('kunjungan.id_kunjungan, kunjungan.nama, kunjungan.no_telp, destinasi.nama_destinasi, kunjungan.created_at');
        $this->db->from('kunjungan');
        $this->db->join('destinasi', 'destinasi.id_destinasi = kunjungan.id_destinasi', 'left');
        $this->db->where('YEAR(kunjungan.created_at)', $tahun);
        $query = $this->db->get();
        return $query->result();
    }

    // =====================
    // 👥 DATA KELOMPOK
    // =====================
   public function getKelompokByMonthYear($bulan, $tahun)
    {
        $this->db->select('kunjungan_kelompok.id_kelompok,kunjungan_kelompok.nama, kunjungan_kelompok.nama_kelompok, kunjungan_kelompok.jumlah_peserta, destinasi.nama_destinasi, kunjungan_kelompok.created_at');
        $this->db->from('kunjungan_kelompok');
        $this->db->join('destinasi', 'destinasi.id_destinasi = kunjungan_kelompok.id_destinasi', 'left');
        $this->db->where('MONTH(kunjungan_kelompok.created_at)', $bulan);
        $this->db->where('YEAR(kunjungan_kelompok.created_at)', $tahun);
        return $this->db->get()->result();
    }

    public function getKelompokByYear($tahun)
    {
        $this->db->select('kunjungan_kelompok.id_kelompok,kunjungan_kelompok.nama, kunjungan_kelompok.nama_kelompok, kunjungan_kelompok.jumlah_peserta, destinasi.nama_destinasi, kunjungan_kelompok.created_at');
        $this->db->from('kunjungan_kelompok');
        $this->db->join('destinasi', 'destinasi.id_destinasi = kunjungan_kelompok.id_destinasi', 'left');
        $this->db->where('YEAR(kunjungan_kelompok.created_at)', $tahun);
        return $this->db->get()->result();
    }

    // =====================
    // 👨‍🏫 DATA GURU (users table)
    // =====================
    public function get_all_guru()
    {
        return $this->db->get_where('users', ['role' => 'guru'])->result();
    }

    public function get_guru_by_id($id)
    {
        return $this->db->get_where('users', ['id' => $id, 'role' => 'guru'])->row();
    }

    public function insert_guru($data)
    {
        return $this->db->insert('users', $data);
    }

    public function update_guru($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update('users', $data);
    }

    public function delete_guru($id)
    {
        $this->db->where('id', $id);
        return $this->db->delete('users');
    }

    // =====================
    // 🏫 DATA KELAS
    // =====================
    public function get_all_kelas()
    {
        return $this->db->get('kelas')->result();
    }

    public function get_kelas_by_id($id)
    {
        return $this->db->get_where('kelas', ['id' => $id])->row();
    }

    public function insert_kelas($data)
    {
        return $this->db->insert('kelas', $data);
    }

    public function update_kelas($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update('kelas', $data);
    }

    public function delete_kelas($id)
    {
        $this->db->where('id', $id);
        return $this->db->delete('kelas');
    }

    // =====================
    // 🎓 DATA SISWA
    // =====================
    public function get_all_siswa()
    {
        $this->db->select('siswa.*, kelas.nama_kelas');
        $this->db->from('siswa');
        $this->db->join('kelas', 'kelas.id = siswa.id_kelas', 'left');
        return $this->db->get()->result();
    }

    public function get_siswa_by_id($id)
    {
        $this->db->select('siswa.*, kelas.nama_kelas');
        $this->db->from('siswa');
        $this->db->join('kelas', 'kelas.id = siswa.id_kelas', 'left');
        $this->db->where('siswa.id', $id);
        return $this->db->get()->row();
    }

    public function insert_siswa($data)
    {
        return $this->db->insert('siswa', $data);
    }

    public function update_siswa($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update('siswa', $data);
    }

    public function delete_siswa($id)
    {
        $this->db->where('id', $id);
        return $this->db->delete('siswa');
    }

    // =====================
    // ⏱️ LOG SCAN
    // =====================
    public function get_all_log_scan()
    {
        $this->db->select('log_scan.*, siswa.nama, siswa.nis, kelas.nama_kelas');
        $this->db->from('log_scan');
        $this->db->join('siswa', 'siswa.id = log_scan.id_siswa', 'left');
        $this->db->join('kelas', 'kelas.id = siswa.id_kelas', 'left');
        $this->db->order_by('log_scan.waktu_scan', 'DESC');
        return $this->db->get()->result();
    }

    // =====================
    // 📅 DATA JADWAL
    // =====================
    public function get_all_jadwal()
    {
        $this->db->select('jadwal.*, users.name as nama_guru, kelas.nama_kelas');
        $this->db->from('jadwal');
        $this->db->join('users', 'users.id = jadwal.id_guru', 'left');
        $this->db->join('kelas', 'kelas.id = jadwal.id_kelas', 'left');
        $this->db->order_by('FIELD(jadwal.hari, "Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu")');
        return $this->db->get()->result();
    }

    public function get_jadwal_by_id($id)
    {
        return $this->db->get_where('jadwal', ['id' => $id])->row();
    }

    public function insert_jadwal($data)
    {
        return $this->db->insert('jadwal', $data);
    }

    public function update_jadwal($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update('jadwal', $data);
    }

    public function delete_jadwal($id)
    {
        $this->db->where('id', $id);
        return $this->db->delete('jadwal');
    }
}
