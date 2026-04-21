<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth_model extends CI_Model {

    public function cek_login($email, $password)
    {
        $this->db->where('email', $email);
        $user = $this->db->get('users')->row();

        // Cek password menggunakan md5() karena data di database dienkripsi md5
        if ($user && $user->password === md5($password)) {
            return $user;
        }

        return false;
    }

    public function get_user_by_id($id)
    {
        return $this->db->get_where('users', ['id' => $id])->row();
    }
}
