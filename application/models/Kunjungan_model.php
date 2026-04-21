<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kunjungan_model extends CI_Model {

    // === INDIVIDU ===
    public function getAllIndividu()
    {
        $this->db->select('k.*, d.nama_destinasi');
        $this->db->from('kunjungan k');
        $this->db->join('destinasi d', 'd.id_destinasi = k.id_destinasi', 'left');
        $this->db->where('k.tipe', 'individu');
        return $this->db->get()->result();
    }

    public function deleteIndividu($id)
    {
        $this->db->where('id_kunjungan', $id);
        $this->db->delete('kunjungan');
    }

    // === KELOMPOK ===
    public function getAllKelompok()
    {
        $this->db->select('kunjungan_kelompok.*, destinasi.nama_destinasi');
        $this->db->from('kunjungan_kelompok');
        $this->db->join('destinasi', 'kunjungan_kelompok.id_destinasi = destinasi.id_destinasi', 'left');
        return $this->db->get()->result();
    }


    public function insertKelompok($data)
    {
        $this->db->insert('kunjungan_kelompok', $data);
        return $this->db->insert_id();
    }

    public function deleteKelompok($id)
    {
        $this->db->where('id_kelompok', $id);
        $this->db->delete('kunjungan_kelompok');
    }

    // === DESTINASI ===
    public function getDestinasi()
    {
        return $this->db->get('destinasi')->result();
    }

    public function insertKunjungan($data)
    {
        $this->db->insert('kunjungan', $data);
        return $this->db->insert_id(); // return ID terakhir yang disimpan
    }

    // ambil semua kunjungan
    public function getAllKunjungan()
    {
        return $this->db->get('kunjungan')->result();
    }

    public function getDestinasiById($id)
    {
        return $this->db->where('id_destinasi', $id)->get('destinasi')->row();
    }

    public function getAllDestinasi()
    {
        return $this->db->get('destinasi')->result();
    }

    public function updateDestinasi($id, $data)
    {
        $this->db->where('id_destinasi', $id);
        return $this->db->update('destinasi', $data);
    }

    public function getIndividuByDestinasi($id_destinasi = null)
    {
        $this->db->select('kunjungan.*, destinasi.nama_destinasi');
        $this->db->from('kunjungan');
        $this->db->join('destinasi', 'destinasi.id_destinasi = kunjungan.id_destinasi');
        
        if ($id_destinasi) {
            $this->db->where('kunjungan.id_destinasi', $id_destinasi);
        }
        
        return $this->db->get()->result();
    }

    public function update_admin($id_admin, $data)
{
    $this->db->where('id_admin', $id_admin);
    return $this->db->update('admin', $data);
}


}
