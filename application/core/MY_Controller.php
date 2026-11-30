<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * @property CI_DB_query_builder $db
 * @property CI_Session $session
 * @property CI_Form_validation $form_validation
 * @property CI_Input $input
 * @property CI_Loader $load
 * @property CI_Output $output
 * @property User_model $User_model
 * @property Vehicle_type_model $Vehicle_type_model
 * @property Parking_model $Parking_model
 * @property Payment_model $Payment_model
 * @property Log_model $Log_model
 */

class MY_Controller extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        date_default_timezone_set('Asia/Jakarta');
    }

    protected function require_login()
    {
        if (!$this->session->userdata('logged_in')) {
            $this->session->set_flashdata('error', 'Silakan login terlebih dahulu.');
            redirect('auth');
        }
    }

    protected function require_role($allowed_roles = [])
    {
        $this->require_login();
        $current_role = $this->session->userdata('role');

        if (!in_array($current_role, (array) $allowed_roles, TRUE)) {
            $this->session->set_flashdata('error', 'Akses ditolak! Anda tidak memiliki izin membuka halaman tersebut.');
            redirect('dashboard');
        }
    }

    protected function render($view, $data = [])
    {
        $this->load->view('layouts/header', $data);
        $this->load->view('layouts/sidebar', $data);
        $this->load->view($view, $data);
        $this->load->view('layouts/footer', $data);
    }
}
