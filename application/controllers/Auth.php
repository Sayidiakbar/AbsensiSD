<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Auth_model');
        $this->load->library('session');
        $this->load->library('form_validation');
    }

    public function index()
    {
        $this->login();
    }

    public function login()
    {
        // Redirect if already logged in
        if ($this->session->userdata('logged_in')) {
            $role = $this->session->userdata('role');
            if ($role === 'admin') {
                redirect('admin/dashboard');
            } elseif ($role === 'guru') {
                redirect('guru/dashboard');
            }
        }

        $this->load->view('auth/login');
    }

    public function do_login()
    {
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
        $this->form_validation->set_rules('password', 'Password', 'required');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('auth/login');
        }

        $email = $this->input->post('email');
        $password = $this->input->post('password');

        $user = $this->Auth_model->cek_login($email, $password);

        if ($user) {
            $session_data = [
                'logged_in' => TRUE,
                'user_id'   => $user->id,
                'name'      => $user->name,
                'email'     => $user->email,
                'role'      => $user->role
            ];
            $this->session->set_userdata($session_data);

            if ($user->role === 'admin') {
                redirect('admin/dashboard');
            } elseif ($user->role === 'guru') {
                redirect('guru/dashboard');
            } else {
                // Fallback
                redirect('auth/login');
            }
        } else {
            $this->session->set_flashdata('error', 'Email atau Password salah!');
            redirect('auth/login');
        }
    }

    public function logout()
    {
        $this->session->sess_destroy();
        redirect('auth/login');
    }
}
