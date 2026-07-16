<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth_model extends CI_Model {

    public function cek_login($email, $password)
    {
        $this->db->where('email', $email);
        $user = $this->db->get('users')->row();

        if ($user) {
            // 1. Cek password menggunakan password_verify() (Bcrypt)
            if (password_verify($password, $user->password)) {
                return $user;
            }

            // 2. Fallback untuk password lama yang masih menggunakan md5()
            if ($user->password === md5($password)) {
                // Upgrade otomatis password lama ke password_hash (bcrypt)
                $new_hash = password_hash($password, PASSWORD_DEFAULT);
                $this->db->where('id', $user->id);
                $this->db->update('users', ['password' => $new_hash]);
                return $user;
            }
        }

        return false;
    }

    public function get_user_by_id($id)
    {
        return $this->db->get_where('users', ['id' => $id])->row();
    }
}
