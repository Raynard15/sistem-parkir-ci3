<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Users extends MY_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->require_role('admin');
        $this->load->model(['User_model', 'Log_model']);
    }

    public function index()
    {
        $data['title'] = 'Kelola Akun Petugas';
        $data['users'] = $this->User_model->get_all_petugas();
        $this->render('users/index', $data);
    }

    public function create()
    {
        $data['title'] = 'Tambah Akun Petugas';
        $data['user']  = NULL;

        $this->form_validation->set_rules('name', 'Nama Lengkap', 'trim|required');
        $this->form_validation->set_rules('username', 'Username', 'trim|required|alpha_dash|is_unique[users.username]');
        $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');

        if ($this->form_validation->run() === FALSE) {
            $this->render('users/form', $data);
            return;
        }

        $insert_data = [
            'name'       => $this->input->post('name', TRUE),
            'username'   => $this->input->post('username', TRUE),
            'password'   => password_hash($this->input->post('password'), PASSWORD_BCRYPT),
            'role'       => 'petugas',
            'is_active'  => $this->input->post('is_active') ? 1 : 0,
            'created_at' => date('Y-m-d H:i:s')
        ];

        $this->User_model->insert($insert_data);
        $this->Log_model->record_activity('CREATE', 'users', "Membuat akun petugas baru: {$insert_data['username']}");

        $this->session->set_flashdata('success', 'Akun petugas berhasil ditambahkan.');
        redirect('users');
    }

    public function edit($id)
    {
        $user = $this->User_model->get_by_id($id);
        if (!$user || $user->role !== 'petugas') {
            show_404();
        }

        $data['title'] = 'Edit Akun Petugas';
        $data['user']  = $user;

        $unique_rule = ($this->input->post('username', TRUE) !== $user->username) ? '|is_unique[users.username]' : '';
        $this->form_validation->set_rules('name', 'Nama Lengkap', 'trim|required');
        $this->form_validation->set_rules('username', 'Username', 'trim|required|alpha_dash' . $unique_rule);
        if ($this->input->post('password')) {
            $this->form_validation->set_rules('password', 'Password', 'min_length[6]');
        }

        if ($this->form_validation->run() === FALSE) {
            $this->render('users/form', $data);
            return;
        }

        $update_data = [
            'name'      => $this->input->post('name', TRUE),
            'username'  => $this->input->post('username', TRUE),
            'is_active' => $this->input->post('is_active') ? 1 : 0
        ];

        if ($this->input->post('password')) {
            $update_data['password'] = password_hash($this->input->post('password'), PASSWORD_BCRYPT);
        }

        $this->User_model->update($id, $update_data);
        $this->Log_model->record_activity('UPDATE', 'users', "Memperbarui akun petugas: {$update_data['username']}");

        $this->session->set_flashdata('success', 'Akun petugas berhasil diperbarui.');
        redirect('users');
    }

    public function delete($id)
    {
        $user = $this->User_model->get_by_id($id);
        if (!$user || $user->role !== 'petugas') {
            show_404();
        }

        // Cek apakah petugas sudah pernah mencatat transaksi (FK restrict)
        $has_trx = $this->db->where('entry_by', $id)->or_where('exit_by', $id)->count_all_results('parking_transactions');
        if ($has_trx > 0) {
            $this->session->set_flashdata('error', 'Akun tidak dapat dihapus karena memiliki riwayat transaksi. Silakan nonaktifkan statusnya saja.');
            redirect('users');
        }

        $this->User_model->delete($id);
        $this->Log_model->record_activity('DELETE', 'users', "Menghapus akun petugas: {$user->username}");

        $this->session->set_flashdata('success', 'Akun petugas berhasil dihapus.');
        redirect('users');
    }
}