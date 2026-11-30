<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends MY_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model(['User_model', 'Log_model']);
    }

    public function index()
    {
        if ($this->session->userdata('logged_in')) {
            redirect('dashboard');
        }
        $this->load->view('auth/login');
    }

    public function login()
    {
        if ($this->session->userdata('logged_in')) {
            redirect('dashboard');
        }

        $this->form_validation->set_rules('username', 'Username', 'trim|required');
        $this->form_validation->set_rules('password', 'Password', 'required');

        if ($this->form_validation->run() === FALSE) {
            $this->load->view('auth/login');
            return;
        }

        $username = $this->input->post('username', TRUE);
        $password = $this->input->post('password');
        $user     = $this->User_model->get_by_username($username);

        if (!$user || !password_verify($password, $user->password)) {
            $this->Log_model->record_login($username, 'login_failed', $user ? $user->id : NULL);
            $this->session->set_flashdata('error', 'Username atau password salah.');
            redirect('auth');
        }

        if ((int) $user->is_active !== 1) {
            $this->Log_model->record_login($username, 'login_failed', $user->id);
            $this->session->set_flashdata('error', 'Akun Anda dinonaktifkan. Hubungi Administrator.');
            redirect('auth');
        }

        $this->session->sess_regenerate(TRUE);
        $this->session->set_userdata([
            'user_id'   => $user->id,
            'name'      => $user->name,
            'username'  => $user->username,
            'role'      => $user->role,
            'logged_in' => TRUE
        ]);

        $this->Log_model->record_login($username, 'login_success', $user->id);
        redirect('dashboard');
    }

    public function logout()
    {
        if ($this->session->userdata('logged_in')) {
            $this->Log_model->record_login(
                $this->session->userdata('username'),
                'logout',
                $this->session->userdata('user_id')
            );
        }

        $this->session->sess_destroy();
        redirect('auth');
    }
}