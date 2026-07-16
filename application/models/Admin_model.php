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
        return $this->db->get_where('users', ['id' => $id, 'role' => 'admin'])->row();
    }

    public function update($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update('users', $data);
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

    public function get_all_kelas_with_stats()
    {
        $this->db->select('kelas.*, COUNT(DISTINCT siswa.id) as total_siswa, COUNT(DISTINCT log_scan.id) as total_scan');
        $this->db->from('kelas');
        $this->db->join('siswa', 'siswa.id_kelas = kelas.id', 'left');
        $this->db->join('log_scan', 'log_scan.id_siswa = siswa.id', 'left');
        $this->db->group_by('kelas.id');
        return $this->db->get()->result();
    }

    public function get_log_scan_by_kelas($id_kelas)
    {
        $this->db->select('log_scan.*, siswa.nama, siswa.nis, kelas.nama_kelas');
        $this->db->from('log_scan');
        $this->db->join('siswa', 'siswa.id = log_scan.id_siswa', 'left');
        $this->db->join('kelas', 'kelas.id = siswa.id_kelas', 'left');
        $this->db->where('siswa.id_kelas', $id_kelas);
        $this->db->order_by('log_scan.waktu_scan', 'DESC');
        return $this->db->get()->result();
    }


    // =====================
    // 📚 DATA MATA PELAJARAN
    // =====================
    public function get_all_mapel()
    {
        return $this->db->get('mata_pelajaran')->result();
    }

    public function get_mapel_by_id($id)
    {
        return $this->db->get_where('mata_pelajaran', ['id' => $id])->row();
    }

    public function insert_mapel($data)
    {
        return $this->db->insert('mata_pelajaran', $data);
    }

    public function update_mapel($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update('mata_pelajaran', $data);
    }

    public function delete_mapel($id)
    {
        $this->db->where('id', $id);
        return $this->db->delete('mata_pelajaran');
    }

    // =====================
    // 📅 DATA JADWAL
    // =====================
    public function get_all_jadwal()
    {
        $this->db->select('jadwal.*, users.name as nama_guru, kelas.nama_kelas, mata_pelajaran.nama_mapel, mata_pelajaran.kode_mapel');
        $this->db->from('jadwal');
        $this->db->join('users', 'users.id = jadwal.id_guru', 'left');
        $this->db->join('kelas', 'kelas.id = jadwal.id_kelas', 'left');
        $this->db->join('mata_pelajaran', 'mata_pelajaran.id = jadwal.id_mapel', 'left');
        $this->db->order_by('FIELD(jadwal.hari, "Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu")');
        return $this->db->get()->result();
    }

    public function get_jadwal_by_id($id)
    {
        $this->db->select('jadwal.*, users.name as nama_guru, kelas.nama_kelas, mata_pelajaran.nama_mapel, mata_pelajaran.kode_mapel');
        $this->db->from('jadwal');
        $this->db->join('users', 'users.id = jadwal.id_guru', 'left');
        $this->db->join('kelas', 'kelas.id = jadwal.id_kelas', 'left');
        $this->db->join('mata_pelajaran', 'mata_pelajaran.id = jadwal.id_mapel', 'left');
        $this->db->where('jadwal.id', $id);
        return $this->db->get()->row();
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

    public function get_recent_scans($limit = 5)
    {
        $this->db->select('log_scan.*, siswa.nama, siswa.nis, kelas.nama_kelas');
        $this->db->from('log_scan');
        $this->db->join('siswa', 'siswa.id = log_scan.id_siswa', 'left');
        $this->db->join('kelas', 'kelas.id = siswa.id_kelas', 'left');
        $this->db->order_by('log_scan.waktu_scan', 'DESC');
        $this->db->limit($limit);
        return $this->db->get()->result();
    }

    public function get_total_scans_today()
    {
        $this->db->where('DATE(waktu_scan)', date('Y-m-d'));
        return $this->db->count_all_results('log_scan');
    }
}
